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
                                            <h5 class="card-title">Managemen Pengguna</h5>
                                            <p class="card-title-desc">Data Managemen Pengguna</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    @can('master.pengguna.store')
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-success btn-rounded" id="tambah_pennguna"><i class="fas fa-pencil-alt"></i> Tambah Pengguna</button>
                                    </div>
                                    @endcan
                                </div> 
                            </div>
						</div>

                        <div class="col-md-12 mb-4">
                            <div class="accordion" id="accordionPanelsStayOpenFilter">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                                    <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                  </h2>
                                  <div id="panelsStayOpen-collapseFilter" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-filter">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_level">Level</label>
                                                    <select class="form-control" id="fil_level"
                                                        name="fil_level"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_skpd">Akses Perangkat Daerah</label>
                                                    <select class="form-control" id="fil_skpd"
                                                        name="fil_skpd"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_program">Akses Program</label>
                                                    <select class="form-control" id="fil_program"
                                                        name="fil_program"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_kegiatan">Akses Kegiatan</label>
                                                    <select class="form-control" id="fil_kegiatan"
                                                        name="fil_kegiatan"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_subkegiatan">Akses Sub Kegiatan</label>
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

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-striped display" width="100%" id="table_pengguna">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">Aksi</th>
                                                <th class="align-middle fw-bold">Foto</th>
                                                <th class="align-middle fw-bold">Nama</th>
                                                <th class="align-middle fw-bold">Username</th>
                                                <th class="align-middle fw-bold">Email</th>
                                                <th class="align-middle fw-bold">Whatsapp</th>
                                                <th class="align-middle fw-bold">Role</th>
                                                <th class="align-middle fw-bold">Akses Perangkat Daerah</th>
                                                <th class="align-middle fw-bold">Akses Program Kegiatan</th>
                                                <th class="align-middle fw-bold">Status</th>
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

{{-- Tambah Pengguna --}}
@can('master.pengguna.store')
    @include('master.pengguna.modal_tambah_pengguna')
@endcan

{{-- Ubah Pengguna --}}
@can('master.pengguna.update')
    @include('master.pengguna.modal_ubah_pengguna')
@endcan

@endsection

@section('scripts')
<script>
    let table_pengguna,
        add_programkegiatan_jstree = null,
        ubah_programkegiatan_jstree = null;

    $(function(){

        $('#fil_program, #fil_kegiatan, #fil_subkegiatan').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        $('#tambah_pennguna').on('click', function(){
            tambah_pengguna()
        })

        level()
        fil_perangkat_daerah()
        loadData()
    })

    // Section Filter
    level = function() {
        $('select#fil_level').select2({
            placeholder: 'Pilih Level',
            allowClear: true,
            ajax: {
                url: "{{ route('master.pengguna.level') }}",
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
                                id: item.id,
                                text: item.uraian
                            };
                        })
                    };
                },
                cache: true
            }
        }).off('select2:select').on('select2:select', function(e) {
            table_pengguna.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_pengguna.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_perangkat_daerah = function() {
        $('select#fil_skpd').select2({
            placeholder: 'Pilih Perangkat Daerah',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.paket.list-skpd') }}",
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

            table_pengguna.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_program').val(null).trigger('change'); 
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_program, #fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_pengguna.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_program = function(kodeskpd) {
        $('select#fil_program').select2({
            placeholder: 'Pilih Program',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.paket.list-program') }}",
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

            table_pengguna.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_pengguna.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_kegiatan = function(kodeskpd, kodebidang, kodeprogram) {
        $('select#fil_kegiatan').select2({
            placeholder: 'Pilih Kegiatan',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.paket.list-kegiatan') }}",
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

            table_pengguna.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_subkegiatan').prop('disabled', true);

            table_pengguna.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_subkegiatan = function(kodeskpd, kodebidang, kodeprogram, kodekegiatan) {
        $('select#fil_subkegiatan').select2({
            placeholder: 'Pilih Sub Kegiatan',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.paket.list-subkegiatan') }}",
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
            table_pengguna.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_pengguna.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    // Load Data
    loadData = function(){
        if (undefined !== table_pengguna) {
            table_pengguna.destroy()
            table_pengguna.clear().draw();
        }

        table_pengguna = $('table#table_pengguna').DataTable({
            responsive: true,
            searching: true,
            autoWidth: false,
            ordering: false,
            processing: true,
            serverSide: true,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500,  -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: 25,
            ajax: {
                url: "{{ route('master.pengguna.data') }}",
                data: function(d) {
                    if ($('#fil_level').val()) {
                        d.level = $('#fil_level').val()
                    }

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
                }
            },
            drawCallback: function(settings){
                $('table#table_pengguna tr').on('click', '#edit_pengguna_trigger', function(e){
                    e.preventDefault();

                    let data = table_pengguna.row($(this).parents('tr')).data()

                    var url_update = $(this).data('url_1')
                    var url_detail = $(this).data('url_2')

                    ubah(data, url_update, url_detail)
                });

                $('table#table_pengguna tr').on('click', '#delete_pengguna_trigger', function(e){
                    e.preventDefault();

                    let data = table_pengguna.row($(this).parents('tr')).data()

                    var url = $(this).data('url_1')
                    hapus(data, url)
                });
                
                $('table#table_pengguna tr').on('click', '#kirim_aktivasi_whatsapp', function(e){
                    e.preventDefault();

                    let data = table_pengguna.row($(this).parents('tr')).data()
                    kirim_aktivasi_whatsapp(data)
                });
            },
            columns: [
                { 
                    width: "5%",
                    class: 'fixed-side text-center',
                    data: 'action'
                },
                { 
                    width: "5%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return `<img class="rounded-circle" src="${row.foto}" alt="${row.nama}" width="75px">`
                    }
                },
                { 
                    width: "15%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return `
                            <span class="fw-bold">${row.nama}</span>
                            <br><span>Terakhir Login: ${row.last_login ? row.last_login + ' (' + row.last_login_human + ')' : '-'}</span>
                        `
                    }
                },
                { 
                    width: "15%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return row.username
                    }
                },
                { 
                    width: "15%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return row.email ?? '-'
                    }
                },
                { 
                    width: "10%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        if(row.whatsapp){
                            if(row.whatsapp_verify_at){
                                return `<span>${row.whatsapp} <i class=" fas fa-check-circle text-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Nomor whatsapp telah terverifikasi."></i></span>`
                            }else{
                                return `
                                    <span>${row.whatsapp} <i class="fas fa-times-circle text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Nomor whatsapp belum terverifikasi."></i></span>
                                    ${row.tombol_aktivasi}
                                `
                            }
                        }else{
                            return '-';
                        }
                    }
                },
                { 
                    width: "10%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return row.role ?? '-'
                    }
                },
                { 
                    width: "15%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return row.skpd && row.skpd !== "" 
                            ? row.skpd 
                            : `<span class="text-danger fw-bold">User tidak memiliki akses perangkat daerah di tahun anggaran {{ Session::get('tahun') }}</span>`;

                    }
                },
                { 
                    width: "5%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.akses_kegiatan ? '<i class=" fas fa-check text-success"></i>' : '<i class=" fas fa-times text-danger"></i>'
                    }
                },
                { 
                    width: "5%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.status
                    }
                }
            ]
        });
        table_pengguna.on('draw', function() {
            var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

    } 

    // Section Tambah Data
    tambah_pengguna = function(){
        let form = $('#tambahPenggunaForm');
        TriggerReset(form)

        $('div.add-jabatan').hide()
		$('div.add-alamat').hide()
		$('input#add_statuspns').prop('checked', false)
		$('div.add-statuspns').hide()
		$('label[for=add_nik]').text('NIK')
		$('input#add_nik').attr('placeholder', 'NIK')
		$('div.add-nik').hide()
		$('div.add-golongan').hide()
		$('div.add-skpd').hide()

        add_clear_programkegiatan_jstree()

        $('#add_level').select2({
            dropdownParent: $('div#content_tambahPengguna'),
            placeholder: 'Pilih Level',
            allowClear: true,
            ajax: {
                url: "{{ route('master.pengguna.level') }}",
                data: function(params) {
                    return {
                        q: params.term || '',
                        edit: ''
                    };
                },
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data.data, function (item) {
                            return {
                                id: item.id,
                                text: item.uraian,
                                skpd: item.skpd,
								detailinfo: item.detailinfo
                            }
                        })
                    };
                },
                cache: true
            }
        }).on('select2:select', function(e){
			$('div.add-jabatan').hide()
			$('div.add-alamat').hide()
			$('div.add-statuspns').hide()
			$('div.add-nik').hide()
			$('div.add-golongan').hide()
			$('div.add-skpd').hide()
			add_clear_programkegiatan_jstree()
			$('select#add_skpd').val(null).trigger('change').attr('disabled', true)

            if(true == e.params.data.detailinfo){
			    $('div.add-jabatan').show()
				$('div.add-alamat').show()
				$('div.add-statuspns').show()
			    $('div.add-nik').show()
				$('div.add-golongan').show()

				$('input#add_statuspns').change(function(){
				    if($(this).is(':checked')){
						$('label[for=add_nik]').text('NIP')
						$('input#add_nik').attr('placeholder', 'NIP')
					} else {
						$('label[for=add_nik]').text('NIK')
						$('input#add_nik').attr('placeholder', 'NIK')
				    }
				})
			}

            if ('one' == e.params.data.skpd) {

                let add_skpd_name = $('select#add_skpd').attr('name')
                $('select#add_skpd').attr('name', add_skpd_name.replace('[]', ''))

                // skpd select
                $('#add_skpd').select2({
                    dropdownParent: $('div#content_tambahPengguna'),
                    placeholder: 'Akses SKPD',
                    allowClear: true,
                    multiple: false,
                    ajax: {
                        url: "{{ route('master.pengguna.akses-skpd') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: ''
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function (item) {
                                    return {
                                        id: item.kodeskpd,
                                        text: item.kodeskpd + ' - ' + item.uraiskpd
                                    }
                                })
                            };
                        },
                        cache: true
                    }
                }).off('select2:select').on('select2:select', function(e){

                    add_load_programkegiatan_jstree([e.params.data.id])

                }).off('select2:unselect').on('select2:unselect', function(){

                    add_clear_programkegiatan_jstree()

                }).val(null).trigger('change').attr('disabled', false)

                $('div.add-skpd').show()

            } else if('arranged'  == e.params.data.skpd) {

                let add_skpd_name = $('select#add_skpd').attr('name')
                $('select#add_skpd').attr('name', add_skpd_name.replace('[]', '') + '[]')

                // skpd multiple select
                $('#add_skpd').select2({
                    dropdownParent: $('div#content_tambahPengguna'),
                    placeholder: 'Akses SKPD',
                    allowClear: true,
                    multiple: true,
                    ajax: {
                        url: "{{ route('master.pengguna.akses-skpd') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: ''
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function (item) {
                                    return {
                                        id: item.kodeskpd,
                                        text: item.kodeskpd + ' - ' + item.uraiskpd
                                    }
                                })
                            };
                        },
                        cache: true
                    }
                }).off('select2:select').on('select2:select', function(){

                    let skpds = $(this).val()

                    add_load_programkegiatan_jstree(skpds)

                }).off('select2:unselect').on('select2:unselect', function(){

                    let skpds = $(this).val()

                    if (skpds.length > 0) {
                        add_load_programkegiatan_jstree(skpds)
                    } else {
                        add_clear_programkegiatan_jstree()
                    }

                }).val(null).trigger('change').attr('disabled', false)

                $('div.add-skpd').show()
            }
		}).on('select2:unselect', function(){
			$('div.add-jabatan').hide()
			$('div.add-alamat').hide()
			$('div.add-statuspns').hide()
			$('div.add-nik').hide()
			$('div.add-golongan').hide()
			$('div.add-nomorsk').hide()
			$('div.add-skpd').hide()
			add_clear_programkegiatan_jstree()
			$('select#add_skpd').val(null).trigger('change').attr('disabled', true)
		}).val(null).trigger('change')

        $('div#tambahPenggunaModal').on('show.bs.modal', function(){

            $('div#tambahPenggunaModal').off('hidden.bs.modal')

            if ($('body').hasClass('modal-open')){
                $('div#tambahPenggunaModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-submit').on('xform-submit', function(_, data){

            if (add_programkegiatan_jstree) {

                let programkegiatan = $('div#add_programkegiatan').jstree(true).get_selected()

                $.each(programkegiatan, function(_, item){

                    if (4 == item.split('_').length) {
                        data.append('programkegiatan[]', item);
                    }
                })
            }
        })

        form.off('xform-success').on('xform-success', function(){
            table_pengguna.ajax.reload(null, false)
            $('div#tambahPenggunaModal').modal('hide')
        })
    }

    ubah = function(data, url_update, url_detail){
        $.ajax({
            url: url_detail,
            success: function(response){
                let form = $('#ubahPenggunaForm');
                form.attr('action', url_update)
                TriggerReset(form)

                ubah_clear_programkegiatan_jstree()

                $('div.ubah-jabatan').hide()
                $('div.ubah-alamat').hide()
                $('input#add_statuspns').prop('checked', false)
                $('div.ubah-statuspns').hide()
                $('label[for=add_nik]').text('NIK')
                $('input#add_nik').attr('placeholder', 'NIK')
                $('div.ubah-nik').hide()
                $('div.ubah-golongan').hide()
                $('div.ubah-skpd').hide()

                $("#ubah_email").val(response.data.email)
                $("#ubah_username").val(response.data.username)
                $("#ubah_nama").val(response.data.nama)
                $("#ubah_alamat").val(response.data.alamat)
                $("#ubah_phone").val(response.data.phone)
                $("#ubah_whatsapp").val(response.data.whatsapp)

                $(`input[name="status"][value="${response.data.status}"]`).prop("checked", true);

                if(true == response.data.detailinfo){
                    $('div.ubah-jabatan').show()
                    $('div.ubah-alamat').show()
                    $('div.ubah-statuspns').show()
                    $('div.ubah-nik').show()
                    $('div.ubah-golongan').show()

                    $("#ubah_jabatan").val(response.data.jabatan)
                    $("#ubah_golongan").val(response.data.golongan)

                    $('input#ubah_statuspns').change(function(){
                        if($(this).is(':checked')){
                            $('label[for=ubah_nik]').text('NIP')
                            $('input#ubah_nik').attr('placeholder', 'NIP')
                        } else {
                            $('label[for=ubah_nik]').text('NIK')
                            $('input#ubah_nik').attr('placeholder', 'NIK')
                        }
                    })

                    if (response.data.pns) {
                        $('#ubah_statuspns').prop('checked', true);
                        $('label[for=ubah_nik]').text('NIP')
                        $('input#ubah_nik').attr('placeholder', 'NIP')

                        $("#ubah_nik").val(response.data.nip)
                    } else {
                        $('#ubah_statuspns').prop('checked', false);
                        $('label[for=ubah_nik]').text('NIK')
                        $('input#ubah_nik').attr('placeholder', 'NIK')
                        $("#ubah_nik").val(response.data.nik)
                    }

                }

                if ('one' == response.data.status_akses_skpd) {

                    let ubah_skpd_name = $('select#ubah_skpd').attr('name')
                    $('select#ubah_skpd').attr('name', ubah_skpd_name.replace('[]', ''))

                    // skpd select
                    $('#ubah_skpd').select2({
                        dropdownParent: $('div#content_ubahPengguna'),
                        placeholder: 'Akses SKPD',
                        allowClear: true,
                        multiple: false,
                        ajax: {
                            url: "{{ route('master.pengguna.akses-skpd') }}",
                            data: function(params) {
                                return {
                                    q: params.term || '',
                                    edit: ''
                                };
                            },
                            dataType: 'json',
                            delay: 250,
                            processResults: function (data) {
                                return {
                                    results: $.map(data.data, function (item) {
                                        return {
                                            id: item.kodeskpd,
                                            text: item.kodeskpd + ' - ' + item.uraiskpd
                                        }
                                    })
                                };
                            },
                            cache: true
                        }
                    }).off('select2:select').on('select2:select', function(e){

                        ubah_load_programkegiatan_jstree([e.params.data.id], response.data.kode)

                    }).off('select2:unselect').on('select2:unselect', function(){

                        ubah_clear_programkegiatan_jstree()

                    }).val(null).trigger('change').attr('disabled', false)

                    $.each(response.data.skpd, function(key, value){
                        $('select#ubah_skpd').append(new Option(value.kodeskpd + ' - ' + value.uraiskpd, value.kodeskpd, true, true)).trigger('change');
                    })

                    $('div.ubah-skpd').show()

                } else if('arranged'  == response.data.status_akses_skpd) {

                    let ubah_skpd_name = $('select#ubah_skpd').attr('name')
                    $('select#ubah_skpd').attr('name', ubah_skpd_name.replace('[]', '') + '[]')

                    // skpd multiple select
                    $('#ubah_skpd').select2({
                        dropdownParent: $('div#content_ubahPengguna'),
                        placeholder: 'Akses SKPD',
                        allowClear: true,
                        multiple: true,
                        ajax: {
                            url: "{{ route('master.pengguna.akses-skpd') }}",
                            data: function(params) {
                                return {
                                    q: params.term || '',
                                    edit: ''
                                };
                            },
                            dataType: 'json',
                            delay: 250,
                            processResults: function (data) {
                                return {
                                    results: $.map(data.data, function (item) {
                                        return {
                                            id: item.kodeskpd,
                                            text: item.kodeskpd + ' - ' + item.uraiskpd
                                        }
                                    })
                                };
                            },
                            cache: true
                        }
                    }).off('select2:select').on('select2:select', function(){

                        let skpds = $(this).val()

                        ubah_load_programkegiatan_jstree(skpds, response.data.kode)

                    }).off('select2:unselect').on('select2:unselect', function(){

                        let skpds = $(this).val()

                        if (skpds.length > 0) {
                            ubah_load_programkegiatan_jstree(skpds, response.data.kode)
                        } else {
                            ubah_clear_programkegiatan_jstree()
                        }

                    }).val(null).trigger('change').attr('disabled', false)

                    $.each(response.data.skpd, function(key, value){
                        $('select#ubah_skpd').append(new Option(value.kodeskpd + ' - ' + value.uraiskpd, value.kodeskpd, true, true)).trigger('change');
                    })

                    $('div.ubah-skpd').show()
                }

                $('#ubah_level').select2({
                    dropdownParent: $('div#content_ubahPengguna'),
                    placeholder: 'Pilih Level',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('master.pengguna.level') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: ''
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function (item) {
                                    return {
                                        id: item.id,
                                        text: item.uraian,
                                        skpd: item.skpd,
                                        detailinfo: item.detailinfo
                                    }
                                })
                            };
                        },
                        cache: true
                    }
                }).on('select2:select', function(e){
                    $('div.ubah-jabatan').hide()
                    $('div.ubah-alamat').hide()
                    $('div.ubah-statuspns').hide()
                    $('div.ubah-nik').hide()
                    $('div.ubah-golongan').hide()
                    $('div.ubah-skpd').hide()
                    ubah_clear_programkegiatan_jstree()
                    $('select#ubah_skpd').val(null).trigger('change').attr('disabled', true)

                    if(true == e.params.data.detailinfo){
                        $('div.ubah-jabatan').show()
                        $('div.ubah-alamat').show()
                        $('div.ubah-statuspns').show()
                        $('div.ubah-nik').show()
                        $('div.ubah-golongan').show()

                        $('input#add_statuspns').change(function(){
                            if($(this).is(':checked')){
                                $('label[for=add_nik]').text('NIP')
                                $('input#add_nik').attr('placeholder', 'NIP')
                            } else {
                                $('label[for=add_nik]').text('NIK')
                                $('input#add_nik').attr('placeholder', 'NIK')
                            }
                        })
                    }

                    if ('one' == e.params.data.skpd) {

                        let ubah_skpd_name = $('select#ubah_skpd').attr('name')
                        $('select#ubah_skpd').attr('name', ubah_skpd_name.replace('[]', ''))

                        // skpd select
                        $('#ubah_skpd').select2({
                            dropdownParent: $('div#content_tambahPengguna'),
                            placeholder: 'Akses SKPD',
                            allowClear: true,
                            multiple: false,
                            ajax: {
                                url: "{{ route('master.pengguna.akses-skpd') }}",
                                data: function(params) {
                                    return {
                                        q: params.term || '',
                                        edit: ''
                                    };
                                },
                                dataType: 'json',
                                delay: 250,
                                processResults: function (data) {
                                    return {
                                        results: $.map(data.data, function (item) {
                                            return {
                                                id: item.kodeskpd,
                                                text: item.kodeskpd + ' - ' + item.uraiskpd
                                            }
                                        })
                                    };
                                },
                                cache: true
                            }
                        }).off('select2:select').on('select2:select', function(e){

                            ubah_load_programkegiatan_jstree([e.params.data.id], response.data.kode)

                        }).off('select2:unselect').on('select2:unselect', function(){

                            ubah_clear_programkegiatan_jstree()

                        }).val(null).trigger('change').attr('disabled', false)

                        $('div.ubah-skpd').show()

                    } else if('arranged'  == e.params.data.skpd) {

                        let ubah_skpd_name = $('select#ubah_skpd').attr('name')
                        $('select#ubah_skpd').attr('name', ubah_skpd_name.replace('[]', '') + '[]')

                        // skpd multiple select
                        $('#ubah_skpd').select2({
                            dropdownParent: $('div#content_tambahPengguna'),
                            placeholder: 'Akses SKPD',
                            allowClear: true,
                            multiple: true,
                            ajax: {
                                url: "{{ route('master.pengguna.akses-skpd') }}",
                                data: function(params) {
                                    return {
                                        q: params.term || '',
                                        edit: ''
                                    };
                                },
                                dataType: 'json',
                                delay: 250,
                                processResults: function (data) {
                                    return {
                                        results: $.map(data.data, function (item) {
                                            return {
                                                id: item.kodeskpd,
                                                text: item.kodeskpd + ' - ' + item.uraiskpd
                                            }
                                        })
                                    };
                                },
                                cache: true
                            }
                        }).off('select2:select').on('select2:select', function(){

                            let skpds = $(this).val()

                            ubah_load_programkegiatan_jstree(skpds)

                        }).off('select2:unselect').on('select2:unselect', function(){

                            let skpds = $(this).val()

                            if (skpds.length > 0) {
                                ubah_load_programkegiatan_jstree(skpds, response.data.kode)
                            } else {
                                ubah_clear_programkegiatan_jstree()
                            }

                        }).val(null).trigger('change').attr('disabled', false)

                        $('div.ubah-skpd').show()
                    }
                }).on('select2:unselect', function(){
                    $('div.ubah-jabatan').hide()
                    $('div.ubah-alamat').hide()
                    $('div.ubah-statuspns').hide()
                    $('div.ubah-nik').hide()
                    $('div.ubah-golongan').hide()
                    $('div.ubah-nomorsk').hide()
                    $('div.ubah-skpd').hide()
                    ubah_clear_programkegiatan_jstree()
                    $('select#ubah_skpd').val(null).trigger('change').attr('disabled', true)
                }).val(null).trigger('change')

                if ('one' == response.data.status_akses_kegiatan || 'arranged' == response.data.status_akses_kegiatan) {

                    if (0 < response.data.skpd.length) {

                        let skpd_val = response.data.skpd.map(function(item){
                            return item.kodeskpd
                        })

                        ubah_load_programkegiatan_jstree(skpd_val, response.data.kode)
                    }
                }

                var option_level = new Option(response.data.role, response.data.role_id, true, true);
                $('select#ubah_level').append(option_level).trigger('change');

                $('div#ubahPenggunaModal').on('show.bs.modal', function(){

                    $('div#ubahPenggunaModal').off('hidden.bs.modal')

                    if ($('body').hasClass('modal-open')){
                        $('div#ubahPenggunaModal').on('hidden.bs.modal', function(){
                            $('body').addClass('modal-open')
                        })
                    }
                }).modal('show')

                form.off('xform-submit').on('xform-submit', function(_, data){

                    if (ubah_programkegiatan_jstree) {

                        let programkegiatan = $('div#ubah_programkegiatan').jstree(true).get_selected()

                        $.each(programkegiatan, function(_, item){

                            if (4 == item.split('_').length) {
                                data.append('programkegiatan[]', item);
                            }
                        })
                    }
                })

                form.off('xform-success').on('xform-success', function(){
                    table_pengguna.ajax.reload(null, false)
                    $('div#ubahPenggunaModal').modal('hide')
                })
            },
            error: function(err){
                if(err.responseJSON){
                    toastr.error(err.statusText + ' | ' + err.responseJSON.message)
                }else{
                    toastr.error(err.statusText)
                }
            }
        })
    }

    hapus = function(data, url){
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
                        _method : "delete"
                    },
                    type: 'POST',
                    success: function(res){
                        if(res.status == 'success'){
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.toast,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else if(res.status == 'error'){
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: res.toast
                            });
                        }

                        table_pengguna.ajax.reload(null, false);
                    },
                    error: function(err){
                        let message = err.statusText;
                        if(err.responseJSON){
                            message += ' | ' + err.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: message
                        });
                    }
                })
            }
        })
    }

    add_load_programkegiatan_jstree = function(array_skpd){

        add_clear_programkegiatan_jstree()

        $.ajax({
            url: "{{ route('master.pengguna.add-tree-program-kegiatan') }}",
            data: {
                skpd: array_skpd
            },
            success: function(res){
                if (res.status == 'success') {
                    add_programkegiatan_jstree = true
                    $('div.add-programkegiatan').show()

                    $('div#add_programkegiatan').jstree({
                        core: {
                            data: res.data
                        },
                        plugins: ['checkbox']
                    }).on('ready.jstree after_open.jstree', function() {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                }
                Pace.stop();
            },
        })
    }

    add_clear_programkegiatan_jstree = function(){

        if (null !== add_programkegiatan_jstree) {
            $('div#add_programkegiatan').jstree(true).destroy()
            add_programkegiatan_jstree = null
            $('div.add-programkegiatan').hide()
        }
    }

    ubah_load_programkegiatan_jstree = function(array_skpd, iduser){

        ubah_clear_programkegiatan_jstree()

        ubah_programkegiatan_jstree = true
        $('div.ubah-programkegiatan').show()

        $.ajax({
            url: "{{ route('master.pengguna.edit-tree-program-kegiatan') }}",
            data: {
                skpd: array_skpd,
                iduser: iduser
            },
            success: function(res){
                if (res.status == 'success') {
                    add_programkegiatan_jstree = true
                    $('div.ubah-programkegiatan').show()

                    $('div#ubah_programkegiatan').jstree({
                        core: {
                            data: res.data
                        },
                        plugins: ['checkbox']
                    }).on('ready.jstree after_open.jstree', function() {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                }
                Pace.stop();
            },
        })
    }

    ubah_clear_programkegiatan_jstree = function(){

        if (null !== ubah_programkegiatan_jstree) {
            $('div#ubah_programkegiatan').jstree(true).destroy()
            ubah_programkegiatan_jstree = null
            $('div.ubah-programkegiatan').hide()
        }
    }

    kirim_aktivasi_whatsapp = function(data){
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ingin Mengirim Kode Aktivasi untuk User ini",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Kirim'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('master.pengguna.kirim-aktivasi-whatsapp') }}",
                    data: {
                        kode: data.id
                    },
                    type: 'POST',
                    success: function(res){
                        if(res.status == 'success'){
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else if(res.status == 'error'){
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: res.message
                            });
                        }

                        table_pengguna.ajax.reload(null, false);
                    },
                    error: function(err){
                        let message = err.statusText;
                        if(err.responseJSON){
                            message += ' | ' + err.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: message
                        });
                    }
                })
            }
        })
    }

</script>
@endsection
