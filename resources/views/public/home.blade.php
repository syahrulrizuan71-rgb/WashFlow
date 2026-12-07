@extends('layouts.public')

@section('title', 'WASHFLOW — Cuci Mobil & Motor Hidrolik Premium & Auto Detailing')

@section('content')
    <!-- ============================================
         1. HERO SECTION
    ============================================ -->
    <header class="hero" id="home">
        <div class="hero-glow"></div>
        <span class="blob blob-1"></span>
        <span class="blob blob-2"></span>
        <span class="blob blob-3"></span>

        <div class="container position-relative">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="eyebrow">
                        <i class="bi bi-stars"></i> #1 Car &amp; Motor Detailing Expert
                    </span>

                    <h1 class="hero-title mt-4">
                        Kilau sempurna &amp; perawatan
                        <span class="accent-underline">
                            terbaik
                            <svg viewBox="0 0 200 14" preserveAspectRatio="none"><path d="M2 10 Q 50 2 100 8 T 198 6" stroke="#F59E0B" stroke-width="5" fill="none" stroke-linecap="round"/></svg>
                        </span>
                        untuk kendaraan Anda.
                    </h1>

                    <p class="hero-lead mt-4">
                        Pengalaman cuci kendaraan modern dengan hidrolik tipe-H, shampoo pH-neutral aman cat, detailing sela pintu, hingga ceramic wax &mdash; lengkap dengan tracking antrean real-time.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4 wf-hero-ctas">
                        <a href="#booking" class="btn-hw-primary">
                            Reservasi Cuci Online <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="#layanan" class="btn-hw-outline">
                            <i class="bi bi-tag-fill text-success"></i> Lihat Layanan &amp; Harga
                        </a>
                    </div>

                    <div class="d-flex align-items-center gap-3 mt-4 mt-lg-5 wf-hero-hours">
                        <div class="hero-avatars flex-shrink-0">
                            <img src="{{ asset('images/service_car_wash.jpg') }}" alt="Cuci Mobil">
                            <img src="{{ asset('images/service_motor_wash.jpg') }}" alt="Cuci Motor">
                            <img src="{{ asset('images/service_detailing.jpg') }}" alt="Detailing">
                        </div>
                        <div class="min-w-0 wf-hero-hours-text">
                            <div class="fw-bold font-display wf-hero-hours-title">Buka Setiap Hari &bull; 08:00 - 21:00 WIB</div>
                            <div class="text-muted wf-hero-hours-sub">pH-Neutral Shampoo &bull; Lounge AC &amp; Free WiFi</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="120">
                    <div class="hero-media">
                        <div class="hero-media-frame">
                            <img src="{{ asset('images/hero_detailing.jpg') }}" alt="WashFlow Professional Car Detailing">
                        </div>
                        <div class="float-card float-card-1">
                            <span class="fc-icon"><i class="bi bi-car-front-fill"></i></span>
                            <div>
                                <div class="fc-val">{{ $activeQueuesCount }} Unit</div>
                                <div class="fc-label">Antrean aktif saat ini</div>
                            </div>
                        </div>
                        <div class="float-card float-card-2">
                            <span class="fc-icon"><i class="bi bi-patch-check-fill"></i></span>
                            <div>
                                <div class="fc-val">{{ $todayWashedCount }}+ Unit</div>
                                <div class="fc-label">Selesai dicuci hari ini</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ============================================
         2. STATS BAND & LIVE QUEUE TRACKING
    ============================================ -->
    <section class="section-pad pt-0" id="tracking">
        <div class="container">
            <div class="stats-band" data-aos="zoom-in">
                <div class="row g-0">
                    <div class="col-6 col-md-3 stat-item">
                        <div class="stat-num"><span class="counter" id="statActiveQueues" data-target="{{ $activeQueuesCount }}">{{ $activeQueuesCount }}</span></div>
                        <div class="stat-label">Antrean Aktif</div>
                    </div>
                    <div class="col-6 col-md-3 stat-item">
                        <div class="stat-num"><span class="counter" id="statTodayWashed" data-target="{{ $todayWashedCount }}">{{ $todayWashedCount }}</span>+</div>
                        <div class="stat-label">Selesai Hari Ini</div>
                    </div>
                    <div class="col-6 col-md-3 stat-item">
                        <div class="stat-num"><span class="counter" data-target="6">0</span> Bay</div>
                        <div class="stat-label">Hidrolik H-Track</div>
                    </div>
                    <div class="col-6 col-md-3 stat-item">
                        <div class="stat-num"><span class="counter" data-target="100">0</span>%</div>
                        <div class="stat-label">Garansi Kilap Bersih</div>
                    </div>
                </div>
            </div>

            <!-- Live Queue Search Bar -->
            <div class="wf-anchor" id="tracking-result"></div>
            <div class="mx-auto mt-5" style="max-width:860px;" @if(!$query) data-aos="fade-up" @endif>
                <div class="text-center mb-3">
                    <span class="eyebrow"><i class="bi bi-broadcast"></i> Live Antrean &amp; Status Cuci</span>
                    <h2 class="section-title h3 mt-2 mb-1">Cek Progres Kendaraan Real-Time</h2>
                </div>

                <form action="{{ route('home') }}#tracking-result" method="GET" id="trackingForm" class="wf-search-pill">
                    <div class="wf-search-input-row">
                        <i class="bi bi-search text-success fs-5 flex-shrink-0"></i>
                        <input type="text" name="q" id="trackingQueryInput" value="{{ $query }}" placeholder="Ketik Plat Nomor (mis. B 1234 SG), Kode Booking, atau No. Antrean..." required autocomplete="off">
                        <button type="button" id="trackingClearBtn" class="wf-tracking-clear {{ $query !== '' ? '' : 'd-none' }}" title="Reset pencarian" aria-label="Reset pencarian">
                            <i class="bi bi-x-lg small"></i>
                        </button>
                    </div>
                    <button type="submit" id="trackingSubmitBtn" class="btn-hw-primary flex-shrink-0 justify-content-center">
                        Lacak Status <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <div class="text-center mt-3 small text-muted">
                    Contoh pencarian: <span class="font-mono-wf fw-semibold text-dark">B 1234 ABC</span> / <span class="font-mono-wf fw-semibold text-dark">B1234ABC</span>, kode <span class="font-mono-wf fw-semibold text-dark">WF-...</span>, atau antrean <span class="font-mono-wf fw-semibold text-dark">A001</span>
                </div>

                <div id="trackingResultContainer">
                @if($trackingData)
                    <div class="contact-card mt-4 p-3 p-sm-4 p-md-5">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 pb-3 mb-4 border-bottom">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="font-display fw-bold fs-3 font-mono-wf">{{ $trackingData['plate_number'] }}</span>
                                    @if($trackingData['is_priority'])
                                        <span class="wf-badge-amber"><i class="bi bi-crown-fill"></i> PRIORITAS SULTAN</span>
                                    @endif
                                </div>
                                <p class="text-muted small mb-0">{{ $trackingData['vehicle_summary'] }}</p>
                            </div>
                            <div class="text-sm-end">
                                @if($trackingData['queue_number'])
                                    <div class="text-muted small">Nomor Antrean</div>
                                    <div class="font-display fw-bold fs-2 text-primary-hw font-mono-wf">{{ $trackingData['queue_number'] }}</div>
                                    <div class="text-muted font-mono-wf" style="font-size:.75rem;">{{ $trackingData['booking_code'] }}</div>
                                @else
                                    <div class="text-muted small">Kode Booking</div>
                                    <div class="font-display fw-bold fs-5 text-primary-hw font-mono-wf">{{ $trackingData['booking_code'] }}</div>
                                @endif
                            </div>
                        </div>

                        @if($trackingData['is_cancelled'])
                            <div class="alert alert-danger rounded-4 border-0 d-flex align-items-center gap-3 mb-4">
                                <i class="bi bi-x-circle-fill fs-4 flex-shrink-0"></i>
                                <div class="small">
                                    <div class="fw-bold">Reservasi / Antrean Dibatalkan</div>
                                    @if($trackingData['cancelled_reason'])
                                        <div>Alasan: {{ $trackingData['cancelled_reason'] }}</div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="overflow-x-auto pb-2">
                                <div class="wf-timeline">
                                    <div class="wf-timeline-track" style="--wf-fill: {{ $trackingData['fill_pct'] }}%;">
                                        <div class="wf-timeline-fill {{ $trackingData['is_paid'] ? 'is-done' : '' }}" style="width: {{ $trackingData['fill_pct'] }}%;"></div>
                                    </div>

                                    @foreach($trackingData['steps'] as $step)
                                        <div class="wf-timeline-step">
                                            <div class="wf-timeline-dot {{ $step['is_current'] ? 'current' : ($step['is_passed'] ? 'passed' : '') }}">
                                                @if($step['is_passed'])
                                                    <i class="bi bi-check-lg"></i>
                                                @else
                                                    <i class="bi {{ $step['icon'] }}"></i>
                                                @endif
                                            </div>
                                            <span class="small fw-bold mt-2 {{ $step['is_current'] ? 'text-warning' : ($step['is_passed'] ? 'text-primary-hw' : 'text-muted') }}" style="font-size:.76rem;">
                                                {{ $step['label'] }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="row g-3 pt-3 mt-2 border-top">
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <div class="text-uppercase fw-bold text-muted mb-1" style="font-size:.72rem;">Rincian Layanan</div>
                                    <div class="fw-bold">{{ $trackingData['service_name'] }}</div>
                                    @if(!empty($trackingData['addons']))
                                        <div class="small text-muted">Add-ons: {{ implode(', ', $trackingData['addons']) }}</div>
                                    @endif
                                    <div class="small fw-semibold text-primary-hw font-mono-wf mt-1">Estimasi: ±{{ $trackingData['estimated_duration_minutes'] }} Menit</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <div class="text-uppercase fw-bold text-muted mb-1" style="font-size:.72rem;">Status &amp; Petugas</div>
                                    <div class="mb-1 d-flex flex-wrap align-items-center gap-2">
                                        <span>Status:</span>
                                        <span class="{{ $trackingData['status_badge_class'] }}">
                                            <i class="bi {{ $trackingData['status_icon'] }}"></i>
                                            {{ $trackingData['status_label'] }}
                                        </span>
                                    </div>
                                    @if($trackingData['invoice_number'])
                                        <div class="small text-muted">No. Struk: <strong class="text-dark font-mono-wf">{{ $trackingData['invoice_number'] }}</strong></div>
                                    @endif
                                    @if($trackingData['washer_name'])
                                        <div class="small text-muted">Petugas: <strong class="text-dark">{{ $trackingData['washer_name'] }}</strong></div>
                                    @endif
                                    @if($trackingData['notes'])
                                        <div class="small text-muted fst-italic mt-1">Catatan: "{{ $trackingData['notes'] }}"</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top">
                            <span class="small text-muted" id="trackingLiveMeta">
                                @if($trackingData['is_final'])
                                    <i class="bi bi-check-circle-fill text-success me-1"></i> Proses cucian &amp; pembayaran telah selesai.
                                @else
                                    <i class="bi bi-arrow-repeat text-success me-1"></i> Memantau progres otomatis setiap 6 detik...
                                @endif
                            </span>
                            <div class="d-flex flex-wrap align-items-center gap-2 wf-tracking-actions">
                                <button type="button" onclick="refreshTrackingNow()" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh Status
                                </button>
                                <button type="button" onclick="resetTrackingSearch()" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold text-secondary">
                                    <i class="bi bi-x-circle me-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                @elseif($query !== '')
                    <div class="contact-card mt-4 text-center py-4">
                        <i class="bi bi-search fs-3 text-success d-block mb-2"></i>
                        <h6 class="font-display fw-bold mb-1">Data Antrean Tidak Ditemukan</h6>
                        <p class="text-muted small mb-3">Pastikan plat nomor, kode booking, atau nomor antrean <strong>{{ $query }}</strong> sudah benar.</p>
                        <button type="button" onclick="resetTrackingSearch()" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">
                            Reset Pencarian
                        </button>
                    </div>
                @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         3. LAYANAN & DAFTAR HARGA (TABBED SINGLE-PAGE)
    ============================================ -->
    <section class="section-pad bg-white" id="layanan">
        <div class="container">
            <div class="wf-anchor" id="harga"></div>
            <div class="text-center mx-auto mb-4" style="max-width:660px;" data-aos="fade-up">
                <span class="eyebrow"><i class="bi bi-sparkles"></i> Katalog Layanan &amp; Tarif</span>
                <h2 class="section-title wf-section-title mt-3">Paket Cuci, Motor &amp; Daftar Harga</h2>
                <p class="section-sub mx-auto mt-2">
                    Pilih paket sesuai kebutuhan kendaraan Anda — klik langsung untuk mengisi form booking di bawah.
                </p>
            </div>

            <!-- Nav Tabs -->
            <div class="text-center mb-4 mb-md-5" data-aos="fade-up">
                <ul class="nav wf-tabs-nav" id="layananTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-mobil-btn" data-bs-toggle="pill" data-bs-target="#tab-mobil" type="button" role="tab">
                            <i class="bi bi-car-front-fill me-1"></i> Paket Mobil
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-motor-btn" data-bs-toggle="pill" data-bs-target="#tab-motor" type="button" role="tab">
                            <i class="bi bi-bicycle me-1"></i> Motor &amp; Add-ons
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-harga-btn" data-bs-toggle="pill" data-bs-target="#tab-harga" type="button" role="tab">
                            <i class="bi bi-table me-1"></i> Tabel Harga Lengkap
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="layananTabsContent">
                <!-- TAB 1: PAKET MOBIL -->
                <div class="tab-pane fade show active" id="tab-mobil" role="tabpanel">
                    <div class="row g-4">
                        @php
                            $pkgImages = [
                                'paket-reguler' => 'images/service_car_wash.jpg',
                                'paket-premium' => 'images/hero_detailing.jpg',
                                'paket-super-clean' => 'images/service_detailing.jpg',
                            ];
                        @endphp
                        @foreach($packages as $pkg)
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->iteration - 1) * 90 }}">
                            <div class="cause-card d-flex flex-column {{ $pkg->slug === 'paket-premium' ? 'wf-pkg-featured' : '' }}">
                                <div class="cause-img">
                                    <img src="{{ asset($pkgImages[$pkg->slug] ?? 'images/service_car_wash.jpg') }}" alt="{{ $pkg->name }}" loading="lazy">
                                    <span class="cause-tag">
                                        @if($pkg->slug === 'paket-premium')
                                            <i class="bi bi-star-fill text-warning me-1"></i> Paling Populer
                                        @else
                                            {{ $pkg->target_vehicle_desc ?? 'Semua Mobil' }}
                                        @endif
                                    </span>
                                </div>
                                <div class="cause-body d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-2">
                                        <h5 class="font-display fw-bold mb-0">{{ $pkg->name }}</h5>
                                        <span class="wf-badge-green flex-shrink-0"><i class="bi bi-clock"></i> ±{{ $pkg->estimated_duration_minutes }}m</span>
                                    </div>
                                    <p class="text-muted small mb-3">{{ $pkg->description }}</p>

                                    <div class="wf-price-box mb-3">
                                        <div class="d-flex justify-content-between align-items-center small mb-1">
                                            <span class="text-muted">Small / Medium:</span>
                                            <strong class="font-mono-wf">Rp{{ number_format($pkg->price_small_medium, 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center small">
                                            <span class="text-muted">Large / VIP (SUV):</span>
                                            <strong class="font-mono-wf text-primary-hw">Rp{{ number_format($pkg->price_large_vip, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>

                                    <ul class="wf-checklist mb-4">
                                        @foreach($pkg->items->take(5) as $item)
                                            <li><i class="bi bi-check-circle-fill"></i><span>{{ $item->item_name }}</span></li>
                                        @endforeach
                                    </ul>

                                    <button type="button" onclick="selectBookingPackage({{ $pkg->id }})" class="cause-donate text-center mt-auto">
                                        Pilih {{ $pkg->name }} &amp; Booking &rarr;
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- TAB 2: MOTOR & ADD-ONS -->
                <div class="tab-pane fade" id="tab-motor" role="tabpanel">
                    <div class="row g-4 mb-4">
                        @foreach($motorServices as $ms)
                        <div class="col-md-6">
                            <div class="why-card d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 border">
                                <div>
                                    <span class="wf-badge-green mb-2"><i class="bi bi-bicycle"></i> Cuci Motor</span>
                                    <h5 class="font-display fw-bold mb-1">{{ $ms->name }}</h5>
                                    <p class="text-muted small mb-2">{{ $ms->description }}</p>
                                    <span class="small text-muted font-mono-wf"><i class="bi bi-clock me-1"></i>±{{ $ms->estimated_duration_minutes }} menit</span>
                                </div>
                                <div class="text-sm-end flex-shrink-0">
                                    <div class="font-display fw-bold fs-4 text-primary-hw font-mono-wf">Rp{{ number_format($ms->base_price, 0, ',', '.') }}</div>
                                    <button type="button" onclick="selectBookingService({{ $ms->id }})" class="btn-hw-outline py-2 px-3 mt-2">
                                        Pilih &amp; Booking <i class="bi bi-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="row g-3">
                        @foreach($addons as $addon)
                        <div class="col-md-6 col-lg-4">
                            <div class="p-3 p-sm-4 rounded-4 bg-light border d-flex justify-content-between align-items-center gap-3 h-100">
                                <div class="min-w-0">
                                    <div class="fw-bold small mb-1">{{ $addon->name }}</div>
                                    <div class="text-muted" style="font-size:.78rem;">{{ $addon->description }}</div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="fw-bold text-primary-hw font-mono-wf text-nowrap">Rp{{ number_format($addon->price, 0, ',', '.') }}</div>
                                    <span class="text-muted" style="font-size:.72rem;">+{{ $addon->estimated_duration_minutes }}m</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- TAB 3: TABEL HARGA & SURCHARGE LENGKAP -->
                <div class="tab-pane fade" id="tab-harga" role="tabpanel">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="p-3 p-sm-4 rounded-4 border bg-white">
                                <h5 class="font-display fw-bold mb-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-tag-fill text-success"></i> Tarif Paket Mobil &amp; Layanan Satuan
                                </h5>
                                <div class="table-responsive">
                                    <table class="table wf-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Layanan / Paket</th>
                                                <th class="text-center text-nowrap">Durasi</th>
                                                <th class="text-end text-nowrap">Kecil - Medium</th>
                                                <th class="text-end text-nowrap">Besar - VIP</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($packages as $pkg)
                                            <tr>
                                                <td data-label="Layanan">
                                                    <div class="fw-bold">{{ $pkg->name }}</div>
                                                    <div class="small text-muted">{{ $pkg->description }}</div>
                                                </td>
                                                <td data-label="Durasi" class="text-center small text-muted font-mono-wf text-nowrap">±{{ $pkg->estimated_duration_minutes }}m</td>
                                                <td data-label="Kecil - Medium" class="text-end fw-bold font-mono-wf text-nowrap">Rp{{ number_format($pkg->price_small_medium, 0, ',', '.') }}</td>
                                                <td data-label="Besar - VIP" class="text-end fw-bold text-primary-hw font-mono-wf text-nowrap">Rp{{ number_format($pkg->price_large_vip, 0, ',', '.') }}</td>
                                            </tr>
                                            @endforeach
                                            @foreach($services as $srv)
                                            <tr>
                                                <td data-label="Layanan">
                                                    <div class="fw-bold">{{ $srv->name }}</div>
                                                    <div class="small text-muted">{{ $srv->description }}</div>
                                                </td>
                                                <td data-label="Durasi" class="text-center small text-muted font-mono-wf text-nowrap">±{{ $srv->estimated_duration_minutes }}m</td>
                                                <td data-label="Tarif" colspan="2" class="text-end fw-bold text-primary-hw font-mono-wf text-nowrap">Rp{{ number_format($srv->base_price, 0, ',', '.') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="p-3 p-sm-4 rounded-4 border bg-light h-100">
                                <h6 class="font-display fw-bold mb-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-car-front-fill text-success"></i> Surcharge Kategori
                                </h6>
                                <div class="d-flex flex-column gap-2">
                                    @foreach($categories as $cat)
                                    <div class="p-3 rounded-3 bg-white border d-flex justify-content-between align-items-center gap-2">
                                        <div>
                                            <div class="fw-bold small">{{ $cat->name }}</div>
                                            <div class="text-muted" style="font-size:.74rem;">{{ $cat->description }}</div>
                                        </div>
                                        <span class="fw-bold font-mono-wf small flex-shrink-0 {{ $cat->surcharge_amount > 0 ? 'text-primary-hw' : 'text-muted' }}">
                                            {{ $cat->surcharge_amount > 0 ? '+Rp' . number_format($cat->surcharge_amount, 0, ',', '.') : 'Rp0' }}
                                        </span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         4. TENTANG, KEUNGGULAN & ALUR KERJA
    ============================================ -->
    <section class="section-pad" id="tentang" style="background:var(--clr-bg);">
        <div class="container">
            <div class="contact-card about-card p-3 p-sm-4 p-lg-5 mb-4 mb-lg-5">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-6" data-aos="fade-right">
                        <div class="about-collage">
                            <div class="about-badge">
                                <div class="ab-ring"><span>100%</span></div>
                                <div>
                                    <div class="fw-bold font-display" style="font-size:.9rem;">pH-Neutral Aman Cat</div>
                                    <div class="text-muted" style="font-size:.78rem;">Swirl-free microfiber wash</div>
                                </div>
                            </div>
                            <div class="img-a">
                                <img src="{{ asset('images/hero_car_wash.jpg') }}" alt="Fasilitas Cuci Mobil WashFlow" loading="lazy">
                            </div>
                            <div class="img-b">
                                <img src="{{ asset('images/service_interior.jpg') }}" alt="Interior Detailing WashFlow" loading="lazy">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6" data-aos="fade-left">
                        <span class="eyebrow"><i class="bi bi-award-fill"></i> Tentang WashFlow</span>
                        <h2 class="section-title wf-section-title mt-3 mb-3">
                            Perawatan teliti, proses cepat, dan status transparan.
                        </h2>
                        <p class="section-sub">
                            WashFlow menggabungkan 6 hidrolik mobil tipe-H, chemical berstandar detailing, ruang tunggu ber-AC, serta sistem antrean &amp; kasir POS digital.
                        </p>
                        <ul class="about-list mt-3">
                            <li>
                                <span class="ic"><i class="bi bi-eye-fill"></i></span>
                                <div>
                                    <strong>Tracking Antrean Real-Time</strong>
                                    <div class="text-muted small">Pantau status dari Booking, Antrean, Dicuci, Finishing hingga Siap Ambil.</div>
                                </div>
                            </li>
                            <li>
                                <span class="ic"><i class="bi bi-droplet-fill"></i></span>
                                <div>
                                    <strong>Shampoo pH-Neutral &amp; Microfiber Halus</strong>
                                    <div class="text-muted small">Aman untuk cat standar, PPF, maupun lapisan nano ceramic coating.</div>
                                </div>
                            </li>
                            <li>
                                <span class="ic"><i class="bi bi-cup-hot-fill"></i></span>
                                <div>
                                    <strong>Customer Lounge Ber-AC &amp; Free WiFi</strong>
                                    <div class="text-muted small">Tunggu dengan nyaman sambil menikmati kopi dan teh gratis.</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 6 Keunggulan Singkat -->
            <div class="row g-3 g-md-4 mb-4 mb-lg-5">
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    <div class="why-card">
                        <div class="why-ic"><i class="bi bi-arrows-vertical"></i></div>
                        <h5 class="font-display fw-bold">Hidrolik H-Track Modern</h5>
                        <p class="text-muted mb-0">Aman untuk mobil ceper, city car, hingga SUV besar untuk membersihkan kolong secara menyeluruh.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="80">
                    <div class="why-card">
                        <div class="why-ic"><i class="bi bi-receipt-cutoff"></i></div>
                        <h5 class="font-display fw-bold">Kasir POS &amp; Struk Digital</h5>
                        <p class="text-muted mb-0">Estimasi biaya otomatis dengan dukungan pembayaran Tunai, QRIS, Transfer &amp; Kuota Membership.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="160">
                    <div class="why-card">
                        <div class="why-ic"><i class="bi bi-award-fill"></i></div>
                        <h5 class="font-display fw-bold">Garansi Kepuasan 24 Jam</h5>
                        <p class="text-muted mb-0">Ada bagian yang terlewat sebelum keluar gerbang? Kami bersihkan ulang secara gratis tanpa syarat.</p>
                    </div>
                </div>
            </div>

            <!-- 3 Langkah Mudah -->
            <div class="contact-card p-3 p-sm-4 p-lg-5" data-aos="fade-up">
                <div class="text-center mx-auto mb-4" style="max-width:600px;">
                    <span class="eyebrow"><i class="bi bi-signpost-split-fill"></i> Alur Mudah</span>
                    <h3 class="section-title h4 mt-2">3 Langkah Cuci Tanpa Antre Lama</h3>
                </div>
                <div class="hiw-wrap">
                    <div class="hiw-line"></div>
                    <div class="row g-4">
                        <div class="col-md-4 hiw-step">
                            <div class="hiw-num">1</div>
                            <h6 class="font-display fw-bold">Booking Jadwal Online</h6>
                            <p class="text-muted small mb-0">Pilih kendaraan, paket layanan, serta jam kedatangan langsung di form bawah.</p>
                        </div>
                        <div class="col-md-4 hiw-step">
                            <div class="hiw-num">2</div>
                            <h6 class="font-display fw-bold">Check-in &amp; Pengerjaan</h6>
                            <p class="text-muted small mb-0">Tiba di workshop, petugas langsung memproses kendaraan Anda di bay cuci.</p>
                        </div>
                        <div class="col-md-4 hiw-step">
                            <div class="hiw-num">3</div>
                            <h6 class="font-display fw-bold">Pantau Live &amp; Kumpul Stamp</h6>
                            <p class="text-muted small mb-0">Lacak progres cucian real-time, bayar di kasir, dan kumpulkan stamp gratis cuci.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         5. MEMBERSHIP & LOYALTY PROGRAM
    ============================================ -->
    <section class="section-pad bg-white" id="membership">
        <div class="container">
            <div class="wf-anchor" id="loyalty"></div>
            <div class="text-center mx-auto mb-4 mb-lg-5" style="max-width:660px;" data-aos="fade-up">
                <span class="eyebrow"><i class="bi bi-gem"></i> Program Spesial Pelanggan</span>
                <h2 class="section-title wf-section-title mt-3">Membership Hemat &amp; Loyalty 5x+1</h2>
                <p class="section-sub mx-auto mt-2">
                    Hemat biaya perawatan rutin dengan paket kuota digital serta kumpulkan stamp otomatis untuk gratis cuci.
                </p>
            </div>

            <div class="row g-3 g-md-4 align-items-stretch">
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="row g-3 g-md-4 h-100">
                        @foreach($membershipPlans as $plan)
                        <div class="col-md-6">
                            <div class="why-card border d-flex flex-column justify-content-between h-100 {{ $plan->slug === 'member-sultan' ? 'wf-pkg-featured' : '' }}">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="{{ $plan->is_priority_queue ? 'wf-badge-amber' : 'wf-badge-green' }}">
                                            {{ $plan->is_priority_queue ? 'VIP Fast-Track' : $plan->duration_months . ' Bulan' }}
                                        </span>
                                        <span class="small text-muted fw-semibold">{{ $plan->total_quota + $plan->bonus_quota }}x Cuci</span>
                                    </div>
                                    <h5 class="font-display fw-bold">{{ $plan->name }}</h5>
                                    <div class="font-display fw-bold fs-3 text-primary-hw my-2 font-mono-wf">
                                        Rp{{ number_format($plan->price, 0, ',', '.') }}
                                    </div>
                                    <p class="text-muted small mb-3">{{ $plan->benefits_description }}</p>
                                </div>
                                <a href="#booking" class="cause-donate text-center d-block mt-auto">
                                    Pilih {{ $plan->name }} &rarr;
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5" data-aos="fade-left" data-aos-delay="120">
                    <div class="contact-card border h-100 p-3 p-sm-4 p-lg-5 d-flex flex-column justify-content-between">
                        <div>
                            <span class="wf-badge-amber mb-3"><i class="bi bi-gift-fill"></i> Program Loyalitas Otomatis</span>
                            <h3 class="font-display fw-bold mb-2">Cuci 5x Dapat 1x Gratis!</h3>
                            <p class="text-muted small mb-4">
                                Setiap transaksi cuci berbayar otomatis menambah 1 stamp digital pada akun Anda. Tanpa kartu kertas yang mudah hilang.
                            </p>

                            <div class="p-3 rounded-4 border bg-light mb-4">
                                <div class="text-center small fw-bold text-muted mb-2 text-uppercase">Simulasi Kartu Stamp Digital</div>
                                <div class="wf-stamp-grid">
                                    <div class="wf-stamp-slot filled"><i class="bi bi-check-lg fs-5"></i><span>1</span></div>
                                    <div class="wf-stamp-slot filled"><i class="bi bi-check-lg fs-5"></i><span>2</span></div>
                                    <div class="wf-stamp-slot filled"><i class="bi bi-check-lg fs-5"></i><span>3</span></div>
                                    <div class="wf-stamp-slot filled"><i class="bi bi-check-lg fs-5"></i><span>4</span></div>
                                    <div class="wf-stamp-slot reward"><i class="bi bi-gift-fill fs-5"></i><span>GRATIS</span></div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="#booking" class="btn-hw-primary justify-content-center">
                                Booking &amp; Kumpul Stamp <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="#kontak" class="btn-hw-outline justify-content-center">
                                Tanya Program via CS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         6. FORM BOOKING ONLINE + LIVE ESTIMATOR
    ============================================ -->
    <section class="section-pad" id="booking" style="background:var(--clr-bg);">
        <div class="container" style="max-width:1060px;">
            <div class="text-center mx-auto mb-4 mb-lg-5" style="max-width:680px;" data-aos="fade-up">
                <span class="eyebrow"><i class="bi bi-calendar-check-fill"></i> Reservasi Online</span>
                <h2 class="section-title wf-section-title mt-3">Booking Jadwal Cuci Sekarang</h2>
                <p class="section-sub mx-auto mt-2">
                    Isi formulir di bawah untuk mengamankan slot antrean Anda. Estimasi harga &amp; durasi dihitung otomatis.
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                    <div class="fw-bold small mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa isian booking berikut:</div>
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                @csrf

                <div class="row g-4">
                    <div class="col-lg-8 d-flex flex-column gap-4">
                        <!-- 1 & 2: DATA PEMILIK & KENDARAAN -->
                        <div class="contact-card p-3 p-sm-4 p-md-5" data-aos="fade-up">
                            <h5 class="font-display fw-bold pb-3 mb-4 border-bottom d-flex align-items-center gap-2">
                                <span class="wf-badge-green">1</span> Data Pemilik &amp; Kendaraan
                            </h5>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Nama Lengkap *</label>
                                    <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()?->name) }}" placeholder="Contoh: Hendra Wijaya" class="form-control form-control-hw">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Nomor WhatsApp / HP *</label>
                                    <input type="text" name="customer_phone" required value="{{ old('customer_phone', auth()->user()?->phone) }}" placeholder="081234567890" class="form-control form-control-hw">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Nomor Polisi (Plat Nomor) *</label>
                                    <input type="text" name="plate_number" required value="{{ old('plate_number') }}" placeholder="Contoh: B 1234 SUL" class="form-control form-control-hw font-mono-wf text-uppercase">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Kategori Kendaraan *</label>
                                    <select name="category_id" id="categoryId" required onchange="updateEstimation()" class="form-select form-control-hw">
                                        <option value="">-- Pilih Kategori Kendaraan --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                                [{{ $cat->type }}] {{ $cat->name }} {{ $cat->surcharge_amount > 0 ? '(+Rp' . number_format($cat->surcharge_amount, 0, ',', '.') . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Merek (Opsional)</label>
                                    <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Toyota / Honda" class="form-control form-control-hw">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Model / Tipe</label>
                                    <input type="text" name="model" value="{{ old('model') }}" placeholder="Fortuner / Brio / NMAX" class="form-control form-control-hw">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Warna</label>
                                    <input type="text" name="color" value="{{ old('color') }}" placeholder="Hitam / Putih" class="form-control form-control-hw">
                                </div>
                            </div>
                        </div>

                        <!-- 3: LAYANAN & JADWAL -->
                        <div class="contact-card p-3 p-sm-4 p-md-5" data-aos="fade-up" data-aos-delay="80">
                            <h5 class="font-display fw-bold pb-3 mb-4 border-bottom d-flex align-items-center gap-2">
                                <span class="wf-badge-green">2</span> Pilih Paket Layanan &amp; Jadwal
                            </h5>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Paket Cuci Mobil</label>
                                    <select name="package_id" id="packageId" onchange="onPackageChange()" class="form-select form-control-hw">
                                        <option value="">-- Pilih Paket Mobil --</option>
                                        @foreach($packages as $pkg)
                                            <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id || old('package_id') == $pkg->id ? 'selected' : '' }}>
                                                {{ $pkg->name }} (Mulai Rp{{ number_format($pkg->price_small_medium, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Atau Layanan Motor / Khusus</label>
                                    <select name="service_id" id="serviceId" onchange="onServiceChange()" class="form-select form-control-hw">
                                        <option value="">-- Pilihan Motor / Satuan --</option>
                                        @foreach($services as $srv)
                                            <option value="{{ $srv->id }}" {{ request('service_id') == $srv->id || old('service_id') == $srv->id ? 'selected' : '' }}>
                                                {{ $srv->name }} (Rp{{ number_format($srv->base_price, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-semibold mb-2">Layanan Tambahan (Add-ons Opsional):</label>
                                <div class="row g-2">
                                    @foreach($addons as $addon)
                                    <div class="col-md-6">
                                        <label class="wf-addon-option w-100 small">
                                            <div class="d-flex align-items-center gap-2 wf-addon-label">
                                                <input type="checkbox" name="addon_ids[]" value="{{ $addon->id }}" onchange="updateEstimation()"
                                                    {{ is_array(old('addon_ids')) && in_array($addon->id, old('addon_ids')) ? 'checked' : '' }}
                                                    class="form-check-input mt-0 addon-checkbox">
                                                <span class="fw-semibold">{{ $addon->name }}</span>
                                            </div>
                                            <span class="fw-bold text-primary-hw font-mono-wf wf-addon-price">+Rp{{ number_format($addon->price, 0, ',', '.') }}</span>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Tanggal Kedatangan *</label>
                                    <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ old('booking_date', date('Y-m-d')) }}" class="form-control form-control-hw">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Jam Kedatangan *</label>
                                    <select name="booking_time" required class="form-select form-control-hw">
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
                                <label class="form-label small fw-semibold">Catatan Khusus (Opsional)</label>
                                <textarea name="notes" rows="2" placeholder="Contoh: Fokus bersihkan sela jok belakang, karpet basah, dll." class="form-control form-control-hw">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- ESTIMATION SIDEBAR -->
                    <div class="col-lg-4" data-aos="fade-left" data-aos-delay="120">
                        <div class="contact-card p-3 p-sm-4 wf-estimate-sticky">
                            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                                <h5 class="font-display fw-bold mb-0">Ringkasan Estimasi</h5>
                                <span class="wf-badge-green font-mono-wf" id="estMinutes">±45 Menit</span>
                            </div>

                            <div class="d-flex flex-column gap-2 small mb-4">
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Layanan Pokok:</span>
                                    <strong class="font-mono-wf" id="estServicePrice">Rp0</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Surcharge Kategori:</span>
                                    <strong class="font-mono-wf" id="estSurcharge">Rp0</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Layanan Tambahan:</span>
                                    <strong class="font-mono-wf" id="estAddonsPrice">Rp0</strong>
                                </div>
                                <div class="pt-3 mt-2 border-top d-flex justify-content-between align-items-baseline gap-2 flex-wrap">
                                    <span class="fw-bold">Total Estimasi:</span>
                                    <span class="font-display fw-bold fs-3 text-primary-hw font-mono-wf" id="estTotalPrice">Rp0</span>
                                </div>
                            </div>

                            <div class="policy-callout mb-4">
                                <i class="bi bi-info-circle-fill"></i>
                                <div class="small">Pembayaran dilakukan di kasir setelah kendaraan selesai dicuci via Tunai, QRIS, Transfer, atau Kuota Membership.</div>
                            </div>

                            <button type="submit" class="btn-hw-primary w-100 justify-content-center py-2 py-md-3">
                                <i class="bi bi-calendar-check-fill"></i> Konfirmasi Booking
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- ============================================
         7. KONTAK, LOKASI & CTA BANNER
    ============================================ -->
    <section class="section-pad bg-white" id="kontak">
        <div class="container">
            <div class="text-center mx-auto mb-4 mb-lg-5" style="max-width:640px;" data-aos="fade-up">
                <span class="eyebrow"><i class="bi bi-geo-alt-fill"></i> Workshop &amp; Kontak</span>
                <h2 class="section-title wf-section-title mt-3">Kunjungi atau Hubungi Kami</h2>
            </div>

            <div class="row g-3 g-md-4 mb-4 mb-lg-5">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="why-card border text-center">
                        <div class="why-ic mx-auto"><i class="bi bi-geo-alt-fill"></i></div>
                        <h5 class="font-display fw-bold">Lokasi Workshop</h5>
                        <p class="text-muted small mb-0">Jl. Boulevard Otomotif Raya No. 88, Kebayoran Baru, Jakarta Selatan</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="90">
                    <div class="why-card border text-center">
                        <div class="why-ic mx-auto"><i class="bi bi-whatsapp"></i></div>
                        <h5 class="font-display fw-bold">WhatsApp CS</h5>
                        <p class="text-muted small font-mono-wf mb-3">0812-3456-7890</p>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="btn-hw-primary py-2 px-4">
                            Chat WhatsApp <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="180">
                    <div class="why-card border text-center">
                        <div class="why-ic mx-auto"><i class="bi bi-clock-fill"></i></div>
                        <h5 class="font-display fw-bold">Jam Operasional</h5>
                        <p class="text-muted small mb-0">Buka Setiap Hari Termasuk Libur:<br><strong class="text-dark">08:00 - 21:00 WIB</strong></p>
                    </div>
                </div>
            </div>

            <div class="cta-banner" data-aos="zoom-in">
                <i class="bi bi-droplet-half" style="font-size:2.4rem;"></i>
                <h2 class="mt-3">Siap membuat kendaraan kesayangan Anda kembali berkilau hari ini?</h2>
                <p class="mb-4" style="opacity:.92;">Reservasi online sekarang, bebas antre panjang di lokasi, dan pantau statusnya secara live.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="#booking" class="btn-cta text-decoration-none d-inline-flex align-items-center gap-2">
                        <i class="bi bi-calendar-check-fill"></i> Booking Sekarang
                    </a>
                    <a href="#tracking" class="btn-hw-outline border-0 text-dark">
                        <i class="bi bi-broadcast text-success"></i> Cek Antrean Live
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
function selectBookingPackage(packageId) {
    const pkgSel = document.getElementById('packageId');
    const srvSel = document.getElementById('serviceId');
    if (pkgSel) pkgSel.value = String(packageId);
    if (srvSel) srvSel.value = '';
    updateEstimation();
    document.getElementById('booking')?.scrollIntoView({ behavior: 'smooth' });
}

function selectBookingService(serviceId) {
    const pkgSel = document.getElementById('packageId');
    const srvSel = document.getElementById('serviceId');
    if (srvSel) srvSel.value = String(serviceId);
    if (pkgSel) pkgSel.value = '';
    updateEstimation();
    document.getElementById('booking')?.scrollIntoView({ behavior: 'smooth' });
}

function onPackageChange() {
    const pkgSel = document.getElementById('packageId');
    const srvSel = document.getElementById('serviceId');
    if (pkgSel && pkgSel.value && srvSel) srvSel.value = '';
    updateEstimation();
}

function onServiceChange() {
    const pkgSel = document.getElementById('packageId');
    const srvSel = document.getElementById('serviceId');
    if (srvSel && srvSel.value && pkgSel) pkgSel.value = '';
    updateEstimation();
}

async function updateEstimation() {
    const categoryId = document.getElementById('categoryId')?.value;
    const packageId = document.getElementById('packageId')?.value;
    const serviceId = document.getElementById('serviceId')?.value;
    const addonCheckboxes = document.querySelectorAll('.addon-checkbox:checked');
    const addonIds = Array.from(addonCheckboxes).map(cb => cb.value);

    if (!categoryId) return;

    try {
        const response = await fetch('{{ route("api.calculate.estimate") }}', {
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

const TRACKING_API_PATH = @json(parse_url(route('api.tracking.status'), PHP_URL_PATH) ?: '/api/tracking-status');
let trackingPollTimer = null;
let activeTrackedQuery = @json($query);
let activeTrackingIsFinal = @json((bool) ($trackingData['is_final'] ?? true));

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function stopTrackingPoll() {
    if (trackingPollTimer) {
        clearInterval(trackingPollTimer);
        trackingPollTimer = null;
    }
}

function startTrackingPollIfNeeded() {
    stopTrackingPoll();
    if (activeTrackedQuery && !activeTrackingIsFinal) {
        trackingPollTimer = setInterval(() => {
            fetchTrackingStatus(activeTrackedQuery, { scroll: false, updateUrl: false });
        }, 6000);
    }
}

function renderTrackingResult(payload) {
    const container = document.getElementById('trackingResultContainer');
    const statActive = document.getElementById('statActiveQueues');
    const statWashed = document.getElementById('statTodayWashed');

    if (payload.stats) {
        if (statActive) statActive.textContent = Number(payload.stats.active_queues || 0).toLocaleString('id-ID');
        if (statWashed) statWashed.textContent = Number(payload.stats.today_washed || 0).toLocaleString('id-ID');
    }

    if (!container) return;

    if (!payload.query) {
        container.innerHTML = '';
        activeTrackingIsFinal = true;
        stopTrackingPoll();
        return;
    }

    if (!payload.found || !payload.tracking) {
        activeTrackingIsFinal = true;
        stopTrackingPoll();
        container.innerHTML = `
            <div class="contact-card mt-4 text-center py-4">
                <i class="bi bi-search fs-3 text-success d-block mb-2"></i>
                <h6 class="font-display fw-bold mb-1">Data Antrean Tidak Ditemukan</h6>
                <p class="text-muted small mb-3">Pastikan plat nomor, kode booking, atau nomor antrean <strong>${escapeHtml(payload.query)}</strong> sudah benar.</p>
                <button type="button" onclick="resetTrackingSearch()" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">
                    Reset Pencarian
                </button>
            </div>
        `;
        return;
    }

    const t = payload.tracking;
    activeTrackingIsFinal = Boolean(t.is_final);

    const priorityBadge = t.is_priority
        ? '<span class="wf-badge-amber"><i class="bi bi-crown-fill"></i> PRIORITAS SULTAN</span>'
        : '';

    const rightHeader = t.queue_number
        ? `<div class="text-muted small">Nomor Antrean</div>
           <div class="font-display fw-bold fs-2 text-primary-hw font-mono-wf">${escapeHtml(t.queue_number)}</div>
           <div class="text-muted font-mono-wf" style="font-size:.75rem;">${escapeHtml(t.booking_code)}</div>`
        : `<div class="text-muted small">Kode Booking</div>
           <div class="font-display fw-bold fs-5 text-primary-hw font-mono-wf">${escapeHtml(t.booking_code)}</div>`;

    let progressSection = '';
    if (t.is_cancelled) {
        const reasonHtml = t.cancelled_reason
            ? `<div>Alasan: ${escapeHtml(t.cancelled_reason)}</div>`
            : '';
        progressSection = `
            <div class="alert alert-danger rounded-4 border-0 d-flex align-items-center gap-3 mb-4">
                <i class="bi bi-x-circle-fill fs-4 flex-shrink-0"></i>
                <div class="small">
                    <div class="fw-bold">Reservasi / Antrean Dibatalkan</div>
                    ${reasonHtml}
                </div>
            </div>
        `;
    } else {
        const stepsHtml = (t.steps || []).map((step) => {
            const dotClass = step.is_current ? 'current' : (step.is_passed ? 'passed' : '');
            const labelClass = step.is_current ? 'text-warning' : (step.is_passed ? 'text-primary-hw' : 'text-muted');
            const iconClass = step.is_passed ? 'bi-check-lg' : step.icon;
            return `
                <div class="wf-timeline-step">
                    <div class="wf-timeline-dot ${dotClass}">
                        <i class="bi ${escapeHtml(iconClass)}"></i>
                    </div>
                    <span class="small fw-bold mt-2 ${labelClass}" style="font-size:.76rem;">
                        ${escapeHtml(step.label)}
                    </span>
                </div>
            `;
        }).join('');

        progressSection = `
            <div class="overflow-x-auto pb-2">
                <div class="wf-timeline">
                    <div class="wf-timeline-track" style="--wf-fill: ${Number(t.fill_pct || 0)}%;">
                        <div class="wf-timeline-fill ${t.is_paid ? 'is-done' : ''}" style="width: ${Number(t.fill_pct || 0)}%;"></div>
                    </div>
                    ${stepsHtml}
                </div>
            </div>
        `;
    }

    const addonsHtml = Array.isArray(t.addons) && t.addons.length > 0
        ? `<div class="small text-muted">Add-ons: ${escapeHtml(t.addons.join(', '))}</div>`
        : '';
    const invoiceHtml = t.invoice_number
        ? `<div class="small text-muted">No. Struk: <strong class="text-dark font-mono-wf">${escapeHtml(t.invoice_number)}</strong></div>`
        : '';
    const washerHtml = t.washer_name
        ? `<div class="small text-muted">Petugas: <strong class="text-dark">${escapeHtml(t.washer_name)}</strong></div>`
        : '';
    const notesHtml = t.notes
        ? `<div class="small text-muted fst-italic mt-1">Catatan: "${escapeHtml(t.notes)}"</div>`
        : '';

    const liveMetaHtml = t.is_final
        ? '<i class="bi bi-check-circle-fill text-success me-1"></i> Proses cucian &amp; pembayaran telah selesai.'
        : '<i class="bi bi-arrow-repeat text-success me-1"></i> Memantau progres otomatis setiap 6 detik...';

    container.innerHTML = `
        <div class="contact-card mt-4 p-3 p-sm-4 p-md-5">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 pb-3 mb-4 border-bottom">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="font-display fw-bold fs-3 font-mono-wf">${escapeHtml(t.plate_number)}</span>
                        ${priorityBadge}
                    </div>
                    <p class="text-muted small mb-0">${escapeHtml(t.vehicle_summary)}</p>
                </div>
                <div class="text-sm-end">${rightHeader}</div>
            </div>
            ${progressSection}
            <div class="row g-3 pt-3 mt-2 border-top">
                <div class="col-md-6">
                    <div class="p-3 rounded-4 bg-light border h-100">
                        <div class="text-uppercase fw-bold text-muted mb-1" style="font-size:.72rem;">Rincian Layanan</div>
                        <div class="fw-bold">${escapeHtml(t.service_name)}</div>
                        ${addonsHtml}
                        <div class="small fw-semibold text-primary-hw font-mono-wf mt-1">Estimasi: ±${Number(t.estimated_duration_minutes || 0)} Menit</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-4 bg-light border h-100">
                        <div class="text-uppercase fw-bold text-muted mb-1" style="font-size:.72rem;">Status &amp; Petugas</div>
                        <div class="mb-1 d-flex flex-wrap align-items-center gap-2">
                            <span>Status:</span>
                            <span class="${escapeHtml(t.status_badge_class)}">
                                <i class="bi ${escapeHtml(t.status_icon)}"></i>
                                ${escapeHtml(t.status_label)}
                            </span>
                        </div>
                        ${invoiceHtml}
                        ${washerHtml}
                        ${notesHtml}
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 mt-3 border-top">
                <span class="small text-muted" id="trackingLiveMeta">${liveMetaHtml}</span>
                <div class="d-flex flex-wrap align-items-center gap-2 wf-tracking-actions">
                    <button type="button" onclick="refreshTrackingNow()" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                        <i class="bi bi-arrow-clockwise me-1"></i> Refresh Status
                    </button>
                    <button type="button" onclick="resetTrackingSearch()" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold text-secondary">
                        <i class="bi bi-x-circle me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    `;

    startTrackingPollIfNeeded();
}

async function fetchTrackingStatus(rawQuery, options = { scroll: false, updateUrl: true }) {
    const q = String(rawQuery || '').trim();
    const clearBtn = document.getElementById('trackingClearBtn');
    if (clearBtn) clearBtn.classList.toggle('d-none', q === '');

    if (!q) {
        resetTrackingSearch();
        return;
    }

    activeTrackedQuery = q;

    if (options.updateUrl && window.history && window.history.replaceState) {
        const nextUrl = window.location.pathname + '?q=' + encodeURIComponent(q) + '#tracking-result';
        window.history.replaceState(null, '', nextUrl);
    }

    try {
        const res = await fetch(TRACKING_API_PATH + '?q=' + encodeURIComponent(q), {
            headers: { 'Accept': 'application/json' },
            cache: 'no-store'
        });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const data = await res.json();
        renderTrackingResult(data);
        if (options.scroll) {
            document.getElementById('tracking-result')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    } catch (e) {
        console.error('Gagal mengambil status tracking:', e);
    }
}

function refreshTrackingNow() {
    const input = document.getElementById('trackingQueryInput');
    const q = (input && input.value.trim()) || activeTrackedQuery;
    if (q) {
        fetchTrackingStatus(q, { scroll: false, updateUrl: false });
    }
}

function resetTrackingSearch() {
    stopTrackingPoll();
    activeTrackedQuery = '';
    activeTrackingIsFinal = true;
    const input = document.getElementById('trackingQueryInput');
    const clearBtn = document.getElementById('trackingClearBtn');
    const container = document.getElementById('trackingResultContainer');

    if (input) input.value = '';
    if (clearBtn) clearBtn.classList.add('d-none');
    if (container) container.innerHTML = '';

    if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', window.location.pathname + '#tracking-result');
    }

    document.getElementById('tracking-result')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

document.addEventListener('DOMContentLoaded', () => {
    updateEstimation();

    const trackingForm = document.getElementById('trackingForm');
    const trackingInput = document.getElementById('trackingQueryInput');
    const trackingClearBtn = document.getElementById('trackingClearBtn');

    if (trackingInput && trackingClearBtn) {
        trackingInput.addEventListener('input', () => {
            trackingClearBtn.classList.toggle('d-none', trackingInput.value.trim() === '');
        });
        trackingClearBtn.addEventListener('click', () => {
            resetTrackingSearch();
            trackingInput.focus();
        });
    }

    if (trackingForm && trackingInput) {
        trackingForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const q = trackingInput.value.trim();
            if (!q) return;
            fetchTrackingStatus(q, { scroll: true, updateUrl: true });
        });
    }

    startTrackingPollIfNeeded();
});
</script>
@endsection
