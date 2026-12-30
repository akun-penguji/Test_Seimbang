<form action="" method="POST" class="xform" id="koordinatForm" enctype="multipart/form-data">
    <div class="modal fade" id="koordinatModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content" id="content_koordinat">
                <div class="modal-header bg-light">
                    <h5 class="modal-title align-self-center fw-bold" id="koordinatlabel">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i> 
                        Titik Koordinat Pekerjaan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body" style="background-color: #f8f9fa;">
                    @csrf
                    @method('put')

                    <style>
                        /* Custom styling untuk modal koordinat */
                        .coord-card {
                            border: none;
                            border-radius: 12px;
                            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
                            margin-bottom: 20px;
                            overflow: hidden;
                        }
                        
                        .coord-card .card-header {
                            background-color: #fff;
                            border-bottom: 1px solid rgba(0,0,0,0.08);
                            padding: 12px 20px;
                            font-weight: 600;
                        }
                        
                        .coord-card .card-header h6 {
                            margin: 0;
                            display: flex;
                            align-items: center;
                            gap: 8px;
                        }
                        
                        .coord-card .card-body {
                            background-color: #fff;
                            padding: 20px;
                        }
                        
                        .coord-badge {
                            padding: 6px 12px;
                            border-radius: 20px;
                            font-size: 12px;
                            font-weight: 500;
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                        }
                        
                        .coord-badge.marker {
                            background-color: #e7f1ff;
                            color: #0d6efd;
                        }
                        
                        .coord-badge.polygon {
                            background-color: #e8f5e9;
                            color: #198754;
                        }
                        
                        .coord-badge.polyline {
                            background-color: #fff3e0;
                            color: #ffc107;
                        }
                        
                        .coord-table {
                            font-size: 13px;
                        }
                        
                        .coord-table thead th {
                            background-color: #f8f9fa;
                            color: #495057;
                            font-weight: 600;
                            font-size: 12px;
                            text-transform: uppercase;
                            letter-spacing: 0.3px;
                            padding: 10px 8px;
                            border-bottom: 2px solid #dee2e6;
                        }
                        
                        .coord-table tbody td {
                            padding: 10px 8px;
                            vertical-align: middle;
                        }
                        
                        .coord-table tbody tr:hover {
                            background-color: #f8f9fa;
                        }
                        
                        .coord-code {
                            background-color: #f1f3f5;
                            padding: 4px 8px;
                            border-radius: 6px;
                            font-family: 'Courier New', monospace;
                            font-size: 12px;
                            color: #d63384;
                            display: inline-block;
                        }
                        
                        .coord-preview {
                            background-color: #f8f9fa;
                            border-radius: 8px;
                            padding: 8px 12px;
                            font-family: 'Courier New', monospace;
                            font-size: 12px;
                            color: #495057;
                            border-left: 3px solid #6c757d;
                            white-space: nowrap;
                            overflow-x: auto;
                            max-width: 300px;
                        }
                        
                        .coord-preview.marker-preview {
                            border-left-color: #0d6efd;
                        }
                        
                        .coord-preview.polygon-preview {
                            border-left-color: #198754;
                        }
                        
                        .coord-preview.polyline-preview {
                            border-left-color: #ffc107;
                        }
                        
                        .btn-coord-action {
                            padding: 4px 8px;
                            font-size: 12px;
                            border-radius: 6px;
                            transition: all 0.2s;
                        }
                        
                        .btn-coord-action:hover {
                            transform: translateY(-1px);
                        }
                        
                        .coord-input-group {
                            border: 1px solid #e9ecef;
                            border-radius: 8px;
                            padding: 16px;
                            background-color: #f8f9fa;
                            margin-bottom: 16px;
                        }
                        
                        .coord-input-group label {
                            font-weight: 600;
                            color: #495057;
                            margin-bottom: 8px;
                            display: block;
                        }
                        
                        .coord-help-text {
                            font-size: 11px;
                            color: #6c757d;
                            margin-top: 4px;
                            display: block;
                        }
                        
                        .coord-total-badge {
                            display: inline-flex;
                            align-items: center;
                            padding: 4px 10px;
                            border-radius: 30px;
                            font-size: 12px;
                            font-weight: 500;
                        }
                        
                        .nav-tabs .nav-link {
                            color: #6c757d;
                            font-weight: 500;
                            padding: 10px 16px;
                            border: none;
                            border-bottom: 2px solid transparent;
                        }
                        
                        .nav-tabs .nav-link:hover {
                            border-color: transparent;
                            color: #495057;
                        }
                        
                        .nav-tabs .nav-link.active {
                            color: #0d6efd;
                            background-color: transparent;
                            border-bottom: 2px solid #0d6efd;
                        }
                        
                        .nav-tabs .nav-link i {
                            margin-right: 6px;
                        }
                        
                        .coord-empty-state {
                            padding: 40px 20px;
                            text-align: center;
                            color: #adb5bd;
                        }
                        
                        .coord-empty-state i {
                            font-size: 48px;
                            margin-bottom: 12px;
                            opacity: 0.5;
                        }
                        
                        .coord-detail-modal .modal-content {
                            border-radius: 16px;
                        }
                        
                        .coord-detail-table {
                            max-height: 400px;
                            overflow-y: auto;
                            border: 1px solid #e9ecef;
                            border-radius: 8px;
                        }
                        
                        .coord-detail-table table {
                            margin-bottom: 0;
                        }
                        
                        .coord-detail-table thead th {
                            position: sticky;
                            top: 0;
                            background-color: #f8f9fa;
                            z-index: 10;
                        }
                        
                        .action-group {
                            display: flex;
                            gap: 4px;
                            justify-content: center;
                        }
                        
                        .badge-count {
                            background-color: #e9ecef;
                            color: #495057;
                            padding: 2px 8px;
                            border-radius: 30px;
                            font-size: 11px;
                            font-weight: normal;
                            margin-left: 6px;
                        }
                        
                        .filter-section {
                            background: linear-gradient(145deg, #f8faff 0%, #ffffff 100%);
                            border: 1px solid rgba(37, 99, 235, 0.1);
                            border-radius: 16px;
                            padding: 16px;
                        }
                        
                        .kecamatan-badge {
                            background-color: #e8f0fe;
                            color: #1a4c8c;
                            border-radius: 20px;
                            padding: 4px 12px;
                            font-size: 12px;
                            font-weight: 500;
                            display: inline-block;
                        }
                        
                        .filter-active {
                            border-left: 4px solid #2563eb;
                            background-color: #f0f4ff;
                            padding: 12px;
                            border-radius: 8px;
                        }
                    </style>

                    <!-- Informasi Petunjuk -->
                    <div class="alert alert-info alert-dismissible fade show" role="alert" style="border-radius: 12px; border: none; box-shadow: 0 2px 8px rgba(13,110,253,0.1);">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Petunjuk:</strong> 
                        <ul class="mb-0 mt-1 ps-3">
                            <li>Gunakan tool <span class="coord-badge marker"><i class="fas fa-map-marker-alt"></i> Marker</span> untuk titik, <span class="coord-badge polygon"><i class="fas fa-draw-polygon"></i> Polygon</span> untuk area, atau <span class="coord-badge polyline"><i class="fas fa-slash"></i> Polyline</span> untuk garis</li>
                            <li>Klik objek di peta untuk mengedit atau menghapus</li>
                            <li>Atau input manual koordinat pada form di bawah peta</li>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                    <!-- Bagian Peta -->
                    <div class="coord-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-map text-primary me-2"></i>
                                Visualisasi Peta
                            </h6>
                            <div>
                                <span class="coord-badge marker me-1" id="totalMarkers">
                                    <i class="fas fa-map-marker-alt"></i> <span>0</span> Marker
                                </span>
                                <span class="coord-badge polygon me-1" id="totalPolygons">
                                    <i class="fas fa-draw-polygon"></i> <span>0</span> Polygon
                                </span>
                                <span class="coord-badge polyline" id="totalPolylines">
                                    <i class="fas fa-slash"></i> <span>0</span> Polyline
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-1">
                            <div style="height: 450px; border-radius: 8px; overflow: hidden; border: 2px solid #e9ecef;" id="edit_map"></div>
                        </div>
                        <div class="card-footer bg-light py-2">
                            <small class="text-muted">
                                <i class="fas fa-mouse-pointer me-1"></i> Gunakan tool di pojok kiri atas peta untuk menggambar
                            </small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-5">
                            <!-- Bagian Daftar Kecamatan -->
                            <div class="coord-card filter-section">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-map-marked-alt text-primary me-2"></i>
                                        Daftar Kecamatan
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Search Box -->
                                    <div class="mb-3">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="fas fa-search text-primary"></i>
                                            </span>
                                            <input type="text" class="form-control border-start-0" id="searchKecamatan" 
                                                placeholder="Cari kecamatan..." style="border-left: none;">
                                        </div>
                                        <small class="coord-help-text">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Ketik untuk mencari kecamatan
                                        </small>
                                    </div>

                                    <!-- Info Kecamatan Terpilih -->
                                    <div class="alert alert-info py-2 small d-none mb-3" id="kecamatanInfo" style="border-radius: 8px; background-color: #eef2ff; border: 1px solid #c7d2fe;">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-map-pin text-primary me-2 fs-6"></i>
                                            <span id="kecamatanInfoText" class="text-dark"></span>
                                        </div>
                                    </div>

                                    <!-- Tabel Daftar Kecamatan -->
                                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 8px;">
                                        <table class="table table-sm table-hover coord-table mb-0">
                                            <thead class="sticky-top bg-light">
                                                <tr>
                                                    <th style="width: 50px;">No</th>
                                                    <th>Kecamatan</th>
                                                    <th style="width: 80px;" class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="kecamatanListBody">
                                                <tr>
                                                    <td colspan="3" class="coord-empty-state">
                                                        <i class="fas fa-map-marked-alt"></i>
                                                        <div>Memuat data kecamatan...</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Statistik Kecamatan -->
                                    <div class="row mt-3 g-2">
                                        <div class="col-md-4">
                                            <div class="p-2 bg-light rounded text-center">
                                                <small class="text-muted d-block">Total Kecamatan</small>
                                                <span class="fw-bold fs-6" id="totalKecamatan">0</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-2 bg-light rounded text-center">
                                                <small class="text-muted d-block">Kecamatan Terfilter</small>
                                                <span class="fw-bold fs-6" id="kecamatanTerfilter">-</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-2 bg-light rounded text-center">
                                                <small class="text-muted d-block">Polygon Aktif</small>
                                                <span class="fw-bold fs-6" id="polygonAktif">0</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tombol Reset -->
                                    <div class="mt-3 text-center">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" id="resetKecamatanFilter">
                                            <i class="fas fa-undo-alt me-1"></i>
                                            Reset Filter Kecamatan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-7">
                            <!-- Tab Panel untuk Input Manual -->
                            <div class="coord-card">
                                <div class="card-header">
                                    <ul class="nav nav-tabs card-header-tabs" id="koordinatTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="marker-tab" data-bs-toggle="tab" data-bs-target="#marker" type="button" role="tab">
                                                <i class="fas fa-map-marker-alt text-primary"></i>
                                                Marker
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="polygon-tab" data-bs-toggle="tab" data-bs-target="#polygon" type="button" role="tab">
                                                <i class="fas fa-draw-polygon text-success"></i>
                                                Polygon
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="polyline-tab" data-bs-toggle="tab" data-bs-target="#polyline" type="button" role="tab">
                                                <i class="fas fa-slash text-warning"></i>
                                                Polyline
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content" id="koordinatTabContent">
                                        <!-- Tab Marker -->
                                        <div class="tab-pane fade show active" id="marker" role="tabpanel">
                                            <div class="coord-input-group">
                                                <label>
                                                    <i class="fas fa-plus-circle text-primary me-1"></i>
                                                    Tambah Marker Manual
                                                </label>
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-white"><i class="fas fa-globe-asia text-primary"></i></span>
                                                            <input type="text" class="form-control" id="markerLongitude" placeholder="Longitude" value="107.123456">
                                                        </div>
                                                        <small class="coord-help-text">Contoh: 107.123456</small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-white"><i class="fas fa-map-pin text-primary"></i></span>
                                                            <input type="text" class="form-control" id="markerLatitude" placeholder="Latitude" value="-6.123456">
                                                        </div>
                                                        <small class="coord-help-text">Contoh: -6.123456</small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <button type="button" class="btn btn-primary w-100 h-100" id="addMarkerManual" style="height: 38px !important;">
                                                            <i class="fas fa-plus me-1"></i> Tambah
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mt-3">
                                                <label class="fw-bold mb-2">
                                                    <i class="fas fa-list-ul me-1"></i>
                                                    Daftar Marker
                                                    <span class="badge-count" id="markerCount">0</span>
                                                </label>
                                                <div class="table-responsive" style="max-height: 200px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 8px;">
                                                    <table class="table table-sm table-hover coord-table mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 50px;">No</th>
                                                                <th>Koordinat (Longitude, Latitude)</th>
                                                                <th style="width: 80px;" class="text-center">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="markerTableBody">
                                                            <tr>
                                                                <td colspan="3" class="coord-empty-state">
                                                                    <i class="fas fa-map-marker-alt"></i>
                                                                    <div>Belum ada marker</div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
        
                                        <!-- Tab Polygon -->
                                        <div class="tab-pane fade" id="polygon" role="tabpanel">
                                            <div class="coord-input-group">
                                                <label>
                                                    <i class="fas fa-plus-circle text-success me-1"></i>
                                                    Tambah Polygon Manual
                                                </label>
                                                <div class="alert alert-info py-2 small mb-3" style="border-radius: 8px;">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    Masukkan koordinat polygon (minimal 3 titik). Pisahkan setiap titik dengan koma, dan koordinat longitude-latitude dengan spasi.
                                                </div>
                                                <div class="mb-3">
                                                    <textarea class="form-control" id="polygonCoordinates" rows="3" placeholder="107.123456 -6.123456, 107.123789 -6.123789, 107.124123 -6.124123"></textarea>
                                                    <small class="coord-help-text">Format: lng lat, lng lat, lng lat</small>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-white"><i class="fas fa-tag text-success"></i></span>
                                                            <input type="text" class="form-control" id="polygonName" placeholder="Nama Polygon (opsional)">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <button type="button" class="btn btn-success w-100" id="addPolygonManual">
                                                            <i class="fas fa-plus me-1"></i> Tambah Polygon
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mt-3">
                                                <label class="fw-bold mb-2">
                                                    <i class="fas fa-list-ul me-1"></i>
                                                    Daftar Polygon
                                                    <span class="badge-count" id="polygonCount">0</span>
                                                </label>
                                                <div class="table-responsive" style="max-height: 300px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 8px;">
                                                    <table class="table table-sm table-hover coord-table mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 50px;">No</th>
                                                                <th style="width: 150px;">Nama Polygon</th>
                                                                <th>Titik Koordinat</th>
                                                                <th style="width: 100px;" class="text-center">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="polygonTableBody">
                                                            <tr>
                                                                <td colspan="4" class="coord-empty-state">
                                                                    <i class="fas fa-draw-polygon"></i>
                                                                    <div>Belum ada polygon</div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
        
                                        <!-- Tab Polyline -->
                                        <div class="tab-pane fade" id="polyline" role="tabpanel">
                                            <div class="coord-input-group">
                                                <label>
                                                    <i class="fas fa-plus-circle text-warning me-1"></i>
                                                    Tambah Polyline Manual
                                                </label>
                                                <div class="alert alert-warning py-2 small mb-3" style="border-radius: 8px;">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    Masukkan koordinat polyline (minimal 2 titik). Pisahkan setiap titik dengan koma, dan koordinat longitude-latitude dengan spasi.
                                                </div>
                                                <div class="mb-3">
                                                    <textarea class="form-control" id="polylineCoordinates" rows="3" placeholder="107.123456 -6.123456, 107.123789 -6.123789, 107.124123 -6.124123"></textarea>
                                                    <small class="coord-help-text">Format: lng lat, lng lat, lng lat</small>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-white"><i class="fas fa-tag text-warning"></i></span>
                                                            <input type="text" class="form-control" id="polylineName" placeholder="Nama Polyline (opsional)">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <button type="button" class="btn btn-warning w-100" id="addPolylineManual">
                                                            <i class="fas fa-plus me-1"></i> Tambah Polyline
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mt-3">
                                                <label class="fw-bold mb-2">
                                                    <i class="fas fa-list-ul me-1"></i>
                                                    Daftar Polyline
                                                    <span class="badge-count" id="polylineCount">0</span>
                                                </label>
                                                <div class="table-responsive" style="max-height: 300px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 8px;">
                                                    <table class="table table-sm table-hover coord-table mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 50px;">No</th>
                                                                <th style="width: 150px;">Nama Polyline</th>
                                                                <th>Titik Koordinat</th>
                                                                <th style="width: 100px;" class="text-center">Aksi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="polylineTableBody">
                                                            <tr>
                                                                <td colspan="4" class="coord-empty-state">
                                                                    <i class="fas fa-slash"></i>
                                                                    <div>Belum ada polyline</div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
        
                                    <!-- Informasi Format -->
                                    <div class="alert alert-warning mt-3 py-2 small d-flex align-items-center" style="border-radius: 8px; margin-bottom: 0;">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <span><strong>Catatan:</strong> Koordinat yang valid akan otomatis muncul di peta. Gunakan format desimal dengan tanda minus untuk selatan/barat.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Tutup
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>