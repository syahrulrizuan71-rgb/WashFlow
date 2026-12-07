@extends('layouts.admin')

@section('title', 'Program Loyalitas & Stamp Rewards — WASHFLOW')
@section('page_title', 'Loyalitas & Stamp Pelanggan')

@section('content')
<div class="space-y-6">

    <!-- Header Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-5">
        <div class="dx-card dx-card-hover p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-lg bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600 shrink-0">
                <i data-lucide="award" class="w-5 h-5"></i>
            </div>
            <div>
                <div class="text-xs text-gray-500 font-medium">Sistem Reward Otomatis</div>
                <div class="text-base font-bold text-gray-900 mt-0.5">5x Cuci = 1 Free Cuci</div>
                <div class="text-[11px] text-amber-600 mt-0.5">Berlaku untuk paket cuci reguler</div>
            </div>
        </div>

        <div class="dx-card dx-card-hover p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-lg bg-purple-50 border border-purple-200 flex items-center justify-center text-purple-600 shrink-0">
                <i data-lucide="gift" class="w-5 h-5"></i>
            </div>
            <div>
                <div class="text-xs text-gray-500 font-medium">Kupon Reward Terbit</div>
                <div class="text-base font-bold text-gray-900 mt-0.5">{{ $rewards->count() }} Kupon Aktif / Digunakan</div>
                <div class="text-[11px] text-purple-600 mt-0.5">Kode unik sistem anti-duplikasi</div>
            </div>
        </div>

        <div class="dx-card dx-card-hover p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shrink-0">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
            <div>
                <div class="text-xs text-gray-500 font-medium">Total Pelanggan Terdaftar</div>
                <div class="text-base font-bold text-gray-900 mt-0.5">{{ $loyalties->total() }} Pelanggan</div>
                <div class="text-[11px] text-emerald-600 mt-0.5">Terakumulasi dari POS &amp; Booking</div>
            </div>
        </div>
    </div>

    <!-- 1. VOUCHER / KUPON REWARD -->
    <div class="dx-card p-5 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-200 pb-4">
            <div>
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                    <i data-lucide="gift" class="w-4 h-4 text-emerald-600"></i>
                    Voucher / Kupon Reward Loyalitas Terbaru
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Kupon yang dihasilkan otomatis saat pelanggan mencapai kelipatan 5x cuci berbayar.</p>
            </div>

            <form method="GET" action="{{ route('admin.loyalty.index') }}" class="flex items-center gap-2">
                <select name="reward_status" onchange="this.form.submit()" class="dx-input px-3.5 py-2 text-xs rounded-lg">
                    <option value="">-- Semua Status Kupon --</option>
                    <option value="AVAILABLE" {{ request('reward_status') === 'AVAILABLE' ? 'selected' : '' }}>Tersedia (Belum Diklaim)</option>
                    <option value="CLAIMED" {{ request('reward_status') === 'CLAIMED' ? 'selected' : '' }}>Sudah Digunakan (Klaim)</option>
                    <option value="EXPIRED" {{ request('reward_status') === 'EXPIRED' ? 'selected' : '' }}>Kedaluwarsa</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($rewards as $rwd)
                <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 flex flex-col justify-between">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold text-xs text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded border border-emerald-200">
                                {{ $rwd->reward_code }}
                            </span>
                            @if($rwd->status === 'AVAILABLE')
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">AVAILABLE</span>
                            @elseif($rwd->status === 'CLAIMED')
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-600 border border-gray-200">CLAIMED</span>
                            @else
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">EXPIRED</span>
                            @endif
                        </div>

                        <div>
                            <div class="text-xs font-bold text-gray-900">{{ $rwd->title }}</div>
                            <div class="text-[11px] text-gray-500 mt-0.5">Customer: <strong class="text-gray-800">{{ $rwd->loyalty->customer->name ?? '-' }}</strong></div>
                        </div>

                        <div class="text-[11px] text-gray-500">
                            Potongan: <strong class="text-emerald-600 font-mono">Rp {{ number_format($rwd->reward_value, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="mt-3.5 pt-2.5 border-t border-gray-200 text-[10px] text-gray-400 flex items-center justify-between">
                        <span>Terbit: {{ $rwd->created_at->format('d/m/Y') }}</span>
                        <span>Expired: {{ $rwd->expiry_date ? $rwd->expiry_date->format('d/m/Y') : '-' }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-3 py-8 text-center text-gray-400 text-xs italic">
                    Belum ada kupon reward loyalitas yang tercatat.
                </div>
            @endforelse
        </div>
    </div>

    <!-- 2. PROGRES STAMP PELANGGAN -->
    <div class="space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                    <i data-lucide="list-ordered" class="w-4 h-4 text-emerald-600"></i>
                    Peringkat Akumulasi Stamp Cuci Pelanggan
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Pantau jumlah cuci berbayar pelanggan dan progres pencapaian kupon gratis.</p>
            </div>

            <form method="GET" action="{{ route('admin.loyalty.index') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau nomor HP..." class="dx-input px-3.5 py-2 text-xs rounded-lg w-56">
                <button type="submit" class="dx-btn-outline text-xs px-4 py-2 rounded-lg">
                    Cari
                </button>
            </form>
        </div>

        <div class="dx-card overflow-hidden">
            <div class="table-responsive">
                <table class="data-table text-xs min-w-[750px]">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Kontak</th>
                            <th>Total Cuci Berbayar</th>
                            <th>Stamp Aktif</th>
                            <th>Progres Reward</th>
                            <th>Total Reward</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loyalties as $loyalty)
                            @php
                                $stampInCycle = $loyalty->current_stamps % 5;
                                $needMore = 5 - $stampInCycle;
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.customers.show', $loyalty->customer_id) }}" class="font-bold text-gray-900 hover:text-emerald-600 transition flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center text-xs text-emerald-600 font-bold shrink-0">
                                            {{ substr($loyalty->customer->name ?? 'U', 0, 1) }}
                                        </div>
                                        <span>{{ $loyalty->customer->name ?? 'Customer' }}</span>
                                    </a>
                                </td>
                                <td class="text-gray-600 text-xs">
                                    <div>{{ $loyalty->customer->phone ?? '-' }}</div>
                                    <div class="text-[10px] text-gray-400 mt-0.5">{{ $loyalty->customer->email ?? '' }}</div>
                                </td>
                                <td>
                                    <span class="font-bold text-gray-900 font-mono text-sm">{{ $loyalty->total_paid_washes }}x</span>
                                    <span class="text-[10px] text-gray-400 block mt-0.5">Siklus Penuh: {{ floor($loyalty->total_paid_washes / 5) }}x</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-1.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <div class="w-7 h-7 rounded-full flex items-center justify-center text-[10px] font-bold {{ $i <= $stampInCycle ? 'bg-emerald-600 text-white shadow-xs' : 'bg-gray-100 border border-gray-200 text-gray-400' }}">
                                                @if($i <= $stampInCycle)
                                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                                @else
                                                    {{ $i }}
                                                @endif
                                            </div>
                                        @endfor
                                    </div>
                                </td>
                                <td>
                                    @if($stampInCycle === 0 && $loyalty->current_stamps > 0)
                                        <span class="text-[11px] font-semibold text-emerald-600 flex items-center gap-1">
                                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> Siap Klaim Reward!
                                        </span>
                                    @else
                                        <span class="text-[11px] text-gray-500">
                                            Kurang <strong class="text-emerald-600">{{ $needMore }}x cuci</strong> lagi
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="font-bold text-purple-600 font-mono">{{ $loyalty->rewards->count() }} Kupon</span>
                                    <div class="text-[10px] text-gray-400 mt-0.5">{{ $loyalty->rewards->where('status', 'CLAIMED')->count() }} Terpakai</div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.customers.show', $loyalty->customer_id) }}" class="dx-btn-outline p-2 rounded-lg inline-flex" title="Lihat Profil CRM">
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-gray-400 italic">
                                    Belum ada data stamp loyalitas pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($loyalties->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $loyalties->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
