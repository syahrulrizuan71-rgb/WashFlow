<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Queue;
use App\Models\ServicePackage;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PublicTrackingTest extends TestCase
{
    use DatabaseTransactions;

    private function createTrackingFixture(string $status = 'PAID'): Booking
    {
        $category = VehicleCategory::firstOrFail();
        $package = ServicePackage::firstOrFail();

        $customer = Customer::create([
            'name' => 'Pelanggan Tracking Test',
            'phone' => '081299998888',
        ]);

        $vehicle = Vehicle::create([
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'plate_number' => 'B 9876 XYZ',
            'brand' => 'Honda',
            'model' => 'Brio',
        ]);

        $booking = Booking::create([
            'booking_code' => 'WF-TEST-TRACK-01',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'package_id' => $package->id,
            'booking_date' => now()->toDateString(),
            'booking_time' => '10:00:00',
            'estimated_duration_minutes' => 45,
            'estimated_price' => 50000,
            'status' => $status,
            'cancelled_reason' => $status === 'CANCELLED' ? 'Dibatalkan pelanggan' : null,
            'cancelled_at' => $status === 'CANCELLED' ? now() : null,
        ]);

        Queue::create([
            'queue_number' => 'T099',
            'booking_id' => $booking->id,
            'vehicle_id' => $vehicle->id,
            'queue_date' => now()->toDateString(),
            'is_priority' => false,
            'status' => $status === 'PAID' ? 'COMPLETED' : ($status === 'CANCELLED' ? 'CANCELLED' : $status),
        ]);

        return $booking;
    }

    public function test_tracking_api_matches_booking_code_spaceless_plate_and_queue_number(): void
    {
        $booking = $this->createTrackingFixture('PAID');

        foreach (['WF-TEST-TRACK-01', 'wf-test-track-01', 'B 9876 XYZ', 'b9876xyz', 'T099', 't099'] as $query) {
            $res = $this->getJson('/api/tracking-status?q=' . urlencode($query));

            $res->assertStatus(200)
                ->assertJsonPath('found', true)
                ->assertJsonPath('tracking.booking_code', $booking->booking_code)
                ->assertJsonPath('tracking.plate_number', 'B 9876 XYZ')
                ->assertJsonPath('tracking.queue_number', 'T099');
        }
    }

    public function test_paid_booking_marks_all_steps_passed_with_green_status_badge(): void
    {
        $this->createTrackingFixture('PAID');

        $jsonRes = $this->getJson('/api/tracking-status?q=WF-TEST-TRACK-01');
        $jsonRes->assertStatus(200)
            ->assertJsonPath('tracking.is_paid', true)
            ->assertJsonPath('tracking.is_final', true)
            ->assertJsonPath('tracking.fill_pct', 100)
            ->assertJsonPath('tracking.status_badge_class', 'wf-badge-green')
            ->assertJsonPath('tracking.status_label', 'Lunas • Selesai')
            ->assertJsonPath('tracking.steps.6.key', 'PAID')
            ->assertJsonPath('tracking.steps.6.is_passed', true)
            ->assertJsonPath('tracking.steps.6.is_current', false);

        $ssrRes = $this->get('/?q=WF-TEST-TRACK-01');
        $ssrRes->assertStatus(200)
            ->assertSee('Lunas • Selesai')
            ->assertDontSee('wf-timeline-dot current');
    }

    public function test_active_and_cancelled_bookings_render_accurate_states(): void
    {
        $washing = $this->createTrackingFixture('WASHING');

        $this->getJson('/api/tracking-status?q=' . $washing->booking_code)
            ->assertStatus(200)
            ->assertJsonPath('tracking.is_final', false)
            ->assertJsonPath('tracking.steps.3.key', 'WASHING')
            ->assertJsonPath('tracking.steps.3.is_current', true);

        $washing->update([
            'status' => 'CANCELLED',
            'cancelled_reason' => 'Berhalangan hadir',
            'cancelled_at' => now(),
        ]);

        $this->getJson('/api/tracking-status?q=' . $washing->booking_code)
            ->assertStatus(200)
            ->assertJsonPath('tracking.is_cancelled', true)
            ->assertJsonPath('tracking.is_final', true)
            ->assertJsonPath('tracking.fill_pct', 0)
            ->assertJsonPath('tracking.status_badge_class', 'wf-badge-rose')
            ->assertJsonPath('tracking.cancelled_reason', 'Berhalangan hadir');
    }

    public function test_tracking_redirect_uses_tracking_result_anchor_when_query_is_present(): void
    {
        $this->get('/tracking')
            ->assertRedirect(route('home') . '#tracking');

        $this->get('/tracking?q=WF-TEST-TRACK-01')
            ->assertRedirect(route('home', ['q' => 'WF-TEST-TRACK-01']) . '#tracking-result');
    }
}
