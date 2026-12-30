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
                                    <h5 class="card-title">Pencatatan Non Tender</h5>
									<p class="card-title-desc">Data Pencatatan Non Tender</p>
                                </div>
                            </div>
						</div>

                        <div class="col-md-12 mb-4">
                            <div class="accordion" id="accordionPanelsStayOpenFilter">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                                        <i class="fas fa-filter"></i> Filter Data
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
                                                    <label for="fil_status">Status Paket</label>
                                                    <select class="form-control form-select" id="fil_status" name="fil_status" style="width: 100%; height:36px;">
                                                        <option value=""></option>
                                                        <option value="Paket Selesai">Paket Selesai</option>
                                                        <option value="Paket Dibatalkan">Paket Dibatalkan</option>
                                                    </select>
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
                                    <table class="table table-bordered display" width="100%" id="table_pencatatan_non_tender">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold text-center">No</th>
                                                <th class="align-middle fw-bold text-center">Tahun Anggaran</th>
                                                <th class="align-middle fw-bold">Kode Paket</th>
                                                <th class="align-middle fw-bold text-center">Nama Paket</th>
                                                <th class="align-middle fw-bold text-center">Pagu (Rp)</th>
                                                <th class="align-middle fw-bold text-center">Perangkat Daerah</th>
                                                <th class="align-middle fw-bold text-center">Sumber Dana</th>
                                                <th class="align-middle fw-bold text-center">Status</th>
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

@include('tools.pencatatan_non_tender.detail_pencatatan_non_tender')

@endsection 

@section('scripts')
    
    <script>
        let table_pencatatan_non_tender;

        $(function(){
            fil_perangkat_daerah()
            loadData()

            $('#fil_status').select2({
                placeholder: 'Semua Status',
                allowClear: true
            }).on('change', function(){
                if (undefined !== table_pencatatan_non_tender) table_pencatatan_non_tender.ajax.reload(null, false);
            });
        }) 

        fil_perangkat_daerah = function() {
            $('select#fil_skpd').select2({
                placeholder: 'Pilih Perangkat Daerah',
                allowClear: true,
                ajax: {
                    url: "{{ route('tools.integrasi.pencatatan-non-tender.skpd') }}",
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
                table_pencatatan_non_tender.ajax.reload(null, false);
            }).off('select2:unselect').on('select2:unselect', function() {
                table_pencatatan_non_tender.ajax.reload(null, false);
            }).val(null).trigger('change');
        };

        loadData = function(){
            if (undefined !== table_pencatatan_non_tender) {
                table_pencatatan_non_tender.destroy()
                table_pencatatan_non_tender.clear().draw();
            }

            table_pencatatan_non_tender = $('table#table_pencatatan_non_tender').DataTable({
                responsive: true,
                searching: true,
                ordering: false,
                autoWidth: false,
                processing: true,
                serverSide: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500,  -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ], 
                pageLength: 25,
                ajax: {
                    url: "{{ route('tools.integrasi.pencatatan-non-tender.data') }}",
                    data: function(data){
                        data.kodeskpd = $('select#fil_skpd').val()
                        data.status_paket = $('#fil_status').val()
                    }
                },
                drawCallback: function(settings){
                    $('table#table_pencatatan_non_tender tr').on('click', '#detail_pencatatan_non_tender_trigger', function(e){
                        e.preventDefault();

                        let data = table_pencatatan_non_tender.row($(this).parents('tr')).data()

                        detail(data)
                    });
                },
                rowGroup: {
                    dataSrc: ['nama_satker'],
                },
                columns: [
                    { 
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.nomor
                        }
                    },
                    { 
                        width: "5%",
                        class: 'fixed-side text-center',
                        data: "tahun_anggaran"
                    },
                    { 
                        data: "kd_pct",
                        width: "10%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return `<span>${data}</span><br>
                                    <span class="badge bg-info">KD RUP : ${row.kd_rup_str}</span><br>
                                    <span class="badge bg-success"><i class="ti-link"></i> KD SEIMBANG : ${row.kodepekerjaan ? row.kodepekerjaan : '-'}</span><br>`
                        }
                    },
                    { 
                        data: "nama_paket",
                        width: "25%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            res = ``

                            res += `<span><a href="javascript:void(0)" id="detail_pencatatan_non_tender_trigger">${data}</a></span><br>
                                    <span class="badge bg-primary">${row.kategori_pengadaan}</span>
                                    <span class="badge bg-success">${row.mtd_pemilihan}</span>`

                            return res
                        }
                    },
                    { 
                        data: "pagu",
                        width: "15%",
                        className: 'fixed-side text-right',
                        render: function(data, type, row){
                            return money(data)
                        }
                    },
                    { 
                        data: 'nama_satker',
                        width: "15%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return data
                        }
                    },
                    { 
                        data: "sumber_dana",
                        width: "10%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return data
                        }
                    },
                    { 
                        data: "sumber_dana",
                        width: "15%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.status_paket
                        }
                    }
                ]
            });
            table_pencatatan_non_tender.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        detail = function(data){
            $.ajax({
                url: "{{ route('tools.integrasi.pencatatan-non-tender.detail') }}",
                data: {
                    kd_paket: data.kd_pct
                },
                beforeSend: function(){
                    $('#data_detail').hide()
                    $('#detailPencatatanNonTenderModal').modal('show')
                    $('#memuat_detail').show('fade')
                },
                success: function(result){
                    $('#memuat_detail').hide('fade')
                    $('#detailPencatatanNonTenderLabel').text('Detail Paket Pencatatan Non Tender')

                    result = result.data;

                    // Data Sirup
                    var table_sirup = ``;
                    if(result.sirup.length){
                        $.each(result.sirup, function(i, v){
                            table_sirup += `   <tr>
                                                    <td class="text-center">${v.kd_rup}</td>
                                                    <td class="text-left">${v.nama_paket}</td>
                                                    <td class="text-right">${money(v.pagu)}</td>
                                                </tr>`
                        })
                    }else{
                        table_sirup += `   <tr>
                                                <td class="text-center" colspan="3">Tidak ada data</td>
                                            </tr>`
                    }
                    $('#data_sirup').html(table_sirup)

                    $('#tahun_anggaran').text(result.tahun_anggaran)
                    $('#kode_paket').text(result.kd_pct)
                    $('#nama_paket').text(result.nama_paket)
                    $('#klpd').text(result.klpd)
                    $('#tanggal_pembuatan').text(result.tgl_buat_paket)
                    $('#satuan_kerja').text(result.nama_satker)
                    $('#jenis_pengadaan').text(result.kategori_pengadaan)
                    $('#metode_pengadaan').text(result.mtd_pemilihan)
                    $('#pagu').text(money(result.pagu))

                    $('#p_nama_paket').text(result.nama_paket)
                    $('#p_metode_pengadaan').text(result.mtd_pemilihan)
                    $('#p_klpd').text(result.klpd)
                    $('#p_satuan_kerja').text(result.nama_satker)
                    $('#p_pagu').text(money(result.pagu))
                    $('#p_nilai_realisasi').text(money(result.total_realisasi))
                    $('#p_nilai_umk').text(money(result.nilai_umk_pct))
                    $('#p_tanggal_paket_selesai').text(result.tgl_selesai_paket)
                    $('#p_nilai_pdn').text(money(result.nilai_pdn_pct))

                    // Data Realisasi
                    var table_realisasi = ``;
                    if(result.realisasi.length){
                        $.each(result.realisasi, function(i, v){
                            table_realisasi += `<tr>
                                                    <td class="text-center">${i+1}</td>
                                                    <td>${v.jenis_realisasi}</td>
                                                    <td>${v.no_realisasi}</td>
                                                    <td>${v.ket_realisasi}</td>
                                                    <td class="text-right">${money(v.nilai_realisasi)}</td>
                                                    <td>${v.tgl_realisasi}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="6">
                                                        <table class="table table-bordered table-sm">
                                                            <thead class="bg-light">
                                                                <tr class="text-center">
                                                                    <th>NPWP Penyedia</th>
                                                                    <th>Nama Penyedia</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>${v.npwp_penyedia ? v.npwp_penyedia : '-'}</td>
                                                                    <td>${v.nama_penyedia ? v.nama_penyedia : '-'}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>`
                        })
                    }else{
                        table_realisasi += `   <tr>
                                                <td class="text-center" colspan="6">Tidak ada data</td>
                                            </tr>`
                    }
                    
                    $('#data_realisasi').html(table_realisasi)

                    $('#data_detail').show('fade') 
                },
                error: function(err){
                    if(err.responseJSON){
                        toastr.error(err.statusText + ' | ' + err.responseJSON.message)
                    }else{
                        toastr.error(err.statusText)
                    }
                    $('#detailPencatatanNonTenderModal').modal('hide')
                }
            })
        }
    </script>

@endsection

