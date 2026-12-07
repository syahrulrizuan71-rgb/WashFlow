@extends('layouts.customer')

@section('title', 'Membership & Kuota Digital — WASHFLOW')

@section('content')
<div class="space-y-6 sm:space-y-8 lg:space-y-10">
    <div>
        <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Membership Saya</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Pantau sisa kuota cuci digital, masa berlaku langganan, dan riwayat pemotongan kuota.</p>
    </div>

    <!-- KARTU MEMBERSHIP AKTIF -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 lg:gap-8">
        @forelse($memberships as $m)
        <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border {{ $m->status === 'ACTIVE' ? 'border-amber-500/40 bg-gradient-to-br from-amber-500/10 via-slate-900 to-slate-900 shadow-xl' : 'border-slate-800/80' }} flex flex-col justify-between space-y-6">
            <div class="space-y-5 sm:space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-amber-400 block">{{ $m->plan->name }}</span>
                        <span class="text-[10px] sm:text-xs text-slate-400">Dimulai: {{ $m->start_date->isoFormat('D MMM Y') }}</span>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[10px] sm:text-xs font-extrabold uppercase tracking-wider
                        {{ $m->status === 'ACTIVE' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-slate-800 text-slate-400' }}">
                        {{ $m->status }}
                    </span>
                </div>

                <!-- KUOTA METER -->
                <div class="p-4 sm:p-5 rounded-2xl bg-slate-950/70 border border-slate-800 space-y-2.5">
                    <div class="flex justify-between items-baseline">
                        <span class="text-xs sm:text-sm text-slate-400">Sisa Kuota:</span>
                        <span class="text-2xl sm:text-3xl font-black text-white font-mono">{{ $m->remaining_quota }} <span class="text-xs sm:text-sm text-slate-400 font-sans">/ {{ $m->total_quota }}x Cuci</span></span>
                    </div>
                    <div class="w-full bg-slate-900 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-amber-400 h-2.5 rounded-full" style="width: {{ ($m->remaining_quota / $m->total_quota) * 100 }}%;"></div>
                    </div>
                </div>

                <div class="space-y-2.5 text-xs sm:text-sm text-slate-300">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Kendaraan:</span>
                        <span class="font-bold text-white truncate max-w-[200px]">{{ $m->vehicle ? $m->vehicle->plate_number . ' (' . $m->vehicle->brand . ')' : 'Semua Kendaraan' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Kedaluwarsa:</span>
                        <span class="font-bold {{ $m->expiry_date->isPast() ? 'text-rose-400' : 'text-slate-200' }}">
                            {{ $m->expiry_date->isoFormat('D MMMM Y') }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Prioritas Antrean:</span>
                        <span class="font-bold {{ $m->plan->is_priority_queue ? 'text-purple-400' : 'text-slate-400' }}">
                            {{ $m->plan->is_priority_queue ? 'VIP Fast Track' : 'Reguler' }}
                        </span>
                    </div>
                </div>

                <!-- RIWAYAT PEMAKAIAN -->
                @if($m->usages->isNotEmpty())
                <div class="pt-4 border-t border-slate-800">
                    <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">Riwayat Penggunaan Kuota:</p>
                    <div class="space-y-2 max-h-40 overflow-y-auto no-scrollbar pr-1 text-xs sm:text-sm">
                        @foreach($m->usages as $u)
                        <div class="p-2.5 rounded-xl bg-slate-950/60 border border-slate-800/80 flex items-center justify-between text-xs">
                            <div>
                                <span class="text-slate-200 font-medium block">{{ $u->service_name ?? 'Cuci Reguler' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $u->used_at->isoFormat('D MMM Y, HH:mm') }}</span>
                            </div>
                            <span class="font-mono text-amber-400 font-bold">{{ $u->quota_before }} &rarr; {{ $u->quota_after }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full glass-panel p-8 sm:p-14 rounded-2xl sm:rounded-3xl border border-slate-800/80 text-center space-y-4 sm:space-y-5">
            <div class="w-16 h-16 rounded-2xl bg-slate-900 border border-slate-800 text-slate-400 flex items-center justify-center text-xl mx-auto">
                <i data-lucide="crown" class="w-8 h-8 text-amber-400"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-white font-['Outfit']">Belum Ada Membership Terdaftar</h3>
            <p class="text-xs sm:text-sm text-slate-400 max-w-sm mx-auto">Beli paket membership di kasir atau pesan paket untuk menikmati harga jauh lebih hemat.</p>
        </div>
        @endforelse
    </div>

    <!-- KATALOG PAKET MEMBERSHIP YANG TERSEDIA -->
    <div class="pt-6 sm:pt-8">
        <h2 class="text-lg sm:text-xl font-bold text-white font-['Outfit'] mb-5 sm:mb-6">Pilihan Paket Membership Tersedia</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 lg:gap-8">
            @foreach($availablePlans as $plan)
            <div class="glass-panel p-5 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-800/80 flex flex-col justify-between space-y-5">
                <div class="space-y-3.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] sm:text-xs font-bold text-amber-400 uppercase tracking-wider">{{ $plan->allowed_vehicle_types }}</span>
                        <span class="text-[10px] sm:text-xs text-slate-400 font-mono">{{ $plan->duration_months }} Bulan</span>
                    </div>
                    <h3 class="text-lg sm:text-xl font-black text-white font-['Outfit']">{{ $plan->name }}</h3>
                    <p class="text-xl sm:text-2xl font-black text-amber-400 font-mono">Rp{{ number_format($plan->price, 0, ',', '.') }}</p>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">{{ $plan->benefits_description }}</p>
                </div>
                <div class="pt-4 border-t border-slate-800">
                    <p class="text-xs text-slate-400 text-center">Beli paket di kasir saat kedatangan cuci berikutnya.</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
