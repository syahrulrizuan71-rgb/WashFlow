@extends('layouts.customer')

@section('title', 'Buat Reservasi Booking — WASHFLOW')

@section('content')
<div class="max-w-5xl mx-auto space-y-6 sm:space-y-8 lg:space-y-10">
    <div>
        <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Buat Reservasi Cuci Baru</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Pilih kendaraan, paket layanan, dan jadwal yang Anda inginkan.</p>
    </div>

    <form action="{{ route('customer.bookings.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 lg:gap-10">
            
            <div class="lg:col-span-2 space-y-6 sm:space-y-8">
                <!-- PILIH KENDARAAN -->
                <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-slate-800/80 space-y-5 sm:space-y-6">
                    <h3 class="text-base sm:text-lg font-bold text-white font-['Outfit'] border-b border-slate-800 pb-3.5 flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-xl bg-amber-400/20 text-amber-400 text-xs sm:text-sm font-bold flex items-center justify-center">1</span>
                        <span>Pilih Kendaraan Terdaftar</span>
                    </h3>
                    
                    @if($vehicles->isNotEmpty())
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Pilih Kendaraan Anda *</label>
                        <select name="vehicle_id" id="vehicleId" required onchange="onVehicleChange()"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                            @foreach($vehicles as $v)
                                <option value="{{ $v->id }}" data-category="{{ $v->category_id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>
                                    {{ $v->plate_number }} — {{ $v->brand }} {{ $v->model }} ({{ $v->category->name ?? 'Mobil' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 text-xs text-amber-300 flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-amber-400 shrink-0"></i>
                        <span>Anda belum mendaftarkan kendaraan. Silakan <a href="{{ route('customer.vehicles') }}" class="underline font-bold">tambah kendaraan</a> terlebih dahulu.</span>
                    </div>
                    @endif
                </div>

                <!-- PILIH LAYANAN -->
                <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-slate-800/80 space-y-5 sm:space-y-6">
                    <h3 class="text-base sm:text-lg font-bold text-white font-['Outfit'] border-b border-slate-800 pb-3.5 flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-xl bg-amber-400/20 text-amber-400 text-xs sm:text-sm font-bold flex items-center justify-center">2</span>
                        <span>Pilihan Layanan & Paket Cuci</span>
                    </h3>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Paket Cuci Mobil Utama</label>
                        <select name="package_id" id="packageId" onchange="updateEstimation()"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                            <option value="">-- Pilih Paket Cuci Mobil --</option>
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id ? 'selected' : '' }}>
                                    {{ $pkg->name }} (Mulai Rp{{ number_format($pkg->price_small_medium, 0, ',', '.') }}) — ±{{ $pkg->estimated_duration_minutes }}m
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Atau Layanan Sepeda Motor / Tambahan</label>
                        <select name="service_id" id="serviceId" onchange="updateEstimation()"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                            <option value="">-- Pilihan Layanan Motor / Khusus --</option>
                            @foreach($services as $srv)
                                <option value="{{ $srv->id }}" {{ request('service_id') == $srv->id ? 'selected' : '' }}>
                                    {{ $srv->name }} (Rp{{ number_format($srv->base_price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2.5">Layanan Tambahan (Add-ons):</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($addons as $addon)
                            <label class="flex items-center justify-between p-3.5 rounded-xl bg-slate-900/80 border border-slate-800 hover:border-slate-700 cursor-pointer text-xs sm:text-sm transition">
                                <div class="flex items-center gap-2.5">
                                    <input type="checkbox" name="addon_ids[]" value="{{ $addon->id }}" onchange="updateEstimation()"
                                        class="addon-checkbox rounded bg-slate-800 border-slate-700 text-amber-500 focus:ring-amber-400">
                                    <span class="text-slate-200 font-medium">{{ $addon->name }}</span>
                                </div>
                                <span class="text-amber-400 font-mono font-bold shrink-0 pl-2">+Rp{{ number_format($addon->price, 0, ',', '.') }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- JADWAL & CATATAN -->
                <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-slate-800/80 space-y-5 sm:space-y-6">
                    <h3 class="text-base sm:text-lg font-bold text-white font-['Outfit'] border-b border-slate-800 pb-3.5 flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-xl bg-amber-400/20 text-amber-400 text-xs sm:text-sm font-bold flex items-center justify-center">3</span>
                        <span>Jadwal & Catatan</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Tanggal Kedatangan *</label>
                            <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                                class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Pilihan Jam *</label>
                            <select name="booking_time" required
                                class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                                <option value="08:00:00">08:00 - Pagi</option>
                                <option value="09:00:00">09:00 - Pagi</option>
                                <option value="10:00:00">10:00 - Pagi</option>
                                <option value="11:00:00">11:00 - Siang</option>
                                <option value="13:00:00">13:00 - Siang</option>
                                <option value="14:00:00">14:00 - Siang</option>
                                <option value="15:00:00">15:00 - Sore</option>
                                <option value="16:00:00">16:00 - Sore</option>
                                <option value="17:00:00">17:00 - Sore</option>
                                <option value="18:30:00">18:30 - Malam</option>
                                <option value="19:30:00">19:30 - Malam</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Catatan Khusus (Opsional)</label>
                        <textarea name="notes" rows="2" placeholder="Contoh: Fokus vacuum karpet, cat coating, dll."
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400"></textarea>
                    </div>
                </div>
            </div>

            <!-- ESTIMASI -->
            <div class="space-y-6">
                <div class="glass-panel p-5 sm:p-7 lg:p-8 rounded-2xl sm:rounded-3xl border border-amber-500/30 lg:sticky lg:top-28 space-y-5 sm:space-y-6 shadow-xl">
                    <h3 class="text-lg sm:text-xl font-bold text-white font-['Outfit'] border-b border-slate-800 pb-3.5 flex items-center justify-between">
                        <span>Estimasi Biaya</span>
                        <span class="text-xs sm:text-sm text-amber-400 font-mono" id="estMinutes">±45 Menit</span>
                    </h3>

                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex justify-between text-slate-400">
                            <span>Layanan Pokok:</span>
                            <span class="font-mono font-bold text-white" id="estServicePrice">Rp0</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Surcharge Kategori:</span>
                            <span class="font-mono font-bold text-slate-300" id="estSurcharge">Rp0</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Layanan Tambahan:</span>
                            <span class="font-mono font-bold text-slate-300" id="estAddonsPrice">Rp0</span>
                        </div>
                        <div class="pt-3 border-t border-slate-800 flex justify-between items-baseline">
                            <span class="text-xs sm:text-sm font-bold text-white">Total Estimasi:</span>
                            <span class="text-xl sm:text-2xl font-black text-amber-400 font-mono" id="estTotalPrice">Rp0</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 sm:py-4 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-black text-xs sm:text-sm uppercase tracking-wider shadow-xl shadow-amber-500/25 transition-all flex items-center justify-center gap-2">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        <span>Konfirmasi Reservasi</span>
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
function getSelectedCategoryId() {
    const sel = document.getElementById('vehicleId');
    if (!sel || !sel.selectedOptions[0]) return null;
    return sel.selectedOptions[0].getAttribute('data-category');
}

async function updateEstimation() {
    const categoryId = getSelectedCategoryId();
    const packageId = document.getElementById('packageId').value;
    const serviceId = document.getElementById('serviceId').value;
    const addonCheckboxes = document.querySelectorAll('.addon-checkbox:checked');
    const addonIds = Array.from(addonCheckboxes).map(cb => cb.value);

    if (!categoryId) return;

    try {
        const estimatePath = @json(parse_url(route('api.calculate.estimate'), PHP_URL_PATH) ?: '/api/calculate-estimate');
        const response = await fetch(estimatePath, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                category_id: categoryId,
                package_id: packageId,
                service_id: serviceId,
                addon_ids: addonIds
            })
        });

        const data = await response.json();
        
        document.getElementById('estMinutes').innerText = '±' + data.estimated_duration_minutes + ' Menit';
        document.getElementById('estServicePrice').innerText = 'Rp' + Number(data.service_price).toLocaleString('id-ID');
        document.getElementById('estSurcharge').innerText = 'Rp' + Number(data.surcharge).toLocaleString('id-ID');
        document.getElementById('estAddonsPrice').innerText = 'Rp' + Number(data.addons_price).toLocaleString('id-ID');
        document.getElementById('estTotalPrice').innerText = 'Rp' + Number(data.total_price).toLocaleString('id-ID');
    } catch (e) {
        console.error("Gagal update estimasi", e);
    }
}

function onVehicleChange() {
    updateEstimation();
}

document.addEventListener('DOMContentLoaded', () => {
    updateEstimation();
});
</script>
@endsection
