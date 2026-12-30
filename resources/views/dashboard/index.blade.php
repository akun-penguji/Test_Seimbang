@extends('layouts.app')

@section('styles')
<style>
    .card-title-desc {
        font-size: 0.9rem;
        color: #6c757d;
    }

</style>
@endsection

@section('content')
<div class="container-fluid">

    <div class="row g-4">
        <!-- QR Code Card -->
        <div class="col-lg-5 col-md-12">
            <div class="card shadow-lg border-0" style="border-radius: 1rem;">
                <div class="card-header text-white text-center" style="background: linear-gradient(135deg, #3a7bd5, #00d2ff); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <h5 class="mb-0 py-3">
                        <i class="fas fa-qrcode me-2"></i>Login Menggunakan QR Code
                    </h5>
                </div>
                <div class="card-body text-center">
                    <p class="text-muted mb-3">Scan QR Code di bawah ini dengan aplikasi mobile Anda.</p>
                    <div class="d-flex justify-content-center">
                        <img 
                            src="data:image/png;base64,{{ base64_encode($qrCode) }}" 
                            alt="QR Code" 
                            class="img-fluid border rounded shadow-sm p-2 bg-white" 
                            style="max-width: 250px; pointer-events: none;" 
                            draggable="false" 
                            oncontextmenu="return false;"
                        >
                    </div>
                    <p class="mt-4 text-danger fw-semibold">
                        Kode ini akan kedaluwarsa dalam:<br>
                        <span id="timer-display" class="fs-4">--</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Panduan dan Aplikasi Card -->
        <div class="col-lg-7 col-md-12">
            <div class="card shadow-lg border-0" style="border-radius: 1rem;">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea, #764ba2); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                    <div class="d-flex align-items-center justify-content-between py-2">
                        <div></div>
                        <h5 class="mb-0">
                            <i class="fas fa-mobile-alt me-2"></i>Panduan & Aplikasi
                        </h5>
                        @if(Auth::user()->hasRole('root'))
                        <button type="button" class="btn btn-sm btn-light btn-outline-light rounded-pill" id="btn-edit-url-panduan" title="Ubah URL Tautan">
                            <i class="fas fa-pencil-alt me-1"></i> Edit URL
                        </button>
                        @else
                        <div></div>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-center text-muted mb-4">Gunakan tautan di bawah ini untuk unduh aplikasi dan pelajari cara penggunaannya.</p>
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        <!-- Android -->
                        <div class="col">
                            <div class="card h-100 border-success shadow-sm">
                                <div class="card-body text-center">
                                    <i class="fab fa-android fa-2x text-success mb-2"></i>
                                    <h6 class="card-title">Aplikasi Android</h6>
                                    @if(setting('panduan_url_android'))
                                        <a href="{{ setting('panduan_url_android') }}" target="_blank" class="btn btn-outline-success btn-sm rounded-pill mt-2">
                                            Unduh Sekarang
                                        </a>
                                    @else
                                        <span class="badge bg-secondary mt-2"><i class="fas fa-ban me-1"></i>Tidak Tersedia</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Video Tutorial -->
                        <div class="col">
                            <div class="card h-100 border-info shadow-sm">
                                <div class="card-body text-center">
                                    <i class="fas fa-video fa-2x text-info mb-2"></i>
                                    <h6 class="card-title">Video Tutorial</h6>
                                    @if(setting('panduan_url_video'))
                                        <a href="{{ setting('panduan_url_video') }}" target="_blank" class="btn btn-outline-info btn-sm rounded-pill mt-2">
                                            Tonton Sekarang
                                        </a>
                                    @else
                                        <span class="badge bg-secondary mt-2"><i class="fas fa-ban me-1"></i>Tidak Tersedia</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Buku Panduan -->
                        <div class="col">
                            <div class="card h-100 border-secondary shadow-sm">
                                <div class="card-body text-center">
                                    <i class="fas fa-book fa-2x text-secondary mb-2"></i>
                                    <h6 class="card-title">Buku Panduan (PDF)</h6>
                                    @if(setting('panduan_url_buku'))
                                        <a href="{{ setting('panduan_url_buku') }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill mt-2">
                                            Unduh PDF
                                        </a>
                                    @else
                                        <span class="badge bg-secondary mt-2"><i class="fas fa-ban me-1"></i>Tidak Tersedia</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @if(Auth::user()->hasAnyRole(['root', 'admin', 'pakpa', 'ppk', 'pptk', 'eis']))
    <div class="row">
        <!-- Kolom Statistik -->
        <div class="col-lg-12 col-md-12">
            <div class="row">
                <!-- Statistik Pengguna -->
                @if(Auth::user()->hasRole('root'))
                    @foreach([
                        ['Total Pengguna', 'primary', $total_pengguna->total],
                        ['Total Pengguna Aktif', 'success', $total_pengguna->aktif],
                        ['Total Pengguna Non Aktif', 'warning', $total_pengguna->non_aktif],
                        ['Total Pengguna Blokir', 'danger', $total_pengguna->blokir],
                    ] as [$title, $color, $value])
                    <div class="col-md-3 mb-3">
                        <div class="card h-100">
                            <div class="card-body d-flex align-items-center">
                                <i class="mdi mdi-account-multiple text-{{ $color }} me-3 display-6"></i>
                                <div>
                                    <p class="mb-1 text-muted font-size-13">{{ $title }}</p>
                                    <h4 class="mb-0 font-size-20">{{ $value }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif

                <!-- Statistik Paket -->
                @foreach([
                    ['Total Paket Pekerjaan', 'primary', $total_paket->total_paket],
                    ['Total Paket Pekerjaan Proses', 'warning', $total_paket->total_paket_proses],
                    ['Total Paket Pekerjaan Selesai', 'success', $total_paket->total_paket_selesai],
                ] as [$title, $color, $value])
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="mdi mdi-clipboard text-{{ $color }} me-3 display-6"></i>
                            <div>
                                <p class="mb-1 text-muted font-size-13">{{ $title }}</p>
                                <h4 class="mb-0 font-size-20">{{ $value }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    @if(Auth::user()->hasRole('root'))
    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="far fa-chart-bar"></i> Visualisasi Aktivitas 1 Minggu Terakhir</h5>
                    <div class="row justify-content-end" style="max-height: 460px; height: 460px;">
                        <div class="col-xl-12">
                            <div class="box p-2">
                                <div id="riwayat_registration" style="height: 460px">
                                    <div class="text-center py-3">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Memuat...</span>
                                        </div>
                                        <p class="mt-2 text-muted">Memuat data...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4"><i class="fas fa-bell"></i> Pengguna Login Hari Ini</h5>
                    <div data-simplebar style="max-height: 425px; height: 400px;">
                        @if($login_today->isEmpty())
                            <div class="d-flex flex-column align-items-center justify-content-center" style="height: 100%;">
                                <i class="fas fa-user-slash text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Belum ada pengguna yang login hari ini.</p>
                            </div>
                        @else
                            <div class="activity">
                                @foreach($login_today as $item)
                                    <img src="{{ foto_profile_id($item->id) }}" alt="{{ $item->nam }}" class="img-activity">
                                    <div class="time-item">
                                        <div class="item-info">
                                            <div class="text-muted float-end font-size-12">{{ \Carbon\Carbon::parse($item->last_login)->diffForHumans() }}</div>
                                            <h5 class="mb-1">
                                                {{ $item->username }} 
                                                {{ ($item->username == Auth::user()->username ? '(Anda)' : '') }}
                                            </h5>
                                            <p class="text-muted font-size-13">{{ $item->nama }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('master.pengguna') }}" class="btn btn-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
        

        <div class="col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4"><i class="fas fa-bell"></i> 25 aktivitas terakhir hari ini</h5>
                    <div data-simplebar style="max-height: 425px; height: 400px;">
                        @if($aktivitas_today->isEmpty())
                            <div class="d-flex flex-column align-items-center justify-content-center" style="height: 100%;">
                                <i class="fas fa-user-slash text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Belum ada aktivitas pengguna hari ini.</p>
                            </div>
                        @else
                            <div class="activity">
                                @foreach($aktivitas_today as $item)
                                <img src="{{ foto_profile_id($item->causer_id) }}" alt="{{ $item->nama_pengguna }}" class="img-activity">
                                    <div class="time-item">
                                        <div class="item-info">
                                            <div class="text-muted float-end font-size-12">{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</div>
                                            <h5 class="mb-1">
                                                {{ $item->username }} 
                                                {{ ($item->username == Auth::user()->username ? '(Anda)' : '') }}
                                            </h5>
                                            <p class="text-muted font-size-13">{{ $item->description }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('utility.riwayat-aktifitas') }}" class="btn btn-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title"><i class="far fa-chart-bar"></i> Total Anggaran Pendapatan Berdasarkan Kelompok</h5>
                                    <p class="card-title-desc">Data Anggaran Pendapatan Berdasarkan Kelompok</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="row" style="min-height: 300px;">
                                <!-- Alert Container -->
                                <div class="col-md-12 d-flex justify-content-center align-items-center" id="chart-alert-pendapatan" style="display: none"></div>
                        
                                <!-- Chart Container -->
                                <div class="col-md-6 d-flex flex-column justify-content-center align-items-center order-md-2">
                                    <div id="chart-pendapatan-by-kelompok" style="width: 100%; max-width: 400px; height: 100%;"></div>
                                </div>
                        
                                <!-- Legend Container -->
                                <div class="col-md-6 order-md-2">
                                    <div id="chart-legend-pendapatan" data-simplebar style="max-height: 400px; overflow-y: auto;"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title"><i class="far fa-chart-bar"></i> Total Anggaran Belanja Berdasarkan Kelompok</h5>
                                    <p class="card-title-desc">Data Anggaran Belanja Berdasarkan Kelompok</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="row" style="min-height: 300px;">
                                <!-- Alert Container -->
                                <div class="col-md-12 d-flex justify-content-center align-items-center" id="chart-alert-belanja" style="display: none"></div>
                        
                                <!-- Chart Container -->
                                <div class="col-md-6 d-flex flex-column justify-content-center align-items-center order-md-2" >
                                    <div id="chart-belanja-by-kelompok" style="width: 100%; max-width: 400px; height: 100%;"></div>
                                </div>
                        
                                <!-- Legend Container -->
                                <div class="col-md-6 order-md-2">
                                    <div id="chart-legend-belanja" data-simplebar style="max-height: 400px; overflow-y: auto;"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title"><i class="far fa-chart-bar"></i> Rekap Berdasarkan Sumber Dana</h5>
                                    <p class="card-title-desc">Data Rekap Berdasarkan Sumber Dana</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                <input type="radio" class="btn-check group-by" name="sd_group_order" id="sd_pagu" autocomplete="off" checked>
                                <label class="btn btn-outline-info" for="sd_pagu">Pagu</label>
                              
                                <input type="radio" class="btn-check group-by" name="sd_group_order" id="sd_t_pkt" autocomplete="off" >
                                <label class="btn btn-outline-info" for="sd_t_pkt">Total Paket</label>
                            </div>
                            <div class="row" style="min-height: 300px;">
                                <!-- Alert Container -->
                                <div class="col-md-12 d-flex justify-content-center align-items-center" id="chart-alert-rekap-by-sumberdana" style="display: none"></div>
                        
                                <!-- Chart Container (di atas pada mode mobile) -->
                                <div class="col-md-6 d-flex justify-content-center align-items-center order-1 order-md-2">
                                    <div id="chart-rekap-by-sumberdana" style="width: 100%; max-width: 400px; height: 100%;"></div>
                                </div>
                        
                                <!-- Legend Container (di bawah pada mode mobile) -->
                                <div class="col-md-6 order-2 order-md-1">
                                    <div id="chart-legend-rekap-by-sumberdana" data-simplebar style="max-height: 400px; overflow-y: auto;"></div>
                                </div>
                            </div>
                        </div>                        
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title"><i class="far fa-chart-bar"></i> Rekap Berdasarkan Metode Pengadaan</h5>
                                    <p class="card-title-desc">Data Rekap Berdasarkan Metode Pengadaan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                <input type="radio" class="btn-check group-by" name="mp_group_order" id="mp_pagu" autocomplete="off" checked>
                                <label class="btn btn-outline-info" for="mp_pagu">Pagu</label>
                              
                                <input type="radio" class="btn-check group-by" name="mp_group_order" id="mp_t_pkt" autocomplete="off" >
                                <label class="btn btn-outline-info" for="mp_t_pkt">Total Paket</label>
                            </div>
                            <div class="row" style="min-height: 300px;">
                                <div class="col-md-12 d-flex justify-content-center align-items-center" id="chart-alert-rekap-by-metodepengdaan" style="display: none"></div>
                                <!-- Chart Container -->
                                <div class="col-md-6 d-flex justify-content-center align-items-center order-1 order-md-2">
                                    <div id="chart-rekap-by-metodepengdaan" style="width: 100%; max-width: 400px; height: 100%;"></div>
                                </div>
                        
                                <!-- Legend Container -->
                                <div class="col-md-6 order-2 order-md-1">
                                    <div id="chart-legend-rekap-by-metodepengdaan" data-simplebar style="max-height: 400px; overflow-y: auto;"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title"><i class="far fa-chart-bar"></i> Paket Melalui Penyedia Berdasarkan Jenis Pengadaan</h5>
                                    <p class="card-title-desc">Data Paket Melalui Penyedia Berdasarkan Jenis Pengadaan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="row" style="min-height: 300px;">
                                <div class="col-md-12 d-flex justify-content-center align-items-center" id="chart-alert-penyedia-by-jenis-pengadaan" style="display: none"></div>
                                <!-- Chart Container -->
                                <div class="col-md-12 d-flex justify-content-center align-items-center order-1 order-md-2">
                                    <div id="chart-penyedia-by-jenis-pengadaan" style="width: 100%; max-width: 600px; height: 100%;"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title"><i class="far fa-chart-bar"></i> Alokasi PDN Berdasarkan Jenis Pengadaan</h5>
                                    <p class="card-title-desc">Data Alokasi PDN Berdasarkan Jenis Pengadaan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="row" style="min-height: 300px;">
                                <div class="col-md-12 d-flex justify-content-center align-items-center" id="chart-alert-alokasi-pdn-by-jenis-pengadaan" style="display: none"></div>
                                <!-- Chart Container -->
                                <div class="col-md-12 d-flex justify-content-center align-items-center order-1 order-md-2">
                                    <div id="chart-alokasi-pdn-by-jenis-pengadaan" style="width: 100%; max-width: 600px; height: 100%;"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title"><i class="far fa-chart-bar"></i> Alokasi UKM Berdasarkan Jenis Pengadaan</h5>
                                    <p class="card-title-desc">Data Alokasi UKM Berdasarkan Jenis Pengadaan</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="row" style="min-height: 300px;">
                                <div class="col-md-12 d-flex justify-content-center align-items-center" id="chart-alert-alokasi-ukm-by-jenis-pengadaan" style="display: none"></div>
                                <!-- Chart Container -->
                                <div class="col-md-12 d-flex justify-content-center align-items-center order-1 order-md-2">
                                    <div id="chart-alokasi-ukm-by-jenis-pengadaan" style="width: 100%; max-width: 600px; height: 100%;"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@if(Auth::user()->hasRole('root'))
        <!-- Modal Edit URL Panduan -->
        <div class="modal fade" id="modalEditUrlPanduan" tabindex="-1" aria-labelledby="modalEditUrlPanduanLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem;">
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #667eea, #764ba2); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                        <h5 class="modal-title" id="modalEditUrlPanduanLabel">
                            <i class="fas fa-link me-2"></i>Ubah URL Tautan Panduan
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form id="formEditUrlPanduan">
                            @csrf
                            <div class="mb-3">
                                <label for="input_url_android" class="form-label fw-semibold">
                                    <i class="fab fa-android text-success me-1"></i> URL Aplikasi Android
                                </label>
                                <input type="url" class="form-control" id="input_url_android" name="panduan_url_android"
                                    placeholder="https://..."
                                    value="{{ setting('panduan_url_android') }}">
                            </div>
                            <div class="mb-3">
                                <label for="input_url_video" class="form-label fw-semibold">
                                    <i class="fas fa-video text-info me-1"></i> URL Video Tutorial
                                </label>
                                <input type="url" class="form-control" id="input_url_video" name="panduan_url_video"
                                    placeholder="https://..."
                                    value="{{ setting('panduan_url_video') }}">
                            </div>
                            <div class="mb-3">
                                <label for="input_url_buku" class="form-label fw-semibold">
                                    <i class="fas fa-book text-secondary me-1"></i> URL Buku Panduan (PDF)
                                </label>
                                <input type="url" class="form-control" id="input_url_buku" name="panduan_url_buku"
                                    placeholder="https://..."
                                    value="{{ setting('panduan_url_buku') }}">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="button" class="btn btn-primary rounded-pill" id="btn-save-url-panduan">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif
@endsection

@section('scripts')

<script>
    let timer = {{ $remainingSeconds }};
    console.log(timer)
    const timerDisplay = document.getElementById("timer-display");

    function formatTime(seconds) {
        const jam = Math.floor(seconds / 3600);
        const menit = Math.floor((seconds % 3600) / 60);
        const detik = seconds % 60;

        const pad = (num) => String(num).padStart(2, '0');

        return `${pad(jam)} jam : ${pad(menit)} menit : ${pad(detik)} detik`;
    }

    const countdown = setInterval(() => {
        timerDisplay.textContent = formatTime(timer);

        if (timer <= 0) {
            clearInterval(countdown);
            timerDisplay.textContent = "00 jam : 00 menit : 00 detik";
            alert("QR Code telah kedaluwarsa. Silakan muat ulang halaman untuk mendapatkan kode baru.");
            location.reload();
        }

        timer--;
    }, 1000);

    // Tampilkan awal langsung
    timerDisplay.textContent = formatTime(timer);
</script>

@if(Auth::user()->hasRole('root'))
<script>
$(document).ready(function() {
    // Buka modal ketika tombol Edit URL diklik
    $('#btn-edit-url-panduan').on('click', function() {
        var modal = new bootstrap.Modal(document.getElementById('modalEditUrlPanduan'));
        modal.show();
    });

    // Simpan URL via AJAX
    $('#btn-save-url-panduan').on('click', function() {
        const $btn = $(this);
        const urlAndroid = $('#input_url_android').val().trim();
        const urlVideo   = $('#input_url_video').val().trim();
        const urlBuku    = $('#input_url_buku').val().trim();

        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...');

        $.ajax({
            url: '{{ route("dashboard.update-url-panduan") }}',
            method: 'PUT',
            data: {
                _token: $('input[name=_token]').val(),
                panduan_url_android: urlAndroid,
                panduan_url_video:   urlVideo,
                panduan_url_buku:    urlBuku,
            },
            success: function(res) {
                if (res.status === 'success') {
                    bootstrap.Modal.getInstance(document.getElementById('modalEditUrlPanduan')).hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'URL Panduan berhasil disimpan.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: res.message || 'Terjadi kesalahan.' });
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i>Simpan');
                Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan: ' + xhr.responseText });
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i>Simpan');
            }
        });
    });
});
</script>
@endif

<script>
    (function(d, s, id) {
        if (d.getElementById(id)) {
            if (window.__TOMORROW__) {
                window.__TOMORROW__.renderWidget();
            }
            return;
        }
        const fjs = d.getElementsByTagName(s)[0];
        const js = d.createElement(s);
        js.id = id;
        js.src = "https://www.tomorrow.io/v1/widget/sdk/sdk.bundle.min.js";

        fjs.parentNode.insertBefore(js, fjs);
    })(document, 'script', 'tomorrow-sdk');
</script>

<script>
    let mpCurrentGroupBy = 'pagu';
    let sdCurrentGroupBy = 'pagu';
    
    $(function(){
        countRiwayatRegistrasi()
        
        chartBelanjaPendapatanByKelompok('chart-pendapatan-by-kelompok', 'chart-legend-pendapatan', 'chart-alert-pendapatan', 4)
        chartBelanjaPendapatanByKelompok('chart-belanja-by-kelompok', 'chart-legend-belanja', 'chart-alert-belanja', 5)

        $('input[name=mp_group_order]').on('change', function () {
            if ($(this).is(':checked')) {
                const selectedId = $(this).attr('id');

                mpCurrentGroupBy = selectedId === 'mp_pagu' ? 'pagu'
                            : selectedId === 'mp_t_pkt' ? 'total_paket'
                            : 'pagu'; // fallback default

                chartRekapByMetodePengadaan(
                    'chart-rekap-by-metodepengdaan',
                    'chart-legend-rekap-by-metodepengdaan',
                    'chart-alert-rekap-by-metodepengdaan'
                );
            }
        });
        
        $('input[name=sd_group_order]').on('change', function () {
            if ($(this).is(':checked')) {
                const selectedId = $(this).attr('id');

                sdCurrentGroupBy = selectedId === 'sd_pagu' ? 'pagu'
                            : selectedId === 'sd_t_pkt' ? 'total_paket'
                            : 'pagu'; // fallback default

                chartRekapBySumberdana(
                    'chart-rekap-by-sumberdana', 
                    'chart-legend-rekap-by-sumberdana', 
                    'chart-alert-rekap-by-sumberdana'
                )
            }
        });

        chartRekapBySumberdana('chart-rekap-by-sumberdana', 'chart-legend-rekap-by-sumberdana', 'chart-alert-rekap-by-sumberdana')
        chartRekapByMetodePengadaan('chart-rekap-by-metodepengdaan', 'chart-legend-rekap-by-metodepengdaan', 'chart-alert-rekap-by-metodepengdaan')

        chartPenyediaByJenisPengadaan('chart-penyedia-by-jenis-pengadaan', 'chart-alert-penyedia-by-jenis-pengadaan')
        chartAlokasiPdnByJenisPengadaan('chart-alokasi-pdn-by-jenis-pengadaan', 'chart-alert-alokasi-pdn-by-jenis-pengadaan')
        chartAlokasiUkmByJenisPengadaan('chart-alokasi-ukm-by-jenis-pengadaan', 'chart-alert-alokasi-ukm-by-jenis-pengadaan')
    })

    const chartBelanjaPendapatanByKelompok = (chartElementId, chartElementLegendId, chartElementAlertId, kodeakun, kodeskpd = null) => {
        const alertElement = $('#' + chartElementAlertId);
        const legendElement = document.getElementById(chartElementLegendId);
        const chartElement = document.getElementById(chartElementId);

        // **1. Bersihkan alert sebelum memulai permintaan**
        alertElement.hide().html('');

        // **2. Tampilkan indikator loading**
        alertElement.show().html(`
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>
        `);

        $.ajax({
            url: "{{ route('dashboard.chart-belanja-pendapatan-by-kelompok') }}",
            method: "GET",
            data: { kodeskpd, kodeakun },
            dataType: "json",
            success: function (result) {

                alertElement.hide().html('');

                if (!result.data || result.data.length === 0) {
                    alertElement.show().html(`
                        <div class="text-center py-3">
                            <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                            <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                            <button class="btn btn-outline-primary btn-sm mt-2" 
                                onclick="chartBelanjaPendapatanByKelompok('${chartElementId}', '${chartElementLegendId}', '${chartElementAlertId}', '${kodeakun}', '${kodeskpd}'))">
                                <i class="fas fa-sync-alt"></i> Coba Lagi
                            </button>
                        </div>
                    `);
                    return;
                }

                // Sembunyikan error alert jika sebelumnya ada error
                $('#chart-alert-rekap-by-sumberdana').hide();

                const totalBelanja = result.data.pagu_p;
                const dataChart = result.data.sub.map((item, index) => ({
                    name: item.urai,
                    y: parseFloat(item.pagu_p) || 0,
                    color: generateColor(index), // Fungsi generate warna
                }));

                // Render Highcharts
                Highcharts.chart(chartElement, {
                    chart: { 
                        type: 'pie',
                        options3d: {
                            enabled: true,
                            alpha: 45
                        }
                    },
                    title: { text: '' },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            innerSize: '50%',
                            depth: 45,
                            dataLabels: { enabled: false },
                            showInLegend: false
                        }
                    },
                    tooltip: {
                        formatter: function () {
                            return `${this.point.name}<br>Rp. ${money(this.y)} (${this.percentage.toFixed(2)}%)`;
                        }
                    },
                    series: [{ name: "Pagu", data: dataChart }],
                    credits: { enabled: false }
                });

                // Generate custom legend
                let legendHtml = `<div class="legend-container" style="font-size:14px; flex-grow: 1;">`;

                result.data.sub.forEach((item, index) => {
                    const percentage = ((item.pagu_p / totalBelanja) * 100).toFixed(2);
                    legendHtml += `
                        <div class="d-flex justify-content-between align-items-center py-2" 
                            style="border-bottom: 1px dotted #ccc;">
                            <div class="d-flex align-items-center">
                                <span style="
                                    display:inline-block;
                                    width:20px;
                                    height:20px;
                                    background-color:${dataChart[index].color};
                                    border-radius:3px;
                                    margin-right:10px;
                                "></span>
                                <span>${item.urai}</span>
                            </div>
                            <div class="text-end">
                                <div>Rp ${money(item.pagu_p)}</div>
                                <div class="fw-bold" style="font-size: 13px;">${percentage}%</div>
                            </div>
                        </div>
                    `;
                });

                legendHtml += `
                    <div class="legend-footer d-flex justify-content-between align-items-center pt-3 fw-bold" style="position: sticky; bottom:0;background:white;padding:10px 0;border-top: 2px solid #ddd;">
                        <span>Total Belanja</span>
                        <span>Rp ${money(totalBelanja)}</span>
                    </div>
                </div>`;

                legendElement.innerHTML = legendHtml;
            },
            error: function (xhr, status, error) {
                alertElement.show().html(`
                    <div class="text-center py-3">
                        <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                        <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                        <button class="btn btn-outline-primary btn-sm mt-2" 
                            onclick="chartBelanjaPendapatanByKelompok('${chartElementId}', '${chartElementLegendId}', '${chartElementAlertId}', '${kodeakun}', '${kodeskpd}'))">
                            <i class="fas fa-sync-alt"></i> Coba Lagi
                        </button>
                    </div>
                `);
            }
        });
    };

    const chartRekapBySumberdana = (chartElementId, chartElementLegendId, chartElementAlertId) => {
        const alertElement = $('#' + chartElementAlertId);
        const legendElement = document.getElementById(chartElementLegendId);
        const chartElement = document.getElementById(chartElementId);

        // **1. Bersihkan alert sebelum memulai permintaan**
        alertElement.hide().html('');

        // **2. Tampilkan indikator loading**
        alertElement.show().html(`
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>
        `);

        $.ajax({
            url: "{{ route('dashboard.chart-pekerjaan-by-sumberdana') }}",
            method: "GET",
            dataType: "json",
            success: function (result) {
                // **3. Hapus alert saat data berhasil dimuat**
                alertElement.hide().html('');

                if (!result.data || result.data.length === 0) {
                    alertElement.show().html(`
                        <div class="text-center py-3">
                            <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                            <p class="mt-2 text-muted">Tidak ada data tersedia</p>
                            <button class="btn btn-outline-primary btn-sm mt-2" 
                                onclick="chartRekapBySumberdana('${chartElementId}', '${chartElementLegendId}', '${chartElementAlertId}')">
                                <i class="fas fa-sync-alt"></i> Muat Ulang
                            </button>
                        </div>
                    `);
                    return;
                }

                // Hitung total pagu
                const totalBelanja = result.data.reduce((sum, item) => {
                    const nilai = sdCurrentGroupBy === 'pagu' ? parseFloat(item.pagu) : parseInt(item.total);
                    return sum + nilai;
                }, 0);

                // Format data untuk chart
                const dataChart = result.data.map((item, index) => ({
                    name: item.uraisumberdana,
                    y: (sdCurrentGroupBy === 'pagu' ? parseFloat(item.pagu) : parseInt(item.total)) || 0,
                    color: generateColor(index),
                }));

                // Render Highcharts
                Highcharts.chart(chartElement, {
                    chart: { 
                        type: 'pie',
                        options3d: {
                            enabled: true,
                            alpha: 45
                        }
                    },
                    title: { text: '' },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            innerSize: '50%',
                            depth: 45,
                            dataLabels: { enabled: false },
                            showInLegend: false,
                        },
                    },
                    tooltip: {
                        formatter: function () {
                            return `${this.point.name}<br>Rp. ${money(this.y)} (${this.percentage.toFixed(2)}%)`;
                        }
                    },
                    series: [{ name: "Pagu", data: dataChart }],
                    credits: { enabled: false }
                });

                // Generate custom legend
                let legendHtml = `<div class="legend-container" style="font-size:14px; flex-grow: 1;">`;

                result.data.forEach((item, index) => {
                    const value = sdCurrentGroupBy === 'pagu' ? item.pagu : item.total;
                    const percentage = totalBelanja ? ((value / totalBelanja) * 100).toFixed(2) : 0;
                    legendHtml += `
                        <div class="d-flex justify-content-between align-items-center py-2" 
                            style="border-bottom: 1px dotted #ccc;">
                            <div class="d-flex align-items-center">
                                <span style="
                                    display:inline-block;
                                    width:20px;
                                    height:20px;
                                    background-color:${dataChart[index].color};
                                    border-radius:3px;
                                    margin-right:10px;
                                "></span>
                                <span>${item.uraisumberdana}</span>
                            </div>
                            <div class="text-end">
                                <div>${sdCurrentGroupBy === 'pagu' ? 'Rp ' + money(item.pagu) : item.total + ' Paket'}</div>
                                <div class="fw-bold" style="font-size: 13px;">${percentage}%</div>
                            </div>
                        </div>
                    `;
                });

                legendHtml += `
                    <div class="legend-footer d-flex justify-content-between align-items-center pt-3 fw-bold" style="position: sticky; bottom:0;background:white;padding:10px 0;border-top: 2px solid #ddd;">
                        <span>Total ${sdCurrentGroupBy === 'pagu' ? 'Belanja' : 'Paket'}</span>
                        <span>${sdCurrentGroupBy === 'pagu' ? 'Rp ' + money(totalBelanja) : totalBelanja + ' Paket'}</span>
                    </div>
                </div>`;

                legendElement.innerHTML = legendHtml;
            },
            error: function () {
                // **4. Tetap tampilkan alert jika ada error**
                alertElement.show().html(`
                    <div class="text-center py-3">
                        <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                        <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                        <button class="btn btn-outline-primary btn-sm mt-2" 
                            onclick="chartRekapBySumberdana('${chartElementId}', '${chartElementLegendId}', '${chartElementAlertId}')">
                            <i class="fas fa-sync-alt"></i> Coba Lagi
                        </button>
                    </div>
                `);
            }
        });
    };

    const chartRekapByMetodePengadaan = (chartElementId, chartElementLegendId, chartElementAlertId) => {
        const alertElement = $('#' + chartElementAlertId);
        const legendElement = document.getElementById(chartElementLegendId);
        const chartElement = document.getElementById(chartElementId);

        $('#chart-rekap-by-metodepengdaan').show()
        $('#chart-legend-rekap-by-metodepengdaan').show()

        alertElement.hide().html('');
        alertElement.show().html(`
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>
        `);

        $.ajax({
            url: "{{ route('dashboard.chart-pekerjaan-by-metode-pengadaan') }}",
            method: "GET",
            dataType: "json",
            success: function (result) {
                alertElement.hide().html('');

                if (!result.data || result.data.length === 0) {
                    alertElement.show().html(`
                        <div class="text-center py-3">
                            <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                            <p class="mt-2 text-muted">Tidak ada data tersedia</p>
                            <button class="btn btn-outline-primary btn-sm mt-2" 
                                onclick="chartRekapByMetodePengadaan('${chartElementId}', '${chartElementLegendId}', '${chartElementAlertId}')">
                                <i class="fas fa-sync-alt"></i> Muat Ulang
                            </button>
                        </div>
                    `);
                    return;
                }

                const totalBelanja = result.data.reduce((sum, item) => {
                    const nilai = mpCurrentGroupBy === 'pagu' ? parseFloat(item.pagu) : parseInt(item.total);
                    return sum + nilai;
                }, 0);

                const categories = {};
                result.data.forEach((item, index) => {
                    const nilai = mpCurrentGroupBy === 'pagu' ? parseFloat(item.pagu) : parseInt(item.total);

                    if (!categories[item.metodepengadaan]) {
                        categories[item.metodepengadaan] = {
                            name: item.metodepengadaan,
                            y: 0,
                            color: generateColorAlternatif(index + 50),
                            sub: []
                        };
                    }

                    categories[item.metodepengadaan].y += nilai;
                    categories[item.metodepengadaan].sub.push({
                        name: item.uraimetodepengadaan,
                        y: nilai,
                        color: generateColor(index)
                    });
                });

                const catSeries = Object.values(categories).map(cat => ({
                    name: cat.name,
                    y: cat.y,
                    color: cat.color,
                    drilldown: cat.name
                }));

                const drilldownSeries = Object.values(categories).map(cat => ({
                    name: cat.name,
                    id: cat.name,
                    data: cat.sub.map(sub => ({
                        name: sub.name,
                        y: sub.y,
                        color: sub.color
                    }))
                }));

                Highcharts.chart(chartElement, {
                    chart: { 
                        type: 'pie',
                        options3d: {
                            enabled: true,
                            alpha: 45
                        }
                    },
                    title: { text: '' },
                    plotOptions: {
                        pie: {
                            allowPointSelect: false,
                            cursor: 'pointer',
                            depth: 45,
                            dataLabels: { 
                                enabled: true,
                                format: '<b>{point.name}</b><br>{point.percentage:.2f}%',
                                distance: -30,
                                color: 'white',
                                style: {
                                    textOutline: '1px contrast'
                                }
                            },
                            showInLegend: false
                        }
                    },
                    tooltip: {
                        formatter: function () {
                            const satuan = mpCurrentGroupBy === 'pagu'
                                ? 'Rp. ' + money(this.point.y)
                                : this.point.y + ' Paket';
                            return `<b>${this.point.name}</b><br>${satuan} (${this.percentage.toFixed(2)}%)`;
                        }
                    },
                    series: [
                        {
                            name: 'Metode',
                            data: catSeries
                        }
                    ],
                    drilldown: {
                        series: drilldownSeries
                    },
                    credits: { enabled: false }
                });

                // Bangun legend kustom
                let legendHtml = `<div class="legend-container" style="font-size:14px; flex-grow: 1;">`;
                Object.values(categories).forEach((cat) => {
                    legendHtml += `<div class="fw-bold py-2">${cat.name}</div>`;
                    cat.sub.forEach(sub => {
                        const percentage = ((sub.y / totalBelanja) * 100).toFixed(2);
                        legendHtml += `
                            <div class="d-flex justify-content-between align-items-center py-2" 
                                style="border-bottom: 1px dotted #ccc;">
                                <div class="d-flex align-items-center">
                                    <span style="
                                        display:inline-block;
                                        width:20px;
                                        height:20px;
                                        background-color:${sub.color};
                                        border-radius:3px;
                                        margin-right:10px;
                                    "></span>
                                    <span>${sub.name}</span>
                                </div>
                                <div class="text-end">
                                    <div>${mpCurrentGroupBy === 'pagu' ? 'Rp ' + money(sub.y) : sub.y + ' Paket'}</div>
                                    <div class="fw-bold" style="font-size: 13px;">${percentage}%</div>
                                </div>
                            </div>
                        `;
                    });
                });

                legendHtml += `
                    <div class="legend-footer d-flex justify-content-between align-items-center pt-3 fw-bold" 
                        style="position: sticky; bottom:0;background:white;padding:10px 0;border-top: 2px solid #ddd;">
                        <span>Total ${mpCurrentGroupBy === 'pagu' ? 'Belanja' : 'Paket'}</span>
                        <span>${mpCurrentGroupBy === 'pagu' ? 'Rp ' + money(totalBelanja) : totalBelanja + ' Paket'}</span>
                    </div>
                </div>`;

                legendElement.innerHTML = legendHtml;
            },
            error: function () {
                alertElement.show().html(`
                    <div class="text-center py-3">
                        <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                        <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                        <button class="btn btn-outline-primary btn-sm mt-2" 
                            onclick="chartRekapByMetodePengadaan('${chartElementId}', '${chartElementLegendId}', '${chartElementAlertId}')">
                            <i class="fas fa-sync-alt"></i> Coba Lagi
                        </button>
                    </div>
                `);
            }
        });
    };

    const chartPenyediaByJenisPengadaan = (chartElementId, chartElementAlertId) => {
        const alertElement = $('#' + chartElementAlertId);
        const chartElement = document.getElementById(chartElementId);

        alertElement.hide().html('');

        alertElement.show().html(`
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>
        `);

        $.ajax({
            url: "{{ route('dashboard.chart-penyedia-by-jenis-pengadaan') }}",
            method: "GET",
            dataType: "json",
            success: function (result) {

                alertElement.hide().html('');

                if (!result.data || result.data.length === 0) {
                    alertElement.show().html(`
                        <div class="text-center py-3">
                            <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                            <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                            <button class="btn btn-outline-primary btn-sm mt-2" 
                                onclick="chartPenyediaByJenisPengadaan('${chartElementId}', '${chartElementAlertId}'))">
                                <i class="fas fa-sync-alt"></i> Coba Lagi
                            </button>
                        </div>
                    `);
                    return;
                }

                // Sembunyikan error alert jika sebelumnya ada error
                $('#chart-alert-rekap-by-sumberdana').hide();

                const dataChart = result.data.map((item, index) => ({
                    name: item.uraijenispengadaan,
                    y: parseFloat(item.pagu) || 0,
                    color: generateColor(index), // Fungsi generate warna
                    total: item.total
                }));

                // Render Highcharts
                Highcharts.chart(chartElement, {
                    chart: {
                        renderTo: 'container',
                        type: 'column',
                        options3d: {
                            enabled: true,
                            alpha: 0,
                            beta: 0,
                            depth: 20,
                            viewDistance: 25
                        }
                    },
                    xAxis: {
                        type: 'category'
                    },
                    yAxis: {
                        title: {
                            enabled: false
                        },
                        labels: {
                            formatter: function() {
                                // Menggunakan Highcharts.numberFormat untuk format angka dengan ribuan dan tanpa desimal
                                return 'Rp ' + Highcharts.numberFormat(this.value, 0, ',', '.');
                            }
                        }
                    },
                    tooltip: {
                        headerFormat: '<b>{point.key}</b><br>',
                        pointFormat: 'Pagu: {point.y} ({point.total} Paket)'
                    },
                    title: {
                        text: ''
                    },
                    subtitle: {
                        text: ''
                    },
                    legend: {
                        enabled: false
                    },
                    plotOptions: {
                        column: {
                            depth: 25,
                            dataLabels: {
                                enabled: true,
                                formatter: function() {
                                    return `${this.total} Paket <br>Rp ` + Highcharts.numberFormat(this.y, 0, ',', '.');
                                }
                            }
                        }
                    },
                    series: [{
                        data: dataChart,
                        colorByPoint: true
                    }],
                    credits: { enabled: false }
                });
        
            },
            error: function (xhr, status, error) {
                alertElement.show().html(`
                    <div class="text-center py-3">
                        <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                        <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                        <button class="btn btn-outline-primary btn-sm mt-2" 
                            onclick="chartPenyediaByJenisPengadaan('${chartElementId}', '${chartElementAlertId}'))">
                            <i class="fas fa-sync-alt"></i> Coba Lagi
                        </button>
                    </div>
                `);
            }
        });
    };

    const chartAlokasiPdnByJenisPengadaan = (chartElementId, chartElementAlertId) => {
        const alertElement = $('#' + chartElementAlertId);
        const chartElement = document.getElementById(chartElementId);

        alertElement.hide().html('');

        alertElement.show().html(`
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>
        `);

        $.ajax({
            url: "{{ route('dashboard.chart-alokasi-pdn-by-jenis-pengadaan') }}",
            method: "GET",
            dataType: "json",
            success: function (result) {

                alertElement.hide().html('');

                if (!result.data || result.data.length === 0) {
                    alertElement.show().html(`
                        <div class="text-center py-3">
                            <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                            <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                            <button class="btn btn-outline-primary btn-sm mt-2" 
                                onclick="chartPenyediaByJenisPengadaan('${chartElementId}', '${chartElementAlertId}'))">
                                <i class="fas fa-sync-alt"></i> Coba Lagi
                            </button>
                        </div>
                    `);
                    return;
                }

                // Sembunyikan error alert jika sebelumnya ada error
                $('#chart-alert-rekap-by-sumberdana').hide();

                const dataChart = result.data.map((item, index) => ({
                    name: item.uraijenispengadaan,
                    y: parseFloat(item.pagu_pdn) || 0,
                    color: generateColor(index), // Fungsi generate warna
                    total: item.total_pdn
                }));

                // Render Highcharts
                Highcharts.chart(chartElement, {
                    chart: {
                        renderTo: 'container',
                        type: 'column',
                        options3d: {
                            enabled: true,
                            alpha: 0,
                            beta: 0,
                            depth: 20,
                            viewDistance: 25
                        }
                    },
                    xAxis: {
                        type: 'category'
                    },
                    yAxis: {
                        title: {
                            enabled: false
                        },
                        labels: {
                            formatter: function() {
                                // Menggunakan Highcharts.numberFormat untuk format angka dengan ribuan dan tanpa desimal
                                return 'Rp ' + Highcharts.numberFormat(this.value, 0, ',', '.');
                            }
                        }
                    },
                    tooltip: {
                        headerFormat: '<b>{point.key}</b><br>',
                        pointFormat: 'Pagu: {point.y} ({point.total} Paket)'
                    },
                    title: {
                        text: ''
                    },
                    subtitle: {
                        text: ''
                    },
                    legend: {
                        enabled: false
                    },
                    plotOptions: {
                        column: {
                            depth: 25,
                            dataLabels: {
                                enabled: true,
                                formatter: function() {
                                    return `${this.total} Paket <br>Rp ` + Highcharts.numberFormat(this.y, 0, ',', '.');
                                }
                            }
                        }
                    },
                    series: [{
                        data: dataChart,
                        colorByPoint: true
                    }],
                    credits: { enabled: false }
                });
        
            },
            error: function (xhr, status, error) {
                alertElement.show().html(`
                    <div class="text-center py-3">
                        <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                        <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                        <button class="btn btn-outline-primary btn-sm mt-2" 
                            onclick="chartPenyediaByJenisPengadaan('${chartElementId}', '${chartElementAlertId}'))">
                            <i class="fas fa-sync-alt"></i> Coba Lagi
                        </button>
                    </div>
                `);
            }
        });
    };

    const chartAlokasiUkmByJenisPengadaan = (chartElementId, chartElementAlertId) => {
        const alertElement = $('#' + chartElementAlertId);
        const chartElement = document.getElementById(chartElementId);

        alertElement.hide().html('');

        alertElement.show().html(`
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Memuat...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>
        `);

        $.ajax({
            url: "{{ route('dashboard.chart-alokasi-ukm-by-jenis-pengadaan') }}",
            method: "GET",
            dataType: "json",
            success: function (result) {

                alertElement.hide().html('');

                if (!result.data || result.data.length === 0) {
                    alertElement.show().html(`
                        <div class="text-center py-3">
                            <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                            <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                            <button class="btn btn-outline-primary btn-sm mt-2" 
                                onclick="chartPenyediaByJenisPengadaan('${chartElementId}', '${chartElementAlertId}'))">
                                <i class="fas fa-sync-alt"></i> Coba Lagi
                            </button>
                        </div>
                    `);
                    return;
                }

                // Sembunyikan error alert jika sebelumnya ada error
                $('#chart-alert-rekap-by-sumberdana').hide();

                const dataChart = result.data.map((item, index) => ({
                    name: item.uraijenispengadaan,
                    y: parseFloat(item.pagu_ukm) || 0,
                    color: generateColor(index), // Fungsi generate warna
                    total: item.total_ukm
                }));

                // Render Highcharts
                Highcharts.chart(chartElement, {
                    chart: {
                        renderTo: 'container',
                        type: 'column',
                        options3d: {
                            enabled: true,
                            alpha: 0,
                            beta: 0,
                            depth: 20,
                            viewDistance: 25
                        }
                    },
                    xAxis: {
                        type: 'category'
                    },
                    yAxis: {
                        title: {
                            enabled: false
                        },
                        labels: {
                            formatter: function() {
                                // Menggunakan Highcharts.numberFormat untuk format angka dengan ribuan dan tanpa desimal
                                return 'Rp ' + Highcharts.numberFormat(this.value, 0, ',', '.');
                            }
                        }
                    },
                    tooltip: {
                        headerFormat: '<b>{point.key}</b><br>',
                        pointFormat: 'Pagu: {point.y} ({point.total} Paket)'
                    },
                    title: {
                        text: ''
                    },
                    subtitle: {
                        text: ''
                    },
                    legend: {
                        enabled: false
                    },
                    plotOptions: {
                        column: {
                            depth: 25,
                            dataLabels: {
                                enabled: true,
                                formatter: function() {
                                    return `${this.total} Paket <br>Rp ` + Highcharts.numberFormat(this.y, 0, ',', '.');
                                }
                            }
                        }
                    },
                    series: [{
                        data: dataChart,
                        colorByPoint: true
                    }],
                    credits: { enabled: false }
                });
        
            },
            error: function (xhr, status, error) {
                alertElement.show().html(`
                    <div class="text-center py-3">
                        <i class="fas fa-database text-muted" style="font-size: 40px;"></i>
                        <p class="mt-2 text-muted">Terjadi kesalahan saat memuat data</p>
                        <button class="btn btn-outline-primary btn-sm mt-2" 
                            onclick="chartPenyediaByJenisPengadaan('${chartElementId}', '${chartElementAlertId}'))">
                            <i class="fas fa-sync-alt"></i> Coba Lagi
                        </button>
                    </div>
                `);
            }
        });
    };

    const countRiwayatRegistrasi = function() {
                $.ajax({
                    url: "{{ route('dashboard.visualisasi-aktivitas') }}",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(result) {
                        $('#spinner').hide()
                        
                        let chartCountRiwayatRegistrasi = echarts.init(document.getElementById('riwayat_registration'));
                        var option = {
                                grid: {
                                    left: '3%',
                                    right: '2%',
                                    bottom: '3%',
                                    containLabel: true
                                },
                                tooltip : {
                                    trigger: 'axis'
                                },
                                legend: {
                                    data:['Bulan']
                                },
                                color: ['#009efb'],
                                calculable : true,
                                responsive: true,
                                toolbox: {
                                    show: true,
                                    language: 'en',
                                    feature: {
                                        magicType: { 
                                            type: ['line', 'bar'] 
                                        },
                                        saveAsImage: {
                                            show: true,
                                            title: 'Simpan sebagai gambar'
                                        }
                                    }
                                },
                                xAxis : [
                                    {
                                        type : 'category',
                                        boundaryGap : false,
                                        data : result.x
                                    }
                                ],
                                yAxis : [
                                    {
                                        type : 'value',
                                        axisLabel : {
                                            formatter: '{value}'
                                        }
                                    }
                                ],
                                tooltip: {
                                    trigger: "axis",
                                    formatter: (params) => {
                                    return `${params[0].axisValue}: <br />
                                            ${params[0].marker} Total User: ${params[0].value}
                                            `;
                                    },
                                },
                                series : [
                                    {
                                        name: 'Bulan',
                                        type: 'line',
                                        data: result.y,
                                        markPoint : {
                                            data : [
                                                {type : 'max', name: 'Max'},
                                                {type : 'min', name: 'Min'}
                                            ]
                                        },
                                        markLine : {
                                            data : [
                                                {type : 'average', name: 'Rata Rata'}
                                            ]
                                        },
                                        lineStyle: {
                                            normal: {
                                                width: 3,
                                                shadowColor: 'rgba(0,0,0,0.1)',
                                                shadowBlur: 10,
                                                shadowOffsetY: 10
                                            }
                                        },
                                    }
                                ]
                            };

                        chartCountRiwayatRegistrasi.setOption(option);

                        chart_bidang_resize = function() {
                            setTimeout(function() {
                                chartCountRiwayatRegistrasi.resize();
                            }, 500);
                        }

                        chart_bidang_resize()

                        $(window).on('resize', chart_bidang_resize)
                        $('.sidebartoggler').on('click', chart_bidang_resize)
                    }
                })
            }
</script>

@endsection
