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
                                            <h5 class="card-title">Paket Proyek Strategis</h5>
                                            <p class="card-title-desc">Data Paket Proyek Strategis</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
						</div>
                        
                        <div class="col-md-12 mb-4">
                            <div class="accordion" id="accordionPanelsStayOpenFilter">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                                    <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                                        <i class="fas fa-filter"></i> Filter Data Paket Proyek Strategis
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
                                        </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                        </div>
                        
						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_paket_strategis">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="3" class="align-middle fw-bold">Aksi</th>
                                                <th rowspan="3" class="align-middle fw-bold">No</th>
                                                <th rowspan="3" class="align-middle fw-bold">Paket</th>
                                                <th rowspan="3" class="align-middle fw-bold">Jenis Pengadaan</th>
                                                <th rowspan="3" class="align-middle fw-bold">Metode Pengadaan</th>
                                                <th rowspan="3" class="align-middle fw-bold">Sumber Dana</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu (Rp)</th>
                                                <th colspan="3" class="align-middle fw-bold">Progres Realisasi</th>
                                            </tr>
                                            <tr>
                                                <th rowspan="2" class="align-middle fw-bold">Fisik (%)</th>
                                                <th colspan="2" class="align-middle fw-bold">Keuangan (SP2D)</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold">(%)</th>
                                                <th class="align-middle fw-bold">(Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="10" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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


{{-- Detail Paket --}}
@include('executive_summary.proyek_strategis.modal_detail_paket')
@endsection


@section('scripts')

<script>
    let table_paket_strategis,
        detail_map = null;

    $(function() {
        $('#fil_program, #fil_kegiatan, #fil_subkegiatan').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        fil_perangkat_daerah()
        fil_sumberdana()
        fil_jenispengadaan()
        fil_metodepengadaan()
        fil_tag()

        loadData()
    })

    // Section Filter
    fil_perangkat_daerah = function() {
        $('select#fil_skpd').select2({
            placeholder: 'Pilih Perangkat Daerah',
            allowClear: true,
            ajax: {
                url: "{{ route('eis.proyek-strategis.list-skpd') }}",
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

            table_paket_strategis.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_program').val(null).trigger('change'); 
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_program, #fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_paket_strategis.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_program = function(kodeskpd) {
        $('select#fil_program').select2({
            placeholder: 'Pilih Program',
            allowClear: true,
            ajax: {
                url: "{{ route('eis.proyek-strategis.list-program') }}",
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

            table_paket_strategis.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_paket_strategis.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_kegiatan = function(kodeskpd, kodebidang, kodeprogram) {
        $('select#fil_kegiatan').select2({
            placeholder: 'Pilih Kegiatan',
            allowClear: true,
            ajax: {
                url: "{{ route('eis.proyek-strategis.list-kegiatan') }}",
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

            table_paket_strategis.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_subkegiatan').prop('disabled', true);

            table_paket_strategis.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_subkegiatan = function(kodeskpd, kodebidang, kodeprogram, kodekegiatan) {
        $('select#fil_subkegiatan').select2({
            placeholder: 'Pilih Sub Kegiatan',
            allowClear: true,
            ajax: {
                url: "{{ route('eis.proyek-strategis.list-subkegiatan') }}",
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
            table_paket_strategis.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_strategis.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_jenispengadaan = function() {
        $('select#fil_jenispengadaan').select2({
            placeholder: 'Pilih Jenis Pengadaan',
            allowClear: true,
            ajax: {
                url: "{{ route('eis.proyek-strategis.list-jenispengadaan') }}",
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
            table_paket_strategis.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_strategis.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_metodepengadaan = function() {
        $('select#fil_metodepengadaan').select2({
            placeholder: 'Pilih Metode Pengadaan',
            allowClear: true,
            ajax: {
                url: "{{ route('eis.proyek-strategis.list-metodepengadaan') }}",
                data: function(params) {
                    return {
                        q: params.term || '',
                        edit: ''
                    };
                },
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    let results = []
                    $.each(data.data, function(index, value){
                        let children = []

                        $.each(value, function(child_index, child_value){
                            children.push({
                                id: child_index,
                                text: child_value
                            })
                        })

                        results.push({
                            text: ('SWA' == index ? 'Swakelola' : 'Penyedia'),
                            children: children
                        })

                    })

                    return {
                        results: results
                    }
                                
                },
                cache: true
            }
        }).off('select2:select').on('select2:select', function(e) {
            table_paket_strategis.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_strategis.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_sumberdana = function() {
        $('select#fil_sumberdana').select2({
            placeholder: 'Pilih Sumber Dana',
            allowClear: true,
            ajax: {
                url: "{{ route('eis.proyek-strategis.list-sumberdana') }}",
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
            table_paket_strategis.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_strategis.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_tag = function(){
        $('select#fil_tags').select2({
            placeholder: 'Pilih Tag',
            allowClear: true,
            multiple: true,
            ajax: {
                url: "{{ route('eis.proyek-strategis.list-tag') }}",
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
            table_paket_strategis.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_strategis.ajax.reload(null, false);
        }).val(null).trigger('change');
    }

    // Section Tabel Pekerjaan
    loadData = function() {
        if (undefined !== table_paket_strategis) {
            table_paket_strategis.destroy()
            table_paket_strategis.clear().draw();
        }

        table_paket_strategis = $('table#table_paket_strategis').DataTable({
            responsive: false,
            searching: true,
            search: {
                return: true,
                regex: true
            },
            searchDelay: 3000,
            autoWidth: false,
            ordering: true,
            processing: true,
            serverSide: true,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500, -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: 10,
            ajax: {
                url: "{{ route('eis.proyek-strategis.data') }}",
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
                    
                    if ($('#fil_jenispengadaan').val()) {
                        d.jenispengadaan = $('#fil_jenispengadaan').val()
                    }

                    if ($('#fil_metodepengadaan').val()) {
                        d.metodepengadaan = $('#fil_metodepengadaan').val()
                    }

                    if ($('#fil_sumberdana').val()) {
                        d.kodesumberdana = $('#fil_sumberdana').val()
                    }
                    
                    if ($('#fil_tags').val()) {
                        d.tags = $('#fil_tags').val()
                    }
                }
            },
            order: [[2, 'asc']],
            rowGroup: {
                dataSrc: ['uraiskpd', 'uraiprogram', 'uraikegiatan', 'uraisubkegiatan'],
            },
            drawCallback: function(settings) {
                $('table#table_paket_strategis tr').on('click', '#detail_paket_trigger', function(e){
                    e.preventDefault();

                    let data = table_paket_strategis.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    detail(data, url)
                });
            },
            columns: [
                {
                    data: "action",
                    width: "5%",
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    data: "nomor",
                    width: "5%",
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    data: "uraipekerjaan",
                    name: "uraipekerjaan",
                    searchable: true,
                    width: "30%",
                    render: function(data, type, row){
                        uraipekerjaan = ``
                        uraipekerjaan += `<span data-toggle="tooltip" title="${data}" >${data}</span>`

                        if(row.status_proyekstrategis){
                            uraipekerjaan += `<span class="text-warning ms-2" data-toggle="tooltip" title="Proyek Strategis"><i class="fas fa-star"></i></span> <br>`
                        }else{
                            uraipekerjaan += '<br>'
                        }

                        uraipekerjaan += `<span class="badge bg-primary me-1" data-toggle="tooltip" title="Kode RUP : ${row.kode_rup ? row.kode_rup : '-'}">Kode RUP : ${row.kode_rup ? row.kode_rup : '-'}</span>`

                        uraipekerjaan += `<span class="badge bg-info me-1" data-toggle="tooltip" title="${row.status_pdn == true ? 'PDN' : 'NON PDN'}">${row.status_pdn == true ? 'PDN' : 'NON PDN'}</span>`

                        uraipekerjaan += `<span class="badge bg-purple me-1" data-toggle="tooltip" title="${row.status_ukm == true ? 'UKM' : 'NON UKM'}">${row.status_ukm == true ? 'UKM' : 'NON UKM'}</span>`

                        uraipekerjaan += `<span class="badge bg-success me-1" data-toggle="tooltip" title="${row.uraikabkot}"><i class="fas fa-map-marker-alt"></i> ${row.uraikabkot}</span><br>`

                        uraipekerjaan += `<span class="badge bg-secondary me-1" data-toggle="tooltip" title="PPK : -"><i class="fas fa-user-tie"></i> PPK</span>`
                        uraipekerjaan += `<span class="badge bg-secondary me-1" data-toggle="tooltip" title="PPTK : -"><i class="fas fa-user-tie"></i> PPTK</span><br>`

                        uraipekerjaan += `<span class="fst-italic fw-bold">${row.taggings}</span>`
                        
                        if(row.lokasi_b.features.length === 0){
                            uraipekerjaan += `<br> <span class="fst-italic"><i class="fas fa-exclamation-circle text-warning"></i> Koordinat lokasi belum dipetakan</span>`
                        }
                        return uraipekerjaan
                    }
                },
                {
                    data: "uraijenispengadaan",
                    width: "10%",
                    searchable: true
                },
                {
                    data: "uraimetodepengadaan",
                    width: "10%",
                    searchable: true,
                    render: function(data, type, row){
                        return `
                            <span>${row.metodepengadaan}</span><br>
                            <span>${data}</span>
                        `
                    }
                },
                {
                    data: "uraisumberdana",
                    width: "10%",
                    searchable: true
                },
                {
                    data: "pagu_p",
                    width: "10%",
                    searchable: true,
                    class: 'text-end',
                    render: function(data, type, row){
                        result = `<span>${money(data)}</span>`

                        if(row.metodepengadaan == 'Penyedia'){
                            result += `<br><span class="fw-bold text-primary">Nilai PDN ( ${numberFormat(row.nilai_pdn,2)}% ) <br> ${money(row.nilai_pdn_rp)}</span>`
                        }

                        return result
                    }
                },
                {
                    data: "realfisik",
                    width: "5%",
                    class: 'text-center',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return numberFormat(data, 2)
                    }
                },
                {
                    data: "realisasi_keuangan_pr",
                    width: "5%",
                    class: 'text-center',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return numberFormat(data,2)
                    }
                },
                {
                    data: "realisasi_keuangan",
                    width: "10%",
                    class: 'text-end',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return money(data)
                    }
                }
            ]
        });
        table_paket_strategis.on('draw', function() {
            $('[data-toggle="tooltip"]').tooltip()
        })
    }

    // Detail
    detail = function(data, url){
        Pace.start();
        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_detail_paket').show();
                $('#detail_paket_show').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder_detail_paket').hide();
                    $('#detail_paket_show').show();

                    $('span#pd_view_detail').text(res.data.paket.skpd.uraiskpd)
                    $('span#bidang_view_detail').text(res.data.paket.bidang.uraibidang)
                    $('span#program_view_detail').text(res.data.paket.program.uraiprogram)
                    $('span#kegiatan_view_detail').text(res.data.paket.kegiatan.uraikegiatan)
                    $('span#subkegiatan_view_detail').text(res.data.paket.subkegiatan.uraisubkegiatan)

                    $('span#namapaket_view_detail').text(res.data.paket.pekerjaan.uraipekerjaan_str)
                    $('span#volume_view_detail').text(res.data.paket.pekerjaan.volume)
                    $('span#spesifikasi_view_detail').text(res.data.paket.pekerjaan.spesifikasi)
                    $('span#lokasi_view_detail').text(res.data.paket.lokasi.detail_lokasi + ', ' + res.data.paket.lokasi.uraikabkot + ', ' + res.data.paket.lokasi.uraiprov)
                    $('span#jenispengadaan_view_detail').text(res.data.paket.jenispengadaan.uraijenispengadaan)
                    $('span#metodepengadaan_view_detail').text(res.data.paket.metodepengadaan.metodepengadaan + " ( " + res.data.paket.metodepengadaan.uraimetodepengadaan + ' )')
                    $('span#sumberdana_view_detail').text(res.data.paket.sumberdana.uraisumberdana)
                    $('span#pagu_view_detail').text(money(res.data.paket.pekerjaan.pagu))
                    $('span#tanggalkebutuhan_view_detail').text(res.data.paket.tanggalkebutuhan.tanggalkebutuhan_str)
                    $('span#tanggalpekerjaan_view_detail').text(res.data.paket.tanggalpekerjaan.tanggalpekerjaan_str)
                    $('span#tanggalpemilihan_view_detail').text(res.data.paket.tanggalpemilihan.tanggalpemilihan_str)

                    function updateStatus(selector, status) {
                        const icon = status == 1 
                            ? '<i class="fas fa-check text-success"></i>' 
                            : '<i class="fas fa-times text-danger"></i>';
                        $(selector).html(icon);
                    }

                    updateStatus('span#pradipa_view_detail', res.data.paket.pekerjaan.status_pradipa);
                    updateStatus('span#dak_view_detail', res.data.paket.pekerjaan.status_dak);
                    updateStatus('span#pdn_view_detail', res.data.paket.pekerjaan.status_pdn);
                    updateStatus('span#ukm_view_detail', res.data.paket.pekerjaan.status_ukm);
                    updateStatus('span#proyek_strategis_view_detail', res.data.paket.pekerjaan.status_proyekstrategis);


                    // Rekening
                    $('tbody', 'table#rekening_view_detail').html('<tr><td>Tidak Ada Rekening</td></tr>');

                    let rekening_view_detail_tr = '';
                    $.each(res.data.rekening, function(_, item) {
                        if(item.pagu_paket != 0){
                            const jumlah = money(item.pagu),
                                dipakai = money(item.pagu_paket),
                                dipakai_paket_lain = money(item.pagu_paket_lain),
                                sisa = money(item.sisa);
    
                            rekening_view_detail_tr += `
                                <tr>
                                    <td>
                                        <span class="fs-6">${item.kode} - ${item.urai}</span><br>
                                        <span class="badge bg-success cursor-pointer" data-toggle="tooltip" title="${jumlah}">
                                            Jumlah (Rp) : <b>${jumlah}</b>
                                        </span>
                                        <span class="badge bg-primary cursor-pointer" data-toggle="tooltip" title="${dipakai}">
                                            Digunakan (Rp) : <b>${dipakai}</b>
                                        </span>
                                        <span class="badge bg-dark-warning text-white cursor-pointer" data-toggle="tooltip" title="${dipakai_paket_lain}">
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
                        $('tbody', 'table#rekening_view_detail').html(rekening_view_detail_tr);
                    }

                    // Maps
                    if(null == detail_map){

                        detail_map = L.map('detail_map').setView(
                            [
                                {{ settings('latitude') }},
                                {{ settings('longitude') }}
                            ],
                            {{ settings('mapzoom') }}
                        ) 

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(detail_map)

                    } else {

                        let old_layers = L.PM.Utils.findLayers(detail_map)

                        old_layers.forEach(layer => {
                            layer.remove()
                        })
                    }

                    let map_paket = JSON.parse(res.data.paket.lokasi.lokasi_b);
                    L.geoJSON(JSON.parse(res.data.paket.lokasi.lokasi_b)).addTo(detail_map)

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_detail_paket').show();
                    $('#detail_paket_show').hide();

                    $('#detailPaketModal').modal('hide');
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

                $('#detailPaketModal').modal('hide');
                Pace.stop();
            }
        });

        $('div#detailPaketModal').on('shown.bs.modal', function(){
            if (detail_map) {
                detail_map.invalidateSize();
            }
        }).modal('show')
    }
</script>
@endsection

