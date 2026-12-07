@extends('layouts.admin')

@section('title', 'Dashboard Kasir & Front Office — WASHFLOW')
@section('page_title', 'Dashboard Kasir & Operator')

@section('content')
<div class="space-y-6">

    <!-- TOP SUMMARY STATS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
        <div class="gradient-primary relative overflow-hidden rounded-xl p-5 text-white shadow-sm">
            <div class="absolute -right-3 -top-3 h-20 w-20 rounded-full bg-white/10"></div>
            <p class="text-xs font-medium text-white/85 truncate">Kas Hari Ini</p>
            <p class="text-xl sm:text-2xl font-bold font-mono mt-1.5 truncate">Rp{{ number_format($todayRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="dx-card dx-card-hover p-5">
            <p class="text-xs text-gray-500 font-medium truncate">Transaksi Lunas</p>
            <p class="text-xl sm:text-2xl font-bold text-emerald-600 font-mono mt-1.5 truncate">{{ $todayTrxCount }} <span class="text-xs text-gray-400 font-sans font-normal">Nota</span></p>
        </div>

        <div class="dx-card dx-card-hover p-5">
            <p class="text-xs text-gray-500 font-medium truncate">Menunggu Bayar</p>
            <p class="text-xl sm:text-2xl font-bold text-amber-600 font-mono mt-1.5 truncate">{{ $completedNeedPayment->count() }} <span class="text-xs text-gray-400 font-sans font-normal">Unit</span></p>
        </div>

        <div class="dx-card dx-card-hover p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 bg-indigo-50/50 border-indigo-200/80">
            <div class="min-w-0">
                <p class="text-xs text-indigo-700 font-bold truncate">Kasir POS</p>
                <p class="text-[11px] text-gray-500 truncate mt-0.5">Input Transaksi</p>
            </div>
            <a href="{{ route('admin.pos.create') }}" class="dx-btn-primary w-full sm:w-auto px-3.5 py-2 rounded-lg text-xs shrink-0">
                + Buka POS
            </a>
        </div>
    </div>

    <!-- KENDARAAN SELESAI SIAP BAYAR DI KASIR -->
    @if($completedNeedPayment->isNotEmpty())
    <div class="dx-card p-5 border-amber-200 bg-amber-50/60 space-y-4">
        <div class="flex items-center gap-2.5 text-amber-800 font-semibold text-xs sm:text-sm">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
            <span>Kendaraan Selesai Dicuci &mdash; Menunggu Kasir Input Pembayaran</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($completedNeedPayment as $q)
            <div class="dx-card p-4 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="text-base font-bold text-gray-900 font-mono block truncate">{{ $q->vehicle?->plate_number ?? '-' }}</span>
                    <span class="text-xs text-gray-500 block truncate mt-0.5">{{ $q->booking?->customer?->name ?? 'Pelanggan' }} &bull; {{ $q->booking?->package?->name ?? ($q->booking?->service?->name ?? 'Cuci') }}</span>
                </div>
                <a href="{{ route('admin.pos.create', ['booking_id' => $q->booking_id]) }}" class="dx-btn-primary px-3 py-2 rounded-lg text-xs shrink-0">
                    Bayar &rarr;
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- 2 TABEL: ANTREAN MENUNGGU & SEDANG DICUCI -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- ANTREAN MENUNGGU / WAITING -->
        <div class="dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-900">Antrean Menunggu ({{ $waitingQueues->count() }})</h2>
                <a href="{{ route('admin.queue.index') }}" class="text-xs text-indigo-600 hover:text-indigo-700 font-semibold flex items-center gap-1">
                    <span>Kelola</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="p-4 space-y-3">
                @forelse($waitingQueues as $q)
                <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 flex items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="font-bold text-indigo-600 font-mono text-base shrink-0">{{ $q->queue_number }}</span>
                        <div class="min-w-0">
                            <span class="font-bold text-gray-900 block truncate">{{ $q->vehicle?->plate_number ?? '-' }}</span>
                            <span class="text-[11px] text-gray-500 block truncate mt-0.5">{{ $q->booking?->customer?->name ?? 'Pelanggan' }} &bull; {{ $q->booking?->package?->name ?? ($q->booking?->service?->name ?? 'Cuci') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if($q->is_priority)
                            <span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 border border-purple-200 text-[10px] font-bold">VIP</span>
                        @endif
                        <form action="{{ route('admin.queue.call', $q->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-xs transition-colors">
                                Panggil
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-center py-8 text-gray-400 text-xs italic">Tidak ada antrean menunggu.</p>
                @endforelse
            </div>
        </div>

        <!-- SEDANG PROSES CUCI -->
        <div class="dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-900">Sedang Dikerjakan di Bay ({{ $inWashQueues->count() }})</h2>
                <a href="{{ route('admin.wash-jobs.index') }}" class="text-xs text-indigo-600 hover:text-indigo-700 font-semibold flex items-center gap-1">
                    <span>Job Board</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="p-4 space-y-3">
                @forelse($inWashQueues as $q)
                <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 flex items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="font-bold text-indigo-600 font-mono text-base shrink-0">{{ $q->queue_number }}</span>
                        <div class="min-w-0">
                            <span class="font-bold text-gray-900 block truncate">{{ $q->vehicle?->plate_number ?? '-' }}</span>
                            <span class="text-[11px] text-gray-500 block truncate mt-0.5">Petugas: {{ $q->washProcess?->washer?->name ?? '-' }}</span>
                        </div>
                    </div>

                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase shrink-0
                        {{ $q->status === 'WASHING' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                        {{ $q->status }}
                    </span>
                </div>
                @empty
                <p class="text-center py-8 text-gray-400 text-xs italic">Tidak ada kendaraan sedang dicuci.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
