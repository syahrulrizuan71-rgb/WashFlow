@extends('layouts.admin')

@section('title', 'Dashboard Eksekutif & Omset Bisnis — WASHFLOW')
@section('page_title', 'Dashboard Pemilik Bisnis (Executive Owner)')

@section('content')
<div class="space-y-6">

    <!-- FILTER PERIODE -->
    <div class="dx-card p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-gray-900 font-['Outfit']">Analisis Kinerja Bisnis Car Wash</h2>
            <p class="text-xs text-gray-500 mt-0.5">Periode: {{ \Carbon\Carbon::parse($startDate)->isoFormat('D MMMM Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->isoFormat('D MMMM Y') }}</p>
        </div>

        <form action="{{ route('admin.dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.dashboard', ['period' => 'today']) }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors {{ $period === 'today' ? 'dx-btn-primary' : 'dx-btn-outline' }}">
                Hari Ini
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'week']) }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors {{ $period === 'week' ? 'dx-btn-primary' : 'dx-btn-outline' }}">
                Minggu Ini
            </a>
            <a href="{{ route('admin.dashboard', ['period' => 'month']) }}" class="px-3.5 py-2 rounded-lg text-xs font-semibold transition-colors {{ $period === 'month' ? 'dx-btn-primary' : 'dx-btn-outline' }}">
                Bulan Ini
            </a>

            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto mt-1 sm:mt-0">
                <input type="hidden" name="period" value="custom">
                <input type="date" name="start_date" value="{{ $startDate }}" class="dx-input flex-1 sm:flex-initial min-w-[125px] px-3 py-1.5 rounded-lg text-xs">
                <span class="text-xs text-gray-400">-</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="dx-input flex-1 sm:flex-initial min-w-[125px] px-3 py-1.5 rounded-lg text-xs">
                <button type="submit" class="w-full sm:w-auto px-3.5 py-2 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-semibold transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- KPI EXECUTIVE METRICS -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="gradient-primary relative overflow-hidden rounded-xl p-4 text-white shadow-sm">
            <p class="text-[11px] font-medium text-white/85 truncate">Omset Periode</p>
            <p class="text-lg font-bold font-mono mt-1.5 truncate">Rp{{ number_format($periodRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="gradient-success relative overflow-hidden rounded-xl p-4 text-white shadow-sm">
            <p class="text-[11px] font-medium text-white/85 truncate">Omset Hari Ini</p>
            <p class="text-lg font-bold font-mono mt-1.5 truncate">Rp{{ number_format($todayRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="dx-card dx-card-hover p-4">
            <p class="text-[11px] text-gray-500 font-medium truncate">Total Transaksi</p>
            <p class="text-lg font-bold text-gray-900 font-mono mt-1.5 truncate">{{ $periodTransactionsCount }} <span class="text-xs text-gray-400 font-sans font-normal">Trx</span></p>
        </div>

        <div class="dx-card dx-card-hover p-4">
            <p class="text-[11px] text-gray-500 font-medium truncate">Kendaraan Dicuci</p>
            <p class="text-lg font-bold text-emerald-600 font-mono mt-1.5 truncate">{{ $periodVehiclesWashed }} <span class="text-xs text-gray-400 font-sans font-normal">Unit</span></p>
        </div>

        <div class="dx-card dx-card-hover p-4">
            <p class="text-[11px] text-gray-500 font-medium truncate">Pelanggan Baru</p>
            <p class="text-lg font-bold text-cyan-600 font-mono mt-1.5 truncate">{{ $newCustomersCount }} <span class="text-xs text-gray-400 font-sans font-normal">User</span></p>
        </div>

        <div class="dx-card dx-card-hover p-4">
            <p class="text-[11px] text-gray-500 font-medium truncate">Member Aktif</p>
            <p class="text-lg font-bold text-purple-600 font-mono mt-1.5 truncate">{{ $activeMembershipsCount }} <span class="text-xs text-gray-400 font-sans font-normal">User</span></p>
        </div>
    </div>

    <!-- 2 KOLOM: GRAFIK TREN HARIAN & LAYANAN TERLARIS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 dx-card p-5 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-3">Perkembangan Pendapatan Harian</h3>

            <div class="space-y-3.5">
                @php $maxChart = max(1, $chartData->max('daily_revenue')); @endphp
                @forelse($chartData as $cd)
                <div class="space-y-1.5">
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-600">{{ \Carbon\Carbon::parse($cd->trx_date)->isoFormat('dddd, D MMM Y') }} ({{ $cd->trx_count }} transaksi)</span>
                        <span class="font-mono font-bold text-indigo-600">Rp{{ number_format($cd->daily_revenue, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                        <div class="gradient-primary h-full rounded-full transition-all"
                            style="width: {{ ($cd->daily_revenue / $maxChart) * 100 }}%;"></div>
                    </div>
                </div>
                @empty
                <p class="text-center py-8 text-gray-400 text-xs italic">Tidak ada data transaksi pada rentang periode yang dipilih.</p>
                @endforelse
            </div>
        </div>

        <div class="dx-card p-5 space-y-4">
            <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-3">Layanan Terlaris</h3>

            <div class="space-y-3">
                @forelse($popularServices as $ps)
                <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 space-y-1 text-xs">
                    <div class="flex justify-between font-bold text-gray-900">
                        <span class="truncate max-w-[160px]">{{ $ps->item_name }}</span>
                        <span class="text-indigo-600 font-mono shrink-0">{{ $ps->total_qty }}x</span>
                    </div>
                    <div class="flex justify-between text-[11px] text-gray-500 font-mono">
                        <span>Total Omset:</span>
                        <span>Rp{{ number_format($ps->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
                @empty
                <p class="text-center py-8 text-gray-400 text-xs italic">Belum ada data penjualan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
