@extends('layouts.admin')

@section('title', 'Riwayat Transaksi & Pembayaran — WASHFLOW')
@section('page_title', 'Daftar Transaksi & Pembayaran')

@section('content')
<div class="space-y-6">

    <!-- Financial Stats Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-5">
        <div class="gradient-primary relative overflow-hidden rounded-xl p-5 text-white shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-medium text-white/85">Total Pendapatan (All-Time)</div>
                <div class="text-xl sm:text-2xl font-bold mt-1 font-mono">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="text-[11px] text-white/80 mt-0.5">Status lunas (PAID)</div>
            </div>
            <div class="w-11 h-11 rounded-lg bg-white/15 flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="dx-card dx-card-hover p-5 flex items-center justify-between">
            <div>
                <div class="text-xs text-gray-500 font-medium">Pendapatan Hari Ini</div>
                <div class="text-xl sm:text-2xl font-bold text-emerald-600 mt-1 font-mono">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                <div class="text-[11px] text-gray-400 mt-0.5">{{ now()->isoFormat('D MMMM Y') }}</div>
            </div>
            <div class="w-11 h-11 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shrink-0">
                <i data-lucide="banknote" class="w-6 h-6"></i>
            </div>
        </div>

        <div class="dx-card dx-card-hover p-5 flex items-center justify-between sm:col-span-2 lg:col-span-1">
            <div>
                <div class="text-xs text-gray-500 font-medium">Total Invoice Tercatat</div>
                <div class="text-xl sm:text-2xl font-bold text-gray-900 mt-1 font-mono">{{ $transactions->total() }}</div>
                <div class="text-[11px] text-gray-400 mt-0.5">Sesuai filter pencarian</div>
            </div>
            <div class="w-11 h-11 rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center text-blue-600 shrink-0">
                <i data-lucide="receipt" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="dx-card p-5">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3.5">
            <div class="md:col-span-4 relative">
                <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice, plat, customer..." class="dx-input w-full pl-10 pr-4 py-2.5 text-xs rounded-lg">
            </div>
            <div class="md:col-span-2">
                <select name="payment_status" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- Status Bayar --</option>
                    <option value="PAID" {{ request('payment_status') === 'PAID' ? 'selected' : '' }}>Lunas (PAID)</option>
                    <option value="PENDING" {{ request('payment_status') === 'PENDING' ? 'selected' : '' }}>Pending</option>
                    <option value="CANCELLED" {{ request('payment_status') === 'CANCELLED' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="payment_method" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- Metode Bayar --</option>
                    <option value="CASH" {{ request('payment_method') === 'CASH' ? 'selected' : '' }}>CASH (Tunai)</option>
                    <option value="QRIS" {{ request('payment_method') === 'QRIS' ? 'selected' : '' }}>QRIS</option>
                    <option value="TRANSFER" {{ request('payment_method') === 'TRANSFER' ? 'selected' : '' }}>Transfer Bank</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <input type="date" name="date" value="{{ request('date') }}" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="dx-btn-outline w-full text-xs py-2.5 px-3 rounded-lg">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'payment_status', 'payment_method', 'date']))
                    <a href="{{ route('admin.transactions.index') }}" class="bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold py-2.5 px-3 rounded-lg border border-rose-200 flex items-center justify-center">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="dx-card overflow-hidden">
        <div class="table-responsive">
            <table class="data-table text-xs min-w-[820px]">
                <thead>
                    <tr>
                        <th>Invoice &amp; Tanggal</th>
                        <th>Customer &amp; Plat</th>
                        <th>Layanan Cuci</th>
                        <th>Metode Bayar</th>
                        <th class="text-right">Grand Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                        <tr>
                            <td>
                                <a href="{{ route('admin.transactions.show', $trx->id) }}" class="font-mono font-bold text-indigo-600 hover:underline text-xs block">
                                    {{ $trx->invoice_number }}
                                </a>
                                <span class="text-[11px] text-gray-400 mt-0.5 block">{{ $trx->created_at->format('d/m/Y H:i') }} WIB</span>
                            </td>
                            <td>
                                <div class="font-semibold text-gray-900">{{ $trx->customer->name ?? 'Walk-In Customer' }}</div>
                                @if($trx->vehicle)
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="font-mono text-[10px] font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">
                                            {{ $trx->vehicle->plate_number }}
                                        </span>
                                        <span class="text-[11px] text-gray-500">{{ $trx->vehicle->brand }} {{ $trx->vehicle->model }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="space-y-0.5">
                                    @foreach($trx->items->take(2) as $item)
                                        <div class="text-[11px] text-gray-700 truncate max-w-xs">
                                            &bull; {{ $item->item_name }} ({{ $item->quantity }}x)
                                        </div>
                                    @endforeach
                                    @if($trx->items->count() > 2)
                                        <div class="text-[10px] text-gray-400">+{{ $trx->items->count() - 2 }} item lainnya</div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                    @if($trx->payment_method === 'CASH')
                                        <i data-lucide="banknote" class="w-3.5 h-3.5 text-amber-600"></i>
                                    @elseif($trx->payment_method === 'QRIS')
                                        <i data-lucide="qr-code" class="w-3.5 h-3.5 text-emerald-600"></i>
                                    @else
                                        <i data-lucide="landmark" class="w-3.5 h-3.5 text-blue-600"></i>
                                    @endif
                                    {{ $trx->payment_method }}
                                </span>
                                @if($trx->cashier)
                                    <div class="text-[10px] text-gray-400 mt-1">Kasir: {{ $trx->cashier->name }}</div>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="font-mono font-bold text-gray-900 text-xs sm:text-sm">Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</div>
                                @if($trx->discount_amount > 0 || $trx->reward_deduction > 0)
                                    <div class="text-[10px] text-emerald-600 font-mono mt-0.5">
                                        Hemat -Rp {{ number_format($trx->discount_amount + $trx->reward_deduction, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($trx->payment_status === 'PAID')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        PAID (LUNAS)
                                    </span>
                                @elseif($trx->payment_status === 'PENDING')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        PENDING
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        BATAL
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.transactions.show', $trx->id) }}" class="dx-btn-outline p-2 rounded-lg" title="Lihat Detail Invoice">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <a href="{{ route('admin.pos.receipt', $trx->invoice_number) }}" target="_blank" class="dx-btn-outline p-2 rounded-lg" title="Cetak Struk Thermal">
                                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-gray-400 italic">
                                Belum ada data transaksi yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
