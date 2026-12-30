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
                                    <h5 class="card-title">SPSE</h5>
									<p class="card-title-desc">Data SPSE</p>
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
                                                        <option value="berlangsung">Berlangsung</option>
                                                        <option value="selesai">Selesai</option>
                                                        <option value="gagal/batal">Gagal/Batal</option>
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
                                    <table class="table table-bordered display" width="100%" id="table_spse">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold text-center">No</th>
                                                <th class="align-middle fw-bold text-center">Kode SPSE</th>
                                                <th class="align-middle fw-bold">Nama Paket</th>
                                                <th class="align-middle fw-bold text-center">Perangkat Daerah</th>
                                                <th class="align-middle fw-bold text-center">Pagu (Rp)</th>
                                                <th class="align-middle fw-bold text-center">HPS (Rp)</th>
                                                <th class="align-middle fw-bold text-center">Nilai Kontrak (Rp)</th>
                                                <th class="align-middle fw-bold text-center">Status Paket</th>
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

@include('tools.spse.detail_spse')
@endsection

@section('scripts')
    
    <script>
        let table_spse;

        $(function(){
            fil_perangkat_daerah()
            loadData()
            

            $('#fil_status').select2({
                placeholder: 'Semua Status',
                allowClear: true
            }).on('change', function(){
                if (undefined !== table_spse) table_spse.ajax.reload(null, false);
            });
        }) 

        fil_perangkat_daerah = function() {
            $('select#fil_skpd').select2({
                placeholder: 'Pilih Perangkat Daerah',
                allowClear: true,
                ajax: {
                    url: "{{ route('tools.integrasi.spse.skpd') }}",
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
                table_spse.ajax.reload(null, false);
            }).off('select2:unselect').on('select2:unselect', function() {
                table_spse.ajax.reload(null, false);
            }).val(null).trigger('change');
        };

        loadData = function(){
            if (undefined !== table_spse) {
                table_spse.destroy()
                table_spse.clear().draw();
            }

            table_spse = $('table#table_spse').DataTable({
                responsive: true,
                searching: true,
                autoWidth: false,
                processing: true,
                serverSide: true,
                ordering: false,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500,  -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ], 
                pageLength: 25,
                ajax: {
                    url: "{{ route('tools.integrasi.spse.data') }}",
                    data: function(data){
                        data.kodeskpd = $('select#fil_skpd').val()
                        data.status_paket = $('#fil_status').val()
                    }
                },
                rowGroup: {
                    dataSrc: ['urai_satker', 'jenis_lelang_str'],
                },
                drawCallback: function(settings){
                    $('table#table_spse tr').on('click', '#detail_spse_trigger', function(e){
                        e.preventDefault();

                        let data = table_spse.row($(this).parents('tr')).data()

                        detail_spse(data)
                    });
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
                        width: "10%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            kode = ``
                            kode += `<span>${row.kd_spse}</span><br>
                                    <span class="badge bg-info"><i class="ti-link"></i> KD RUP : ${row.kd_rup_str}</span><br>`

                            kode +=`<span class="badge bg-success text-white"><i class="ti-link"></i> ID SEIMBANG : ${row.kodepekerjaan ? row.kodepekerjaan : '-'}</span> <br>`

                            return kode
                        }
                    },
                    { 
                        width: "40%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            res = ``

                            res += `<span><a href="javascript:void(0)" id="detail_spse_trigger">${row.nama_paket}</a></span><br>`
                            res += `<span>${row.jenis_pengadaan} - TA ${row.tahun_anggaran} - ${row.mtd_pemilihan} </span><br>`
                            res += `<span>Nilai Kontrak : ${row.nilai_kontrak ? money(row.nilai_kontrak) : 'Nilai Kontrak belum dibuat'}</span>`

                            return res
                        }
                    },
                    { 
                        width: "15%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.urai_satker
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return money(row.pagu || 0)
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return money(row.hps || 0)
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return money(row.nilai_kontrak || 0)
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.status_paket
                        }
                    }
                ]
            });
            table_spse.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        detail_spse = function(data){
            $.ajax({
                url: "{{ route('tools.integrasi.spse.detail-spse') }}",
                data: {
                    kode_spse: data.kd_spse,
                    tipe: data.tipe
                },
                beforeSend: function(){
                    $('#data_detail').hide()
                    $('#detailspseModal').modal('show')
                    $('#memuat_detail').show('fade')
                },
                success: function(result){
                    $('#memuat_detail').hide('fade')
                    $('#detailspseLabel').text('Detail Paket SPSE')

                    $('#tahun_anggaran').text(result.data.tahun_anggaran)
                    $('#kode_spse').text(result.data.kd_spse)
                    $('#nama_paket').text(result.data.nama_paket)
                    $('#tanggal_pembuatan').text(result.data.tgl_buat_paket)
                    $('#klpd').text('Pemerintah Daerah Kabupaten Bojonegoro')
                    
                    $('#satuan_kerja').text(result.data.urai_satker)
                    $('#jenis_pengadaan').text(result.data.jenis_pengadaan)
                    $('#metode_pengadaan').text(result.data.mtd_pemilihan + ' - ' + result.data.mtd_kualifikasi + ' - ' + result.data.mtd_evaluasi)
                    $('#pagu').text(result.data.pagu)
                    $('#hps').text(result.data.hps)
                    
                    $('#jenis_kontrak').text(result.data.kontrak_pembayaran)
                    $('#lokasi').text(result.data.lokasi_pekerjaan)
                    $('#kualifikasi_usaha').text(result.data.kualifikasi_paket)

                    if(result.data.nip_nama_ppk){
                        $('#ppk').text(result.data.nip_nama_ppk)
                    }else{
                        $('#ppk').text(result.data.nip_ppk + ' - ' + result.data.nama_ppk)
                    }
                    $('#penyedia').text(result.data.npwp_penyedia + ' - ' + result.data.nama_penyedia)

                    $('#harga_penawaran').text(result.data.nilai_penawaran)
                    $('#harga_terkoreksi').text(result.data.nilai_terkoreksi)
                    $('#harga_negosiasi').text(result.data.nilai_negosiasi)
                    $('#nilai_kontrak').text(result.data.nilai_kontrak)
                    $('#nilai_pdn').text(result.data.nilai_pdn_kontrak)

                    $('#nilai_umk').text(result.data.nilai_umk_kontrak)

                    $('#npwp_penyedia').text(result.data.npwp_penyedia ? result.data.npwp_penyedia : '-')
                    $('#nama_penyedia').text(result.data.nama_penyedia ? result.data.nama_penyedia : '-')
                    $('#alamat_penyedia').text(result.data.alamat_penyedia ? result.data.alamat_penyedia : '-')
                    $('#wakil_sah_penyedia').text(result.data.wakil_sah_penyedia ? result.data.wakil_sah_penyedia : '-')
                    $('#jabatan_wakil_penyedia').text(result.data.jabatan_wakil_penyedia ? result.data.jabatan_wakil_penyedia : '-')
                    $('#bentuk_usaha_penyedia').text(result.data.bentuk_usaha_penyedia ? result.data.bentuk_usaha_penyedia : '-')
                    $('#tipe_penyedia').text(result.data.tipe_penyedia ? result.data.tipe_penyedia : '-')
                    
                    $('#nomor_sppbj').text(result.data.no_sppbj ? result.data.no_sppbj : '-')
                    $('#tanggal_sppbj').text(result.data.tgl_sppbj ? result.data.tgl_sppbj : '-')
                    $('#kota_sppbj').text(result.data.kota_sppbj ? result.data.kota_sppbj : '-')
                    
                    $('#nomor_ekontrak').text(result.data.no_kontrak ? result.data.no_kontrak : '-')
                    $('#tanggal_ekontrak').text(result.data.tgl_kontrak ? result.data.tgl_kontrak : '-')
                    $('#kota_ekontrak').text(result.data.kota_kontrak ? result.data.kota_kontrak : '-')
                    $('#tanggal_awal_ekontrak').text(result.data.tgl_kontrak_awal ? result.data.tgl_kontrak_awal : '-')
                    $('#tanggal_akhir_ekontrak').text(result.data.tgl_kontrak_akhir ? result.data.tgl_kontrak_akhir : '-')
                    $('#nilai_pdn_ekontrak').text(result.data.nilai_pdn_kontrak ? result.data.nilai_pdn_ekontrak : '-')
                    $('#nilai_umk_ekontrak').text(result.data.nilai_umk_kontrak ? result.data.nilai_umk_ekontrak : '-')
                    $('#jenis_ekontrak').text(result.data.jenis_kontrak ? result.data.jenis_kontrak : '-')
                    
                    $('#nomor_spmk_spp').text(result.data.no_spmk_spp ? result.data.no_spmk_spp : '-')
                    $('#tanggal_spmk_spp').text(result.data.tgl_spmk_spp ? result.data.tgl_spmk_spp : '-')
                    $('#kota_spmk_spp').text(result.data.kota_spmk_spp ? result.data.kota_spmk_spp : '-')
                    $('#tanggal_mulai_pekerjaan').text(result.data.tgl_mulai_pekerjaan ? result.data.tgl_mulai_pekerjaan : '-')
                    $('#tanggal_selesai_pekerjaan').text(result.data.tgl_selesai_pekerjaan ? result.data.tgl_selesai_pekerjaan : '-')
                    $('#waktu_penyelesaian').text(result.data.waktu_penyelesaian ? result.data.waktu_penyelesaian : '-')
                    
                    $('#nomor_bap').text(result.data.no_bap ? result.data.no_bap : '-')
                    $('#tanggal_bap').text(result.data.tgl_bap ? result.data.tgl_bap : '-')
                    $('#nomor_bast').text(result.data.no_bast ? result.data.no_bast : '-')
                    $('#tanggal_bast').text(result.data.tgl_bast ? result.data.tgl_bast : '-')
                    $('#besar_pembayaran').text(result.data.besar_pembayaran ? result.data.besar_pembayaran : '-')
                    $('#cara_pembayaran').text(result.data.cara_pembayaran_kontrak ? result.data.cara_pembayaran_kontrak : '-')

                    $('#data_detail').show('fade')
                },
                error: function(err){
                    if(err.responseJSON){
                        toastr.error(err.statusText + ' | ' + err.responseJSON.message)
                    }else{
                        toastr.error(err.statusText)
                    }
                    $('#detailspseModal').modal('hide')
                }
            })
        }
    </script>

@endsection
