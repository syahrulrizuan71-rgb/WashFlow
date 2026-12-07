@extends('layouts.admin')

@section('title', 'Database Pelanggan (CRM) — WASHFLOW')
@section('page_title', 'Database Pelanggan')

@section('content')
<div class="space-y-6">

    <!-- TOP BAR -->
    <div class="dx-card p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-gray-900 font-['Outfit']">Daftar Pelanggan Terdaftar</h2>
            <p class="text-xs text-gray-500 mt-0.5">Total riwayat kunjungan, total pengeluaran, status membership, dan reward stamp.</p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full md:w-auto">
            <form action="{{ route('admin.customers.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto flex-1 sm:flex-initial">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari Nama / No. HP / Plat..."
                    class="dx-input flex-1 sm:w-64 px-3.5 py-2 rounded-lg text-xs">
                <button type="submit" class="dx-btn-outline whitespace-nowrap px-3.5 py-2 rounded-lg text-xs">
                    Cari
                </button>
            </form>

            <button type="button" onclick="document.getElementById('addCustomerModal').classList.remove('hidden')" class="dx-btn-primary whitespace-nowrap w-full sm:w-auto px-4 py-2 rounded-lg text-xs">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Pelanggan</span>
            </button>
        </div>
    </div>

    <!-- TABEL PELANGGAN -->
    <div class="dx-card overflow-hidden">
        <div class="table-responsive">
            <table class="data-table text-xs min-w-[720px]">
                <thead>
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>No. HP / WhatsApp</th>
                        <th>Kendaraan Terdaftar</th>
                        <th class="text-center">Kunjungan</th>
                        <th class="text-right">Total Belanja</th>
                        <th>Membership</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td>
                            <span class="font-bold text-gray-900 text-sm block">{{ $c->name }}</span>
                            <span class="text-[11px] text-gray-500 block mt-0.5">{{ $c->email ?? '-' }}</span>
                        </td>
                        <td class="font-mono text-gray-700 whitespace-nowrap">{{ $c->phone }}</td>
                        <td>
                            <div class="flex flex-wrap gap-1.5">
                                @forelse($c->vehicles as $v)
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 font-mono text-[11px] font-bold whitespace-nowrap">
                                        {{ $v->plate_number }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 italic text-[11px]">Belum ada kendaraan</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="font-mono font-bold text-gray-900 text-center whitespace-nowrap">{{ $c->total_visits }}x</td>
                        <td class="font-mono font-bold text-emerald-600 text-right whitespace-nowrap">Rp{{ number_format($c->total_spent, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap">
                            @php $activeMem = $c->activeMembership; @endphp
                            @if($activeMem)
                                <span class="px-2.5 py-1 rounded-md bg-purple-50 text-purple-700 border border-purple-200 font-bold text-[10px] uppercase">
                                    {{ $activeMem->plan->name }} ({{ $activeMem->remaining_quota }} Kuota)
                                </span>
                            @else
                                <span class="text-gray-400 text-[11px]">Non-Member</span>
                            @endif
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('admin.customers.show', $c->id) }}" class="dx-btn-outline px-3 py-1.5 rounded-lg text-xs">
                                Detail CRM &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-gray-400 italic">Belum ada data pelanggan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
        <div class="p-4 border-t border-gray-200">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>

<!-- MODAL TAMBAH PELANGGAN -->
<div id="addCustomerModal" class="hidden fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-xs flex items-center justify-center p-4 sm:p-6">
    <div class="dx-card w-full max-w-lg p-6 shadow-2xl space-y-5">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 font-['Outfit']">Tambah Data Pelanggan Baru</h3>
            <button type="button" onclick="document.getElementById('addCustomerModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-xl leading-none">&times;</button>
        </div>

        <form action="{{ route('admin.customers.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" required placeholder="Contoh: Budi Santoso"
                    class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">No. WhatsApp / HP *</label>
                    <input type="text" name="phone" required placeholder="081234567890"
                        class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Email (Opsional)</label>
                    <input type="email" name="email" placeholder="budi@email.com"
                        class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Alamat (Opsional)</label>
                <textarea name="address" rows="2" placeholder="Alamat pelanggan..."
                    class="dx-input w-full px-3.5 py-2.5 rounded-lg text-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('addCustomerModal').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Pelanggan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
