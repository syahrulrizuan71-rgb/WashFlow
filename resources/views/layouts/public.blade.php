<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'WASHFLOW') — Layanan Cucian Kendaraan & Auto Detailing</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-washflow.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-washflow.png') }}">
    <meta name="description" content="WashFlow — Layanan cuci mobil & motor hidrolik modern, detailing profesional, membership hemat, program loyalty reward, dan booking antrean online.">

    <!-- Google Fonts (Hopewell Style 1 + JetBrains Mono) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Nunito+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Icons & AOS -->
    <link href="{{ asset('themes/hopewell/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('themes/hopewell/style.css') }}" rel="stylesheet">
    <link href="{{ asset('themes/hopewell/washflow-public.css') }}?v={{ file_exists(public_path('themes/hopewell/washflow-public.css')) ? filemtime(public_path('themes/hopewell/washflow-public.css')) : '1' }}" rel="stylesheet">

    @yield('styles')
</head>
<body>

    <!-- NAVBAR (Single-Page Anchor Links + Portal Login) -->
    <nav class="navbar navbar-expand-lg navbar-hw" id="mainNav">
        <div class="container wf-nav-container gap-2">
            <a class="hw-logo" href="{{ route('home') }}#home">
                <span class="hw-logo-mark wf-logo-mark-img">
                    <img src="{{ asset('images/logo-washflow.png') }}" alt="WashFlow Logo">
                </span>
                Wash<span class="dot">Flow</span>
            </a>

            <button class="navbar-toggler wf-nav-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigasi">
                <i class="bi bi-list icon-open fs-4"></i>
                <i class="bi bi-x-lg icon-close fs-5"></i>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav nav-hw mx-auto mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" data-nav-section="home" href="{{ route('home') }}#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-nav-section="tracking" href="{{ route('home') }}#tracking">Cek Antrean</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-nav-section="layanan" href="{{ route('home') }}#layanan">Layanan &amp; Harga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-nav-section="tentang" href="{{ route('home') }}#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-nav-section="membership" href="{{ route('home') }}#membership">Membership</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-nav-section="kontak" href="{{ route('home') }}#kontak">Kontak</a>
                    </li>
                </ul>

                <div class="wf-nav-actions d-flex align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('home') }}#booking" data-nav-section="booking" class="btn-hw-primary wf-btn-booking justify-content-center py-2 px-4">
                        Booking <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- FLASH NOTIFICATIONS -->
    @if(session('success') || session('error'))
    <div class="container wf-alert-wrap">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0 rounded-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div class="small fw-semibold">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm border-0 rounded-4" role="alert">
                <i class="bi bi-exclamation-circle-fill fs-5"></i>
                <div class="small fw-semibold">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
    @endif

    <!-- MAIN CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER (Hopewell Dark Wave Footer) -->
    <footer class="footer-hw">
        <svg class="footer-wave" viewBox="0 0 1440 70" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path fill="#0B1220" d="M0,32 C240,70 480,0 720,18 C960,36 1200,70 1440,26 L1440,70 L0,70 Z"></path>
        </svg>
        <span class="footer-glow"></span>
        <span class="footer-glow-2"></span>
        <div class="container footer-top">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <a class="hw-logo text-white" href="{{ route('home') }}#home">
                        <span class="hw-logo-mark wf-logo-mark-img">
                            <img src="{{ asset('images/logo-washflow.png') }}" alt="WashFlow Logo">
                        </span>
                        Wash<span class="dot" style="color:var(--clr-primary);">Flow</span>
                    </a>
                    <p class="mt-3">Pusat perawatan &amp; cuci kendaraan mobil dan motor profesional. Dilengkapi hidrolik modern, shampoo pH-neutral, detailing sela pintu, hingga ceramic coating.</p>
                    <div class="footer-social mt-3">
                        <a href="{{ route('home') }}#kontak" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="{{ route('home') }}#tentang" aria-label="Workshop"><i class="bi bi-geo-alt"></i></a>
                    </div>
                    <div class="footer-badges">
                        <span class="footer-badge"><i class="bi bi-star-fill"></i> 4.9/5 Rating Pelanggan</span>
                        <span class="footer-badge"><i class="bi bi-shield-check"></i> pH-Neutral Certified</span>
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h6>Navigasi</h6>
                    <ul>
                        <li><a class="footer-link" href="{{ route('home') }}#home"><i class="bi bi-caret-right-fill"></i>Beranda</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#layanan"><i class="bi bi-caret-right-fill"></i>Layanan &amp; Harga</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#tentang"><i class="bi bi-caret-right-fill"></i>Tentang Kami</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#booking"><i class="bi bi-caret-right-fill"></i>Booking Online</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <h6>Program</h6>
                    <ul>
                        <li><a class="footer-link" href="{{ route('home') }}#membership"><i class="bi bi-caret-right-fill"></i>Membership</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#loyalty"><i class="bi bi-caret-right-fill"></i>Loyalty 5x+1</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#tracking"><i class="bi bi-caret-right-fill"></i>Live Antrean</a></li>
                        <li><a class="footer-link" href="{{ route('home') }}#harga"><i class="bi bi-caret-right-fill"></i>Daftar Harga</a></li>
                    </ul>
                </div>

                <div class="col-md-6 col-lg-4">
                    <h6>Workshop &amp; Kontak</h6>
                    <div class="footer-contact-item">
                        <span class="ic"><i class="bi bi-geo-alt-fill"></i></span>
                        <span>Jl. Boulevard Otomotif Raya No. 88, Kebayoran Baru, Jakarta Selatan</span>
                    </div>
                    <div class="footer-contact-item">
                        <span class="ic"><i class="bi bi-telephone-fill"></i></span>
                        <span>0812-3456-7890 (WhatsApp &amp; CS)</span>
                    </div>
                    <div class="footer-contact-item">
                        <span class="ic"><i class="bi bi-clock-fill"></i></span>
                        <span>Buka Setiap Hari: 08:00 - 21:00 WIB</span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('home') }}#booking" class="btn-hw-primary py-2 px-4 text-white">
                            Reservasi Sekarang <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-divider"></div>
            <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div>&copy; {{ date('Y') }} WASHFLOW &mdash; Car &amp; Motor Detailing. Hak Cipta Dilindungi.</div>
                    <div class="footer-bottom-links mt-2">
                        <a href="{{ route('home') }}#tentang">Standar Layanan</a>
                        <a href="{{ route('home') }}#kontak">Bantuan CS</a>
                        <a href="{{ route('home') }}#booking">Booking Online</a>
                    </div>
                </div>
                <div class="text-md-end">
                    <div class="footer-payments justify-content-md-end mb-2">
                        <i class="bi bi-cash-coin" title="Tunai"></i>
                        <i class="bi bi-qr-code" title="QRIS"></i>
                        <i class="bi bi-bank" title="Transfer Bank"></i>
                        <i class="bi bi-award" title="Kartu Membership"></i>
                    </div>
                    <div>Sistem Manajemen Cucian Modern &bull; <span style="color:var(--clr-primary);">WashFlow</span></div>
                </div>
            </div>
        </div>
    </footer>

    <!-- MOBILE STICKY CTA BAR -->
    <div class="mobile-donate-bar">
        <a href="{{ route('home') }}#booking" class="btn-hw-primary">
            Booking Cuci Sekarang <i class="bi bi-calendar-check-fill"></i>
        </a>
    </div>

    <!-- SCROLL TO TOP -->
    <div id="scrollTop" role="button" aria-label="Kembali ke atas" tabindex="0">
        <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="23"></circle><circle class="progress" cx="26" cy="26" r="23"></circle></svg>
        <i class="bi bi-arrow-up"></i>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('themes/hopewell/bootstrap.bundle.min.js') }}"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('themes/hopewell/script.js') }}?v={{ file_exists(public_path('themes/hopewell/script.js')) ? filemtime(public_path('themes/hopewell/script.js')) : '1' }}"></script>
    @yield('scripts')
</body>
</html>
