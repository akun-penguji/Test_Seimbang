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
                                    <h5 class="card-title">E-Purchasing v5</h5>
									<p class="card-title-desc">Data E-Purchasing v5</p>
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
                                        </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                        </div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_epurchasing">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold text-center">No</th>
                                                <th class="align-middle fw-bold text-center">Kode Paket</th>
                                                <th class="align-middle fw-bold">No Paket</th>
                                                <th class="align-middle fw-bold text-center">Nama PAket</th>
                                                <th class="align-middle fw-bold text-center">Sumber Dana</th>
                                                <th class="align-middle fw-bold text-center">Jumlah Produk</th>
                                                <th class="align-middle fw-bold text-center">Kuantitas</th>
                                                <th class="align-middle fw-bold text-center">Total Harga</th>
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

@include('tools.epurchasing.detail_epurchasing')
@endsection

@section('scripts')
    
    <script>
        let table_epurchasing;

        $(function(){
            fil_perangkat_daerah()
            loadData()
        }) 

        fil_perangkat_daerah = function() {
            $('select#fil_skpd').select2({
                placeholder: 'Pilih Perangkat Daerah',
                allowClear: true,
                ajax: {
                    url: "{{ route('tools.integrasi.epurchasing.skpd') }}",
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
                table_epurchasing.ajax.reload(null, false);
            }).off('select2:unselect').on('select2:unselect', function() {
                table_epurchasing.ajax.reload(null, false);
            }).val(null).trigger('change');
        };

        loadData = function(){
            if (undefined !== table_epurchasing) {
                table_epurchasing.destroy()
                table_epurchasing.clear().draw();
            }

            table_epurchasing = $('table#table_epurchasing').DataTable({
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
                    url: "{{ route('tools.integrasi.epurchasing.data') }}",
                    data: function(data){
                        data.kodeskpd = $('select#fil_skpd').val()
                    }
                },
                drawCallback: function(settings){
                    $('table#table_epurchasing tr').on('click', '#detail_epurchasing_trigger', function(e){
                        e.preventDefault();

                        let data = table_epurchasing.row($(this).parents('tr')).data()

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
                        render: function(data, type, row){
                            return `<span>${row.kd_paket}</span><br>
                                    <span class="badge bg-info">KD RUP : ${row.kd_rup}</span><br>
                                    <span class="badge bg-success"><i class="ti-link"></i> KD SEIMBANG : ${row.kodepekerjaan ? row.kodepekerjaan : '-'}</span><br>`
                        }
                    },
                    { 
                        width: "15%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.no_paket
                        }
                    },
                    { 
                        data: "nama_paket",
                        width: "40%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            res = ``

                            res += `<span><a href="javascript:void(0)" id="detail_epurchasing_trigger">${data}</a></span><br>`

                            return res
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.nama_sumber_dana.replaceAll(';', ', ');
                        }
                    },
                    { 
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.total_produk
                        }
                    },
                    { 
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.kuantitas
                        }
                    },
                    { 
                        width: "15%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return money(parseFloat(row.total_harga)+parseFloat(row.ongkos_kirim))
                        }
                    }
                ]
            });
            table_epurchasing.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        detail = function (data) {
            $.ajax({
                url: "{{ route('tools.integrasi.epurchasing.detail') }}",
                data: {
                    kd_paket: data.kd_paket
                },
                beforeSend: function () {
                    $('#data_detail').hide();
                    $('#detailEpurchasingModal').modal('show');
                    $('#memuat_detail').show('fade');
                },
                success: function (result) {
                    $('#memuat_detail').hide('fade');
                    $('#detailEpurchasingLabel').text('Detail Paket E-Purchasing');

                    let content = `<div id="accordion_epurchasing">`;

                    $.each(result.data, function (key, value) {
                        let data_komoditas = JSON.parse(value.data_komoditas);
                        let data_distributor = JSON.parse(value.data_distributor);
                        let data_penyedia = JSON.parse(value.data_penyedia);
                        let data_produk = JSON.parse(value.detail_produk);

                        content += `
                        <div class="row">
                            <div class="col-12" id="card_d_ecat">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary" id="label_d_ecat_${value.kd_paket}">
                                        <h5 class="m-0">
                                            <a class="custom-accordion-title d-flex align-items-center pt-2 pb-2 text-white"
                                                data-bs-toggle="collapse"
                                                href="#collapse_d_ecat_${value.kd_paket}"
                                                role="button"
                                                aria-expanded="${(key === 0) ? 'true' : 'false'}"
                                                aria-controls="collapse_d_ecat_${value.kd_paket}">
                                                ${value.kd_paket} - ${value.nama_paket}
                                                
                                            </a>
                                        </h5>
                                    </div>
                                    <div id="collapse_d_ecat_${value.kd_paket}" class="collapse ${(key === 0) ? 'show' : ''}" data-bs-parent="#accordion_epurchasing">
                                        <div class="card-body">
                                            <table class="table table-bordered table-sm">
                                                <tr><td width="30%">Tahun Anggaran</td><td>${value.tahun_anggaran}</td></tr>
                                                <tr><td>Kode Paket</td><td>${value.kd_paket}</td></tr>
                                                <tr><td>Kode RUP</td><td>${value.kd_rup}</td></tr>
                                                <tr><td>Nomor Paket</td><td>${value.no_paket}</td></tr>
                                                <tr><td>Nama Paket</td><td>${value.nama_paket}</td></tr>
                                                <tr><td>Tanggal Pembuatan</td><td>${value.tanggal_buat_paket}</td></tr>
                                                <tr><td>Satuan Kerja</td><td>${value.nama_satker}</td></tr>
                                                <tr><td>Sumber Dana</td><td>${value.nama_sumber_dana}</td></tr>

                                                <tr class="fw-bold"><td colspan="2">Data Komoditas</td></tr>
                                                <tr><td>Nama Komoditas</td><td>${data_komoditas.nama_komoditas}</td></tr>
                                                <tr><td>Jenis Katalog</td><td>${data_komoditas.jenis_katalog}</td></tr>
                                                <tr><td>Kode Instansi Katalog</td><td>${data_komoditas.kd_instansi_katalog || '-'}</td></tr>
                                                <tr><td>Nama Instansi Katalog</td><td>${data_komoditas.nama_instansi_katalog || '-'}</td></tr>

                                                <tr class="fw-bold"><td colspan="2">Data Distributor</td></tr>
                                                <tr><td>Nama Distributor</td><td>${data_distributor.nama_distributor}</td></tr>
                                                <tr><td>NPWP Distributor</td><td>${data_distributor.npwp_distributor}</td></tr>
                                                <tr><td>Alamat Distributor</td><td>${data_distributor.alamat_distributor}</td></tr>
                                                <tr><td>Nomor Telepon Distributor</td><td>${data_distributor.no_telp_distributor}</td></tr>

                                                <tr class="fw-bold"><td colspan="2">Data Penyedia</td></tr>
                                                <tr><td>Status UKM</td><td>${data_penyedia.penyedia_ukm}</td></tr>
                                                <tr><td>Nama Penyedia</td><td>${data_penyedia.nama_penyedia}</td></tr>
                                                <tr><td>NPWP Penyedia</td><td>${data_penyedia.npwp_penyedia}</td></tr>
                                                <tr><td>Alamat Penyedia</td><td>${data_penyedia.alamat_penyedia}</td></tr>
                                                <tr><td>Nomor Telepon Penyedia</td><td>${data_penyedia.no_telp_penyedia}</td></tr>

                                                <tr class="fw-bold"><td colspan="2">Data Produk</td></tr>
                                                <tr><td colspan="2">
                                                    <table class="table table-bordered table-sm">
                                                        <thead class="bg-light">
                                                            <tr class="text-center">
                                                                <th class="fw-bold">Nama Produk</th>
                                                                <th class="fw-bold">Qty</th>
                                                                <th class="fw-bold">Harga (Rp)</th>
                                                                <th class="fw-bold">Ongkir (Rp)</th>
                                                                <th class="fw-bold">Sub Total (Rp)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>`;

                        if (data_produk.length) {
                            $.each(data_produk, function (i, v) {
                                let dp = v.data_produk;
                                content += `
                                    <tr>
                                        <td><span class="fw-bold">${dp.no_produk || '-'}</span><br>${dp.nama_produk || '-'}</td>
                                        <td>${v.kuantitas} ${dp.unit_pengukuran || ''}</td>
                                        <td class="text-end">${money(v.harga_satuan)}</td>
                                        <td class="text-end">${money(v.ongkos_kirim)}</td>
                                        <td class="text-end">${money(v.total_harga)}</td>
                                    </tr>`;
                            });
                        } else {
                            content += `<tr><td class="text-center" colspan="5">Tidak ada data</td></tr>`;
                        }

                        content += `
                                                        </tbody>
                                                        <tfoot class="bg-light">
                                                            <tr class="text-center">
                                                                <th class="fw-bold">Total (Rp)</th>
                                                                <th class="fw-bold">${value.kuantitas}</th>
                                                                <th class="fw-bold">${money(value.total_harga)}</th>
                                                                <th class="text-end fw-bold">${money(value.ongkos_kirim)}</th>
                                                                <th class="text-end fw-bold">${money(parseFloat(value.ongkos_kirim) + parseFloat(value.total_harga))}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </td></tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`;
                    });

                    content += `</div>`; // closing #accordion_epurchasing

                    $('#data_detail').html(content);
                    $('#data_detail').show('fade');
                },
                error: function (err) {
                    if (err.responseJSON) {
                        toastr.error(err.statusText + ' | ' + err.responseJSON.message);
                    } else {
                        toastr.error(err.statusText);
                    }
                    $('#detailEpurchasingModal').modal('hide');
                }
            });
        }

    </script>

@endsection

