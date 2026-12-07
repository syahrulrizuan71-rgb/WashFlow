@extends('layouts.admin')

@section('title', 'Manajemen Akun Staff & Karyawan — WASHFLOW')
@section('page_title', 'Manajemen Staff & RBAC')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="users" class="w-5 h-5 text-emerald-600"></i>
                Data Akun Karyawan &amp; Hak Akses
            </h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola akun Admin, Owner, Kasir, dan Petugas Cuci dengan otorisasi berbasis peran (RBAC).</p>
        </div>
        <div>
            <button type="button" onclick="document.getElementById('modalAddUser').classList.remove('hidden')" class="dx-btn-primary px-4 py-2.5 text-xs rounded-lg">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Karyawan Baru</span>
            </button>
        </div>
    </div>

    <!-- Staff Table -->
    <div class="dx-card overflow-hidden">
        <div class="table-responsive">
            <table class="data-table text-xs min-w-[720px]">
                <thead>
                    <tr>
                        <th>Nama Karyawan</th>
                        <th>Email Login</th>
                        <th>No. WhatsApp / Telepon</th>
                        <th>Role / Peran Akses</th>
                        <th class="text-center">Status</th>
                        <th>Terdaftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-xs text-emerald-600 font-bold shrink-0">
                                        {{ substr($u->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 text-xs sm:text-sm">{{ $u->name }}</div>
                                        <div class="text-[10px] text-gray-400 font-mono">ID #{{ $u->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="font-mono text-gray-700 text-xs">{{ $u->email }}</td>
                            <td class="text-gray-500 text-xs">{{ $u->phone ?? '-' }}</td>
                            <td>
                                @if($u->role->slug === 'admin')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="shield-check" class="w-3.5 h-3.5 mr-1 inline"></i> ADMIN
                                    </span>
                                @elseif($u->role->slug === 'owner')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                        <i data-lucide="crown" class="w-3.5 h-3.5 mr-1 inline"></i> OWNER
                                    </span>
                                @elseif($u->role->slug === 'cashier')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i data-lucide="receipt" class="w-3.5 h-3.5 mr-1 inline"></i> KASIR
                                    </span>
                                @elseif($u->role->slug === 'washer')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <i data-lucide="sparkles" class="w-3.5 h-3.5 mr-1 inline"></i> PETUGAS CUCI
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200">
                                        CUSTOMER
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($u->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-gray-400 text-xs">{{ $u->created_at->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <button type="button" onclick="openEditUserModal(this)"
                                    data-id="{{ $u->id }}"
                                    data-role="{{ $u->role_id }}"
                                    data-name="{{ $u->name }}"
                                    data-email="{{ $u->email }}"
                                    data-phone="{{ $u->phone }}"
                                    data-active="{{ $u->is_active ? 1 : 0 }}"
                                    class="dx-btn-outline p-2 rounded-lg"
                                    title="Edit Akun & Role">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-gray-400 italic">Belum ada akun staff terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<!-- MODAL ADD USER -->
<div id="modalAddUser" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4 sm:p-6">
    <div class="dx-card p-6 w-full max-w-lg mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="user-plus" class="w-5 h-5 text-emerald-600"></i>
                Tambah Akun Karyawan Baru
            </h3>
            <button type="button" onclick="document.getElementById('modalAddUser').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 p-1 rounded-lg">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Peran / Role Akses <span class="text-rose-500">*</span></label>
                <select name="role_id" required class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
                    <option value="">-- Pilih Hak Akses --</option>
                    @foreach($roles as $r)
                        @if($r->slug !== 'customer')
                            <option value="{{ $r->id }}">{{ $r->name }} ({{ strtoupper($r->slug) }})</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Rian Petugas Cuci" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Email Login <span class="text-rose-500">*</span></label>
                <input type="email" name="email" required placeholder="rian@washflow.test" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor WhatsApp</label>
                <input type="text" name="phone" placeholder="081234567890" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalAddUser').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT USER -->
<div id="modalEditUser" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-xs hidden p-4 sm:p-6">
    <div class="dx-card p-6 w-full max-w-lg mx-auto space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3.5">
            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="user-check" class="w-5 h-5 text-emerald-600"></i>
                Edit Akun Karyawan
            </h3>
            <button type="button" onclick="document.getElementById('modalEditUser').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 p-1 rounded-lg">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="formEditUser" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Peran / Role Akses <span class="text-rose-500">*</span></label>
                <select id="edit_role_id" name="role_id" required class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->name }} ({{ strtoupper($r->slug) }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_user_name" name="name" required class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Email Login <span class="text-rose-500">*</span></label>
                <input type="email" id="edit_user_email" name="email" required class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor WhatsApp</label>
                <input type="text" id="edit_user_phone" name="phone" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Ubah Password (Kosongkan jika tidak ingin ganti)</label>
                <input type="password" name="password" minlength="6" placeholder="Biarkan kosong jika tidak diubah" class="dx-input w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-lg">
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                <input type="checkbox" id="edit_user_active" name="is_active" value="1" class="w-4 h-4 rounded border-gray-300 text-emerald-600">
                <label for="edit_user_active" class="text-xs sm:text-sm font-medium text-gray-700 cursor-pointer">Akun Aktif &amp; Diizinkan Login</label>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalEditUser').classList.add('hidden')" class="dx-btn-outline px-4 py-2 rounded-lg text-xs">
                    Batal
                </button>
                <button type="submit" class="dx-btn-primary px-5 py-2 rounded-lg text-xs">
                    Perbarui Akun
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditUserModal(btn) {
    const id = btn.dataset.id;
    const roleId = btn.dataset.role;
    const name = btn.dataset.name;
    const email = btn.dataset.email;
    const phone = btn.dataset.phone;
    const active = btn.dataset.active === '1';

    document.getElementById('formEditUser').action = `/admin/users/${id}`;
    document.getElementById('edit_role_id').value = roleId;
    document.getElementById('edit_user_name').value = name;
    document.getElementById('edit_user_email').value = email;
    document.getElementById('edit_user_phone').value = phone || '';
    document.getElementById('edit_user_active').checked = active;
    document.getElementById('modalEditUser').classList.remove('hidden');
}
</script>
@endsection
