@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">

    <style>
        .fa-marker-icon {
            background: transparent;
            border: none;
        }

        .fa-marker-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fa-icon-bordered {
            font-size: 36px;
            text-shadow:
                0 0 0 2px white,
                0 0 2px white;
        }

        .label-desa {
            font-weight: bold;
            font-size: 12px;
            color: #000;
            text-shadow: 1px 1px 2px #fff;
        }
        #map-container {
            position: relative;
            height: 100%;
            min-height: 500px;
        }

        .legend-box {
            position: absolute;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            font-size: 13px;
            line-height: 1.4;
            max-width: 280px;
            max-height: 400px;
            overflow-y: auto;
        }

        .legend-box h4 {
            margin: 0 0 6px;
            font-size: 14px;
            font-weight: 600;
        }

        .legend-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .legend-list li {
            display: flex;
            align-items: center;
            margin-bottom: 6px;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 3px;
            transition: background-color 0.2s;
        }

        .legend-list li:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .legend-list li input[type="checkbox"] {
            margin-right: 8px;
            cursor: pointer;
            width: 16px;
            height: 16px;
        }

        .legend-color {
            width: 14px;
            height: 14px;
            margin-right: 8px;
            border: 1px solid #000;
            border-radius: 2px;
            flex-shrink: 0;
        }

        .legend-label {
            color: #333;
            flex: 1;
            cursor: pointer;
            font-size: 12px;
        }

        .legend-actions {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
            display: flex;
            gap: 6px;
            justify-content: space-between;
        }

        .legend-actions button {
            font-size: 11px;
            padding: 4px 8px;
        }

        .legend-wilayah-box {
            position: absolute;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.85);
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            font-size: 13px;
            line-height: 1.4;
            max-width: 200px;
        }

        .legend-wilayah-box h4 {
            margin: 0 0 6px;
            font-size: 14px;
            font-weight: 600;
        }

        .legend-wilayah-item {
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }

        .legend-wilayah-color {
            width: 14px;
            height: 14px;
            margin-right: 8px;
            border: 1px solid #000;
            border-radius: 2px;
        }

        .legend-wilayah-label {
            color: #333;
            font-size: 12px;
        }

        .map-loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.85);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(3px);
            transition: opacity 0.3s;
        }

        .map-loading-spinner {
            background: white;
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            font-size: 16px;
            font-weight: 500;
            min-width: 280px;
        }

        .map-loading-spinner i {
            font-size: 40px;
            color: #007bff;
        }

        .map-loading-text {
            font-size: 16px;
            color: #333;
            margin-bottom: 5px;
        }

        .map-loading-progress {
            font-size: 14px;
            color: #666;
            background: #f5f5f5;
            padding: 5px 15px;
            border-radius: 20px;
            width: 100%;
            text-align: center;
        }

        .map-loading-bar {
            width: 100%;
            height: 6px;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 5px;
        }

        .map-loading-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #007bff, #00d4ff);
            border-radius: 3px;
            transition: width 0.3s ease;
            width: 0%;
        }

        .badge.cursor-pointer {
            cursor: pointer;
            margin-right: 5px;
            margin-bottom: 5px;
            display: inline-block;
        }

        #detail_map {
            height: 300px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .wilayah-list {
            scrollbar-width: thin;
            scrollbar-color: #c0c0c0 #f0f0f0;
            max-height: 350px;
            overflow-y: auto;
        }

        .wilayah-list::-webkit-scrollbar {
            width: 6px;
        }

        .wilayah-list::-webkit-scrollbar-track {
            background: #f0f0f0;
        }

        .wilayah-list::-webkit-scrollbar-thumb {
            background: #c0c0c0;
            border-radius: 3px;
        }

        .wilayah-list tr {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .wilayah-list tr:hover {
            background-color: #f8f9fa;
        }

        .wilayah-list tr.active {
            background-color: #e3f2fd;
            border-left: 3px solid #0d6efd;
        }

        .wilayah-list .badge-jumlah {
            background-color: #0d6efd;
            color: white;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: normal;
            display: inline-block;
            margin-left: 5px;
        }

        .wilayah-list .btn-zoom {
            opacity: 0;
            transition: opacity 0.2s;
            padding: 4px 8px;
            font-size: 12px;
        }

        .wilayah-list tr:hover .btn-zoom {
            opacity: 1;
        }

        .btn-zoom i {
            font-size: 14px;
        }

        .wilayah-list .badge {
            padding: 5px 8px;
            font-size: 11px;
            font-weight: 500;
            min-width: 35px;
            display: inline-block;
        }

        .wilayah-list .badge.bg-success {
            background-color: #28a745 !important;
        }

        .wilayah-list .badge.bg-secondary {
            background-color: #6c757d !important;
        }

        .wilayah-tooltip {
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: normal;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .wilayah-tooltip .jumlah {
            color: #ffc107;
            font-weight: bold;
        }

        .leaflet-control-toggle-batas {
            background: white;
            padding: 6px 10px;
            border-radius: 4px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.4);
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .leaflet-control-toggle-batas i {
            color: #007bff;
        }

        #map {
            height: 100%;
            width: 100%;
        }

        .card.flex-grow-1 {
            display: flex;
            flex-direction: column;
        }

        .card-body.d-flex.flex-column {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .row.flex-grow-1 {
            flex: 1;
            min-height: 0;
        }

        [class*="col-"].h-100 {
            height: 100%;
        }

        .stat-item {
            background: #f8f9fa;
            padding: 8px;
            border-radius: 6px;
            text-align: center;
        }

        .stat-label {
            font-size: 11px;
            color: #6c757d;
            margin-bottom: 2px;
        }

        .stat-value {
            font-size: 16px;
            font-weight: 600;
            color: #212529;
            line-height: 1.2;
        }

        .card[style*="height: 100vh;"] {
            height: 100vh !important;
        }

        /* Style untuk checkbox legend yang tidak dipilih */
        .legend-list li:has(input:not(:checked)) {
            opacity: 0.6;
        }
    </style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card" style="height: 100vh;">
                <div class="card-body d-flex flex-column">
                    <div>
                        <h5 class="card-title">Data Spasial Pekerjaan</h5>
                        <p class="card-title-desc">Data Data Spasial Pekerjaan</p>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <div class="accordion" id="accordionPanelsStayOpenFilter">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                                    <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                                        <i class="fas fa-filter"></i> Filter Data Paket Pekerjaan
                                    </button>
                                  </h2>
                                  <div id="panelsStayOpen-collapseFilter" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-filter">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_skpd">Perangkat Daerah</label>
                                                    <select class="form-control" id="fil_skpd"
                                                        name="fil_skpd"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_program">Program</label>
                                                    <select class="form-control" id="fil_program"
                                                        name="fil_program"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_kegiatan">Kegiatan</label>
                                                    <select class="form-control" id="fil_kegiatan"
                                                        name="fil_kegiatan"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_subkegiatan">Sub Kegiatan</label>
                                                    <select class="form-control" id="fil_subkegiatan"
                                                        name="fil_subkegiatan"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_jenispengadaan">Jenis Pengadaan</label>
                                                    <select class="form-control" id="fil_jenispengadaan"
                                                        name="fil_jenispengadaan"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_metodepengadaan">Metode Pengadaan</label>
                                                    <select class="form-control" id="fil_metodepengadaan"
                                                        name="fil_metodepengadaan"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_sumberdana">Sumber Dana</label>
                                                    <select class="form-control" id="fil_sumberdana"
                                                        name="fil_sumberdana"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_tags">Tags</label>
                                                    <select name="fil_tags[]" class="form-control custom-select" style="width: 100%; height:36px;" id="fil_tags" multiple></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="nama_paket">Nama Paket</label>
                                                    <input type="text" class="form-control" name="nama_paket" id="nama_paket" placeholder="Cari berdasarkan nama paket...">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label class="form-label d-block mb-2">Status Paket</label>

                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_status_semua" name="status_paket" value="semua" checked>
                                                        <label class="form-check-label" for="fil_status_semua">
                                                            Semua
                                                        </label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_status_selesai" name="status_paket" value="1">
                                                        <label class="form-check-label" for="fil_status_selesai">
                                                            Selesai
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_status_belum_selesai" name="status_paket" value="0">
                                                        <label class="form-check-label" for="fil_status_belum_selesai">
                                                            Belum Selesai
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row flex-grow-1">
                        <div class="col-md-4 h-100">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">
                                            <i class="fas fa-map-marked-alt me-2"></i>
                                            Daftar Wilayah Kecamatan
                                        </h5>
                                        <div>
                                            <span class="badge bg-primary me-2" id="total-wilayah">0 Kecamatan</span>
                                            <span class="badge bg-success" id="total-titik">0 Titik</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-0 d-flex flex-column">
                                    <div class="p-3 border-bottom">
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="search-wilayah" placeholder="Cari kecamatan...">
                                                    <button class="btn btn-outline-secondary" type="button" id="btn-reset-search">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <select class="form-select" id="filter-jumlah">
                                                    <option value="semua">Semua Kecamatan</option>
                                                    <option value="terbanyak">Terbanyak ke Sedikit</option>
                                                    <option value="tersedikit">Tersedikit ke Banyak</option>
                                                    <option value="berisi">Hanya yang Berisi Data</option>
                                                    <option value="kosong">Hanya yang Kosong</option>
                                                </select>
                                            </div>
                                            <div class="col-12 mt-2">
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-outline-primary btn-sm flex-fill" id="btn-toggle-batas">
                                                        <i class="fas fa-eye"></i> Toggle Batas
                                                    </button>
                                                    <button class="btn btn-outline-success btn-sm flex-fill" id="btn-reset-peta">
                                                        <i class="fas fa-globe"></i> Reset Peta
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="wilayah-list flex-grow-1">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light sticky-top">
                                                <tr>
                                                    <th style="width: 50px;">No</th>
                                                    <th>Kecamatan</th>
                                                    <th style="width: 80px;" class="text-center">Jumlah</th>
                                                    <th style="width: 70px;" class="text-center">Aksi</th>
                                                 </tr>
                                            </thead>
                                            <tbody id="wilayah-table-body">
                                                 <tr>
                                                    <td colspan="4" class="text-center py-4 text-muted">
                                                        <i class="fas fa-spinner fa-spin me-2"></i>Memuat data wilayah...
                                                     </td>
                                                 </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="p-3 border-top bg-light">
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <div class="d-flex justify-content-between small mb-1">
                                                    <span class="text-muted">Total Kecamatan:</span>
                                                    <span class="fw-bold" id="stat-total-kecamatan">0</span>
                                                </div>
                                                <div class="d-flex justify-content-between small">
                                                    <span class="text-muted">Berisi Data:</span>
                                                    <span class="fw-bold" id="stat-kecamatan-berisi">0</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="d-flex justify-content-between small mb-1">
                                                    <span class="text-muted">Total Titik:</span>
                                                    <span class="fw-bold" id="stat-total-titik">0</span>
                                                </div>
                                                <div class="d-flex justify-content-between small">
                                                    <span class="text-muted">Rata-rata:</span>
                                                    <span class="fw-bold" id="stat-rata-rata">0.0</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8 h-100">
                            <div id="map-container" class="h-100">
                                <div id="map" class="h-100"></div>

                                <div id="map-loading-overlay" class="map-loading-overlay" style="display: none;">
                                    <div class="map-loading-spinner">
                                        <i class="fas fa-spinner fa-spin"></i>
                                        <div class="map-loading-text" id="map-loading-text">Memuat data spasial...</div>
                                        <div class="map-loading-bar">
                                            <div class="map-loading-bar-fill" id="map-loading-bar-fill" style="width: 0%;"></div>
                                        </div>
                                        <div class="map-loading-progress" id="map-loading-progress">0% (0/0 titik)</div>
                                    </div>
                                </div>

                                <div class="legend-box">
                                    <h4>
                                        Legenda Jenis Pengadaan
                                        <small class="text-muted" style="font-size: 10px;">(klik untuk filter)</small>
                                    </h4>
                                    <ul class="legend-list" id="legend-list">
                                        @foreach ($jenispengadaan as $item)
                                            <li data-jenis="{{ $item->kodejenispengadaan }}" data-color="{{ $item->color }}">
                                                <input type="checkbox"
                                                    class="legend-checkbox"
                                                    data-jenis="{{ $item->kodejenispengadaan }}"
                                                    value="{{ $item->kodejenispengadaan }}"
                                                    {{ $item->is_active ? 'checked' : '' }}>
                                                <span class="legend-color" style="background: {{ $item->color }};"></span>
                                                <span class="legend-label">{{ $item->uraijenispengadaan }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="legend-actions">
                                        <button class="btn btn-sm btn-outline-primary" id="btn-select-all">Pilih Semua</button>
                                        <button class="btn btn-sm btn-outline-secondary" id="btn-deselect-all">Hapus Semua</button>
                                        <button class="btn btn-sm btn-outline-success" id="btn-apply-filter">Terapkan Filter</button>
                                    </div>
                                </div>

                                <div class="legend-wilayah-box">
                                    <h4>Kepadatan Data per Kecamatan</h4>
                                    <div class="legend-wilayah-item">
                                        <span class="legend-wilayah-color" style="background: #f8f9fa; border: 1px solid #e0e0e0;"></span>
                                        <span class="legend-wilayah-label">0 titik</span>
                                    </div>
                                    <div class="legend-wilayah-item">
                                        <span class="legend-wilayah-color" style="background: #e3f2fd; border: 1px solid #bbdefb;"></span>
                                        <span class="legend-wilayah-label">1 - 24 titik</span>
                                    </div>
                                    <div class="legend-wilayah-item">
                                        <span class="legend-wilayah-color" style="background: #bbdefb; border: 1px solid #90caf9;"></span>
                                        <span class="legend-wilayah-label">25 - 49 titik</span>
                                    </div>
                                    <div class="legend-wilayah-item">
                                        <span class="legend-wilayah-color" style="background: #90caf9; border: 1px solid #64b5f6;"></span>
                                        <span class="legend-wilayah-label">50 - 99 titik</span>
                                    </div>
                                    <div class="legend-wilayah-item">
                                        <span class="legend-wilayah-color" style="background: #64b5f6; border: 1px solid #42a5f5;"></span>
                                        <span class="legend-wilayah-label">100 - 249 titik</span>
                                    </div>
                                    <div class="legend-wilayah-item">
                                        <span class="legend-wilayah-color" style="background: #42a5f5; border: 1px solid #1e88e5;"></span>
                                        <span class="legend-wilayah-label">250 - 499 titik</span>
                                    </div>
                                    <div class="legend-wilayah-item">
                                        <span class="legend-wilayah-color" style="background: #1e88e5; border: 1px solid #0d47a1;"></span>
                                        <span class="legend-wilayah-label">500+ titik</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Detail Paket --}}
@include('executive_summary.spatial.modal_detail_paket')

@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
    <script>
        // Variabel global
        let map = L.map('map').setView([ {{ settings('latitude') }}, {{ settings('longitude') }} ], {{ settings('mapzoom') }}),
            detail_map = null,
            currentRequest = null,
            dataCache = {
                key: null,
                data: null,
                timestamp: null
            },
            CACHE_DURATION = 5 * 60 * 1000,
            resultData = null,
            batasGeojson = null,
            batasLayer = null,
            pointLayers = [],
            wilayahLayer = null,

            // Variabel untuk menyimpan titik per kecamatan
            pointsByKecamatan = {};

        let wilayahData = {
            list: [],
            pointsByKec: {},
            filteredList: [],
            activeKec: null,
            highlightLayer: null
        };

        $(function(){
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            $('#fil_program, #fil_kegiatan, #fil_subkegiatan').select2({
                placeholder: 'Pilih...',
                allowClear: true
            }).prop('disabled', true);

            fil_perangkat_daerah();
            fil_sumberdana();
            fil_jenispengadaan();
            fil_metodepengadaan();
            fil_tag();

            // Inisialisasi legend checkbox
            initLegendCheckbox();
            bindLegendEvents();

            loadData();

            $('#nama_paket').on('keydown', function(e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                    loadData();
                }
            });

            $('input[name=status_paket]').off('change').change(function(){
                loadData();
            });

            $('#search-wilayah').on('keyup', function() {
                let search = $(this).val().toLowerCase();

                if (search === '') {
                    wilayahData.filteredList = [...wilayahData.list];
                } else {
                    wilayahData.filteredList = wilayahData.list.filter(k =>
                        k.nama.toLowerCase().includes(search)
                    );
                }

                renderWilayahTable();
            });

            $('#filter-jumlah').on('change', function() {
                let filter = $(this).val();
                let list = [...wilayahData.list];

                switch(filter) {
                    case 'terbanyak':
                        list.sort((a, b) => b.jumlah - a.jumlah);
                        break;
                    case 'tersedikit':
                        list.sort((a, b) => a.jumlah - b.jumlah);
                        break;
                    case 'berisi':
                        list = list.filter(k => k.jumlah > 0);
                        break;
                    case 'kosong':
                        list = list.filter(k => k.jumlah === 0);
                        break;
                    default:
                        list.sort((a, b) => a.nama.localeCompare(b.nama));
                }

                wilayahData.filteredList = list;
                renderWilayahTable();
            });

            $('#btn-reset-search').on('click', function() {
                $('#search-wilayah').val('');
                $('#filter-jumlah').val('semua');
                wilayahData.filteredList = [...wilayahData.list];
                renderWilayahTable();
            });

            $('#btn-toggle-batas').on('click', function() {
                if (batasLayer && map.hasLayer(batasLayer)) {
                    map.removeLayer(batasLayer);
                    $(this).html('<i class="fas fa-eye-slash"></i> Toggle Batas');
                } else if (batasLayer) {
                    map.addLayer(batasLayer);
                    $(this).html('<i class="fas fa-eye"></i> Toggle Batas');
                }
            });

            $('#btn-reset-peta').on('click', function() {
                if (batasLayer) {
                    map.fitBounds(batasLayer.getBounds());

                    // Sembunyikan semua titik
                    hideAllPoints();

                    // Reset active kecamatan
                    if (wilayahData.activeKec) {
                        $('tr[data-kecamatan="' + wilayahData.activeKec + '"]').removeClass('active');
                        wilayahData.activeKec = null;
                    }

                    // Reset style wilayah
                    if (wilayahLayer) {
                        wilayahLayer.eachLayer(layer => {
                            if (layer.feature?.properties?.kecamatan) {
                                let jml = wilayahData.pointsByKec[layer.feature.properties.kecamatan] || 0;
                                layer.setStyle({
                                    weight: 1,
                                    color: '#343a40',
                                    fillColor: getColorByJumlah(jml),
                                    fillOpacity: 0.5
                                });
                            }
                        });
                    }
                }
            });

            // Apply default filter (Pekerjaan Konstruksi) setelah load
            setTimeout(() => {
                applyJenisPengadaanFilter();
            }, 1000);
        });

        // Fungsi untuk menyembunyikan semua titik
        function hideAllPoints() {
            Object.keys(pointsByKecamatan).forEach(kecamatan => {
                if (pointsByKecamatan[kecamatan] && pointsByKecamatan[kecamatan].layer) {
                    map.removeLayer(pointsByKecamatan[kecamatan].layer);
                }
            });
        }

        // Fungsi untuk menampilkan titik berdasarkan kecamatan
        function showPointsByKecamatan(kecamatan) {
            // Sembunyikan semua titik terlebih dahulu
            hideAllPoints();

            // Cari data kecamatan
            let kecData = wilayahData.list.find(k => k.nama === kecamatan);
            if (!kecData) return;

            // Tampilkan titik untuk kecamatan yang dipilih (jika ada)
            if (pointsByKecamatan[kecamatan] && pointsByKecamatan[kecamatan].layer) {
                map.addLayer(pointsByKecamatan[kecamatan].layer);

                // Zoom ke bounds titik-titik tersebut
                let bounds = pointsByKecamatan[kecamatan].bounds;
                if (bounds && bounds.isValid()) {
                    map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
                } else {
                    // Jika bounds tidak valid, zoom ke wilayah
                    map.fitBounds(kecData.bounds, { maxZoom: 14 });
                }
            } else {
                // Jika tidak ada layer titik, zoom ke wilayah
                map.fitBounds(kecData.bounds, { maxZoom: 14 });
            }
        }

        // Fungsi untuk update tooltip wilayah
        function updateWilayahTooltips() {
            if (wilayahLayer) {
                wilayahLayer.eachLayer(layer => {
                    if (layer.feature?.properties?.kecamatan) {
                        let kecamatan = layer.feature.properties.kecamatan;
                        let jumlah = wilayahData.pointsByKec[kecamatan] || 0;

                        // Update tooltip
                        layer.unbindTooltip();
                        layer.bindTooltip(`
                            <b>${kecamatan}</b><br>
                            Jumlah Data: ${jumlah} titik
                        `, { className: 'wilayah-tooltip' });
                    }
                });
            }
        }

        // ==================== FUNGSI LEGEND CHECKBOX ====================

        // Fungsi untuk menginisialisasi checkbox legend
        function initLegendCheckbox() {
            // Jika tidak ada yang dipilih, default ke Pekerjaan Konstruksi (kode 2)
            if ($('.legend-checkbox:checked').length === 0) {
                $('.legend-checkbox[value="2"]').prop('checked', true);
            }
            // Update style awal
            updateCheckboxStyle();
        }

        // Fungsi untuk update style checkbox
        function updateCheckboxStyle() {
            $('.legend-list li').each(function() {
                let checkbox = $(this).find('.legend-checkbox');
                if (!checkbox.prop('checked')) {
                    $(this).css('opacity', '0.6');
                } else {
                    $(this).css('opacity', '1');
                }
            });
        }

        // Fungsi untuk mendapatkan filter jenis pengadaan dari checkbox
        function getJenisPengadaanFilter() {
            let selected = [];
            $('.legend-checkbox:checked').each(function() {
                selected.push($(this).data('jenis'));
            });
            return selected;
        }

        // Fungsi untuk menerapkan filter jenis pengadaan
        function applyJenisPengadaanFilter() {
            let selectedJenis = getJenisPengadaanFilter();

            if (selectedJenis.length === 0) {
                // Jika tidak ada yang dipilih, tampilkan alert
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak ada jenis pengadaan dipilih',
                    text: 'Silakan pilih minimal satu jenis pengadaan untuk ditampilkan.',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Update filter di select2
            $('#fil_jenispengadaan').val(selectedJenis).trigger('change');

            // ajax change config filter
            $.ajax({
                url: "{{ route('eis.spatial.change-filter') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    jenis_pengadaan: selectedJenis
                },
                success: function(response) {
                    // Handle success response
                },
                error: function(xhr) {
                    // Handle error response
                }
            });

            // Load data dengan filter baru
            loadData();
        }

        // Event handler untuk legend checkbox
        function bindLegendEvents() {
            // Handle checkbox change
            $(document).on('change', '.legend-checkbox', function() {
                updateCheckboxStyle();
            });

            // Handle click pada label
            $(document).on('click', '.legend-label', function() {
                let li = $(this).closest('li');
                let checkbox = li.find('.legend-checkbox');
                checkbox.prop('checked', !checkbox.prop('checked'));
                updateCheckboxStyle();
            });

            // Handle click pada seluruh baris
            $(document).on('click', '.legend-list li', function(e) {
                // Jangan trigger jika klik pada checkbox atau button
                if ($(e.target).is('input') || $(e.target).is('button')) {
                    return;
                }
                let checkbox = $(this).find('.legend-checkbox');
                checkbox.prop('checked', !checkbox.prop('checked'));
                updateCheckboxStyle();
            });

            // Select all
            $('#btn-select-all').off('click').on('click', function() {
                $('.legend-checkbox').prop('checked', true);
                updateCheckboxStyle();
            });

            // Deselect all
            $('#btn-deselect-all').off('click').on('click', function() {
                $('.legend-checkbox').prop('checked', false);
                updateCheckboxStyle();
            });

            // Apply filter
            $('#btn-apply-filter').off('click').on('click', function() {
                applyJenisPengadaanFilter();
            });
        }

        // ==================== FUNGSI FILTER ====================

        fil_perangkat_daerah = function() {
            $('select#fil_skpd').select2({
                placeholder: 'Pilih Perangkat Daerah',
                allowClear: true,
                ajax: {
                    url: "{{ route('eis.spatial.list-skpd') }}",
                    data: function(params) {
                        return {
                            q: params.term || '',
                            edit: ''
                        };
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.kodeskpd,
                                    text: item.kodeskpd + ' - ' + item.uraiskpd
                                };
                            })
                        };
                    },
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(e) {
                let kodeskpd = e.params.data.id;

                $('#fil_program').val(null).trigger('change');
                $('#fil_kegiatan').val(null).trigger('change');
                $('#fil_subkegiatan').val(null).trigger('change');

                $('#fil_program').prop('disabled', false);
                fil_program(kodeskpd);

                loadData();
            }).off('select2:unselect').on('select2:unselect', function() {
                $('#fil_program').val(null).trigger('change');
                $('#fil_kegiatan').val(null).trigger('change');
                $('#fil_subkegiatan').val(null).trigger('change');
                $('#fil_program, #fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

                loadData();
            }).val(null).trigger('change');
        };

        fil_program = function(kodeskpd) {
            $('select#fil_program').select2({
                placeholder: 'Pilih Program',
                allowClear: true,
                ajax: {
                    url: "{{ route('eis.spatial.list-program') }}",
                    data: function(params) {
                        return {
                            q: params.term || '',
                            edit: '',
                            kodeskpd: kodeskpd
                        };
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.kodeprogram,
                                    text: item.kodeprogram + ' - ' + item.uraiprogram,
                                    kodeskpd: item.kodeskpd,
                                    kodebidang: item.kodebidang
                                };
                            })
                        };
                    },
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(e) {
                let kodeskpd = e.params.data.kodeskpd;
                let kodebidang = e.params.data.kodebidang;
                let kodeprogram = e.params.data.id;

                $('#fil_kegiatan').val(null).trigger('change');
                $('#fil_subkegiatan').val(null).trigger('change');

                $('#fil_kegiatan').prop('disabled', false);
                fil_kegiatan(kodeskpd, kodebidang, kodeprogram);

                loadData();
            }).off('select2:unselect').on('select2:unselect', function() {
                $('#fil_kegiatan').val(null).trigger('change');
                $('#fil_subkegiatan').val(null).trigger('change');
                $('#fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

                loadData();
            }).val(null).trigger('change');
        };

        fil_kegiatan = function(kodeskpd, kodebidang, kodeprogram) {
            $('select#fil_kegiatan').select2({
                placeholder: 'Pilih Kegiatan',
                allowClear: true,
                ajax: {
                    url: "{{ route('eis.spatial.list-kegiatan') }}",
                    data: function(params) {
                        return {
                            q: params.term || '',
                            edit: '',
                            kodeskpd: kodeskpd,
                            kodebidang: kodebidang,
                            kodeprogram: kodeprogram
                        };
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.kodekegiatan,
                                    text: item.kodekegiatan + ' - ' + item.uraikegiatan,
                                    kodeskpd: item.kodeskpd,
                                    kodebidang: item.kodebidang,
                                    kodeprogram: item.kodeprogram
                                };
                            })
                        };
                    },
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(e) {
                let kodeskpd = e.params.data.kodeskpd;
                let kodebidang = e.params.data.kodebidang;
                let kodeprogram = e.params.data.kodeprogram;
                let kodekegiatan = e.params.data.id;

                $('#fil_subkegiatan').val(null).trigger('change');
                $('#fil_subkegiatan').prop('disabled', false);
                fil_subkegiatan(kodeskpd, kodebidang, kodeprogram, kodekegiatan);

                loadData();
            }).off('select2:unselect').on('select2:unselect', function() {
                $('#fil_subkegiatan').val(null).trigger('change');
                $('#fil_subkegiatan').prop('disabled', true);

                loadData();
            }).val(null).trigger('change');
        };

        fil_subkegiatan = function(kodeskpd, kodebidang, kodeprogram, kodekegiatan) {
            $('select#fil_subkegiatan').select2({
                placeholder: 'Pilih Sub Kegiatan',
                allowClear: true,
                ajax: {
                    url: "{{ route('eis.spatial.list-subkegiatan') }}",
                    data: function(params) {
                        return {
                            q: params.term || '',
                            edit: '',
                            kodeskpd: kodeskpd,
                            kodebidang: kodebidang,
                            kodeprogram: kodeprogram,
                            kodekegiatan: kodekegiatan
                        };
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.kodesubkegiatan,
                                    text: item.kodesubkegiatan + ' - ' + item.uraisubkegiatan
                                };
                            })
                        };
                    },
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(e) {
                loadData();
            }).off('select2:unselect').on('select2:unselect', function() {
                loadData();
            }).val(null).trigger('change');
        };

        fil_jenispengadaan = function() {
            $('select#fil_jenispengadaan').select2({
                placeholder: 'Pilih Jenis Pengadaan',
                allowClear: true,
                ajax: {
                    url: "{{ route('eis.spatial.list-jenispengadaan') }}",
                    data: function(params) {
                        return {
                            q: params.term || '',
                            edit: ''
                        };
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.kodejenispengadaan,
                                    text: item.uraijenispengadaan
                                };
                            })
                        };
                    },
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(e) {
                // Sinkronkan dengan checkbox legend
                let selectedValue = $(this).val();
                if (selectedValue) {
                    $('.legend-checkbox').prop('checked', false);
                    if (Array.isArray(selectedValue)) {
                        selectedValue.forEach(val => {
                            $(`.legend-checkbox[data-jenis="${val}"]`).prop('checked', true);
                        });
                    } else {
                        $(`.legend-checkbox[data-jenis="${selectedValue}"]`).prop('checked', true);
                    }
                    updateCheckboxStyle();
                }
                loadData();
            }).off('select2:unselect').on('select2:unselect', function() {
                // Reset ke default (Pekerjaan Konstruksi)
                $('.legend-checkbox').prop('checked', false);
                $(`.legend-checkbox[data-jenis="KONSTRUKSI"]`).prop('checked', true);
                updateCheckboxStyle();
                loadData();
            }).val(null).trigger('change');
        };

        fil_metodepengadaan = function() {
            $('select#fil_metodepengadaan').select2({
                placeholder: 'Pilih Metode Pengadaan',
                allowClear: true,
                ajax: {
                    url: "{{ route('eis.spatial.list-metodepengadaan') }}",
                    data: function(params) {
                        return {
                            q: params.term || '',
                            edit: ''
                        };
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        let results = [];
                        $.each(data.data, function(index, value){
                            let children = [];

                            $.each(value, function(child_index, child_value){
                                children.push({
                                    id: child_index,
                                    text: child_value
                                });
                            });

                            results.push({
                                text: index == 'SWA' ? 'Swakelola' : (index == 'PENYEDIA' ? 'Penyedia' : 'Lainnya'),
                                children: children
                            });
                        });

                        return {
                            results: results
                        };
                    },
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(e) {
                loadData();
            }).off('select2:unselect').on('select2:unselect', function() {
                loadData();
            }).val(null).trigger('change');
        };

        fil_sumberdana = function() {
            $('select#fil_sumberdana').select2({
                placeholder: 'Pilih Sumber Dana',
                allowClear: true,
                ajax: {
                    url: "{{ route('eis.spatial.list-sumberdana') }}",
                    data: function(params) {
                        return {
                            q: params.term || '',
                            edit: ''
                        };
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.kodesumberdana,
                                    text: item.uraisumberdana
                                };
                            })
                        };
                    },
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(e) {
                loadData();
            }).off('select2:unselect').on('select2:unselect', function() {
                loadData();
            }).val(null).trigger('change');
        };

        fil_tag = function(){
            $('select#fil_tags').select2({
                placeholder: 'Pilih Tag',
                allowClear: true,
                multiple: true,
                ajax: {
                    url: "{{ route('eis.spatial.list-tag') }}",
                    data: function(params) {
                        return {
                            q: params.term || '',
                            edit: ''
                        };
                    },
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(group) {
                                return {
                                    text: group.text,
                                    children: $.map(group.children, function(child) {
                                        return {
                                            id: child.id,
                                            text: child.text
                                        };
                                    })
                                };
                            })
                        };
                    },
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(e) {
                loadData();
            }).off('select2:unselect').on('select2:unselect', function() {
                loadData();
            }).val(null).trigger('change');
        };

        // ==================== FUNGSI UTAMA LOAD DATA ====================

        loadData = function() {
            // Ambil filter dari legend
            let selectedJenisFromLegend = getJenisPengadaanFilter();

            // Jika tidak ada yang dipilih dari legend, gunakan filter dari select2
            let jenisPengadaanValue = selectedJenisFromLegend.length > 0 ?
                                      selectedJenisFromLegend :
                                      $('#fil_jenispengadaan').val();

            let filterKey = JSON.stringify({
                kodeskpd: $('#fil_skpd').val(),
                kodeprogram: $('#fil_program').val(),
                kodekegiatan: $('#fil_kegiatan').val(),
                kodesubkegiatan: $('#fil_subkegiatan').val(),
                kodesumberdana: $('#fil_sumberdana').val(),
                kodemetodepengadaan: $('#fil_metodepengadaan').val(),
                kodejenispengadaan: jenisPengadaanValue,
                tags: $('#fil_tags').val(),
                nama_paket: $('#nama_paket').val(),
                status_paket: $('input[name=status_paket]:checked').val()
            });

            if (dataCache.key === filterKey &&
                dataCache.data &&
                (Date.now() - dataCache.timestamp) < CACHE_DURATION) {
                processDataFromCache(dataCache.data);
                return;
            }

            Pace.start();

            $('#map-loading-overlay').fadeIn(200);
            $('#map-loading-text').text('Memuat data spasial...');
            $('#map-loading-progress').text('0% (0/0 titik)');
            $('#map-loading-bar-fill').css('width', '0%');

            if (map != null) {
                clearLayers();
            }

            if (currentRequest) {
                currentRequest.abort();
            }

            currentRequest = $.ajax({
                method: 'get',
                url: "{{ route('eis.spatial.data') }}",
                data: {
                    kodeskpd: $('#fil_skpd').val(),
                    kodeprogram: $('#fil_program').val(),
                    kodekegiatan: $('#fil_kegiatan').val(),
                    kodesubkegiatan: $('#fil_subkegiatan').val(),
                    kodesumberdana: $('#fil_sumberdana').val(),
                    kodemetodepengadaan: $('#fil_metodepengadaan').val(),
                    kodejenispengadaan: jenisPengadaanValue,
                    tags: $('#fil_tags').val(),
                    nama_paket: $('#nama_paket').val(),
                    ...($('input[name=status_paket]:checked').val() && $('input[name=status_paket]:checked').val() !== 'semua'
                        ? { status_paket: $('input[name=status_paket]:checked').val() }
                        : {})
                },
                success: function(result) {
                    resultData = result.data;

                    dataCache = {
                        key: filterKey,
                        data: result,
                        timestamp: Date.now()
                    };

                    processData(result);
                },
                error: function(xhr, status, error) {
                    if (status !== 'abort') {
                        $('#map-loading-overlay').fadeOut(300);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal memuat data',
                            text: 'Terjadi kesalahan koneksi. Silakan coba lagi.',
                        });
                    }
                    Pace.stop();
                },
                complete: function() {
                    currentRequest = null;
                }
            });
        };

        function clearLayers() {
            if (batasLayer) {
                map.removeLayer(batasLayer);
                batasLayer = null;
            }
            if (wilayahLayer) {
                map.removeLayer(wilayahLayer);
                wilayahLayer = null;
            }

            // Hapus semua titik dari peta
            hideAllPoints();

            // Reset pointsByKecamatan
            pointsByKecamatan = {};

            pointLayers = [];
        }

        function processDataFromCache(result) {
            Pace.start();
            $('#map-loading-overlay').fadeIn(200);

            resultData = result.data;

            clearLayers();

            processData(result);
        }

        function processData(result) {
            if (result.status == 'success') {

                let totalFeatures = 0;
                let paketList = [];

                result.data.forEach(paket => {
                    try {
                        let featurecollection = JSON.parse(paket.lokasi_b);
                        if (featurecollection.features && featurecollection.features.length > 0) {
                            totalFeatures += featurecollection.features.length;
                            paketList.push({
                                ...paket,
                                featurecollection: featurecollection
                            });
                        }
                    } catch(e) {

                    }
                });

                if (totalFeatures === 0) {
                    $('#map-loading-text').text('Tidak ada data titik koordinat');
                    setTimeout(() => {
                        loadBatasAdministrasi(result.batas_administrasi, true);
                    }, 500);
                    return;
                }

                let processedFeatures = 0;

                // Reset pointsByKecamatan
                pointsByKecamatan = {};

                function processNextBatch() {
                    if (paketList.length === 0) {
                        $('#map-loading-text').text('Memuat batas administrasi...');
                        loadBatasAdministrasi(result.batas_administrasi, false);

                        // Hitung data wilayah setelah semua titik dimuat
                        setTimeout(() => {
                            if (batasGeojson && resultData) {
                                calculatePointsByWilayah(batasGeojson, resultData);
                            }
                        }, 1000);

                        return;
                    }

                    let paket = paketList.shift();

                    try {
                        // Tambahkan properti ke setiap feature
                        paket.featurecollection.features.forEach(feature => {
                            feature.properties = {
                                kodeskpd: paket.kodeskpd,
                                kodebidang: paket.kodebidang,
                                kodeprogram: paket.kodeprogram,
                                kodekegiatan: paket.kodekegiatan,
                                kodesubkegiatan: paket.kodesubkegiatan,
                                kodepekerjaan: paket.kodepekerjaan,
                                uraipekerjaan: paket.uraipekerjaan,
                                point_color: paket.point_color || '#007bff',
                                detail_url: paket.detail
                            };
                        });

                        // Buat layer GeoJSON untuk paket ini
                        let pointLayer = L.geoJSON(paket.featurecollection, {
                            pointToLayer: function(feature, latlng) {
                                const color = feature.properties.point_color;
                                const html = `
                                    <div class="fa-marker-wrapper">
                                        <i class="fas fa-map-marker-alt fa-icon-bordered" style="color: ${color};"></i>
                                    </div>`;
                                return L.marker(latlng, {
                                    icon: L.divIcon({
                                        className: 'fa-marker-icon',
                                        html: html,
                                        iconSize: [36, 36],
                                        iconAnchor: [18, 36]
                                    })
                                });
                            },
                            onEachFeature: function(feature, layer) {
                                layer.bindTooltip(feature.properties.uraipekerjaan, {
                                    offset: [0, 12],
                                    direction: 'right'
                                });
                                layer.on('click', function() {
                                    detail(feature.properties.kodeskpd, feature.properties.detail_url);
                                });
                            }
                        });

                        // JANGAN TAMBAHKAN KE MAP SEKARANG
                        // Simpan di pointLayers untuk digunakan nanti
                        pointLayers.push(pointLayer);

                        processedFeatures += paket.featurecollection.features.length;
                        let progress = Math.round((processedFeatures / totalFeatures) * 100);

                        $('#map-loading-progress').text(`${progress}% (${processedFeatures}/${totalFeatures} titik)`);
                        $('#map-loading-bar-fill').css('width', progress + '%');

                        setTimeout(processNextBatch, 5);

                    } catch(e) {

                        setTimeout(processNextBatch, 5);
                    }
                }

                $('#map-loading-text').text('Memuat data titik koordinat...');
                processNextBatch();

            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal memuat data',
                    text: result.message || 'Silakan coba lagi.',
                });
                $('#map-loading-overlay').fadeOut(300);
                Pace.stop();
            }
        }

        function loadBatasAdministrasi(batasData, noData = false) {
            if (batasData) {
                try {
                    batasGeojson = JSON.parse(batasData);

                    batasLayer = L.geoJSON(batasGeojson, {
                        style: function(feature) {
                            return {
                                color: "#343a40",
                                weight: 1.5,
                                opacity: 0.9,
                                fill: false
                            };
                        },
                        onEachFeature: function(feature, layer) {
                            layer.on({
                                click: () => map.fitBounds(layer.getBounds(), { maxZoom: 15 }),
                                mouseover: () => layer.setStyle({ weight: 3, color: '#000' }),
                                mouseout: () => layer.setStyle({ weight: 1.5, color: "#343a40" })
                            });
                        }
                    }).addTo(map);

                    if (noData) {
                        renderEmptyWilayahTable(batasGeojson);
                        createWilayahVisualization(batasGeojson, {});
                    }

                    const labelLayer = L.layerGroup();
                    batasGeojson.features.forEach(feature => {
                        if (feature.geometry?.type === 'Polygon' && feature.properties?.kecamatan) {
                            const center = getPolygonCenter(feature.geometry.coordinates[0]);
                            L.marker(center, {
                                icon: L.divIcon({
                                    className: 'desa-label',
                                    html: `<div class="label-desa">${feature.properties.kecamatan}</div>`,
                                    iconSize: [100, 20]
                                })
                            }).addTo(labelLayer);
                        }
                    });

                    function toggleLabels() {
                        if (map.getZoom() >= 12) map.addLayer(labelLayer);
                        else map.removeLayer(labelLayer);
                    }
                    map.on('zoomend', toggleLabels);
                    toggleLabels();

                    // Fit bounds ke batasLayer saja, tanpa titik
                    map.fitBounds(batasLayer.getBounds());

                } catch (e) {

                }
            }

            setTimeout(() => {
                $('#map-loading-overlay').fadeOut(300);
            }, 500);

            Pace.stop();
        }

        function createWilayahVisualization(batasGeojson, pointsByKec) {
            if (wilayahLayer) {
                map.removeLayer(wilayahLayer);
            }

            wilayahLayer = L.layerGroup();

            batasGeojson.features.forEach(feature => {
                if (feature.geometry?.type === 'Polygon' && feature.properties?.kecamatan) {
                    let kecamatan = feature.properties.kecamatan;
                    let jumlah = pointsByKec[kecamatan] || 0;
                    let fillColor = getColorByJumlah(jumlah);

                    let layer = L.geoJSON(feature, {
                        style: {
                            color: "#343a40",
                            weight: 1,
                            opacity: 0.8,
                            fillColor: fillColor,
                            fillOpacity: 0.5
                        },
                        onEachFeature: function(feature, layer) {
                            layer.on({
                                click: () => highlightKecamatan(kecamatan),
                                mouseover: (e) => {
                                    e.target.setStyle({ weight: 3, color: '#000', fillOpacity: 0.7 });
                                    e.target.bindTooltip(`
                                        <b>${kecamatan}</b><br>
                                        Jumlah Data: ${jumlah} titik
                                    `, { className: 'wilayah-tooltip' }).openTooltip();
                                },
                                mouseout: (e) => {
                                    e.target.setStyle({
                                        weight: 1,
                                        color: '#343a40',
                                        fillColor: fillColor,
                                        fillOpacity: 0.5
                                    });
                                    e.target.closeTooltip();
                                }
                            });
                        }
                    }).addTo(wilayahLayer);
                }
            });

            wilayahLayer.addTo(map);
        }

        function renderEmptyWilayahTable(batasGeojson) {
            wilayahData.list = [];
            wilayahData.pointsByKec = {};

            batasGeojson.features.forEach(feature => {
                if (feature.geometry?.type === 'Polygon' && feature.properties?.kecamatan) {
                    let kecamatan = feature.properties.kecamatan;
                    let latlngs = feature.geometry.coordinates[0].map(coord => [coord[1], coord[0]]);
                    let polygon = L.polygon(latlngs);

                    wilayahData.list.push({
                        nama: kecamatan,
                        kode: feature.properties.kodekec,
                        jumlah: 0,
                        polygon: polygon,
                        feature: feature,
                        bounds: polygon.getBounds()
                    });

                    wilayahData.pointsByKec[kecamatan] = 0;
                }
            });

            wilayahData.list.sort((a, b) => a.nama.localeCompare(b.nama));
            wilayahData.filteredList = [...wilayahData.list];

            renderWilayahTable();
            updateWilayahStats();
        }

        function getPolygonCenter(coords) {
            let x = 0, y = 0;
            coords.forEach(c => {
                x += c[0];
                y += c[1];
            });
            return [y / coords.length, x / coords.length];
        }

        // ==================== FUNGSI WILAYAH ====================

        function calculatePointsByWilayah(batasGeojson, paketData) {


            wilayahData.list = [];
            wilayahData.pointsByKec = {};

            // Reset pointsByKecamatan
            pointsByKecamatan = {};

            let kecamatanPolygons = [];

            // Buat indeks kecamatan
            batasGeojson.features.forEach((feature, index) => {
                if (feature.geometry?.type === 'Polygon' && feature.properties?.kecamatan) {
                    let kecamatan = feature.properties.kecamatan;

                    let latlngs = feature.geometry.coordinates[0].map(coord => [coord[1], coord[0]]);
                    let polygon = L.polygon(latlngs);

                    kecamatanPolygons.push({
                        id: index,
                        nama: kecamatan,
                        kode: feature.properties.kodekec,
                        polygon: polygon,
                        bounds: polygon.getBounds(),
                        feature: feature
                    });

                    wilayahData.pointsByKec[kecamatan] = 0;

                    // Inisialisasi untuk pointsByKecamatan
                    pointsByKecamatan[kecamatan] = {
                        layer: null,
                        bounds: null,
                        features: []
                    };
                }
            });

            // Kumpulkan titik per kecamatan
            paketData.forEach(paket => {
                try {
                    let featurecollection = JSON.parse(paket.lokasi_b);

                    featurecollection.features.forEach(pointFeature => {
                        if (pointFeature.geometry?.type === 'Point') {
                            let point = [pointFeature.geometry.coordinates[1], pointFeature.geometry.coordinates[0]];

                            // Tambahkan properti ke pointFeature
                            pointFeature.properties = {
                                ...pointFeature.properties,
                                kodeskpd: paket.kodeskpd,
                                kodebidang: paket.kodebidang,
                                kodeprogram: paket.kodeprogram,
                                kodekegiatan: paket.kodekegiatan,
                                kodesubkegiatan: paket.kodesubkegiatan,
                                kodepekerjaan: paket.kodepekerjaan,
                                uraipekerjaan: paket.uraipekerjaan,
                                point_color: paket.point_color || '#007bff',
                                detail_url: paket.detail
                            };

                            // Cari kecamatan yang mengandung point ini
                            for (let k of kecamatanPolygons) {
                                if (k.bounds.contains(point)) {
                                    if (L.latLng(point).toBounds(1).intersects(k.polygon.getBounds())) {
                                        if (k.polygon.getBounds().contains(point)) {
                                            if (pointInPolygon(point, k.feature.geometry.coordinates[0])) {
                                                wilayahData.pointsByKec[k.nama]++;

                                                // Tambahkan feature ke pointsByKecamatan
                                                if (!pointsByKecamatan[k.nama].features) {
                                                    pointsByKecamatan[k.nama].features = [];
                                                }
                                                pointsByKecamatan[k.nama].features.push(pointFeature);

                                                break;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    });
                } catch(e) {

                }
            });

            // Buat layer untuk setiap kecamatan yang memiliki titik
            Object.keys(pointsByKecamatan).forEach(kecamatan => {
                if (pointsByKecamatan[kecamatan].features && pointsByKecamatan[kecamatan].features.length > 0) {
                    // Buat GeoJSON untuk kecamatan ini
                    let geojson = {
                        type: "FeatureCollection",
                        features: pointsByKecamatan[kecamatan].features
                    };

                    // Buat layer
                    let layer = L.geoJSON(geojson, {
                        pointToLayer: function(feature, latlng) {
                            const color = feature.properties?.point_color || '#007bff';
                            const html = `
                                <div class="fa-marker-wrapper">
                                    <i class="fas fa-map-marker-alt fa-icon-bordered" style="color: ${color};"></i>
                                </div>`;
                            return L.marker(latlng, {
                                icon: L.divIcon({
                                    className: 'fa-marker-icon',
                                    html: html,
                                    iconSize: [36, 36],
                                    iconAnchor: [18, 36]
                                })
                            });
                        },
                        onEachFeature: function(feature, layer) {
                            layer.bindTooltip(feature.properties?.uraipekerjaan || 'Titik', {
                                offset: [0, 12],
                                direction: 'right'
                            });
                            layer.on('click', function() {
                                if (feature.properties?.detail_url) {
                                    detail(feature.properties.kodeskpd, feature.properties.detail_url);
                                }
                            });
                        }
                    });

                    pointsByKecamatan[kecamatan].layer = layer;
                    pointsByKecamatan[kecamatan].bounds = layer.getBounds();
                }
            });

            wilayahData.list = kecamatanPolygons.map(k => ({
                nama: k.nama,
                kode: k.kode,
                jumlah: wilayahData.pointsByKec[k.nama] || 0,
                polygon: k.polygon,
                feature: k.feature,
                bounds: k.bounds
            }));

            wilayahData.list.sort((a, b) => a.nama.localeCompare(b.nama));
            wilayahData.filteredList = [...wilayahData.list];

            createWilayahVisualization(batasGeojson, wilayahData.pointsByKec);
            updateWilayahTooltips();

            renderWilayahTable();
            updateWilayahStats();
        }

        function pointInPolygon(point, polygon) {
            let x = point[1], y = point[0];
            let inside = false;

            for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
                let xi = polygon[i][0], yi = polygon[i][1];
                let xj = polygon[j][0], yj = polygon[j][1];

                let intersect = ((yi > y) != (yj > y))
                    && (x < (xj - xi) * (y - yi) / (yj - yi) + xi);
                if (intersect) inside = !inside;
            }

            return inside;
        }

        function renderWilayahTable() {
            let tbody = $('#wilayah-table-body');
            let list = wilayahData.filteredList;

            if (list.length === 0) {
                tbody.html(`
                     <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            <i class="fas fa-search me-2"></i>Tidak ada kecamatan yang cocok
                         </td>
                     </tr>
                `);
                return;
            }

            let html = '';
            list.forEach((item, index) => {
                let isActive = wilayahData.activeKec === item.nama ? 'active' : '';
                let jumlahBadge = item.jumlah > 0
                    ? `<span class="badge bg-success rounded-pill">${item.jumlah}</span>`
                    : `<span class="badge bg-secondary rounded-pill">0</span>`;

                html += `
                    <tr class="${isActive}" data-kecamatan="${item.nama}" data-index="${index}">
                        <td>${index + 1}</td>
                        <td>
                            ${item.nama}
                            ${item.jumlah > 0 ?
                                `<span class="badge-jumlah ms-2">${item.jumlah} titik</span>` :
                                ''}
                        </td>
                        <td class="text-center">
                            ${jumlahBadge}
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary btn-zoom"
                                    onclick="zoomToKecamatan('${item.nama}')"
                                    title="Zoom ke wilayah">
                                <i class="fas fa-search-plus"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            tbody.html(html);

            $('.wilayah-list tr').off('click').on('click', function() {
                let kecamatan = $(this).data('kecamatan');
                highlightKecamatan(kecamatan);
            });
        }

        function updateWilayahStats() {
            let totalKecamatan = wilayahData.list.length;
            let totalTitik = Object.values(wilayahData.pointsByKec).reduce((a, b) => a + b, 0);
            let kecamatanBerisi = wilayahData.list.filter(w => w.jumlah > 0).length;
            let rataRata = totalKecamatan > 0 ? (totalTitik / totalKecamatan).toFixed(1) : 0;

            $('#total-wilayah').text(`${totalKecamatan} Kecamatan`);
            $('#total-titik').text(`${totalTitik} Titik`);

            $('#stat-total-kecamatan').text(totalKecamatan);
            $('#stat-kecamatan-berisi').text(kecamatanBerisi);
            $('#stat-total-titik').text(totalTitik);
            $('#stat-rata-rata').text(rataRata);
        }

        function getColorByJumlah(jumlah) {
            if (jumlah === 0) return '#f8f9fa';
            if (jumlah < 25) return '#e3f2fd';
            if (jumlah < 50) return '#bbdefb';
            if (jumlah < 100) return '#90caf9';
            if (jumlah < 250) return '#64b5f6';
            if (jumlah < 500) return '#42a5f5';
            return '#1e88e5';
        }

        function highlightKecamatan(kecamatan) {
            // Hapus highlight sebelumnya
            if (wilayahData.activeKec) {
                $('tr[data-kecamatan="' + wilayahData.activeKec + '"]').removeClass('active');
            }

            wilayahData.activeKec = kecamatan;
            $('tr[data-kecamatan="' + kecamatan + '"]').addClass('active');

            // Cari data kecamatan
            let kecData = wilayahData.list.find(k => k.nama === kecamatan);
            if (!kecData) return;

            // Tampilkan titik untuk kecamatan yang dipilih (jika ada)
            if (wilayahData.pointsByKec[kecamatan] > 0) {
                showPointsByKecamatan(kecamatan);
            } else {
                // Jika tidak ada titik, sembunyikan semua titik
                hideAllPoints();

                // Zoom ke batas wilayah kecamatan
                map.fitBounds(kecData.bounds, { maxZoom: 14 });
            }

            // Reset style semua layer wilayah
            if (wilayahLayer) {
                wilayahLayer.eachLayer(layer => {
                    if (layer.feature?.properties?.kecamatan === kecamatan) {
                        layer.setStyle({ weight: 4, color: '#ff0000', fillOpacity: 0.7 });
                    } else if (layer.feature?.properties?.kecamatan) {
                        let jml = wilayahData.pointsByKec[layer.feature.properties.kecamatan] || 0;
                        layer.setStyle({
                            weight: 1,
                            color: '#343a40',
                            fillColor: getColorByJumlah(jml),
                            fillOpacity: 0.5
                        });
                    }
                });
            }
        }

        window.zoomToKecamatan = function(kecamatan) {
            highlightKecamatan(kecamatan);
        };

        // ==================== FUNGSI DETAIL PAKET ====================

        detail = function(data, url) {
            Pace.start();

            $('#placeholder_detail_paket').show();
            $('#detail_paket_show').hide();

            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res.status == 'success') {
                        $('#placeholder_detail_paket').hide();
                        $('#detail_paket_show').show();

                        $('span#pd_view_detail').text(res.data.paket.skpd?.uraiskpd || '-');
                        $('span#bidang_view_detail').text(res.data.paket.bidang?.uraibidang || '-');
                        $('span#program_view_detail').text(res.data.paket.program?.uraiprogram || '-');
                        $('span#kegiatan_view_detail').text(res.data.paket.kegiatan?.uraikegiatan || '-');
                        $('span#subkegiatan_view_detail').text(res.data.paket.subkegiatan?.uraisubkegiatan || '-');
                        $('span#namapaket_view_detail').text(res.data.paket.pekerjaan?.uraipekerjaan_str || '-');
                        $('span#volume_view_detail').text(res.data.paket.pekerjaan?.volume || '-');
                        $('span#spesifikasi_view_detail').text(res.data.paket.pekerjaan?.spesifikasi || '-');

                        let lokasiText = res.data.paket.lokasi?.detail_lokasi || '';
                        if (res.data.paket.lokasi?.uraikabkot) lokasiText += ', ' + res.data.paket.lokasi.uraikabkot;
                        if (res.data.paket.lokasi?.uraiprov) lokasiText += ', ' + res.data.paket.lokasi.uraiprov;
                        $('span#lokasi_view_detail').text(lokasiText || '-');

                        $('span#jenispengadaan_view_detail').text(res.data.paket.jenispengadaan?.uraijenispengadaan || '-');

                        let metodeText = res.data.paket.metodepengadaan?.metodepengadaan || '';
                        if (res.data.paket.metodepengadaan?.uraimetodepengadaan) {
                            metodeText += ' ( ' + res.data.paket.metodepengadaan.uraimetodepengadaan + ' )';
                        }
                        $('span#metodepengadaan_view_detail').text(metodeText || '-');
                        
                        // $('span#sumberdana_view_detail').text(res.data.paket.sumberdana?.uraisumberdana || '-');
                        $('span#sumberdana_view_detail').html(res.data.paket.sumberdana.uraisumberdana.split(';').join('<br>'));
                        $('span#pagu_view_detail').text(money(res.data.paket.pekerjaan?.pagu || 0));
                        $('span#tanggalkebutuhan_view_detail').text(res.data.paket.tanggalkebutuhan?.tanggalkebutuhan_str || '-');
                        $('span#tanggalpekerjaan_view_detail').text(res.data.paket.tanggalpekerjaan?.tanggalpekerjaan_str || '-');
                        $('span#tanggalpemilihan_view_detail').text(res.data.paket.tanggalpemilihan?.tanggalpemilihan_str || '-');

                        function updateStatus(selector, status) {
                            const icon = status == 1
                                ? '<i class="fas fa-check text-success"></i>'
                                : '<i class="fas fa-times text-danger"></i>';
                            $(selector).html(icon);
                        }

                        updateStatus('span#pradipa_view_detail', res.data.paket.pekerjaan?.status_pradipa);
                        updateStatus('span#dak_view_detail', res.data.paket.pekerjaan?.status_dak);
                        updateStatus('span#pdn_view_detail', res.data.paket.pekerjaan?.status_pdn);
                        updateStatus('span#ukm_view_detail', res.data.paket.pekerjaan?.status_ukm);
                        updateStatus('span#proyek_strategis_view_detail', res.data.paket.pekerjaan?.status_proyekstrategis);

                        let tbody = $('tbody', 'table#rekening_view_detail');
                        tbody.html('疾:<td class="text-center">Tidak Ada Data Rekening</td> </tr>');

                        if (res.data.rekening && res.data.rekening.length > 0) {
                            let rekening_view_detail_tr = '';
                            $.each(res.data.rekening, function(_, item) {
                                if (item.pagu_paket != 0) {
                                    const jumlah = money(item.pagu || 0),
                                        dipakai = money(item.pagu_paket || 0),
                                        dipakai_paket_lain = money(item.pagu_paket_lain || 0),
                                        sisa = money(item.sisa || 0);

                                    rekening_view_detail_tr += `
                                        <tr>
                                            <td>
                                                <span class="fs-6">${item.kode || ''} - ${item.urai || ''}</span><br>
                                                <span class="badge bg-success cursor-pointer" data-toggle="tooltip" title="${jumlah}">
                                                    Jumlah (Rp) : <b>${jumlah}</b>
                                                </span>
                                                <span class="badge bg-primary cursor-pointer" data-toggle="tooltip" title="${dipakai}">
                                                    Digunakan (Rp) : <b>${dipakai}</b>
                                                </span>
                                                <span class="badge bg-warning text-white cursor-pointer" data-toggle="tooltip" title="${dipakai_paket_lain}">
                                                    Digunakan Paket Lain (Rp) : <b>${dipakai_paket_lain}</b>
                                                </span>
                                                <span class="badge bg-danger cursor-pointer" data-toggle="tooltip" title="${sisa}">
                                                    Sisa (Rp): <b>${sisa}</b>
                                                </span>
                                             </td>
                                         </tr>
                                    `;
                                }
                            });

                            if (rekening_view_detail_tr !== '') {
                                tbody.html(rekening_view_detail_tr);
                            }
                        }

                        if (detail_map == null) {
                            detail_map = L.map('detail_map', {
                                center: [{{ settings('latitude') }}, {{ settings('longitude') }}],
                                zoom: {{ settings('mapzoom') }},
                                preferCanvas: true
                            });

                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; OpenStreetMap contributors'
                            }).addTo(detail_map);
                        } else {
                            detail_map.eachLayer(function(layer) {
                                if (!(layer instanceof L.TileLayer)) {
                                    detail_map.removeLayer(layer);
                                }
                            });
                        }

                        let batasAdminLayer = null;
                        if (res.data.batas_administrasi) {
                            try {
                                batasAdminLayer = L.geoJSON(JSON.parse(res.data.batas_administrasi), {
                                    style: {
                                        color: "#444",
                                        weight: 2,
                                        fill: false
                                    },
                                    interactive: true,
                                    onEachFeature: function (feature, layer) {
                                        if (layer.pm) layer.pm.disable();
                                        layer.on({
                                            mouseover: function (e) {
                                                e.target.setStyle({
                                                    weight: 3,
                                                    color: '#ff7800',
                                                    fillOpacity: 0
                                                });
                                            },
                                            mouseout: function (e) {
                                                batasAdminLayer.resetStyle(e.target);
                                            },
                                            click: function (e) {
                                                detail_map.fitBounds(e.target.getBounds());
                                            }
                                        });
                                    }
                                }).addTo(detail_map);
                            } catch (err) {

                            }
                        }

                        let lokasiLayer = null;
                        let lokasiValid = false;

                        if (res.data.paket.lokasi?.lokasi_b) {
                            try {
                                let geojsonData = JSON.parse(res.data.paket.lokasi.lokasi_b);
                                lokasiLayer = L.geoJSON(geojsonData, {
                                    style: {
                                        color: '#ff7800',
                                        weight: 3,
                                        fillColor: '#ff7800',
                                        fillOpacity: 0.2
                                    }
                                }).addTo(detail_map);
                                lokasiValid = lokasiLayer.getBounds().isValid();
                            } catch (err) {

                            }
                        }

                        $('#detailPaketModal').off('shown.bs.modal').on('shown.bs.modal', function () {
                            detail_map.invalidateSize();

                            if (lokasiValid) {
                                detail_map.fitBounds(lokasiLayer.getBounds(), { padding: [20, 20] });
                            } else if (batasAdminLayer) {
                                detail_map.fitBounds(batasAdminLayer.getBounds());
                            }
                        }).modal('show');

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal memuat data',
                            text: res.message || 'Silakan coba lagi.',
                        });
                        $('#detailPaketModal').modal('hide');
                    }
                    Pace.stop();
                },
                error: function(xhr, status, error) {
                    let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi kesalahan',
                        text: errorMessage,
                    });
                    $('#detailPaketModal').modal('hide');
                    Pace.stop();
                }
            });
        }
    </script>
@endsection
