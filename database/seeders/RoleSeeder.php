<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrator dengan akses penuh ke seluruh modul sistem WashFlow.',
            ],
            [
                'name' => 'Kasir / Operator',
                'slug' => 'cashier',
                'description' => 'Operator kasir untuk check-in booking, antrean, transaksi POS, membership, dan cetak struk.',
            ],
            [
                'name' => 'Petugas Cuci',
                'slug' => 'washer',
                'description' => 'Petugas lapangan yang mengambil antrean kendaraan dan memperbarui status pengerjaan cuci.',
            ],
            [
                'name' => 'Owner / Pimpinan',
                'slug' => 'owner',
                'description' => 'Pemilik bisnis untuk pemantauan performa usaha, dashboard omset, dan laporan analitik.',
            ],
            [
                'name' => 'Customer',
                'slug' => 'customer',
                'description' => 'Pelanggan untuk booking daring, pelacakan progress cuci, membership, dan reward loyalitas.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
