@extends('layouts.admin')

@section('title', 'Laporan Analisis & Keuangan — WASHFLOW')
@section('page_title', 'Laporan Operasional & Finansial')

@section('content')
<div class="space-y-6">

    <!-- Header & Filter Form -->
    <div class="dx-card p-5 sm:p-6 space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                    <i data-lucide="bar-chart-3" class="w-5 h-5 text-indigo-600"></i>
                    Pusat Laporan &amp; Analitik Bisnis
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Filter data berdasarkan modul operasional, rentang tanggal, dan cetak dokumen resmi.</p>
            </div>
            <div>
                <a href="{{ route('admin.reports.print', ['type' => $type, 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="dx-btn-primary px-4 py-2.5 text-xs rounded-lg">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Laporan (PDF / Print)</span>
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3.5 pt-4 border-t border-gray-200">
            <div class="md:col-span-4">
                <label class="block text-[11px] font-semibold text-gray-600 mb-1.5">Jenis Laporan</label>
                <select name="type" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="revenue" {{ $type === 'revenue' ? 'selected' : '' }}>Laporan Pendapatan &amp; Omset</option>
                    <option value="transaction" {{ $type === 'transaction' ? 'selected' : '' }}>Laporan Rincian Transaksi</option>
                    <option value="service" {{ $type === 'service' ? 'selected' : '' }}>Laporan Popularitas Layanan Cuci</option>
                    <option value="vehicle" {{ $type === 'vehicle' ? 'selected' : '' }}>Laporan Frekuensi Kendaraan</option>
                    <option value="customer" {{ $type === 'customer' ? 'selected' : '' }}>Laporan Loyalitas Pelanggan (CRM)</option>
                    <option value="membership" {{ $type === 'membership' ? 'selected' : '' }}>Laporan Penjualan Membership</option>
                    <option value="operational" {{ $type === 'operational' ? 'selected' : '' }}>Laporan Kinerja Cuci (Washer)</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-gray-600 mb-1.5">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>
            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-gray-600 mb-1.5">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>
            <div class="md:col-span-2 flex items-end">
                <button type="submit" class="dx-btn-outline w-full text-xs py-2.5 px-3 rounded-lg">
                    <i data-lucide="filter" class="w-4 h-4 text-indigo-600"></i>
                    <span>Terapkan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- REPORT TYPES -->
    @if($type === 'revenue' || $type === 'transaction')
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="gradient-primary relative overflow-hidden rounded-xl p-5 text-white shadow-sm">
                <span class="text-xs text-white/85">Total Omset Pendapatan</span>
                <div class="text-xl sm:text-2xl font-bold mt-1 font-mono">Rp {{ number_format($reportData['total_grand'], 0, ',', '.') }}</div>
                <div class="text-[11px] text-white/80 mt-1">{{ $reportData['count'] }} Transaksi Lunas</div>
            </div>
            <div class="dx-card dx-card-hover p-5">
                <span class="text-xs text-gray-500">Metode Tunai (Cash)</span>
                <div class="text-xl sm:text-2xl font-bold text-gray-900 mt-1 font-mono">Rp {{ number_format($reportData['total_cash'], 0, ',', '.') }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Kas Fisik Laci Kasir</div>
            </div>
            <div class="dx-card dx-card-hover p-5">
                <span class="text-xs text-gray-500">Metode QRIS &amp; Transfer</span>
                <div class="text-xl sm:text-2xl font-bold text-blue-600 mt-1 font-mono">Rp {{ number_format($reportData['total_qris'] + $reportData['total_transfer'], 0, ',', '.') }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Non-Tunai / Rekening Bank</div>
            </div>
            <div class="dx-card dx-card-hover p-5">
                <span class="text-xs text-gray-500">Total Diskon &amp; Reward</span>
                <div class="text-xl sm:text-2xl font-bold text-emerald-600 mt-1 font-mono">Rp {{ number_format($reportData['total_discount'], 0, ',', '.') }}</div>
                <div class="text-[11px] text-gray-400 mt-1">Hemat Pelanggan</div>
            </div>
        </div>

        <div class="dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-xs sm:text-sm font-bold text-gray-900 uppercase tracking-wider">Rincian Transaksi Periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</h3>
                <span class="text-xs text-indigo-600 font-bold font-mono">{{ $reportData['transactions']->count() }} Data</span>
            </div>
            <div class="table-responsive">
                <table class="data-table text-xs min-w-[700px]">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Tanggal &amp; Jam</th>
                            <th>Pelanggan &amp; Kendaraan</th>
                            <th>Layanan</th>
                            <th>Metode</th>
                            <th class="text-right">Grand Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData['transactions'] as $trx)
                            <tr>
                                <td class="font-mono font-bold text-indigo-600">{{ $trx->invoice_number }}</td>
                                <td class="text-gray-500">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="font-semibold text-gray-900">{{ $trx->customer->name ?? 'Walk-In' }}</div>
                                    <div class="text-[11px] font-mono text-indigo-600 mt-0.5">{{ $trx->vehicle->plate_number ?? '-' }}</div>
                                </td>
                                <td class="text-gray-600">
                                    @foreach($trx->items as $item)
                                        <div>&bull; {{ $item->item_name }}</div>
                                    @endforeach
                                </td>
                                <td>
                                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded bg-gray-100 border border-gray-200 text-gray-700">
                                        {{ $trx->payment_method }}
                                    </span>
                                </td>
                                <td class="text-right font-mono font-bold text-gray-900">
                                    Rp {{ number_format($trx->grand_total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-gray-400 italic">Tidak ada transaksi pada periode yang dipilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($type === 'service')
        <div class="dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-xs sm:text-sm font-bold text-gray-900 uppercase tracking-wider">Performa &amp; Volume Layanan Terjual</h3>
                <span class="text-xs text-indigo-600 font-bold font-mono">Total Omset: Rp {{ number_format($reportData['total_revenue'], 0, ',', '.') }}</span>
            </div>
            <div class="table-responsive">
                <table class="data-table text-xs min-w-[650px]">
                    <thead>
                        <tr>
                            <th>Nama Layanan / Add-On</th>
                            <th>Tipe Item</th>
                            <th class="text-center">Jumlah Terjual</th>
                            <th class="text-right">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData['services'] as $svc)
                            <tr>
                                <td class="font-semibold text-gray-900">{{ $svc->item_name }}</td>
                                <td>
                                    <span class="text-[10px] px-2.5 py-0.5 rounded bg-gray-100 text-gray-600 border border-gray-200 font-medium">
                                        {{ $svc->item_type }}
                                    </span>
                                </td>
                                <td class="text-center font-mono font-bold text-indigo-600">{{ $svc->total_qty }}x</td>
                                <td class="text-right font-mono font-bold text-gray-900">Rp {{ number_format($svc->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-gray-400 italic">Tidak ada data layanan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($type === 'vehicle')
        <div class="dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-xs sm:text-sm font-bold text-gray-900 uppercase tracking-wider">Frekuensi Kunjungan Kendaraan</h3>
                <span class="text-xs text-indigo-600 font-bold font-mono">Total Cuci: {{ $reportData['total_washed_count'] }} Kendaraan</span>
            </div>
            <div class="table-responsive">
                <table class="data-table text-xs min-w-[650px]">
                    <thead>
                        <tr>
                            <th>Plat Nomor</th>
                            <th>Merek &amp; Model</th>
                            <th>Kategori Ukuran</th>
                            <th class="text-center">Frekuensi Cuci</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData['vehicles'] as $v)
                            <tr>
                                <td class="font-mono font-bold text-indigo-600">{{ $v->vehicle->plate_number ?? '-' }}</td>
                                <td class="text-gray-900 font-semibold">{{ $v->vehicle->brand ?? '' }} {{ $v->vehicle->model ?? '' }}</td>
                                <td class="text-gray-500">{{ $v->vehicle->category->name ?? '-' }}</td>
                                <td class="text-center font-mono font-bold text-indigo-600">{{ $v->total_washed }}x</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-gray-400 italic">Tidak ada data kunjungan kendaraan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($type === 'customer')
        <div class="dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-xs sm:text-sm font-bold text-gray-900 uppercase tracking-wider">Laporan Loyalitas &amp; Nilai Transaksi Pelanggan</h3>
                <span class="text-xs text-indigo-600 font-bold">{{ $reportData['total_customers'] }} Pelanggan</span>
            </div>
            <div class="table-responsive">
                <table class="data-table text-xs min-w-[650px]">
                    <thead>
                        <tr>
                            <th>Nama Pelanggan</th>
                            <th>No. WhatsApp</th>
                            <th class="text-center">Total Transaksi</th>
                            <th class="text-right">Total Akumulasi Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData['customers'] as $c)
                            <tr>
                                <td class="font-bold text-gray-900">{{ $c->name }}</td>
                                <td class="text-gray-500 font-mono">{{ $c->phone }}</td>
                                <td class="text-center font-mono font-bold text-indigo-600">{{ $c->transactions_count }}x</td>
                                <td class="text-right font-mono font-bold text-emerald-600">
                                    Rp {{ number_format($c->transactions_sum_grand_total ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-gray-400 italic">Tidak ada data transaksi pelanggan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($type === 'membership')
        <div class="dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-xs sm:text-sm font-bold text-gray-900 uppercase tracking-wider">Laporan Pembelian &amp; Penggunaan Membership</h3>
                <span class="text-xs text-indigo-600 font-bold font-mono">{{ $reportData['total_sold'] }} Terjual ({{ $reportData['active_count'] }} Aktif)</span>
            </div>
            <div class="table-responsive">
                <table class="data-table text-xs min-w-[700px]">
                    <thead>
                        <tr>
                            <th>Nomor Kartu</th>
                            <th>Customer</th>
                            <th>Paket Plan</th>
                            <th>Sisa / Total Kuota</th>
                            <th>Nilai Berlangganan</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData['memberships'] as $m)
                            <tr>
                                <td class="font-mono font-bold text-indigo-600">MEM-{{ str_pad($m->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="text-gray-900 font-semibold">{{ $m->customer->name ?? '-' }}</td>
                                <td class="text-gray-600">{{ $m->plan->name ?? '-' }}</td>
                                <td class="font-mono">{{ $m->remaining_quota }} / {{ $m->total_quota }}x</td>
                                <td class="font-mono font-bold text-gray-900">Rp {{ number_format($m->plan->price ?? 0, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $m->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                        {{ $m->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-gray-400 italic">Tidak ada penjualan membership pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($type === 'operational')
        <div class="dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-xs sm:text-sm font-bold text-gray-900 uppercase tracking-wider">Laporan Kinerja Cuci &amp; Durasi Operasional</h3>
                <span class="text-xs text-indigo-600 font-bold font-mono">{{ $reportData['total_completed'] }} Kendaraan Selesai Dicuci</span>
            </div>
            <div class="table-responsive">
                <table class="data-table text-xs min-w-[700px]">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Petugas Cuci</th>
                            <th>Kendaraan</th>
                            <th>Paket Cuci</th>
                            <th>Waktu Mulai</th>
                            <th>Waktu Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportData['wash_processes'] as $wp)
                            <tr>
                                <td class="text-gray-500">{{ $wp->created_at->format('d/m/Y') }}</td>
                                <td class="font-bold text-gray-900">{{ $wp->washer->name ?? 'Petugas Cuci' }}</td>
                                <td class="font-mono text-indigo-600 font-bold">{{ $wp->queue->vehicle->plate_number ?? '-' }}</td>
                                <td class="text-gray-600">{{ $wp->booking->package->name ?? 'Paket Cuci Standar' }}</td>
                                <td class="font-mono text-gray-500">{{ $wp->started_at ? $wp->started_at->format('H:i') : '-' }}</td>
                                <td class="font-mono text-emerald-600 font-semibold">{{ $wp->completed_at ? \Carbon\Carbon::parse($wp->completed_at)->format('H:i') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-gray-400 italic">Tidak ada data operasional cuci pada rentang ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
