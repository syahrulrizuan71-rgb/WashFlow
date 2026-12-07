@extends('layouts.customer')

@section('title', 'Kendaraan Saya — WASHFLOW')

@section('content')
<div class="space-y-6 sm:space-y-8 lg:space-y-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Kendaraan Saya</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">Kelola daftar mobil dan sepeda motor Anda untuk mempercepat proses booking cuci.</p>
        </div>
        <button onclick="document.getElementById('addVehicleModal').classList.remove('hidden')" class="w-full sm:w-auto px-5 py-2.5 sm:py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-xs sm:text-sm shadow-md shadow-amber-500/20 flex items-center justify-center gap-2 transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Kendaraan Baru</span>
        </button>
    </div>

    <!-- DAFTAR KENDARAAN -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-8">
        @forelse($vehicles as $v)
        <div class="glass-panel p-5 sm:p-7 rounded-2xl sm:rounded-3xl border border-slate-800/80 flex flex-col justify-between hover:border-slate-700 transition-all space-y-5">
            <div class="space-y-3.5 sm:space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded-lg bg-amber-400/10 text-amber-400 border border-amber-400/20 text-[10px] sm:text-xs font-bold uppercase tracking-wider">
                        {{ $v->category->type ?? 'MOBIL' }} • {{ $v->category->name ?? 'Kategori' }}
                    </span>
                    <span class="text-xs text-slate-400 font-mono">{{ $v->year ? 'Tahun ' . $v->year : '' }}</span>
                </div>

                <div>
                    <span class="text-2xl sm:text-3xl font-black text-white font-mono tracking-wider block mb-1">{{ $v->plate_number }}</span>
                    <p class="text-xs sm:text-base font-bold text-slate-200">{{ $v->brand }} {{ $v->model }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">Warna: {{ $v->color ?? '-' }}</p>
                </div>

                @if($v->notes)
                <p class="text-xs text-slate-400 bg-slate-950/60 p-3 rounded-xl border border-slate-800 italic">
                    "{{ $v->notes }}"
                </p>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                <a href="{{ route('customer.bookings.create', ['vehicle_id' => $v->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-400/10 hover:bg-amber-400/20 text-amber-400 text-xs sm:text-sm font-bold transition-colors">
                    <i data-lucide="calendar-check" class="w-4 h-4"></i>
                    <span>Booking Cuci</span>
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full glass-panel p-8 sm:p-14 rounded-2xl sm:rounded-3xl border border-slate-800/80 text-center space-y-4 sm:space-y-5">
            <div class="w-16 h-16 rounded-2xl bg-slate-900 border border-slate-800 text-slate-400 flex items-center justify-center text-xl mx-auto">
                <i data-lucide="car" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-white font-['Outfit']">Belum Ada Kendaraan Terdaftar</h3>
            <p class="text-xs sm:text-sm text-slate-400 max-w-sm mx-auto">Tambahkan mobil atau motor Anda agar dapat melakukan booking cuci dengan lebih mudah.</p>
            <button onclick="document.getElementById('addVehicleModal').classList.remove('hidden')" class="px-6 py-3 rounded-xl bg-amber-400 text-slate-950 font-bold text-xs sm:text-sm inline-flex items-center gap-2 shadow-lg shadow-amber-500/20 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Kendaraan Sekarang</span>
            </button>
        </div>
        @endforelse
    </div>
</div>

<!-- MODAL TAMBAH KENDARAAN -->
<div id="addVehicleModal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6">
    <div class="glass-panel w-full max-w-xl p-6 sm:p-8 rounded-2xl sm:rounded-3xl border border-slate-700 shadow-2xl space-y-5 sm:space-y-6 max-h-[90vh] overflow-y-auto no-scrollbar">
        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
            <h3 class="text-base sm:text-xl font-bold text-white font-['Outfit']">Tambah Kendaraan Baru</h3>
            <button onclick="document.getElementById('addVehicleModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('customer.vehicles.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Nomor Polisi (Plat) *</label>
                    <input type="text" name="plate_number" required placeholder="B 1234 SUL"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono text-xs sm:text-sm focus:outline-none focus:border-amber-400 uppercase">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Kategori Kendaraan *</label>
                    <select name="category_id" required
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">[{{ $cat->type }}] {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Merek *</label>
                    <input type="text" name="brand" required placeholder="Toyota / Honda"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Model / Tipe *</label>
                    <input type="text" name="model" required placeholder="Fortuner / Brio"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Warna</label>
                    <input type="text" name="color" placeholder="Hitam"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Tahun Kendaraan</label>
                    <input type="number" name="year" placeholder="{{ date('Y') }}" min="1990" max="{{ date('Y') + 1 }}"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Catatan Perawatan</label>
                    <input type="text" name="notes" placeholder="Cat coating / wrap stiker"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addVehicleModal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs sm:text-sm font-semibold transition">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 sm:py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-xs sm:text-sm shadow-md shadow-amber-500/20 transition">
                    Simpan Kendaraan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
