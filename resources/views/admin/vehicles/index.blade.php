@extends('layouts.admin')

@section('title', 'Manajemen Data Kendaraan — WASHFLOW')
@section('page_title', 'Data Kendaraan Pelanggan')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="car" class="w-5 h-5 text-emerald-600"></i>
                Master Kendaraan
            </h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola data motor &amp; mobil pelanggan beserta kategori ukuran dan histori cuci.</p>
        </div>
        <div>
            <button type="button" onclick="document.getElementById('modalAddVehicle').classList.remove('hidden')" class="dx-btn-primary px-4 py-2.5 text-xs rounded-lg">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Kendaraan</span>
            </button>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="dx-card p-5">
        <form method="GET" action="{{ route('admin.vehicles.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3.5">
            <div class="md:col-span-6 relative">
                <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari plat nomor, merek, tipe, atau nama pemilik..." class="dx-input w-full pl-10 pr-4 py-2.5 text-xs rounded-lg">
            </div>
            <div class="md:col-span-4">
                <select name="category_id" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- Semua Kategori Kendaraan --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->type }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="dx-btn-outline w-full text-xs py-2.5 px-3 rounded-lg">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'category_id']))
                    <a href="{{ route('admin.vehicles.index') }}" class="bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold py-2.5 px-3 rounded-lg border border-rose-200 flex items-center justify-center">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Vehicles Table -->
    <div class="dx-card overflow-hidden">
        <div class="table-responsive">
            <table class="data-table text-xs min-w-[750px]">
                <thead>
                    <tr>
                        <th>Plat Nomor</th>
                        <th>Kendaraan</th>
                        <th>Kategori &amp; Tipe</th>
                        <th>Pemilik (Customer)</th>
                        <th>Membership</th>
                        <th>Catatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 font-mono font-bold text-xs tracking-wider">
                                    {{ $vehicle->plate_number }}
                                </span>
                            </td>
                            <td>
                                <div class="font-semibold text-gray-900">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                                <div class="text-[11px] text-gray-500">{{ $vehicle->color ?? 'Warna -' }} {{ $vehicle->year ? '(' . $vehicle->year . ')' : '' }}</div>
                            </td>
                            <td>
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $vehicle->category->type === 'MOBIL' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ $vehicle->category->type }}
                                    </span>
                                    <span class="text-gray-700 font-medium">{{ $vehicle->category->name }}</span>
                                </div>
                                @if($vehicle->category->surcharge_amount > 0)
                                    <div class="text-[10px] text-amber-600 mt-0.5">+Rp {{ number_format($vehicle->category->surcharge_amount, 0, ',', '.') }} Surcharge</div>
                                @endif
                            </td>
                            <td>
                                @if($vehicle->customer)
                                    <a href="{{ route('admin.customers.show', $vehicle->customer->id) }}" class="font-semibold text-gray-900 hover:text-emerald-600 transition flex items-center gap-1">
                                        <i data-lucide="user" class="w-3 h-3 text-gray-400"></i>
                                        {{ $vehicle->customer->name }}
                                    </a>
                                    <div class="text-[11px] text-gray-500">{{ $vehicle->customer->phone }}</div>
                                @else
                                    <span class="text-gray-400 italic">Tanpa Pemilik</span>
                                @endif
                            </td>
                            <td>
                                @if($vehicle->activeMembership)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 text-[10px] font-bold border border-purple-200">
                                        <i data-lucide="crown" class="w-3 h-3"></i>
                                        {{ $vehicle->activeMembership->plan->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400 text-[11px]">Reguler</span>
                                @endif
                            </td>
                            <td class="text-gray-500 text-[11px] max-w-xs truncate">
                                {{ $vehicle->notes ?? '-' }}
                            </td>
                            <td class="text-center">
                                <button type="button" onclick="openEditVehicleModal(this)"
                                    data-id="{{ $vehicle->id }}"
                                    data-plate="{{ $vehicle->plate_number }}"
                                    data-category-id="{{ $vehicle->category_id }}"
                                    data-brand="{{ $vehicle->brand }}"
                                    data-model="{{ $vehicle->model }}"
                                    data-color="{{ $vehicle->color }}"
                                    data-year="{{ $vehicle->year }}"
                                    data-notes="{{ $vehicle->notes }}"
                                    class="dx-btn-outline p-2 rounded-lg"
                                    title="Edit Data Kendaraan">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-gray-400 italic">
                                Belum ada data kendaraan yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vehicles->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $vehicles->links() }}
            </div>
        @endif
    </div>
</div>

<!-- MODAL ADD VEHICLE -->
<div id="modalAddVehicle" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-lg mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="car" class="w-5 h-5 text-emerald-600"></i>
                Tambah Kendaraan Baru
            </h3>
            <button type="button" onclick="document.getElementById('modalAddVehicle').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.vehicles.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pemilik (Customer) <span class="text-rose-500">*</span></label>
                <select name="customer_id" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Plat Nomor <span class="text-rose-500">*</span></label>
                    <input type="text" name="plate_number" required placeholder="B 1234 XYZ" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg font-mono uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kategori Ukuran <span class="text-rose-500">*</span></label>
                    <select name="category_id" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->type }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Merek <span class="text-rose-500">*</span></label>
                    <input type="text" name="brand" required placeholder="Toyota, Honda, Yamaha..." class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Model / Tipe <span class="text-rose-500">*</span></label>
                    <input type="text" name="model" required placeholder="Avanza, NMAX, Pajero..." class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Warna</label>
                    <input type="text" name="color" placeholder="Hitam Metalik, Putih..." class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tahun</label>
                    <input type="number" name="year" min="1990" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Tambahan</label>
                <textarea name="notes" rows="2" placeholder="Catatan kondisi khusus bodi..." class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalAddVehicle').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Kendaraan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT VEHICLE -->
<div id="modalEditVehicle" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-lg mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="edit-3" class="w-5 h-5 text-emerald-600"></i>
                Edit Data Kendaraan
            </h3>
            <button type="button" onclick="document.getElementById('modalEditVehicle').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="formEditVehicle" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Plat Nomor <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_plate_number" name="plate_number" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg font-mono uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kategori Ukuran <span class="text-rose-500">*</span></label>
                    <select id="edit_category_id" name="category_id" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->type }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Merek <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_brand" name="brand" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Model / Tipe <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_model" name="model" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Warna</label>
                    <input type="text" id="edit_color" name="color" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tahun</label>
                    <input type="number" id="edit_year" name="year" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan Tambahan</label>
                <textarea id="edit_notes" name="notes" rows="2" class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalEditVehicle').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Perbarui Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditVehicleModal(btn) {
    const ds = btn.dataset;
    document.getElementById('formEditVehicle').action = `/admin/vehicles/${ds.id}`;
    document.getElementById('edit_plate_number').value = ds.plate;
    document.getElementById('edit_category_id').value = ds.categoryId;
    document.getElementById('edit_brand').value = ds.brand;
    document.getElementById('edit_model').value = ds.model;
    document.getElementById('edit_color').value = ds.color || '';
    document.getElementById('edit_year').value = ds.year || '';
    document.getElementById('edit_notes').value = ds.notes || '';
    document.getElementById('modalEditVehicle').classList.remove('hidden');
}
</script>
@endsection
