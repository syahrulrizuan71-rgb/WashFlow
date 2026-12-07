@extends('layouts.admin')

@section('title', 'Manajemen Antrean Kendaraan — WASHFLOW')
@section('page_title', 'Papan Antrean & Pemanggilan')

@section('content')
<div class="space-y-6">

    <!-- FILTER BAR -->
    <div class="dx-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-gray-900 font-['Outfit']">Papan Antrean Harian</h2>
            <p class="text-xs text-gray-500 mt-0.5">Atur pemanggilan kendaraan, jalur prioritas Member Sultan, dan alur pengerjaan.</p>
        </div>

        <form action="{{ route('admin.queue.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="date" name="date" value="{{ $date }}" class="dx-input px-3.5 py-2 rounded-lg text-xs">

            <select name="status" class="dx-input px-3.5 py-2 rounded-lg text-xs">
                <option value="">-- Semua Status --</option>
                <option value="WAITING" {{ $status === 'WAITING' ? 'selected' : '' }}>Menunggu (WAITING)</option>
                <option value="CALLED" {{ $status === 'CALLED' ? 'selected' : '' }}>Dipanggil (CALLED)</option>
                <option value="WASHING" {{ $status === 'WASHING' ? 'selected' : '' }}>Sedang Cuci (WASHING)</option>
                <option value="FINISHING" {{ $status === 'FINISHING' ? 'selected' : '' }}>Finishing (FINISHING)</option>
                <option value="COMPLETED" {{ $status === 'COMPLETED' ? 'selected' : '' }}>Selesai (COMPLETED)</option>
            </select>

            <button type="submit" class="dx-btn-primary px-4 py-2 rounded-lg text-xs">
                Filter
            </button>
        </form>
    </div>

    <!-- TABEL ANTREAN -->
    <div class="dx-card overflow-hidden">
        <div class="table-responsive">
            <table class="data-table text-xs min-w-[780px]">
                <thead>
                    <tr>
                        <th>No. Antrean</th>
                        <th>Kendaraan</th>
                        <th>Pelanggan</th>
                        <th>Paket / Layanan</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($queues as $q)
                    <tr>
                        <td>
                            <span class="text-base font-bold text-indigo-600 font-mono">{{ $q->queue_number }}</span>
                        </td>
                        <td>
                            <span class="font-bold text-gray-900 font-mono block">{{ $q->vehicle->plate_number }}</span>
                            <span class="text-[11px] text-gray-500 block mt-0.5">{{ $q->vehicle->brand }} {{ $q->vehicle->model }} ({{ $q->vehicle->category->name ?? 'Mobil' }})</span>
                        </td>
                        <td class="text-gray-800 font-medium">
                            {{ $q->booking->customer->name ?? '-' }}
                            <span class="block text-[11px] text-gray-500 mt-0.5">{{ $q->booking->customer->phone ?? '' }}</span>
                        </td>
                        <td class="text-gray-700">
                            {{ $q->booking->package->name ?? ($q->booking->service->name ?? 'Cuci Kendaraan') }}
                        </td>
                        <td class="whitespace-nowrap">
                            <form action="{{ route('admin.queue.priority', $q->id) }}" method="POST">
                                @csrf
                                <button type="submit" title="Klik untuk toggle prioritas" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase transition-colors
                                    {{ $q->is_priority ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-gray-100 text-gray-500 hover:text-gray-800 border border-gray-200' }}">
                                    @if($q->is_priority)
                                        <i data-lucide="crown" class="w-3 h-3"></i>
                                        <span>VIP SULTAN</span>
                                    @else
                                        <span>Reguler</span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="whitespace-nowrap">
                            @php
                                $queueBadgeClass = match($q->status) {
                                    'COMPLETED' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'WASHING', 'FINISHING' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                    'CALLED' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                    default => 'bg-gray-100 text-gray-600 border border-gray-200'
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase {{ $queueBadgeClass }}">
                                {{ $q->status }}
                            </span>
                        </td>
                        <td class="text-gray-600 whitespace-nowrap">
                            {{ $q->washProcess->washer->name ?? 'Belum Diambil' }}
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                @if($q->status === 'WAITING')
                                <form action="{{ route('admin.queue.call', $q->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-xs transition-colors">
                                        Panggil
                                    </button>
                                </form>
                                @endif

                                @if(!auth()->user()->isWasher())
                                <a href="{{ route('admin.pos.create', ['booking_id' => $q->booking_id]) }}" class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-semibold text-xs transition-colors">
                                    POS Kasir &rarr;
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-gray-400 italic">Tidak ada antrean kendaraan pada tanggal ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
