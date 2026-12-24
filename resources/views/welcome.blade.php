<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Safaat Marka Group — Kelompok usaha terkemuka yang menaungi penyaluran dan jasa transportasi Bahan Bakar Minyak (BBM). Induk dari PT. Safaat Kirana Kaltim dan PT. Marka Berkah Abadi.">
    <meta name="theme-color" content="#0a0d24">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Safaat Marka Group — Powering Progress, Delivering Trust">
    <meta property="og:description" content="Kelompok usaha penyaluran dan jasa transportasi BBM resmi bermitra dengan PT Pertamina dan PT Elnusa Petrofin.">
    <meta property="og:image" content="{{ asset('images/group/logo.png') }}">

    <title>Safaat Marka Group — Powering Progress, Delivering Trust</title>

    <link rel="icon" type="image/png" href="{{ asset('images/group/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/group/favicon.png') }}">

    <!-- Local Bootstrap & Custom Styles (No CDN) -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing-group.css') }}">

    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="landing-page">

    <!-- Header & Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark landing-nav sticky-top" aria-label="Navigasi Utama">
        <div class="container">
            <a class="navbar-brand" href="#beranda" aria-label="Safaat Marka Group">
                <span class="brand-chip">
                    <img src="{{ asset('images/group/logo.png') }}" alt="Logo Safaat Marka Group" width="38" height="38">
                </span>
                <span class="brand-text-block">
                    <span class="brand-title">SAFAAT MARKA</span>
                    <span class="brand-subtitle">GROUP</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="landingNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang Kami</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#perusahaan" id="perusahaanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Perusahaan Kami
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="perusahaanDropdown">
                            <li><a class="dropdown-item" href="#perusahaan">Ikhtisar Perusahaan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('skk') }}">
                                    <span>PT. Safaat Kirana Kaltim</span>
                                    <span class="badge bg-primary text-white ms-2" style="font-size: 0.65rem;">SKK</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('mba') }}">
                                    <span>PT. Marka Berkah Abadi</span>
                                    <span class="badge bg-danger text-white ms-2" style="font-size: 0.65rem;">MBA</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 1. BERANDA (Hero Section) -->
    <section id="beranda" class="landing-hero">

        <!-- Hero logo -->
        <div class="hero-brand">
            <img class="hero-logo" src="{{ asset('images/group/logo-on-hero.png') }}" alt="Logo Safaat Marka Group" width="1265" height="1243" fetchpriority="high">
            <p class="hero-brand-text">SAFAAT MARKA GROUP</p>
            <span class="hero-brand-tagline">POWERING PROGRESS, DELIVERING TRUST</span>
            <p class="hero-brand-subtagline">Connecting Energy, Moving Industries</p>
        </div>

        <!-- Bouncing scroll-down button -->
        <a class="hero-scroll-btn reveal" href="#tentang" aria-label="Scroll ke bagian berikutnya">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
        </a>
    </section>

    <!-- 2. TENTANG KAMI -->
    <section id="tentang" class="landing-section bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9 reveal">
                    <p class="landing-eyebrow text-center">Tentang Kami</p>
                    <h2 class="display-6 fw-bold mb-3 text-center">Tentang Safaat Marka Group</h2>
                    <div class="brand-divider brand-divider-center mb-4"></div>

                    <div class="about-content-box">
                        <p class="lead text-dark mb-4" style="line-height: 1.8;">
                            <strong>Safaat Marka Group</strong> merupakan kelompok usaha yang menaungi perusahaan-perusahaan yang bergerak di sektor energi, khususnya dalam bidang penyaluran dan jasa transportasi Bahan Bakar Minyak (BBM).
                        </p>

                        <p class="text-secondary fs-6 mb-4" style="line-height: 1.8;">
                            Dengan mengedepankan profesionalisme, keandalan operasional, keselamatan, dan kepercayaan pelanggan, Safaat Marka Group berkomitmen untuk menghadirkan layanan yang mendukung kebutuhan energi bagi berbagai sektor industri dan masyarakat.
                        </p>

                        <div class="row g-4 mt-2">
                            <div class="col-md-6">
                                <div class="about-point-card">
                                    <div class="about-point-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="h6 fw-bold mb-1">Rantai Pasok Terpadu</h4>
                                        <p class="text-secondary small mb-0">Menyinergikan agen penyalur resmi dan transportir BBM berstandar migas.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="about-point-card">
                                    <div class="about-point-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="h6 fw-bold mb-1">Keselamatan &amp; Kepatuhan</h4>
                                        <p class="text-secondary small mb-0">Memenuhi regulasi Fuel Terminal Pertamina, sertifikasi SIMFIT, dan standar HSE.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. PERUSAHAAN KAMI -->
    <section id="perusahaan" class="landing-section bg-brand-gradient text-white">
        <div class="container">
            <div class="text-center section-head mb-5 reveal">
                <p class="landing-badge mb-2">Unit Bisnis Kami</p>
                <h2 class="display-6 fw-bold mb-3 text-white">Perusahaan Kami</h2>
                <div class="brand-divider brand-divider-center mb-3"></div>
                <p class="fs-6" style="color: rgba(255, 255, 255, 0.88);">
                    Melalui dua perusahaan utama, yaitu <strong class="text-white">PT Safaat Kirana Kaltim</strong> dan <strong class="text-white">PT Marka Berkah Abadi</strong>, Safaat Marka Group menghadirkan layanan yang saling melengkapi dalam rantai distribusi dan transportasi BBM.
                </p>
            </div>

            <div class="row g-4 align-items-stretch">
                <!-- Card 1: PT. Safaat Kirana Kaltim (SKK) -->
                <div class="col-lg-6 reveal reveal-left">
                    <div class="subsidiary-card card-skk">
                        <div class="subsidiary-header">
                            <img src="{{ asset('images/group/logo-skk.png') }}" alt="Logo PT Safaat Kirana Kaltim" class="subsidiary-header-logo" width="180" height="34">
                            <span class="subsidiary-badge">Agen Resmi Pertamina</span>
                        </div>

                        <div class="subsidiary-media">
                            <img src="{{ asset('images/group/skk-hero-armada.png') }}" alt="Armada PT Safaat Kirana Kaltim" width="1672" height="941" loading="lazy">
                            <span class="subsidiary-media-tag">Penyalur &amp; Transportir BBM</span>
                        </div>

                        <div class="subsidiary-body">
                            <p class="subsidiary-desc">
                                <strong>PT Safaat Kirana Kaltim (SKK)</strong> merupakan agen resmi penyalur PT Elnusa Petrofin (PT Pertamina) serta transportir resmi PT Pertamina, yang bergerak di bidang penyaluran dan transportasi BBM Non Subsidi.
                            </p>

                            <ul class="subsidiary-checklist">
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Penyaluran BBM Non Subsidi</span>
                                </li>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Jasa transportasi &amp; pengangkutan BBM</span>
                                </li>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Pelayanan untuk sektor industri, pertambangan, dan pelayaran</span>
                                </li>
                            </ul>

                            <div class="subsidiary-actions">
                                <a href="{{ route('skk') }}" class="btn btn-subsidiary-skk w-100 d-flex align-items-center justify-content-center gap-2">
                                    <span>Profil PT Safaat Kirana Kaltim</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: PT. Marka Berkah Abadi (MBA) -->
                <div class="col-lg-6 reveal reveal-right" style="--reveal-delay: 0.12s">
                    <div class="subsidiary-card card-mba">
                        <div class="subsidiary-header">
                            <img src="{{ asset('images/group/logo-mba.png') }}" alt="Logo PT Marka Berkah Abadi" class="subsidiary-header-logo" width="180" height="36">
                            <span class="subsidiary-badge">Jasa Layanan Transportir BBM</span>
                        </div>

                        <div class="subsidiary-media">
                            <img src="{{ asset('images/group/mba-hero-armada.png') }}" alt="Armada PT Marka Berkah Abadi" width="1672" height="941" loading="lazy">
                            <span class="subsidiary-media-tag">Transportir Resmi BBM</span>
                        </div>

                        <div class="subsidiary-body">
                            <p class="subsidiary-desc">
                                <strong>PT Marka Berkah Abadi (MBA)</strong> merupakan perusahaan yang berfokus pada jasa layanan transportasi dan pengangkutan BBM, khususnya untuk kebutuhan operasional sektor industri.
                            </p>

                            <ul class="subsidiary-checklist">
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Jasa transportir BBM</span>
                                </li>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Pengangkutan BBM Non Subsidi</span>
                                </li>
                                <li>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Layanan distribusi &amp; pengiriman BBM untuk kebutuhan pelanggan industri</span>
                                </li>
                            </ul>

                            <div class="subsidiary-actions">
                                <a href="{{ route('mba') }}" class="btn btn-subsidiary-mba w-100 d-flex align-items-center justify-content-center gap-2">
                                    <span>Profil PT Marka Berkah Abadi</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. KONTAK -->
    <section id="kontak" class="landing-section">
        <div class="container">
            <div class="text-center section-head mb-5 reveal">
                <p class="landing-eyebrow">Kontak</p>
                <h2 class="display-6 fw-bold mb-3">Hubungi Kami</h2>
                <div class="brand-divider brand-divider-center mb-4"></div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 reveal" style="--reveal-delay: 0s">
                    <div class="contact-card">
                        <span class="contact-icon mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </span>
                        <h3>Kantor</h3>
                        <p class="mb-0 text-dark fw-medium" style="font-size: 1rem; line-height: 1.6;">Jl. Kancil, Kel. Tenilo, Kec. Kota Barat, Kota Gorontalo</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="landing-footer">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-lg-5">
                    <div class="footer-brand">
                        <span class="brand-chip">
                            <img src="{{ asset('images/group/logo.png') }}" alt="Logo Safaat Marka Group" width="36" height="36">
                        </span>
                        <span class="brand-text-block">
                            <span class="brand-title">SAFAAT MARKA</span>
                            <span class="brand-subtitle">GROUP</span>
                        </span>
                    </div>
                    <p class="footer-desc">
                        Kelompok usaha terpercaya di sektor energi, penyaluran, dan jasa transportasi Bahan Bakar Minyak (BBM).
                    </p>
                    <p class="small text-white-50 mb-0">
                        Mitra Agen Resmi PT. Elnusa Petrofin &middot; Transportir Resmi PT. Pertamina
                    </p>
                </div>

                <div class="col-6 col-lg-3">
                    <h4 class="footer-heading">Navigasi</h4>
                    <ul class="footer-links-list">
                        <li><a href="#beranda">Beranda</a></li>
                        <li><a href="#tentang">Tentang Kami</a></li>
                        <li><a href="#perusahaan">Perusahaan Kami</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-4">
                    <h4 class="footer-heading">Perusahaan Kami</h4>
                    <ul class="footer-links-list">
                        <li>
                            <a href="{{ route('skk') }}" class="d-inline-flex align-items-center gap-1">
                                <span>PT. Safaat Kirana Kaltim (SKK)</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('mba') }}" class="d-inline-flex align-items-center gap-1">
                                <span>PT. Marka Berkah Abadi (MBA)</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </li>
                    </ul>
                    <div class="mt-3 text-white-50 small">
                        Gorontalo, Indonesia
                    </div>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                <div>
                    &copy; {{ date('Y') }} Safaat Marka Group. Seluruh hak cipta dilindungi.
                </div>
                <div>
                    Penyalur &amp; Jasa Transportasi BBM Non Subsidi
                </div>
            </div>
        </div>
    </footer>

    <!-- Local Bootstrap JS & Landing Script -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/landing-group.js') }}"></script>
</body>
</html>
