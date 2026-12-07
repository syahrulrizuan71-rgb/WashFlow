@extends('layouts.customer')

@section('title', 'Dashboard Pelanggan — WASHFLOW')

@section('content')
<div class="space-y-6 sm:space-y-8 lg:space-y-10">
    
    <!-- GREETING & QUICK STATS -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Halo, {{ $customer->name }}</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">Selamat datang di portal membership dan pelacakan cucian kendaraan Anda.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('customer.bookings.create') }}" class="w-full sm:w-auto px-5 py-2.5 sm:py-3 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-bold text-xs sm:text-sm shadow-md shadow-amber-500/20 flex items-center justify-center gap-2 transition">
                <i data-lucide="calendar-check" class="w-4 h-4"></i>
                <span>Booking Cuci Sekarang</span>
            </a>
        </div>
    </div>

    <!-- ONGOING WASHING / ACTIVE BOOKING BANNER -->
    @if($activeBooking)
    <div class="glass-panel p-5 sm:p-7 rounded-2xl sm:rounded-3xl border border-amber-500/40 relative overflow-hidden bg-gradient-to-r from-amber-500/10 via-slate-900 to-slate-900 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                    </span>
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-amber-400">Pencucian Sedang Berlangsung</span>
                </div>
                <h3 class="text-lg sm:text-2xl font-black text-white font-mono">{{ $activeBooking->vehicle->plate_number }} ({{ $activeBooking->vehicle->brand }} {{ $activeBooking->vehicle->model }})</h3>
                <p class="text-xs sm:text-sm text-slate-300">
                    Layanan: <strong>{{ $activeBooking->package->name ?? ($activeBooking->service->name ?? 'Cuci Kendaraan') }}</strong> • Status: 
                    <span class="px-2.5 py-0.5 rounded-lg bg-amber-400/20 text-amber-400 font-bold uppercase text-[10px] sm:text-xs">{{ $activeBooking->status }}</span>
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('customer.bookings.tracking', $activeBooking->booking_code) }}" class="w-full sm:w-auto px-5 py-2.5 sm:py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-xs sm:text-sm shadow-md shadow-amber-500/20 flex items-center justify-center gap-2 transition">
                    <i data-lucide="activity" class="w-4 h-4"></i>
                    <span>Lihat Live Progress</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- 3 KARTU STATUS: MEMBERSHIP, LOYALTY, KENDARAAN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 lg:gap-8">
        
        <!-- 1. KARTU MEMBERSHIP DIGITAL -->
        <div class="glass-panel p-5 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-800/80 flex flex-col justify-between relative overflow-hidden space-y-5">
            @if($activeMembership)
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-amber-400/10 text-amber-400 border border-amber-400/20">
                            {{ $activeMembership->plan->name }}
                        </span>
                        @if($activeMembership->plan->is_priority_queue)
                            <span class="text-[10px] sm:text-xs font-bold text-purple-400 flex items-center gap-1">
                                <i data-lucide="crown" class="w-3.5 h-3.5"></i>
                                <span>VIP Fast-Track</span>
                            </span>
                        @endif
                    </div>

                    <div>
                        <span class="text-xs sm:text-sm text-slate-400">Sisa Kuota Cuci:</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-3xl sm:text-4xl font-black text-white font-['Outfit']">{{ $activeMembership->remaining_quota }}</span>
                            <span class="text-xs sm:text-sm text-slate-400 font-medium">/ {{ $activeMembership->total_quota }}x Cuci</span>
                        </div>
                    </div>

                    <div class="w-full bg-slate-950 rounded-full h-2.5 overflow-hidden border border-slate-800">
                        <div class="bg-gradient-to-r from-amber-400 to-amber-500 h-2.5 rounded-full"
                            style="width: {{ ($activeMembership->remaining_quota / $activeMembership->total_quota) * 100 }}%;"></div>
                    </div>

                    <p class="text-xs text-slate-400">
                        Masa berlaku s/d: <strong class="text-slate-200">{{ $activeMembership->expiry_date->isoFormat('D MMMM Y') }}</strong>
                    </p>
                </div>

                <div class="pt-4 border-t border-slate-800">
                    <a href="{{ route('customer.membership') }}" class="text-xs sm:text-sm font-semibold text-amber-400 hover:underline flex items-center justify-between">
                        <span>Detail Riwayat Pemakaian</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-slate-800 text-slate-400">
                        Membership
                    </span>
                    <h4 class="text-base sm:text-lg font-bold text-white font-['Outfit']">Belum Ada Membership Aktif</h4>
                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                        Beli paket Member Hemat / Super Hemat / Sultan untuk mendapatkan potongan harga cuci dan prioritas antrean.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-800">
                    <a href="{{ route('customer.membership') }}" class="text-xs sm:text-sm font-bold text-amber-400 hover:underline flex items-center gap-1">
                        <span>Lihat Pilihan Paket Membership</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            @endif
        </div>

        <!-- 2. STAMP LOYALTY -->
        <div class="glass-panel p-5 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-800/80 flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        Loyalty Stamp
                    </span>
                    <span class="text-xs sm:text-sm text-amber-400 font-bold font-mono">{{ $loyalty->current_stamps }} / 5 Stamp</span>
                </div>

                <div>
                    <span class="text-xs sm:text-sm text-slate-400">Progress Cuci Gratis:</span>
                    <div class="grid grid-cols-5 gap-2 mt-2.5">
                        @for($i = 1; $i <= 5; $i++)
                            <div class="h-9 sm:h-10 rounded-xl flex items-center justify-center text-xs font-black
                                {{ $i <= $loyalty->current_stamps ? 'bg-amber-400 text-slate-950 shadow-sm shadow-amber-400/30' : 'bg-slate-950 border border-slate-800 text-slate-600' }}">
                                @if($i <= $loyalty->current_stamps)
                                    <i data-lucide="check" class="w-4 h-4"></i>
                                @elseif($i == 5)
                                    <i data-lucide="gift" class="w-4 h-4"></i>
                                @else
                                    {{ $i }}
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>

                @if($loyalty->availableRewards->isNotEmpty())
                    <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-xs text-emerald-300 flex items-center gap-2">
                        <i data-lucide="award" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                        <span>{{ $loyalty->availableRewards->count() }}x Voucher Cuci Gratis Siap Pakai!</span>
                    </div>
                @else
                    <p class="text-xs text-slate-400">
                        Tersisa <strong class="text-amber-400">{{ 5 - $loyalty->current_stamps }}x cuci lagi</strong> untuk mendapatkan voucher gratis!
                    </p>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-800">
                <a href="{{ route('customer.loyalty') }}" class="text-xs sm:text-sm font-semibold text-emerald-400 hover:underline flex items-center justify-between">
                    <span>Lihat Voucher Reward Saya</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

        <!-- 3. KENDARAAN TERDAFTAR -->
        <div class="glass-panel p-5 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-800/80 flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20">
                        Garasi Saya
                    </span>
                    <span class="text-xs sm:text-sm text-slate-400">{{ $vehicles->count() }} Terdaftar</span>
                </div>

                <div class="space-y-2.5">
                    @forelse($vehicles->take(3) as $v)
                    <div class="p-3 rounded-xl bg-slate-950/70 border border-slate-800/80 flex items-center justify-between text-xs sm:text-sm">
                        <div>
                            <span class="font-mono font-bold text-white block">{{ $v->plate_number }}</span>
                            <span class="text-[11px] text-slate-400">{{ $v->brand }} {{ $v->model }}</span>
                        </div>
                        <span class="text-[10px] sm:text-xs text-amber-400 font-semibold px-2.5 py-0.5 rounded-lg bg-amber-400/10">{{ $v->category->type ?? 'MOBIL' }}</span>
                    </div>
                    @empty
                    <p class="text-xs sm:text-sm text-slate-400 italic py-2">Belum ada kendaraan yang ditambahkan.</p>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800">
                <a href="{{ route('customer.vehicles') }}" class="text-xs sm:text-sm font-semibold text-blue-400 hover:underline flex items-center justify-between">
                    <span>Kelola Semua Kendaraan</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- TRANSAKSI TERAKHIR -->
    <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-slate-800/80">
        <div class="flex items-center justify-between mb-5 sm:mb-6">
            <h3 class="text-base sm:text-lg font-bold text-white font-['Outfit']">Riwayat Transaksi Terakhir</h3>
            <a href="{{ route('customer.transactions') }}" class="text-xs sm:text-sm font-semibold text-amber-400 hover:underline flex items-center gap-1">
                <span>Lihat Semua</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="overflow-x-auto no-scrollbar touch-scroll">
            <table class="w-full text-left text-xs sm:text-sm min-w-[650px]">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">No. Invoice</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Kendaraan</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Layanan</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Total Bayar</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Metode</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Tanggal</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($recentTransactions as $trx)
                    <tr class="hover:bg-slate-800/30 transition">
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 font-mono font-bold text-amber-400 whitespace-nowrap">{{ $trx->invoice_number }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-slate-200 whitespace-nowrap">{{ $trx->vehicle->plate_number ?? '-' }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-slate-300">{{ $trx->items->first()?->item_name ?? 'Layanan Cuci' }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 font-mono font-bold text-white whitespace-nowrap">Rp{{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 font-semibold text-[10px] sm:text-xs">{{ $trx->payment_method }}</span>
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-slate-400 whitespace-nowrap">{{ $trx->created_at->isoFormat('D MMM Y, HH:mm') }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-right whitespace-nowrap">
                            <a href="{{ route('customer.transactions.receipt', $trx->invoice_number) }}" class="px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-medium transition">
                                Struk Nota
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-500 italic">Belum ada riwayat transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
