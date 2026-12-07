@extends('layouts.admin')

@section('title', 'Point of Sale (Kasir & Billing) — WASHFLOW')
@section('page_title', 'Kasir & Input Pembayaran (POS)')

@section('content')
<div class="space-y-6">

    <!-- QUICK READY-TO-PAY VEHICLES -->
    @if($readyToPayQueues->isNotEmpty())
    <div class="dx-card p-5 border-indigo-200 bg-indigo-50/50 space-y-3">
        <p class="text-xs font-bold uppercase tracking-wider text-indigo-700 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse shrink-0"></span>
            <span>Pilih Cepat dari Antrean Hari Ini (Siap Bayar):</span>
        </p>
        <div class="flex flex-wrap gap-2">
            @foreach($readyToPayQueues as $rq)
            <a href="{{ route('admin.pos.create', ['booking_id' => $rq->booking_id]) }}" class="px-3.5 py-2 rounded-lg border text-xs font-semibold flex items-center gap-2 transition-colors {{ $prefilledBooking && $prefilledBooking->id == $rq->booking_id ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-white border-gray-200 text-gray-700 hover:border-indigo-300' }}">
                <span class="font-mono font-bold {{ $prefilledBooking && $prefilledBooking->id == $rq->booking_id ? 'text-white' : 'text-indigo-600' }}">{{ $rq->queue_number }}</span>
                <span>{{ $rq->vehicle->plate_number }}</span>
                <span class="text-[11px] opacity-75">({{ $rq->booking->customer->name }})</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <form action="{{ route('admin.pos.store') }}" method="POST" id="posForm">
        @csrf

        @if($prefilledBooking)
            <input type="hidden" name="booking_id" value="{{ $prefilledBooking->id }}">
            <input type="hidden" name="customer_id" value="{{ $prefilledBooking->customer_id }}">
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT 2 COLS: CUSTOMER, VEHICLE, SERVICES, MEMBERSHIP, LOYALTY -->
            <div class="lg:col-span-2 space-y-5">

                <!-- 1. DATA PELANGGAN & KENDARAAN -->
                <div class="dx-card p-5 sm:p-6 space-y-4">
                    <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3 flex items-center justify-between">
                        <span>1. Pelanggan &amp; Kendaraan</span>
                        @if($prefilledBooking)
                            <span class="text-xs text-indigo-600 font-mono bg-indigo-50 px-2.5 py-0.5 rounded-md border border-indigo-200">Kode: {{ $prefilledBooking->booking_code }}</span>
                        @endif
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Nama Pelanggan *</label>
                            <input type="text" name="customer_name" id="customerName" required
                                value="{{ old('customer_name', $prefilledBooking->customer->name ?? '') }}" placeholder="Nama Pelanggan"
                                class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">No. HP / WhatsApp *</label>
                            <input type="text" name="customer_phone" id="customerPhone" required
                                value="{{ old('customer_phone', $prefilledBooking->customer->phone ?? '') }}" placeholder="081234567890"
                                class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Nomor Polisi (Plat) *</label>
                            <input type="text" name="plate_number" id="plateNumber" required
                                value="{{ old('plate_number', $prefilledBooking->vehicle->plate_number ?? '') }}" placeholder="B 1234 ABC"
                                class="dx-input w-full px-3.5 py-2.5 rounded-lg font-mono text-sm uppercase">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Kategori Kendaraan *</label>
                            <select name="category_id" id="categoryId" required onchange="calculateBilling()"
                                class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (old('category_id', $prefilledBooking->vehicle->category_id ?? '') == $cat->id) ? 'selected' : '' }}>
                                        [{{ $cat->type }}] {{ $cat->name }} {{ $cat->surcharge_amount > 0 ? '(+Rp' . number_format($cat->surcharge_amount, 0, ',', '.') . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 2. PILIHAN LAYANAN & ADD-ONS -->
                <div class="dx-card p-5 sm:p-6 space-y-4">
                    <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">
                        2. Paket Cuci &amp; Layanan Tambahan
                    </h3>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Paket Cuci Utama Mobil</label>
                        <select name="package_id" id="packageId" onchange="calculateBilling()"
                            class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                            <option value="">-- Pilih Paket Cuci Mobil --</option>
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->id }}"
                                    data-price-sm="{{ (float) $pkg->price_small_medium }}"
                                    data-price-lg="{{ (float) $pkg->price_large_vip }}"
                                    {{ (old('package_id', $prefilledBooking->package_id ?? '') == $pkg->id) ? 'selected' : '' }}>
                                    {{ $pkg->name }} (Mulai Rp{{ number_format($pkg->price_small_medium, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Atau Layanan Sepeda Motor / Khusus</label>
                        <select name="service_id" id="serviceId" onchange="calculateBilling()"
                            class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                            <option value="">-- Pilihan Layanan Motor / Khusus --</option>
                            @foreach($services as $srv)
                                <option value="{{ $srv->id }}"
                                    data-price="{{ (float) $srv->base_price }}"
                                    {{ (old('service_id', $prefilledBooking->service_id ?? '') == $srv->id) ? 'selected' : '' }}>
                                    {{ $srv->name }} (Rp{{ number_format($srv->base_price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-1">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">Layanan Tambahan (Add-ons):</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @php
                                $prefilledAddonIds = $prefilledBooking ? $prefilledBooking->addons->pluck('id')->toArray() : [];
                            @endphp
                            @foreach($addons as $addon)
                            <label class="flex items-center justify-between p-3 rounded-lg bg-gray-50 border border-gray-200 hover:border-indigo-300 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50/50 cursor-pointer text-xs transition-all">
                                <div class="flex items-center gap-2.5">
                                    <input type="checkbox" name="addon_ids[]" value="{{ $addon->id }}" onchange="calculateBilling()"
                                        {{ in_array($addon->id, old('addon_ids', $prefilledAddonIds)) ? 'checked' : '' }}
                                        class="addon-checkbox rounded border-gray-300 text-indigo-600">
                                    <span class="text-gray-800 font-medium">{{ $addon->name }}</span>
                                </div>
                                <span class="addon-price-label text-indigo-600 font-mono font-bold">+Rp{{ number_format($addon->price, 0, ',', '.') }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- 3. BENEFIT MEMBERSHIP & REWARD LOYALITAS -->
                <div class="dx-card p-5 sm:p-6 space-y-4">
                    <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">
                        3. Gunakan Membership / Reward Loyalitas
                    </h3>

                    @php
                        $customer = $prefilledBooking ? $prefilledBooking->customer : null;
                        $activeMemberships = $customer ? $customer->memberships()->where('status', 'ACTIVE')->where('expiry_date', '>=', now()->toDateString())->where('remaining_quota', '>', 0)->with('plan')->get() : collect();
                        $availableRewards = $customer && $customer->loyalty ? $customer->loyalty->availableRewards : collect();
                    @endphp

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Potong Kuota Membership (Diskon 100% Layanan Pokok):</label>
                        <select name="customer_membership_id" id="membershipId" onchange="calculateBilling()"
                            class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                            <option value="">-- Tidak Menggunakan Membership --</option>
                            @foreach($activeMemberships as $am)
                                <option value="{{ $am->id }}">
                                    {{ $am->plan->name }} (Sisa: {{ $am->remaining_quota }}/{{ $am->total_quota }} Kuota, Exp: {{ $am->expiry_date->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Klaim Kupon Reward Loyalitas:</label>
                        <select name="loyalty_reward_id" id="rewardId" onchange="calculateBilling()"
                            class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                            <option value="">-- Tidak Menggunakan Reward --</option>
                            @foreach($availableRewards as $rwd)
                                <option value="{{ $rwd->id }}" data-value="{{ (float) $rwd->reward_value }}">
                                    {{ $rwd->reward_code }} &mdash; {{ $rwd->title }} (Potongan Rp{{ number_format($rwd->reward_value, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- RIGHT 1 COL: SUMMARY & PEMBAYARAN KASIR -->
            <div>
                <div class="dx-card p-5 sm:p-6 border-indigo-200 lg:sticky lg:top-24 space-y-5">
                    <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3">
                        Rincian Kasir &amp; Billing
                    </h3>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal Layanan:</span>
                            <span class="font-mono font-bold text-gray-900" id="dispSubtotalService">Rp0</span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal Add-ons:</span>
                            <span class="font-mono font-bold text-gray-700" id="dispSubtotalAddons">Rp0</span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Surcharge Kategori:</span>
                            <span class="font-mono font-bold text-gray-700" id="dispSurcharge">Rp0</span>
                        </div>
                        <div class="flex justify-between text-indigo-600" id="rowDiscountMember" style="display:none;">
                            <span>Diskon Member:</span>
                            <span class="font-mono font-bold" id="dispDiscountMember">-Rp0</span>
                        </div>
                        <div class="flex justify-between text-emerald-600" id="rowDiscountReward" style="display:none;">
                            <span>Potongan Reward:</span>
                            <span class="font-mono font-bold" id="dispDiscountReward">-Rp0</span>
                        </div>
                        <div class="pt-3 border-t border-gray-200 flex justify-between items-baseline">
                            <span class="text-xs font-bold text-gray-900">TOTAL AKHIR:</span>
                            <span class="text-2xl font-extrabold text-indigo-600 font-mono" id="dispGrandTotal">Rp0</span>
                        </div>
                    </div>

                    <!-- METODE PEMBAYARAN -->
                    <div class="space-y-4 pt-4 border-t border-gray-200">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">Metode Pembayaran *</label>
                            <div class="grid grid-cols-3 gap-2">
                                <label class="p-2.5 rounded-lg bg-gray-50 border border-gray-200 text-center cursor-pointer text-xs font-bold text-gray-700 hover:border-indigo-400 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:text-indigo-700 flex flex-col sm:flex-row items-center justify-center gap-1.5 transition-all">
                                    <input type="radio" name="payment_method" value="CASH" checked onchange="onPaymentMethodChange()" class="hidden">
                                    <i data-lucide="banknote" class="w-4 h-4"></i>
                                    <span>CASH</span>
                                </label>
                                <label class="p-2.5 rounded-lg bg-gray-50 border border-gray-200 text-center cursor-pointer text-xs font-bold text-gray-700 hover:border-indigo-400 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:text-indigo-700 flex flex-col sm:flex-row items-center justify-center gap-1.5 transition-all">
                                    <input type="radio" name="payment_method" value="QRIS" onchange="onPaymentMethodChange()" class="hidden">
                                    <i data-lucide="qr-code" class="w-4 h-4"></i>
                                    <span>QRIS</span>
                                </label>
                                <label class="p-2.5 rounded-lg bg-gray-50 border border-gray-200 text-center cursor-pointer text-xs font-bold text-gray-700 hover:border-indigo-400 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:text-indigo-700 flex flex-col sm:flex-row items-center justify-center gap-1.5 transition-all">
                                    <input type="radio" name="payment_method" value="TRANSFER" onchange="onPaymentMethodChange()" class="hidden">
                                    <i data-lucide="landmark" class="w-4 h-4"></i>
                                    <span>TRF</span>
                                </label>
                            </div>
                        </div>

                        <!-- INPUT UANG TUNAI & KEMBALIAN -->
                        <div id="cashInputBlock">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Nominal Uang Diterima (Rp) *</label>
                            <input type="number" name="amount_paid" id="amountPaid" value="0" min="0" oninput="calculateChange()"
                                class="dx-input w-full px-3.5 py-2.5 rounded-lg font-mono text-base font-bold">

                            <div class="flex justify-between items-center mt-2.5 text-xs">
                                <span class="text-gray-500">Kembalian:</span>
                                <span class="font-mono font-bold text-base text-emerald-600" id="dispChangeAmount">Rp0</span>
                            </div>
                        </div>

                        <div id="refInputBlock" style="display:none;">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Nomor Referensi / Approval Code</label>
                            <input type="text" name="reference_number" placeholder="Contoh: QRIS-992812 / TRF-BCA-102"
                                class="dx-input w-full px-3.5 py-2.5 rounded-lg text-xs">
                        </div>
                    </div>

                    <button type="submit" class="dx-btn-primary w-full py-3.5 px-4 rounded-xl text-xs sm:text-sm uppercase tracking-wider">
                        <i data-lucide="wallet" class="w-4 h-4 shrink-0"></i>
                        <span>Proses Bayar &amp; Cetak Struk</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
let currentGrandTotal = 0;

function onPaymentMethodChange() {
    const method = document.querySelector('input[name="payment_method"]:checked').value;
    const cashBlock = document.getElementById('cashInputBlock');
    const refBlock = document.getElementById('refInputBlock');

    if (method === 'CASH') {
        cashBlock.style.display = 'block';
        refBlock.style.display = 'none';
    } else {
        cashBlock.style.display = 'none';
        refBlock.style.display = 'block';
        document.getElementById('amountPaid').value = currentGrandTotal;
    }
}

function calculateChange() {
    const paid = Number(document.getElementById('amountPaid').value) || 0;
    const change = Math.max(0, paid - currentGrandTotal);
    document.getElementById('dispChangeAmount').innerText = 'Rp' + change.toLocaleString('id-ID');
}

function calculateBilling() {
    const categorySel = document.getElementById('categoryId');
    const packageSel = document.getElementById('packageId');
    const serviceSel = document.getElementById('serviceId');
    const addonCbs = document.querySelectorAll('.addon-checkbox:checked');
    const membershipSel = document.getElementById('membershipId');
    const rewardSel = document.getElementById('rewardId');

    const catId = categorySel.value;
    const pkgId = packageSel.value;
    const srvId = serviceSel.value;
    const memId = membershipSel.value;
    const rwdId = rewardSel.value;

    let subtotalService = 0;
    let subtotalAddons = 0;
    let surcharge = 0;
    let discountMember = 0;
    let discountReward = 0;

    if (categorySel.selectedIndex > 0) {
        const text = categorySel.selectedOptions[0].text;
        const match = text.match(/\+Rp([\d\.]+)/);
        if (match) {
            surcharge = Number(match[1].replace(/\./g, '')) || 0;
        }
    }

    if (pkgId) {
        const pkgOpt = packageSel.selectedOptions[0];
        const catText = catId ? categorySel.selectedOptions[0].text.toLowerCase() : '';
        const isLarge = catId && (catText.includes('large') || catText.includes('suv') || catText.includes('vip'));
        const priceSm = Number(pkgOpt?.dataset?.priceSm || 0);
        const priceLg = Number(pkgOpt?.dataset?.priceLg || 0);
        if (priceSm > 0 || priceLg > 0) {
            subtotalService = isLarge ? priceLg : priceSm;
        }
    } else if (srvId) {
        const srvOpt = serviceSel.selectedOptions[0];
        const dataPrice = Number(srvOpt?.dataset?.price || 0);
        if (dataPrice > 0) {
            subtotalService = dataPrice;
        } else {
            const match = (srvOpt?.text || '').match(/Rp([\d\.]+)/);
            if (match) subtotalService = Number(match[1].replace(/\./g, '')) || 0;
        }
    }

    addonCbs.forEach(cb => {
        const card = cb.closest('label');
        const priceEl = card ? card.querySelector('.addon-price-label') : null;
        if (priceEl) {
            const match = priceEl.innerText.match(/Rp([\d\.]+)/);
            if (match) subtotalAddons += Number(match[1].replace(/\./g, '')) || 0;
        }
    });

    if (memId) {
        discountMember = subtotalService;
        document.getElementById('rowDiscountMember').style.display = 'flex';
        document.getElementById('dispDiscountMember').innerText = '-Rp' + discountMember.toLocaleString('id-ID');
    } else {
        document.getElementById('rowDiscountMember').style.display = 'none';
    }

    if (rwdId && !memId) {
        const rwdOpt = rewardSel.selectedOptions[0];
        const rewardVal = Number(rwdOpt?.dataset?.value || 50000);
        discountReward = Math.min(subtotalService, rewardVal);
        document.getElementById('rowDiscountReward').style.display = 'flex';
        document.getElementById('dispDiscountReward').innerText = '-Rp' + discountReward.toLocaleString('id-ID');
    } else {
        document.getElementById('rowDiscountReward').style.display = 'none';
    }

    const gross = subtotalService + subtotalAddons + surcharge;
    currentGrandTotal = Math.max(0, gross - discountMember - discountReward);

    document.getElementById('dispSubtotalService').innerText = 'Rp' + subtotalService.toLocaleString('id-ID');
    document.getElementById('dispSubtotalAddons').innerText = 'Rp' + subtotalAddons.toLocaleString('id-ID');
    document.getElementById('dispSurcharge').innerText = 'Rp' + surcharge.toLocaleString('id-ID');
    document.getElementById('dispGrandTotal').innerText = 'Rp' + currentGrandTotal.toLocaleString('id-ID');

    const method = document.querySelector('input[name="payment_method"]:checked').value;
    if (method !== 'CASH' || Number(document.getElementById('amountPaid').value) === 0) {
        document.getElementById('amountPaid').value = currentGrandTotal;
    }
    calculateChange();
}

document.addEventListener('DOMContentLoaded', () => {
    calculateBilling();
});
</script>
@endsection
