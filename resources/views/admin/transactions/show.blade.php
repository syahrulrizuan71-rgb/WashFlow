@extends('layouts.admin')

@section('title', 'Detail Invoice Transaksi ' . $transaction->invoice_number)
@section('page_title', 'Rincian Faktur & Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Navigation & Actions -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600 hover:text-indigo-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Riwayat Transaksi</span>
        </a>
        <div>
            <a href="{{ route('admin.pos.receipt', $transaction->invoice_number) }}" target="_blank" class="dx-btn-primary px-4 py-2.5 text-xs rounded-lg">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Struk Kasir (Thermal)</span>
            </a>
        </div>
    </div>

    <!-- INVOICE CARD -->
    <div class="dx-card p-6 sm:p-8 space-y-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 border-b border-gray-200 pb-6">
            <div>
                <div class="flex items-center gap-2.5 mb-1">
                    <span class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight font-['Outfit']">Wash<span class="text-indigo-600">Flow</span></span>
                    <span class="text-[10px] bg-gray-100 text-gray-700 px-2.5 py-0.5 rounded font-mono uppercase border border-gray-200">Official Invoice</span>
                </div>
                <p class="text-xs sm:text-sm text-gray-500">Sistem Informasi Manajemen Layanan Cucian Kendaraan Motor &amp; Mobil</p>
            </div>

            <div class="md:text-right">
                <div class="font-mono font-bold text-xl text-indigo-600">{{ $transaction->invoice_number }}</div>
                <div class="text-xs text-gray-500 mt-1">Tanggal: {{ $transaction->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                <div class="mt-2">
                    @if($transaction->payment_status === 'PAID')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                            LUNAS (PAID)
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            {{ $transaction->payment_status }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 bg-gray-50 rounded-xl p-5 border border-gray-200 text-xs">
            <div>
                <span class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold block mb-1.5">Informasi Pelanggan</span>
                <div class="font-bold text-gray-900 text-sm">{{ $transaction->customer->name ?? 'Walk-In Customer' }}</div>
                <div class="text-gray-500 mt-0.5">{{ $transaction->customer->phone ?? '-' }}</div>
                @if($transaction->customer && $transaction->customer->activeMembership)
                    <div class="mt-1.5 text-purple-700 font-semibold text-[11px] flex items-center gap-1">
                        <i data-lucide="crown" class="w-3.5 h-3.5"></i> Member Sultan Active
                    </div>
                @endif
            </div>

            <div>
                <span class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold block mb-1.5">Data Kendaraan</span>
                @if($transaction->vehicle)
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded text-xs border border-indigo-200">
                            {{ $transaction->vehicle->plate_number }}
                        </span>
                        <span class="text-gray-900 font-semibold">{{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }}</span>
                    </div>
                    <div class="text-gray-500 text-[11px] mt-1.5">
                        Kategori: {{ $transaction->vehicle->category->name }} ({{ $transaction->vehicle->category->type }})
                    </div>
                @else
                    <div class="text-gray-400 italic">Tanpa Data Kendaraan</div>
                @endif
            </div>

            <div>
                <span class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold block mb-1.5">Kasir &amp; Pembayaran</span>
                <div class="text-gray-900 font-semibold">Kasir: {{ $transaction->cashier->name ?? 'Sistem' }}</div>
                <div class="text-gray-500 mt-0.5">Metode: <strong class="text-gray-900">{{ $transaction->payment_method }}</strong></div>
                @if($transaction->booking)
                    <div class="text-[11px] text-gray-500 mt-1">Ref Booking: <span class="font-mono text-indigo-600">{{ $transaction->booking->booking_code }}</span></div>
                @endif
            </div>
        </div>

        <!-- Itemized Table -->
        <div class="space-y-3">
            <h4 class="text-xs font-bold text-gray-600 uppercase tracking-wider">Rincian Tagihan Layanan</h4>
            <div class="border border-gray-200 rounded-xl overflow-hidden">
                <div class="table-responsive">
                    <table class="data-table text-xs min-w-[500px]">
                        <thead>
                            <tr>
                                <th>Deskripsi Layanan / Item</th>
                                <th>Tipe</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Tarif Satuan</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->items as $item)
                                <tr>
                                    <td class="font-semibold text-gray-900">{{ $item->item_name }}</td>
                                    <td>
                                        <span class="text-[10px] px-2.5 py-0.5 rounded bg-gray-100 text-gray-600 border border-gray-200 font-medium">
                                            {{ $item->item_type }}
                                        </span>
                                    </td>
                                    <td class="text-center font-mono">{{ $item->quantity }}</td>
                                    <td class="text-right font-mono text-gray-500">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-right font-mono font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Summary Breakdown -->
        <div class="flex flex-col md:flex-row justify-between gap-6 pt-6 border-t border-gray-200">
            <div class="space-y-3 max-w-sm text-xs text-gray-500">
                <div class="font-semibold text-gray-800">Catatan Pembayaran &amp; Diskon:</div>
                @if($transaction->membership)
                    <div class="p-3 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-800 text-xs">
                        <i data-lucide="crown" class="w-3.5 h-3.5 mr-1 inline"></i>
                        Menggunakan kuota <strong>{{ $transaction->membership->plan->name }}</strong> (Dipotong 1x cuci).
                    </div>
                @endif
                @if($transaction->loyaltyReward)
                    <div class="p-3 rounded-lg bg-purple-50 border border-purple-200 text-purple-800 text-xs">
                        <i data-lucide="gift" class="w-3.5 h-3.5 mr-1 inline"></i>
                        Klaim voucher loyalitas: <strong>{{ $transaction->loyaltyReward->reward_code }}</strong> (Diskon Rp {{ number_format($transaction->reward_deduction, 0, ',', '.') }}).
                    </div>
                @endif
                <p class="text-[11px] text-gray-400 leading-relaxed">Terima kasih telah mempercayakan kendaraan Anda pada WashFlow. Rawat kilau kendaraan Anda bersama kami!</p>
            </div>

            <div class="w-full md:w-80 space-y-2.5 text-xs">
                <div class="flex items-center justify-between text-gray-500">
                    <span>Subtotal Layanan:</span>
                    <span class="font-mono text-gray-900 font-semibold">Rp {{ number_format($transaction->subtotal_service + $transaction->subtotal_addons, 0, ',', '.') }}</span>
                </div>

                @if($transaction->vehicle_surcharge > 0)
                    <div class="flex items-center justify-between text-amber-700">
                        <span>Surcharge Dimensi Kendaraan:</span>
                        <span class="font-mono">+Rp {{ number_format($transaction->vehicle_surcharge, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if($transaction->discount_amount > 0)
                    <div class="flex items-center justify-between text-emerald-600">
                        <span>Potongan Membership Quota:</span>
                        <span class="font-mono">-Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if($transaction->reward_deduction > 0)
                    <div class="flex items-center justify-between text-emerald-600">
                        <span>Potongan Voucher Loyalitas:</span>
                        <span class="font-mono">-Rp {{ number_format($transaction->reward_deduction, 0, ',', '.') }}</span>
                    </div>
                @endif

                <div class="flex items-center justify-between text-base font-extrabold text-gray-900 border-t border-gray-200 pt-3">
                    <span>GRAND TOTAL:</span>
                    <span class="font-mono text-indigo-600 text-lg">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
                </div>

                @if($transaction->payments->isNotEmpty())
                    @php $p = $transaction->payments->first(); @endphp
                    <div class="bg-gray-50 rounded-lg p-3.5 border border-gray-200 space-y-1.5 mt-3">
                        <div class="flex items-center justify-between text-[11px] text-gray-500">
                            <span>Nominal Diterima:</span>
                            <span class="font-mono text-gray-900 font-semibold">Rp {{ number_format($p->amount_paid, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-gray-500">
                            <span>Kembalian:</span>
                            <span class="font-mono text-emerald-600 font-bold">Rp {{ number_format($p->change_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
