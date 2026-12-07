@extends('layouts.admin')

@section('title', 'Struk Pembayaran — ' . $transaction->invoice_number)
@section('page_title', 'Struk Transaksi Kasir')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div class="flex items-center justify-between no-print gap-4">
        <a href="{{ route('admin.pos.create') }}" class="dx-btn-outline px-4 py-2.5 rounded-lg text-xs sm:text-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Transaksi POS Baru</span>
        </a>
        <button type="button" onclick="window.print()" class="dx-btn-primary px-5 py-2.5 rounded-lg text-xs sm:text-sm">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Nota Thermal</span>
        </button>
    </div>

    <!-- NOTA DIGITAL STRUK -->
    <div class="dx-card text-gray-900 p-6 sm:p-8 md:p-10 space-y-6 font-mono text-xs sm:text-sm print:bg-white print:text-black print:border-none print:shadow-none print:p-0">

        <!-- HEADER USAHA -->
        <div class="text-center border-b border-dashed border-gray-300 print:border-black pb-5 space-y-1.5">
            <h2 class="text-2xl font-black font-['Outfit'] tracking-wider text-gray-900 print:text-black">WASHFLOW</h2>
            <p class="text-xs font-sans font-medium text-gray-500 print:text-gray-600">Auto Detailing &amp; Car Wash Profesional</p>
            <p class="text-[11px] text-gray-500 print:text-gray-500">Jl. Boulevard Otomotif Raya No. 88, Jakarta Selatan</p>
            <p class="text-[11px] text-gray-500 print:text-gray-500">Telp / WA: 0812-3456-7890</p>
        </div>

        <!-- INFO TRANSAKSI -->
        <div class="space-y-2 border-b border-dashed border-gray-300 print:border-black pb-5 text-xs">
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">No. Invoice:</span>
                <span class="font-bold text-indigo-600 print:text-black">{{ $transaction->invoice_number }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Tanggal:</span>
                <span>{{ $transaction->created_at->isoFormat('DD/MM/YYYY HH:mm') }} WIB</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Pelanggan:</span>
                <span class="font-bold">{{ $transaction->customer->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Kendaraan / Plat:</span>
                <span class="font-bold">{{ $transaction->vehicle->plate_number }} ({{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }})</span>
            </div>
            @if($transaction->cashier)
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Kasir:</span>
                <span>{{ $transaction->cashier->name }}</span>
            </div>
            @endif
        </div>

        <!-- RINCIAN ITEM -->
        <div class="space-y-2.5 border-b border-dashed border-gray-300 print:border-black pb-5 text-xs">
            <div class="font-bold uppercase tracking-wider text-[10px] text-gray-500 print:text-gray-600 mb-1.5">Rincian Layanan:</div>
            @foreach($transaction->items as $item)
            <div class="flex justify-between items-baseline">
                <span>{{ $item->item_name }} (x{{ $item->quantity }})</span>
                <span class="font-bold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        <!-- KALKULASI TOTAL -->
        <div class="space-y-2 border-b border-dashed border-gray-300 print:border-black pb-5 text-xs">
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Subtotal Layanan:</span>
                <span>Rp{{ number_format($transaction->subtotal_service, 0, ',', '.') }}</span>
            </div>
            @if($transaction->subtotal_addons > 0)
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Layanan Tambahan:</span>
                <span>Rp{{ number_format($transaction->subtotal_addons, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($transaction->vehicle_surcharge > 0)
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Surcharge Kategori:</span>
                <span>Rp{{ number_format($transaction->vehicle_surcharge, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($transaction->discount_amount > 0)
            <div class="flex justify-between text-indigo-600 print:text-black">
                <span>Potongan Kuota Membership:</span>
                <span>-Rp{{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($transaction->reward_deduction > 0)
            <div class="flex justify-between text-emerald-600 print:text-black">
                <span>Potongan Voucher Reward:</span>
                <span>-Rp{{ number_format($transaction->reward_deduction, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between items-baseline pt-2.5 text-sm font-black border-t border-gray-200 print:border-black">
                <span class="uppercase">TOTAL TAGIHAN:</span>
                <span class="text-base sm:text-lg text-indigo-600 print:text-black">Rp{{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- PEMBAYARAN -->
        @php $latestPayment = $transaction->latestPayment; @endphp
        <div class="space-y-2 border-b border-dashed border-gray-300 print:border-black pb-5 text-xs">
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Metode Bayar:</span>
                <span class="font-bold">{{ $transaction->payment_method }}</span>
            </div>
            @if($latestPayment)
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Nominal Diterima:</span>
                <span>Rp{{ number_format($latestPayment->amount_paid, 0, ',', '.') }}</span>
            </div>
            @if($transaction->payment_method === 'CASH')
            <div class="flex justify-between">
                <span class="text-gray-500 print:text-gray-600">Kembalian:</span>
                <span class="font-bold text-emerald-600 print:text-black">Rp{{ number_format($latestPayment->change_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($latestPayment->reference_number)
            <div class="flex justify-between text-[11px] text-gray-500">
                <span>No. Referensi:</span>
                <span>{{ $latestPayment->reference_number }}</span>
            </div>
            @endif
            @endif
        </div>

        <!-- FOOTER NOTA -->
        <div class="text-center pt-2 space-y-1.5 text-[11px] text-gray-500 print:text-gray-600 font-sans">
            <p class="font-bold text-gray-800 print:text-black">TERIMA KASIH ATAS KUNJUNGAN ANDA</p>
            <p>Garansi kilap bersih 24 jam. Simpan struk ini sebagai bukti pembayaran yang sah.</p>
            <p class="font-mono text-[10px] text-gray-400 pt-1">WashFlow Management System</p>
        </div>

    </div>
</div>
@endsection
