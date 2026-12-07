@extends('layouts.admin')

@section('title', 'Dashboard Utama Administrator — WASHFLOW')
@section('page_title', 'Dashboard Administrator')

@section('content')
<div class="space-y-6">

    <!-- ROW 1: DROPX GRADIENT KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
        <div class="gradient-primary relative overflow-hidden rounded-xl p-5 text-white shadow-sm">
            <div class="absolute -right-3 -top-3 h-20 w-20 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-white/5"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-white/85">Omset Hari Ini</p>
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15">
                        <i data-lucide="wallet" class="w-4 h-4"></i>
                    </div>
                </div>
                <p class="mt-2 text-2xl font-bold font-mono truncate">Rp{{ number_format($todayRevenue, 0, ',', '.') }}</p>
                <p class="mt-1.5 text-[11px] text-white/80">Transaksi lunas hari ini</p>
            </div>
        </div>

        <div class="gradient-info relative overflow-hidden rounded-xl p-5 text-white shadow-sm">
            <div class="absolute -right-3 -top-3 h-20 w-20 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-white/5"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-white/85">Kendaraan Hari Ini</p>
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15">
                        <i data-lucide="car" class="w-4 h-4"></i>
                    </div>
                </div>
                <p class="mt-2 text-2xl font-bold font-mono">{{ $todayVehiclesCount }} <span class="text-sm font-sans font-normal text-white/80">Unit</span></p>
                <p class="mt-1.5 text-[11px] text-white/80">Masuk antrean cucian</p>
            </div>
        </div>

        <div class="gradient-warning relative overflow-hidden rounded-xl p-5 text-white shadow-sm">
            <div class="absolute -right-3 -top-3 h-20 w-20 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-white/5"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-white/85">Sedang Dicuci</p>
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                    </div>
                </div>
                <p class="mt-2 text-2xl font-bold font-mono">{{ $washingCount + $finishingCount }} <span class="text-sm font-sans font-normal text-white/80">Bay</span></p>
                <p class="mt-1.5 text-[11px] text-white/80">Proses washing &amp; finishing</p>
            </div>
        </div>

        <div class="gradient-success relative overflow-hidden rounded-xl p-5 text-white shadow-sm">
            <div class="absolute -right-3 -top-3 h-20 w-20 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-white/5"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-white/85">Selesai Cuci</p>
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    </div>
                </div>
                <p class="mt-2 text-2xl font-bold font-mono">{{ $completedCount }} <span class="text-sm font-sans font-normal text-white/80">Unit</span></p>
                <p class="mt-1.5 text-[11px] text-white/80">Siap serah / sudah bayar</p>
            </div>
        </div>
    </div>

    <!-- ROW 2: SECONDARY SUMMARY CARDS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
        <div class="dx-card dx-card-hover p-4 sm:p-5 flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                <i data-lucide="calendar-check" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-500 font-medium truncate">Booking Hari Ini</p>
                <p class="text-lg sm:text-xl font-bold text-gray-900 font-mono mt-0.5">{{ $todayBookingsCount }} <span class="text-xs font-sans font-normal text-gray-400">Slot</span></p>
            </div>
        </div>

        <div class="dx-card dx-card-hover p-4 sm:p-5 flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-purple-50 border border-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                <i data-lucide="crown" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-500 font-medium truncate">Member Aktif</p>
                <p class="text-lg sm:text-xl font-bold text-gray-900 font-mono mt-0.5">{{ $activeMembershipsCount }} <span class="text-xs font-sans font-normal text-gray-400">User</span></p>
            </div>
        </div>

        <div class="dx-card dx-card-hover p-4 sm:p-5 flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-cyan-50 border border-cyan-100 text-cyan-600 flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-500 font-medium truncate">Total Pelanggan</p>
                <p class="text-lg sm:text-xl font-bold text-gray-900 font-mono mt-0.5">{{ $totalCustomersCount }} <span class="text-xs font-sans font-normal text-gray-400">Orang</span></p>
            </div>
        </div>

        <div class="dx-card dx-card-hover p-3.5 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 bg-indigo-50/50 border-indigo-200/80">
            <div class="min-w-0">
                <p class="text-xs font-bold text-indigo-700 truncate">Kasir Cepat</p>
                <p class="text-[11px] text-gray-500 truncate">Input tagihan POS</p>
            </div>
            <a href="{{ route('admin.pos.create') }}" class="dx-btn-primary w-full sm:w-auto px-3 py-2 rounded-lg text-xs shrink-0">
                + POS
            </a>
        </div>
    </div>

    <!-- ROW 3: ANTREAN LIVE (2 COLS) & GRAFIK OMSET + TOP LAYANAN (1 COL) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 lg:gap-6">

        <!-- ANTREAN AKTIF LIVE -->
        <div class="lg:col-span-2 dx-card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-indigo-600"></span>
                    </span>
                    <h2 class="text-sm font-semibold text-gray-900">Papan Antrean Aktif Hari Ini</h2>
                </div>
                <a href="{{ route('admin.queue.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="data-table text-xs min-w-[620px]">
                    <thead>
                        <tr>
                            <th>No. Antrean</th>
                            <th>Kendaraan</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Petugas</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeQueues as $q)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-indigo-600 font-mono">{{ $q->queue_number }}</span>
                                    @if($q->is_priority)
                                        <span class="px-1.5 py-0.5 rounded bg-purple-50 text-purple-700 border border-purple-200 text-[10px] font-bold uppercase">VIP</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="font-semibold text-gray-900 font-mono block">{{ $q->vehicle?->plate_number ?? '-' }}</span>
                                <span class="text-[11px] text-gray-500">{{ $q->vehicle?->brand }} {{ $q->vehicle?->model }}</span>
                            </td>
                            <td class="text-gray-700 font-medium">
                                {{ $q->booking?->package?->name ?? ($q->booking?->service?->name ?? 'Cuci') }}
                            </td>
                            <td>
                                @php
                                    $qCls = match($q->status) {
                                        'WASHING' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                        'FINISHING' => 'bg-purple-50 text-purple-700 border border-purple-200',
                                        'CALLED' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                        default => 'bg-gray-100 text-gray-700 border border-gray-200'
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase {{ $qCls }}">
                                    {{ $q->status }}
                                </span>
                            </td>
                            <td class="text-gray-600">
                                {{ $q->washProcess->washer->name ?? 'Belum Diambil' }}
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($q->status === 'WAITING')
                                    <form action="{{ route('admin.queue.call', $q->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold transition-colors">
                                            Panggil
                                        </button>
                                    </form>
                                    @endif
                                    <a href="{{ route('admin.pos.create', ['booking_id' => $q->booking_id]) }}" class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-xs font-semibold transition-colors">
                                        Bayar Kasir
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-400">
                                Belum ada antrean kendaraan aktif saat ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- GRAFIK OMSET & LAYANAN TERLARIS -->
        <div class="space-y-5">
            <div class="dx-card p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h2 class="text-sm font-semibold text-gray-900">Omset 7 Hari Terakhir</h2>
                    <span class="text-[11px] font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md">Harian</span>
                </div>

                @php $maxRev = max(1, collect($revenueLast7Days)->max('revenue')); @endphp
                <div class="grid grid-cols-7 gap-2 h-36 pt-2">
                    @foreach($revenueLast7Days as $day)
                    @php
                        $pct = $maxRev > 0 ? max(8, round(($day['revenue'] / $maxRev) * 100)) : 8;
                    @endphp
                    <div class="flex flex-col items-center gap-1.5 h-full group min-w-0" title="{{ $day['date'] }}: Rp{{ number_format($day['revenue'], 0, ',', '.') }}">
                        <span class="text-[9px] font-mono font-semibold text-gray-500 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity truncate max-w-full shrink-0">
                            {{ $day['revenue'] > 0 ? number_format($day['revenue'] / 1000, 0) . 'k' : '0' }}
                        </span>
                        <div class="w-full flex-1 min-h-0 flex items-end justify-center">
                            <div class="w-full max-w-[24px] rounded-t-md {{ $day['revenue'] > 0 ? 'bg-indigo-500 group-hover:bg-indigo-600' : 'bg-gray-200' }} transition-all" style="height: {{ $pct }}%;"></div>
                        </div>
                        <span class="text-[10px] font-medium text-gray-500 truncate w-full text-center shrink-0">{{ \Illuminate\Support\Str::before($day['date'], ' ') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="dx-card p-5 space-y-3.5">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h2 class="text-sm font-semibold text-gray-900">Layanan Terlaris</h2>
                    <i data-lucide="award" class="w-4 h-4 text-indigo-500"></i>
                </div>
                <div class="space-y-2">
                    @forelse($popularServices as $ps)
                    <div class="flex items-center justify-between p-2.5 rounded-lg bg-gray-50 border border-gray-200/80 text-xs">
                        <span class="font-medium text-gray-800 truncate max-w-[160px]">{{ $ps->item_name }}</span>
                        <span class="font-mono font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded shrink-0">{{ $ps->total_qty }}x</span>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 italic py-3 text-center">Belum ada data transaksi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 4: LOG AKTIVITAS TERBARU (AUDIT LOGS) -->
    <div class="dx-card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-gray-900">Log Aktivitas Sistem Terkini</h2>
            <a href="{{ route('admin.audit-logs.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                <span>Seluruh Log</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="p-4 sm:p-5 space-y-2.5">
            @forelse($recentAuditLogs as $log)
            <div class="p-3 rounded-lg bg-gray-50 border border-gray-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2.5 min-w-0">
                    @php
                        $logCls = match($log->action) {
                            'LOGIN', 'LOGOUT' => 'bg-blue-50 text-blue-700 border border-blue-200',
                            'CHECKOUT', 'PAYMENT' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                            'CANCEL' => 'bg-rose-50 text-rose-700 border border-rose-200',
                            default => 'bg-indigo-50 text-indigo-700 border border-indigo-200'
                        };
                    @endphp
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono uppercase shrink-0 {{ $logCls }}">
                        {{ $log->action }}
                    </span>
                    <span class="text-gray-700 truncate">{{ $log->description }}</span>
                </div>
                <div class="text-left sm:text-right shrink-0 text-[11px] text-gray-400 font-mono">
                    <span>{{ $log->user->name ?? 'Sistem' }} &bull; {{ $log->created_at->diffForHumans() }}</span>
                </div>
            </div>
            @empty
            <p class="text-xs text-gray-400 italic py-4 text-center">Belum ada aktivitas tercatat.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
