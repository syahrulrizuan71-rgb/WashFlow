<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Member Hemat',
                'slug' => 'member-hemat',
                'price' => 200000,
                'total_quota' => 5,
                'bonus_quota' => 0,
                'duration_months' => 3,
                'surcharge_large_vehicle' => 50000, // Large MPV / SUV tambahan Rp50.000
                'is_priority_queue' => false,
                'allowed_vehicle_types' => 'City Car / MPV',
                'benefits_description' => '5x Cuci Reguler Mobil (Harga normal Rp250.000, Hemat Rp50.000). Masa berlaku 3 bulan.',
                'is_active' => true,
            ],
            [
                'name' => 'Member Super Hemat',
                'slug' => 'member-super-hemat',
                'price' => 450000,
                'total_quota' => 10,
                'bonus_quota' => 1, // Total 11x kuota
                'duration_months' => 6,
                'surcharge_large_vehicle' => 100000, // Large MPV / SUV tambahan Rp100.000
                'is_priority_queue' => false,
                'allowed_vehicle_types' => 'Semua Jenis Mobil',
                'benefits_description' => '10x Cuci Reguler + GRATIS 1x Cuci Reguler (Total 11x). Harga normal Rp550.000, Hemat Rp100.000. Masa berlaku 6 bulan.',
                'is_active' => true,
            ],
            [
                'name' => 'Member Sultan',
                'slug' => 'member-sultan',
                'price' => 700000,
                'total_quota' => 10,
                'bonus_quota' => 0,
                'duration_months' => 6,
                'surcharge_large_vehicle' => 0, // Sudah include untuk Large MPV & SUV
                'is_priority_queue' => true, // Prioritas antrean
                'allowed_vehicle_types' => 'Large MPV & SUV / VIP',
                'benefits_description' => '10x Cuci Paket Premium + 1x Engine Cleaning Gratis + JALUR PRIORITAS ANTREAN (VIP FAST-TRACK). Masa berlaku 6 bulan.',
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
