@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                <h5 class="card-title mb-0">Kontrol Target Keuangan</h5>
                                <div class="d-flex align-items-center">
                                    <label for="filter_bulan" class="me-2 fw-bold mb-0 text-muted" style="font-size: 14px;"><i class="far fa-calendar-alt me-1 text-primary"></i> Data Kondisi per Bulan:</label>
                                    <select id="filter_bulan" class="form-select form-select-sm shadow-sm border-primary fw-bold text-primary" style="width: auto; cursor: pointer;">
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="alert alert-info shadow-sm border-0" role="alert">
                                <h5 class="alert-heading fw-bold mb-2" style="font-size: 15px;"><i class="fas fa-info-circle me-1"></i> Informasi & Cara Membaca Data</h5>
                                <p class="mb-2" style="font-size: 14px;">Menu <strong>Kontrol Target Keuangan</strong> digunakan untuk memantau rencana Target Keuangan (Rencana Anggaran Kas) untuk masing-masing Perangkat Daerah dibandingkan dengan pagu yang dianggarkan.</p>
                                <hr class="border-info opacity-25 my-2">
                                <span class="fw-bold" style="font-size: 14px;">Klasifikasi Warna Target Keuangan (%):</span>
                                <div class="d-flex flex-wrap mt-2 gap-3" style="font-size: 13px;">
                                    <div class="d-flex align-items-center">
                                        <span class="d-inline-block rounded shadow-sm me-2" style="width: 20px; height: 15px; background-color: #D4EDDA;"></span>
                                        <span>Capaian &ge; 80%</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="d-inline-block rounded shadow-sm me-2" style="width: 20px; height: 15px; background-color: #FFD8B1;"></span>
                                        <span>Capaian 50% - 79.99%</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="d-inline-block rounded shadow-sm me-2" style="width: 20px; height: 15px; background-color: #FFB3B3;"></span>
                                        <span>Capaian &lt; 50%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_kontrol_target_keuangan">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="2" class="align-middle fw-bold text-white text-center">Perangkat Daerah</th>
                                                <th rowspan="2" class="align-middle fw-bold text-white text-center">Pagu Induk (Rp)</th>
                                                <th rowspan="2" class="align-middle fw-bold text-white text-center">Pagu Pergeseran / Perubahan (Rp)</th>
                                                <th rowspan="2" class="align-middle fw-bold text-white text-center">Bobot (%)</th>
                                                <th colspan="2" class="align-middle fw-bold text-white text-center">Target Keuangan</th>
                                                <th colspan="2" class="align-middle fw-bold text-white text-center">Deviasi</th>
                                                <th rowspan="2" class="align-middle fw-bold text-white text-center">Aksi</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold text-white text-center">(Rp)</th>
                                                <th class="align-middle fw-bold text-white text-center">(%)</th>
                                                <th class="align-middle fw-bold text-white text-center">(Rp)</th>
                                                <th class="align-middle fw-bold text-white text-center">(%)</th>
                                            </tr>
                                            <tr class="fw-bold text-white" style="font-size: 11px;">
                                                <th class="align-middle text-center">(1)</th>
                                                <th class="align-middle text-center">(2)</th>
                                                <th class="align-middle text-center">(3)</th>
                                                <th class="align-middle text-center">(4)=(3)/(Tot 3)*100</th>
                                                <th class="align-middle text-center">(5)</th>
                                                <th class="align-middle text-center">(6)=(5)/(3)*100</th>
                                                <th class="align-middle text-center">(7)=(3)-(5)</th>
                                                <th class="align-middle text-center">(8)=100-(6)</th>
                                                <th class="align-middle text-center">(9)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="9" class="text-center py-4"><i class="fa fa-spin fa-spinner me-2"></i> Sedang Memuat Data...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" style="max-width: 98vw;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalDetailLabel">Detail Target Keuangan Kumulatif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <style>
                    .summary-card {
                        transition: all 0.3s ease;
                        border-radius: 12px;
                        background: linear-gradient(145deg, #ffffff, #f8f9fa);
                    }
                    .summary-card:hover {
                        transform: translateY(-4px);
                        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
                    }
                    .icon-box {
                        width: 45px;
                        height: 45px;
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 1.5rem; /* Increased size */
                    }
                    .icon-box-primary { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; }
                    .icon-box-secondary { background-color: rgba(108, 117, 125, 0.1); color: #6c757d; }
                    .icon-box-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
                    .icon-box-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
                    .icon-box-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
                </style>
                <div class="row mb-4" id="modal_summary_container">
                    <div class="col-md-12 mb-3 border-bottom pb-3 d-flex align-items-center">
                        <div class="icon-box icon-box-primary me-3 shadow-sm">
                            <i class="fas fa-building"></i>
                        </div>
                        <h5 class="fw-bolder text-primary mb-0" id="modal_summary_skpd" style="letter-spacing: -0.3px;"></h5>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="card summary-card border-0 shadow-sm h-100">
                            <div class="card-body p-3 d-flex align-items-center">
                                <div class="icon-box icon-box-secondary me-3">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div>
                                    <span class="text-muted fw-bold d-block mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Pagu Induk</span>
                                    <span class="fw-bolder fs-6 text-dark" id="modal_summary_pagu">0,00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="card summary-card border-0 shadow-sm h-100">
                            <div class="card-body p-3 d-flex align-items-center">
                                <div class="icon-box icon-box-info me-3">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                                <div>
                                    <span class="text-muted fw-bold d-block mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Pagu Perubahan</span>
                                    <span class="fw-bolder fs-6 text-dark" id="modal_summary_pagu_p">0,00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="card summary-card border-0 shadow-sm h-100">
                            <div class="card-body p-3 d-flex align-items-center">
                                <div class="icon-box icon-box-success me-3">
                                    <i class="fas fa-bullseye"></i>
                                </div>
                                <div class="w-100">
                                    <span class="text-muted fw-bold d-block mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Target Kumulatif</span>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bolder fs-6 text-dark" id="modal_summary_target">0,00</span>
                                        <span class="fw-bold" id="modal_summary_target_pr_box" style="font-size: 0.85em;">(<span id="modal_summary_target_pr">0,00</span>%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3 mb-md-0">
                        <div class="card summary-card border-0 shadow-sm h-100">
                            <div class="card-body p-3 d-flex align-items-center">
                                <div class="icon-box icon-box-danger me-3">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="w-100">
                                    <span class="text-muted fw-bold d-block mb-1" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Deviasi Sisa Target</span>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bolder fs-6 text-dark" id="modal_summary_deviasi">0,00</span>
                                        <span class="fw-bold" id="modal_summary_deviasi_pr_box" style="font-size: 0.85em;">(<span id="modal_summary_deviasi_pr">0,00</span>%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table_detail_target" width="100%">
                        <thead class="bg-apik text-center">
                            <tr>
                                <th rowspan="3" class="align-middle fw-bold text-white text-center">SKPD</th>
                                <th rowspan="3" class="align-middle fw-bold text-white text-center">Bidang</th>
                                <th rowspan="3" class="align-middle fw-bold text-white text-center">Program</th>
                                <th rowspan="3" class="align-middle fw-bold text-white text-center">Kegiatan</th>
                                <th rowspan="3" class="align-middle fw-bold text-white text-center">Sub Kegiatan</th>
                                <th rowspan="3" class="align-middle fw-bold text-white text-center">Pagu Induk (Rp)</th>
                                <th rowspan="3" class="align-middle fw-bold text-white text-center">Pagu Pergeseran / Perubahan (Rp)</th>
                                <th colspan="2" class="align-middle fw-bold text-white text-center">Target Keuangan</th>
                                <th colspan="2" class="align-middle fw-bold text-white text-center">Deviasi</th>
                            </tr>
                            <tr>
                                <th class="align-middle fw-bold text-white text-center">(Rp)</th>
                                <th class="align-middle fw-bold text-white text-center">(%)</th>
                                <th class="align-middle fw-bold text-white text-center">(Rp)</th>
                                <th class="align-middle fw-bold text-white text-center">(%)</th>
                            </tr>
                            <tr>
                                <th class="align-middle text-white text-center">(5)</th>
                                <th class="align-middle text-white text-center">(6)=(5)/(3)*100</th>
                                <th class="align-middle text-white text-center">(7)=(3)-(5)</th>
                                <th class="align-middle text-white text-center">(8)=100-(6)</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function applyColorClassify(td, cellData) {
        if (!cellData) return;
        let val = parseFloat(cellData.replace(/\./g, '').replace(',', '.'));
        if (isNaN(val)) return;
        
        let bgColor = '';
        if (val >= 80) {
            bgColor = '#D4EDDA'; // Soft Green
        } else if (val >= 50) {
            bgColor = '#FFD8B1'; // Soft Orange
        } else {
            bgColor = '#FFB3B3'; // Soft Pinkish Red
        }
        $(td).css({'background-color': bgColor, 'color': '#000', 'box-shadow': 'none'});
    }

    function applyColorClassifyDeviasi(td, cellData) {
        if (!cellData) return;
        let val = parseFloat(cellData.replace(/\./g, '').replace(',', '.'));
        if (isNaN(val)) return;
        
        if (val <= 20) {
            $(td).css({'background-color': '#198754', 'color': '#ffffff', 'box-shadow': 'none'}); // Hijau
        } else if (val > 20 && val <= 50) {
            $(td).css({'background-color': '#fd7e14', 'color': '#ffffff', 'box-shadow': 'none'}); // Oranye
        } else {
            $(td).css({'background-color': '#dc3545', 'color': '#ffffff', 'box-shadow': 'none'}); // Merah
        }
    }

    function applyColorClassifyText(td, cellData) {
        if (!cellData) return;
        let val = parseFloat(cellData.replace(/\./g, '').replace(',', '.'));
        if (isNaN(val)) return;
        
        if (val >= 80) {
            $(td).css({'color': '#198754'}); // Hijau
        } else if (val >= 50 && val < 80) {
            $(td).css({'color': '#fd7e14'}); // Oranye
        } else {
            $(td).css({'color': '#dc3545'}); // Merah
        }
    }

    function applyColorClassifyDeviasiText(td, cellData) {
        if (!cellData) return;
        let val = parseFloat(cellData.replace(/\./g, '').replace(',', '.'));
        if (isNaN(val)) return;
        
        if (val <= 20) {
            $(td).css({'color': '#198754'}); // Hijau
        } else if (val > 20 && val <= 50) {
            $(td).css({'color': '#fd7e14'}); // Oranye
        } else {
            $(td).css({'color': '#dc3545'}); // Merah
        }
    }

    $(document).ready(function () {
        var savedBulan = localStorage.getItem('kontrol_target_keuangan_bulan');
        var currentMonth = new Date().getMonth() + 1;
        if(savedBulan) {
            $('#filter_bulan').val(savedBulan);
        } else {
            $('#filter_bulan').val(currentMonth);
            localStorage.setItem('kontrol_target_keuangan_bulan', currentMonth);
        }

        $('#filter_bulan').on('change', function() {
            localStorage.setItem('kontrol_target_keuangan_bulan', $(this).val());
            $('#table_kontrol_target_keuangan').DataTable().ajax.reload();
        });

        var table = $('#table_kontrol_target_keuangan').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: "{{ route('pekerjaan.kontrol-target-keuangan.data') }}",
                data: function(d) {
                    d.koderekening = 5;
                    d.bulan = $('#filter_bulan').val();
                }
            },
            columns: [
                { data: 'urai', name: 'urai', width: "32%" },
                { data: 'pagu', name: 'pagu', className: "text-end", width: "12%" },
                { data: 'pagu_p', name: 'pagu_p', className: "text-end", width: "12%" },
                { data: 'bobot', name: 'bobot', className: "text-center", width: "5%" },
                { data: 'target_keu', name: 'target_keu', className: "text-end", width: "12%" },
                { data: 'target_keu_pr', name: 'target_keu_pr', className: "text-center", width: "7%", createdCell: applyColorClassify },
                { data: 'deviasi_rp', name: 'deviasi_rp', className: "text-end", width: "12%" },
                { data: 'deviasi_pr', name: 'deviasi_pr', className: "text-center text-danger fw-bold", width: "8%" },
                { 
                    data: null, 
                    orderable: false, 
                    searchable: false,
                    className: "text-center",
                    width: "5%",
                    render: function(data, type, row) {
                        return `<button class="btn btn-sm btn-info text-white btn-detail" data-kodeskpd="${row.kodeskpd}" title="Detail"><i class="fas fa-search"></i></button>`;
                    }
                }
            ],
            rowGroup: {
                dataSrc: 'lb_target_keu_pr',
                startRender: function(rows, group) {
                    let bgColor = '';
                    if (group === 'Target Keuangan Antara 80% s/d 100%') {
                        bgColor = '#D4EDDA'; // Soft Green
                    } else if (group === 'Target Keuangan Antara 50% s/d 80%') {
                        bgColor = '#FFD8B1'; // Soft Orange
                    } else if (group === 'Target Keuangan Antara 0% s/d 50%') {
                        bgColor = '#FFB3B3'; // Soft Pinkish Red
                    }

                    let rowCount = rows.count();

                    return $('<tr/>')
                        .css('background-color', bgColor)
                        .css('font-weight', 'bold')
                        .append('<td colspan="6">' + group +'</td>') 
                        .append('<td class="text-center" colspan="3">' + rowCount + ' SKPD</td>');
                }
            },
            order: [[5, 'desc']],
            orderCellsTop: true,
            paging: false
        });

        var detailTable = null;

        $('#table_kontrol_target_keuangan').on('click', '.btn-detail', function() {
            var tr = $(this).closest('tr');
            var tableMain = $('#table_kontrol_target_keuangan').DataTable();
            var rowData = tableMain.row(tr).data();
            
            if (rowData) {
                $('#modal_summary_skpd').text(rowData.urai);
                $('#modal_summary_pagu').text(rowData.pagu);
                $('#modal_summary_pagu_p').text(rowData.pagu_p);
                $('#modal_summary_target').text(rowData.target_keu);
                $('#modal_summary_target_pr').text(rowData.target_keu_pr);
                $('#modal_summary_deviasi').text(rowData.deviasi_rp);
                $('#modal_summary_deviasi_pr').text(rowData.deviasi_pr);
                
                applyColorClassifyText(document.getElementById('modal_summary_target_pr_box'), rowData.target_keu_pr);
                applyColorClassifyDeviasiText(document.getElementById('modal_summary_deviasi_pr_box'), rowData.deviasi_pr);
            }

            var kodeskpd = $(this).data('kodeskpd');
            $('#modalDetail').modal('show');

            if (detailTable !== null) {
                detailTable.destroy();
            }

            detailTable = $('#table_detail_target').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('pekerjaan.kontrol-target-keuangan.detail') }}",
                    data: function(d) {
                        d.kodeskpd = kodeskpd;
                        d.bulan = $('#filter_bulan').val();
                    }
                },
                columns: [
                    { data: 'uraiskpd', name: 'uraiskpd', visible: false },
                    { data: 'uraibidang', name: 'uraibidang', visible: false },
                    { data: 'uraiprogram', name: 'uraiprogram', visible: false },
                    { data: 'uraikegiatan', name: 'uraikegiatan', visible: false },
                    { 
                        data: 'uraisubkegiatan', 
                        name: 'uraisubkegiatan',
                        width: '39%',
                        render: function(data, type, row) {
                            return '<div style="padding-left: 6rem;">' + data + '</div>';
                        }
                    },
                    { data: 'pagu', name: 'pagu', className: 'text-end', width: '12%' },
                    { data: 'pagu_p', name: 'pagu_p', className: 'text-end', width: '12%' },
                    { data: 'target_kumulatif', name: 'target_kumulatif', className: 'text-end', width: '12%' },
                    { data: 'target_kumulatif_pr', name: 'target_kumulatif_pr', className: 'text-center', width: '7%', createdCell: applyColorClassify },
                    { data: 'deviasi_rp', name: 'deviasi_rp', className: 'text-end', width: '12%' },
                    { data: 'deviasi_pr', name: 'deviasi_pr', className: 'text-center fw-bold', width: '6%', createdCell: applyColorClassifyDeviasi }
                ],
                rowGroup: {
                    dataSrc: ['uraiskpd', 'uraibidang', 'uraiprogram', 'uraikegiatan']
                },
                order: [],
                paging: false,
                scrollY: '65vh',
                scrollCollapse: true,
                info: false
            });
        });
    });
</script>
@endsection
