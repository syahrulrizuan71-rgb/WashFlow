@extends('layouts.admin')

@section('title', 'Job Board Petugas Cuci — WASHFLOW')
@section('page_title', 'Job Board Operasional Lapangan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-gray-900 font-['Outfit']">Papan Kerja Petugas Cuci</h2>
            <p class="text-xs text-gray-500 mt-0.5">Ambil antrean kerja dan perbarui status pengerjaan kendaraan secara real-time.</p>
        </div>
        <button type="button" onclick="location.reload()" class="self-start sm:self-auto dx-btn-outline px-4 py-2 rounded-lg text-xs">
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-indigo-600"></i>
            <span>Refresh</span>
        </button>
    </div>

    <!-- 3 KOLOM KANBAN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <!-- WAITING -->
        <div class="space-y-3.5">
            <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-between text-blue-700 font-bold text-xs">
                <span>1. SIAP DIAMBIL ({{ $waitingQueues->count() }})</span>
            </div>

            <div class="space-y-3.5">
                @forelse($waitingQueues as $q)
                <div class="dx-card dx-card-hover p-5 space-y-3.5 {{ $q->is_priority ? 'border-purple-300 ring-1 ring-purple-200' : '' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-indigo-600 font-mono">{{ $q->queue_number }}</span>
                        @if($q->is_priority)
                            <span class="px-2 py-0.5 rounded bg-purple-50 text-purple-700 border border-purple-200 font-bold text-[10px] flex items-center gap-1">
                                <i data-lucide="crown" class="w-3 h-3"></i>
                                <span>VIP SULTAN</span>
                            </span>
                        @endif
                    </div>
                    <div>
                        <span class="text-base font-bold text-gray-900 font-mono block">{{ $q->vehicle->plate_number }}</span>
                        <p class="text-xs text-gray-600 mt-0.5">{{ $q->vehicle->brand }} {{ $q->vehicle->model }}</p>
                    </div>
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-200 text-xs space-y-1">
                        <p class="text-indigo-700 font-semibold">{{ $q->booking->package->name ?? ($q->booking->service->name ?? 'Cuci') }}</p>
                        @if($q->booking->addons->isNotEmpty())
                            <p class="text-[11px] text-gray-500">Add-ons: {{ $q->booking->addons->pluck('name')->join(', ') }}</p>
                        @endif
                    </div>
                    <form action="{{ route('admin.wash-jobs.start', $q->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-lg gradient-info hover:opacity-95 text-white font-bold text-xs uppercase tracking-wider shadow-xs transition-all flex items-center justify-center gap-2">
                            <i data-lucide="play" class="w-3.5 h-3.5"></i>
                            <span>Ambil &amp; Mulai Cuci</span>
                        </button>
                    </form>
                </div>
                @empty
                <div class="dx-card p-8 text-gray-400 text-xs text-center italic">Tidak ada antrean menunggu.</div>
                @endforelse
            </div>
        </div>

        <!-- WASHING -->
        <div class="space-y-3.5">
            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between text-amber-800 font-bold text-xs">
                <span>2. SEDANG DICUCI ({{ $inWashQueues->count() }})</span>
            </div>

            <div class="space-y-3.5">
                @forelse($inWashQueues as $q)
                <div class="dx-card dx-card-hover p-5 border-amber-200 bg-amber-50/30 space-y-3.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-amber-600 font-mono">{{ $q->queue_number }}</span>
                        <span class="text-[11px] text-gray-500">Petugas: {{ $q->washProcess->washer->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-base font-bold text-gray-900 font-mono block">{{ $q->vehicle->plate_number }}</span>
                        <p class="text-xs text-gray-600 mt-0.5">{{ $q->vehicle->brand }} {{ $q->vehicle->model }}</p>
                    </div>
                    <div class="p-3 rounded-lg bg-white border border-gray-200 text-xs">
                        <p class="text-indigo-700 font-semibold">{{ $q->booking->package->name ?? ($q->booking->service->name ?? 'Cuci') }}</p>
                    </div>
                    <form action="{{ route('admin.wash-jobs.finishing', $q->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-lg gradient-warning hover:opacity-95 text-white font-bold text-xs uppercase tracking-wider shadow-xs transition-all flex items-center justify-center gap-2">
                            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                            <span>Pindah ke Finishing &rarr;</span>
                        </button>
                    </form>
                </div>
                @empty
                <div class="dx-card p-8 text-gray-400 text-xs text-center italic">Tidak ada kendaraan sedang dicuci.</div>
                @endforelse
            </div>
        </div>

        <!-- FINISHING -->
        <div class="space-y-3.5">
            <div class="p-3.5 rounded-xl bg-purple-50 border border-purple-200 flex items-center justify-between text-purple-700 font-bold text-xs">
                <span>3. TAHAP FINISHING ({{ $finishingQueues->count() }})</span>
            </div>

            <div class="space-y-3.5">
                @forelse($finishingQueues as $q)
                <div class="dx-card dx-card-hover p-5 border-purple-200 bg-purple-50/30 space-y-3.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xl font-bold text-purple-700 font-mono">{{ $q->queue_number }}</span>
                        <span class="text-[11px] text-gray-500">Petugas: {{ $q->washProcess->washer->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-base font-bold text-gray-900 font-mono block">{{ $q->vehicle->plate_number }}</span>
                        <p class="text-xs text-gray-600 mt-0.5">{{ $q->vehicle->brand }} {{ $q->vehicle->model }}</p>
                    </div>
                    <div class="p-3 rounded-lg bg-white border border-gray-200 text-xs">
                        <p class="text-gray-600">Pengeringan, Vacuum Interior, Lap Dashboard, Semir Ban &amp; Detailing.</p>
                    </div>
                    <form action="{{ route('admin.wash-jobs.complete', $q->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-lg gradient-success hover:opacity-95 text-white font-bold text-xs uppercase tracking-wider shadow-xs transition-all flex items-center justify-center gap-2">
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                            <span>Pengerjaan Selesai</span>
                        </button>
                    </form>
                </div>
                @empty
                <div class="dx-card p-8 text-gray-400 text-xs text-center italic">Tidak ada kendaraan di tahap finishing.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
