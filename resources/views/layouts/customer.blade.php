<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Pelanggan') — WASHFLOW</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-washflow.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-washflow.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col font-sans selection:bg-amber-500 selection:text-slate-950">
    <!-- MOBILE SIDEBAR BACKDROP -->
    <div id="customerSidebarBackdrop" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-[9990] opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out lg:hidden"></div>

    <!-- MOBILE SIDEBAR DRAWER -->
    <aside id="customerSidebar" class="w-72 max-w-[85vw] bg-slate-900 border-r border-slate-800 flex flex-col fixed inset-y-0 left-0 z-[9999] -translate-x-full transition-transform duration-300 ease-in-out shadow-2xl lg:hidden">
        <!-- HEADER -->
        <div class="h-16 px-4 flex items-center justify-between border-b border-slate-800/80 shrink-0">
            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-white p-1 flex items-center justify-center shadow-md shadow-amber-500/15 shrink-0">
                    <img src="{{ asset('images/logo-washflow.png') }}" alt="WashFlow Logo" class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <span class="text-base font-extrabold text-white font-['Outfit'] tracking-tight">WASH<span class="text-amber-400">FLOW</span></span>
                    <span class="block text-[8px] uppercase tracking-wider text-amber-400 font-bold">Portal Member</span>
                </div>
            </a>

            <!-- MOBILE CLOSE BUTTON -->
            <button id="customerCloseSidebarBtn" type="button" class="flex items-center justify-center w-9 h-9 rounded-xl bg-slate-800 hover:bg-rose-500/20 text-slate-300 hover:text-rose-400 active:bg-rose-500/30 border border-slate-700/80 transition-all shrink-0 active:scale-95 shadow-sm" title="Tutup Menu" aria-label="Tutup Menu">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- USER BADGE -->
        <div class="p-3 mx-3 my-3 rounded-xl bg-slate-950/60 border border-slate-800/80 flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 font-bold text-sm shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-amber-400 font-medium truncate">{{ auth()->user()->phone ?? 'Member Pelanggan' }}</p>
            </div>
        </div>

        <!-- NAVIGATION LINKS -->
        <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto no-scrollbar">
            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all {{ request()->routeIs('customer.dashboard') ? 'bg-amber-400 text-slate-950 font-bold shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('customer.vehicles') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all {{ request()->routeIs('customer.vehicles*') ? 'bg-amber-400 text-slate-950 font-bold shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <i data-lucide="car" class="w-4 h-4 shrink-0"></i>
                <span>Garasi Kendaraan</span>
            </a>
            <a href="{{ route('customer.bookings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all {{ request()->routeIs('customer.bookings*') ? 'bg-amber-400 text-slate-950 font-bold shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <i data-lucide="calendar-check" class="w-4 h-4 shrink-0"></i>
                <span>Booking & Antrean</span>
            </a>
            <a href="{{ route('customer.membership') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all {{ request()->routeIs('customer.membership*') ? 'bg-amber-400 text-slate-950 font-bold shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <i data-lucide="crown" class="w-4 h-4 shrink-0"></i>
                <span>Paket Membership</span>
            </a>
            <a href="{{ route('customer.loyalty') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all {{ request()->routeIs('customer.loyalty*') ? 'bg-amber-400 text-slate-950 font-bold shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <i data-lucide="gift" class="w-4 h-4 shrink-0"></i>
                <span>Stamp & Hadiah</span>
            </a>
            <a href="{{ route('customer.transactions') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all {{ request()->routeIs('customer.transactions*') ? 'bg-amber-400 text-slate-950 font-bold shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                <span>Riwayat Transaksi</span>
            </a>
            <a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium transition-all {{ request()->routeIs('customer.profile*') ? 'bg-amber-400 text-slate-950 font-bold shadow-md shadow-amber-500/20' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                <i data-lucide="user" class="w-4 h-4 shrink-0"></i>
                <span>Profil Akun</span>
            </a>

            <div class="pt-3">
                <a href="{{ route('customer.bookings.create') }}" class="w-full flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-xs shadow-md shadow-amber-500/20 transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Booking Cuci Baru</span>
                </a>
            </div>
        </nav>

        <!-- FOOTER LOGOUT -->
        <div class="p-3 border-t border-slate-800/80">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-slate-950 hover:bg-rose-500/10 text-slate-400 hover:text-rose-400 border border-slate-800 transition-colors text-xs font-medium">
                    <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- TOPBAR PORTAL CUSTOMER -->
    <header class="sticky top-0 z-30 sticky-nav border-b border-slate-800/90 shadow-xl shadow-slate-950/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 xl:px-10">
            <div class="flex items-center justify-between h-16 sm:h-20">
                
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- MOBILE HAMBURGER BUTTON -->
                    <button id="customerOpenSidebarBtn" type="button" class="lg:hidden flex items-center justify-center w-10 h-10 rounded-xl bg-slate-800/90 hover:bg-slate-700 text-slate-300 hover:text-amber-400 active:bg-slate-700 border border-slate-700/80 transition-all shrink-0 active:scale-95 shadow-sm" title="Buka Menu" aria-label="Buka Menu">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <!-- BRAND -->
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white p-1 flex items-center justify-center shadow-md shadow-amber-500/15 shrink-0">
                            <img src="{{ asset('images/logo-washflow.png') }}" alt="WashFlow Logo" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <span class="text-lg sm:text-xl font-extrabold text-white font-['Outfit']">WASH<span class="text-amber-400">FLOW</span></span>
                            <span class="block text-[8px] sm:text-[9px] uppercase tracking-wider text-amber-400 font-bold">Portal Member</span>
                        </div>
                    </a>
                </div>

                <!-- DESKTOP NAV -->
                <nav class="hidden lg:flex items-center gap-1.5">
                    <a href="{{ route('customer.dashboard') }}" class="px-3.5 py-2 text-sm font-medium rounded-xl transition-colors whitespace-nowrap {{ request()->routeIs('customer.dashboard') ? 'text-amber-400 bg-amber-400/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('customer.vehicles') }}" class="px-3.5 py-2 text-sm font-medium rounded-xl transition-colors whitespace-nowrap {{ request()->routeIs('customer.vehicles*') ? 'text-amber-400 bg-amber-400/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Kendaraan
                    </a>
                    <a href="{{ route('customer.bookings') }}" class="px-3.5 py-2 text-sm font-medium rounded-xl transition-colors whitespace-nowrap {{ request()->routeIs('customer.bookings*') ? 'text-amber-400 bg-amber-400/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Booking & Antrean
                    </a>
                    <a href="{{ route('customer.membership') }}" class="px-3.5 py-2 text-sm font-medium rounded-xl transition-colors whitespace-nowrap {{ request()->routeIs('customer.membership*') ? 'text-amber-400 bg-amber-400/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Membership
                    </a>
                    <a href="{{ route('customer.loyalty') }}" class="px-3.5 py-2 text-sm font-medium rounded-xl transition-colors whitespace-nowrap {{ request()->routeIs('customer.loyalty*') ? 'text-amber-400 bg-amber-400/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Stamp & Reward
                    </a>
                    <a href="{{ route('customer.transactions') }}" class="px-3.5 py-2 text-sm font-medium rounded-xl transition-colors whitespace-nowrap {{ request()->routeIs('customer.transactions*') ? 'text-amber-400 bg-amber-400/10 font-bold' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        Riwayat Transaksi
                    </a>
                </nav>

                <!-- USER ACTIONS -->
                <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                    <a href="{{ route('customer.bookings.create') }}" class="flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-bold text-xs shadow-md shadow-amber-500/20 transition-all whitespace-nowrap">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Booking Baru</span>
                        <span class="sm:hidden">Booking</span>
                    </a>

                    <a href="{{ route('customer.profile') }}" class="flex items-center gap-2 p-1.5 pr-2.5 sm:pr-3 rounded-xl bg-slate-900 border border-slate-800 hover:border-slate-700 text-xs font-semibold text-slate-200 transition-colors">
                        <div class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="hidden md:inline truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Logout" class="p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors">
                            <i data-lucide="log-out" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- MOBILE HORIZONTAL SCROLL NAV BAR -->
            <div class="lg:hidden overflow-x-auto no-scrollbar py-2.5 border-t border-slate-800/80 flex items-center gap-2">
                <a href="{{ route('customer.dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs whitespace-nowrap flex items-center gap-1.5 transition-colors {{ request()->routeIs('customer.dashboard') ? 'bg-amber-400 text-slate-950 font-bold' : 'text-slate-400 hover:text-white bg-slate-900/80 border border-slate-800' }}">
                    <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('customer.vehicles') }}" class="px-3 py-1.5 rounded-lg text-xs whitespace-nowrap flex items-center gap-1.5 transition-colors {{ request()->routeIs('customer.vehicles*') ? 'bg-amber-400 text-slate-950 font-bold' : 'text-slate-400 hover:text-white bg-slate-900/80 border border-slate-800' }}">
                    <i data-lucide="car" class="w-3.5 h-3.5"></i>
                    <span>Kendaraan</span>
                </a>
                <a href="{{ route('customer.bookings') }}" class="px-3 py-1.5 rounded-lg text-xs whitespace-nowrap flex items-center gap-1.5 transition-colors {{ request()->routeIs('customer.bookings*') ? 'bg-amber-400 text-slate-950 font-bold' : 'text-slate-400 hover:text-white bg-slate-900/80 border border-slate-800' }}">
                    <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i>
                    <span>Booking</span>
                </a>
                <a href="{{ route('customer.membership') }}" class="px-3 py-1.5 rounded-lg text-xs whitespace-nowrap flex items-center gap-1.5 transition-colors {{ request()->routeIs('customer.membership*') ? 'bg-amber-400 text-slate-950 font-bold' : 'text-slate-400 hover:text-white bg-slate-900/80 border border-slate-800' }}">
                    <i data-lucide="crown" class="w-3.5 h-3.5"></i>
                    <span>Member</span>
                </a>
                <a href="{{ route('customer.loyalty') }}" class="px-3 py-1.5 rounded-lg text-xs whitespace-nowrap flex items-center gap-1.5 transition-colors {{ request()->routeIs('customer.loyalty*') ? 'bg-amber-400 text-slate-950 font-bold' : 'text-slate-400 hover:text-white bg-slate-900/80 border border-slate-800' }}">
                    <i data-lucide="gift" class="w-3.5 h-3.5"></i>
                    <span>Loyalty</span>
                </a>
                <a href="{{ route('customer.transactions') }}" class="px-3 py-1.5 rounded-lg text-xs whitespace-nowrap flex items-center gap-1.5 transition-colors {{ request()->routeIs('customer.transactions*') ? 'bg-amber-400 text-slate-950 font-bold' : 'text-slate-400 hover:text-white bg-slate-900/80 border border-slate-800' }}">
                    <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                    <span>Transaksi</span>
                </a>
            </div>
        </div>
    </header>

    <!-- NOTIFICATION ALERTS -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 xl:px-10 mt-5 sm:mt-6 w-full">
            <div class="p-3.5 sm:p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 flex items-center justify-between text-xs sm:text-sm">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200 text-lg leading-none">&times;</button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 xl:px-10 mt-5 sm:mt-6 w-full">
            <div class="p-3.5 sm:p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 flex items-center justify-between text-xs sm:text-sm">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 shrink-0"></i>
                    <p class="font-medium">{{ session('error') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-200 text-lg leading-none">&times;</button>
            </div>
        </div>
    @endif

    <!-- MAIN BODY -->
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 xl:px-10 py-6 sm:py-8 lg:py-10 w-full">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-slate-900 bg-slate-950/80 py-5 sm:py-6 text-center text-[11px] sm:text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} WASHFLOW Car & Motor Detailing. Layanan Pelanggan: 0812-3456-7890</p>
    </footer>

    <script>
        const cSidebar = document.getElementById('customerSidebar');
        const cBackdrop = document.getElementById('customerSidebarBackdrop');
        const cOpenBtn = document.getElementById('customerOpenSidebarBtn');
        const cCloseBtn = document.getElementById('customerCloseSidebarBtn');

        function openCustomerSidebar() {
            if (!cSidebar || !cBackdrop) return;
            cSidebar.classList.remove('-translate-x-full');
            cBackdrop.classList.remove('opacity-0', 'pointer-events-none');
            cBackdrop.classList.add('opacity-100', 'pointer-events-auto');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        }

        function closeCustomerSidebar() {
            if (!cSidebar || !cBackdrop) return;
            cSidebar.classList.add('-translate-x-full');
            cBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
            cBackdrop.classList.add('opacity-0', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        }

        if (cSidebar) {
            cSidebar.querySelectorAll('a, button[type="submit"]').forEach(item => {
                item.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        closeCustomerSidebar();
                    }
                });
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth < 1024) {
                closeCustomerSidebar();
            }
        });

        cOpenBtn?.addEventListener('click', openCustomerSidebar);
        cCloseBtn?.addEventListener('click', closeCustomerSidebar);
        cBackdrop?.addEventListener('click', closeCustomerSidebar);
    </script>
    @yield('scripts')
</body>
</html>
