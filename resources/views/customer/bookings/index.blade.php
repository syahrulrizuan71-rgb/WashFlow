@extends('layouts.customer')

@section('title', 'Riwayat & Jadwal Booking — WASHFLOW')

@section('content')
<div class="space-y-6 sm:space-y-8 lg:space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Jadwal & Riwayat Booking</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">Pantau seluruh reservasi cuci aktif dan riwayat pengerjaan kendaraan Anda.</p>
        </div>
        <a href="{{ route('customer.bookings.create') }}" class="w-full sm:w-auto px-5 py-2.5 sm:py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-xs sm:text-sm shadow-md shadow-amber-500/20 flex items-center justify-center gap-2 transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Booking Cuci Baru</span>
        </a>
    </div>

    <!-- TABEL BOOKING -->
    <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-slate-800/80">
        <div class="overflow-x-auto no-scrollbar touch-scroll">
            <table class="w-full text-left text-xs sm:text-sm min-w-[650px]">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Kode Booking</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Kendaraan</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Paket Layanan</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Tanggal & Jam</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Estimasi Biaya</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Status</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($bookings as $b)
                    <tr class="hover:bg-slate-800/30 transition">
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 font-mono font-bold text-amber-400 whitespace-nowrap">{{ $b->booking_code }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4">
                            <span class="font-bold text-white block">{{ $b->vehicle->plate_number }}</span>
                            <span class="text-[11px] text-slate-400 block mt-0.5">{{ $b->vehicle->brand }} {{ $b->vehicle->model }}</span>
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-slate-300 font-medium">
                            {{ $b->package->name ?? ($b->service->name ?? 'Cuci Kendaraan') }}
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-slate-300 whitespace-nowrap">
                            {{ $b->booking_date->isoFormat('D MMM Y') }} • {{ substr($b->booking_time, 0, 5) }} WIB
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 font-mono font-bold text-white whitespace-nowrap">Rp{{ number_format($b->estimated_price, 0, ',', '.') }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 whitespace-nowrap">
                            @php
                                $statusBadgeClass = match($b->status) {
                                    'COMPLETED', 'PAID' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                                    'WASHING', 'FINISHING' => 'bg-amber-400/10 text-amber-400 border border-amber-400/20',
                                    'CANCELLED' => 'bg-rose-500/10 text-rose-400 border border-rose-500/20',
                                    default => 'bg-blue-500/10 text-blue-400 border border-blue-500/20'
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-lg text-[10px] sm:text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ $statusBadgeClass }}">
                                {{ $b->status }}
                            </span>
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-right whitespace-nowrap">
                            <a href="{{ route('customer.bookings.tracking', $b->booking_code) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-semibold text-xs whitespace-nowrap transition">
                                <span>Tracking</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500 italic">Belum ada riwayat booking. Silakan buat reservasi pertama Anda!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="pt-5 border-t border-slate-800 mt-5">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
