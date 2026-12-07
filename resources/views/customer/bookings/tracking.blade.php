@extends('layouts.customer')

@section('title', 'Live Progress Cuci — ' . $booking->booking_code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8 lg:space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('customer.bookings') }}" class="text-xs sm:text-sm text-amber-400 hover:underline inline-flex items-center gap-1.5 mb-1.5 font-medium">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Daftar Booking</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Live Tracking Pengerjaan</h1>
        </div>
        <button onclick="location.reload()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition">
            <i data-lucide="refresh-cw" class="w-4 h-4 text-amber-400"></i>
            <span>Refresh Status</span>
        </button>
    </div>

    <!-- TIKET UTAMA -->
    <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-slate-800/80 shadow-2xl space-y-6 sm:space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 border-b border-slate-800/80 pb-5 sm:pb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 mb-1">
                    <span class="text-2xl sm:text-3xl font-black text-white font-mono tracking-wider">{{ $booking->vehicle->plate_number }}</span>
                    @if($queue && $queue->is_priority)
                        <span class="px-3 py-1 rounded-lg bg-purple-500/20 border border-purple-500/40 text-purple-300 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider flex items-center gap-1.5">
                            <i data-lucide="crown" class="w-3.5 h-3.5"></i>
                            <span>PRIORITAS SULTAN</span>
                        </span>
                    @endif
                </div>
                <p class="text-xs sm:text-sm text-slate-400 font-medium">
                    {{ $booking->vehicle->brand }} {{ $booking->vehicle->model }} • {{ $booking->vehicle->category->name ?? 'Mobil' }}
                </p>
            </div>

            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-1 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-800/60">
                @if($queue)
                    <span class="text-xs sm:text-sm text-slate-400 block">Nomor Antrean:</span>
                    <span class="text-3xl sm:text-4xl font-black text-amber-400 font-mono">{{ $queue->queue_number }}</span>
                @else
                    <span class="text-xs sm:text-sm text-slate-400 block">Kode Booking:</span>
                    <span class="text-sm sm:text-base font-bold text-amber-400 font-mono">{{ $booking->booking_code }}</span>
                @endif
            </div>
        </div>

        <!-- PROGRESS BAR -->
        <div>
            @php
                $statuses = [
                    'BOOKED' => ['label' => 'Booking', 'icon' => 'calendar-check'],
                    'WAITING' => ['label' => 'Antrean', 'icon' => 'clock'],
                    'CALLED' => ['label' => 'Dipanggil', 'icon' => 'megaphone'],
                    'WASHING' => ['label' => 'Dicuci', 'icon' => 'sparkles'],
                    'FINISHING' => ['label' => 'Finishing', 'icon' => 'sparkles'],
                    'COMPLETED' => ['label' => 'Selesai', 'icon' => 'check-circle-2'],
                    'PAID' => ['label' => 'Lunas', 'icon' => 'receipt'],
                ];

                $statusKeys = array_keys($statuses);
                $currentIndex = array_search($booking->status, $statusKeys);
                if ($currentIndex === false) $currentIndex = 0;
            @endphp

            <div class="overflow-x-auto pb-4 no-scrollbar">
                <div class="flex items-center min-w-[550px] sm:min-w-[650px] justify-between relative px-3 py-2">
                    <div class="absolute top-1/2 left-6 right-6 h-1 bg-slate-800 -translate-y-1/2 z-0"></div>
                    <div class="absolute top-1/2 left-6 h-1 bg-gradient-to-r from-amber-500 to-emerald-400 -translate-y-1/2 z-0 transition-all duration-500"
                        style="width: calc({{ ($currentIndex / (count($statusKeys) - 1)) * 100 }}% - 24px);"></div>

                    @foreach($statuses as $key => $info)
                        @php
                            $stepIndex = array_search($key, $statusKeys);
                            $isPassed = $stepIndex < $currentIndex;
                            $isCurrent = $stepIndex === $currentIndex;
                        @endphp
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center text-xs sm:text-sm font-bold transition-all
                                {{ $isCurrent ? 'bg-amber-400 text-slate-950 ring-4 ring-amber-400/30 shadow-lg shadow-amber-400/30 scale-110' : '' }}
                                {{ $isPassed ? 'bg-emerald-500 text-white' : '' }}
                                {{ !$isPassed && !$isCurrent ? 'bg-slate-900 border-2 border-slate-700 text-slate-500' : '' }}">
                                @if($isPassed)
                                    <i data-lucide="check" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                                @else
                                    <i data-lucide="{{ $info['icon'] }}" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                                @endif
                            </div>
                            <span class="text-[10px] sm:text-xs font-bold mt-2.5 text-center max-w-[70px] leading-tight
                                {{ $isCurrent ? 'text-amber-400' : ($isPassed ? 'text-slate-200' : 'text-slate-500') }}">
                                {{ $info['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- DETAIL -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 pt-4 border-t border-slate-800 text-xs sm:text-sm">
            <div class="p-5 rounded-2xl bg-slate-950/60 border border-slate-800/80 space-y-2">
                <p class="font-bold uppercase tracking-wider text-slate-400 text-[10px] sm:text-xs">Rincian Paket:</p>
                <p class="text-xs sm:text-base font-bold text-white">{{ $booking->package->name ?? ($booking->service->name ?? 'Cuci Kendaraan') }}</p>
                @if($booking->addons->isNotEmpty())
                    <p class="text-slate-400 text-xs">Layanan Tambahan: {{ $booking->addons->pluck('name')->join(', ') }}</p>
                @endif
                <p class="text-amber-400 font-mono text-xs">Estimasi Waktu: ±{{ $booking->estimated_duration_minutes }} Menit</p>
            </div>

            <div class="p-5 rounded-2xl bg-slate-950/60 border border-slate-800/80 space-y-2">
                <p class="font-bold uppercase tracking-wider text-slate-400 text-[10px] sm:text-xs">Status Operasional:</p>
                <p class="text-xs sm:text-sm font-semibold text-slate-200 flex items-center gap-2">
                    <span>Status:</span>
                    <span class="px-2.5 py-0.5 rounded-lg bg-amber-400/10 text-amber-400 font-bold uppercase text-[10px] sm:text-xs">{{ $booking->status }}</span>
                </p>
                @if($queue && $queue->washProcess && $queue->washProcess->washer)
                    <p class="text-slate-400 text-xs">Petugas Cuci: <strong class="text-white">{{ $queue->washProcess->washer->name }}</strong></p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
