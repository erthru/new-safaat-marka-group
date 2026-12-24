<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="PT. Marka Berkah Abadi — Transportir Resmi PT. Pertamina Patra Niaga. Jasa Angkutan Bahan Bakar Minyak (BBM) di Gorontalo.">

        <title>PT. Marka Berkah Abadi — Transportir Resmi PT. Pertamina Patra Niaga</title>

        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('css/landing-mba.css') }}" rel="stylesheet">
        <script>document.documentElement.classList.add('js');</script>
        <script src="{{ asset('js/jquery.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    </head>
    <body class="landing-page">

        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg navbar-dark landing-nav sticky-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="#beranda">
                    <span class="bg-white rounded-3 p-1 d-inline-flex">
                        <img src="{{ asset('images/mba/logo-raw-no-text.png') }}" alt="Marka Berkah Abadi" style="width: 32px; height: 32px;">
                    </span>
                    <span>PT. Marka Berkah Abadi</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Buka menu navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="landingNav">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                        <li class="nav-item"><a class="nav-link" href="#visi-misi">Visi &amp; Misi</a></li>
                        <li class="nav-item"><a class="nav-link" href="#perizinan">Perizinan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#armada">Armada</a></li>
                        <li class="nav-item"><a class="nav-link" href="#klien">Klien</a></li>
                        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Hero --}}
        <section id="beranda" class="landing-hero text-white">
            <div class="container landing-section">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 reveal">
                        <span class="landing-badge mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                            Transportir Resmi PT. Pertamina Patra Niaga
                        </span>
                        <h1 class="display-4 fw-bold mb-3">PT. Marka Berkah Abadi</h1>
                        <div class="brand-divider mb-3"></div>
                        <p class="lead text-white-50 mb-4" style="max-width: 34rem;">
                            Jasa Angkutan Bahan Bakar Minyak (BBM) dengan armada darat truck tangki dan sumber daya manusia yang profesional.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-warning btn-lg px-4" href="#kontak">Hubungi Kami</a>
                            <a class="btn btn-outline-light btn-lg px-4" href="#tentang">Tentang Kami</a>
                        </div>
                    </div>
                    <div class="col-lg-6 reveal reveal-scale" style="--reveal-delay: .15s">
                        <div class="bg-white rounded-4 p-2 shadow-lg">
                            <img src="{{ asset('images/mba/hero-armada.png') }}" alt="Armada truck tangki PT. Marka Berkah Abadi" class="img-fluid rounded-3 w-100 d-block">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tentang Kami --}}
        <section id="tentang" class="landing-section bg-white">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 reveal reveal-left">
                        <div class="bg-body rounded-4 p-2 shadow-sm">
                            <img src="{{ asset('images/mba/armada-tangki-2.png') }}" alt="Operasional armada PT. Marka Berkah Abadi" class="img-fluid rounded-3 w-100 d-block">
                        </div>
                        <div class="card mt-3">
                            <div class="card-body d-flex align-items-center gap-3">
                                <img src="{{ asset('images/mba/pertamina-patra-niaga.jpg') }}" alt="PT. Pertamina Patra Niaga" class="rounded-2" style="max-height: 56px; width: auto;">
                                <p class="mb-0 small text-muted">
                                    Transportir resmi PT. Pertamina Patra Niaga dengan dukungan penuh untuk pelayanan kepada pelanggan.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 reveal reveal-right">
                        <p class="landing-eyebrow mb-2">Profil Perusahaan</p>
                        <h2 class="landing-title display-6 mb-3">Tentang Kami</h2>
                        <div class="brand-divider mb-4"></div>
                        <p class="text-muted mb-3">
                            Pertama &ndash; tama izinkan kami, PT. Marka Berkah Abadi, mengucapkan terima kasih atas kesempatan yang telah diberikan untuk memperkenalkan perusahaan kami. Untuk mengetahui lebih lanjut dan detail mengenai PT. Marka Berkah Abadi, kami akan dengan senang hati untuk mempresentasikannya.
                        </p>
                        <p class="text-muted mb-0">
                            PT. Marka Berkah Abadi adalah perusahaan yang bergerak di bidang Pengangkutan Bahan Bakar Minyak (BBM). PT. Marka Berkah Abadi merupakan Transportir Resmi PT. Pertamina Patra Niaga, di mana dengan menjadi Transportir tersebut maka dukungan penuh diberikan untuk pengembangan PT. Marka Berkah Abadi dalam pelayanan kepada Pelanggan (Customer). Dengan dukungan Armada Darat (Truck Tangki) dan tentunya sumber daya manusia yang profesional di bidangnya, merupakan alasan terbaik dari kami untuk dapat memberikan pelayanan terbaik dan memuaskan bagi Pelanggan kami dan atau Pengguna Jasa kami.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Visi & Misi --}}
        <section id="visi-misi" class="landing-section bg-brand-gradient text-white">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <p class="landing-badge mb-2">Arah &amp; Tujuan</p>
                    <h2 class="display-6 fw-bold mb-2">Visi &amp; Misi</h2>
                    <div class="brand-divider mx-auto"></div>
                </div>
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-10 col-xl-9 reveal">
                        <div class="landing-visi-card text-center">
                            <span class="landing-visi-icon mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/></svg>
                            </span>
                            <h3 class="landing-visi-label mb-3">Visi</h3>
                            <p class="landing-visi-quote mb-0">
                                &ldquo;Menjadi perusahaan transportir BBM industri yang profesional, terpercaya, aman, dan berdaya saing, dengan mengutamakan keselamatan, ketepatan waktu, serta kepuasan pelanggan.&rdquo;
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-10 col-xl-9 reveal" style="--reveal-delay: .15s">
                        <div class="landing-misi-card">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <span class="landing-visi-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                </span>
                                <h3 class="landing-visi-label mb-0">Misi</h3>
                            </div>
                            <ol class="landing-misi-list mb-0">
                                <li>Menyediakan layanan transportasi BBM industri yang aman, andal, dan tepat waktu sesuai kebutuhan pelanggan.</li>
                                <li>Mengutamakan keselamatan kerja dan keselamatan transportasi dalam setiap kegiatan operasional.</li>
                                <li>Menjalankan kegiatan usaha secara profesional, transparan, dan sesuai dengan peraturan perundang-undangan yang berlaku.</li>
                                <li>Menjaga kualitas pelayanan dan keandalan armada melalui perawatan kendaraan secara berkala dan penerapan standar operasional yang baik.</li>
                                <li>Membangun sumber daya manusia yang kompeten, disiplin, dan berintegritas melalui pelatihan dan pengembangan berkelanjutan.</li>
                                <li>Membangun hubungan jangka panjang dengan pelanggan dan mitra usaha berdasarkan kepercayaan, profesionalisme, dan pelayanan terbaik.</li>
                                <li>Menerapkan prinsip efisiensi dan kepedulian terhadap lingkungan dalam setiap kegiatan operasional perusahaan.</li>
                                <li>Mengembangkan perusahaan secara berkelanjutan untuk memberikan manfaat bagi pelanggan, karyawan, mitra usaha, dan masyarakat.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Perizinan --}}
        <section id="perizinan" class="landing-section bg-white">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <p class="landing-eyebrow mb-2">Legalitas &amp; Izin Usaha</p>
                    <h2 class="landing-title display-6 mb-2">Perizinan</h2>
                    <div class="brand-divider mx-auto mb-3"></div>
                    <p class="text-muted mx-auto mb-0" style="max-width: 40rem;">
                        Dokumen legalitas dan perizinan PT. Marka Berkah Abadi sebagai transportir resmi Bahan Bakar Minyak.
                    </p>
                </div>

                @php
                    $perizinan = [
                        ['file' => 'akta-perusahaan.jpg', 'tag' => 'Akta', 'title' => 'Akta Pendirian Perusahaan'],
                        ['file' => 'perpajakan.jpg', 'tag' => 'Perpajakan', 'title' => 'NPWP & Surat Keterangan Terdaftar'],
                        ['file' => 'nib.jpg', 'tag' => 'NIB', 'title' => 'Nomor Induk Berusaha'],
                        ['file' => 'nib-lampiran.jpg', 'tag' => 'NIB', 'title' => 'Lampiran NIB'],
                        ['file' => 'izin-angkutan-barang-khusus.jpg', 'tag' => 'B3', 'title' => 'Izin Angkutan Barang Khusus'],
                        ['file' => 'izin-angkutan-barang-khusus-lampiran.jpg', 'tag' => 'B3', 'title' => 'Lampiran Izin Angkutan Barang Khusus'],
                        ['file' => 'sertifikat-standar-angkutan-barang-khusus.jpg', 'tag' => 'B3', 'title' => 'Sertifikat Standar Angkutan Barang Khusus'],
                        ['file' => 'izin-usaha-migas.jpg', 'tag' => 'Migas', 'title' => 'Izin Usaha Pengangkutan Migas'],
                        ['file' => 'simfit.jpg', 'tag' => 'SIMFIT', 'title' => 'Surat Izin Masuk Fuel Terminal'],
                    ];
                @endphp

                <div class="row g-4 justify-content-center">
                    @foreach ($perizinan as $index => $doc)
                        @php($path = 'images/mba/perizinan/'.$doc['file'])

                        @continue(! file_exists(public_path($path)))

                        <div class="col-6 col-lg-4 col-xl-3 reveal" style="--reveal-delay: {{ ($index % 4) * 0.08 }}s">
                            <button type="button" class="perizinan-card" data-perizinan-src="{{ asset($path) }}" data-perizinan-title="{{ $doc['title'] }}" aria-label="Lihat {{ $doc['title'] }}">
                                <span class="perizinan-thumb">
                                    <img src="{{ asset($path) }}" alt="{{ $doc['title'] }} PT. Marka Berkah Abadi" loading="lazy">
                                    <span class="perizinan-zoom" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
                                    </span>
                                </span>
                                <span class="perizinan-body">
                                    <span class="perizinan-tag">{{ $doc['tag'] }}</span>
                                    <span class="perizinan-title">{{ $doc['title'] }}</span>
                                </span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Layanan & Jaminan --}}
        <section id="layanan" class="landing-section">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <p class="landing-eyebrow mb-2">Layanan Kami</p>
                    <h2 class="landing-title display-6 mb-2">Jasa Angkutan Bahan Bakar Minyak</h2>
                    <div class="brand-divider mx-auto mb-3"></div>
                    <p class="text-muted mx-auto mb-0" style="max-width: 40rem;">
                        Pelayanan pengangkutan Bahan Bakar Minyak dengan tiga jaminan utama bagi setiap pelanggan dan pengguna jasa kami.
                    </p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4 reveal">
                        <div class="card h-100 text-center">
                            <div class="card-body p-4">
                                <span class="guarantee-icon mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                </span>
                                <h3 class="h5 fw-bold mb-2">Jaminan Keamanan Suplai</h3>
                                <p class="text-muted mb-0">Menjamin keamanan dan kelancaran suplai Bahan Bakar Minyak sampai ke tangan pelanggan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 reveal">
                        <div class="card h-100 text-center">
                            <div class="card-body p-4">
                                <span class="guarantee-icon bg-yellow mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.5-4.8 2.5.9-5.4L4.2 7.7l5.4-.8L12 2z"/></svg>
                                </span>
                                <h3 class="h5 fw-bold mb-2">Jaminan Kualitas</h3>
                                <p class="text-muted mb-0">Kualitas Bahan Bakar Minyak sesuai dengan standart dan spesifikasi PT. Pertamina.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 reveal">
                        <div class="card h-100 text-center">
                            <div class="card-body p-4">
                                <span class="guarantee-icon mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1z"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M12 11v4"/><path d="M10 13h4"/></svg>
                                </span>
                                <h3 class="h5 fw-bold mb-2">Jaminan Kuantitas</h3>
                                <p class="text-muted mb-0">Menjamin kuantitas atau volume pengiriman sesuai dengan jumlah yang dipesan pelanggan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Armada --}}
        <section id="armada" class="landing-section bg-white">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <p class="landing-eyebrow mb-2">Armada Darat</p>
                    <h2 class="landing-title display-6 mb-2">Mobil Tangki</h2>
                    <div class="brand-divider mx-auto mb-3"></div>
                    <p class="text-muted mx-auto mb-0" style="max-width: 40rem;">
                        Didukung armada darat berupa truck tangki yang siap melayani pengangkutan Bahan Bakar Minyak.
                    </p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 reveal reveal-left">
                        <div class="bg-body rounded-4 p-2 shadow-sm">
                            <img src="{{ asset('images/mba/armada-tangki-1.png') }}" alt="Armada mobil tangki 1" class="img-fluid rounded-3 fleet-photo d-block">
                        </div>
                    </div>
                    <div class="col-md-6 reveal reveal-right">
                        <div class="bg-body rounded-4 p-2 shadow-sm">
                            <img src="{{ asset('images/mba/armada-tangki-2.png') }}" alt="Armada mobil tangki 2" class="img-fluid rounded-3 fleet-photo d-block">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Klien --}}
        <section id="klien" class="landing-section">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <p class="landing-eyebrow mb-2">Klien &amp; Mitra Kerja</p>
                    <h2 class="landing-title display-6 mb-2">Dipercaya Oleh</h2>
                    <div class="brand-divider mx-auto"></div>
                </div>
                <div class="row g-3 justify-content-center">
                    <div class="col-6 col-md-4 col-xl-3 reveal"><div class="client-card">PT. Safaat Kirana Kaltim</div></div>
                    <div class="col-6 col-md-4 col-xl-3 reveal"><div class="client-card">Basarnas Gorontalo</div></div>
                    <div class="col-6 col-md-4 col-xl-3 reveal"><div class="client-card">PT. ASDP Indonesia Ferry</div></div>
                    <div class="col-6 col-md-4 col-xl-3 reveal"><div class="client-card">PT. JUNAMA INTI KARMA</div></div>
                    <div class="col-6 col-md-4 col-xl-3 reveal"><div class="client-card">PT. ILYAS JAYA NUSANTARA</div></div>
                    <div class="col-6 col-md-4 col-xl-3 reveal"><div class="client-card">PT. Tjakrindo Mas</div></div>
                    <div class="col-6 col-md-4 col-xl-3 reveal"><div class="client-card">PT. META INDAH MANDIRI</div></div>
                    <div class="col-6 col-md-4 col-xl-3 reveal"><div class="client-card">PT. Rizky Energi Abadi</div></div>
                </div>
            </div>
        </section>

        {{-- Kontak --}}
        <section id="kontak" class="landing-section bg-brand-gradient text-white">
            <div class="container">
                <div class="text-center mb-5 reveal">
                    <p class="landing-badge mb-2">Hubungi Kami</p>
                    <h2 class="display-6 fw-bold mb-2">&ldquo;Kepuasan Anda Adalah Semangat Kami&rdquo;</h2>
                    <div class="brand-divider mx-auto"></div>
                </div>
                <div class="row g-4 mb-4">
                    <div class="col-md-4 reveal">
                        <div class="contact-card text-center">
                            <span class="contact-icon mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/></svg>
                            </span>
                            <h3 class="h6 fw-bold mb-1">Telepon / WhatsApp</h3>
                            <a href="https://wa.me/6285256905599" target="_blank" rel="noopener noreferrer">0852-5690-5599</a>
                        </div>
                    </div>
                    <div class="col-md-4 reveal">
                        <div class="contact-card text-center">
                            <span class="contact-icon mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg>
                            </span>
                            <h3 class="h6 fw-bold mb-1">E-mail</h3>
                            <a href="mailto:official@markaberkahabadi.com">official@markaberkahabadi.com</a>
                        </div>
                    </div>
                    <div class="col-md-4 reveal">
                        <div class="contact-card text-center">
                            <span class="contact-icon mb-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <h3 class="h6 fw-bold mb-1">Kantor</h3>
                            <p class="mb-0 small">Jl. Sarini Abdullah Kel. Limba U II Kec. Kota Selatan Kota Gorontalo</p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8 reveal reveal-scale">
                        <div class="bg-white rounded-4 p-2 shadow-lg">
                            <img src="{{ asset('images/mba/kantor-cabang.png') }}" alt="Branch office PT. Marka Berkah Abadi" class="img-fluid rounded-3 w-100 d-block">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Perizinan modal --}}
        <div class="modal fade" id="perizinanModal" tabindex="-1" aria-labelledby="perizinanModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title h6 mb-0" id="perizinanModalLabel">Perizinan</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-2 bg-body">
                        <img src="" alt="" id="perizinanModalImage" class="perizinan-modal-img rounded-2 d-block mx-auto">
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <footer class="bg-dark py-4">
            <div class="container">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 text-center text-md-start">
                    <div class="d-flex align-items-center gap-2 text-white">
                        <span class="bg-white rounded-2 p-1 d-inline-flex">
                            <img src="{{ asset('images/mba/logo-raw-no-text.png') }}" alt="Marka Berkah Abadi" style="width: 24px; height: 24px;">
                        </span>
                        <span class="fw-semibold small">PT. Marka Berkah Abadi</span>
                    </div>
                    <p class="small text-white-50 mb-0">&copy; {{ date('Y') }} PT. Marka Berkah Abadi. Hak cipta dilindungi.</p>
                </div>
            </div>
        </footer>

        <script>
            (function () {
                var nav = document.querySelector('.landing-nav');
                var collapse = document.getElementById('landingNav');
                function sync() {
                    var menuOpen = collapse.classList.contains('show');
                    nav.classList.toggle('is-top', window.scrollY < 40 && !menuOpen);
                }
                sync();
                window.addEventListener('scroll', sync, { passive: true });
                collapse.addEventListener('shown.bs.collapse', sync);
                collapse.addEventListener('hidden.bs.collapse', sync);
            })();

            (function () {
                var els = document.querySelectorAll('.reveal');
                if (!('IntersectionObserver' in window)) {
                    els.forEach(function (el) { el.classList.add('is-visible'); });
                    return;
                }
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
                els.forEach(function (el) { io.observe(el); });
            })();

            (function () {
                var modalEl = document.getElementById('perizinanModal');
                if (!modalEl) { return; }
                var modal = new bootstrap.Modal(modalEl);
                var image = document.getElementById('perizinanModalImage');
                var title = document.getElementById('perizinanModalLabel');
                document.querySelectorAll('[data-perizinan-src]').forEach(function (card) {
                    card.addEventListener('click', function () {
                        image.src = card.getAttribute('data-perizinan-src');
                        image.alt = card.getAttribute('data-perizinan-title') || 'Dokumen perizinan';
                        title.textContent = card.getAttribute('data-perizinan-title') || 'Perizinan';
                        modal.show();
                    });
                });
            })();
        </script>

    </body>
</html>
