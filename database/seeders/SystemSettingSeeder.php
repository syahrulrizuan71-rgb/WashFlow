<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['setting_key' => 'app_name', 'setting_value' => 'WASHFLOW', 'setting_group' => 'GENERAL'],
            ['setting_key' => 'app_tagline', 'setting_value' => 'Sistem Informasi Manajemen Layanan Cucian Kendaraan Motor dan Mobil', 'setting_group' => 'GENERAL'],
            ['setting_key' => 'company_name', 'setting_value' => 'WASHFLOW Auto Detailing & Car Wash', 'setting_group' => 'COMPANY'],
            ['setting_key' => 'company_address', 'setting_value' => 'Jl. Boulevard Otomotif Raya No. 88, Kebayoran Baru, Jakarta Selatan', 'setting_group' => 'COMPANY'],
            ['setting_key' => 'company_phone', 'setting_value' => '0812-3456-7890', 'setting_group' => 'COMPANY'],
            ['setting_key' => 'company_email', 'setting_value' => 'cs@washflow.id', 'setting_group' => 'COMPANY'],
            ['setting_key' => 'opening_hours', 'setting_value' => 'Setiap Hari (08:00 - 21:00 WIB)', 'setting_group' => 'COMPANY'],
            ['setting_key' => 'receipt_footer_note', 'setting_value' => 'Terima kasih atas kunjungan Anda. Simpan struk ini sebagai bukti pembayaran dan jaminan garansi kilap 24 jam.', 'setting_group' => 'BILLING'],
            ['setting_key' => 'loyalty_washes_for_reward', 'setting_value' => '5', 'setting_group' => 'LOYALTY'],
        ];

        foreach ($settings as $s) {
            SystemSetting::updateOrCreate(['setting_key' => $s['setting_key']], $s);
        }
    }
}
