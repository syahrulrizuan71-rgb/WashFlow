<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\BookingAddon;
use App\Models\Customer;
use App\Models\Queue;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Models\WashProcess;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Menghitung estimasi harga dan durasi pengerjaan di backend
     */
    public function calculateEstimations(int $categoryId, ?int $packageId = null, ?int $serviceId = null, array $addonIds = []): array
    {
        $category = VehicleCategory::find($categoryId);
        $surcharge = $category ? (float) $category->surcharge_amount : 0;
        $totalPrice = 0;
        $totalMinutes = 0;
        $serviceName = '';

        if ($packageId) {
            $package = ServicePackage::find($packageId);
            if ($package) {
                $serviceName = $package->name;
                $isLarge = $category && in_array($category->type, ['MOBIL']) && (str_contains(strtolower($category->name), 'large') || str_contains(strtolower($category->name), 'suv') || str_contains(strtolower($category->name), 'vip'));
                $packagePrice = $isLarge ? (float)$package->price_large_vip : (float)$package->price_small_medium;
                $totalPrice += $packagePrice;
                $totalMinutes += (int)$package->estimated_duration_minutes;
            }
        } elseif ($serviceId) {
            $service = Service::find($serviceId);
            if ($service) {
                $serviceName = $service->name;
                $totalPrice += (float)$service->base_price + $surcharge;
                $totalMinutes += (int)$service->estimated_duration_minutes;
            }
        }

        $addons = ServiceAddon::whereIn('id', $addonIds)->get();
        $addonsPrice = 0;
        $addonsMinutes = 0;
        $addonDetails = [];

        foreach ($addons as $addon) {
            $addonsPrice += (float)$addon->price;
            $addonsMinutes += (int)$addon->estimated_duration_minutes;
            $addonDetails[] = [
                'id' => $addon->id,
                'name' => $addon->name,
                'price' => (float)$addon->price,
            ];
        }

        $totalPrice += $addonsPrice;
        $totalMinutes += $addonsMinutes;

        return [
            'service_name' => $serviceName,
            'service_price' => $totalPrice - $addonsPrice,
            'surcharge' => $surcharge,
            'addons_price' => $addonsPrice,
            'addons' => $addonDetails,
            'total_price' => $totalPrice,
            'estimated_duration_minutes' => max(20, $totalMinutes),
        ];
    }

    /**
     * Membuat reservasi booking baru
     */
    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $vehicle = Vehicle::with('category', 'customer')->findOrFail($data['vehicle_id']);
            $customer = $vehicle->customer;

            $estimations = $this->calculateEstimations(
                $vehicle->category_id,
                $data['package_id'] ?? null,
                $data['service_id'] ?? null,
                $data['addon_ids'] ?? []
            );

            $bookingCode = Booking::generateUniqueBookingCode();

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'service_id' => $data['service_id'] ?? null,
                'package_id' => $data['package_id'] ?? null,
                'booking_date' => $data['booking_date'],
                'booking_time' => $data['booking_time'],
                'estimated_duration_minutes' => $estimations['estimated_duration_minutes'],
                'estimated_price' => $estimations['total_price'],
                'status' => 'BOOKED',
                'notes' => $data['notes'] ?? null,
            ]);

            if (!empty($data['addon_ids'])) {
                $addons = ServiceAddon::whereIn('id', $data['addon_ids'])->get();
                foreach ($addons as $addon) {
                    BookingAddon::create([
                        'booking_id' => $booking->id,
                        'addon_id' => $addon->id,
                        'price' => $addon->price,
                    ]);
                }
            }

            AuditLog::log(
                'CREATE',
                'BOOKING',
                "Booking baru dibuat: {$booking->booking_code} untuk kendaraan {$vehicle->plate_number} ({$customer->name})",
                null,
                $booking->toArray()
            );

            return $booking;
        });
    }

    /**
     * Konfirmasi booking ke antrean (Check-in saat tiba di lokasi)
     */
    public function confirmBookingToQueue(Booking $booking): Queue
    {
        return DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'WAITING']);

            $vehicle = $booking->vehicle->load('category', 'customer.memberships.plan');
            $customer = $vehicle->customer;

            // Cek apakah customer memiliki Member Sultan aktif untuk antrean prioritas
            $hasPriority = false;
            $activeMembership = $customer->activeMembership;
            if ($activeMembership && $activeMembership->plan && $activeMembership->plan->is_priority_queue) {
                $hasPriority = true;
            }

            $vehicleType = $vehicle->category ? $vehicle->category->type : 'MOBIL';
            $queueNumber = Queue::generateQueueNumber($vehicleType);

            $queue = Queue::create([
                'queue_number' => $queueNumber,
                'booking_id' => $booking->id,
                'vehicle_id' => $vehicle->id,
                'queue_date' => now()->toDateString(),
                'is_priority' => $hasPriority,
                'status' => 'WAITING',
            ]);

            WashProcess::create([
                'queue_id' => $queue->id,
                'booking_id' => $booking->id,
                'status' => 'WAITING',
            ]);

            AuditLog::log(
                'CHECK_IN',
                'QUEUE',
                "Kendaraan {$vehicle->plate_number} masuk antrean {$queueNumber}" . ($hasPriority ? ' [PRIORITAS SULTAN]' : ''),
                ['booking_status' => 'BOOKED'],
                ['booking_status' => 'WAITING', 'queue_number' => $queueNumber]
            );

            return $queue;
        });
    }

    /**
     * Batalkan booking
     */
    public function cancelBooking(Booking $booking, string $reason): bool
    {
        return DB::transaction(function () use ($booking, $reason) {
            $booking->update([
                'status' => 'CANCELLED',
                'cancelled_reason' => $reason,
                'cancelled_at' => now(),
            ]);

            if ($booking->queue) {
                $booking->queue->update(['status' => 'CANCELLED']);
            }

            AuditLog::log(
                'CANCEL',
                'BOOKING',
                "Booking {$booking->booking_code} dibatalkan. Alasan: {$reason}",
                ['status' => $booking->getOriginal('status')],
                ['status' => 'CANCELLED', 'reason' => $reason]
            );

            return true;
        });
    }
}
