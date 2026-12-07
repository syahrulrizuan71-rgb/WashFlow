@extends('layouts.admin')

@section('title', 'Audit Log & Rekam Aktivitas Sistem — WASHFLOW')
@section('page_title', 'Audit Log & Rekam Aktivitas')

@section('content')
<div class="space-y-6">

    <!-- Header & Total Badge -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2 font-['Outfit']">
                <i data-lucide="history" class="w-5 h-5 text-emerald-600"></i>
                Rekam Jejak &amp; Keamanan Sistem
            </h2>
            <p class="text-xs text-gray-500 mt-0.5">Seluruh aksi operasional kasir, antrean, pencucian, dan master data tercatat transparan dengan IP address.</p>
        </div>
        <div class="dx-card text-xs font-mono text-gray-600 px-4 py-2 w-fit">
            Total Log: <strong class="text-emerald-600">{{ $auditLogs->total() }} Entri</strong>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="dx-card p-5">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3.5">
            <div class="md:col-span-4 relative">
                <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari deskripsi, IP address, atau nama user..." class="dx-input w-full pl-10 pr-4 py-2.5 text-xs rounded-lg">
            </div>
            <div class="md:col-span-2">
                <select name="module" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- Modul --</option>
                    @foreach($modules as $m)
                        <option value="{{ $m }}" {{ request('module') === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="action" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- Aksi --</option>
                    @foreach($actions as $a)
                        <option value="{{ $a }}" {{ request('action') === $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <select name="user_id" class="dx-input w-full px-3.5 py-2.5 text-xs rounded-lg">
                    <option value="">-- User --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="dx-btn-outline w-full text-xs py-2.5 px-3 rounded-lg">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'module', 'action', 'user_id']))
                    <a href="{{ route('admin.audit-logs.index') }}" class="bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold py-2.5 px-3 rounded-lg border border-rose-200 flex items-center justify-center">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="dx-card overflow-hidden">
        <div class="table-responsive">
            <table class="data-table text-xs min-w-[720px]">
                <thead>
                    <tr>
                        <th>Waktu Kejadian</th>
                        <th>Pelaku (User / Role)</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Deskripsi Aktivitas</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $log)
                        <tr>
                            <td class="text-gray-500 font-mono text-xs whitespace-nowrap">
                                <div class="text-gray-800 font-semibold">{{ $log->created_at->format('d/m/Y') }}</div>
                                <div class="text-[11px] text-gray-400">{{ $log->created_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td>
                                @if($log->user)
                                    <div class="font-semibold text-gray-900">{{ $log->user->name }}</div>
                                    <div class="text-[11px] text-gray-400">Role: <strong class="text-emerald-600">{{ strtoupper($log->user->role->slug ?? 'USER') }}</strong></div>
                                @else
                                    <span class="text-gray-400 italic">Sistem Otomatis / Guest</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $actionColor = match($log->action) {
                                        'CREATE', 'STORE', 'CHECKOUT' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'UPDATE', 'STATUS_CHANGE', 'CALL' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'DELETE', 'CANCEL' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold border {{ $actionColor }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td>
                                <span class="text-gray-700 font-mono text-[11px] bg-gray-100 px-2.5 py-0.5 rounded border border-gray-200">
                                    {{ $log->module }}
                                </span>
                            </td>
                            <td class="text-gray-700 font-medium">{{ $log->description }}</td>
                            <td class="font-mono text-[11px] text-gray-400">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-gray-400 italic">
                                Belum ada catatan aktivitas sistem yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($auditLogs->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $auditLogs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
