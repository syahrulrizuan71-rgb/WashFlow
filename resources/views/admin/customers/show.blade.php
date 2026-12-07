@extends('layouts.admin')

@section('title', 'Detail Pelanggan — ' . $customer->name)
@section('page_title', 'Profil & CRM Pelanggan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.customers.index') }}" class="text-xs text-emerald-600 hover:underline flex items-center gap-1.5 mb-1 font-semibold">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Database Pelanggan</span>
            </a>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 font-['Outfit']">{{ $customer->name }}</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="document.getElementById('editCustomerModal').classList.remove('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                Edit Profil
            </button>
            <button type="button" onclick="document.getElementById('addVehicleModal').classList.remove('hidden')" class="dx-btn-primary px-4 py-2 rounded-lg text-xs">
                + Tambah Kendaraan
            </button>
        </div>
    </div>

    <!-- 4 SUMMARY BADGES -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="dx-card dx-card-hover p-4 sm:p-5">
            <p class="text-xs text-gray-500 truncate">Total Kunjungan</p>
            <p class="text-xl font-bold text-gray-900 font-mono mt-1 truncate">{{ $customer->total_visits }}x</p>
        </div>

        <div class="dx-card dx-card-hover p-4 sm:p-5">
            <p class="text-xs text-gray-500 truncate">Total Belanja (LTV)</p>
            <p class="text-xl font-bold text-emerald-600 font-mono mt-1 truncate">Rp{{ number_format($customer->total_spent, 0, ',', '.') }}</p>
        </div>

        <div class="dx-card dx-card-hover p-4 sm:p-5">
            <p class="text-xs text-gray-500 truncate">Stamp Loyalitas</p>
            <p class="text-xl font-bold text-emerald-600 font-mono mt-1 truncate">{{ $customer->loyalty->current_stamps ?? 0 }} / 5 Stamp</p>
        </div>

        <div class="dx-card dx-card-hover p-4 sm:p-5">
            <p class="text-xs text-gray-500 truncate">Kendaraan</p>
            <p class="text-xl font-bold text-purple-600 font-mono mt-1 truncate">{{ $customer->vehicles->count() }} Unit</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- LEFT 1 COL: GARASI, MEMBERSHIP, LOYALTY -->
        <div class="space-y-5">
            <div class="dx-card p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                    <h3 class="text-sm font-bold text-gray-900">Garasi Kendaraan ({{ $customer->vehicles->count() }})</h3>
                    <button type="button" onclick="document.getElementById('addVehicleModal').classList.remove('hidden')" class="text-xs text-emerald-600 font-semibold hover:underline">+ Tambah</button>
                </div>

                <div class="space-y-3">
                    @forelse($customer->vehicles as $v)
                    <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-emerald-600 text-xs sm:text-sm">{{ $v->plate_number }}</span>
                            <span class="text-[10px] uppercase font-bold text-gray-600 px-2 py-0.5 rounded bg-white border border-gray-200">{{ $v->category->type }}</span>
                        </div>
                        <p class="text-xs font-bold text-gray-900">{{ $v->brand }} {{ $v->model }}</p>
                        <p class="text-[11px] text-gray-500">{{ $v->category->name ?? '' }} &bull; Warna: {{ $v->color ?? '-' }}</p>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 italic py-2">Belum ada kendaraan.</p>
                    @endforelse
                </div>
            </div>

            <div class="dx-card p-5 space-y-4">
                <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Status Membership</h3>

                @forelse($customer->memberships as $mem)
                <div class="p-3.5 rounded-lg bg-gray-50 border border-gray-200 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-emerald-600">{{ $mem->plan->name }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $mem->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600' }}">
                            {{ $mem->status }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Sisa Kuota:</span>
                        <span class="font-mono font-bold text-gray-900">{{ $mem->remaining_quota }} / {{ $mem->total_quota }}x</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kedaluwarsa:</span>
                        <span class="text-gray-700 font-medium">{{ $mem->expiry_date->format('d/m/Y') }}</span>
                    </div>
                </div>
                @empty
                <p class="text-xs text-gray-400 italic py-2">Tidak ada keanggotaan aktif.</p>
                @endforelse
            </div>

            <div class="dx-card p-5 space-y-4">
                <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Voucher Reward Loyalitas</h3>

                <div class="space-y-2.5">
                    @forelse($customer->loyalty->rewards ?? [] as $rwd)
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-200 flex items-center justify-between text-xs gap-3">
                        <div>
                            <span class="font-mono font-bold text-emerald-600 block">{{ $rwd->reward_code }}</span>
                            <span class="text-[11px] text-gray-600">{{ $rwd->title }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase shrink-0 {{ $rwd->status === 'AVAILABLE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500' }}">
                            {{ $rwd->status }}
                        </span>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 italic py-2">Belum ada kupon reward.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- RIGHT 2 COLS: RIWAYAT TRANSAKSI & BOOKING -->
        <div class="lg:col-span-2 space-y-6">
            <div class="dx-card overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="text-sm font-bold text-gray-900">Riwayat Transaksi</h3>
                </div>
                <div class="table-responsive">
                    <table class="data-table text-xs min-w-[550px]">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Kendaraan</th>
                                <th>Total Bayar</th>
                                <th>Metode</th>
                                <th>Tanggal</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->transactions as $trx)
                            <tr>
                                <td class="font-mono font-bold text-emerald-600">{{ $trx->invoice_number }}</td>
                                <td class="font-mono">{{ $trx->vehicle->plate_number ?? '-' }}</td>
                                <td class="font-mono font-bold text-gray-900">Rp{{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                                <td>{{ $trx->payment_method }}</td>
                                <td class="text-gray-500">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.transactions.show', $trx->id) }}" class="text-emerald-600 hover:underline font-semibold">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-gray-400 italic">Belum ada transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="dx-card overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="text-sm font-bold text-gray-900">Riwayat Booking</h3>
                </div>
                <div class="table-responsive">
                    <table class="data-table text-xs min-w-[500px]">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Kendaraan</th>
                                <th>Paket</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->bookings as $bk)
                            <tr>
                                <td class="font-mono font-bold text-emerald-600">{{ $bk->booking_code }}</td>
                                <td class="font-mono">{{ $bk->vehicle->plate_number ?? '-' }}</td>
                                <td class="text-gray-700">{{ $bk->package->name ?? ($bk->service->name ?? 'Cuci') }}</td>
                                <td class="text-gray-500">{{ $bk->booking_date->format('d/m/Y') }} {{ substr($bk->booking_time, 0, 5) }}</td>
                                <td>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-gray-100 text-gray-700 border border-gray-200">{{ $bk->status }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-400 italic">Belum ada data booking.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL EDIT CUSTOMER -->
<div id="editCustomerModal" class="hidden fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="dx-card w-full max-w-md p-6 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">
        <h3 class="text-base font-bold text-gray-900 font-['Outfit']">Edit Data Pelanggan</h3>

        <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" required value="{{ $customer->name }}" class="dx-input w-full px-3.5 py-2.5 rounded-lg text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">No. HP / WhatsApp *</label>
                <input type="text" name="phone" required value="{{ $customer->phone }}" class="dx-input w-full px-3.5 py-2.5 rounded-lg text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ $customer->email }}" class="dx-input w-full px-3.5 py-2.5 rounded-lg text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Alamat</label>
                <textarea name="address" rows="3" class="dx-input w-full px-3.5 py-2.5 rounded-lg text-xs">{{ $customer->address }}</textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('editCustomerModal').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH KENDARAAN CUSTOMER -->
<div id="addVehicleModal" class="hidden fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="dx-card w-full max-w-md p-6 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">
        <h3 class="text-base font-bold text-gray-900 font-['Outfit']">Tambah Kendaraan untuk {{ $customer->name }}</h3>

        <form action="{{ route('admin.vehicles.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="customer_id" value="{{ $customer->id }}">

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Nomor Polisi (Plat) *</label>
                <input type="text" name="plate_number" required placeholder="B 1234 ABC" class="dx-input w-full px-3.5 py-2.5 rounded-lg font-mono text-xs uppercase">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Kategori Kendaraan *</label>
                <select name="category_id" required class="dx-input w-full px-3.5 py-2.5 rounded-lg text-xs">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">[{{ $cat->type }}] {{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Merek *</label>
                    <input type="text" name="brand" required placeholder="Toyota / Honda" class="dx-input w-full px-3.5 py-2 rounded-lg text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gray-600 mb-1.5">Model *</label>
                    <input type="text" name="model" required placeholder="Fortuner / Brio" class="dx-input w-full px-3.5 py-2 rounded-lg text-xs">
                </div>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('addVehicleModal').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Kendaraan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
