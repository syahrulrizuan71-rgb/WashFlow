@extends('layouts.admin')

@section('title', 'Master Layanan, Paket & Kategori — WASHFLOW')
@section('page_title', 'Master Layanan & Harga')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-200 pb-5">
        <div>
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="layers" class="w-5 h-5 text-emerald-600"></i>
                Katalog Layanan &amp; Tarif Operasional
            </h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola paket cuci bertingkat, add-on tambahan, dan penyesuaian biaya kategori kendaraan.</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" onclick="document.getElementById('modalAddPackage').classList.remove('hidden')" class="dx-btn-primary px-4 py-2.5 text-xs rounded-lg">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Paket</span>
            </button>
            <button type="button" onclick="document.getElementById('modalAddAddon').classList.remove('hidden')" class="dx-btn-outline px-4 py-2.5 text-xs rounded-lg">
                <i data-lucide="sparkles" class="w-4 h-4 text-emerald-600"></i>
                <span>Tambah Add-on</span>
            </button>
        </div>
    </div>

    <!-- 1. PAKET CUCI UTAMA -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="package" class="w-4 h-4 text-emerald-600"></i>
                Daftar Paket Cuci Komprehensif
            </h3>
            <span class="text-xs text-gray-500">Total: {{ $packages->count() }} Paket</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            @foreach($packages as $pkg)
                <div class="dx-card dx-card-hover p-5 sm:p-6 flex flex-col justify-between {{ $pkg->is_active ? '' : 'border-rose-200 opacity-75' }}">
                    <div>
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded border border-emerald-200">
                                    {{ $pkg->slug }}
                                </span>
                                <h4 class="text-base font-bold text-gray-900 mt-1.5 font-['Outfit']">{{ $pkg->name }}</h4>
                            </div>
                            <button type="button" onclick="openEditPackageModal(this)"
                                data-id="{{ $pkg->id }}"
                                data-name="{{ $pkg->name }}"
                                data-desc="{{ $pkg->description }}"
                                data-price-sm="{{ $pkg->price_small_medium }}"
                                data-price-lg="{{ $pkg->price_large_vip }}"
                                data-duration="{{ $pkg->estimated_duration_minutes }}"
                                data-target="{{ $pkg->target_vehicle_desc }}"
                                data-active="{{ $pkg->is_active ? 1 : 0 }}"
                                data-items="{{ $pkg->items->pluck('item_name')->implode("\n") }}"
                                class="dx-btn-outline p-2 rounded-lg"
                                title="Edit Paket">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>

                        <p class="text-xs text-gray-500 mb-4 line-clamp-2">{{ $pkg->description }}</p>

                        <div class="bg-gray-50 rounded-lg p-3.5 border border-gray-200 mb-4 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500 flex items-center gap-1.5">
                                    <i data-lucide="car" class="w-3.5 h-3.5 text-gray-400"></i> Small / Medium:
                                </span>
                                <span class="font-bold text-emerald-600 font-mono">Rp {{ number_format($pkg->price_small_medium, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs border-t border-gray-200 pt-2">
                                <span class="text-gray-500 flex items-center gap-1.5">
                                    <i data-lucide="truck" class="w-3.5 h-3.5 text-gray-400"></i> Large / VIP:
                                </span>
                                <span class="font-bold text-gray-900 font-mono">Rp {{ number_format($pkg->price_large_vip, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-gray-500 border-t border-gray-200 pt-2">
                                <span class="flex items-center gap-1.5">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-gray-400"></i> Estimasi Durasi:
                                </span>
                                <span class="text-gray-900 font-semibold">{{ $pkg->estimated_duration_minutes }} Menit</span>
                            </div>
                        </div>

                        @if($pkg->items->isNotEmpty())
                            <div class="space-y-1.5 mb-4">
                                <div class="text-[11px] font-semibold text-gray-700 uppercase tracking-wider">Item Layanan Termasuk:</div>
                                <ul class="text-xs text-gray-600 space-y-1">
                                    @foreach($pkg->items as $item)
                                        <li class="flex items-center gap-2">
                                            <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600 shrink-0"></i>
                                            <span>{{ $item->item_name }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="pt-3.5 border-t border-gray-200 flex items-center justify-between text-xs">
                        <span class="inline-flex items-center gap-1.5 font-medium {{ $pkg->is_active ? 'text-emerald-600' : 'text-rose-600' }}">
                            <span class="w-2 h-2 rounded-full {{ $pkg->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $pkg->is_active ? 'Aktif di POS & Online' : 'Nonaktif' }}
                        </span>
                        <span class="text-gray-400 text-[11px]">{{ $pkg->target_vehicle_desc }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 2. ADD-ONS & KATEGORI KENDARAAN -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- ADD-ONS -->
        <div class="dx-card p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                        <i data-lucide="sparkles" class="w-4 h-4 text-emerald-600"></i>
                        Layanan Tambahan (Add-On)
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Dipilih fleksibel saat kasir POS maupun booking customer.</p>
                </div>
                <button type="button" onclick="document.getElementById('modalAddAddon').classList.remove('hidden')" class="dx-btn-outline p-2 rounded-lg text-emerald-600">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach($addons as $addon)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-900 text-xs sm:text-sm">{{ $addon->name }}</span>
                                @if(!$addon->is_active)
                                    <span class="text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded border border-rose-200">Nonaktif</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-gray-500">{{ $addon->description ?? 'Tambahan perawatan bodi/kaca/mesin.' }}</p>
                            <div class="text-[10px] text-gray-400">
                                <i data-lucide="clock" class="w-3 h-3 inline"></i> +{{ $addon->estimated_duration_minutes }} Mnt
                            </div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="font-bold text-emerald-600 text-xs sm:text-sm font-mono">Rp {{ number_format($addon->price, 0, ',', '.') }}</div>
                            <button type="button" onclick="openEditAddonModal(this)"
                                data-id="{{ $addon->id }}"
                                data-name="{{ $addon->name }}"
                                data-price="{{ $addon->price }}"
                                data-duration="{{ $addon->estimated_duration_minutes }}"
                                data-desc="{{ $addon->description }}"
                                data-active="{{ $addon->is_active ? 1 : 0 }}"
                                class="dx-btn-outline p-2 rounded-lg">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- VEHICLE CATEGORIES & SURCHARGES -->
        <div class="dx-card p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                        <i data-lucide="tags" class="w-4 h-4 text-emerald-600"></i>
                        Kategori Ukuran &amp; Surcharge
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Tarif penyesuaian otomatis berdasarkan dimensi bodi.</p>
                </div>
                <button type="button" onclick="document.getElementById('modalAddCategory').classList.remove('hidden')" class="dx-btn-outline p-2 rounded-lg text-emerald-600">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="divide-y divide-gray-100">
                @foreach($categories as $cat)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $cat->type === 'MOBIL' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $cat->type }}
                                </span>
                                <span class="font-semibold text-gray-900 text-xs sm:text-sm">{{ $cat->name }}</span>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-0.5">{{ $cat->description }}</p>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="text-right">
                                <div class="text-xs font-bold font-mono {{ $cat->surcharge_amount > 0 ? 'text-emerald-600' : 'text-gray-400' }}">
                                    {{ $cat->surcharge_amount > 0 ? '+Rp ' . number_format($cat->surcharge_amount, 0, ',', '.') : 'Normal (Rp 0)' }}
                                </div>
                                <span class="text-[10px] text-gray-400">Surcharge</span>
                            </div>
                            <button type="button" onclick="openEditCategoryModal(this)"
                                data-id="{{ $cat->id }}"
                                data-name="{{ $cat->name }}"
                                data-type="{{ $cat->type }}"
                                data-surcharge="{{ $cat->surcharge_amount }}"
                                data-desc="{{ $cat->description }}"
                                class="dx-btn-outline p-2 rounded-lg">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- MODAL ADD PACKAGE -->
<div id="modalAddPackage" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-xl mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="package" class="w-4 h-4 text-emerald-600"></i>
                Tambah Paket Cuci Baru
            </h3>
            <button type="button" onclick="document.getElementById('modalAddPackage').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.services.packages.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Paket <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Paket Cuci Ultimate & Wax" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" rows="2" placeholder="Deskripsi ringkas layanan paket..." class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga Small / Medium (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price_small_medium" required min="0" step="5000" placeholder="50000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga Large / VIP (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price_large_vip" required min="0" step="5000" placeholder="65000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Estimasi Durasi (Menit) <span class="text-rose-500">*</span></label>
                    <input type="number" name="estimated_duration_minutes" required min="5" value="45" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan Target Kendaraan</label>
                    <input type="text" name="target_vehicle_desc" placeholder="Semua Motor & Mobil" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Rincian Item Cuci (1 Baris = 1 Item)</label>
                <textarea name="items" rows="3" placeholder="Snow Wash Touchless&#10;Pembersihan Velg & Kolong&#10;Interior Vac" class="dx-input w-full px-3.5 py-2 rounded-lg font-mono text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalAddPackage').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Paket
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PACKAGE -->
<div id="modalEditPackage" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-xl mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="edit-3" class="w-4 h-4 text-emerald-600"></i>
                Edit Paket Cuci
            </h3>
            <button type="button" onclick="document.getElementById('modalEditPackage').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="formEditPackage" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Paket <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_pkg_name" name="name" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi Singkat</label>
                <textarea id="edit_pkg_description" name="description" rows="2" class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga Small / Medium (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_pkg_price_sm" name="price_small_medium" required min="0" step="5000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga Large / VIP (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_pkg_price_lg" name="price_large_vip" required min="0" step="5000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Estimasi Durasi (Menit) <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_pkg_duration" name="estimated_duration_minutes" required min="5" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Keterangan Target Kendaraan</label>
                    <input type="text" id="edit_pkg_target" name="target_vehicle_desc" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Rincian Item Cuci (1 Baris = 1 Item)</label>
                <textarea id="edit_pkg_items" name="items" rows="3" class="dx-input w-full px-3.5 py-2 rounded-lg font-mono text-xs"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" id="edit_pkg_active" name="is_active" value="1" class="w-4 h-4 rounded border-gray-300 text-emerald-600">
                <label for="edit_pkg_active" class="text-xs font-medium text-gray-700">Status Paket Aktif &amp; Tersedia</label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalEditPackage').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Perbarui Paket
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ADD ADDON -->
<div id="modalAddAddon" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-md mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="sparkles" class="w-4 h-4 text-emerald-600"></i>
                Tambah Layanan Tambahan (Add-On)
            </h3>
            <button type="button" onclick="document.getElementById('modalAddAddon').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.services.addons.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Add-On <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Fogging Disinfektan Interior" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tarif Harga (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" required min="0" step="5000" placeholder="25000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Durasi Tambahan (Menit)</label>
                    <input type="number" name="estimated_duration_minutes" required min="5" value="15" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi Layanan</label>
                <textarea name="description" rows="2" placeholder="Fungsi dan keunggulan add-on..." class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalAddAddon').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Add-On
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT ADDON -->
<div id="modalEditAddon" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-md mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="edit-3" class="w-4 h-4 text-emerald-600"></i>
                Edit Layanan Tambahan (Add-On)
            </h3>
            <button type="button" onclick="document.getElementById('modalEditAddon').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="formEditAddon" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Add-On <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_addon_name" name="name" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tarif Harga (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_addon_price" name="price" required min="0" step="5000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Durasi Tambahan (Menit)</label>
                    <input type="number" id="edit_addon_duration" name="estimated_duration_minutes" required min="5" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi Layanan</label>
                <textarea id="edit_addon_description" name="description" rows="2" class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" id="edit_addon_active" name="is_active" value="1" class="w-4 h-4 rounded border-gray-300 text-emerald-600">
                <label for="edit_addon_active" class="text-xs font-medium text-gray-700">Status Add-On Aktif</label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalEditAddon').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Perbarui Add-On
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ADD CATEGORY -->
<div id="modalAddCategory" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-md mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="car" class="w-4 h-4 text-emerald-600"></i>
                Tambah Kategori Kendaraan
            </h3>
            <button type="button" onclick="document.getElementById('modalAddCategory').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.services.categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Mobil Besar / Large MPV" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipe Kendaraan <span class="text-rose-500">*</span></label>
                    <select name="type" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                        <option value="MOBIL">MOBIL</option>
                        <option value="MOTOR">MOTOR</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Surcharge (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="surcharge_amount" required min="0" step="5000" value="0" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Contoh Kendaraan / Deskripsi</label>
                <textarea name="description" rows="2" placeholder="Contoh: Innova, Fortuner, Pajero..." class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalAddCategory').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT CATEGORY -->
<div id="modalEditCategory" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-md mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="edit-3" class="w-4 h-4 text-emerald-600"></i>
                Edit Kategori Kendaraan
            </h3>
            <button type="button" onclick="document.getElementById('modalEditCategory').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="formEditCategory" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_cat_name" name="name" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipe Kendaraan <span class="text-rose-500">*</span></label>
                    <select id="edit_cat_type" name="type" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                        <option value="MOBIL">MOBIL</option>
                        <option value="MOTOR">MOTOR</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Surcharge (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_cat_surcharge" name="surcharge_amount" required min="0" step="5000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Contoh Kendaraan / Deskripsi</label>
                <textarea id="edit_cat_description" name="description" rows="2" class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalEditCategory').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditPackageModal(btn) {
    const ds = btn.dataset;
    document.getElementById('formEditPackage').action = `/admin/services/packages/${ds.id}`;
    document.getElementById('edit_pkg_name').value = ds.name;
    document.getElementById('edit_pkg_description').value = ds.desc || '';
    document.getElementById('edit_pkg_price_sm').value = ds.priceSm;
    document.getElementById('edit_pkg_price_lg').value = ds.priceLg;
    document.getElementById('edit_pkg_duration').value = ds.duration;
    document.getElementById('edit_pkg_target').value = ds.target || '';
    document.getElementById('edit_pkg_active').checked = ds.active === '1';
    document.getElementById('edit_pkg_items').value = ds.items || '';
    document.getElementById('modalEditPackage').classList.remove('hidden');
}

function openEditAddonModal(btn) {
    const ds = btn.dataset;
    document.getElementById('formEditAddon').action = `/admin/services/addons/${ds.id}`;
    document.getElementById('edit_addon_name').value = ds.name;
    document.getElementById('edit_addon_price').value = ds.price;
    document.getElementById('edit_addon_duration').value = ds.duration;
    document.getElementById('edit_addon_description').value = ds.desc || '';
    document.getElementById('edit_addon_active').checked = ds.active === '1';
    document.getElementById('modalEditAddon').classList.remove('hidden');
}

function openEditCategoryModal(btn) {
    const ds = btn.dataset;
    document.getElementById('formEditCategory').action = `/admin/services/categories/${ds.id}`;
    document.getElementById('edit_cat_name').value = ds.name;
    document.getElementById('edit_cat_type').value = ds.type;
    document.getElementById('edit_cat_surcharge').value = ds.surcharge;
    document.getElementById('edit_cat_description').value = ds.desc || '';
    document.getElementById('modalEditCategory').classList.remove('hidden');
}
</script>
@endsection
