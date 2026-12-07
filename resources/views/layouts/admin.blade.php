<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — WASHFLOW</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-washflow.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-washflow.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Instant Desktop Sidebar Preference Init -->
    <script>
        (function() {
            try {
                if (localStorage.getItem('washflow_sidebar_collapsed') === 'true' && window.innerWidth >= 1024) {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/admin.css', 'resources/js/app.js'])
    @yield('styles')
</head>
<body class="bg-background text-foreground min-h-screen flex font-sans selection:bg-indigo-100 selection:text-indigo-900">
    @php
        $authUser = auth()->user();
        $userName = $authUser->name ?? 'Admin';
        $userRole = $authUser->role->name ?? 'Admin';
        $userEmail = $authUser->email ?? '';
        $initials = collect(preg_split('/\s+/', trim($userName)))
            ->filter()
            ->take(2)
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
        if ($initials === '') $initials = 'AD';
    @endphp

    <!-- MOBILE SIDEBAR BACKDROP -->
    <div id="sidebarBackdrop" class="no-print fixed inset-0 bg-black/40 backdrop-blur-xs z-[9990] opacity-0 pointer-events-none transition-opacity duration-200 lg:hidden"></div>

    <!-- SIDEBAR (DropX Admin Light Shell) -->
    <aside id="sidebar" class="no-print w-[252px] max-w-[85vw] bg-white border-r border-gray-200 flex flex-col fixed inset-y-0 left-0 z-[9999] lg:z-30 lg:translate-x-0 -translate-x-full shadow-xl lg:shadow-none">

        <!-- BRAND HEADER -->
        <div id="sidebarHeader" class="h-[68px] px-4 flex items-center justify-between border-b border-gray-200 shrink-0 bg-white">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand flex items-center gap-2.5 min-w-0 group" title="WashFlow Admin">
                <div class="w-9 h-9 rounded-lg bg-white border border-gray-200 p-1 flex items-center justify-center shadow-xs shrink-0 group-hover:scale-105 transition-transform">
                    <img src="{{ asset('images/logo-washflow.png') }}" alt="WashFlow Logo" class="w-full h-full object-contain">
                </div>
                <div class="sidebar-text min-w-0">
                    <span class="block text-[15px] font-bold text-gray-900 font-['Outfit'] tracking-tight leading-tight">WashFlow</span>
                    <span class="block text-[9px] uppercase tracking-widest text-gray-400 font-semibold truncate">Management System</span>
                </div>
            </a>

            <button id="closeSidebarBtn" type="button" class="lg:hidden rounded-md p-1 text-gray-400 hover:text-gray-700" title="Tutup Menu" aria-label="Tutup sidebar">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- SIDEBAR NAVIGATION -->
        <nav id="sidebarNav" class="flex-1 overflow-y-auto px-3 py-3 space-y-4 no-scrollbar" aria-label="Main navigation">

            <!-- UTAMA -->
            <div>
                <p class="sidebar-section-title mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-widest text-gray-400">Dashboard</p>
                <div class="sidebar-section-divider hidden border-t border-gray-200 my-2 mx-2"></div>
                <div class="space-y-0.5">
                    <a href="{{ route('admin.dashboard') }}" data-title="Dashboard" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.dashboard') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="layout-grid" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- OPERASIONAL -->
            @if($authUser->isAdmin() || $authUser->isCashier() || $authUser->isWasher())
            <div>
                <p class="sidebar-section-title mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-widest text-gray-400">Operasional</p>
                <div class="sidebar-section-divider hidden border-t border-gray-200 my-2 mx-2"></div>
                <div class="space-y-0.5">
                    <a href="{{ route('admin.queue.index') }}" data-title="Papan Antrean" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.queue.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="clipboard-list" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Papan Antrean</span>
                    </a>

                    <a href="{{ route('admin.wash-jobs.index') }}" data-title="Job Board Cuci" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.wash-jobs.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="sparkles" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Job Board Cuci</span>
                    </a>

                    @if(!$authUser->isWasher())
                    <a href="{{ route('admin.pos.create') }}" data-title="Kasir & POS" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.pos.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="wallet" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Kasir &amp; POS</span>
                    </a>

                    <a href="{{ route('admin.bookings.index') }}" data-title="Reservasi Booking" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.bookings.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <span class="relative inline-flex shrink-0">
                            <i data-lucide="calendar-check" class="w-4 h-4"></i>
                            <span id="sidebarBookingDot" class="sidebar-collapsed-only-dot {{ ($pendingBookingsCount ?? 0) > 0 ? 'flex' : 'hidden' }} absolute -top-1 -right-1 h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-500"></span>
                            </span>
                        </span>
                        <span class="sidebar-text flex-1 truncate">Reservasi Booking</span>
                        <span id="sidebarBookingBadge" class="{{ ($pendingBookingsCount ?? 0) > 0 ? 'inline-flex' : 'hidden' }} sidebar-text ml-auto items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[10px] font-bold bg-rose-500 text-white shadow-xs">
                            <span id="sidebarBookingBadgeCount">{{ ($pendingBookingsCount ?? 0) > 99 ? '99+' : ($pendingBookingsCount ?? 0) }}</span>
                        </span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            <!-- CRM & MASTER DATA -->
            @if(!$authUser->isWasher())
            <div>
                <p class="sidebar-section-title mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-widest text-gray-400">CRM &amp; Master</p>
                <div class="sidebar-section-divider hidden border-t border-gray-200 my-2 mx-2"></div>
                <div class="space-y-0.5">
                    <a href="{{ route('admin.customers.index') }}" data-title="Pelanggan" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.customers.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Pelanggan</span>
                    </a>

                    <a href="{{ route('admin.vehicles.index') }}" data-title="Kendaraan" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.vehicles.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="car" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Kendaraan</span>
                    </a>

                    <a href="{{ route('admin.memberships.index') }}" data-title="Membership & Kuota" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.memberships.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="crown" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Membership &amp; Kuota</span>
                    </a>

                    <a href="{{ route('admin.loyalty.index') }}" data-title="Loyalty & Stamp" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.loyalty.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="gift" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Loyalty &amp; Stamp</span>
                    </a>

                    @if($authUser->isAdmin())
                    <a href="{{ route('admin.services.index') }}" data-title="Layanan & Paket" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.services.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="layers" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Layanan &amp; Paket</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            <!-- KEUANGAN -->
            @if($authUser->isAdmin() || $authUser->isCashier() || $authUser->isOwner())
            <div>
                <p class="sidebar-section-title mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-widest text-gray-400">Keuangan</p>
                <div class="sidebar-section-divider hidden border-t border-gray-200 my-2 mx-2"></div>
                <div class="space-y-0.5">
                    <a href="{{ route('admin.transactions.index') }}" data-title="Transaksi" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.transactions.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Transaksi</span>
                    </a>

                    @if($authUser->isAdmin() || $authUser->isOwner())
                    <a href="{{ route('admin.reports.index') }}" data-title="Laporan Analitik" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.reports.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="trending-up" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Laporan Analitik</span>
                    </a>
                    @endif
                </div>
            </div>
            @endif

            <!-- SISTEM -->
            @if($authUser->isAdmin())
            <div class="pb-4">
                <p class="sidebar-section-title mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-widest text-gray-400">Sistem</p>
                <div class="sidebar-section-divider hidden border-t border-gray-200 my-2 mx-2"></div>
                <div class="space-y-0.5">
                    <a href="{{ route('admin.users.index') }}" data-title="User & Role" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.users.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">User &amp; Role</span>
                    </a>

                    <a href="{{ route('admin.audit-logs.index') }}" data-title="Audit Log" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.audit-logs.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="history" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Audit Log</span>
                    </a>

                    <a href="{{ route('admin.settings.index') }}" data-title="Pengaturan" class="sidebar-link flex w-full items-center gap-3 rounded-md px-3 py-[7px] text-[13px] font-medium transition-colors duration-150 {{ request()->routeIs('admin.settings.*') ? 'sidebar-active bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-text flex-1 truncate">Pengaturan</span>
                    </a>
                </div>
            </div>
            @endif
        </nav>
    </aside>
    <script>
        (function () {
            var navEl = document.getElementById('sidebarNav');
            if (!navEl) return;
            window.__wfRestoreSidebarScroll = function () {
                try {
                    var saved = sessionStorage.getItem('washflow_sidebar_scroll');
                    if (saved !== null) {
                        navEl.scrollTop = parseInt(saved, 10) || 0;
                    }
                    var activeEl = navEl.querySelector('.sidebar-active');
                    if (activeEl) {
                        var navRect = navEl.getBoundingClientRect();
                        var elRect = activeEl.getBoundingClientRect();
                        if (navRect.height > 0 && (elRect.top < navRect.top || elRect.bottom > navRect.bottom)) {
                            activeEl.scrollIntoView({ block: 'nearest' });
                        }
                    }
                } catch (e) {}
            };
            window.__wfRestoreSidebarScroll();
        })();
    </script>

    <!-- MAIN CONTENT WRAPPER -->
    <div id="mainWrapper" class="flex-1 lg:pl-[252px] flex flex-col min-w-0">

        <!-- TOP NAVBAR (Exact DropX Header Layout) -->
        <header class="no-print sticky top-0 z-30 border-b border-gray-200/80 bg-white/95 px-4 backdrop-blur supports-[backdrop-filter]:bg-white/85 lg:px-5">
            <div class="flex h-[68px] items-center gap-3">
                <!-- Sidebar Collapse / Mobile Drawer Toggle -->
                <button id="openSidebarBtn" type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200/80 bg-gray-50/70 text-gray-500 shadow-card transition-colors hover:border-indigo-200 hover:bg-indigo-50/70 hover:text-indigo-600 lg:hidden shrink-0" aria-label="Buka sidebar">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>

                <button id="desktopToggleSidebarBtn" type="button" class="hidden h-9 w-9 items-center justify-center rounded-lg border border-gray-200/80 bg-gray-50/70 text-gray-500 shadow-card transition-colors hover:border-indigo-200 hover:bg-indigo-50/70 hover:text-indigo-600 lg:flex shrink-0" aria-label="Collapse sidebar">
                    <i id="desktopToggleIcon" data-lucide="panel-left-close" class="h-4 w-4 transition-transform duration-200"></i>
                </button>

                <!-- Expanding Search Bar (Ctrl K) -->
                <div class="flex-1 min-w-0">
                    <button id="openQuickSearchBtn" type="button" class="flex h-10 w-full max-w-xl items-center gap-2 rounded-xl border border-gray-200/80 bg-gray-50/70 px-3 text-sm text-gray-500 shadow-card transition-colors hover:border-indigo-200 hover:text-gray-900">
                        <i data-lucide="search" class="h-4 w-4 shrink-0"></i>
                        <span class="hidden flex-1 text-left sm:inline truncate">Cari modul, antrean, pelanggan...</span>
                        <kbd class="ml-auto hidden rounded-md border border-gray-200 bg-gray-100 px-1.5 py-0.5 text-[11px] font-semibold text-gray-500 sm:inline">Ctrl K</kbd>
                    </button>
                </div>

                <!-- Right Header Actions -->
                <div class="flex items-center gap-2 shrink-0">
                    <!-- Fullscreen -->
                    <button id="toggleFullscreenBtn" type="button" class="hidden h-9 w-9 items-center justify-center rounded-lg border border-gray-200/80 bg-gray-50/70 text-gray-500 shadow-card transition-colors hover:border-indigo-200 hover:bg-indigo-50/70 hover:text-indigo-600 md:flex" aria-label="Toggle fullscreen" title="Mode Layar Penuh">
                        <i data-lucide="maximize-2" class="h-4 w-4"></i>
                    </button>

                    <!-- Web Publik Shortcut (Clean icon matching DropX 2nd square action) -->
                    <a href="{{ route('home') }}" target="_blank" class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200/80 bg-gray-50/70 text-gray-500 shadow-card transition-colors hover:border-indigo-200 hover:bg-indigo-50/70 hover:text-indigo-600" aria-label="Lihat Web Publik" title="Lihat Web Publik">
                        <i data-lucide="globe" class="h-4 w-4"></i>
                    </a>

                    <!-- Notification Bell Popover -->
                    <div id="notifRoot" class="relative">
                        <button id="notifToggleBtn" type="button" class="relative flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200/80 bg-gray-50/70 text-gray-500 shadow-card transition-colors hover:border-indigo-200 hover:bg-indigo-50/70 hover:text-indigo-600" aria-haspopup="menu" aria-expanded="false" aria-label="Pintasan & Notifikasi">
                            <i data-lucide="bell" class="h-4 w-4"></i>
                            <span id="notifBellDot" class="{{ ($pendingBookingsCount ?? 0) > 0 ? '' : 'hidden' }} absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-rose-500"></span>
                        </button>

                        <div id="notifDropdown" class="hidden fixed inset-x-3 top-[72px] sm:inset-x-auto sm:absolute sm:right-0 sm:top-full z-50 sm:mt-2 sm:w-72 rounded-xl border border-gray-200 bg-white p-2 shadow-lg">
                            <div class="border-b border-gray-100 px-2.5 pb-2 pt-1 flex items-center justify-between">
                                <span class="text-xs font-semibold text-gray-900">Notifikasi Booking</span>
                                <span id="notifPendingPill" class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ ($pendingBookingsCount ?? 0) > 0 ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $pendingBookingsCount ?? 0 }} Baru
                                </span>
                            </div>

                            <div id="notifBookingList" class="py-1.5 space-y-1 max-h-56 overflow-y-auto">
                                @forelse(($recentPendingBookings ?? collect()) as $pb)
                                    <a href="{{ route('admin.bookings.index', ['status' => 'BOOKED']) }}" class="block rounded-lg px-2.5 py-2 hover:bg-indigo-50/70 transition-colors border border-transparent hover:border-indigo-100">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-semibold text-gray-900 truncate">{{ $pb->customer->name ?? 'Pelanggan' }}</span>
                                            <span class="font-mono text-[10px] font-bold text-indigo-600 shrink-0">{{ $pb->vehicle->plate_number ?? '-' }}</span>
                                        </div>
                                        <div class="flex items-center justify-between text-[11px] text-gray-500 mt-0.5">
                                            <span class="font-mono">{{ $pb->booking_code }}</span>
                                            <span>{{ $pb->booking_date?->format('d/m') }} &bull; {{ substr((string) $pb->booking_time, 0, 5) }}</span>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-2.5 py-3 text-center text-[11px] text-gray-400 italic">
                                        Tidak ada booking baru menunggu check-in.
                                    </div>
                                @endforelse
                            </div>

                            <div class="border-t border-gray-100 pt-1.5 space-y-0.5 text-xs">
                                @if(!$authUser->isWasher())
                                <a href="{{ route('admin.bookings.index', ['status' => 'BOOKED']) }}" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-indigo-600 hover:bg-indigo-50 font-semibold">
                                    <span>Lihat Semua Booking</span>
                                    <span>&rarr;</span>
                                </a>
                                @endif
                                @if($authUser->isAdmin() || $authUser->isCashier())
                                <a href="{{ route('admin.pos.create') }}" class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-gray-600 hover:bg-gray-100 font-medium">
                                    <i data-lucide="wallet" class="w-3.5 h-3.5 text-indigo-500"></i>
                                    <span>Buka Kasir POS</span>
                                </a>
                                @endif
                                <a href="{{ route('admin.queue.index') }}" class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-gray-600 hover:bg-gray-100 font-medium">
                                    <i data-lucide="clipboard-list" class="w-3.5 h-3.5 text-amber-500"></i>
                                    <span>Pantau Papan Antrean</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Pill Dropdown (Exact DropX UserMenu) -->
                    <div id="userMenuRoot" class="relative ml-1">
                        <button id="userMenuBtn" type="button" aria-haspopup="menu" aria-expanded="false" aria-label="Open user menu"
                            class="flex h-9 items-center gap-2 rounded-xl border border-gray-200/80 bg-gray-50/70 px-1 shadow-card transition-colors hover:border-indigo-200 hover:bg-indigo-50/60 sm:px-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-teal-500 text-[11px] font-bold text-white shrink-0">
                                {{ $initials }}
                            </span>
                            <span class="hidden text-left md:block max-w-[130px]">
                                <span class="block text-xs font-semibold leading-none text-gray-900 truncate">{{ $userName }}</span>
                                <span class="mt-0.5 flex items-center gap-1 text-[11px] text-gray-500 leading-tight truncate">
                                    <i data-lucide="shield-check" class="h-3 w-3 text-emerald-500 shrink-0"></i>
                                    <span class="truncate">{{ $userRole }}</span>
                                </span>
                            </span>
                            <i id="userMenuChevron" data-lucide="chevron-down" class="hidden h-3.5 w-3.5 text-gray-400 transition-transform duration-200 sm:block"></i>
                        </button>

                        <div id="userMenuDropdown" role="menu" aria-label="User menu"
                            class="hidden absolute right-0 top-full z-50 mt-2 w-60 max-w-[calc(100vw-1.5rem)] rounded-xl border border-gray-200 bg-white p-1.5 shadow-lg">
                            <div class="border-b border-gray-100 px-2.5 pb-2.5 pt-1.5">
                                <p class="truncate text-sm font-semibold text-gray-900">{{ $userName }}</p>
                                <p class="truncate text-xs text-gray-500">{{ $userEmail }}</p>
                            </div>
                            <div class="py-1 space-y-0.5">
                                @if($authUser->isAdmin() || $authUser->isCashier())
                                <a href="{{ route('admin.pos.create') }}" role="menuitem" class="flex w-full items-center gap-2.5 rounded-md px-2.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                    <i data-lucide="wallet" class="h-4 w-4 text-gray-400"></i>
                                    <span>Kasir &amp; POS</span>
                                </a>
                                @endif
                                @if($authUser->isAdmin())
                                <a href="{{ route('admin.settings.index') }}" role="menuitem" class="flex w-full items-center gap-2.5 rounded-md px-2.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                    <i data-lucide="settings" class="h-4 w-4 text-gray-400"></i>
                                    <span>Pengaturan Workshop</span>
                                </a>
                                @endif
                                <a href="{{ route('home') }}" target="_blank" role="menuitem" class="flex w-full items-center gap-2.5 rounded-md px-2.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                    <i data-lucide="globe" class="h-4 w-4 text-gray-400"></i>
                                    <span>Lihat Web Publik</span>
                                </a>
                            </div>
                            <div class="border-t border-gray-100 pt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" role="menuitem" class="flex w-full items-center gap-2.5 rounded-md px-2.5 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
                                        <i data-lucide="log-out" class="h-4 w-4"></i>
                                        <span>Keluar Sistem</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- FLASH NOTIFICATIONS -->
        @if(session('success'))
            <div class="no-print px-4 lg:px-6 mt-4">
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between text-xs sm:text-sm shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        <p class="font-medium">{{ session('success') }}</p>
                    </div>
                    <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg leading-none px-1">&times;</button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="no-print px-4 lg:px-6 mt-4">
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between text-xs sm:text-sm shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                        <p class="font-medium">{{ session('error') }}</p>
                    </div>
                    <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-rose-500 hover:text-rose-800 text-lg leading-none px-1">&times;</button>
                </div>
            </div>
        @endif

        <!-- MAIN WORKSPACE + PAGE HEADER + FOOTER -->
        <main class="flex-1 flex flex-col justify-between p-4 lg:p-6">
            <div class="space-y-5">
                <!-- DropX Breadcrumb & Page Title Header -->
                <div class="no-print space-y-2">
                    <nav class="flex items-center gap-1.5 text-xs text-gray-500" aria-label="Breadcrumb">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600 transition-colors flex items-center" title="Dashboard">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i>
                        </a>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-gray-400"></i>
                        <span class="font-medium text-gray-700">@yield('page_title', 'Dashboard')</span>
                    </nav>
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h1 class="text-xl font-bold text-gray-900 tracking-tight font-['Outfit']">@yield('page_title', 'Dashboard')</h1>
                            <p class="text-xs text-gray-500 mt-0.5">{{ now()->isoFormat('dddd, D MMMM Y') }} &bull; Panel Manajemen WashFlow</p>
                        </div>
                    </div>
                </div>

                @yield('content')
            </div>

            <!-- FOOTER -->
            <footer class="no-print mt-8 flex flex-col gap-2 border-t border-gray-200 pt-4 text-xs text-gray-500 sm:flex-row sm:items-center sm:justify-between">
                <span>&copy; {{ date('Y') }} WashFlow Management System</span>
                <p>
                    Designed &amp; developed by
                    <a href="https://datadropx.net" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600 hover:underline">DataDropX</a>.
                </p>
            </footer>
        </main>
    </div>

    <!-- QUICK SEARCH PALETTE (CTRL+K) -->
    <div id="quickSearchModal" class="no-print hidden fixed inset-0 z-[10000] bg-gray-900/40 backdrop-blur-xs flex items-start justify-center pt-20 px-4">
        <div class="w-full max-w-lg rounded-xl border border-gray-200 bg-white shadow-2xl overflow-hidden">
            <div class="flex items-center gap-2.5 border-b border-gray-200 px-4 py-3">
                <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                <input id="quickSearchInput" type="text" placeholder="Ketik nama menu (misal: kasir, antrean, pelanggan, laporan)..." class="flex-1 bg-transparent text-sm text-gray-900 placeholder:text-gray-400 outline-none">
                <button type="button" id="closeQuickSearchBtn" class="rounded-md border border-gray-200 bg-gray-50 px-2 py-0.5 text-[11px] font-semibold text-gray-500 hover:text-gray-900">Esc</button>
            </div>
            <div id="quickSearchResults" class="max-h-72 overflow-y-auto p-2 space-y-1"></div>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const desktopToggleBtn = document.getElementById('desktopToggleSidebarBtn');
        const desktopToggleIcon = document.getElementById('desktopToggleIcon');

        function openSidebar() {
            if (!sidebar || !backdrop) return;
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        }

        function closeSidebar() {
            if (!sidebar || !backdrop) return;
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        }

        if (sidebar) {
            sidebar.querySelectorAll('a, button[type="submit"]').forEach(item => {
                item.addEventListener('click', () => {
                    if (window.innerWidth < 1024) closeSidebar();
                });
            });
        }

        function toggleDesktopSidebar() {
            const isCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
            try {
                localStorage.setItem('washflow_sidebar_collapsed', isCollapsed ? 'true' : 'false');
            } catch (e) {}
            updateToggleIcon();
        }

        function updateToggleIcon() {
            const isCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
            if (desktopToggleIcon) {
                desktopToggleIcon.classList.toggle('rotate-180', isCollapsed);
                desktopToggleBtn?.setAttribute('aria-label', isCollapsed ? 'Expand sidebar' : 'Collapse sidebar');
            }
        }
        updateToggleIcon();

        desktopToggleBtn?.addEventListener('click', toggleDesktopSidebar);
        openBtn?.addEventListener('click', openSidebar);
        closeBtn?.addEventListener('click', closeSidebar);
        backdrop?.addEventListener('click', closeSidebar);

        // Persist sidebar scroll position across page reloads
        const sidebarNav = document.getElementById('sidebarNav');
        let canSaveSidebarScroll = false;
        function saveSidebarScroll() {
            if (!sidebarNav) return;
            try {
                sessionStorage.setItem('washflow_sidebar_scroll', String(sidebarNav.scrollTop));
            } catch (e) {}
        }
        window.requestAnimationFrame(() => {
            window.__wfRestoreSidebarScroll?.();
            canSaveSidebarScroll = true;
        });
        sidebarNav?.addEventListener('scroll', () => {
            if (canSaveSidebarScroll) saveSidebarScroll();
        }, { passive: true });
        sidebarNav?.querySelectorAll('a.sidebar-link').forEach(link => {
            link.addEventListener('click', saveSidebarScroll);
        });
        window.addEventListener('pagehide', saveSidebarScroll);

        // Fullscreen Toggle
        document.getElementById('toggleFullscreenBtn')?.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.();
            } else {
                document.exitFullscreen?.();
            }
        });

        // Notification Dropdown & User Menu Dropdown
        const notifRoot = document.getElementById('notifRoot');
        const notifBtn = document.getElementById('notifToggleBtn');
        const notifMenu = document.getElementById('notifDropdown');

        const userRoot = document.getElementById('userMenuRoot');
        const userBtn = document.getElementById('userMenuBtn');
        const userMenu = document.getElementById('userMenuDropdown');
        const userChevron = document.getElementById('userMenuChevron');

        function closeHeaderDropdowns() {
            notifMenu?.classList.add('hidden');
            notifBtn?.setAttribute('aria-expanded', 'false');
            userMenu?.classList.add('hidden');
            userBtn?.setAttribute('aria-expanded', 'false');
            userChevron?.classList.remove('rotate-180');
        }

        notifBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = notifMenu.classList.contains('hidden');
            closeHeaderDropdowns();
            if (isHidden) {
                notifMenu.classList.remove('hidden');
                notifBtn.setAttribute('aria-expanded', 'true');
            }
        });

        userBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = userMenu.classList.contains('hidden');
            closeHeaderDropdowns();
            if (isHidden) {
                userMenu.classList.remove('hidden');
                userBtn.setAttribute('aria-expanded', 'true');
                userChevron?.classList.add('rotate-180');
            }
        });

        document.addEventListener('pointerdown', (e) => {
            if (notifRoot && !notifRoot.contains(e.target) && userRoot && !userRoot.contains(e.target)) {
                closeHeaderDropdowns();
            }
        });

        // Quick Search Palette (Ctrl+K)
        const quickModal = document.getElementById('quickSearchModal');
        const quickInput = document.getElementById('quickSearchInput');
        const quickResults = document.getElementById('quickSearchResults');
        const sidebarNavLinks = Array.from(document.querySelectorAll('#sidebar nav a.sidebar-link')).map(a => ({
            title: a.getAttribute('data-title') || a.innerText.trim(),
            href: a.getAttribute('href'),
        }));

        function renderQuickLinks(term) {
            if (!quickResults) return;
            const q = (term || '').trim().toLowerCase();
            const matches = sidebarNavLinks.filter(item => !q || item.title.toLowerCase().includes(q));
            if (matches.length === 0) {
                quickResults.innerHTML = '<div class="px-3 py-6 text-center text-xs text-gray-400">Menu tidak ditemukan.</div>';
                return;
            }
            quickResults.innerHTML = matches.map((item, idx) =>
                `<a href="${item.href}" class="flex items-center justify-between rounded-lg px-3 py-2 text-xs font-medium ${idx === 0 ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-100'}">
                    <span>${item.title}</span>
                    <span class="text-[11px] text-gray-400">&rarr;</span>
                </a>`
            ).join('');
        }

        function openQuickSearch() {
            if (!quickModal) return;
            closeHeaderDropdowns();
            quickModal.classList.remove('hidden');
            if (quickInput) {
                quickInput.value = '';
                renderQuickLinks('');
                setTimeout(() => quickInput.focus(), 20);
            }
        }

        function closeQuickSearch() {
            quickModal?.classList.add('hidden');
        }

        document.getElementById('openQuickSearchBtn')?.addEventListener('click', openQuickSearch);
        document.getElementById('closeQuickSearchBtn')?.addEventListener('click', closeQuickSearch);
        quickModal?.addEventListener('click', (e) => {
            if (e.target === quickModal) closeQuickSearch();
        });
        quickInput?.addEventListener('input', (e) => renderQuickLinks(e.target.value));
        quickInput?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                const firstLink = quickResults?.querySelector('a');
                if (firstLink) window.location.href = firstLink.getAttribute('href');
            }
        });

        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openQuickSearch();
            } else if (e.key === 'Escape') {
                closeHeaderDropdowns();
                closeQuickSearch();
                if (window.innerWidth < 1024) closeSidebar();
            }
        });

        // Live Polling Notifikasi Booking Baru di Sidebar & Bell Header
        @if(!$authUser->isWasher())
        (function () {
            const summaryUrl = @json(parse_url(route('admin.bookings.pending-summary'), PHP_URL_PATH) ?: '/admin/bookings/pending-summary');
            const bookingsUrl = @json((parse_url(route('admin.bookings.index'), PHP_URL_PATH) ?: '/admin/bookings') . '?status=BOOKED');
            let lastBookingCount = {{ (int) ($pendingBookingsCount ?? 0) }};

            function escapeText(str) {
                const div = document.createElement('div');
                div.textContent = str ?? '';
                return div.innerHTML;
            }

            function showNewBookingToast(newCount, latestItem) {
                let toast = document.getElementById('bookingLiveToast');
                if (toast) toast.remove();

                toast = document.createElement('div');
                toast.id = 'bookingLiveToast';
                toast.className = 'no-print fixed bottom-4 left-4 right-4 sm:left-auto sm:bottom-5 sm:right-5 z-[10001] sm:max-w-xs rounded-xl border border-indigo-200 bg-white p-3.5 shadow-xl flex items-start gap-3';
                const plate = latestItem ? ` (${escapeText(latestItem.plate_number)})` : '';
                toast.innerHTML = `
                    <div class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0">
                        <span class="text-xs font-extrabold">!</span>
                    </div>
                    <div class="min-w-0 flex-1 text-xs">
                        <p class="font-bold text-gray-900">Booking Baru Masuk${plate}</p>
                        <p class="text-gray-500 mt-0.5">${newCount} booking menunggu check-in.</p>
                        <a href="${bookingsUrl}" class="inline-block mt-1.5 font-semibold text-indigo-600 hover:underline">Lihat Reservasi &rarr;</a>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-700 leading-none text-base">&times;</button>
                `;
                document.body.appendChild(toast);
                setTimeout(() => toast?.remove(), 8000);
            }

            function syncBookingNotificationUI(data) {
                const count = Number(data.count || 0);
                const recent = Array.isArray(data.recent) ? data.recent : [];

                const badge = document.getElementById('sidebarBookingBadge');
                const badgeCount = document.getElementById('sidebarBookingBadgeCount');
                const dot = document.getElementById('sidebarBookingDot');
                const bellDot = document.getElementById('notifBellDot');
                const pill = document.getElementById('notifPendingPill');
                const listEl = document.getElementById('notifBookingList');

                if (badgeCount) badgeCount.textContent = count > 99 ? '99+' : String(count);
                if (badge) {
                    badge.classList.toggle('hidden', count <= 0);
                    badge.classList.toggle('inline-flex', count > 0);
                }
                if (dot) {
                    dot.classList.toggle('hidden', count <= 0);
                    dot.classList.toggle('flex', count > 0);
                }
                bellDot?.classList.toggle('hidden', count <= 0);

                if (pill) {
                    pill.textContent = `${count} Baru`;
                    pill.className = count > 0
                        ? 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200'
                        : 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500';
                }

                if (listEl) {
                    if (recent.length === 0) {
                        listEl.innerHTML = '<div class="px-2.5 py-3 text-center text-[11px] text-gray-400 italic">Tidak ada booking baru menunggu check-in.</div>';
                    } else {
                        listEl.innerHTML = recent.map(b => `
                            <a href="${bookingsUrl}" class="block rounded-lg px-2.5 py-2 hover:bg-indigo-50/70 transition-colors border border-transparent hover:border-indigo-100">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-gray-900 truncate">${escapeText(b.customer_name)}</span>
                                    <span class="font-mono text-[10px] font-bold text-indigo-600 shrink-0">${escapeText(b.plate_number)}</span>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-gray-500 mt-0.5">
                                    <span class="font-mono">${escapeText(b.booking_code)}</span>
                                    <span>${escapeText(b.booking_date)} &bull; ${escapeText(b.booking_time)}</span>
                                </div>
                            </a>
                        `).join('');
                    }
                }

                if (count > lastBookingCount) {
                    showNewBookingToast(count, recent[0] || null);
                }
                lastBookingCount = count;
            }

            async function pollBookings() {
                if (document.visibilityState !== 'visible') return;
                try {
                    const res = await fetch(summaryUrl, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    syncBookingNotificationUI(data);
                } catch (e) {}
            }

            setInterval(pollBookings, 15000);
        })();
        @endif
    </script>
    @yield('scripts')
</body>
</html>
