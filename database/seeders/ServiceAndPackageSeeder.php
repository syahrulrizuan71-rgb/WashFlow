<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\ServicePackageItem;
use App\Models\ServiceAddon;
use Illuminate\Database\Seeder;

class ServiceAndPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. SERVICES DASAR
        $services = [
            [
                'name' => 'Cuci Paket Reguler Mobil',
                'slug' => 'paket-reguler-mobil',
                'type' => 'REGULER',
                'base_price' => 50000,
                'estimated_duration_minutes' => 45,
                'description' => 'Cuci Body + Vacuum Interior + Lap Dashboard + Semir Ban.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Paket Premium Mobil',
                'slug' => 'paket-premium-mobil',
                'type' => 'PREMIUM',
                'base_price' => 80000,
                'estimated_duration_minutes' => 60,
                'description' => 'Cuci Reguler + Detail Sela Pintu + Semir Dashboard Premium + Pembersihan Mesin + Pengharum Kabin.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Paket Super Clean Mobil',
                'slug' => 'paket-super-clean-mobil',
                'type' => 'SUPER_CLEAN',
                'base_price' => 200000,
                'estimated_duration_minutes' => 120,
                'description' => 'Cuci Premium + Engine Cleaning Ringan + Pembersihan Kolong + Jamur Kaca Ringan + Dressing Ban Premium + Polish Waxing.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Motor Bebek / Matic',
                'slug' => 'cuci-motor-bebek',
                'type' => 'MOTOR',
                'base_price' => 15000,
                'estimated_duration_minutes' => 20,
                'description' => 'Cuci busa salju, pembersihan velg, dan semir ban untuk motor bebek/matic kecil.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Motor Besar / Maxi',
                'slug' => 'cuci-motor-besar',
                'type' => 'MOTOR',
                'base_price' => 20000,
                'estimated_duration_minutes' => 25,
                'description' => 'Cuci busa salju menyeluruh, pembersihan sela mesin dan rantai, serta semir ban motor maxi.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Body Mobil (Eksterior Saja)',
                'slug' => 'cuci-body-mobil',
                'type' => 'TAMBAHAN',
                'base_price' => 35000,
                'estimated_duration_minutes' => 25,
                'description' => 'Cuci body luar salju dan semir ban tanpa vacuum interior.',
                'is_active' => true,
            ],
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(['slug' => $srv['slug']], $srv);
        }

        // 2. SERVICE PACKAGES (Katalog Paket dengan Rincian Item)
        $packages = [
            [
                'name' => 'Paket Reguler',
                'slug' => 'paket-reguler',
                'description' => 'Paket cuci standar harian lengkap eksterior dan interior.',
                'target_vehicle_desc' => 'Kecil - Medium & Besar - VIP',
                'price_small_medium' => 50000,
                'price_large_vip' => 75000,
                'estimated_duration_minutes' => 45,
                'is_active' => true,
                'items' => [
                    'Cuci Body',
                    'Vacuum Interior',
                    'Lap Dashboard',
                    'Semir Ban',
                ],
            ],
            [
                'name' => 'Paket Premium',
                'slug' => 'paket-premium',
                'description' => 'Paket cuci mendalam dengan perawatan dashboard dan ruang mesin.',
                'target_vehicle_desc' => 'Kecil - Besar',
                'price_small_medium' => 80000,
                'price_large_vip' => 100000,
                'estimated_duration_minutes' => 60,
                'items' => [
                    'Cuci Reguler',
                    'Detail Sela Pintu',
                    'Semir Dashboard Premium',
                    'Pembersihan Mesin Ringan',
                    'Pengharum Kabin Mewah',
                ],
            ],
            [
                'name' => 'Paket Super Clean',
                'slug' => 'paket-super-clean',
                'description' => 'Paket perawatan totalitas: pembersihan kolong hidrolik, jamur kaca, dan polish waxing mengkilap.',
                'target_vehicle_desc' => 'Semua Jenis Mobil',
                'price_small_medium' => 200000,
                'price_large_vip' => 250000,
                'estimated_duration_minutes' => 120,
                'items' => [
                    'Cuci Premium Lengkap',
                    'Engine Cleaning Ringan',
                    'Pembersihan Kolong Hidrolik',
                    'Jamur Kaca Ringan (Windshield)',
                    'Dressing Ban Premium',
                    'Polish Waxing Body Mengkilap',
                ],
            ],
        ];

        foreach ($packages as $pkgData) {
            $items = $pkgData['items'];
            unset($pkgData['items']);

            $package = ServicePackage::updateOrCreate(['slug' => $pkgData['slug']], $pkgData);

            // Synchronize items
            $package->items()->delete();
            foreach ($items as $itemName) {
                ServicePackageItem::create([
                    'package_id' => $package->id,
                    'item_name' => $itemName,
                ]);
            }
        }

        // 3. SERVICE ADDONS (Layanan Tambahan dari Prompt)
        $addons = [
            [
                'name' => 'Semir Ban Premium',
                'price' => 20000,
                'estimated_duration_minutes' => 10,
                'description' => 'Formula silicone black gloss tahan hingga 2 minggu.',
                'is_active' => true,
            ],
            [
                'name' => 'Semir Dashboard Premium',
                'price' => 20000,
                'estimated_duration_minutes' => 10,
                'description' => 'Melindungi dashboard dari sinar UV dan memberikan efek matte natural.',
                'is_active' => true,
            ],
            [
                'name' => 'Polish Waxing Body',
                'price' => 200000,
                'estimated_duration_minutes' => 60,
                'description' => 'Waxing premium dengan carnauba paste wax untuk kilap wet-look maksimal.',
                'is_active' => true,
            ],
            [
                'name' => 'Pembersihan Mesin (Engine Dressing)',
                'price' => 20000,
                'estimated_duration_minutes' => 20,
                'description' => 'Membersihkan debu oli dan merawat selang karet mesin tetap elastis.',
                'is_active' => true,
            ],
            [
                'name' => 'Pembersihan Kolong (Underbody Wash)',
                'price' => 20000,
                'estimated_duration_minutes' => 20,
                'description' => 'Cuci kolong menggunakan hidrolik untuk menghilangkan lumpur dan pasir.',
                'is_active' => true,
            ],
        ];

        foreach ($addons as $addon) {
            ServiceAddon::updateOrCreate(['name' => $addon['name']], $addon);
        }
    }
}
