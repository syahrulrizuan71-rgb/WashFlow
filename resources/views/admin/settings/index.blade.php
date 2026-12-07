@extends('layouts.admin')

@section('title', 'Pengaturan Profil Usaha & Sistem — WASHFLOW')
@section('page_title', 'Konfigurasi Sistem')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div>
        <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
            <i data-lucide="sliders" class="w-5 h-5 text-emerald-600"></i>
            Pengaturan Usaha &amp; Parameter Sistem
        </h2>
        <p class="text-xs text-gray-500 mt-0.5">Konfigurasi data identitas bengkel, struk kasir, jam operasional, dan parameter loyalitas.</p>
    </div>

    <!-- Settings Form -->
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf

        <!-- 1. IDENTITAS USAHA -->
        <div class="dx-card p-5 sm:p-6 space-y-5">
            <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2 border-b border-gray-200 pb-3.5">
                <i data-lucide="store" class="w-4 h-4 text-emerald-600"></i>
                Identitas Usaha &amp; Kontak Publik
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Usaha / Brand</label>
                    <input type="text" name="company_name" value="{{ $settings['company_name']->setting_value ?? 'WASHFLOW Car & Motor Wash' }}" required class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tagline Slogan</label>
                    <input type="text" name="company_tagline" value="{{ $settings['company_tagline']->setting_value ?? 'Kilau Sempurna & Layanan Prioritas' }}" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor WhatsApp / Hotline</label>
                    <input type="text" name="company_phone" value="{{ $settings['company_phone']->setting_value ?? '+62 812-3456-7890' }}" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Email Resmi</label>
                    <input type="email" name="company_email" value="{{ $settings['company_email']->setting_value ?? 'info@washflow.test' }}" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Lengkap Workshop</label>
                <textarea name="company_address" rows="2" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">{{ $settings['company_address']->setting_value ?? 'Jl. Otista Raya No. 88, Jakarta Timur' }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jam Operasional Cuci</label>
                <input type="text" name="operating_hours" value="{{ $settings['operating_hours']->setting_value ?? 'Setiap Hari: 07.00 - 21.00 WIB' }}" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
            </div>
        </div>

        <!-- 2. PARAMETER LOYALITAS & ANTREAN -->
        <div class="dx-card p-5 sm:p-6 space-y-5">
            <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2 border-b border-gray-200 pb-3.5">
                <i data-lucide="crown" class="w-4 h-4 text-emerald-600"></i>
                Parameter Loyalitas &amp; Antrean Sultan
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jumlah Stamp Target Reward (Cuci)</label>
                    <input type="number" name="loyalty_stamps_required" value="{{ $settings['loyalty_stamps_required']->setting_value ?? 5 }}" min="1" max="20" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
                    <span class="text-[11px] text-gray-400 mt-1 block">Default: 5x cuci berbayar menghasilkan 1 voucher kupon cuci gratis.</span>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nilai Potongan Voucher Reward (Rp)</label>
                    <input type="number" name="loyalty_reward_discount" value="{{ $settings['loyalty_reward_discount']->setting_value ?? 50000 }}" min="0" step="5000" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
                    <span class="text-[11px] text-gray-400 mt-1 block">Maksimal potongan yang diberikan per voucher reward.</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pesan Footer Struk Kasir (Thermal Receipt)</label>
                <textarea name="thermal_receipt_footer" rows="2" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">{{ $settings['thermal_receipt_footer']->setting_value ?? 'Terima kasih atas kunjungan Anda! Rawat kilau kendaraan Anda bersama WashFlow.' }}</textarea>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex items-center justify-end pt-1">
            <button type="submit" class="dx-btn-primary w-full sm:w-auto px-6 py-3 text-xs sm:text-sm rounded-lg">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Simpan Semua Pengaturan</span>
            </button>
        </div>
    </form>
</div>
@endsection
