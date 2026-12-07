@extends('layouts.admin')

@section('title', 'Manajemen Program Membership — WASHFLOW')
@section('page_title', 'Membership Sultan & Paket Langganan')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-200 pb-5">
        <div>
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="crown" class="w-5 h-5 text-indigo-600"></i>
                Program Membership Digital
            </h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola paket kuota cuci, prioritas antrean Member Sultan, dan pendaftaran langganan customer.</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" onclick="document.getElementById('modalSubscribe').classList.remove('hidden')" class="dx-btn-primary px-4 py-2.5 text-xs rounded-lg">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Daftarkan Member</span>
            </button>
            <button type="button" onclick="document.getElementById('modalAddPlan').classList.remove('hidden')" class="dx-btn-outline px-4 py-2.5 text-xs rounded-lg">
                <i data-lucide="plus" class="w-4 h-4 text-indigo-600"></i>
                <span>Tambah Paket Plan</span>
            </button>
        </div>
    </div>

    <!-- 1. MEMBERSHIP PLANS CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($plans as $plan)
            <div class="dx-card dx-card-hover p-5 sm:p-6 flex flex-col justify-between {{ $plan->is_priority_queue ? 'border-indigo-200 ring-1 ring-indigo-100' : '' }}">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $plan->is_priority_queue ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-gray-100 text-gray-700 border border-gray-200' }}">
                            <i data-lucide="crown" class="w-3 h-3"></i>
                            {{ $plan->is_priority_queue ? 'VIP Priority' : 'Standard Plan' }}
                        </span>
                        <span class="text-xs text-gray-500">{{ $plan->customer_memberships_count }} Pelanggan</span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 font-['Outfit']">{{ $plan->name }}</h3>
                    <div class="mt-2 mb-4">
                        <div class="text-2xl font-extrabold text-indigo-600 font-mono">Rp {{ number_format($plan->price, 0, ',', '.') }}</div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Masa aktif: {{ $plan->duration_months }} Bulan ({{ $plan->duration_months * 30 }} Hari)</div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-3.5 border border-gray-200 space-y-2 mb-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500">Total Kuota Cuci:</span>
                            <span class="font-bold text-gray-900 font-mono">{{ $plan->total_quota }}x Cuci</span>
                        </div>
                        @if($plan->bonus_quota > 0)
                            <div class="flex items-center justify-between text-xs text-emerald-700 border-t border-gray-200 pt-2">
                                <span>Bonus Kuota:</span>
                                <span class="font-bold font-mono">+{{ $plan->bonus_quota }}x Free Cuci</span>
                            </div>
                        @endif
                        @if($plan->surcharge_large_vehicle > 0)
                            <div class="flex items-center justify-between text-[11px] text-amber-700 border-t border-gray-200 pt-2">
                                <span>Surcharge Mobil Besar:</span>
                                <span class="font-mono">+Rp {{ number_format($plan->surcharge_large_vehicle, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    @if($plan->benefits_description)
                        <div class="text-xs text-gray-600 space-y-1 mb-4">
                            <div class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Benefit Termasuk:</div>
                            <p class="text-gray-600 text-[11px] whitespace-pre-line leading-relaxed">{{ $plan->benefits_description }}</p>
                        </div>
                    @endif
                </div>

                <div class="pt-3.5 border-t border-gray-200 flex items-center justify-between">
                    <span class="text-[11px] text-gray-400">Kendaraan: {{ $plan->allowed_vehicle_types ?? 'Semua' }}</span>
                    <button type="button" onclick="prefillSubscribePlan({{ $plan->id }})" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                        <span>Pilih Paket</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- 2. ACTIVE MEMBERSHIPS TABLE & FILTER -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="credit-card" class="w-4 h-4 text-indigo-600"></i>
                Data Member &amp; Kuota Berlangganan
            </h3>

            <form method="GET" action="{{ route('admin.memberships.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau telepon..." class="dx-input px-3.5 py-2 text-xs rounded-lg w-48">
                <select name="status" onchange="this.form.submit()" class="dx-input px-3.5 py-2 text-xs rounded-lg">
                    <option value="">-- Semua Status --</option>
                    <option value="ACTIVE" {{ request('status') === 'ACTIVE' ? 'selected' : '' }}>Aktif</option>
                    <option value="USED_UP" {{ request('status') === 'USED_UP' ? 'selected' : '' }}>Kuota Habis</option>
                    <option value="EXPIRED" {{ request('status') === 'EXPIRED' ? 'selected' : '' }}>Expired</option>
                </select>
                <button type="submit" class="dx-btn-outline text-xs px-3.5 py-2 rounded-lg">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.memberships.index') }}" class="text-rose-600 text-xs px-2.5 py-2 bg-rose-50 rounded-lg border border-rose-200">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </form>
        </div>

        <div class="dx-card overflow-hidden">
            <div class="table-responsive">
                <table class="data-table text-xs min-w-[750px]">
                    <thead>
                        <tr>
                            <th>Member ID</th>
                            <th>Customer</th>
                            <th>Paket Plan</th>
                            <th>Kendaraan</th>
                            <th>Sisa Kuota</th>
                            <th>Masa Berlaku</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customerMemberships as $cm)
                            <tr>
                                <td>
                                    <div class="font-mono font-bold text-indigo-600 text-xs">MEM-{{ str_pad($cm->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    <div class="text-[10px] text-gray-400 mt-0.5">Reg: {{ $cm->created_at->format('d/m/Y') }}</div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.customers.show', $cm->customer_id) }}" class="font-bold text-gray-900 hover:text-indigo-600 transition">
                                        {{ $cm->customer->name }}
                                    </a>
                                    <div class="text-[11px] text-gray-500 mt-0.5">{{ $cm->customer->phone }}</div>
                                </td>
                                <td>
                                    <div class="font-semibold text-gray-900">{{ $cm->plan->name }}</div>
                                    <div class="text-[11px] text-indigo-600 font-mono mt-0.5">Rp {{ number_format($cm->plan->price ?? 0, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    @if($cm->vehicle)
                                        <span class="font-mono font-bold text-gray-900 bg-gray-100 px-2 py-0.5 rounded border border-gray-200">
                                            {{ $cm->vehicle->plate_number }}
                                        </span>
                                        <div class="text-[11px] text-gray-500 mt-1">{{ $cm->vehicle->brand }} {{ $cm->vehicle->model }}</div>
                                    @else
                                        <span class="text-gray-400 italic">Semua Kendaraan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="w-16 bg-gray-100 rounded-full h-2 overflow-hidden">
                                            @php
                                                $percentage = $cm->total_quota > 0 ? ($cm->remaining_quota / $cm->total_quota) * 100 : 0;
                                            @endphp
                                            <div class="h-full gradient-primary rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <span class="font-bold text-gray-900 font-mono">{{ $cm->remaining_quota }}</span>
                                        <span class="text-gray-400 text-[10px]">/ {{ $cm->total_quota }}x</span>
                                    </div>
                                    <div class="text-[10px] text-gray-500 mt-0.5">Terpakai: {{ $cm->used_quota }}x</div>
                                </td>
                                <td>
                                    <div class="text-gray-700 text-xs">{{ $cm->expiry_date ? $cm->expiry_date->format('d M Y') : 'Tanpa Batas' }}</div>
                                    @if($cm->expiry_date && $cm->expiry_date->isPast())
                                        <span class="text-[10px] text-rose-600 font-semibold mt-0.5 block">Kedaluwarsa</span>
                                    @elseif($cm->expiry_date)
                                        <span class="text-[10px] text-gray-400 mt-0.5 block">{{ $cm->expiry_date->diffForHumans() }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($cm->status === 'ACTIVE')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            AKTIF
                                        </span>
                                    @elseif($cm->status === 'USED_UP')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            HABIS
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            EXPIRED
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-gray-400 italic">
                                    Belum ada data member berlangganan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($customerMemberships->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $customerMemberships->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- MODAL SUBSCRIBE CUSTOMER -->
<div id="modalSubscribe" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-lg mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="user-plus" class="w-5 h-5 text-indigo-600"></i>
                Daftarkan Membership Customer
            </h3>
            <button type="button" onclick="document.getElementById('modalSubscribe').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.memberships.subscribe') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pilih Customer <span class="text-rose-500">*</span></label>
                <select name="customer_id" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg" id="sub_customer_id" onchange="filterCustomerVehicles(this.value)">
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Paket Membership <span class="text-rose-500">*</span></label>
                <select name="plan_id" id="sub_plan_id" required class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- Pilih Paket Plan --</option>
                    @foreach($plans as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }} ({{ $p->total_quota }}x cuci / {{ $p->duration_months }} bln)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kendaraan Utama (Opsional)</label>
                <select name="vehicle_id" id="sub_vehicle_id" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- Bebas / Semua Kendaraan Terdaftar --</option>
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}" data-customer="{{ $v->customer_id }}">
                            {{ $v->plate_number }} - {{ $v->brand }} {{ $v->model }} ({{ $v->customer->name ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Metode Pembayaran <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-3 gap-2.5">
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="CASH" checked class="peer sr-only">
                        <div class="p-3 rounded-lg border border-gray-200 bg-gray-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 text-center transition">
                            <i data-lucide="banknote" class="w-4 h-4 text-indigo-600 mb-1 mx-auto block"></i>
                            <span class="text-xs font-semibold text-gray-800">TUNAI</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="QRIS" class="peer sr-only">
                        <div class="p-3 rounded-lg border border-gray-200 bg-gray-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 text-center transition">
                            <i data-lucide="qr-code" class="w-4 h-4 text-indigo-600 mb-1 mx-auto block"></i>
                            <span class="text-xs font-semibold text-gray-800">QRIS</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="TRANSFER" class="peer sr-only">
                        <div class="p-3 rounded-lg border border-gray-200 bg-gray-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 text-center transition">
                            <i data-lucide="landmark" class="w-4 h-4 text-indigo-600 mb-1 mx-auto block"></i>
                            <span class="text-xs font-semibold text-gray-800">TRANSFER</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalSubscribe').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Konfirmasi Pendaftaran
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL ADD PLAN -->
<div id="modalAddPlan" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4">
    <div class="dx-card p-6 w-full max-w-lg mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="crown" class="w-5 h-5 text-indigo-600"></i>
                Tambah Paket Membership Plan Baru
            </h3>
            <button type="button" onclick="document.getElementById('modalAddPlan').classList.add('hidden')" class="text-gray-400 hover:text-gray-700">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.memberships.plans.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Paket <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Paket Sultan 10x Cuci" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga Berlangganan (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="price" required min="0" step="10000" placeholder="450000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Durasi (Bulan) <span class="text-rose-500">*</span></label>
                    <input type="number" name="duration_months" required min="1" value="2" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Total Kuota Cuci <span class="text-rose-500">*</span></label>
                    <input type="number" name="total_quota" required min="1" value="10" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bonus Kuota Free Cuci</label>
                    <input type="number" name="bonus_quota" min="0" value="0" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Surcharge Mobil Besar (Rp)</label>
                    <input type="number" name="surcharge_large_vehicle" min="0" step="10000" value="50000" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipe Kendaraan Diizinkan</label>
                    <input type="text" name="allowed_vehicle_types" value="MOBIL,MOTOR" placeholder="MOBIL,MOTOR" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Deskripsi Manfaat &amp; Benefit</label>
                <textarea name="benefits_description" rows="2" placeholder="Prioritas antrean otomatis&#10;Gratis semir ban ekstra" class="dx-input w-full px-3.5 py-2 rounded-lg text-xs"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" id="add_priority_queue" name="is_priority_queue" value="1" checked class="w-4 h-4 rounded border-gray-300 text-indigo-600">
                <label for="add_priority_queue" class="text-xs font-medium text-gray-700">Berikan Prioritas Antrean Otomatis (Member Sultan)</label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalAddPlan').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Paket Plan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function prefillSubscribePlan(planId) {
    document.getElementById('sub_plan_id').value = planId;
    document.getElementById('modalSubscribe').classList.remove('hidden');
}

function filterCustomerVehicles(customerId) {
    const vehicleSelect = document.getElementById('sub_vehicle_id');
    const options = vehicleSelect.querySelectorAll('option');

    options.forEach((opt, index) => {
        if (index === 0) return;
        const ownerId = opt.getAttribute('data-customer');
        if (!customerId || ownerId === customerId) {
            opt.style.display = '';
        } else {
            opt.style.display = 'none';
        }
    });
}
</script>
@endsection
