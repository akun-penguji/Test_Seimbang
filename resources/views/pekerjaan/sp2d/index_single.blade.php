@extends('layouts.app')


@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-4">
                                    <div class="d-flex flex-wrap">
                                        <div>
                                            <h5 class="card-title">SP2D</h5>
                                            <p class="card-title-desc">Data SP2D</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    @if(Auth::user()->can('pekerjaan.sp2d.store') && getAksesInputSp2d()->count() > 0)
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-success btn-rounded" id="tambah_sp2d"><i class="fas fa-pencil-alt"></i> Tambah SP2D</button>
                                    </div>
                                    @endif
                                </div> 
                            </div>
						</div> 
                        
                        <div class="col-md-12 mb-4">
                            <div class="accordion" id="accordionPanelsStayOpenFilter">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                                    <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                                        <i class="fas fa-filter"></i> Filter Data SP2D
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
                                                    <label class="form-label d-block mb-2">Sumber</label>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="check_sumber" id="sumber_1" value="semua" checked>
                                                        <label class="form-check-label" for="sumber_1">Semua sumber</label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="check_sumber" id="sumber_2" value="sipd">
                                                        <label class="form-check-label" for="sumber_2">DTH/RTH SIPD RI</label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="check_sumber" id="sumber_3" value="manual">
                                                        <label class="form-check-label" for="sumber_3">Manual</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <ul class="nav nav-tabs" id="sp2dTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="sp2d-rekap-tab" data-bs-toggle="tab" href="#sp2d-rekap" role="tab" aria-controls="sp2d-rekap" aria-selected="true">Rekap</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="sp2d-tab" data-bs-toggle="tab" href="#sp2d" role="tab" aria-controls="sp2d" aria-selected="false">SP2D</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="sp2d-belum-terhubung-tab" data-bs-toggle="tab" href="#sp2d-belum-terhubung" role="tab" aria-controls="sp2d-belum-terhubung" aria-selected="false">SP2D Belum Terhubung <span class="badge bg-danger" id="info_total_sp2d_belum_terhubung" style="display: none;">0</span></a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link " id="sp2d-telah-terhubung-tab" data-bs-toggle="tab" href="#sp2d-telah-terhubung" role="tab" aria-controls="sp2d-telah-terhubung" aria-selected="false">SP2D Telah Terhubung <span class="badge bg-success" id="info_total_sp2d_telah_terhubung" style="display: none;">0</span></a>
                                </li>
                            </ul>
                        
                            <div class="tab-content mt-3" id="sp2dTabsContent">
                                <!-- SP2D Rekap Tab -->
                                <div class="tab-pane fade show active" id="sp2d-rekap" role="tabpanel" aria-labelledby="sp2d-rekap-tab">
                                    <!-- Add your SP2D Rekap table here -->
                                    <div class="row">
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered display" width="100%" id="table_sp2d_rekap">
                                                <thead class="bg-apik text-center">
                                                    <tr>
                                                        <th class="align-middle fw-bold">Aksi</th>
                                                        <th class="align-middle fw-bold">Nomor</th>
                                                        <th class="align-middle fw-bold">Deskripsi</th>
                                                        <th class="align-middle fw-bold">Jenis</th>
                                                        <th class="align-middle fw-bold">Nilai (Rp)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="5" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- SP2D Tab -->
                                <div class="tab-pane fade" id="sp2d" role="tabpanel" aria-labelledby="sp2d-tab">
                                    <!-- Add your SP2D table here -->
                                    <div class="row">
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered display" width="100%" id="table_sp2d">
                                                <thead class="bg-apik text-center">
                                                    <tr>
                                                        <th class="align-middle fw-bold">Aksi</th>
                                                        <th class="align-middle fw-bold">Nomor</th>
                                                        <th class="align-middle fw-bold">Deskripsi</th>
                                                        <th class="align-middle fw-bold">Jenis</th>
                                                        <th class="align-middle fw-bold">Nilai (Rp)</th>
                                                        <th class="align-middle fw-bold">Paket Pekerjaan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="6" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                        
                                <!-- SP2D Belum Terhubung Tab -->
                                <div class="tab-pane fade" id="sp2d-belum-terhubung" role="tabpanel" aria-labelledby="sp2d-belum-terhubung-tab">
                                    <!-- Add your SP2D Belum Terhubung table here -->
                                    <div class="row">
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered display" width="100%" id="table_sp2d_belum_terhubung">
                                                <thead class="bg-apik text-center">
                                                    <tr>
                                                        <th class="align-middle fw-bold">Aksi</th>
                                                        <th class="align-middle fw-bold">Nomor</th>
                                                        <th class="align-middle fw-bold">Deskripsi</th>
                                                        <th class="align-middle fw-bold">Jenis</th>
                                                        <th class="align-middle fw-bold">Nilai (Rp)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="5" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                                                    </tr>
                                                </tbody>
                                                <tfoot id="tfoot_sp2d_belum_terhubung" class="bg-light" style="display: none;">
                                                    <tr>
                                                        <td colspan="4" class="text-center fw-bold">Total (Rp)</td>
                                                        <td class="text-end fw-bold">0</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                        
                                <!-- SP2D Telah Terhubung Tab -->
                                <div class="tab-pane fade" id="sp2d-telah-terhubung" role="tabpanel" aria-labelledby="sp2d-telah-terhubung-tab">
                                    <!-- Add your SP2D Telah Terhubung table here -->
                                    <div class="row">
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered display" width="100%" id="table_sp2d_telah_terhubung">
                                                <thead class="bg-apik text-center">
                                                    <tr>
                                                        <th class="align-middle fw-bold">Aksi</th>
                                                        <th class="align-middle fw-bold">Nomor</th>
                                                        <th class="align-middle fw-bold">Deskripsi</th>
                                                        <th class="align-middle fw-bold">Jenis</th>
                                                        <th class="align-middle fw-bold">Nilai (Rp)</th>
                                                        <th class="align-middle fw-bold">Paket Pekerjaan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="6" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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
    </div>
</div> 

@include('pekerjaan.sp2d.modal_detail_sp2d')
@include('pekerjaan.sp2d.modal_tautan')
@include('pekerjaan.sp2d.modal_tambah_sp2d')
@include('pekerjaan.sp2d.modal_detail_sp2d_rekap')

@endsection

@section('scripts')
<script>
    let table_sp2d,
        table_sp2d_belum_terhubung,
        table_sp2d_telah_terhubung,
        table_sp2d_rekap;

    $(function() {
        $('#fil_program, #fil_kegiatan, #fil_subkegiatan').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        fil_perangkat_daerah()

        Promise.all([sp2d_rekap(), sp2d(), sp2d_belum_terhubung(), sp2d_telah_terhubung()])

        $('#sp2dTabs a').on('shown.bs.tab', function (e) {
            var targetTab = $(e.target).attr('href');

            if (targetTab === '#sp2d') {
                sp2d();
            } else if (targetTab === '#sp2d-belum-terhubung') {
                sp2d_belum_terhubung(); 
            } else if (targetTab === '#sp2d-telah-terhubung') {
                sp2d_telah_terhubung(); 
            } else if (targetTab === '#sp2d-rekap') {
                sp2d_rekap(); 
            }
        });

        $('#tambah_sp2d').on('click', function(){
            tambah_sp2d()
        })

        $('input[name="check_sumber"]').on('change', function () {
            Promise.all([sp2d_rekap(), sp2d(), sp2d_belum_terhubung(), sp2d_telah_terhubung()])
        });
    })

    // Section Filter
    const fil_perangkat_daerah = function() {
        $('select#fil_skpd').select2({
            placeholder: 'Pilih Perangkat Daerah',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.sp2d.list-skpd') }}",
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

            table_sp2d_rekap.ajax.reload(null, false);
            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_program').val(null).trigger('change'); 
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_program, #fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    const fil_program = function(kodeskpd) {
        $('select#fil_program').select2({
            placeholder: 'Pilih Program',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.sp2d.list-program') }}",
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

            table_sp2d_rekap.ajax.reload(null, false);
            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_sp2d_rekap.ajax.reload(null, false);
            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    const fil_kegiatan = function(kodeskpd, kodebidang, kodeprogram) {
        $('select#fil_kegiatan').select2({
            placeholder: 'Pilih Kegiatan',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.sp2d.list-kegiatan') }}",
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

            table_sp2d_rekap.ajax.reload(null, false);
            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_subkegiatan').prop('disabled', true);

            table_sp2d_rekap.ajax.reload(null, false);
            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    const fil_subkegiatan = function(kodeskpd, kodebidang, kodeprogram, kodekegiatan) {
        $('select#fil_subkegiatan').select2({
            placeholder: 'Pilih Sub Kegiatan',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.sp2d.list-subkegiatan') }}",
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
            table_sp2d_rekap.ajax.reload(null, false);
            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_sp2d_rekap.ajax.reload(null, false);
            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    const sp2d = function() {
        return new Promise((resolve, reject) => {
            if (undefined !== table_sp2d) {
                table_sp2d.destroy();
                table_sp2d.clear().draw();
            }

            table_sp2d = $('table#table_sp2d').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: true,
                processing: true,
                info: true,
                paging: true,
                serverSide: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 10,
                ajax: {
                    url: "{{ route('pekerjaan.sp2d.sp2d') }}",
                    data: function(d){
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

                        d.sumber = $('input[name="check_sumber"]:checked').val();
                    },
                    complete: function() {
                        resolve(); // Resolusi selesai
                    },
                    error: function(xhr, status, error) {
                        reject(error); // Tangani error
                    }
                },
                rowGroup: {
                    dataSrc: ['uraiskpd', 'uraiprogram', 'uraikegiatan', 'uraisubkegiatan', 'urairekening']
                },
                order: [[1, 'asc']],
                drawCallback: function(settings) {
                    // Callback khusus

                    $('table#table_sp2d tr').on('click', '#detail_sp2d', function(e){
                        e.preventDefault();

                        let data = table_sp2d.row($(this).parents('tr')).data()

                        detail_sp2d(data)
                    });
                    
                    $('table#table_sp2d tr').on('click', '#hapus_sp2d', function(e){
                        e.preventDefault();

                        let data = table_sp2d.row($(this).parents('tr')).data()

                        var url = $(this).data('url')
                        hapus(data, url)
                    });
                },
                columns: [
                    { 
                        data: 'action',
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    { 
                        data: 'nomor_sp2d',
                        name: 'nobukti',
                        width: "20%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            return `<span>${data}</span><br><span>${row.tanggal_sp2d}</span>`
                        }
                    },
                    { 
                        data: 'deskripsisp2d',
                        name: 'deskripsisp2d',
                        width: "40%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            result = `<span>${data}</span><br>`
                            result += `<span class="badge bg-info">Sumber : ${row.sumber}</span><br>`
                            if(row.alert){
                                result += `<span style="color: red; font-weight: bold;">${row.alert}</span>`
                            }
                            return result
                        }
                    },
                    { 
                        data: 'jenissp2d',
                        name: 'jenissp2d',
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return data ? data : '-';
                        }
                    },
                    { 
                        data: 'jumlah',
                        name: 'jumlah',
                        width: "10%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            var formattedMoney = money(data);
                            
                            if (data < 0) {
                                return '<span style="color: red; font-weight: bold;">' + formattedMoney + '</span>';
                            }

                            return formattedMoney;
                        }
                    },
                    { 
                        data: 'uraipekerjaan',
                        name: 'uraipekerjaan',
                        width: "20%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.kodepekerjaan ? row.uraipekerjaan : '-';
                        }
                    }
                ]
            });
        });
    };

    const sp2d_belum_terhubung = function() {
        return new Promise((resolve, reject) => {
            if (undefined !== table_sp2d_belum_terhubung) {
                table_sp2d_belum_terhubung.destroy();
                table_sp2d_belum_terhubung.clear().draw();
            }

            table_sp2d_belum_terhubung = $('table#table_sp2d_belum_terhubung').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: true,
                processing: true,
                info: true,
                paging: true,
                serverSide: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 10,
                ajax: {
                    url: "{{ route('pekerjaan.sp2d.sp2d-belum-terhubung') }}",
                    data: function(d){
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

                        d.sumber = $('input[name="check_sumber"]:checked').val();
                    },
                    complete: function() {
                        resolve();
                    },
                    error: function(xhr, status, error) {
                        reject(error);
                    }
                },
                rowGroup: {
                    dataSrc: ['uraiskpd', 'uraiprogram', 'uraikegiatan', 'uraisubkegiatan', 'urairekening']
                },
                order: [[1, 'asc']],
                drawCallback: function(settings) {
                    $('[data-toggle="tooltip"]').tooltip();

                    let page_info = table_sp2d_belum_terhubung.page.info(),
                        records_total = page_info.recordsTotal;

                    if (records_total !== 0) {
                        $('span#info_total_sp2d_belum_terhubung').text(numberFormat(records_total)).show();
                    } else {
                        $('span#info_total_sp2d_belum_terhubung').hide();
                    }

                    $('table#table_sp2d_belum_terhubung tr').on('click', '#detail_sp2d_belum_terhubung', function(e){
                        e.preventDefault();

                        let data = table_sp2d_belum_terhubung.row($(this).parents('tr')).data()

                        var kode = $(this).data('kode')
                        detail_sp2d_belum_terhubung(data)
                    });
                    
                    $('table#table_sp2d_belum_terhubung tr').on('click', '#tautan_paket', function(e){
                        e.preventDefault();

                        let data = table_sp2d_belum_terhubung.row($(this).parents('tr')).data()

                        var kode = $(this).data('kode')
                        tautan_paket(data)
                    });
                },
                columns: [
                    { 
                        data: 'action',
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    { 
                        data: 'nomor_sp2d',
                        name: 'nobukti',
                        width: "20%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            return `<span>${data}</span><br><span>${row.tanggal_sp2d}</span>`
                        }
                    },
                    { 
                        data: 'deskripsisp2d',
                        name: 'deskripsisp2d',
                        width: "60%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            result = `<span>${data}</span><br>`
                            result += `<span class="badge bg-info">Sumber : ${row.sumber}</span><br>`
                            if(row.alert){
                                result += `<span style="color: red; font-weight: bold;">${row.alert}</span>`
                            }
                            return result
                        }
                    },
                    { 
                        data: 'jenissp2d',
                        name: 'jenissp2d',
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return data ? data : '-';
                        }
                    },
                    { 
                        data: 'jumlah',
                        name: 'jumlah',
                        width: "10%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            var formattedMoney = money(data);
                            
                            if (data < 0) {
                                return '<span style="color: red; font-weight: bold;">' + formattedMoney + '</span>';
                            }

                            return formattedMoney;
                        }
                    },
                ]
            });
        });
    };

    const sp2d_telah_terhubung = function() {
        return new Promise((resolve, reject) => {
            if (undefined !== table_sp2d_telah_terhubung) {
                table_sp2d_telah_terhubung.destroy();
                table_sp2d_telah_terhubung.clear().draw();
            }

            table_sp2d_telah_terhubung = $('table#table_sp2d_telah_terhubung').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: true,
                processing: true,
                info: true,
                paging: true,
                serverSide: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 10,
                ajax: {
                    url: "{{ route('pekerjaan.sp2d.sp2d-telah-terhubung') }}",
                    data: function(d){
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

                        d.sumber = $('input[name="check_sumber"]:checked').val();
                    },
                    complete: function() {
                        resolve();
                    },
                    error: function(xhr, status, error) {
                        reject(error);
                    }
                },
                rowGroup: {
                    dataSrc: ['uraiskpd', 'uraiprogram', 'uraikegiatan', 'uraisubkegiatan', 'urairekening']
                },
                order: [[1, 'asc']],
                drawCallback: function(settings) {
                    $('[data-toggle="tooltip"]').tooltip();

                    let page_info = table_sp2d_telah_terhubung.page.info(),
                        records_total = page_info.recordsTotal;

                    if (records_total !== 0) {
                        $('span#info_total_sp2d_telah_terhubung').text(numberFormat(records_total)).show();
                    } else {
                        $('span#info_total_sp2d_telah_terhubung').hide();
                    }

                    $('table#table_sp2d_telah_terhubung tr').on('click', '#detail_sp2d_telah_terhubung', function(e){
                        e.preventDefault();

                        let data = table_sp2d_telah_terhubung.row($(this).parents('tr')).data()
                        detail_sp2d_telah_terhubung(data)
                    });
                    
                    $('table#table_sp2d_telah_terhubung tr').on('click', '#unlink_sp2d', function(e){
                        e.preventDefault();

                        let data = table_sp2d_telah_terhubung.row($(this).parents('tr')).data()
                        unlink_paket(data)
                    });
                },
                columns: [
                    { 
                        data: 'action',
                        width: "5%",
                        class: 'fixed-side text-center',
                        searchable: false,
                        orderable: false
                    },
                    { 
                        data: 'nomor_sp2d',
                        name: 'nobukti',
                        width: "20%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            return `<span>${data}</span><br><span>${row.tanggal_sp2d}</span>`
                        }
                    },
                    { 
                        data: 'deskripsisp2d',
                        name: 'deskripsisp2d',
                        width: "40%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            result = `<span>${data}</span><br>`
                            result += `<span class="badge bg-info">Sumber : ${row.sumber}</span><br>`
                            if(row.alert){
                                result += `<span style="color: red; font-weight: bold;">${row.alert}</span>`
                            }
                            return result
                        }
                    },
                    { 
                        data: 'jenissp2d',
                        name: 'jenissp2d',
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return data ? data : '-';
                        }
                    },
                    { 
                        data: 'jumlah',
                        name: 'jumlah',
                        width: "10%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            var formattedMoney = money(data);
                            
                            if (data < 0) {
                                return '<span style="color: red; font-weight: bold;">' + formattedMoney + '</span>';
                            }

                            return formattedMoney;
                        }
                    },
                    { 
                        data: 'uraipekerjaan',
                        name: 'uraipekerjaan',
                        width: "20%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.kodepekerjaan ? row.uraipekerjaan : '-';
                        }
                    }
                ]
            });
        });
    };

    const sp2d_rekap = function() {
        return new Promise((resolve, reject) => {
            if (undefined !== table_sp2d_rekap) {
                table_sp2d_rekap.destroy();
                table_sp2d_rekap.clear().draw();
            }

            table_sp2d_rekap = $('table#table_sp2d_rekap').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: true,
                processing: true,
                info: true,
                paging: true,
                serverSide: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                ajax: {
                    url: "{{ route('pekerjaan.sp2d.sp2d-rekap') }}",
                    data: function(d){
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

                        d.sumber = $('input[name="check_sumber"]:checked').val();
                    },
                    complete: function() {
                        resolve();
                    },
                    error: function(xhr, status, error) {
                        reject(error);
                    }
                },
                rowGroup: {
                    dataSrc: ['uraiskpd']
                },
                order: [[1, 'asc']],
                drawCallback: function(settings) {
                    $('[data-toggle="tooltip"]').tooltip();

                    $('table#table_sp2d_rekap tr').on('click', '#detail_sp2d_rekap', function(e){
                        e.preventDefault();

                        let data = table_sp2d_rekap.row($(this).parents('tr')).data()
                        detail_sp2d_rekap(data)
                    });
                },
                columns: [
                    { 
                        data: 'action',
                        width: "5%",
                        class: 'fixed-side text-center',
                        searchable: false,
                        orderable: false
                    },
                    { 
                        data: 'nomor_sp2d',
                        name: 'nomor_sp2d',
                        width: "20%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            return `<span>${data}</span><br><span>${row.tanggal_sp2d_str}</span>`
                        }
                    },
                    { 
                        data: 'deskripsisp2d',
                        name: 'deskripsisp2d',
                        width: "60%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            result = `<span>${data}</span><br>`
                            result += `<span class="badge bg-info">Sumber : ${row.sumber}</span><br>`
                            if(row.alert){
                                result += `<span style="color: red; font-weight: bold;">${row.alert}</span>`
                            }
                            return result
                        }
                    },
                    { 
                        data: 'jenissp2d',
                        name: 'jenissp2d',
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return data ? data : '-';
                        }
                    },
                    { 
                        data: 'jumlah',
                        name: 'jumlah',
                        width: "10%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            var formattedMoney = money(data);
                            
                            if (data < 0) {
                                return '<span style="color: red; font-weight: bold;">' + formattedMoney + '</span>';
                            }

                            return formattedMoney;
                        }
                    }
                ]
            });
        });
    };

    // Tambah SP2D
    tambah_sp2d = function(){
        let form = $('#tambahSp2dForm');
        TriggerReset(form)

        $('#add_program, #add_kegiatan, #add_subkegiatan, #add_kabupaten, #add_rekening').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        $('select#add_skpd').select2({ 
            placeholder: 'Pilih Perangkat Daerah',
            dropdownParent: $('div#content_tambahSp2d'),
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.sp2d.list-skpd') }}",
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
                                id: item.kodeskpd + '-' + item.uraiskpd,
                                text: item.kodeskpd + ' - ' + item.uraiskpd
                            };
                        })
                    };
                },
                cache: true
            }
        }).val(null).trigger('change');

        // Program
        $('#add_skpd').on('change', function() {
            let kodeskpd = $(this).val();
            $('#add_program').val(null).trigger('change'); 
            $('#add_kegiatan').val(null).trigger('change');
            $('#add_subkegiatan').val(null).trigger('change'); 
            $('#add_rekening').val(null).trigger('change'); 

            if (kodeskpd) {
                $('#add_program').prop('disabled', false); 

                $('select#add_program').select2({
                    placeholder: 'Pilih Program',
                    allowClear: true,
                    dropdownParent: $('div#content_tambahSp2d'),
                    ajax: {
                        url: "{{ route('pekerjaan.sp2d.list-program') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                kodeskpd: kodeskpd.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        id: item.kodeprogram + '-' + item.uraiprogram,
                                        text: item.kodeprogram + ' - ' + item.uraiprogram,
                                        kodeskpd: item.kodeskpd,
                                        kodebidang: item.kodebidang
                                    };
                                })
                            };
                        },
                        cache: true
                    }
                }).val(null).trigger('change');
            } else {
                $('#add_program, #add_kegiatan, #add_subkegiatan').prop('disabled', true);
            }
        }).val(null).trigger('change');

        // Kegiatan
        $('#add_program').on('change', function() {
            let kodeskpd = $('#add_skpd').val();
            let kodeprogram = $(this).val();
            $('#add_kegiatan').val(null).trigger('change');
            $('#add_subkegiatan').val(null).trigger('change');
            $('#add_rekening').val(null).trigger('change');

            if (kodeprogram) {
                $('#add_kegiatan').prop('disabled', false); 
                $('select#add_kegiatan').select2({
                    placeholder: 'Pilih Kegiatan',
                    allowClear: true,
                    dropdownParent: $('div#content_tambahSp2d'),
                    ajax: {
                        url: "{{ route('pekerjaan.sp2d.list-kegiatan') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                kodeskpd: kodeskpd.split('-')[0],
                                kodebidang: kodeprogram.split('-')[0].substring(0,4),
                                kodeprogram: kodeprogram.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        id: item.kodekegiatan + '-' + item.uraikegiatan,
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
                }).val(null).trigger('change');
            } else {
                $('#add_kegiatan, #add_subkegiatan').prop('disabled', true); 
            }
        }).val(null).trigger('change');

        // Sub Kegiatan
        $('#add_kegiatan').on('change', function() {
            let kodeskpd = $('#add_skpd').val();
            let kodeprogram = $('#add_program').val();
            let kodekegiatan = $(this).val();
            $('#add_subkegiatan').val(null).trigger('change');
            $('#add_rekening').val(null).trigger('change');

            if (kodekegiatan) {
                $('#add_subkegiatan').prop('disabled', false); 

                $('select#add_subkegiatan').select2({
                    placeholder: 'Pilih Sub Kegiatan',
                    allowClear: true,
                    dropdownParent: $('div#content_tambahSp2d'),
                    ajax: {
                        url: "{{ route('pekerjaan.sp2d.list-subkegiatan') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                kodeskpd: kodeskpd.split('-')[0],
                                kodebidang: kodeprogram.split('-')[0].substring(0,4),
                                kodeprogram: kodeprogram.split('-')[0],
                                kodekegiatan: kodekegiatan.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        id: item.kodesubkegiatan + '-' + item.uraisubkegiatan,
                                        text: item.kodesubkegiatan + ' - ' + item.uraisubkegiatan
                                    };
                                })
                            };
                        },
                        cache: true
                    }
                }).val(null).trigger('change');
            } else {
                $('#add_subkegiatan').prop('disabled', true); 
            }
        }).val(null).trigger('change');

        // Rekening
        $('#add_subkegiatan').on('change', function() {
            let kodeskpd = $('#add_skpd').val();
            let kodeprogram = $('#add_program').val();
            let kodekegiatan = $('#add_kegiatan').val();
            let kodesubkegiatan = $(this).val();
            $('#add_rekening').val(null).trigger('change');

            if (kodesubkegiatan) {
                $('#add_rekening').prop('disabled', false); 

                $('select#add_rekening').select2({
                    placeholder: 'Pilih Rekening',
                    allowClear: true,
                    dropdownParent: $('div#content_tambahSp2d'),
                    ajax: {
                        url: "{{ route('pekerjaan.sp2d.list-rekening') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                kodeskpd: kodeskpd.split('-')[0],
                                kodebidang: kodeprogram.split('-')[0].substring(0,4),
                                kodeprogram: kodeprogram.split('-')[0],
                                kodekegiatan: kodekegiatan.split('-')[0],
                                kodesubkegiatan: kodesubkegiatan.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        id: item.koderekening + '-' + item.urairekening,
                                        text: item.koderekening + ' - ' + item.urairekening
                                    };
                                })
                            };
                        },
                        cache: true
                    }
                }).val(null).trigger('change');
            } else {
                $('#add_rekening').prop('disabled', true); 
            }
        }).val(null).trigger('change');

        $('input#add_tanggal_sp2d').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            locale: {
                format: 'DD/MM/YYYY'
            }
        }).val(null)

        $('#add_jumlah').inputmask({
            alias: 'decimal',
            min: 0,
            groupSeparator: '.',
            radixPoint: ',',
            digits: 2,
            autoGroup: true
        })

        $('div#tambahSp2dModal').on('show.bs.modal', function(){

            $('div#tambahSp2dModal').off('hidden.bs.modal')

            if ($('body').hasClass('modal-open')){
                $('div#tambahSp2dModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-success').on('xform-success', function(){
            table_sp2d.ajax.reload(null, false);
            table_sp2d_belum_terhubung.ajax.reload(null, false);
            table_sp2d_telah_terhubung.ajax.reload(null, false);

            $('div#tambahSp2dModal').modal('hide')
        })
    }

    // Hapus
    hapus = function(data, url) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ingin Menghapus data ini",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    data: {
                        _method: "delete"
                    },
                    type: 'POST',
                    success: function(res) {
                        if (res.status == 'success') {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: res.message, // Pesan dari server
                                icon: 'success',
                                timer: 2000,
                                confirmButtonText: 'OK'
                            });
                        } else if (res.status == 'error') {
                            Swal.fire({
                                title: 'Gagal!',
                                text: res.message, // Pesan dari server
                                icon: 'error',
                                timer: 3000,
                                confirmButtonText: 'OK'
                            });
                        }

                        // Reload data tabel
                        table_sp2d.ajax.reload(null, false);
                        table_sp2d_belum_terhubung.ajax.reload(null, false);
                        table_sp2d_telah_terhubung.ajax.reload(null, false);
                    },
                    error: function(err) {
                        let errorMessage = err.statusText;
                        if (err.responseJSON) {
                            errorMessage += ' | ' + err.responseJSON.message;
                        }

                        Swal.fire({
                            title: 'Terjadi Kesalahan!',
                            text: errorMessage,
                            icon: 'error',
                            timer: 3000,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    // Detail
    const detail_sp2d = function(data){
        Pace.start();
        $.ajax({
            url: "{{ route('pekerjaan.sp2d.detail-sp2d') }}",
            data: {
                kodeskpd: data.kodeskpd,
                kodebidang: data.kodebidang,
                kodeprogram: data.kodeprogram,
                kodekegiatan: data.kodekegiatan,
                kodesubkegiatan: data.kodesubkegiatan,
                koderekening: data.koderekening,
                nomor_sp2d: data.nomor_sp2d,
            },
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_detail_sp2d').show();
                $('#section_detail_sp2d').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder_detail_sp2d').hide();
                    $('#section_detail_sp2d').show();

                    // Update the modal with the received data
                    $('span#skpd_sp2d_view').text(res.data.kodeskpd ? res.data.kodeskpd + '. ' + res.data.uraiskpd : '-')
                    $('span#program_sp2d_view').text(res.data.kodeprogram ? res.data.kodeprogram + '. ' + res.data.uraiprogram : '-')
                    $('span#kegiatan_sp2d_view').text(res.data.kodekegiatan ? res.data.kodekegiatan + '. ' + res.data.uraikegiatan : '-')
                    $('span#subkegiatan_sp2d_view').text(res.data.kodesubkegiatan ? res.data.kodesubkegiatan + '. ' + res.data.uraisubkegiatan : '-')
                    $('span#rekening_sp2d_view').text(res.data.koderekening ? res.data.koderekening + '. ' + res.data.urairekening : '-')
                    $('span#paket_pekerjaan_sp2d_view').text(res.data.kodepekerjaan ? res.data.kodepekerjaan + '. ' + res.data.uraipekerjaan : '-')
                    $('span#tanggal_sp2d_view').text(res.data.tanggal_sp2d ? res.data.tanggal_sp2d : '-')
                    $('span#nosp2d_sp2d_view').text(res.data.nomor_sp2d ? res.data.nomor_sp2d : '-')
                    $('span#jenissp2d_sp2d_view').text(res.data.jenissp2d ? res.data.jenissp2d : '-')
                    $('span#deskripsisp2d_sp2d_view').text(res.data.deskripsisp2d ? res.data.deskripsisp2d : '-')
                    $('span#jumlah_sp2d_view').text(res.data.jumlah ? res.data.jumlah : '-')
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_detail_sp2d').show();
                    $('#section_detail_sp2d').hide();

                    $('#detailSp2dModal').modal('hide');
                }
                Pace.stop();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#detailSp2dModal').modal('hide');
                Pace.stop();
            }
        });

        $('#detailSp2dModal').modal('show')
    }

    const detail_sp2d_belum_terhubung = function(data){
        Pace.start();
        $.ajax({
            url: "{{ route('pekerjaan.sp2d.detail-sp2d-belum-terhubung') }}",
            data: {
                kodeskpd: data.kodeskpd,
                kodebidang: data.kodebidang,
                kodeprogram: data.kodeprogram,
                kodekegiatan: data.kodekegiatan,
                kodesubkegiatan: data.kodesubkegiatan,
                koderekening: data.koderekening,
                nomor_sp2d: data.nomor_sp2d
            },
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_detail_sp2d').show();
                $('#section_detail_sp2d').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder_detail_sp2d').hide();
                    $('#section_detail_sp2d').show();

                    // Update the modal with the received data
                    $('span#skpd_sp2d_view').text(res.data.kodeskpd ? res.data.kodeskpd + '. ' + res.data.uraiskpd : '-')
                    $('span#program_sp2d_view').text(res.data.kodeprogram ? res.data.kodeprogram + '. ' + res.data.uraiprogram : '-')
                    $('span#kegiatan_sp2d_view').text(res.data.kodekegiatan ? res.data.kodekegiatan + '. ' + res.data.uraikegiatan : '-')
                    $('span#subkegiatan_sp2d_view').text(res.data.kodesubkegiatan ? res.data.kodesubkegiatan + '. ' + res.data.uraisubkegiatan : '-')
                    $('span#rekening_sp2d_view').text(res.data.koderekening ? res.data.koderekening + '. ' + res.data.urairekening : '-')
                    $('span#paket_pekerjaan_sp2d_view').text('-')
                    $('span#tanggal_sp2d_view').text(res.data.tanggal_sp2d ? res.data.tanggal_sp2d : '-')
                    $('span#nosp2d_sp2d_view').text(res.data.nomor_sp2d ? res.data.nomor_sp2d : '-')
                    $('span#jenissp2d_sp2d_view').text(res.data.jenissp2d ? res.data.jenissp2d : '-')
                    $('span#deskripsisp2d_sp2d_view').text(res.data.deskripsisp2d ? res.data.deskripsisp2d : '-')
                    $('span#jumlah_sp2d_view').text(res.data.jumlah ? res.data.jumlah : '-')
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_detail_sp2d').show();
                    $('#section_detail_sp2d').hide();

                    $('#detailSp2dModal').modal('hide');
                }
                Pace.stop();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#detailSp2dModal').modal('hide');
                Pace.stop();
            }
        });

        $('#detailSp2dModal').modal('show')
    }

    const detail_sp2d_telah_terhubung = function(data){
        Pace.start();
        $.ajax({
            url: "{{ route('pekerjaan.sp2d.detail-sp2d-telah-terhubung') }}",
            data: {
                kodeskpd: data.kodeskpd,
                kodebidang: data.kodebidang,
                kodeprogram: data.kodeprogram,
                kodekegiatan: data.kodekegiatan,
                kodesubkegiatan: data.kodesubkegiatan,
                koderekening: data.koderekening,
                nomor_sp2d: data.nomor_sp2d,
            },
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_detail_sp2d').show();
                $('#section_detail_sp2d').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder_detail_sp2d').hide();
                    $('#section_detail_sp2d').show();

                    // Update the modal with the received data
                    $('span#skpd_sp2d_view').text(res.data.kodeskpd ? res.data.kodeskpd + '. ' + res.data.uraiskpd : '-')
                    $('span#program_sp2d_view').text(res.data.kodeprogram ? res.data.kodeprogram + '. ' + res.data.uraiprogram : '-')
                    $('span#kegiatan_sp2d_view').text(res.data.kodekegiatan ? res.data.kodekegiatan + '. ' + res.data.uraikegiatan : '-')
                    $('span#subkegiatan_sp2d_view').text(res.data.kodesubkegiatan ? res.data.kodesubkegiatan + '. ' + res.data.uraisubkegiatan : '-')
                    $('span#rekening_sp2d_view').text(res.data.koderekening ? res.data.koderekening + '. ' + res.data.urairekening : '-')
                    $('span#paket_pekerjaan_sp2d_view').text(res.data.kodepekerjaan ? res.data.kodepekerjaan + '. ' + res.data.uraipekerjaan : '-')
                    $('span#tanggal_sp2d_view').text(res.data.tanggal_sp2d ? res.data.tanggal_sp2d : '-')
                    $('span#nosp2d_sp2d_view').text(res.data.nomor_sp2d ? res.data.nomor_sp2d : '-')
                    $('span#jenissp2d_sp2d_view').text(res.data.jenissp2d ? res.data.jenissp2d : '-')
                    $('span#deskripsisp2d_sp2d_view').text(res.data.deskripsisp2d ? res.data.deskripsisp2d : '-')
                    $('span#jumlah_sp2d_view').text(res.data.jumlah ? res.data.jumlah : '-')
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_detail_sp2d').show();
                    $('#section_detail_sp2d').hide();

                    $('#detailSp2dModal').modal('hide');
                }
                Pace.stop();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#detailSp2dModal').modal('hide');
                Pace.stop();
            }
        });

        $('#detailSp2dModal').modal('show')
    }

    const detail_sp2d_rekap = function(data){
        Pace.start();
        $.ajax({
            url: "{{ route('pekerjaan.sp2d.detail-sp2d-rekap') }}",
            data: {
                kodeskpd: data.kodeskpd,
                nomor_sp2d: data.nomor_sp2d,
                tanggal_sp2d: data.tanggal_sp2d,
            },
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_detail_sp2d_rekap').show();
                $('#section_detail_sp2d_rekap').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder_detail_sp2d_rekap').hide();
                    $('#section_detail_sp2d_rekap').show();

                    // Update the modal with the received data
                    $('span#skpd_sp2d_view_rekap').text(res.data.kodeskpd ? res.data.kodeskpd + '. ' + res.data.uraiskpd : '-')
                    $('span#tanggal_sp2d_view_rekap').text(res.data.tanggal_sp2d ? res.data.tanggal_sp2d : '-')
                    $('span#nosp2d_sp2d_view_rekap').text(res.data.nomor_sp2d ? res.data.nomor_sp2d : '-')
                    $('span#jenissp2d_sp2d_view_rekap').text(res.data.jenissp2d ? res.data.jenissp2d : '-')
                    $('span#deskripsisp2d_sp2d_view_rekap').text(res.data.deskripsisp2d ? res.data.deskripsisp2d : '-')
                    $('span#jumlah_sp2d_view_rekap').text(res.data.jumlah ? money(res.data.jumlah) : '-')

                    // 1. Build grouping & sums
                    const grouped = {};
                    res.data.rekening.forEach(v => {
                    const prg = v.kodeprogram;
                    const keg = v.kodekegiatan;
                    const sub = v.kodesubkegiatan;
                    const nilai = parseFloat(v.jumlah);

                    // Inisialisasi Program
                    if (!grouped[prg]) {
                        grouped[prg] = {
                        uraiprogram: v.uraiprogram,
                        sum: 0,
                        kegiatan: {}
                        };
                    }
                    grouped[prg].sum += nilai;

                    // Inisialisasi Kegiatan
                    if (!grouped[prg].kegiatan[keg]) {
                        grouped[prg].kegiatan[keg] = {
                        uraikegiatan: v.uraikegiatan,
                        sum: 0,
                        subkeg: {}
                        };
                    }
                    grouped[prg].kegiatan[keg].sum += nilai;

                    // Inisialisasi Subkegiatan
                    if (!grouped[prg].kegiatan[keg].subkeg[sub]) {
                        grouped[prg].kegiatan[keg].subkeg[sub] = {
                        uraisubkegiatan: v.uraisubkegiatan,
                        sum: 0,
                        entries: []
                        };
                    }
                    grouped[prg].kegiatan[keg].subkeg[sub].sum += nilai;
                    grouped[prg].kegiatan[keg].subkeg[sub].entries.push(v);
                    });

                    // 2. Render tabel
                    let table_rekening = '';
                    let no = 1;
                    let total_pagu = 0;

                    // Jika data ada
                    if (res.data.rekening.length) {
                    Object.entries(grouped).forEach(([kodeprogram, prgObj]) => {
                        // Row Program dengan total di kolom kanan
                        table_rekening += `
                        <tr class="fw-bold">
                            <td></td>
                            <td>${kodeprogram}</td>
                            <td>${prgObj.uraiprogram}</td>
                            <td></td>
                            <td class="text-end">${money(prgObj.sum)}</td>
                        </tr>`;

                        Object.entries(prgObj.kegiatan).forEach(([kodekegiatan, kegObj]) => {
                        // Row Kegiatan dengan total
                        table_rekening += `
                            <tr class="fw-bold">
                            <td></td>
                            <td>${kodekegiatan}</td>
                            <td>${kegObj.uraikegiatan}</td>
                            <td></td>
                            <td class="text-end">${money(kegObj.sum)}</td>
                            </tr>`;

                        Object.entries(kegObj.subkeg).forEach(([kodesubkeg, subObj]) => {
                            // Row Subkegiatan dengan total
                            table_rekening += `
                            <tr class="fw-bold">
                                <td></td>
                                <td>${kodesubkeg}</td>
                                <td>${subObj.uraisubkegiatan}</td>
                                <td></td>
                                <td class="text-end">${money(subObj.sum)}</td>
                            </tr>`;

                            // Row Detail rekening
                            subObj.entries.forEach(v => {
                            table_rekening += `
                                <tr>
                                <td class="text-center">${no++}</td>
                                <td>${v.koderekening}</td>
                                <td>${v.urairekening}</td>
                                <td>${v.uraipekerjaan}</td>
                                <td class="text-end">${money(v.jumlah)}</td>
                                </tr>`;
                            total_pagu += parseFloat(v.jumlah);
                            });
                        });
                        });
                    });

                    // Total keseluruhan di paling bawah
                    table_rekening += `
                        <tr class="fw-bold text-end table-success">
                        <td></td>
                        <td colspan="3">Total Keseluruhan</td>
                        <td>${money(total_pagu)}</td>
                        </tr>`;
                    }
                    else {
                    table_rekening = `
                        <tr>
                        <td class="text-center" colspan="4">Tidak ada data</td>
                        </tr>`;
                    }

                    $('#detail_data_rekening').html(table_rekening);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_detail_sp2d_rekap').show();
                    $('#section_detail_sp2d_rekap').hide();

                    $('#detailSp2dRekapModal').modal('hide');
                }
                Pace.stop();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#detailSp2dRekapModal').modal('hide');
                Pace.stop();
            }
        });

        $('#detailSp2dRekapModal').modal('show')
    }

    const tautan_paket = function(data) {
        Pace.start();
        
        // Validasi data input
        if (!data || typeof data !== 'object') {
            console.error('Data parameter tidak valid');
            Pace.stop();
            return;
        }
        
        // ============ TAMBAHKAN: RESET MODAL STATE ============
        const resetModalState = () => {
            // Reset form
            $('form#form_link_paket').trigger('reset');
            
            // Clear semua data yang tersimpan di form
            $('form#form_link_paket').data('kodeskpd', '');
            $('form#form_link_paket').data('nosp2d', '');
            $('form#form_link_paket').data('kodebidang', '');
            $('form#form_link_paket').data('kodeprogram', '');
            $('form#form_link_paket').data('kodekegiatan', '');
            $('form#form_link_paket').data('kodesubkegiatan', '');
            $('form#form_link_paket').data('koderekening', '');
            $('form#form_link_paket').data('selected_paket', '');
            $('form#form_link_paket').data('selected_paket_nilai', '');
            
            // Reset tampilan view
            $('span#skpd_t_paket_view, span#program_t_paket_view, span#kegiatan_t_paket_view, span#subkegiatan_t_paket_view, span#rekening_t_paket_view').text('-');
            $('span#tanggal_t_paket_view, span#nosp2d_t_paket_view, span#jenissp2d_t_paket_view, span#deskripsisp2d_t_paket_view').text('-');
            $('span#jumlah_t_paket_view').text('Rp 0');
            $('#total_nilai_paket_sp2d').text('Rp 0');
            
            // Hapus class highlight dari semua row
            $('tbody tr').removeClass('table-primary');
            
            // Uncheck semua radio button
            $('input.link_paket_radio').prop('checked', false);
            
            // Reset nilai display
            $('.nilai-paket-display').text('-');
            
            // PERBAIKAN: Destroy DataTable dengan aman untuk tabel kosong
            const $table = $('#data_paket_sp2d');
            if ($table.length) {
                try {
                    // Cek apakah DataTable terinisialisasi
                    if ($.fn.DataTable && $.fn.DataTable.isDataTable($table[0])) {
                        const table = $table.DataTable();
                        if (table && typeof table.destroy === 'function') {
                            table.destroy();
                        }
                    }
                } catch (e) {
                    console.warn('Error destroying DataTable:', e);
                    // Fallback: hapus DataTable instance secara manual
                    if ($table.data('DataTable')) {
                        $table.data('DataTable', null);
                    }
                }
            }
            
            // Kosongkan tbody
            const $tbody = $('tbody', 'table#data_paket_sp2d');
            if ($tbody.length) {
                $tbody.html('');
            }
        };
        // ======================================================
        
        // Fungsi helper format mata uang
        const formatMoney = (amount) => {
            if (isNaN(amount) || amount === null) return 'Rp 0';
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
        };
        
        // Fungsi escape HTML
        const escapeHtml = (text) => {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        };
        
        // Fungsi tampilkan error
        const showError = (title, message) => {
            Swal.fire({
                icon: 'error',
                title: title,
                html: message,
                confirmButtonText: 'OK'
            });
        };
        
        // Fungsi tampilkan warning
        const showWarning = (title, message) => {
            Swal.fire({
                icon: 'warning',
                title: title,
                text: message,
                confirmButtonText: 'OK'
            });
        };
        
        // Fungsi tutup modal
        const closeModal = () => {
            const $modal = $('div#tautanPaketModal');
            if ($modal.length) {
                $modal.modal('hide');
            }
            resetModalState();
        };
        
        // Fungsi refresh datatables
        const refreshDataTables = () => {
            if (typeof table_sp2d_belum_terhubung !== 'undefined' && table_sp2d_belum_terhubung && table_sp2d_belum_terhubung.ajax) {
                table_sp2d_belum_terhubung.ajax.reload(null, false);
            }
            if (typeof table_sp2d_telah_terhubung !== 'undefined' && table_sp2d_telah_terhubung && table_sp2d_telah_terhubung.ajax) {
                table_sp2d_telah_terhubung.ajax.reload(null, false);
            }
        };
        
        // Fungsi submit data
        const submitFormData = (kodePekerjaan, nilaiPaket) => {
            const form = $('form#form_link_paket');
            const submitData = {
                kodeskpd: form.data('kodeskpd'),
                nosp2d: form.data('nosp2d'),
                kodebidang: form.data('kodebidang'),
                kodeprogram: form.data('kodeprogram'),
                kodekegiatan: form.data('kodekegiatan'),
                kodesubkegiatan: form.data('kodesubkegiatan'),
                koderekening: form.data('koderekening'),
                kode_pekerjaan: kodePekerjaan,
                nilai_paket: nilaiPaket,
                _token: $('meta[name="csrf-token"]').attr('content')
            };
            
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang menyimpan data',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: submitData,
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message || 'Paket berhasil ditautkan',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            closeModal();
                            refreshDataTables();
                        });
                    } else {
                        showError('Gagal', response.message || 'Terjadi kesalahan');
                    }
                },
                error: function(xhr) {
                    let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                    showError('Terjadi kesalahan', errorMessage);
                }
            });
        };
        
        // Fungsi setup form submit handler
        const setupFormSubmitHandler = (nilaiSp2dTotal) => {
            $('form#form_link_paket').off('submit').on('submit', function(e) {
                e.preventDefault();
                
                const selectedRadio = $('input.link_paket_radio:checked');
                const selectedPaketValue = selectedRadio.val();
                
                if (!selectedPaketValue) {
                    showWarning('Pilih Paket', 'Silakan pilih paket pekerjaan terlebih dahulu.');
                    return false;
                }
                
                const selectedPagu = selectedRadio.data('nilai');
                submitFormData(selectedPaketValue, selectedPagu);
                return false;
            });
        };
        
        // PERBAIKAN: Fungsi inisialisasi datatable dengan CORS handling
        const initializeDataTable = () => {
            const $table = $('#data_paket_sp2d');
            
            // Cek apakah tabel memiliki data
            const hasData = $table.find('tbody tr').length > 0 && !$table.find('tbody tr td[colspan]').length;
            
            if (!hasData) {
                console.log('Tabel kosong, tidak perlu inisialisasi DataTable');
                return;
            }
            
            // Destroy existing DataTable dengan aman
            if ($table.length && $.fn.DataTable && $.fn.DataTable.isDataTable($table[0])) {
                try {
                    const existingTable = $table.DataTable();
                    if (existingTable && typeof existingTable.destroy === 'function') {
                        existingTable.destroy();
                    }
                } catch (e) {
                    console.warn('Error destroying DataTable:', e);
                    if ($table.data('DataTable')) {
                        $table.data('DataTable', null);
                    }
                }
            }
            
            // Konfigurasi DataTable tanpa external CDN (untuk menghindari CORS)
            const config = {
                pageLength: 10,
                lengthChange: true,
                ordering: true,
                searching: true,
                destroy: true,
                language: {
                    // Gunakan bahasa Indonesia langsung tanpa external file
                    "decimal": "",
                    "emptyTable": "Tidak ada data paket pekerjaan yang tersedia",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                    "infoFiltered": "(difilter dari _MAX_ total data)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "loadingRecords": "Memuat...",
                    "processing": "Memproses...",
                    "search": "Cari:",
                    "zeroRecords": "Tidak ada data yang cocok",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    },
                    "aria": {
                        "sortAscending": ": aktifkan untuk mengurutkan kolom ascending",
                        "sortDescending": ": aktifkan untuk mengurutkan kolom descending"
                    }
                },
                columnDefs: [
                    { orderable: false, targets: [1, 5] }
                ],
                // PERBAIKAN: Init callback untuk menangani tabel kosong
                initComplete: function(settings, json) {
                    console.log('DataTable initialized');
                }
            };
            
            // Inisialisasi DataTable
            $table.DataTable(config);
        };
        
        // Reset state sebelum load data baru
        resetModalState();
        
        // AJAX request
        $.ajax({
            url: "{{ route('pekerjaan.sp2d.pre-tautan-paket') }}",
            data: {
                kodeskpd: data.kodeskpd || '',
                kodebidang: data.kodebidang || '',
                kodeprogram: data.kodeprogram || '',
                kodekegiatan: data.kodekegiatan || '',
                kodesubkegiatan: data.kodesubkegiatan || '',
                koderekening: data.koderekening || '',
                nomor_sp2d: data.nomor_sp2d || ''
            },
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_tautan_paket').show();
                $('#section_tautan_paket').hide();
            },
            success: function(res) {
                if (res.status === 'success' && res.data) {
                    let form = $('form#form_link_paket');
                    $('#placeholder_tautan_paket').hide();
                    $('#section_tautan_paket').show();

                    let nilaiSp2dNumber = parseFloat(res.data.sp2d?.jumlah) || 0;
                    
                    // Update view data SP2D
                    $('span#skpd_t_paket_view').text(res.data.sp2d?.kodeskpd ? `${res.data.sp2d.kodeskpd}. ${res.data.sp2d.uraiskpd || ''}` : '-');
                    $('span#program_t_paket_view').text(res.data.sp2d?.kodeprogram ? `${res.data.sp2d.kodeprogram}. ${res.data.sp2d.uraiprogram || ''}` : '-');
                    $('span#kegiatan_t_paket_view').text(res.data.sp2d?.kodekegiatan ? `${res.data.sp2d.kodekegiatan}. ${res.data.sp2d.uraikegiatan || ''}` : '-');
                    $('span#subkegiatan_t_paket_view').text(res.data.sp2d?.kodesubkegiatan ? `${res.data.sp2d.kodesubkegiatan}. ${res.data.sp2d.uraisubkegiatan || ''}` : '-');
                    $('span#rekening_t_paket_view').text(res.data.sp2d?.koderekening ? `${res.data.sp2d.koderekening}. ${res.data.sp2d.urairekening || ''}` : '-');
                    $('span#tanggal_t_paket_view').text(res.data.sp2d?.tanggal_sp2d || '-');
                    $('span#nosp2d_t_paket_view').text(res.data.sp2d?.nomor_sp2d || '-');
                    $('span#jenissp2d_t_paket_view').text(res.data.sp2d?.jenissp2d || '-');
                    $('span#deskripsisp2d_t_paket_view').text(res.data.sp2d?.deskripsisp2d || '-');
                    $('span#jumlah_t_paket_view').text(formatMoney(nilaiSp2dNumber));

                    // Simpan data ke form
                    form.data('kodeskpd', res.data.sp2d?.kodeskpd || '');
                    form.data('nosp2d', res.data.sp2d?.nomor_sp2d || '');
                    form.data('kodebidang', res.data.sp2d?.kodebidang || '');
                    form.data('kodeprogram', res.data.sp2d?.kodeprogram || '');
                    form.data('kodekegiatan', res.data.sp2d?.kodekegiatan || '');
                    form.data('kodesubkegiatan', res.data.sp2d?.kodesubkegiatan || '');
                    form.data('koderekening', res.data.sp2d?.koderekening || '');
                    
                    $('#data_paket_sp2d').data('total-pagu', nilaiSp2dNumber);

                    // Build tabel paket
                    let paketData = res.data.paket || [];
                    let paket_sp2d_tr = '';

                    if (paketData.length > 0) {
                        paketData.forEach((item, i) => {
                            const nomor = i + 1;
                            const kodePekerjaan = item.kodepekerjaan || '';
                            const uraianPekerjaan = (item.uraipekerjaan || '').replace(/"/g, '&quot;');
                            const pelaksanaPerusahaan = item.pelaksana_namaperusahaan || '';
                            const jenisPengadaan = item.jenispengadaan || '-';
                            const metodePengadaan = item.metodepengadaan || '-';
                            const jenisMetodePengadaan = item.jenismetodepengadaan || '';
                            const paguValue = parseFloat(item.pagu_p) || 0;
                            const realisasiKeuangan = parseFloat(item.realisasi_keuangan) || 0;
                            const sisaPagu = paguValue - realisasiKeuangan;
                            
                            const paguFormatted = formatMoney(paguValue);
                            const realisasiFormatted = formatMoney(realisasiKeuangan);
                            const sisaPaguFormatted = formatMoney(sisaPagu);
                            const nilaiSp2dFormatted = formatMoney(nilaiSp2dNumber);
                            
                            const isDisabled = realisasiKeuangan >= paguValue && paguValue > 0;
                            const disabledAttr = isDisabled ? 'disabled' : '';
                            const rowClass = isDisabled ? 'table-secondary' : '';
                            const tooltipTitle = isDisabled ? 'Paket ini sudah terealisasi penuh, tidak dapat dipilih' : '';

                            paket_sp2d_tr += `
                                <tr data-kode="${kodePekerjaan}" data-pagu="${paguValue}" data-realisasi="${realisasiKeuangan}" class="${rowClass}">
                                    <td class="text-center">${nomor}</td>
                                    <td>
                                        <div class="form-check">
                                            <input 
                                                type="radio" 
                                                name="selected_paket" 
                                                id="link_paket_radio_${nomor}" 
                                                class="form-check-input link_paket_radio" 
                                                value="${kodePekerjaan}"
                                                data-kode-pekerjaan="${kodePekerjaan}"
                                                data-pagu="${paguValue}"
                                                data-realisasi="${realisasiKeuangan}"
                                                data-sisa-pagu="${sisaPagu}"
                                                data-pagu-formatted="${paguFormatted}"
                                                data-nilai-formatted="${nilaiSp2dFormatted}"
                                                data-nilai="${nilaiSp2dNumber}"
                                                data-uraian="${uraianPekerjaan}"
                                                ${disabledAttr}
                                                ${tooltipTitle ? `title="${tooltipTitle}"` : ''}
                                            >
                                            <label for="link_paket_radio_${nomor}" class="form-check-label ms-3 ${isDisabled ? 'text-muted' : ''}">
                                                ${kodePekerjaan} - ${uraianPekerjaan}
                                            </label>
                                        </div>
                                        ${pelaksanaPerusahaan ? `<span class="badge badge-info mt-1 d-inline-block">${escapeHtml(pelaksanaPerusahaan)}</span>` : ''}
                                        ${isDisabled ? `<span class="badge bg-danger mt-1 d-inline-block ms-2"><i class="fas fa-ban me-1"></i>Habis</span>` : ''}
                                    </td>
                                    <td>${escapeHtml(jenisPengadaan)}</td>
                                    <td>${escapeHtml(metodePengadaan)}${jenisMetodePengadaan ? `<br><small>${escapeHtml(jenisMetodePengadaan)}</small>` : ''}</td>
                                    <td class="text-end">${paguFormatted}</td>
                                    <td class="text-end">
                                        ${realisasiFormatted}
                                    </td>
                                    <td class="text-end ${sisaPagu <= 0 ? 'text-danger' : (sisaPagu < nilaiSp2dNumber ? 'text-warning' : '')}">
                                        <strong>${sisaPaguFormatted}</strong>
                                        ${sisaPagu < nilaiSp2dNumber && sisaPagu > 0 ? 
                                            `<br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Kurang</small>` : ''}
                                    </td>
                                    <td class="text-end paket-nilai" data-kode="${kodePekerjaan}">
                                        <span class="nilai-paket-display">-</span>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        // PERBAIKAN: Tampilkan pesan untuk tabel kosong
                        paket_sp2d_tr = `
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Tidak ada paket pekerjaan tersedia.
                                </td>
                            </tr>
                        `;
                    }

                    const $tbody = $('tbody', 'table#data_paket_sp2d');
                    if ($tbody.length) {
                        $tbody.html(paket_sp2d_tr);
                    }

                    // Setup form submit handler
                    setupFormSubmitHandler(nilaiSp2dNumber);
                    
                    // PERBAIKAN: Inisialisasi DataTable hanya jika ada data
                    if (paketData.length > 0) {
                        initializeDataTable();
                    } else {
                        console.log('Tabel kosong, DataTable tidak diinisialisasi');
                        // Hapus DataTable jika ada
                        const $table = $('#data_paket_sp2d');
                        if ($.fn.DataTable && $.fn.DataTable.isDataTable($table[0])) {
                            try {
                                $table.DataTable().destroy();
                            } catch(e) {}
                        }
                    }
                    
                    // Event handler untuk radio button
                    $('input.link_paket_radio').off('change').on('change', function() {
                        const selectedRadio = $(this);
                        const selectedPagu = parseFloat(selectedRadio.data('pagu')) || 0;
                        const selectedRealisasi = parseFloat(selectedRadio.data('realisasi')) || 0;
                        const selectedSisaPagu = parseFloat(selectedRadio.data('sisa-pagu')) || 0;
                        const selectedNilaiFormatted = selectedRadio.data('nilai-formatted') || '0';
                        const selectedKode = selectedRadio.val();
                        
                        // Ambil nilai SP2D
                        const nilaiSp2dText = $('#jumlah_t_paket_view').text().replace('Rp ', '').replace(/\./g, '').trim();
                        const nilaiSp2d = parseFloat(nilaiSp2dText) || 0;
                        
                        // HITUNG: Realisasi + SP2D dan Sisa Pagu - SP2D
                        const realisasiSetelahSp2d = selectedRealisasi + nilaiSp2d;
                        const sisaSetelahSp2d = selectedSisaPagu - nilaiSp2d;
                        
                        // Format mata uang
                        const formatRupiah = (angka) => {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(angka));
                        };
                        
                        // Reset semua baris ke nilai aslinya terlebih dahulu
                        $('tbody tr').each(function() {
                            const $row = $(this);
                            const originalRealisasi = $row.data('original-realisasi');
                            const originalSisaPagu = $row.data('original-sisa-pagu');
                            
                            if (originalRealisasi !== undefined && originalSisaPagu !== undefined) {
                                // Kembalikan ke nilai asli
                                $row.find('td:eq(5)').html(formatRupiah(originalRealisasi));
                                $row.find('td:eq(6)').html(`<strong>${formatRupiah(originalSisaPagu)}</strong>`);
                            }
                        });
                        
                        // Hapus class highlight dari semua row
                        $('tbody tr').removeClass('table-primary');
                        
                        if (selectedRadio.is(':checked')) {
                            const $selectedRow = selectedRadio.closest('tr');
                            $selectedRow.addClass('table-primary');
                            
                            // Simpan nilai asli jika belum ada
                            if ($selectedRow.data('original-realisasi') === undefined) {
                                $selectedRow.data('original-realisasi', selectedRealisasi);
                                $selectedRow.data('original-sisa-pagu', selectedSisaPagu);
                            }
                            
                            // UPDATE kolom Realisasi (kolom ke-6, index 5)
                            const realisasiCell = $selectedRow.find('td:eq(5)');
                            const realisasiFormatted = formatRupiah(realisasiSetelahSp2d);
                            const realisasiClass = realisasiSetelahSp2d > selectedPagu ? 'text-danger' : '';
                            realisasiCell.html(`${realisasiFormatted}${realisasiSetelahSp2d > selectedPagu ? '<br><small class="text-danger">Melebihi Pagu!</small>' : ''}`);
                            
                            // UPDATE kolom Sisa Pagu (kolom ke-7, index 6)
                            const sisaCell = $selectedRow.find('td:eq(6)');
                            const sisaFormatted = formatRupiah(sisaSetelahSp2d);
                            let sisaClass = '';
                            let warningText = '';
                            
                            if (sisaSetelahSp2d < 0) {
                                sisaClass = 'text-danger';
                                warningText = '<br><small class="text-danger">Over Budget!</small>';
                            } else if (sisaSetelahSp2d === 0) {
                                sisaClass = 'text-warning';
                                warningText = '<br><small class="text-warning">Habis</small>';
                            } else if (sisaSetelahSp2d < nilaiSp2d) {
                                sisaClass = 'text-warning';
                                warningText = '<br><small class="text-warning">Kurang</small>';
                            }
                            
                            sisaCell.html(`<strong class="${sisaClass}">${sisaFormatted}</strong>${warningText}`);
                            
                            // UPDATE kolom Nilai SP2D (kolom ke-8, index 7)
                            $selectedRow.find('td:eq(7)').find('.nilai-paket-display').text(selectedNilaiFormatted);
                            
                            // Update total nilai di footer
                            $('#total_nilai_paket_sp2d').text(selectedNilaiFormatted);
                            
                            // Simpan data ke form
                            $('form#form_link_paket').data('selected_paket', selectedKode);
                            $('form#form_link_paket').data('selected_paket_nilai', selectedPagu);
                            
                            // Tampilkan peringatan jika melebihi pagu
                            if (realisasiSetelahSp2d > selectedPagu) {
                                showWarning('Perhatian!', `Penambahan SP2D akan membuat realisasi melebihi pagu paket!`);
                            }
                        }
                    });
                    
                } else {
                    showError('Gagal memuat data', res.message || 'Silakan coba lagi.');
                    closeModal();
                }
                Pace.stop();
            },
            error: function(xhr, status, error) {
                let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                showError('Terjadi kesalahan', errorMessage);
                closeModal();
                Pace.stop();
            }
        });
        
        // Tampilkan modal dengan event handler yang bersih
        const $modal = $('div#tautanPaketModal');
        if ($modal.length) {
            $modal.off('show.bs.modal').on('show.bs.modal', function() {
                $(this).off('hidden.bs.modal');
                $(this).on('hidden.bs.modal', function() {
                    resetModalState();
                    if ($('body').hasClass('modal-open')) {
                        $('body').addClass('modal-open');
                    }
                });
            }).modal('show');
        }
    };

    // Fungsi untuk memperbarui format jumlah dan pengecekan
    const refreshPaketAndJumlahFormat = () => {
        let total = money_obj(0);

        $('input.link_paket').each(function () {
            const input = $(this);
            let value = decimal_format(input.val()) || 0;
            const maxInput = parseFloat(input.data('max-pagu')) || 999999999999999999999999999999999;

            if(maxInput > 0){
                if (value > maxInput) {
                    value = maxInput;
                    Swal.fire({
                        icon: 'warning',
                        title: 'Nilai Melebihi Batas',
                        text: `Nilai pagu tidak boleh lebih dari ${money_obj(maxInput).format()}`,
                    });
                }
            }

            const formattedValue = money_obj(value).format();
            input.val(formattedValue);
            total = total.add(money_obj(value));
        });

        $('th#total_nilai_paket_sp2d').text(total.format());
    };

    const refreshPaketCheck = () => {
        const allChecked = $('input.link_paket_check').map(function () {
            const isChecked = $(this).is(':checked');
            const input = $(`#${$(this).attr('link_paket_id')}`);
            input.prop('disabled', !isChecked);
            if (!isChecked) input.val('');
            return isChecked;
        }).get().every(Boolean);

        $('#link_all_paket_check').prop('checked', allChecked);

        refreshPaketAndJumlahFormat();
    };

    const unlink_paket = function(data){
        // Tampilkan dialog konfirmasi terlebih dahulu
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Aksi ini akan melepaskan Paket. Apakah Anda ingin melanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, lepaskan!',
            cancelButtonText: 'Tidak, batalkan!'
        }).then((result) => {
            if (result.isConfirmed) {
                Pace.start();
                $.ajax({
                    url: "{{ route('pekerjaan.sp2d.lepaskan-paket') }}",
                    data: {
                        kodeskpd: data.kodeskpd,
                        kodebidang: data.kodebidang,
                        kodeprogram: data.kodeprogram,
                        kodekegiatan: data.kodekegiatan,
                        kodesubkegiatan: data.kodesubkegiatan,
                        koderekening: data.koderekening,
                        nomor_sp2d: data.nomor_sp2d,
                        kodepekerjaan: data.kodepekerjaan
                    },
                    method: 'post',
                    success: function(res){
                        if ('success' == res.status) {
                            // Tampilkan SweetAlert dengan icon success
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message
                            });

                            table_sp2d_belum_terhubung.ajax.reload(null, false)
                            table_sp2d_telah_terhubung.ajax.reload(null, false)
                        } else if ('error' == res.status) {
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: res.message
                            });
                        }

                        Pace.stop();

                    },
                    error: function(xhr, status, error){
                        let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                            ? xhr.responseJSON.message 
                            : 'Terjadi kesalahan. Silakan coba lagi.';
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi kesalahan',
                            text: errorMessage,
                        });
                        Pace.stop();
                    }
                });
            }
        });
    }

</script>
@endsection