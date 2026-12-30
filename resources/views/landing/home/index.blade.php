<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Landing - {{ settings('app_name') }}</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link rel="icon" type="image/png" sizes="16x16" href="{{ $provider_share_favicon }}">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/landing/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/landing/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/landing/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/landing/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/landing/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <link href="{{ route('css.dynamic-theme') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('assets/landing/css/main.css') }}" rel="stylesheet">

</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="{{ $provider_share_na_light }}" alt="Logo Aplikasi" width="140">
        {{-- <h1 class="sitename">iLanding</h1> --}}
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Home</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#features">Fitur Unggulan</a></li>
          <li><a href="#contact">Hubungi Kami</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="{{ route('auth.login.show') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
              <div class="company-badge mb-4">
                <i class="bi bi-google-play"></i>
                {{ settings('app_name') }}
              </div>

              <h1 class="mb-4">
                Selamat Datang, <br>
                di Layanan<br>
                <span class="accent-text">{{ settings('app_name') }}</span>
              </h1>

              <p class="mb-4 mb-md-5">{{ settings('hero_dekripsi') }}</p>

              <div class="hero-buttons">
                <a href="#about" class="btn btn-primary me-0 me-sm-2 mx-1"><i class="bi bi-box-arrow-in-right"></i> Mulai</a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-image" data-aos="zoom-out" data-aos-delay="300">
              <img src="{{ $provider_landing_hero }}" alt="Hero Image" class="img-fluid">
            </div>
          </div>
        </div>

        <div class="row stats-row gy-4 mt-5" data-aos="fade-up" data-aos-delay="500">
          <span class="text-center fw-bold font-monospace">Tahun Anggaran : {{ $tahun->tahun ?? '-' }}</span>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="bi bi-journal-richtext"></i>
              </div>
              <div class="stat-content">
                <h4>{{ $total_paket->total_paket }}</h4>
                <p class="mb-0">Paket Pekerjaan</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon-success">
                <i class="bi bi-journal-richtext"></i>
              </div>
              <div class="stat-content">
                <h4>{{ $total_paket->total_paket_selesai }}</h4>
                <p class="mb-0">Paket Selesai</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon-warning">
                <i class="bi bi-journal-richtext"></i>
              </div>
              <div class="stat-content">
                <h4>{{ $total_paket->total_paket_proses }}</h4>
                <p class="mb-0">Paket Dalam Proses</p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="stat-item">
              <div class="stat-icon-purple">
                <i class="bi bi-people"></i>
              </div>
              <div class="stat-content">
                <h4>{{ $total_pengguna }}</h4>
                <p class="mb-0">Pengguna</p>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 align-items-center justify-content-between">

          <div class="col-xl-5" data-aos="fade-up" data-aos-delay="200">
            <span class="about-meta">Tentang {{ settings('app_name') }}</span>
            <h2 class="about-title">{{ settings('nama_aplikasi') }}</h2>
            <p class="about-description">{!! settings('tentang_deskripsi_p1') !!}</p>
            <p class="about-description">{!! settings('tentang_deskripsi_p2') !!}</p>
            <p class="about-description">{!! settings('tentang_deskripsi_p3') !!}</p>

            <div class="info-wrapper">
              <div class="row gy-4">
                <div class="col-lg-6">
                  <div class="contact-info d-flex align-items-center gap-2">
                    <i class="bi bi-telephone-fill"></i>
                    <div>
                      <p class="contact-label">Telepon</p>
                      <p class="contact-number">{{ settings('kontak_telepon') }}</p>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="contact-info d-flex align-items-center gap-2">
                    <i class="bi bi-whatsapp"></i>
                    <div>
                      <p class="contact-label">Whatsapp</p>
                      <p class="contact-number">{{ settings('kontak_whatsapp') }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-6" data-aos="fade-up" data-aos-delay="300">
            <div class="image-wrapper">
              <div class="images position-relative" data-aos="zoom-out" data-aos-delay="400">
                <img src="{{ $provider_landing_about }}" alt="Business Meeting" class="img-fluid main-image rounded-4">
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Features Section -->
    <section id="features" class="services section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Fitur Unggulan</h2>
            <p>{{ settings('app_name') }} menawarkan fitur canggih seperti monitoring, pelaporan terintegrasi, dan analisis data pembangunan dalam satu platform untuk efisiensi dan transparansi maksimal.</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-4">

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <h3>Pengelolaan Data Anggaran</h3>
                    <p>Mengelola data anggaran pembangunan secara terpusat, akurat, dan terstruktur untuk memudahkan perencanaan dan pelaporan.</p>
                </div>
                </div>
            </div><!-- End Service Card -->

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <i class="bi bi-bar-chart-line"></i>
                </div>
                <div>
                    <h3>Realisasi Keuangan dan Fisik</h3>
                    <p>Memantau progres keuangan dan fisik pembangunan secara real-time untuk memastikan target tercapai sesuai rencana.</p>
                </div>
                </div>
            </div><!-- End Service Card -->

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <i class="bi bi-trophy"></i>
                </div>
                <div>
                    <h3>Peringkat Capaian Realisasi</h3>
                    <p>Menampilkan peringkat capaian realisasi tiap sektor pembangunan sebagai bahan evaluasi dan peningkatan kinerja.</p>
                </div>
                </div>
            </div><!-- End Service Card -->

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <h3>Executive Summary</h3>
                    <p>Menyediakan ringkasan eksekutif yang informatif dan akurat untuk mendukung pengambilan keputusan secara cepat.</p>
                </div>
                </div>
            </div><!-- End Service Card -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <i class="bi bi-link-45deg"></i>
                </div>
                <div>
                    <h3>Terhubung dengan SIPD</h3>
                    <p>Terintegrasi dengan Sistem Informasi Pembangunan Daerah (SIPD) untuk sinkronisasi data pembangunan yang terpadu.</p>
                </div>
                </div>
            </div><!-- End Service Card -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <div>
                    <h3>Terhubung dengan SIRUP LKPP dan SPSE</h3>
                    <p>Terkoneksi dengan SIRUP LKPP dan SPSE untuk memudahkan proses pengadaan barang/jasa secara transparan dan efisien.</p>
                </div>
                </div>
            </div><!-- End Service Card -->

            </div>

        </div>

    </section><!-- /Features Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Hubungi Kami</h2>
        <p>Tim {{ settings('app_name') }} siap membantu Anda! Jika ada pertanyaan, kendala, atau masukan terkait aplikasi, silakan hubungi kami melalui kontak di bawah ini. Layanan cepat, ramah, dan solutif untuk Anda!</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4 g-lg-5">
          <div class="col-lg-5">
            <div class="info-box" data-aos="fade-up" data-aos-delay="200">
              <h3>Informasi Kontak</h3>

              <div class="info-item" data-aos="fade-up" data-aos-delay="300">
                <div class="icon-box">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div class="content">
                  <h4>Alamat</h4>
                  <p>{{ settings('kontak_alamat') }}</p>
                </div>
              </div>

              <div class="info-item" data-aos="fade-up" data-aos-delay="400">
                <div class="icon-box">
                  <i class="bi bi-telephone"></i>
                </div>
                <div class="content">
                  <h4>Telepon / Whatsapp</h4>
                  <p>{{ settings('kontak_telepon') }}</p>
                  <p>{{ settings('kontak_whatsapp') }}</p>
                </div>
              </div>

              <div class="info-item" data-aos="fade-up" data-aos-delay="500">
                <div class="icon-box">
                  <i class="bi bi-envelope"></i>
                </div>
                <div class="content">
                  <h4>Email</h4>
                  <p>{{ settings('kontak_email_1') }}</p>
                  <p>{{ settings('kontak_email_2') }}</p>
                </div>
              </div>
              <div class="info-item" data-aos="fade-up" data-aos-delay="500">
                <div class="icon-box">
                    <i class="bi bi-clock"></i>
                </div>
                <div class="content">
                  <h4>Jam Kerja</h4>
                  <p>{{ settings('kontak_hari_kerja') }}</p>
                  <p>{{ settings('kontak_jam_kerja') }}</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="contact-form" data-aos="fade-up" data-aos-delay="300">
              <h3>Peta</h3>
              {!! settings('kontak_iframe_lokasi') !!}
            </div>
          </div>

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-6 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <img src="{{ $provider_share_na_light }}" alt="Logo Aplikasi" width="140">
          </a>

          <p>{{ settings('nama_aplikasi') }}</p>
    
          <div class="social-links d-flex mt-4">
            <a href="{{ settings('kontak_twitter') ? settings('kontak_twitter') : 'javascript:void(0)' }}"><i class="bi bi-twitter-x"></i></a>
            <a href="{{ settings('kontak_facebook') ? settings('kontak_facebook') : 'javascript:void(0)' }}"><i class="bi bi-facebook"></i></a>
            <a href="{{ settings('kontak_instagram') ? settings('kontak_instagram') : 'javascript:void(0)' }}"><i class="bi bi-instagram"></i></a>
            <a href="{{ settings('kontak_linkedin') ? settings('kontak_linkedin') : 'javascript:void(0)' }}"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">{{ settings('copyright_pengelola') }}</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/landing/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/landing/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/landing/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/landing/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/landing/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('assets/landing/vendor/purecounter/purecounter_vanilla.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('assets/landing/js/main.js') }}"></script>

</body>

</html>