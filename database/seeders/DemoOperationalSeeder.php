<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingAddon;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\Service;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WashProcess;
use Illuminate\Database\Seeder;

class DemoOperationalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cust1 = Customer::where('phone', '081288881111')->first(); // Hendra (Fortuner - Sultan)
        $cust2 = Customer::where('phone', '081299992222')->first(); // Siti (Brio & NMAX)
        $cust3 = Customer::where('phone', '081377773333')->first(); // Dani (Avanza)

        $vehFortuner = Vehicle::where('plate_number', 'B 1234 SUL')->first();
        $vehBrio = Vehicle::where('plate_number', 'B 2345 SMR')->first();
        $vehNmax = Vehicle::where('plate_number', 'B 3456 MAX')->first();
        $vehAvanza = Vehicle::where('plate_number', 'B 7890 AVZ')->first();

        $washerBudi = User::where('email', 'budi.petugas@washflow.test')->first();
        $washerAgus = User::where('email', 'agus.petugas@washflow.test')->first();
        $cashier = User::where('email', 'kasir@washflow.test')->first();

        $pkgReguler = ServicePackage::where('slug', 'paket-reguler')->first();
        $pkgPremium = ServicePackage::where('slug', 'paket-premium')->first();
        $srvMotor = Service::where('slug', 'cuci-motor-besar')->first();
        $addonSemirBan = ServiceAddon::where('name', 'LIKE', '%Semir Ban%')->first();
        $addonMesin = ServiceAddon::where('name', 'LIKE', '%Mesin%')->first();

        if (! $cust1 || ! $cust2 || ! $cust3 || ! $vehFortuner || ! $vehBrio || ! $vehNmax || ! $vehAvanza || ! $washerBudi || ! $washerAgus || ! $cashier || ! $pkgReguler || ! $pkgPremium || ! $srvMotor) {
            $this->command?->warn('DemoOperationalSeeder dilewati karena akun pelanggan/staff demo tidak tersedia.');

            return;
        }

        // 1. ANTREAN AKTIF 1: Brio (Siti Rahma) -> SEDANG DICUCI (WASHING) di Bay 1 oleh Budi
        $booking1 = Booking::updateOrCreate(
            ['booking_code' => 'WF-' . date('Ymd') . '-0001'],
            [
                'customer_id' => $cust2->id,
                'vehicle_id' => $vehBrio->id,
                'package_id' => $pkgReguler->id,
                'booking_date' => now()->toDateString(),
                'booking_time' => '09:00:00',
                'estimated_duration_minutes' => 45,
                'estimated_price' => 50000,
                'status' => 'WASHING',
                'notes' => 'Fokus vacuum sela jok depan.',
            ]
        );

        $queue1 = Queue::updateOrCreate(
            ['queue_number' => 'A001', 'queue_date' => now()->toDateString()],
            [
                'booking_id' => $booking1->id,
                'vehicle_id' => $vehBrio->id,
                'is_priority' => false,
                'status' => 'WASHING',
                'called_at' => now()->subMinutes(25),
            ]
        );

        WashProcess::updateOrCreate(
            ['queue_id' => $queue1->id],
            [
                'booking_id' => $booking1->id,
                'washer_user_id' => $washerBudi->id,
                'status' => 'WASHING',
                'started_at' => now()->subMinutes(20),
                'notes' => 'Busa salju selesai, sedang proses pengeringan eksterior.',
            ]
        );

        // 2. ANTREAN AKTIF 2: Fortuner (Hendra Wijaya - MEMBER SULTAN PRIORITAS) -> MENUNGGU (WAITING - PRIORITY)
        $booking2 = Booking::updateOrCreate(
            ['booking_code' => 'WF-' . date('Ymd') . '-0002'],
            [
                'customer_id' => $cust1->id,
                'vehicle_id' => $vehFortuner->id,
                'package_id' => $pkgPremium->id,
                'booking_date' => now()->toDateString(),
                'booking_time' => '09:30:00',
                'estimated_duration_minutes' => 60,
                'estimated_price' => 100000,
                'status' => 'WAITING',
                'notes' => 'MEMBER SULTAN - Antrean VIP Fast Track.',
            ]
        );

        $queue2 = Queue::updateOrCreate(
            ['queue_number' => 'A002', 'queue_date' => now()->toDateString()],
            [
                'booking_id' => $booking2->id,
                'vehicle_id' => $vehFortuner->id,
                'is_priority' => true, // Priority Member Sultan
                'status' => 'WAITING',
            ]
        );

        // 3. ANTREAN AKTIF 3: NMAX (Siti Rahma) -> FINISHING di Bay 2 oleh Agus
        $booking3 = Booking::updateOrCreate(
            ['booking_code' => 'WF-' . date('Ymd') . '-0003'],
            [
                'customer_id' => $cust2->id,
                'vehicle_id' => $vehNmax->id,
                'service_id' => $srvMotor->id,
                'booking_date' => now()->toDateString(),
                'booking_time' => '08:30:00',
                'estimated_duration_minutes' => 25,
                'estimated_price' => 20000,
                'status' => 'FINISHING',
            ]
        );

        $queue3 = Queue::updateOrCreate(
            ['queue_number' => 'M001', 'queue_date' => now()->toDateString()],
            [
                'booking_id' => $booking3->id,
                'vehicle_id' => $vehNmax->id,
                'is_priority' => false,
                'status' => 'FINISHING',
                'called_at' => now()->subMinutes(35),
            ]
        );

        WashProcess::updateOrCreate(
            ['queue_id' => $queue3->id],
            [
                'booking_id' => $booking3->id,
                'washer_user_id' => $washerAgus->id,
                'status' => 'FINISHING',
                'started_at' => now()->subMinutes(30),
                'finishing_at' => now()->subMinutes(5),
                'notes' => 'Poles velg dan dressing ban motor selesai.',
            ]
        );

        // 4. HISTORI TRANSAKSI SELESAI: Avanza (Dani Kusuma) -> LUNAS (PAID)
        $bookingCompleted = Booking::updateOrCreate(
            ['booking_code' => 'WF-' . date('Ymd') . '-0000'],
            [
                'customer_id' => $cust3->id,
                'vehicle_id' => $vehAvanza->id,
                'package_id' => $pkgReguler->id,
                'booking_date' => now()->toDateString(),
                'booking_time' => '08:00:00',
                'estimated_duration_minutes' => 45,
                'estimated_price' => 60000,
                'status' => 'PAID',
            ]
        );

        if ($addonSemirBan) {
            BookingAddon::updateOrCreate(
                ['booking_id' => $bookingCompleted->id, 'addon_id' => $addonSemirBan->id],
                ['price' => $addonSemirBan->price]
            );
        }

        $trx1 = Transaction::updateOrCreate(
            ['invoice_number' => 'WF-INV-' . date('Ymd') . '-0001'],
            [
                'booking_id' => $bookingCompleted->id,
                'customer_id' => $cust3->id,
                'vehicle_id' => $vehAvanza->id,
                'cashier_user_id' => $cashier->id,
                'subtotal_service' => 50000,
                'subtotal_addons' => 20000,
                'vehicle_surcharge' => 10000, // MPV Surcharge
                'discount_amount' => 0,
                'reward_deduction' => 0,
                'grand_total' => 80000,
                'payment_status' => 'PAID',
                'payment_method' => 'QRIS',
                'notes' => 'Pembayaran via QRIS Statis Kasir.',
            ]
        );

        TransactionItem::updateOrCreate(
            ['transaction_id' => $trx1->id, 'item_name' => 'Paket Reguler Mobil (Avanza)'],
            [
                'item_type' => 'PACKAGE',
                'price' => 50000,
                'quantity' => 1,
                'subtotal' => 50000,
            ]
        );

        TransactionItem::updateOrCreate(
            ['transaction_id' => $trx1->id, 'item_name' => 'Surcharge MPV / Medium Car'],
            [
                'item_type' => 'SERVICE',
                'price' => 10000,
                'quantity' => 1,
                'subtotal' => 10000,
            ]
        );

        TransactionItem::updateOrCreate(
            ['transaction_id' => $trx1->id, 'item_name' => 'Semir Ban Premium Add-on'],
            [
                'item_type' => 'ADDON',
                'price' => 20000,
                'quantity' => 1,
                'subtotal' => 20000,
            ]
        );

        Payment::updateOrCreate(
            ['transaction_id' => $trx1->id],
            [
                'payment_method' => 'QRIS',
                'amount_paid' => 80000,
                'change_amount' => 0,
                'reference_number' => 'QRIS-NMD-' . rand(100000, 999999),
                'paid_at' => now()->subMinutes(15),
            ]
        );
    }
}
