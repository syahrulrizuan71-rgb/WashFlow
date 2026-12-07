<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Role;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\BillingService;
use App\Services\BookingService;
use App\Services\QueueService;
use Tests\TestCase;

class WashFlowSystemIntegrityTest extends TestCase
{
    public function test_public_pages_load_successfully(): void
    {
        $pages = [
            '/',
            '/login',
        ];

        foreach ($pages as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }

        $this->get('/register')->assertRedirect(route('login'));

        $redirects = [
            '/services' => '#layanan',
            '/pricing' => '#harga',
            '/membership' => '#membership',
            '/loyalty' => '#loyalty',
            '/tracking' => '#tracking',
            '/booking' => '#booking',
            '/about' => '#tentang',
            '/contact' => '#kontak',
        ];

        foreach ($redirects as $url => $anchor) {
            $response = $this->get($url);
            $response->assertRedirect(route('home').$anchor);
        }
    }

    public function test_public_estimation_api_calculates_correctly(): void
    {
        $package = ServicePackage::first();
        $addon = ServiceAddon::first();

        $response = $this->postJson('/api/calculate-estimate', [
            'package_id' => $package ? $package->id : 1,
            'category_id' => 1,
            'addon_ids' => $addon ? [$addon->id] : [],
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'service_name',
            'service_price',
            'total_price',
            'estimated_duration_minutes',
        ]);
    }

    public function test_multi_role_dashboards_accessible(): void
    {
        $roles = [
            'admin@washflow.test' => '/admin/dashboard',
            'kasir@washflow.test' => '/admin/dashboard',
            'budi.petugas@washflow.test' => '/admin/dashboard',
            'owner@washflow.test' => '/admin/dashboard',
            'hendra.customer@washflow.test' => '/customer/dashboard',
        ];

        foreach ($roles as $email => $dashboardUrl) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $response = $this->actingAs($user)->get($dashboardUrl);
                $response->assertStatus(200);
            }
        }
    }

    public function test_admin_submodules_load_successfully(): void
    {
        $admin = User::where('email', 'admin@washflow.test')->first();
        if (!$admin) {
            $this->markTestSkipped('Admin user not seeded.');
        }

        $adminUrls = [
            '/admin/queue',
            '/admin/wash-jobs',
            '/admin/pos',
            '/admin/bookings',
            '/admin/customers',
            '/admin/vehicles',
            '/admin/services',
            '/admin/memberships',
            '/admin/loyalty',
            '/admin/transactions',
            '/admin/reports',
            '/admin/reports/print?type=revenue',
            '/admin/users',
            '/admin/audit-logs',
            '/admin/settings',
        ];

        foreach ($adminUrls as $url) {
            $response = $this->actingAs($admin)->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_customer_portal_submodules_load_successfully(): void
    {
        $customerUser = User::where('email', 'hendra.customer@washflow.test')->first();
        if (!$customerUser) {
            $this->markTestSkipped('Customer user not seeded.');
        }

        $customerUrls = [
            '/customer/vehicles',
            '/customer/bookings',
            '/customer/bookings/create',
            '/customer/membership',
            '/customer/loyalty',
            '/customer/transactions',
            '/customer/profile',
        ];

        foreach ($customerUrls as $url) {
            $response = $this->actingAs($customerUser)->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_end_to_end_washflow_business_cycle(): void
    {
        $customer = Customer::where('phone', '081288881111')->first();
        if (!$customer) {
            $this->markTestSkipped('Customer Hendra not seeded.');
        }

        $vehicle = $customer->vehicles()->first();
        $package = ServicePackage::first();
        $addon = ServiceAddon::first();

        $bookingService = app(BookingService::class);
        $queueService = app(QueueService::class);
        $billingService = app(BillingService::class);

        // 1. Create Booking
        $booking = $bookingService->createBooking([
            'vehicle_id' => $vehicle->id,
            'package_id' => $package->id,
            'addon_ids' => [$addon->id],
            'booking_date' => now()->toDateString(),
            'booking_time' => '10:00',
            'notes' => 'Automated PHPUnit Test',
        ]);
        $this->assertNotNull($booking);
        $this->assertEquals('BOOKED', $booking->status);

        // 2. Check-in to Queue
        $queue = $bookingService->confirmBookingToQueue($booking);
        $this->assertNotNull($queue);
        $this->assertEquals('WAITING', $queue->status);

        // 3. Wash steps
        $washer = User::where('email', 'budi.petugas@washflow.test')->first();
        $washProcess = $queueService->startWashing($queue, $washer);
        $this->assertEquals('WASHING', $washProcess->status);

        $queueService->moveToFinishing($queue);
        $this->assertEquals('FINISHING', $queue->fresh()->status);

        $queueService->completeWashing($queue);
        $this->assertEquals('COMPLETED', $queue->fresh()->status);

        // 4. POS Checkout
        $initialQuota = $customer->activeMembership ? $customer->activeMembership->remaining_quota : null;

        $transaction = $billingService->checkout([
            'vehicle_id' => $vehicle->id,
            'package_id' => $package->id,
            'addon_ids' => [$addon->id],
            'customer_membership_id' => $customer->activeMembership ? $customer->activeMembership->id : null,
            'payment_method' => 'CASH',
            'amount_paid' => 500000,
            'booking_id' => $booking->id,
            'queue_id' => $queue->id,
        ]);

        $this->assertNotNull($transaction);
        $this->assertEquals('PAID', $transaction->payment_status);

        if ($initialQuota !== null && $customer->activeMembership) {
            $this->assertEquals($initialQuota - 1, $customer->activeMembership->fresh()->remaining_quota);
        }
    }
}
