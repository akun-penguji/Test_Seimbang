@extends('layouts.app')

@section('content')
<style>
    /* indent */
    [data-tree-level="1"] td { padding-left: 5px !important; }
    [data-tree-level="2"] td { padding-left: 25px !important; }
    [data-tree-level="3"] td { padding-left: 45px !important; }
    [data-tree-level="4"] td { padding-left: 65px !important; }
    [data-tree-level="5"] td { padding-left: 85px !important; }

    /* warna beda */
    /* [data-tree-level="1"] { background-color: #d6e4ff; }
    [data-tree-level="2"] { background-color: #e6efff; }
    [data-tree-level="3"] { background-color: #f0f6ff; }
    [data-tree-level="4"] { background-color: #f7faff; }
    [data-tree-level="5"] { background-color: #fcfdff; } */

    /* warna beda dengan gradasi yang jelas dan profesional */
    [data-tree-level="1"] { 
        background-color: #e8eaf6;  /* indigo 50 */
        border-left: 3px solid #3f51b5;
    }
    [data-tree-level="2"] { 
        background-color: #f3e5f5;  /* purple 50 */
        border-left: 3px solid #9c27b0;
    }
    [data-tree-level="3"] { 
        background-color: #e1f5fe;  /* light blue 50 */
        border-left: 3px solid #03a9f4;
    }
    [data-tree-level="4"] { 
        background-color: #e8f5e9;  /* green 50 */
        border-left: 3px solid #4caf50;
    }
    [data-tree-level="5"] { 
        background-color: #fff3e0;  /* orange 50 */
        border-left: 3px solid #ff9800;
    }

/* efek hover yang tetap terlihat */
table#table_kontrol_pagu tbody tr:hover {
    outline: 2px solid #333;
    outline-offset: -2px;
    background-color: rgba(0,0,0,0.05) !important;
    font-weight: 400;
    cursor: pointer;
}

    table#table_kontrol_pagu tbody tr:hover {
        outline: 2px solid #000;
        outline-offset: -2px;
        background-color: rgba(46,103,255,0.08) !important;
        font-weight: 400;
        cursor: pointer;
    }

    @media print {
        @page { size: landscape; margin: 10mm; }
        body { background-color: #fff !important; color: #000 !important; }
        .hide-on-print, #accordionPanelsStayOpenFilter, .alert-info, .page-title-box, .navbar-header, .vertical-menu, .footer, .btn, .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate { display: none !important; }
        .main-content { margin-left: 0 !important; margin-top: 0 !important; padding: 0 !important; }
        .card { border: none !important; box-shadow: none !important; margin-bottom: 0 !important; }
        .card-body { padding: 0 !important; }
        .table-responsive { overflow-x: visible !important; }
        table { font-size: 11px !important; width: 100% !important; }
        th, td { border: 1px solid #ddd !important; }
        /* Warnai baris secara statis saat diprint jika diperlukan (karena browser biasanya menghilangkan background color kecuali dipaksa) */
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    }

</style>
<div class="container-fluid">
    <div class="row">
        <div class="card w-100">
            <div class="card-body">
                <div class="col-12 mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                        <h5 class="card-title mb-0">Kontrol Penggunaan Pagu</h5>
                        <div class="d-flex align-items-center gap-2 hide-on-print">
                            <button onclick="window.open('{{ route('pekerjaan.kontrol-pagu.cetak-pdf') }}?kodeskpd=' + ($('#fil_skpd').val()||'') + '&kodeprogram=' + ($('#fil_program').val()||'') + '&kodekegiatan=' + ($('#fil_kegiatan').val()||'') + '&kodesubkegiatan=' + ($('#fil_subkegiatan').val()||''), '_blank')" class="btn btn-sm btn-danger shadow-sm">
                                <i class="fas fa-file-pdf me-1"></i> Cetak PDF
                            </button>
                            @if($last_update)
                            <span class="badge bg-info px-3 py-2 shadow-sm" style="font-size: 13px;">
                                <i class="far fa-clock me-1"></i> Terakhir Diperbarui: {{ $last_update }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mb-4">
                    <div class="alert alert-info shadow-sm border-0" role="alert">
                        <h5 class="alert-heading fw-bold mb-2" style="font-size: 15px;"><i class="fas fa-info-circle me-1"></i> Informasi & Cara Membaca Data</h5>
                        <p class="mb-2" style="font-size: 14px;">
                            Modul <strong>Kontrol Penggunaan Pagu</strong> menyajikan ringkasan dan status ketersediaan anggaran secara hierarkis (SKPD &rarr; Program &rarr; Kegiatan &rarr; Sub Kegiatan). 
                            Anda dapat mengklik baris data pada tabel untuk membuka (<i>expand</i>) rincian hierarki di bawahnya.
                        </p>
                        <hr class="border-info opacity-25 my-2">
                        <p class="mb-1 fw-bold" style="font-size: 14px;">Keterangan Kolom Tabel:</p>
                        <ul class="mb-0 ps-3" style="font-size: 13.5px;">
                            <li class="mb-1"><strong>Total Paket:</strong> Menunjukkan jumlah total seluruh paket pekerjaan yang terdaftar pada struktur tersebut.</li>
                            <li class="mb-1"><strong>Pagu (Rp):</strong> Total alokasi anggaran yang dianggarkan.</li>
                            <li class="mb-1"><strong>Pagu Digunakan (Rp):</strong> Total pagu yang sudah direncanakan/dimasukkan ke dalam paket-paket pekerjaan (Terserap).</li>
                            <li class="mb-1"><strong>Sisa Pagu (Rp):</strong> Selisih antara Pagu dengan Pagu yang Digunakan (Pagu - Pagu Digunakan). Semakin kecil nilainya, semakin maksimal pemaketan anggarannya.</li>
                        </ul>
                        
                        <hr class="border-info opacity-25 my-2">
                        <span class="fw-bold" style="font-size: 14px;">Klasifikasi Warna Baris (Hierarki):</span>
                        <div class="d-flex flex-wrap mt-2 gap-3" style="font-size: 13px;">
                            <div class="d-flex align-items-center">
                                <span class="d-inline-block rounded me-2" style="width: 15px; height: 15px; background-color: #e8eaf6; border-left: 3px solid #3f51b5;"></span>
                                <span>Tingkat SKPD</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="d-inline-block rounded me-2" style="width: 15px; height: 15px; background-color: #f3e5f5; border-left: 3px solid #9c27b0;"></span>
                                <span>Tingkat Program</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="d-inline-block rounded me-2" style="width: 15px; height: 15px; background-color: #e1f5fe; border-left: 3px solid #03a9f4;"></span>
                                <span>Tingkat Kegiatan</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="d-inline-block rounded me-2" style="width: 15px; height: 15px; background-color: #e8f5e9; border-left: 3px solid #4caf50;"></span>
                                <span>Tingkat Sub Kegiatan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 mb-4">
                    <div class="accordion" id="accordionPanelsStayOpenFilter">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="panelsStayOpen-filter">
                                <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                                    <i class="fas fa-filter"></i> Filter Data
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
                
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-bordered display table_kontrol_pagu" width="100%" id="table_kontrol_pagu">
                                <thead class="bg-apik text-center">
                                    <tr>
                                        <th class="align-middle"></th>
                                        <th class="align-middle fw-bold text-center">No</th>
                                        <th class="align-middle fw-bold text-center">Kode</th>
                                        <th class="align-middle fw-bold text-center">Uraian</th>
                                        <th class="align-middle fw-bold text-center">Total Paket</th>
                                        <th class="align-middle fw-bold text-end">Pagu (Rp)</th>
                                        <th class="align-middle fw-bold text-end">Pagu Digunakan (Rp)</th>
                                        <th class="align-middle fw-bold text-end">Sisa Pagu (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="8" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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
@endsection

@section('scripts')
<script>
    let table_kontrol_pagu;
    let treeMap = { children: {} };

    $(function(){
        $('#fil_program, #fil_kegiatan, #fil_subkegiatan').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        fil_perangkat_daerah()
        loadData();
    });

    // Section Filter
    fil_perangkat_daerah = function() {
        $('select#fil_skpd').select2({
            placeholder: 'Pilih Perangkat Daerah',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.kontrol-pagu.list-skpd') }}",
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
            let kodeskpd = e.params.data.id

            $('#fil_program').val(null).trigger('change'); 
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 

            $('#fil_program').prop('disabled', false); 
            fil_program(kodeskpd)

            table_kontrol_pagu.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_program').val(null).trigger('change'); 
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_program, #fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_kontrol_pagu.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_program = function(kodeskpd) {
        $('select#fil_program').select2({
            placeholder: 'Pilih Program',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.kontrol-pagu.list-program') }}",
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
            let kodeskpd = e.params.data.kodeskpd
            let kodebidang = e.params.data.kodebidang
            let kodeprogram = e.params.data.id

            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 

            $('#fil_kegiatan').prop('disabled', false); 
            fil_kegiatan(kodeskpd, kodebidang, kodeprogram)

            table_kontrol_pagu.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_kontrol_pagu.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_kegiatan = function(kodeskpd, kodebidang, kodeprogram) {
        $('select#fil_kegiatan').select2({
            placeholder: 'Pilih Kegiatan',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.kontrol-pagu.list-kegiatan') }}",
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
            let kodeskpd = e.params.data.kodeskpd
            let kodebidang = e.params.data.kodebidang
            let kodeprogram = e.params.data.kodeprogram
            let kodekegiatan = e.params.data.id

            $('#fil_subkegiatan').val(null).trigger('change'); 

            $('#fil_subkegiatan').prop('disabled', false); 
            fil_subkegiatan(kodeskpd, kodebidang, kodeprogram, kodekegiatan)

            table_kontrol_pagu.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_subkegiatan').prop('disabled', true);

            table_kontrol_pagu.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_subkegiatan = function(kodeskpd, kodebidang, kodeprogram, kodekegiatan) {
        $('select#fil_subkegiatan').select2({
            placeholder: 'Pilih Sub Kegiatan',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.kontrol-pagu.list-subkegiatan') }}",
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
            table_kontrol_pagu.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_kontrol_pagu.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    function uuid() {
        return Math.random().toString(36).substring(2, 9);
    }

    function loadData() {

        if (table_kontrol_pagu) {
            table_kontrol_pagu.destroy();
            treeMap = { children: {} };
        }

        table_kontrol_pagu = $('table#table_kontrol_pagu').DataTable({
            serverSide: true,
            processing: true,
            ordering: true,
            searching: true,
            autoWidth: true,
            pageLength: -1,
            deferRender: true,
            ajax: {
                url: "{{ route('pekerjaan.kontrol-pagu.subkegiatan-paket-summary') }}",
                data: function(d) {
                    if ($('#fil_skpd').val()) {
                        d.kodeskpd = $('#fil_skpd').val()
                    }

                    if ($('#fil_program').val()) {
                        d.kodeprogram = $('#fil_program').val()
                    }

                    if ($('#fil_kegiatan').val()) {
                        d.kodekegiatan = $('#fil_kegiatan').val()
                    }

                    if ($('#fil_subkegiatan').val()) {
                        d.kodesubkegiatan = $('#fil_subkegiatan').val()
                    }
                },
                dataSrc: function(json) {

                    function flatten(nodes, parent = null) {
                        let result = [];

                        nodes.forEach(node => {
                            node._id = uuid();
                            node._parent = parent ? parent._id : null;
                            node._collapsed = true; // <=== default collapsed state

                            if (node._parent) {
                                if (!treeMap.children[node._parent]) {
                                    treeMap.children[node._parent] = [];
                                }
                                treeMap.children[node._parent].push(node._id);
                            }

                            treeMap[node._id] = node;
                            result.push(node);

                            if (node.children && node.children.length > 0) {
                                result = result.concat(flatten(node.children, node));
                            }
                        });

                        return result;
                    }

                    return flatten(json.data);
                }
            },
            rowCallback: function(row, data) {
                $(row).attr("data-tree-level", data.level);
                $(row).attr("data-id", data._id);

                if (data._parent !== null) $(row).hide();
            },

            columns: [
                {
                    title: '',
                    className: 'treegrid-control text-center',
                    width: "5%",
                    data: function(item) {
                        if (treeMap.children[item._id]) {
                            return `<span class="toggle-node" style="cursor:pointer;">
                                    <i class="fa fa-caret-right"></i>
                                </span>`;
                        }
                        return '';
                    }
                },
                { 
                    data: "nomor", 
                    width: "5%", 
                    class: "text-center" 
                },
                { 
                    data: "kode", 
                    width: "10%" 
                },
                { 
                    data: "uraian", 
                    width: "45%" 
                },
                { 
                    data: "jumlahpaket", 
                    width: "5%", 
                    class: "text-center"
                },
                { 
                    data: "pagu", 
                    width: "10%", 
                    class: "text-end", 
                    render: money 
                },
                {
                    data: "pagupaket", 
                    width: "10%", 
                    class: "text-end", 
                    render: money 
                },
                { 
                    data: "sisa", 
                    width: "10%", 
                    class: "text-end", 
                    render: function(data, type, row) {
                        let formatted = money(data, type, row);
                        let value = parseFloat(data);
                        if (value === 0) {
                            return '<span class="text-success fw-bold">' + formatted + '</span>';
                        } else if (value > 0) {
                            return '<span class="text-danger fw-bold">' + formatted + '</span>';
                        }
                        return formatted;
                    } 
                }
            ]
        });

        // CLICK HANDLER (optimized)
        $('table#table_kontrol_pagu').on('click', 'td.treegrid-control', function () {

            let tr = $(this).closest('tr');
            let id = tr.data('id');
            let node = treeMap[id];

            if (node._collapsed) {
                expandNode(id, tr, node.level);
            } else {
                collapseNode(id, tr);
            }
        });

    }

    function collapseNode(id, tr) {
        let node = treeMap[id];
        node._collapsed = true;

        tr.addClass('collapsed');
        tr.find('i.fa')
            .removeClass('fa-caret-down')
            .addClass('fa-caret-right');

        let children = treeMap.children[id] || [];
        children.forEach(childId => {
            let childNode = treeMap[childId];
            childNode._collapsed = true;

            let childTr = $('tr[data-id="'+childId+'"]');
            childTr.hide();

            collapseNode(childId, childTr);
        });
    }

    function expandNode(id, tr, level) {
        let node = treeMap[id];
        node._collapsed = false;

        tr.removeClass('collapsed');
        tr.find('i.fa')
            .removeClass('fa-caret-right')
            .addClass('fa-caret-down');

        let children = treeMap.children[id] || [];
        children.forEach(childId => {
            let childNode = treeMap[childId];
            let childTr = $('tr[data-id="'+childId+'"]');

            childTr.show();
            childTr.attr('data-tree-level', level + 1);

            if (!childNode._collapsed) {
                expandNode(childId, childTr, level + 1);
            }
        });
    }

</script>

@endsection