@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Paket Sirup</h5>
									<p class="card-title-desc">Data Paket Sirup</p>
                                </div>
                            </div>
						</div>

                        <div class="col-md-12 mb-4">
                            <div class="accordion" id="accordionPanelsStayOpenFilter">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                                        <i class="fas fa-filter"></i> Filter Data Paket Pekerjaan
                                    </button>
                                  </h2>
                                  <div id="panelsStayOpen-collapseFilter" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-filter">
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
                                                    <label for="fil_status">Status</label>
                                                    <select class="form-control" id="fil_status"
                                                        name="fil_status"
                                                        style="width: 100%; height:36px;">
                                                        <option value="2">Data sirup belum terhubung ke seimbang</option>
                                                        <option value="6">Kode MAK sirup tidak valid</option>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 row">
                            <div class="col-sm-4 col-xl-4">
                                <div class="card" style="box-shadow: 0">
                                    <div class="card-body p-4 d-flex align-items-center">
                                        <div class="icon-wrapper bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="mdi mdi-format-list-bulleted"></i>
                                        </div>
                                        <div class="text-end flex-grow-1">
                                            <p class="text-muted mb-1 small">Total Data</p>
                                            <h2 class="mb-0 fw-bold font-monospace total-data"></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-xl-4">
                                <div class="card" style="box-shadow: 0">
                                    <div class="card-body p-4 d-flex align-items-center">
                                        <div class="icon-wrapper bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fas fa-wallet fa-lg"></i>
                                        </div>
                                        <div class="text-end flex-grow-1">
                                            <p class="text-muted mb-1 small">Pagu SEIMBANG</p>
                                            <h2 class="mb-0 fw-bold font-monospace pagu-seimbang"></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 col-xl-4">
                                <div class="card" style="box-shadow: 0">
                                    <div class="card-body p-4 d-flex align-items-center">
                                        <div class="icon-wrapper bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fas fa-wallet fa-lg"></i>
                                        </div>
                                        <div class="text-end flex-grow-1">
                                            <p class="text-muted mb-1 small">Pagu SIRUP</p>
                                            <h2 class="mb-0 fw-bold font-monospace pagu-sirup"></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_daftar_sirup">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold text-center">#</th>
                                                <th class="align-middle fw-bold text-center">Aksi</th>
                                                <th class="align-middle fw-bold text-center">Kode SEIMBANG</th>
                                                <th class="align-middle fw-bold">Kode SIRUP</th>
                                                <th class="align-middle fw-bold text-center">Nama Paket Pekerjaan / Paket Sirup</th>
                                                <th class="align-middle fw-bold text-center">Pagu SEIMBANG (Rp)</th>
                                                <th class="align-middle fw-bold text-center">Pagu SIRUP (Rp)</th>
                                                <th class="align-middle fw-bold text-center">Keterangan</th>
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
    </div>
</div> 

@include('pekerjaan.paket_pekerjaan.ubah_paket.modal_ubah_paket')
@include('pekerjaan.daftar_sirup.pilih_paket_modal')
@include('pekerjaan.daftar_sirup.pilih_pd_modal')

@endsection

@section('scripts')
    <script>
        let table_daftar_sirup,
            table_pilih_paket,
            table_pilih_pd;

        $(function(){
            $('#fil_program, #fil_kegiatan, #fil_subkegiatan').select2({
                placeholder: 'Pilih...',
                allowClear: true
            }).prop('disabled', true);

            fil_perangkat_daerah()

            loadData()
        })

        // Section Filter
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

                table_daftar_sirup.ajax.reload(null, false);
            }).off('select2:unselect').on('select2:unselect', function() {
                $('#fil_program').val(null).trigger('change'); 
                $('#fil_kegiatan').val(null).trigger('change');
                $('#fil_subkegiatan').val(null).trigger('change'); 
                $('#fil_program, #fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

                table_daftar_sirup.ajax.reload(null, false);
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

                table_daftar_sirup.ajax.reload(null, false);
            }).off('select2:unselect').on('select2:unselect', function() {
                $('#fil_kegiatan').val(null).trigger('change');
                $('#fil_subkegiatan').val(null).trigger('change'); 
                $('#fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

                table_daftar_sirup.ajax.reload(null, false);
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

                table_daftar_sirup.ajax.reload(null, false);
            }).off('select2:unselect').on('select2:unselect', function() {
                $('#fil_subkegiatan').val(null).trigger('change'); 
                $('#fil_subkegiatan').prop('disabled', true);

                table_daftar_sirup.ajax.reload(null, false);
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
                table_daftar_sirup.ajax.reload(null, false);
            }).off('select2:unselect').on('select2:unselect', function() {
                table_daftar_sirup.ajax.reload(null, false);
            }).val(null).trigger('change');
        };

        $('#fil_status').select2({
            allowClear: true,
            placeholder: 'Pilih Status',
        }).off('select2:select').on('select2:select', function(e) {
            table_daftar_sirup.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_daftar_sirup.ajax.reload(null, false);
        }).val(null).trigger('change');

        loadData = function(){
            if (undefined !== table_daftar_sirup) {
                table_daftar_sirup.destroy()
                table_daftar_sirup.clear().draw();
            }

            table_daftar_sirup = $('table#table_daftar_sirup').DataTable({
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
                    url: "{{ route('pekerjaan.sirup.data') }}",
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

                        if ($('#fil_status').val()) {
                            d.status = $('#fil_status').val()
                        }
                    }
                },
                drawCallback: function(settings){
                    $('table#table_daftar_sirup tr').on('click', '#tambahkan', function(e){
                        e.preventDefault();
                        let data = table_daftar_sirup.row($(this).parents('tr')).data()
                        insert_simpok(data, $(this))
                    });
                    
                    $('table#table_daftar_sirup tr').on('click', '#unlink', function(e){
                        e.preventDefault();
                        let data = table_daftar_sirup.row($(this).parents('tr')).data()
                        unlink(data, $(this))
                    });
                    
                    $('table#table_daftar_sirup tr').on('click', '#tautkan', function(e){
                        e.preventDefault();
                        let data = table_daftar_sirup.row($(this).parents('tr')).data()
                        pilih_paket(data)
                        $('#pilihPaketModal').modal('show')
                    });

                    $('table#table_daftar_sirup tr').on('click', '#hapus', function(e){
                        e.preventDefault();
                        let data = table_daftar_sirup.row($(this).parents('tr')).data()

                        var url = $(this).data('url')
                        hapus(data, url, $(this))
                    });
                    
                    $('table#table_daftar_sirup tr').on('click', '#tautkan_pd', function(e){
                        e.preventDefault();
                        let data = table_daftar_sirup.row($(this).parents('tr')).data()

                        tautkan_pd(data)

                        $('#pilihPdModal').modal('show')
                    });
                    
                    $('table#table_daftar_sirup tr').on('click', '#seleraskan', function(e){
                        e.preventDefault();
                        let data = table_daftar_sirup.row($(this).parents('tr')).data()

                        seleraskan(data, $(this))
                    });

                    const totalAll      = settings.json?.recordsTotal ?? 0;
                    const totalFiltered = settings.json?.recordsFiltered ?? 0;

                    let data = settings.json?.data ?? []
                    let simpok_pagu = 0
                    let sirup_pagu = 0

                    $.each(data, function (index, value) { 
                        simpok_pagu += parseFloat(value.simpok_pagu)
                        sirup_pagu += parseFloat(value.sirup_pagu)  
                    });

                    $('.total-data').text(totalFiltered.toLocaleString());
                    $('.pagu-seimbang').text(money(simpok_pagu));
                    $('.pagu-sirup').text(money(sirup_pagu));
                },
                rowGroup: {
                    dataSrc: ['uraiskpd_str', 'uraiprogram_str', 'uraikegiatan_str', 'uraisubkegiatan_str']
                },
                rowCallback: function(row, data) {
                    if (data.status_data == 1) {
                        // Data sirup belum terhubung ke Simpok
                        $("td:eq(0)", row).css("background-color", "#d9d9d9"); // Warna abu-abu
                    } else if (data.status_data == 2) {
                        // Data sirup belum terhubung ke Simpok
                        $("td:eq(0)", row).css("background-color", "#e59866"); // Warna oranye
                    } else if (data.status_data == 3) {
                        // Data telah terhubung
                        $("td:eq(0)", row).css("background-color", "#6aa84f"); // Warna hijau
                    } else if (data.status_data == 4) {
                        // Perbedaan pagu sirup dan simpok
                        $("td:eq(0)", row).css("background-color", "#ffd966"); // Warna kuning
                    } else if (data.status_data == 5) {
                        // Data simpok ( input manual ) belum terhubung dengan sirup
                        $("td:eq(0)", row).css("background-color", "#cc0000"); // Warna merah
                    }else if (data.status_data == 6) {
                        // Data simpok ( input manual ) belum terhubung dengan sirup
                        $("td:eq(0)", row).css("background-color", "#FF69B4"); // Warna Pink
                    }else{
                        $("td:eq(0)", row).css("background-color", "#DB7093"); //Pale Violet Red
                    }
                },
                columns: [
                    { 
                        width: "1%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return ''
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side text-center',
                        data: "action"
                    },
                    { 
                        width: "5%",
                        data: "kodepekerjaan",
                        class: 'fixed-side text-center'
                    },
                    { 
                        width: "5%",
                        data: "id_rup",
                        class: 'fixed-side text-center'
                    },
                    { 
                        width: "39%",
                        data: "uraipaket",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return `
                                <span>${data}</span><br>
                                <span class="fw-bold fst-italic">Pejabat Pembuat Komitmen : ${row.ppk ? row.ppk : '-'}</span>
                            `
                        }
                    },
                    { 
                        width: "10%",
                        data: "simpok_pagu",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return money(data)
                        }
                    },
                    { 
                        width: "10%",
                        data: "sirup_pagu",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return money(data)
                        }
                    },
                    { 
                        width: "20%",
                        data: "keterangan",
                        class: 'fixed-side'
                    },
                ]
            });
            table_daftar_sirup.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        } 

        insert_simpok = function(data, element){
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Ingin menambahkan paket ini ke simpok?" ,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, tambahkan'
            }).then((result) => {
                if (result.isConfirmed) {
                         
                    $.ajax({
                        url: "{{ route('pekerjaan.sirup.insert-to-simpok') }}",
                        data: {
                            kodeskpd: data.kodeskpd,
                            kode_rup: data.id_rup
                        },
                        type: 'POST',
                        beforeSend: function(){
                            element.html('<i class="fa fa-spin fa-spinner"></i>').attr('disabled', true)
                        },
                        success: function(result){
                            if(result.status == 'success'){
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: result.message,
                                    timer: 3000,
                                });

                                ubah_paket_pekerjaan(result.url_detail, result.url_update)

                                table_daftar_sirup.ajax.reload(null, false);
                            } else if(result.status == 'error'){
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: result.message,
                                    timer: 3000,
                                });
                            }
                        },
                        error: function(err){
                            element.html("<i class='fa fa-plus'></i").attr('disabled', false);
                            
                            let errorMessage = err.statusText;
                            if(err.responseJSON){
                                errorMessage += ' | ' + err.responseJSON.message;
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: errorMessage,
                                timer: 3000,
                            });
                        }

                    })
                }
            })
        }

        ubah_paket_pekerjaan = function(url_detail, url_update){
            Pace.start();
            $('form#ubahPaketPekerjaanForm').trigger("reset");
            $('div.ubah_hideifswakelola').hide()
            $('div.ubah_hidenilaipdn').hide()

            $('#ubah_kabupaten, #ubah_kecamatan').select2({
                placeholder: 'Pilih...',
                allowClear: true
            }).prop('disabled', true);

            $.ajax({
                url: url_detail,
                method: 'GET',
                dataType: 'json',
                success: function(res){
                    if (res.status == 'success') {
                        let form = $('#ubahPaketPekerjaanForm');
                        form.attr('action', url_update)

                        let kodeskpd = res.data.paket.skpd.kodeskpd;
                        let kodeprogram = res.data.paket.program.kodeprogram;
                        let kodekegiatan = res.data.paket.kegiatan.kodekegiatan;
                        let kodesubkegiatan = res.data.paket.subkegiatan.kodesubkegiatan;
                        let kodepekerjaan = res.data.paket.pekerjaan.kodepekerjaan;

                        ubah_load_rekening(kodeskpd, kodeprogram, kodekegiatan, kodesubkegiatan, kodepekerjaan)

                        $('#ubah_skpd').val(res.data.paket.skpd.uraiskpd)
                        $('#ubah_program').val(res.data.paket.program.uraiprogram)
                        $('#ubah_kegiatan').val(res.data.paket.kegiatan.uraikegiatan)
                        $('#ubah_subkegiatan').val(res.data.paket.subkegiatan.uraisubkegiatan)

                        $('#ubah_nama_paket').val(res.data.paket.pekerjaan.uraipekerjaan)
                        $('#ubah_spesifikasi').text(res.data.paket.pekerjaan.spesifikasi)
                        $('#ubah_volume').val(res.data.paket.pekerjaan.volume)
                        $('#ubah_detaillokasi').val(res.data.paket.lokasi.detail_lokasi)

                        // Jenis Pengadaan
                        $('select#ubah_jenispengadaan').select2({
                            placeholder: 'Pilih Jenis Pengadaan',
                            allowClear: true,
                            dropdownParent: $('div#content_ubahPaketPekerjaan'),
                            ajax: {
                                url: "{{ route('pekerjaan.paket.list-jenispengadaan') }}",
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
                                                id: item.kodejenispengadaan + '|' + item.uraijenispengadaan,
                                                text: item.uraijenispengadaan
                                            };
                                        })
                                    };
                                },
                                cache: true
                            }
                        });

                        var option_jenispengadaan = new Option(res.data.paket.jenispengadaan.uraijenispengadaan, res.data.paket.jenispengadaan.jenispengadaan_code, true, true);
                        $('select#ubah_jenispengadaan').append(option_jenispengadaan).trigger('change');

                        // Metode Pengadaan
                        $('select#ubah_metodepengadaan').select2({
                            placeholder: 'Pilih Metode Pengadaan',
                            allowClear: true,
                            dropdownParent: $('div#content_ubahPaketPekerjaan'),
                            ajax: {
                                url: "{{ route('pekerjaan.paket.list-metodepengadaan') }}",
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
                                                id: index + '|' + child_index + '|' + child_value,
                                                text: child_value
                                            })
                                        })

                                        results.push({
                                            text: index == 'SWA' ? 'Swakelola' : (index == 'PENYEDIA' ? 'Penyedia' : 'Lainnya'),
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
                            $('input#ubah_pradipa_check').prop('checked', false)
                            $('input#ubah_pdn_check').prop('checked', false)
                            $('input#ubah_ukm_check').prop('checked', false)
                            $('input#ubah_dak_check').prop('checked', false)

                            if (e.params.data.id.split('-')[0] == 'SWA') {
                                $('div.ubah_hideifswakelola').hide()
                            } else {
                                $('div.ubah_hideifswakelola').show()
                            }
                        }).off('select2:unselect').on('select2:unselect', function() {
                            $('input#ubah_pradipa_check').prop('checked', false)
                            $('input#ubah_pdn_check').prop('checked', false)
                            $('input#ubah_ukm_check').prop('checked', false)
                            $('input#ubah_dak_check').prop('checked', false)

                            $('div.ubah_hideifswakelola').hide()
                        }).val(null).trigger('change');

                        var option_metodepengadaan = new Option(res.data.paket.metodepengadaan.uraimetodepengadaan, res.data.paket.metodepengadaan.metodepengadaan_code, true, true);
                        $('select#ubah_metodepengadaan').append(option_metodepengadaan).trigger('change');

                        if (res.data.paket.metodepengadaan.metodepengadaan_code.split('|')[0] == 'SWA') {
                            $('div.ubah_hideifswakelola').hide()
                        } else {
                            if (1 == res.data.paket.pekerjaan.status_pradipa) {
                                $('input#ubah_pradipa_check').prop('checked', true)
                            } else {
                                $('input#ubah_pradipa_check').prop('checked', false)
                            }

                            if (1 == res.data.paket.pekerjaan.status_pdn) {
                                $('input#ubah_pdn_check').prop('checked', true)
                                $('.ubah_hidenilaipdn').show()
                                
                                $('#ubah_nilai_pdn').val(0).attr('disabled', false)
                                $("#ubah_nilai_pdn").ionRangeSlider({
                                    skin: "flat",
                                    min: 0,
                                    max: 100,
                                    from: res.data.paket.pekerjaan.nilai_pdn,
                                    step: 0.01
                                })
                            } else {
                                $('input#ubah_pdn_check').prop('checked', false)
                                $('.ubah_hidenilaipdn').hide()
                                $("#ubah_nilai_pdn").ionRangeSlider({
                                    skin: "flat",
                                    min: 0,
                                    max: 100,
                                    from: 0,
                                    step: 0.01
                                })
                            }

                            if (1 == res.data.paket.pekerjaan.status_ukm) {
                                $('input#ubah_ukm_check').prop('checked', true)
                            } else {
                                $('input#ubah_ukm_check').prop('checked', false)
                            }

                            $('div.ubah_hideifswakelola').show()
                        }

                        // Sumber Dana
                        $('select#ubah_sumberdana').select2({
                            placeholder: 'Pilih Sumber Dana',
                            allowClear: true,
                            dropdownParent: $('div#content_ubahPaketPekerjaan'),
                            ajax: {
                                url: "{{ route('pekerjaan.paket.list-sumberdana') }}",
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
                                                id: item.kodesumberdana + '|' + item.uraisumberdana,
                                                text: item.uraisumberdana
                                            };
                                        })
                                    };
                                },
                                cache: true
                            }
                        });

                        var option_sumberdana = new Option(res.data.paket.sumberdana.uraisumberdana, res.data.paket.sumberdana.sumberdana_code, true, true);
                        $('select#ubah_sumberdana').append(option_sumberdana).trigger('change');

                        if (1 == res.data.paket.pekerjaan.status_dak) {
                            $('input#ubah_dak_check').prop('checked', true)
                        } else {
                            $('input#ubah_dak_check').prop('checked', false)
                        }

                        if (1 == res.data.paket.pekerjaan.status_proyekstrategis) {
                            $('input#ubah_proyekstrategis_check').prop('checked', true)
                        } else {
                            $('input#ubah_proyekstrategis_check').prop('checked', false)
                        }
                        
                        // Tanggal Kebutuhan, Pekerjaan, dan Pemilihan
                        $('input#ubah_tanggalkebutuhan').daterangepicker({
                            autoApply: true,
                            parentEl: 'div#modal_form_addpaket',
                            locale: {
                                format: 'DD/MM/YYYY'
                            }
                        }).val(res.data.paket.tanggalkebutuhan.tanggalkebutuhan_str)

                        $('input#ubah_tanggalpekerjaan').daterangepicker({
                            autoApply: true,
                            parentEl: 'div#modal_form_addpaket',
                            locale: {
                                format: 'DD/MM/YYYY'
                            }
                        }).val(res.data.paket.tanggalpekerjaan.tanggalpekerjaan_str)

                        $('input#ubah_tanggalpemilihan').daterangepicker({
                            autoApply: true,
                            parentEl: 'div#modal_form_addpaket',
                            locale: {
                                format: 'DD/MM/YYYY'
                            }
                        }).val(res.data.paket.tanggalpemilihan.tanggalpemilihan_str)

                        $('input#ubah_pdn_check').change(function(){

                            if($(this).is(':checked')){
                                $('div.ubah_hidenilaipdn').show()
                                $('#ubah_nilai_pdn').val(0).attr('disabled', false)
                                $("#ubah_nilai_pdn").ionRangeSlider({
                                    skin: "flat",
                                    min: 0,
                                    max: 100,
                                    from: 0,
                                    step: 0.01
                                });

                            } else {
                                $('div.ubah_hidenilaipdn').hide()
                                $("#ubah_nilai_pdn").ionRangeSlider({
                                    skin: "flat",
                                    min: 0,
                                    max: 100,
                                    from: 0,
                                    step: 0.01
                                })
                            }
                        })

                        // ===== PROVINSI =====
                        // Hancurkan instance select2 sebelumnya jika ada
                        if ($('#ubah_provinsi').hasClass("select2-hidden-accessible")) {
                            $('#ubah_provinsi').select2('destroy');
                        }
                        
                        $('#ubah_provinsi').select2({
                            ajax: {
                                url: "{{ route('pekerjaan.paket.list-provinsi') }}",
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        q: params.term || '',
                                        edit: ''
                                    };
                                },
                                processResults: function (data) {
                                    return {
                                        results: $.map(data.data, function (item) {
                                            return {
                                                id: item.kodeprov + '-' + item.uraiprov,
                                                text: item.kodeprov + ' - ' + item.uraiprov,
                                            }
                                        })
                                    };
                                },
                                cache: true
                            },
                            templateResult: function(item) {
                                if (item.loading) return item.text;
                                return item.text;
                            },
                            templateSelection: function(item) {
                                return item.text;
                            },
                            dropdownParent: $('div#content_ubahPaketPekerjaan'),
                            placeholder: 'Pilih Provinsi',
                            allowClear: true,
                        });

                        // ===== SET PROVINSI =====
                        if (res.data.paket.lokasi.prov_code) {
                            var option_prov = new Option(
                                res.data.paket.lokasi.uraiprov_str, 
                                res.data.paket.lokasi.prov_code, 
                                true, 
                                true
                            );
                            $('#ubah_provinsi').append(option_prov).trigger('change');
                        }

                        // ===== FUNCTION LOAD KABUPATEN =====
                        const loadKabkot = function(provinsiId, selectedKabkot = null) {
                            // Hancurkan instance select2 kabupaten sebelumnya
                            if ($('#ubah_kabupaten').hasClass("select2-hidden-accessible")) {
                                $('#ubah_kabupaten').select2('destroy');
                            }
                            
                            $('#ubah_kabupaten').empty().prop('disabled', false);
                            $('#ubah_kecamatan').empty().prop('disabled', true);

                            if (provinsiId) {
                                // Inisialisasi ulang select2 kabupaten dengan AJAX
                                $('#ubah_kabupaten').select2({
                                    ajax: {
                                        url: "{{ route('pekerjaan.paket.list-kabkot') }}",
                                        dataType: 'json',
                                        delay: 250,
                                        data: function(params) {
                                            return {
                                                q: params.term || '',
                                                edit: '',
                                                id_prov: provinsiId
                                            };
                                        },
                                        processResults: function (data) {
                                            return {
                                                results: $.map(data.data, function (item) {
                                                    return {
                                                        id: item.kodekabkot + '-' + item.uraikabkot,
                                                        text: item.kodekabkot + ' - ' + item.uraikabkot,
                                                    }
                                                })
                                            };
                                        },
                                        cache: true
                                    },
                                    dropdownParent: $('div#content_ubahPaketPekerjaan'),
                                    placeholder: 'Pilih Kabupaten / Kota',
                                    allowClear: true,
                                });

                                // Set kabupaten yang sudah dipilih jika ada
                                if (selectedKabkot) {
                                    var option_kabkot = new Option(
                                        selectedKabkot.text, 
                                        selectedKabkot.id, 
                                        true, 
                                        true
                                    );
                                    $('#ubah_kabupaten').append(option_kabkot).trigger('change');
                                }
                            } else {
                                $('#ubah_kabupaten').prop('disabled', true);
                            }
                        };

                        // ===== FUNCTION LOAD KECAMATAN =====
                        const loadKecamatan = function(provinsiId, kabupatenId, selectedKec = null) {
                            // Hancurkan instance select2 kecamatan sebelumnya
                            if ($('#ubah_kecamatan').hasClass("select2-hidden-accessible")) {
                                $('#ubah_kecamatan').select2('destroy');
                            }
                            
                            $('#ubah_kecamatan').empty();

                            if (kabupatenId) {
                                $('#ubah_kecamatan').prop('disabled', false);

                                // Inisialisasi ulang select2 kecamatan dengan AJAX
                                $('#ubah_kecamatan').select2({
                                    ajax: {
                                        url: "{{ route('pekerjaan.paket.list-kec') }}",
                                        dataType: 'json',
                                        delay: 250,
                                        data: function(params) {
                                            return {
                                                q: params.term || '',
                                                edit: '',
                                                id_prov: $('#ubah_provinsi').val() ? $('#ubah_provinsi').val().split('-')[0] : null,
                                                id_kabkot: $('#ubah_kabupaten').val() ? $('#ubah_kabupaten').val().split('-')[0] : null
                                            };
                                        },
                                        processResults: function (data) {
                                            return {
                                                results: $.map(data.data, function (item) {
                                                    return {
                                                        id: item.kodekec + '-' + item.uraikec,
                                                        text: item.kodekec + ' - ' + item.uraikec,
                                                    }
                                                })
                                            };
                                        },
                                        cache: true
                                    },
                                    dropdownParent: $('div#content_ubahPaketPekerjaan'),
                                    placeholder: 'Pilih Kecamatan',
                                    allowClear: true,
                                    minimumInputLength: 0,
                                });

                                // Set kecamatan yang sudah dipilih jika ada
                                if (selectedKec) {
                                    setTimeout(function() {
                                        var option_kec = new Option(
                                            selectedKec.text, 
                                            selectedKec.id, 
                                            true, 
                                            true
                                        );
                                        $('#ubah_kecamatan').append(option_kec).trigger('change');
                                    }, 300);
                                }
                            } else {
                                $('#ubah_kecamatan').prop('disabled', true);
                            }
                        };

                        // ===== SET KABUPATEN DAN KECAMATAN AWAL =====
                        if (res.data.paket.lokasi.prov_code) {
                            let provId = res.data.paket.lokasi.prov_code.split('-')[0];
                            
                            // Siapkan data kabupaten yang sudah dipilih
                            let selectedKabkot = null;
                            if (res.data.paket.lokasi.kabkot_code) {
                                selectedKabkot = {
                                    id: res.data.paket.lokasi.kabkot_code,
                                    text: res.data.paket.lokasi.uraikabkot_str
                                };
                            }
                            
                            // Load kabupaten dengan data yang sudah dipilih
                            loadKabkot(provId, selectedKabkot);
                            
                            // Load kecamatan jika kabupaten ada
                            if (res.data.paket.lokasi.kabkot_code) {
                                let kabId = res.data.paket.lokasi.kabkot_code.split('-')[0];
                                
                                // Siapkan data kecamatan yang sudah dipilih
                                let selectedKec = null;
                                if (res.data.paket.lokasi.kecamatan_code) {
                                    selectedKec = {
                                        id: res.data.paket.lokasi.kecamatan_code,
                                        text: res.data.paket.lokasi.uraikec_str
                                    };
                                }
                                
                                // Load kecamatan dengan data yang sudah dipilih
                                setTimeout(function() {
                                    loadKecamatan(provId, kabId, selectedKec);
                                }, 300);
                            }
                        }

                        // ===== EVENT CHANGE PROVINSI =====
                        $('#ubah_provinsi').off('change').on('change', function() {
                            let provinsiId = $(this).val() ? $(this).val().split('-')[0] : null;
                            loadKabkot(provinsiId);
                        });

                        // ===== EVENT CHANGE KABUPATEN =====
                        $('#ubah_kabupaten').off('change').on('change', function() {
                            let provinsiId = $('#ubah_provinsi').val() ? $('#ubah_provinsi').val().split('-')[0] : null;
                            let kabupatenId = $(this).val() ? $(this).val().split('-')[0] : null;
                            
                            if (kabupatenId) {
                                loadKecamatan(provinsiId, kabupatenId);
                            } else {
                                $('#ubah_kecamatan').empty().prop('disabled', true);
                            }
                        });

                        // ===== PPK =====
                        $('select#ubah_paket_ppk').select2({
                            placeholder: 'Pilih Pejabat Pembuat Komitmen',
                            allowClear: true,
                            dropdownParent: $('div#content_ubahPaketPekerjaan'),
                            ajax: {
                                url: "{{ route('pekerjaan.paket.list-ppk') }}",
                                data: function (params) {
                                    return {
                                        q: params.term || '',
                                        edit: ''
                                    };
                                },
                                dataType: 'json',
                                delay: 250,
                                processResults: function (data) {
                                    let grouped = {};

                                    // Kelompokkan berdasarkan uraiskpd
                                    data.data.forEach(function (item) {
                                        if (!grouped[item.uraiskpd]) {
                                            grouped[item.uraiskpd] = [];
                                        }
                                        grouped[item.uraiskpd].push({
                                            id: item.id,
                                            text: item.nama
                                        });
                                    });

                                    // Format agar sesuai dengan optgroup
                                    let results = Object.keys(grouped).map(function (uraiskpd) {
                                        return {
                                            text: uraiskpd,
                                            children: grouped[uraiskpd]
                                        };
                                    });

                                    return { results: results };
                                },
                                cache: true
                            }
                        });

                        if (res.data.paket.pekerjaan.ppk_id) {
                            let option_ppk = new Option(res.data.paket.pekerjaan.ppk_text, res.data.paket.pekerjaan.ppk_id, true, true);
                            $('#ubah_paket_ppk').append(option_ppk).trigger('change');
                        } else {
                            $('#ubah_paket_ppk').val(null).trigger('change');
                        }

                        // ===== PPTK =====
                        $('select#ubah_paket_pptk').select2({
                            placeholder: 'Pilih Pejabat Pelaksana Teknis Kegiatan',
                            allowClear: true,
                            dropdownParent: $('div#content_ubahPaketPekerjaan'),
                            ajax: {
                                url: "{{ route('pekerjaan.paket.list-pptk') }}",
                                data: function (params) {
                                    return {
                                        q: params.term || '',
                                        edit: ''
                                    };
                                },
                                dataType: 'json',
                                delay: 250,
                                processResults: function (data) {
                                    let grouped = {};

                                    // Kelompokkan berdasarkan uraiskpd
                                    data.data.forEach(function (item) {
                                        if (!grouped[item.uraiskpd]) {
                                            grouped[item.uraiskpd] = [];
                                        }
                                        grouped[item.uraiskpd].push({
                                            id: item.id,
                                            text: item.nama
                                        });
                                    });

                                    // Format agar sesuai dengan optgroup
                                    let results = Object.keys(grouped).map(function (uraiskpd) {
                                        return {
                                            text: uraiskpd,
                                            children: grouped[uraiskpd]
                                        };
                                    });

                                    return { results: results };
                                },
                                cache: true
                            }
                        });

                        if (res.data.paket.pekerjaan.pptk_id) {
                            let option_pptk = new Option(res.data.paket.pekerjaan.pptk_text, res.data.paket.pekerjaan.pptk_id, true, true);
                            $('#ubah_paket_pptk').append(option_pptk).trigger('change');
                        } else {
                            $('#ubah_paket_pptk').val(null).trigger('change');
                        }

                        // Tagging
                        $('select#ubah_tag').select2({
                            placeholder: 'Pilih Tag',
                            allowClear: true,
                            dropdownParent: $('div#content_ubahPaketPekerjaan'),
                            multiple: true,
                            ajax: {
                                url: "{{ route('pekerjaan.paket.list-tag') }}",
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
                                                        id: child.id + '|' + child.text,
                                                        text: child.text
                                                    };
                                                })
                                            };
                                        })
                                    };
                                },
                                cache: true
                            }
                        }).val(null).trigger('change');

                        $.each(res.data.paket.pekerjaan.taggings, function(key, value){
                            var option_tag = new Option(value.uraian, value.id + '|' + value.uraian , true, true);
                            $('select#ubah_tag').append(option_tag).trigger('change');
                        })

                        $('div#ubahPaketPekerjaanModal').on('show.bs.modal', function(){

                            $('div#ubahPaketPekerjaanModal').off('hidden.bs.modal')

                            if ($('body').hasClass('modal-open')){
                                $('div#ubahPaketPekerjaanModal').on('hidden.bs.modal', function(){
                                    $('body').addClass('modal-open')
                                })
                            }
                        }).modal('show')

                        form.off('xform-success').on('xform-success', function(){
                            table_daftar_sirup.ajax.reload(null, false)
                            $('div#ubahPaketPekerjaanModal').modal('hide')
                        })
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal memuat data',
                            text: res.message || 'Silakan coba lagi.',
                            timer: 3000,
                        });

                        $('#ubahPaketPekerjaanModal').modal('hide');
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
                        timer: 3000,
                    });

                    $('#ubahPaketPekerjaanModal').modal('hide');
                    Pace.stop();
                }
            });
        }

        ubah_load_rekening = function(kodeskpd, kodeprogram, kodekegiatan, kodesubkegiatan, kodepekerjaan){
            Pace.start()
            $.ajax({
                url : "{{ route('pekerjaan.paket.list-rekening') }}",
                data : {
                    kodeskpd : kodeskpd,
                    kodebidang: kodeprogram.substring(0,4),
                    kodeprogram : kodeprogram,
                    kodekegiatan : kodekegiatan,
                    kodesubkegiatan : kodesubkegiatan,
                    kodepekerjaan : kodepekerjaan
                },
                success: function(res){
                    res = res.data;

                    let ubah_rekening_tr = ''
                    $.each(res, function(_, item) {

                        let
                            koderekening_id = item.kode.replace(/\./g, '_'),
                            jumlah = money(item.pagu),
                            sisa = money(item.sisa),
                            dipakai = money(item.pagu_paket),
                            dipakai_paket_lain = money(item.pagu_paket_lain)

                        ubah_rekening_tr += '<tr>'
                        ubah_rekening_tr += '    <td width="35%">'
                        ubah_rekening_tr += '        <div class="checkbox">'
                        ubah_rekening_tr += '            <div class="form-check">'
                        ubah_rekening_tr += '                <input'
                        ubah_rekening_tr += '                    type="checkbox"'
                        ubah_rekening_tr += '                    name="rekening_check' + koderekening_id + '"'
                        ubah_rekening_tr += '                    id="ubah_rekening_check' + koderekening_id + '"'
                        ubah_rekening_tr += '                    class="form-check-input ubah_rekening_check"'
                        ubah_rekening_tr += '                    koderekening="' + item.kode + '"'
                        ubah_rekening_tr += '                    ubah_rekening_id="ubah_rekening' + koderekening_id + '"'
                        if (1 == item.dipakai) {
                            ubah_rekening_tr += ' checked>'
                        } else {
                            ubah_rekening_tr += '>'
                        }
                        ubah_rekening_tr += '                <label for="ubah_rekening_check' + koderekening_id + '" class="form-check-label ms-3">'
                        ubah_rekening_tr +=                      item.kode + ' - ' + item.urai
                        ubah_rekening_tr += '                </label>'
                        ubah_rekening_tr += '            </div>'
                        ubah_rekening_tr += '        </div>'
                        ubah_rekening_tr += '    </td>'
                        ubah_rekening_tr += '    <td class="text-end" width="15%">' + jumlah + '</td>'
                        ubah_rekening_tr += '    <td class="text-end" width="15%">' + dipakai_paket_lain + '</td>'

                        ubah_rekening_tr += '    <td class="text-end" width="15%">'
                        ubah_rekening_tr += '        <label'
                        ubah_rekening_tr += '            class="cursor-pointer ubah_sisa_rekening"'
                        ubah_rekening_tr += '            for="ubah_rekening_check' + koderekening_id + '">'
                        ubah_rekening_tr +=              sisa
                        ubah_rekening_tr += '        </label>'
                        ubah_rekening_tr += '    </td>'

                        ubah_rekening_tr += '    <td width="20%">'
                        ubah_rekening_tr += '        <input'
                        ubah_rekening_tr += '            type="text"'
                        ubah_rekening_tr += '            name="rekening[' + item.kode + ']"'
                        ubah_rekening_tr += '            id="ubah_rekening' + koderekening_id + '"'
                        ubah_rekening_tr += '            value="'+ dipakai +'" max="' + (parseFloat(item.sisa) + parseFloat(item.pagu_paket)) + '"'
                        ubah_rekening_tr += '            class="form-control ubah_rekening text-end">'
                        ubah_rekening_tr += '    </td>'
                        ubah_rekening_tr += '</tr>'
                    })

                    if ('' !== ubah_rekening_tr) {
                        $('tbody', 'table#ubah_rekening').html(ubah_rekening_tr)
                    }

                    $('button#ubah_trigger_rekening').click(function(){
                        $('div#ubahrekeningpaketModal').modal('show')
                    })

                    $('div#modal_form_addrekeningpaket').on('show.bs.modal', function(){

                        $('div#modal_form_addrekeningpaket').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){
                            $('div#modal_form_addrekeningpaket').on('hidden.bs.modal', function(){
                                $('body').addClass('modal-open')
                            })
                        }
                    })

                    const
                        refresh_rekening_and_pagu_format = function(){

                            let pagu = money_obj(0)

                            $('input.ubah_rekening').each( function(){
                                let
                                    ubah_rekening = $(this),
                                    money = money_obj(0),
                                    input = ubah_rekening.val(),
                                    max_input = ubah_rekening.attr('max')

                                if (input && max_input > 0) {
                                    let dec_input = decimal_format(input)
                                    if (parseFloat(dec_input) <= parseFloat(max_input)) {
                                        money = money_obj(dec_input)
                                    } else {
                                        money = money_obj(max_input)
                                    }
                                }

                                ubah_rekening.val(money.format())
                                pagu = pagu.add(money)
                            })

                            $('input#ubah_viewrekening').val(pagu.format())
                        },
                        refresh_rekening_check = function(){
                            let checkeds = []

                            $('input.ubah_rekening_check').each(function(){

                                let
                                    ubah_rekening_check = $(this),
                                    ubah_rekening = $('input#' + ubah_rekening_check.attr('ubah_rekening_id'))

                                if (ubah_rekening_check.is(':checked')) {

                                    ubah_rekening.attr('disabled', false)

                                } else {

                                    ubah_rekening.val('').attr('disabled', true)
                                }

                                checkeds.push(ubah_rekening_check.is(':checked'))
                            })

                            if (-1 == $.inArray(false, checkeds)) {

                                if (!$('input#ubah_all_rekening_check').is(':checked')) {

                                    $('input#ubah_all_rekening_check').prop({checked: true})
                                }
                            } else {

                                if ($('input#ubah_all_rekening_check').is(':checked')) {

                                    $('input#ubah_all_rekening_check').prop({checked: false})
                                }
                            }

                            refresh_rekening_and_pagu_format()
                        }

                    $('input#ubah_all_rekening_check').change(function(){
                        const ubah_all_rekening_check = $(this)

                        $('input.ubah_rekening_check').each(function(){

                            let
                                ubah_rekening_check = $(this),
                                ubah_rekening = $('input#' + ubah_rekening_check.attr('ubah_rekening_id'))

                            if (ubah_all_rekening_check.is(':checked') && !ubah_rekening_check.is(':checked')) {

                                ubah_rekening_check.prop({checked: true})
                                ubah_rekening.attr('disabled', false).val('')

                            } else if (!ubah_all_rekening_check.is(':checked') && ubah_rekening_check.is(':checked')) {

                                ubah_rekening_check.prop({checked: false})
                                ubah_rekening.val('').attr('disabled', true)
                            }
                        })

                        refresh_rekening_and_pagu_format()
                    })


                    $('input.ubah_rekening').on('blur', refresh_rekening_and_pagu_format)
                    $('input.ubah_rekening_check').change(function(){
                        refresh_rekening_check()
                        $('input#' + $(this).attr('ubah_rekening_id')).select()
                    })

                    refresh_rekening_check()

                    $('[data-toggle="tooltip"]').tooltip()

                    Pace.stop()
                }
            })
        }

        unlink = function(data, element){
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Ingin melepaskan paket ini?" ,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, lepaskan'
            }).then((result) => {
                if (result.isConfirmed) {
                        
                    $.ajax({
                        url: "{{ route('pekerjaan.sirup.unlink') }}",
                        data: {
                            kodeskpd: data.kodeskpd,
                            kodepekerjaan: data.kodepekerjaan
                        },
                        type: 'POST',
                        beforeSend: function(){
                            element.html('<i class="fa fa-spin fa-spinner"></i>').attr('disabled', true)
                        },
                        success: function(result){
                            if(result.status == 'success'){
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: result.message,
                                    timer: 3000,
                                });

                                table_daftar_sirup.ajax.reload(null, false);
                            } else if(result.status == 'error'){
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: result.message,
                                    timer: 3000,
                                });
                            }
                        },
                        error: function(err){
                            element.html("<i class='fa fa-plus'></i").attr('disabled', false);
                            
                            let errorMessage = err.statusText;
                            if(err.responseJSON){
                                errorMessage += ' | ' + err.responseJSON.message;
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: errorMessage,
                                timer: 3000,
                            });
                        }

                    })
                }
            })
        }

        pilih_paket = function(data){
            if (undefined !== table_pilih_paket) {
                table_pilih_paket.destroy()
                table_pilih_paket.clear().draw();
            }

            table_pilih_paket = $('table#table_pilih_paket').DataTable({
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
                    url: "{{ route('pekerjaan.sirup.pilih-paket') }}",
                    data: {
                        kodepekerjaan: data.kodepekerjaan
                    }
                },
                drawCallback: function(settings){
                    // select_paket
                    $('table#table_pilih_paket tr').on('click', '#select_paket', function(e){
                        e.preventDefault();
                        let data = table_pilih_paket.row($(this).parents('tr')).data()
                        select_paket(data, $(this))
                    });
                },
                rowGroup: {
                    dataSrc: ['uraiskpd_str', 'uraisubkegiatan_str']
                },
                columns: [
                    { 
                        width: "10%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.action
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side text-center',
                        data: "id_rup"
                    },
                    { 
                        width: "60%",
                        class: 'fixed-side',
                        data: "uraipaket"
                    },
                    { 
                        width: "20%",
                        class: 'fixed-side text-end',
                        data: "sirup_pagu",
                        render: function(data, type, row){
                            return money(data)
                        }
                    },
                ]
            });
            table_pilih_paket.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        select_paket = function(data, element){
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Ingin menghubungkan paket ini ke sirup?" ,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hubungkan'
            }).then((result) => {
                if (result.isConfirmed) {
                        
                    $.ajax({
                        url: "{{ route('pekerjaan.sirup.select-paket-exec') }}",
                        data: {
                            kode_rup: data.id_rup,
                            kodepekerjaan: data.kodepekerjaan
                        },
                        type: 'POST',
                        beforeSend: function(){
                            element.html('<i class="fa fa-spin fa-spinner"></i>').attr('disabled', true)
                        },
                        success: function(result){
                            if(result.status == 'success'){
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: result.message,
                                    timer: 3000
                                });

                                $('#pilihPaketModal').modal('hide')

                                table_daftar_sirup.ajax.reload(null, false);
                            } else if(result.status == 'error'){
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: result.message,
                                    timer: 3000
                                });
                            }
                        },
                        error: function(err){
                            element.html("<i class='fa fa-plus'></i").attr('disabled', false);
                            
                            let errorMessage = err.statusText;
                            if(err.responseJSON){
                                errorMessage += ' | ' + err.responseJSON.message;
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: errorMessage,
                                timer: 3000
                            });
                        }

                    })
                }
            })
        }

        hapus = function(data, url, element) {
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
                            table_daftar_sirup.ajax.reload(null, false);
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

        tautkan_pd = function(adata){
            if (undefined !== table_pilih_pd) {
                table_pilih_pd.destroy()
                table_pilih_pd.clear().draw();
            }

            table_pilih_pd = $('table#table_pilih_pd').DataTable({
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
                    url: "{{ route('pekerjaan.sirup.pilih-sub-pd') }}",
                    data: {
                        kodeskpd: adata.kodeskpd,
                        kodesubkegiatan: adata.kodesubkegiatan
                    }
                },
                drawCallback: function(settings){
                    // select_paket
                    $('table#table_pilih_pd tr').on('click', '#select_sub_pd', function(e){
                        e.preventDefault();
                        let data = table_pilih_pd.row($(this).parents('tr')).data()
                        select_sub_pd(data, adata.id_rup, $(this))
                    });
                },
                columns: [
                    { 
                        width: "10%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.action
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side',
                        data: "kodeskpd"
                    },
                    { 
                        width: "80%",
                        class: 'fixed-side',
                        data: "uraiskpd"
                    }
                ]
            });
            table_pilih_pd.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        select_sub_pd = function(data, kode_rup, element){
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Ingin menambahkan paket ini ke simpok?" ,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, tambahkan'
            }).then((result) => {
                if (result.isConfirmed) {
                        
                    $.ajax({
                        url: "{{ route('pekerjaan.sirup.insert-to-simpok') }}",
                        data: {
                            kodeskpd: data.kodeskpd,
                            kode_rup: kode_rup
                        },
                        type: 'POST',
                        beforeSend: function(){
                            element.html('<i class="fa fa-spin fa-spinner"></i>').attr('disabled', true)
                        },
                        success: function(result){
                            if(result.status == 'success'){
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: result.message,
                                    timer: 3000,
                                });

                                ubah_paket_pekerjaan(result.url_detail, result.url_update)

                            } else if(result.status == 'error'){
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: result.message,
                                    timer: 3000,
                                });
                            }

                            $('#pilihPdModal').modal('hide')
                            table_daftar_sirup.ajax.reload(null, false);
                        },
                        error: function(err){
                            element.html("<i class='fa fa-plus'></i").attr('disabled', false);
                            
                            let errorMessage = err.statusText;
                            if(err.responseJSON){
                                errorMessage += ' | ' + err.responseJSON.message;
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: errorMessage,
                                timer: 3000,
                            });
                        }

                    })
                }
            })
        }

        seleraskan = function(data, element){
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Ingin menyelaraskan paket ini?" ,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, selaraskan'
            }).then((result) => {
                if (result.isConfirmed) {
                        
                    $.ajax({
                        url: "{{ route('pekerjaan.sirup.insert-to-simpok') }}",
                        data: {
                            kodeskpd: '',
                            kode_rup: data.id_rup
                        },
                        type: 'POST',
                        beforeSend: function(){
                            element.html('<i class="fa fa-spin fa-spinner"></i>').attr('disabled', true)
                        },
                        success: function(result){
                            if(result.status == 'success'){
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: result.message,
                                    timer: 3000,
                                });

                                table_daftar_sirup.ajax.reload(null, false);
                            } else if(result.status == 'error'){
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: result.message,
                                    timer: 3000,
                                });
                            }
                        },
                        error: function(err){
                            element.html("<i class='fa fa-plus'></i").attr('disabled', false);
                            
                            let errorMessage = err.statusText;
                            if(err.responseJSON){
                                errorMessage += ' | ' + err.responseJSON.message;
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: errorMessage,
                                timer: 3000,
                            });
                        }

                    })
                }
            })
        }
    </script>
@endsection


