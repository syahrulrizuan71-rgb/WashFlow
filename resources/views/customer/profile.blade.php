@extends('layouts.customer')

@section('title', 'Profil Akun Saya — WASHFLOW')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 sm:space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-black text-white font-['Outfit']">Profil Akun Saya</h1>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">Perbarui informasi kontak, alamat, atau kata sandi akun Anda.</p>
    </div>

    <div class="glass-panel p-6 sm:p-8 md:p-10 rounded-2xl sm:rounded-3xl border border-slate-800/80 shadow-2xl">
        <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-6 sm:space-y-8">
            @csrf

            <div class="space-y-4 sm:space-y-5">
                <h3 class="text-base sm:text-lg font-bold text-white font-['Outfit'] border-b border-slate-800 pb-3 sm:pb-4">Informasi Pribadi</h3>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                    @error('name')
                        <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Nomor WhatsApp / HP *</label>
                        <input type="text" name="phone" required value="{{ old('phone', $user->phone ?? $customer->phone) }}"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email (Akun)</label>
                        <input type="email" disabled value="{{ $user->email }}"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-950 border border-slate-800 text-slate-500 text-xs sm:text-sm cursor-not-allowed">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Alamat Tempat Tinggal</label>
                    <textarea name="address" rows="2" placeholder="Alamat lengkap..."
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">{{ old('address', $customer->address) }}</textarea>
                </div>
            </div>

            <!-- GANTI PASSWORD -->
            <div class="space-y-4 sm:space-y-5 pt-4 sm:pt-6 border-t border-slate-800">
                <h3 class="text-base sm:text-lg font-bold text-white font-['Outfit'] border-b border-slate-800 pb-3 sm:pb-4">Ganti Password (Kosongkan jika tidak ingin mengubah)</h3>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Password Lama</label>
                    <input type="password" name="current_password" placeholder="••••••••"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                    @error('current_password')
                        <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Password Baru</label>
                        <input type="password" name="new_password" placeholder="Minimal 6 karakter"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                        @error('new_password')
                            <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" placeholder="Ulangi password baru"
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs sm:text-sm focus:outline-none focus:border-amber-400">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="w-full sm:w-auto px-7 py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-xs sm:text-sm shadow-md shadow-amber-500/20 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
