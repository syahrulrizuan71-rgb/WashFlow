@extends('layouts.customer')

@section('title', 'Program Loyalitas & Voucher Reward — WASHFLOW')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8 lg:space-y-10">
    <div>
        <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Stamp Loyalitas & Reward Saya</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Kumpulkan 5 stamp untuk mendapatkan kupon gratis cuci paket reguler.</p>
    </div>

    <!-- KARTU STAMP INTERAKTIF -->
    <div class="glass-panel p-6 sm:p-8 lg:p-10 rounded-2xl sm:rounded-3xl border border-slate-800/80 space-y-6 sm:space-y-8 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-4 sm:pb-5">
            <div>
                <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-amber-400">Status Stamp Aktif</span>
                <h3 class="text-lg sm:text-xl font-bold text-white font-['Outfit'] mt-0.5">Kartu Digital Stamp Pelanggan</h3>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs sm:text-sm text-slate-400">Total Cuci Lunas:</span>
                <span class="px-3 py-1.5 rounded-xl bg-amber-400/10 text-amber-400 font-black font-mono text-xs sm:text-sm border border-amber-400/20">
                    {{ $loyalty->total_paid_washes }}x Cuci
                </span>
            </div>
        </div>

        <!-- 5 STAMP METER -->
        <div class="grid grid-cols-5 gap-2 sm:gap-4">
            @for($i = 1; $i <= 5; $i++)
                @php
                    $isFilled = $i <= $loyalty->current_stamps;
                    $isRewardSlot = ($i == 5);
                @endphp
                <div class="h-20 sm:h-28 rounded-xl sm:rounded-2xl flex flex-col items-center justify-center text-center p-2 sm:p-3 transition-all
                    {{ $isFilled ? 'bg-amber-400 text-slate-950 shadow-lg shadow-amber-400/20 font-black scale-105' : 'bg-slate-950 border border-slate-800 text-slate-500' }}
                    {{ $isRewardSlot && !$isFilled ? 'border-dashed border-amber-500/50 bg-amber-500/5 text-amber-400 animate-pulse' : '' }}">
                    
                    @if($isFilled)
                        <i data-lucide="check" class="w-6 h-6 sm:w-8 sm:h-8"></i>
                        <span class="text-[9px] sm:text-xs font-extrabold uppercase mt-1">Cuci #{{ $i }}</span>
                    @elseif($isRewardSlot)
                        <i data-lucide="gift" class="w-6 h-6 sm:w-8 sm:h-8 text-amber-300"></i>
                        <span class="text-[8px] sm:text-[10px] font-extrabold uppercase mt-1 text-amber-300">GRATIS 1X</span>
                    @else
                        <span class="text-base sm:text-xl font-bold font-mono">{{ $i }}</span>
                        <span class="text-[8px] sm:text-[10px] text-slate-600 uppercase mt-1">Belum</span>
                    @endif
                </div>
            @endfor
        </div>

        <div class="p-4 sm:p-5 rounded-2xl bg-slate-950/70 border border-slate-800 text-xs sm:text-sm text-slate-300 flex flex-col sm:flex-row items-center justify-between gap-3">
            <span>Progress Anda: <strong class="text-white">{{ $loyalty->current_stamps }} / 5 Stamp</strong></span>
            <span class="text-amber-400 font-bold text-center sm:text-right">
                @if($loyalty->current_stamps >= 5)
                    <i data-lucide="award" class="w-4 h-4 inline-block mr-1"></i> Selamat! Reward Gratis Cuci Terbuka!
                @else
                    {{ 5 - $loyalty->current_stamps }}x cuci lagi untuk mendapatkan reward!
                @endif
            </span>
        </div>
    </div>

    <!-- DAFTAR VOUCHER REWARD -->
    <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-slate-800/80 space-y-5 sm:space-y-6">
        <h3 class="text-base sm:text-lg font-bold text-white font-['Outfit'] border-b border-slate-800 pb-3.5">Koleksi Kupon Voucher Saya</h3>

        <div class="space-y-3.5">
            @forelse($loyalty->rewards as $rwd)
            <div class="p-4 sm:p-5 rounded-2xl bg-slate-950/70 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 hover:border-slate-700 transition">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2.5">
                        <span class="font-mono font-bold text-amber-400 text-xs sm:text-sm">{{ $rwd->reward_code }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider
                            {{ $rwd->status === 'AVAILABLE' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-slate-800 text-slate-400' }}">
                            {{ $rwd->status }}
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm font-bold text-white">{{ $rwd->title }}</p>
                    <p class="text-xs text-slate-400">Nilai Diskon: Rp{{ number_format($rwd->reward_value, 0, ',', '.') }} • Berlaku s/d: {{ $rwd->expiry_date ? $rwd->expiry_date->isoFormat('D MMMM Y') : 'Tanpa Batas' }}</p>
                </div>

                <div class="shrink-0">
                    @if($rwd->status === 'AVAILABLE')
                        <span class="px-4 py-2 rounded-xl bg-amber-400/20 text-amber-400 text-xs font-bold border border-amber-400/30 block sm:inline-block text-center">
                            Tunjukkan ke Kasir
                        </span>
                    @else
                        <span class="text-xs text-slate-500 italic">Sudah Diklaim</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-8 text-slate-500 text-xs sm:text-sm italic">
                Belum ada voucher reward yang diterbitkan. Tingkatkan frekuensi cuci Anda!
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
