@extends('layouts.app')


@section('content')
<style>
    <style>
    #data_paket_sp2d tbody tr td {
        vertical-align: top;
        padding-top: 14px;
        padding-bottom: 14px;
    }

    #data_paket_sp2d .paket-cell {
        min-height: 72px;
    }

    #data_paket_sp2d .paket-title {
        display: block;
        font-weight: 700;
        color: #5f6773;
        line-height: 1.35;
        cursor: pointer;
        margin: 0;
    }

    #data_paket_sp2d .paket-meta {
        margin-top: 6px;
        font-size: 13px;
        line-height: 1.4;
    }

    #data_paket_sp2d .label-meta {
        color: #8a94a6;
        margin-right: 6px;
    }

    #data_paket_sp2d .value-meta {
        color: #d39b00;
        font-weight: 700;
    }

    #data_paket_sp2d .paket-nominal {
        min-width: 160px;
        border-radius: 6px;
    }

    #data_paket_sp2d .form-check-input {
        margin-top: 2px;
    }

    #data_paket_sp2d tbody tr:hover {
        background-color: #fafbfd;
    }

    #data_paket_sp2d .paket-cell {
        width: 100%;
    }

    #data_paket_sp2d .paket-info {
        min-width: 0;
    }

    #data_paket_sp2d .paket-title {
        font-weight: 600;
        line-height: 1.35;
        word-break: break-word;
    }

    #data_paket_sp2d .paket-meta {
        font-size: 13px;
        line-height: 1.4;
    }

    #data_paket_sp2d .paket-nominal {
        min-width: 140px;
    }
</style>
</style>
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
                                                    <label for="fil_sumber">Sumber</label>
                                                    <select class="form-control" id="fil_sumber"
                                                        name="fil_sumber"
                                                        style="width: 100%; height:36px;">
                                                        <option value="">Semua</option>
                                                        <option value="sipd">SIPD</option>
                                                        <option value="manual">Manual</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_tanggal_sp2d">Tanggal SP2D</label>
                                                    <input type="text" class="form-control" id="fil_tanggal_sp2d" name="fil_tanggal_sp2d" placeholder="Pilih Rentang Tanggal" readonly style="background-color: white;">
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
                                                        <th class="align-middle fw-bold">Nilai Jurnal (Rp)</th>
                                                        <th class="align-middle fw-bold">Nilai Sudah tautkan (Rp)</th>
                                                        <th class="align-middle fw-bold">Nilai Belum tautkan (Rp)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="7" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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
                                    <div class="row">
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered display" width="100%" id="table_sp2d_telah_terhubung">
                                                <thead class="bg-apik text-center">
                                                    <tr>
                                                        <th class="align-middle fw-bold">Aksi</th>
                                                        <th class="align-middle fw-bold">Nomor & Tanggal</th>
                                                        <th class="align-middle fw-bold">Deskripsi</th>
                                                        <th class="align-middle fw-bold">Jenis</th>
                                                        <th class="align-middle fw-bold">Nilai Jurnal (Rp)</th>
                                                        <th class="align-middle fw-bold">Nilai tautan (Rp)</th>
                                                        <th class="align-middle fw-bold">Paket Pekerjaan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="7" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

        $('#fil_sumber').on('change', function() {
            if (table_sp2d_rekap) table_sp2d_rekap.ajax.reload(null, false);
            if (table_sp2d) table_sp2d.ajax.reload(null, false);
            if (table_sp2d_belum_terhubung) table_sp2d_belum_terhubung.ajax.reload(null, false);
            if (table_sp2d_telah_terhubung) table_sp2d_telah_terhubung.ajax.reload(null, false);
        });

        $('#fil_tanggal_sp2d').daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear',
                format: 'DD/MM/YYYY'
            }
        });

        $('#fil_tanggal_sp2d').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            if (table_sp2d_rekap) table_sp2d_rekap.ajax.reload(null, false);
            if (table_sp2d) table_sp2d.ajax.reload(null, false);
            if (table_sp2d_belum_terhubung) table_sp2d_belum_terhubung.ajax.reload(null, false);
            if (table_sp2d_telah_terhubung) table_sp2d_telah_terhubung.ajax.reload(null, false);
        });

        $('#fil_tanggal_sp2d').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            if (table_sp2d_rekap) table_sp2d_rekap.ajax.reload(null, false);
            if (table_sp2d) table_sp2d.ajax.reload(null, false);
            if (table_sp2d_belum_terhubung) table_sp2d_belum_terhubung.ajax.reload(null, false);
            if (table_sp2d_telah_terhubung) table_sp2d_telah_terhubung.ajax.reload(null, false);
        });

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
                        
                        if ($('#fil_sumber').val()) {
                            d.sumber = $('#fil_sumber').val()
                        }
                        
                        if ($('#fil_tanggal_sp2d').val()) {
                            d.tanggal_sp2d = $('#fil_tanggal_sp2d').val()
                        }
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
                        
                        if ($('#fil_sumber').val()) {
                            d.sumber = $('#fil_sumber').val()
                        }
                        
                        if ($('#fil_tanggal_sp2d').val()) {
                            d.tanggal_sp2d = $('#fil_tanggal_sp2d').val()
                        }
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
                        data: 'jumlah_jurnal',
                        name: 'jumlah_jurnal',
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
                        data: 'jumlah_sudah_diplot',
                        name: 'jumlah_sudah_diplot',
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
                        data: 'jumlah_belum_diplot',
                        name: 'jumlah_belum_diplot',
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
                        
                        if ($('#fil_sumber').val()) {
                            d.sumber = $('#fil_sumber').val()
                        }
                        
                        if ($('#fil_tanggal_sp2d').val()) {
                            d.tanggal_sp2d = $('#fil_tanggal_sp2d').val()
                        }
                    },
                    complete: function() {
                        resolve();
                    },
                    error: function(xhr, status, error) {
                        reject(error);
                    }
                },
                rowGroup: {
                    dataSrc: ['uraiskpd_display', 'uraiprogram_display', 'uraikegiatan_display', 'uraisubkegiatan_display', 'urairekening_display']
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
                        let data = table_sp2d_telah_terhubung.row($(this).parents('tr')).data();
                        detail_sp2d_telah_terhubung(data);
                    });
                    
                    $('table#table_sp2d_telah_terhubung tr').on('click', '#unlink_sp2d', function(e){
                        e.preventDefault();
                        let data = table_sp2d_telah_terhubung.row($(this).parents('tr')).data();
                        unlink_paket(data);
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
                        width: "12%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            return `<span class="fw-bold">${data}</span><br><span class="text-muted small">${row.tanggal_sp2d_formatted}</span>`;
                        }
                    },
                    { 
                        data: 'deskripsisp2d',
                        name: 'deskripsisp2d',
                        width: "28%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            let result = `<span>${data || '-'}</span><br>`;
                            result += `<span class="badge bg-info">Sumber : ${row.sumber || 'SIPD'}</span>`;
                            result += `<span class="badge bg-secondary ms-1">Status : ${row.status_plot || '-'}</span>`;
                            if(row.alert){
                                result += `<br><span class="text-danger fw-bold">${row.alert}</span>`;
                            }
                            return result;
                        }
                    },
                    { 
                        data: 'jenissp2d',
                        name: 'jenissp2d',
                        width: "8%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return data ? data : '-';
                        }
                    },
                    { 
                        data: 'jumlah_total_sp2d',
                        name: 'jumlah_total_sp2d',
                        width: "15%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return money(data);
                        }
                    },
                    { 
                        data: 'jumlah_plot',
                        name: 'jumlah_plot',
                        width: "15%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            let formattedMoney = money(data);
                            let totalSp2d = row.jumlah_total_sp2d;
                            
                            return formattedMoney;
                        }
                    },
                    { 
                        data: 'uraipekerjaan',
                        name: 'uraipekerjaan',
                        width: "17%",
                        class: 'fixed-side text-start',
                        render: function(data, type, row){
                            if (row.kodepekerjaan) {
                                return `<span class="fw-bold">${row.kodepekerjaan}</span><br><span class="small">${data || '-'}</span>`;
                            }
                            return '-';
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
                        
                        if ($('#fil_sumber').val()) {
                            d.sumber = $('#fil_sumber').val()
                        }
                        
                        if ($('#fil_tanggal_sp2d').val()) {
                            d.tanggal_sp2d = $('#fil_tanggal_sp2d').val()
                        }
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
                sumber: data.sumber,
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
                    $('span#jumlah_sp2d_view').text(res.data.jumlah ? res.data.jumlah: '-')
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
                    $('span#jumlah_sp2d_view').text(res.data.jumlah_total_sp2d ? res.data.jumlah_total_sp2d : '-')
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
                sumber: data.sumber,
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
                    $('span#jumlah_sp2d_view').text(res.data.jumlah_plot ? res.data.jumlah_plot : '-')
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
                jenissp2d: data.jenissp2d,
                deskripsisp2d: data.deskripsisp2d,
                sumber: data.sumber,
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

    // const tautan_paket = function(data){
    //     Pace.start();

    //     const updateMaksInfoPaket = function () {
    //         const totalPagu = parseFloat($('#data_paket_sp2d').data('total-pagu')) || 0;

    //         let totalTerpakai = 0;
    //         $('input.link_paket').each(function () {
    //             const nilai = parseFloat(decimal_format($(this).val())) || 0;
    //             totalTerpakai += nilai;
    //         });

    //         $('input.link_paket').each(function () {
    //             const $input = $(this);
    //             const currentValue = parseFloat(decimal_format($input.val())) || 0;
    //             const sisaPaguPaket = parseFloat($input.data('sisa-pagu')) || 0;
    //             const kodepaket = $input.data('kodepaket');

    //             const sisaGlobalUntukRow = Math.max(0, totalPagu - (totalTerpakai - currentValue));
    //             const maksRow = Math.max(0, Math.min(sisaGlobalUntukRow, sisaPaguPaket));

    //             $input.attr('data-max-current', maksRow);
    //             $(`#paket_max_info${kodepaket} .paket-max-value`).text(money(maksRow));

    //             if (currentValue > maksRow) {
    //                 $input.val(money_obj(maksRow).format());
    //             }
    //         });
    //     };

    //     const refreshPaketCheck = function () {
    //         let total = 0;

    //         $('input.link_paket_check').each(function () {
    //             const targetInput = $(`#${$(this).attr('link_paket_id')}`);
    //             const nilai = parseFloat(decimal_format(targetInput.val())) || 0;

    //             if ($(this).is(':checked') && nilai > 0) {
    //                 total += nilai;
    //             }
    //         });

    //         $('#total_nilai_paket_sp2d').text(money(total));

    //         const totalCheckbox = $('input.link_paket_check').length;
    //         const checkedCheckbox = $('input.link_paket_check:checked').length;

    //         $('#link_all_paket_check').prop(
    //             'checked',
    //             totalCheckbox > 0 && totalCheckbox === checkedCheckbox
    //         );

    //         updateMaksInfoPaket();
    //     };

    //     const refreshPaketAndJumlahFormat = function () {
    //         const $input = $(this);
    //         let nilai = parseFloat(decimal_format($input.val())) || 0;
    //         const maxCurrent = parseFloat($input.attr('data-max-current')) || 0;
    //         const kodepaket = $input.data('kodepaket');
    //         const $check = $(`#link_paket_check${kodepaket}`);

    //         if (nilai < 0) {
    //             nilai = 0;
    //         }

    //         if (nilai > maxCurrent) {
    //             Swal.fire({
    //                 icon: 'warning',
    //                 title: 'Nilai Melebihi Batas',
    //                 text: `Nilai maksimal untuk paket ini adalah ${money(maxCurrent)}`
    //             });
    //             nilai = maxCurrent;
    //         }

    //         $input.val(money_obj(nilai).format());
    //         $check.prop('checked', nilai > 0);
    //         $input.prop('disabled', !($check.is(':checked') && nilai > 0));

    //         refreshPaketCheck();
    //     };

    //     const resetTautanPaketModal = function () {
    //         const $form = $('form#form_link_paket');
    //         const $table = $('#data_paket_sp2d');

    //         $('#placeholder_tautan_paket').show();
    //         $('#section_tautan_paket').hide();

    //         $('span#skpd_t_paket_view').text('-');
    //         $('span#program_t_paket_view').text('-');
    //         $('span#kegiatan_t_paket_view').text('-');
    //         $('span#subkegiatan_t_paket_view').text('-');
    //         $('span#rekening_t_paket_view').text('-');
    //         $('span#paket_pekerjaan_t_paket_view').text('-');
    //         $('span#tanggal_t_paket_view').text('-');
    //         $('span#nosp2d_t_paket_view').text('-');
    //         $('span#jenissp2d_t_paket_view').text('-');
    //         $('span#deskripsisp2d_t_paket_view').text('-');
    //         $('span#jumlah_t_paket_view').html('-');

    //         $('#total_nilai_paket_sp2d').text('0');

    //         $table.data('total-pagu', 0);
    //         $table.data('jumlah-jurnal', 0);
    //         $table.data('jumlah-sudah-diplot', 0);

    //         $('#link_all_paket_check').prop('checked', false).prop('disabled', false);

    //         if ($.fn.DataTable.isDataTable('#data_paket_sp2d')) {
    //             $table.DataTable().destroy();
    //         }

    //         $table.find('tbody').empty();

    //         $form.removeData('kodeskpd');
    //         $form.removeData('nosp2d');
    //         $form.removeData('kodebidang');
    //         $form.removeData('kodeprogram');
    //         $form.removeData('kodekegiatan');
    //         $form.removeData('kodesubkegiatan');
    //         $form.removeData('koderekening');

    //         $form.find('input.link_paket').each(function () {
    //             const $input = $(this);
    //             const originalName = $input.attr('data-original-name');

    //             $input.prop('disabled', false);

    //             if (originalName) {
    //                 $input.attr('name', originalName);
    //             }
    //         });

    //         $form.find('input.link_paket_check').prop('checked', false).prop('disabled', false);
    //         $form.find('input.link_paket').removeAttr('data-max-current').val('');
    //     };

    //     resetTautanPaketModal();

    //     $.ajax({
    //         url: "{{ route('pekerjaan.sp2d.pre-tautan-paket') }}",
    //         data: {
    //             kodeskpd: data.kodeskpd,
    //             kodebidang: data.kodebidang,
    //             kodeprogram: data.kodeprogram,
    //             kodekegiatan: data.kodekegiatan,
    //             kodesubkegiatan: data.kodesubkegiatan,
    //             koderekening: data.koderekening,
    //             nomor_sp2d: data.nomor_sp2d
    //         },
    //         method: 'GET',
    //         dataType: 'json',
    //         beforeSend: function() {
    //             $('#placeholder_tautan_paket').show();
    //             $('#section_tautan_paket').hide();

    //             if ($.fn.DataTable.isDataTable('#data_paket_sp2d')) {
    //                 $('#data_paket_sp2d').DataTable().destroy();
    //             }

    //             $('#data_paket_sp2d tbody').empty();
    //             $('#link_all_paket_check').prop('checked', false);
    //             $('#total_nilai_paket_sp2d').text('0');
    //         },
    //         success: function(res){
    //             if (res.status == 'success') {
    //                 let form = $('form#form_link_paket');

    //                 $('#placeholder_tautan_paket').hide();
    //                 $('#section_tautan_paket').show();

    //                 if ($.fn.DataTable.isDataTable('#data_paket_sp2d')) {
    //                     $('#data_paket_sp2d').DataTable().destroy();
    //                 }

    //                 $('#data_paket_sp2d tbody').empty();
    //                 $('#link_all_paket_check').prop('checked', false);
    //                 $('#total_nilai_paket_sp2d').text('0');

    //                 let sisaYangBisaDiplot = res.data.sp2d.jumlah_belum_diplot || res.data.sp2d.jumlah_jurnal;

    //                 $('#data_paket_sp2d').data('total-pagu', sisaYangBisaDiplot);
    //                 $('#data_paket_sp2d').data('jumlah-jurnal', res.data.sp2d.jumlah_jurnal);
    //                 $('#data_paket_sp2d').data('jumlah-sudah-diplot', res.data.sp2d.jumlah_sudah_diplot);

    //                 $('span#skpd_t_paket_view').text(res.data.sp2d.kodeskpd ? res.data.sp2d.kodeskpd + '. ' + res.data.sp2d.uraiskpd : '-');
    //                 $('span#program_t_paket_view').text(res.data.sp2d.kodeprogram ? res.data.sp2d.kodeprogram + '. ' + res.data.sp2d.uraiprogram : '-');
    //                 $('span#kegiatan_t_paket_view').text(res.data.sp2d.kodekegiatan ? res.data.sp2d.kodekegiatan + '. ' + res.data.sp2d.uraikegiatan : '-');
    //                 $('span#subkegiatan_t_paket_view').text(res.data.sp2d.kodesubkegiatan ? res.data.sp2d.kodesubkegiatan + '. ' + res.data.sp2d.uraisubkegiatan : '-');
    //                 $('span#rekening_t_paket_view').text(res.data.sp2d.koderekening ? res.data.sp2d.koderekening + '. ' + res.data.sp2d.urairekening : '-');
    //                 $('span#paket_pekerjaan_t_paket_view').text('-');
    //                 $('span#tanggal_t_paket_view').text(res.data.sp2d.tanggal_sp2d ? res.data.sp2d.tanggal_sp2d : '-');
    //                 $('span#nosp2d_t_paket_view').text(res.data.sp2d.nomor_sp2d ? res.data.sp2d.nomor_sp2d : '-');
    //                 $('span#jenissp2d_t_paket_view').text(res.data.sp2d.jenissp2d ? res.data.sp2d.jenissp2d : '-');
    //                 $('span#deskripsisp2d_t_paket_view').text(res.data.sp2d.deskripsisp2d ? res.data.sp2d.deskripsisp2d : '-');

    //                 let jumlahText = money(res.data.sp2d.jumlah_jurnal);
    //                 if (res.data.sp2d.jumlah_sudah_diplot > 0) {
    //                     jumlahText += `<br><small class="text-muted">Sudah diplot: ${money(res.data.sp2d.jumlah_sudah_diplot)}</small>`;
    //                     jumlahText += `<br><small class="text-warning">Sisa: ${money(res.data.sp2d.jumlah_belum_diplot)}</small>`;
    //                 }
    //                 $('span#jumlah_t_paket_view').html(jumlahText);

    //                 form.data('kodeskpd', res.data.sp2d.kodeskpd);
    //                 form.data('nosp2d', res.data.sp2d.nomor_sp2d);
    //                 form.data('kodebidang', res.data.sp2d.kodebidang);
    //                 form.data('kodeprogram', res.data.sp2d.kodeprogram);
    //                 form.data('kodekegiatan', res.data.sp2d.kodekegiatan);
    //                 form.data('kodesubkegiatan', res.data.sp2d.kodesubkegiatan);
    //                 form.data('koderekening', res.data.sp2d.koderekening);
    //                 form.data('jumlah_jurnal', res.data.sp2d.jumlah_jurnal);

    //                 let paket_sp2d_tr = '';

    //                 if (res.data.paket.length > 0) {
    //                     res.data.paket.forEach((item, i) => {
    //                         const nomor = i + 1;
    //                         const kodePekerjaan = item.kodepekerjaan;
    //                         const uraianPekerjaan = item.uraipekerjaan;
    //                         const jenisPengadaan = item.jenispengadaan;
    //                         const metodePengadaan = item.metodepengadaan;
    //                         const jenisMetodePengadaan = item.jenismetodepengadaan;
    //                         const pagu = money(item.pagu_p);
    //                         const realisasi = item.realisasi_keuangan || 0;
    //                         const sisaPagu = Math.max(0, (item.pagu_p || 0) - realisasi);
    //                         const maksAwal = Math.min(sisaYangBisaDiplot, sisaPagu);

    //                         paket_sp2d_tr += `
    //                             <tr class="paket-row">
    //                                 <td class="text-center align-middle" style="width: 5%;">${nomor}</td>

    //                                 <td style="width: 35%;">
    //                                     <div class="d-flex align-items-start gap-2 paket-cell w-100">
    //                                         <div class="form-check m-0 pt-1 flex-shrink-0">
    //                                             <input 
    //                                                 type="checkbox" 
    //                                                 name="paket_check${kodePekerjaan}" 
    //                                                 id="link_paket_check${kodePekerjaan}" 
    //                                                 class="form-check-input link_paket_check" 
    //                                                 kodepaket="${kodePekerjaan}" 
    //                                                 data-pagu="${item.pagu_p}"
    //                                                 data-sisa-pagu="${sisaPagu}"
    //                                                 link_paket_id="link_paket${kodePekerjaan}">
    //                                         </div>

    //                                         <div class="paket-info flex-grow-1 min-w-0">
    //                                             <label for="link_paket_check${kodePekerjaan}" class="form-label mb-1 paket-title d-block">
    //                                                 ${kodePekerjaan} - ${uraianPekerjaan}
    //                                             </label>

    //                                             <div class="paket-meta ${realisasi > 0 ? '' : 'text-muted'}">
    //                                                 <span class="label-meta">Realisasi</span>
    //                                                 <span class="value-meta">${money(realisasi)}</span>
    //                                             </div>
    //                                         </div>
    //                                     </div>
    //                                 </td>

    //                                 <td class="align-middle" style="width: 15%;">
    //                                     <div class="text-wrap">${jenisPengadaan || '-'}</div>
    //                                 </td>

    //                                 <td class="align-middle" style="width: 15%;">
    //                                     <div class="text-wrap">${metodePengadaan || '-'}</div>
    //                                     ${jenisMetodePengadaan ? `<small class="text-muted d-block mt-1">${jenisMetodePengadaan}</small>` : ''}
    //                                 </td>

    //                                 <td class="text-end align-middle fw-semibold" style="width: 15%;">
    //                                     ${pagu}
    //                                 </td>

    //                                 <td class="align-middle" style="width: 15%;">
    //                                     <input 
    //                                         type="text" 
    //                                         name="paket[${kodePekerjaan}]" 
    //                                         id="link_paket${kodePekerjaan}" 
    //                                         value="0" 
    //                                         data-max-pagu="${sisaYangBisaDiplot}" 
    //                                         data-sisa-pagu="${sisaPagu}"
    //                                         data-kodepaket="${kodePekerjaan}"
    //                                         class="form-control link_paket text-end paket-nominal w-100"
    //                                         disabled>

    //                                     <div class="small text-muted mt-1 paket-max-info" id="paket_max_info${kodePekerjaan}">
    //                                         Maks: <span class="fw-semibold paket-max-value">${money(maksAwal)}</span>
    //                                     </div>
    //                                 </td>
    //                             </tr>`;
    //                     });
    //                 } else {
    //                     paket_sp2d_tr = `
    //                         <tr>
    //                             <td colspan="6" class="text-center">Tidak ada paket pekerjaan tersedia.</td>
    //                         </tr>
    //                     `;
    //                 }

    //                 if (paket_sp2d_tr) {
    //                     $('#data_paket_sp2d tbody').append(paket_sp2d_tr);
    //                 }

    //                 updateMaksInfoPaket();

    //                 $('#link_all_paket_check').off('change').on('change', function () {
    //                     const isChecked = $(this).is(':checked');
    //                     $('input.link_paket_check').prop('checked', isChecked).trigger('change');
    //                 });

    //                 $('input.link_paket_check').off('change').on('change', function () {
    //                     const sisaPlot = parseFloat($('#data_paket_sp2d').data('total-pagu')) || 0;
    //                     const targetInput = $(`#${$(this).attr('link_paket_id')}`);
    //                     const paguValue = parseFloat($(this).data('pagu')) || 0;
    //                     const sisaPaguPaket = parseFloat($(this).data('sisa-pagu')) || 0;

    //                     let totalExist = 0;
    //                     $('input.link_paket').each(function () {
    //                         if (this.id !== targetInput.attr('id')) {
    //                             totalExist += parseFloat(decimal_format($(this).val())) || 0;
    //                         }
    //                     });

    //                     const sisaGlobal = Math.max(0, sisaPlot - totalExist);
    //                     const maxAllowed = Math.min(paguValue, sisaPaguPaket, sisaGlobal);

    //                     if ($(this).is(':checked')) {
    //                         if (maxAllowed > 0) {
    //                             targetInput.val(money_obj(maxAllowed).format());
    //                             targetInput.prop('disabled', false);
    //                         } else {
    //                             targetInput.val('0');
    //                             targetInput.prop('disabled', true);
    //                             $(this).prop('checked', false);

    //                             Swal.fire({
    //                                 icon: 'warning',
    //                                 title: 'Sisa Plot Habis',
    //                                 text: 'Tidak ada sisa yang bisa diplot lagi.',
    //                             });
    //                         }
    //                     } else {
    //                         targetInput.val('0');
    //                         targetInput.prop('disabled', true);
    //                     }

    //                     refreshPaketCheck();
    //                 });

    //                 $('input.link_paket')
    //                     .off('input blur')
    //                     .on('input', function () {
    //                         const $input = $(this);
    //                         const raw = parseFloat(decimal_format($input.val())) || 0;
    //                         const kodepaket = $input.data('kodepaket');
    //                         const $check = $(`#link_paket_check${kodepaket}`);

    //                         $check.prop('checked', raw > 0);
    //                         $input.prop('disabled', !(raw > 0 && $check.is(':checked')));

    //                         refreshPaketCheck();
    //                     })
    //                     .on('blur', function () {
    //                         refreshPaketAndJumlahFormat.call(this);

    //                         const $input = $(this);
    //                         const nilai = parseFloat(decimal_format($input.val())) || 0;
    //                         const kodepaket = $input.data('kodepaket');
    //                         const $check = $(`#link_paket_check${kodepaket}`);

    //                         $input.prop('disabled', !($check.is(':checked') && nilai > 0));
    //                     });

    //                 refreshPaketCheck();

    //                 $('#data_paket_sp2d').DataTable({
    //                     responsive: true,
    //                     searching: false,
    //                     paging: false,
    //                     ordering: false,
    //                     info: false
    //                 });
    //             } else {
    //                 Swal.fire({
    //                     icon: 'error',
    //                     title: 'Gagal memuat data',
    //                     text: res.message || 'Silakan coba lagi.',
    //                 });

    //                 $('#placeholder_tautan_paket').show();
    //                 $('#section_tautan_paket').hide();

    //                 $('#tautanPaketModal').modal('hide');
    //             }
    //             Pace.stop();
    //         },
    //         error: function(xhr, status, error){
    //             let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
    //                 ? xhr.responseJSON.message 
    //                 : 'Terjadi kesalahan. Silakan coba lagi.';

    //             Swal.fire({
    //                 icon: 'error',
    //                 title: 'Terjadi kesalahan',
    //                 text: errorMessage,
    //             });

    //             $('#tautanPaketModal').modal('hide');
    //             Pace.stop();
    //         }
    //     });

    //     $('div#tautanPaketModal')
    //         .off('show.bs.modal')
    //         .on('show.bs.modal', function(){
    //             resetTautanPaketModal();

    //             $('div#tautanPaketModal').off('hidden.bs.modal');
    //             if ($('body').hasClass('modal-open')){
    //                 $('div#tautanPaketModal').on('hidden.bs.modal', function(){
    //                     $('body').addClass('modal-open');
    //                 });
    //             }
    //         })
    //         .off('hidden.bs.modal')
    //         .on('hidden.bs.modal', function () {
    //             resetTautanPaketModal();
    //         })
    //         .modal('show');

    //     $('form#form_link_paket')
    //         .off('submit.filterCheckedPaket')
    //         .on('submit.filterCheckedPaket', function () {
    //             $(this).find('input.link_paket').each(function () {
    //                 const $input = $(this);
    //                 const kodepaket = $input.data('kodepaket');
    //                 const $check = $(`#link_paket_check${kodepaket}`);
    //                 const nilai = parseFloat(decimal_format($input.val())) || 0;

    //                 if (!$input.attr('data-original-name')) {
    //                     $input.attr('data-original-name', $input.attr('name') || '');
    //                 }

    //                 if ($check.is(':checked') && nilai > 0) {
    //                     $input.prop('disabled', false);

    //                     const originalName = $input.attr('data-original-name');
    //                     if (originalName) {
    //                         $input.attr('name', originalName);
    //                     }
    //                 } else {
    //                     $input.prop('disabled', true);
    //                 }
    //             });

    //             $(this).find('input.link_paket_check').each(function () {
    //                 $(this).prop('disabled', !$(this).is(':checked'));
    //             });
    //         });

    //     $('form#form_link_paket').off('xform-success').on('xform-success', function(){
    //         $(this).find('input.link_paket').each(function () {
    //             const $input = $(this);
    //             const originalName = $input.attr('data-original-name');

    //             $input.prop('disabled', false);

    //             if (originalName) {
    //                 $input.attr('name', originalName);
    //             }
    //         });

    //         $(this).find('input.link_paket_check').prop('disabled', false);

    //         if (typeof table_sp2d_belum_terhubung !== 'undefined' && table_sp2d_belum_terhubung) {
    //             table_sp2d_belum_terhubung.ajax.reload();
    //         }
    //         if (typeof table_sp2d_telah_terhubung !== 'undefined' && table_sp2d_telah_terhubung) {
    //             table_sp2d_telah_terhubung.ajax.reload();
    //         }
    //         $('div#tautanPaketModal').modal('hide');
    //     });
    // };

    const tautan_paket = function(data){
        Pace.start();

        const updateMaksInfoPaket = function () {
            const totalPagu = parseFloat($('#data_paket_sp2d').data('total-pagu')) || 0;

            let totalTerpakai = 0;
            $('input.link_paket').each(function () {
                const nilai = parseFloat(decimal_format($(this).val())) || 0;
                totalTerpakai += nilai;
            });

            $('input.link_paket').each(function () {
                const $input = $(this);
                const currentValue = parseFloat(decimal_format($input.val())) || 0;
                const sisaPaguPaket = parseFloat($input.data('sisa-pagu')) || 0;
                const kodepaket = $input.data('kodepaket');

                const sisaGlobalUntukRow = Math.max(0, totalPagu - (totalTerpakai - currentValue));
                const maksRow = Math.max(0, Math.min(sisaGlobalUntukRow, sisaPaguPaket));

                $input.attr('data-max-current', maksRow);
                $(`#paket_max_info${kodepaket} .paket-max-value`).text(money(maksRow));

                if (currentValue > maksRow) {
                    $input.val(money_obj(maksRow).format());
                }
            });
        };

        const refreshPaketCheck = function () {
            let total = 0;

            $('input.link_paket_check').each(function () {
                const targetInput = $(`#${$(this).attr('link_paket_id')}`);
                const nilai = parseFloat(decimal_format(targetInput.val())) || 0;

                if ($(this).is(':checked') && nilai > 0) {
                    total += nilai;
                }
            });

            $('#total_nilai_paket_sp2d').text(money(total));

            const totalCheckbox = $('input.link_paket_check').length;
            const checkedCheckbox = $('input.link_paket_check:checked').length;

            $('#link_all_paket_check').prop(
                'checked',
                totalCheckbox > 0 && totalCheckbox === checkedCheckbox
            );

            updateMaksInfoPaket();
        };

        const refreshPaketAndJumlahFormat = function () {
            const $input = $(this);
            let nilai = parseFloat(decimal_format($input.val())) || 0;
            const maxCurrent = parseFloat($input.attr('data-max-current')) || 0;
            const kodepaket = $input.data('kodepaket');
            const $check = $(`#link_paket_check${kodepaket}`);

            if (nilai < 0) {
                nilai = 0;
            }

            if (nilai > maxCurrent) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Nilai Melebihi Batas',
                    text: `Nilai maksimal untuk paket ini adalah ${money(maxCurrent)}`
                });
                nilai = maxCurrent;
            }

            $input.val(money_obj(nilai).format());
            $check.prop('checked', nilai > 0);
            $input.prop('disabled', !($check.is(':checked') && nilai > 0));

            refreshPaketCheck();
        };

        const resetTautanPaketModal = function () {
            const $form = $('form#form_link_paket');
            const $table = $('#data_paket_sp2d');

            $('#placeholder_tautan_paket').show();
            $('#section_tautan_paket').hide();

            $('span#skpd_t_paket_view').text('-');
            $('span#program_t_paket_view').text('-');
            $('span#kegiatan_t_paket_view').text('-');
            $('span#subkegiatan_t_paket_view').text('-');
            $('span#rekening_t_paket_view').text('-');
            $('span#paket_pekerjaan_t_paket_view').text('-');
            $('span#tanggal_t_paket_view').text('-');
            $('span#nosp2d_t_paket_view').text('-');
            $('span#jenissp2d_t_paket_view').text('-');
            $('span#deskripsisp2d_t_paket_view').text('-');
            $('span#jumlah_t_paket_view').html('-');

            $('#total_nilai_paket_sp2d').text('0');

            $table.data('total-pagu', 0);
            $table.data('jumlah-jurnal', 0);
            $table.data('jumlah-sudah-diplot', 0);

            $('#link_all_paket_check').prop('checked', false).prop('disabled', false);

            // Destroy DataTable dengan aman
            if ($.fn.DataTable.isDataTable('#data_paket_sp2d')) {
                try {
                    $table.DataTable().destroy();
                } catch(e) {
                    
                }
            }

            // Hapus semua row dari tbody
            $table.find('tbody').empty();

            $form.removeData('kodeskpd');
            $form.removeData('nosp2d');
            $form.removeData('kodebidang');
            $form.removeData('kodeprogram');
            $form.removeData('kodekegiatan');
            $form.removeData('kodesubkegiatan');
            $form.removeData('koderekening');

            $form.find('input.link_paket').each(function () {
                const $input = $(this);
                const originalName = $input.attr('data-original-name');

                $input.prop('disabled', false);

                if (originalName) {
                    $input.attr('name', originalName);
                }
            });

            $form.find('input.link_paket_check').prop('checked', false).prop('disabled', false);
            $form.find('input.link_paket').removeAttr('data-max-current').val('');
        };

        // Inisialisasi fungsi untuk membuat DataTable dengan aman
        const initDataTableSafely = function() {
            const $table = $('#data_paket_sp2d');
            
            // Cek apakah tabel sudah diinisialisasi
            if ($.fn.DataTable.isDataTable('#data_paket_sp2d')) {
                return;
            }

            // Cek apakah ada data di tbody
            const rowCount = $table.find('tbody tr').length;
            if (rowCount === 0) {
                return;
            }

            // Cek konsistensi kolom
            const headerCols = $table.find('thead th').length;
            const firstRowCols = $table.find('tbody tr:first td').length;
        

            if (headerCols !== firstRowCols) {
                return;
            }

            try {
                $table.DataTable({
                    responsive: true,
                    searching: false,
                    paging: false,
                    ordering: false,
                    info: false,
                    autoWidth: false,
                    destroy: true,
                    retrieve: true,
                    // Hindari error dengan mendefinisikan columns
                    columns: Array(headerCols).fill({ defaultContent: '' }),
                    // Jangan proses data yang sudah ada
                    deferRender: true,
                    // Nonaktifkan fitur yang tidak diperlukan
                    lengthChange: false,
                    buttons: []
                });
                
            } catch(e) {

            }
        };

        // Reset modal
        resetTautanPaketModal();

        // AJAX Request
        $.ajax({
            url: "{{ route('pekerjaan.sp2d.pre-tautan-paket') }}",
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
                $('#placeholder_tautan_paket').show();
                $('#section_tautan_paket').hide();

                if ($.fn.DataTable.isDataTable('#data_paket_sp2d')) {
                    try {
                        $('#data_paket_sp2d').DataTable().destroy();
                    } catch(e) {

                    }
                }

                $('#data_paket_sp2d tbody').empty();
                $('#link_all_paket_check').prop('checked', false);
                $('#total_nilai_paket_sp2d').text('0');
            },
            success: function(res){
                if (res.status == 'success') {
                    let form = $('form#form_link_paket');

                    $('#placeholder_tautan_paket').hide();
                    $('#section_tautan_paket').show();

                    // Destroy DataTable jika ada
                    if ($.fn.DataTable.isDataTable('#data_paket_sp2d')) {
                        try {
                            $('#data_paket_sp2d').DataTable().destroy();
                        } catch(e) {

                        }
                    }

                    $('#data_paket_sp2d tbody').empty();
                    $('#link_all_paket_check').prop('checked', false);
                    $('#total_nilai_paket_sp2d').text('0');

                    let sisaYangBisaDiplot = res.data.sp2d.jumlah_belum_diplot || res.data.sp2d.jumlah_jurnal;

                    $('#data_paket_sp2d').data('total-pagu', sisaYangBisaDiplot);
                    $('#data_paket_sp2d').data('jumlah-jurnal', res.data.sp2d.jumlah_jurnal);
                    $('#data_paket_sp2d').data('jumlah-sudah-diplot', res.data.sp2d.jumlah_sudah_diplot);

                    // Update info SP2D
                    $('span#skpd_t_paket_view').text(res.data.sp2d.kodeskpd ? res.data.sp2d.kodeskpd + '. ' + res.data.sp2d.uraiskpd : '-');
                    $('span#program_t_paket_view').text(res.data.sp2d.kodeprogram ? res.data.sp2d.kodeprogram + '. ' + res.data.sp2d.uraiprogram : '-');
                    $('span#kegiatan_t_paket_view').text(res.data.sp2d.kodekegiatan ? res.data.sp2d.kodekegiatan + '. ' + res.data.sp2d.uraikegiatan : '-');
                    $('span#subkegiatan_t_paket_view').text(res.data.sp2d.kodesubkegiatan ? res.data.sp2d.kodesubkegiatan + '. ' + res.data.sp2d.uraisubkegiatan : '-');
                    $('span#rekening_t_paket_view').text(res.data.sp2d.koderekening ? res.data.sp2d.koderekening + '. ' + res.data.sp2d.urairekening : '-');
                    $('span#paket_pekerjaan_t_paket_view').text('-');
                    $('span#tanggal_t_paket_view').text(res.data.sp2d.tanggal_sp2d ? res.data.sp2d.tanggal_sp2d : '-');
                    $('span#nosp2d_t_paket_view').text(res.data.sp2d.nomor_sp2d ? res.data.sp2d.nomor_sp2d : '-');
                    $('span#jenissp2d_t_paket_view').text(res.data.sp2d.jenissp2d ? res.data.sp2d.jenissp2d : '-');
                    $('span#deskripsisp2d_t_paket_view').text(res.data.sp2d.deskripsisp2d ? res.data.sp2d.deskripsisp2d : '-');

                    let jumlahText = money(res.data.sp2d.jumlah_jurnal);
                    if (res.data.sp2d.jumlah_sudah_diplot > 0) {
                        jumlahText += `<br><small class="text-muted">Sudah ditautkan: ${money(res.data.sp2d.jumlah_sudah_diplot)}</small>`;
                        jumlahText += `<br><small class="text-warning">Sisa: ${money(res.data.sp2d.jumlah_belum_diplot)}</small>`;
                    }
                    $('span#jumlah_t_paket_view').html(jumlahText);

                    // Simpan data ke form
                    form.data('kodeskpd', res.data.sp2d.kodeskpd);
                    form.data('nosp2d', res.data.sp2d.nomor_sp2d);
                    form.data('kodebidang', res.data.sp2d.kodebidang);
                    form.data('kodeprogram', res.data.sp2d.kodeprogram);
                    form.data('kodekegiatan', res.data.sp2d.kodekegiatan);
                    form.data('kodesubkegiatan', res.data.sp2d.kodesubkegiatan);
                    form.data('koderekening', res.data.sp2d.koderekening);
                    form.data('jumlah_jurnal', res.data.sp2d.jumlah_jurnal);

                    // Generate row paket
                    let paket_sp2d_tr = '';

                    if (res.data.paket.length > 0) {
                        res.data.paket.forEach((item, i) => {
                            const nomor = i + 1;
                            const kodePekerjaan = item.kodepekerjaan;
                            const uraianPekerjaan = item.uraipekerjaan;
                            const jenisPengadaan = item.jenispengadaan || '-';
                            const metodePengadaan = item.metodepengadaan || '-';
                            const jenisMetodePengadaan = item.jenismetodepengadaan || '';
                            const pagu = money(item.pagu_p);
                            const realisasi = item.realisasi_keuangan || 0;
                            const sisaPagu = Math.max(0, (item.pagu_p || 0) - realisasi);
                            const maksAwal = Math.min(sisaYangBisaDiplot, sisaPagu);

                            paket_sp2d_tr += `
                                <tr class="paket-row">
                                    <td class="text-center align-middle" style="width: 5%;">${nomor}</td>
                                    <td style="width: 35%;">
                                        <div class="d-flex align-items-start gap-2 paket-cell w-100">
                                            <div class="form-check m-0 pt-1 flex-shrink-0">
                                                <input 
                                                    type="checkbox" 
                                                    name="paket_check${kodePekerjaan}" 
                                                    id="link_paket_check${kodePekerjaan}" 
                                                    class="form-check-input link_paket_check" 
                                                    kodepaket="${kodePekerjaan}" 
                                                    data-pagu="${item.pagu_p}"
                                                    data-sisa-pagu="${sisaPagu}"
                                                    link_paket_id="link_paket${kodePekerjaan}">
                                            </div>
                                            <div class="paket-info flex-grow-1 min-w-0">
                                                <label for="link_paket_check${kodePekerjaan}" class="form-label mb-1 paket-title d-block">
                                                    ${kodePekerjaan} - ${uraianPekerjaan}
                                                </label>
                                                <div class="paket-meta ${realisasi > 0 ? '' : 'text-muted'}">
                                                    <span class="label-meta">Realisasi</span>
                                                    <span class="value-meta">${money(realisasi)}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle" style="width: 15%;">
                                        <div class="text-wrap">${jenisPengadaan}</div>
                                    </td>
                                    <td class="align-middle" style="width: 15%;">
                                        <div class="text-wrap">${metodePengadaan}</div>
                                        ${jenisMetodePengadaan ? `<small class="text-muted d-block mt-1">${jenisMetodePengadaan}</small>` : ''}
                                    </td>
                                    <td class="text-end align-middle fw-semibold" style="width: 15%;">
                                        ${pagu}
                                    </td>
                                    <td class="align-middle" style="width: 15%;">
                                        <input 
                                            type="text" 
                                            name="paket[${kodePekerjaan}]" 
                                            id="link_paket${kodePekerjaan}" 
                                            value="0" 
                                            data-max-pagu="${sisaYangBisaDiplot}" 
                                            data-sisa-pagu="${sisaPagu}"
                                            data-kodepaket="${kodePekerjaan}"
                                            class="form-control link_paket text-end paket-nominal w-100"
                                            disabled>
                                        <div class="small text-muted mt-1 paket-max-info" id="paket_max_info${kodePekerjaan}">
                                            Maks: <span class="fw-semibold paket-max-value">${money(maksAwal)}</span>
                                        </div>
                                    </td>
                                </tr>`;
                        });
                    } else {
                        paket_sp2d_tr = `
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-inbox me-2"></i>Tidak ada paket pekerjaan tersedia.
                                </td>
                            </tr>`;
                    }

                    // Append rows ke tbody
                    $('#data_paket_sp2d tbody').append(paket_sp2d_tr);

                    // Update info maksimum
                    updateMaksInfoPaket();

                    // Event handlers
                    $('#link_all_paket_check').off('change').on('change', function () {
                        const isChecked = $(this).is(':checked');
                        $('input.link_paket_check').prop('checked', isChecked).trigger('change');
                    });

                    $('input.link_paket_check').off('change').on('change', function () {
                        const sisaPlot = parseFloat($('#data_paket_sp2d').data('total-pagu')) || 0;
                        const targetInput = $(`#${$(this).attr('link_paket_id')}`);
                        const paguValue = parseFloat($(this).data('pagu')) || 0;
                        const sisaPaguPaket = parseFloat($(this).data('sisa-pagu')) || 0;

                        let totalExist = 0;
                        $('input.link_paket').each(function () {
                            if (this.id !== targetInput.attr('id')) {
                                totalExist += parseFloat(decimal_format($(this).val())) || 0;
                            }
                        });

                        const sisaGlobal = Math.max(0, sisaPlot - totalExist);
                        const maxAllowed = Math.min(paguValue, sisaPaguPaket, sisaGlobal);

                        if ($(this).is(':checked')) {
                            if (maxAllowed > 0) {
                                targetInput.val(money_obj(maxAllowed).format());
                                targetInput.prop('disabled', false);
                            } else {
                                targetInput.val('0');
                                targetInput.prop('disabled', true);
                                $(this).prop('checked', false);

                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Sisa Plot Habis',
                                    text: 'Tidak ada sisa yang bisa ditautkan lagi.',
                                });
                            }
                        } else {
                            targetInput.val('0');
                            targetInput.prop('disabled', true);
                        }

                        refreshPaketCheck();
                    });

                    $('input.link_paket')
                        .off('input blur')
                        .on('input', function () {
                            const $input = $(this);
                            const raw = parseFloat(decimal_format($input.val())) || 0;
                            const kodepaket = $input.data('kodepaket');
                            const $check = $(`#link_paket_check${kodepaket}`);

                            $check.prop('checked', raw > 0);
                            $input.prop('disabled', !(raw > 0 && $check.is(':checked')));

                            refreshPaketCheck();
                        })
                        .on('blur', function () {
                            refreshPaketAndJumlahFormat.call(this);

                            const $input = $(this);
                            const nilai = parseFloat(decimal_format($input.val())) || 0;
                            const kodepaket = $input.data('kodepaket');
                            const $check = $(`#link_paket_check${kodepaket}`);

                            $input.prop('disabled', !($check.is(':checked') && nilai > 0));
                        });

                    refreshPaketCheck();

                    // Inisialisasi DataTable dengan delay untuk memastikan DOM siap
                    setTimeout(function() {
                        initDataTableSafely();
                    }, 100);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_tautan_paket').show();
                    $('#section_tautan_paket').hide();
                    $('#tautanPaketModal').modal('hide');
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

                $('#tautanPaketModal').modal('hide');
                Pace.stop();
            }
        });

        // Modal event handlers
        $('div#tautanPaketModal')
            .off('show.bs.modal')
            .on('show.bs.modal', function(){
                resetTautanPaketModal();

                $('div#tautanPaketModal').off('hidden.bs.modal');
                if ($('body').hasClass('modal-open')){
                    $('div#tautanPaketModal').on('hidden.bs.modal', function(){
                        $('body').addClass('modal-open');
                    });
                }
            })
            .off('hidden.bs.modal')
            .on('hidden.bs.modal', function () {
                resetTautanPaketModal();
            })
            .modal('show');

        // Form submit handler
        $('form#form_link_paket')
            .off('submit.filterCheckedPaket')
            .on('submit.filterCheckedPaket', function () {
                $(this).find('input.link_paket').each(function () {
                    const $input = $(this);
                    const kodepaket = $input.data('kodepaket');
                    const $check = $(`#link_paket_check${kodepaket}`);
                    const nilai = parseFloat(decimal_format($input.val())) || 0;

                    if (!$input.attr('data-original-name')) {
                        $input.attr('data-original-name', $input.attr('name') || '');
                    }

                    if ($check.is(':checked') && nilai > 0) {
                        $input.prop('disabled', false);

                        const originalName = $input.attr('data-original-name');
                        if (originalName) {
                            $input.attr('name', originalName);
                        }
                    } else {
                        $input.prop('disabled', true);
                    }
                });

                $(this).find('input.link_paket_check').each(function () {
                    $(this).prop('disabled', !$(this).is(':checked'));
                });
            });

        // Form success handler
        $('form#form_link_paket').off('xform-success').on('xform-success', function(){
            $(this).find('input.link_paket').each(function () {
                const $input = $(this);
                const originalName = $input.attr('data-original-name');

                $input.prop('disabled', false);

                if (originalName) {
                    $input.attr('name', originalName);
                }
            });

            $(this).find('input.link_paket_check').prop('disabled', false);

            if (typeof table_sp2d_belum_terhubung !== 'undefined' && table_sp2d_belum_terhubung) {
                table_sp2d_belum_terhubung.ajax.reload();
            }
            if (typeof table_sp2d_telah_terhubung !== 'undefined' && table_sp2d_telah_terhubung) {
                table_sp2d_telah_terhubung.ajax.reload();
            }
            
            $('div#tautanPaketModal').modal('hide');
        });
    };

    const unlink_paket = function(data){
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
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        kodeskpd: data.kodeskpd,
                        kodebidang: data.kodebidang,
                        kodeprogram: data.kodeprogram,
                        kodekegiatan: data.kodekegiatan,
                        kodesubkegiatan: data.kodesubkegiatan,
                        koderekening: data.koderekening,
                        nomor_sp2d: data.nomor_sp2d,
                        sumber: data.sumber,
                        kodepekerjaan: data.kodepekerjaan,
                        jumlah: data.jumlah_plot
                    },
                    success: function(res){
                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message
                            });

                            if (typeof table_sp2d_belum_terhubung !== 'undefined' && table_sp2d_belum_terhubung) {
                                table_sp2d_belum_terhubung.ajax.reload(null, false);
                            }

                            if (typeof table_sp2d_telah_terhubung !== 'undefined' && table_sp2d_telah_terhubung) {
                                table_sp2d_telah_terhubung.ajax.reload(null, false);
                            }
                        } else {
                            Swal.fire({
                                icon: res.status === 'warning' ? 'warning' : 'error',
                                title: res.status === 'warning' ? 'Peringatan' : 'Terjadi Kesalahan',
                                text: res.message
                            });
                        }

                        Pace.stop();
                    },
                    error: function(xhr){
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
    };

</script>
@endsection