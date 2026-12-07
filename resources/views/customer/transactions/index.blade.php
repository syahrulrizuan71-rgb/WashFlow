@extends('layouts.customer')

@section('title', 'Riwayat Transaksi Pembayaran — WASHFLOW')

@section('content')
<div class="space-y-6 sm:space-y-8 lg:space-y-10">
    <div>
        <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Riwayat Transaksi & Pembayaran</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Daftar seluruh pembayaran cuci, penggunaan membership, dan nota digital Anda.</p>
    </div>

    <!-- TABEL TRANSAKSI -->
    <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-slate-800/80">
        <div class="overflow-x-auto no-scrollbar touch-scroll">
            <table class="w-full text-left text-xs sm:text-sm min-w-[700px]">
                <thead>
                    <tr class="border-b border-slate-800 text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">No. Invoice</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Kendaraan</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Rincian Tagihan</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Potongan</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Total Bayar</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Metode</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4">Waktu</th>
                        <th class="px-4 sm:px-5 py-3.5 sm:py-4 text-right">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-800/30 transition">
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 font-mono font-bold text-amber-400 whitespace-nowrap">{{ $trx->invoice_number }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4">
                            <span class="font-bold text-white block">{{ $trx->vehicle->plate_number ?? '-' }}</span>
                            <span class="text-[11px] text-slate-400 block mt-0.5">{{ $trx->vehicle->brand ?? '' }} {{ $trx->vehicle->model ?? '' }}</span>
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-slate-300">
                            @foreach($trx->items as $item)
                                <div class="text-xs">{{ $item->item_name }}</div>
                            @endforeach
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-slate-400 whitespace-nowrap">
                            @if($trx->discount_amount > 0)
                                <span class="text-amber-400 font-bold block">-Rp{{ number_format($trx->discount_amount, 0, ',', '.') }} (Member)</span>
                            @endif
                            @if($trx->reward_deduction > 0)
                                <span class="text-emerald-400 font-bold block">-Rp{{ number_format($trx->reward_deduction, 0, ',', '.') }} (Reward)</span>
                            @endif
                            @if($trx->discount_amount == 0 && $trx->reward_deduction == 0)
                                -
                            @endif
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 font-mono font-black text-white text-xs sm:text-base whitespace-nowrap">
                            Rp{{ number_format($trx->grand_total, 0, ',', '.') }}
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 font-semibold text-[10px] sm:text-xs">{{ $trx->payment_method }}</span>
                        </td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-slate-400 whitespace-nowrap text-xs">{{ $trx->created_at->isoFormat('D MMM Y, HH:mm') }}</td>
                        <td class="px-4 sm:px-5 py-3.5 sm:py-4 text-right whitespace-nowrap">
                            <a href="{{ route('customer.transactions.receipt', $trx->invoice_number) }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-400/10 hover:bg-amber-400/20 text-amber-400 border border-amber-400/20 text-xs font-bold transition-all">
                                <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                                <span>Cetak Nota</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-slate-500 italic">Belum ada riwayat transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="pt-5 border-t border-slate-800 mt-5">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
