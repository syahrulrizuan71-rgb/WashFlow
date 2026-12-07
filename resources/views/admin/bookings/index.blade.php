@extends('layouts.admin')

@section('title', 'Manajemen Booking & Reservasi — WASHFLOW')
@section('page_title', 'Daftar Reservasi Booking')

@section('content')
<div class="space-y-6">

    <!-- FILTER BAR -->
    <div class="dx-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-gray-900 font-['Outfit']">Daftar Reservasi Booking Daring</h2>
            <p class="text-xs text-gray-500 mt-0.5">Verifikasi kehadiran pelanggan untuk memasukkan kendaraan ke antrean cuci.</p>
        </div>

        <form action="{{ route('admin.bookings.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari Plat / Kode / Nama..."
                class="dx-input flex-1 min-w-0 sm:flex-initial px-3.5 py-2 rounded-lg text-xs">

            <input type="date" name="date" value="{{ $date }}" class="dx-input max-w-full px-3.5 py-2 rounded-lg text-xs">

            <select name="status" class="dx-input max-w-full px-3.5 py-2 rounded-lg text-xs">
                <option value="">-- Semua Status --</option>
                <option value="BOOKED" {{ $status === 'BOOKED' ? 'selected' : '' }}>BOOKED (Dipesan)</option>
                <option value="WAITING" {{ $status === 'WAITING' ? 'selected' : '' }}>WAITING (Antrean)</option>
                <option value="WASHING" {{ $status === 'WASHING' ? 'selected' : '' }}>WASHING (Dicuci)</option>
                <option value="COMPLETED" {{ $status === 'COMPLETED' ? 'selected' : '' }}>COMPLETED (Selesai)</option>
                <option value="PAID" {{ $status === 'PAID' ? 'selected' : '' }}>PAID (Lunas)</option>
                <option value="CANCELLED" {{ $status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED (Dibatalkan)</option>
            </select>

            <button type="submit" class="dx-btn-primary whitespace-nowrap px-4 py-2 rounded-lg text-xs">
                Filter
            </button>
        </form>
    </div>

    <!-- TABEL BOOKING -->
    <div class="dx-card overflow-hidden">
        <div class="table-responsive">
            <table class="data-table text-xs min-w-[850px]">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Kendaraan</th>
                        <th>Pelanggan</th>
                        <th>Paket / Layanan</th>
                        <th>Jadwal Kedatangan</th>
                        <th>Estimasi Biaya</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr>
                        <td class="font-mono font-bold text-emerald-600 whitespace-nowrap">{{ $b->booking_code }}</td>
                        <td>
                            <span class="font-bold text-gray-900 font-mono block">{{ $b->vehicle->plate_number }}</span>
                            <span class="text-[11px] text-gray-500 block mt-0.5">{{ $b->vehicle->brand }} {{ $b->vehicle->model }} ({{ $b->vehicle->category->name ?? 'Mobil' }})</span>
                        </td>
                        <td class="text-gray-800 font-medium">
                            {{ $b->customer->name }}
                            <span class="block text-[11px] text-gray-500 mt-0.5">{{ $b->customer->phone }}</span>
                        </td>
                        <td class="text-gray-700">
                            {{ $b->package->name ?? ($b->service->name ?? 'Cuci Kendaraan') }}
                        </td>
                        <td class="text-gray-600 whitespace-nowrap">
                            {{ $b->booking_date->isoFormat('D MMM Y') }} &bull; {{ substr($b->booking_time, 0, 5) }} WIB
                        </td>
                        <td class="font-mono font-bold text-gray-900 whitespace-nowrap">
                            Rp{{ number_format($b->estimated_price, 0, ',', '.') }}
                        </td>
                        <td class="whitespace-nowrap">
                            @php
                                $badgeClass = match($b->status) {
                                    'COMPLETED', 'PAID' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'WASHING', 'FINISHING' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                    'CANCELLED' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                    default => 'bg-blue-50 text-blue-700 border border-blue-200'
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase {{ $badgeClass }}">
                                {{ $b->status }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                @if($b->status === 'BOOKED')
                                <form action="{{ route('admin.bookings.confirm', $b->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition-colors">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        <span>Check-in</span>
                                    </button>
                                </form>
                                @endif

                                @if(!in_array($b->status, ['COMPLETED', 'PAID', 'CANCELLED']))
                                <button type="button" onclick="openCancelModal({{ $b->id }}, '{{ $b->booking_code }}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors">
                                    <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                    <span>Batal</span>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-gray-400 italic">Tidak ada data booking yang sesuai dengan filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
        <div class="p-4 border-t border-gray-200">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>
</div>

<!-- MODAL CANCEL BOOKING -->
<div id="cancelModal" class="hidden fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="dx-card w-full max-w-md p-6 shadow-2xl space-y-4">
        <h3 class="text-base font-bold text-gray-900 font-['Outfit']">Batalkan Reservasi Booking</h3>
        <p class="text-xs text-gray-500">Masukkan alasan pembatalan reservasi <strong id="cancelCode" class="text-emerald-600 font-mono"></strong>:</p>

        <form id="cancelForm" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Alasan Pembatalan *</label>
                <input type="text" name="reason" required placeholder="Pelanggan membatalkan jadwal / berhalangan hadir"
                    class="dx-input w-full px-3.5 py-2.5 rounded-lg text-xs">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Tutup
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                    Konfirmasi Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openCancelModal(bookingId, bookingCode) {
    document.getElementById('cancelCode').innerText = bookingCode;
    document.getElementById('cancelForm').action = `/admin/bookings/${bookingId}/cancel`;
    document.getElementById('cancelModal').classList.remove('hidden');
}
</script>
@endsection
