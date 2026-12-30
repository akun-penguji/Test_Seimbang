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
                                    <h5 class="card-title">E-Purchasing v6</h5>
									<p class="card-title-desc">Data E-Purchasing v6</p>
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
                                            <div class="col-md-4 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_skpd">Perangkat Daerah</label>
                                                    <select class="form-control" id="fil_skpd"
                                                        name="fil_skpd"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_status">Status Paket</label>
                                                    <select class="form-control form-select" id="fil_status" name="fil_status" style="width: 100%; height:36px;">
                                                        <option value=""></option>
                                                        <option value="CANCELLED">CANCELLED</option>
                                                        <option value="CANCELLED_ON_NEGOTIATION">CANCELLED_ON_NEGOTIATION</option>
                                                        <option value="CANCELLED_ON_REVIEW">CANCELLED_ON_REVIEW</option>
                                                        <option value="COMPLETED">COMPLETED</option>
                                                        <option value="ON_ADDENDUM">ON_ADDENDUM</option>
                                                        <option value="ON_NEGOTIATION">ON_NEGOTIATION</option>
                                                        <option value="ON_PROCESS">ON_PROCESS</option>
                                                        <option value="PAYMENT_OUTSIDE_SYSTEM">PAYMENT_OUTSIDE_SYSTEM</option>
                                                        <option value="WAITING_PPK_REVIEW">WAITING_PPK_REVIEW</option>
                                                        <option value="WAITING_SELLER_CONFIRMATION">WAITING_SELLER_CONFIRMATION</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_status_pengiriman">Status Pengiriman</label>
                                                    <select class="form-control form-select" id="fil_status_pengiriman" name="fil_status_pengiriman" style="width: 100%; height:36px;">
                                                        <option value=""></option>
                                                        <option value="BUYER_CONFIRMED">BUYER_CONFIRMED</option>
                                                        <option value="COMPLETED">COMPLETED</option>
                                                        <option value="DELIVERED">DELIVERED</option>
                                                        <option value="DRAFT">DRAFT</option>
                                                        <option value="PROCESSING">PROCESSING</option>
                                                        <option value="SHIPPING">SHIPPING</option>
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
                                    <table class="table table-bordered display" width="100%" id="table_epurchasingv6">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold text-center">No</th>
                                                <th class="align-middle fw-bold text-center">Kode Rup / Kode Pekerjaan</th>
                                                <th class="align-middle fw-bold">Kode Paket</th>
                                                <th class="align-middle fw-bold text-center">Nama Paket</th>
                                                <th class="align-middle fw-bold text-center">Sumber Dana</th>
                                                <th class="align-middle fw-bold text-center">Kode Penyedia</th>
                                                <th class="align-middle fw-bold text-center">Jumlah Produk</th>
                                                <th class="align-middle fw-bold text-center">Total Harga</th>
                                                <th class="align-middle fw-bold text-center">Tanggal Order</th>
                                                <th class="align-middle fw-bold text-center">Status Paket</th>
                                                <th class="align-middle fw-bold text-center">Status Pengiriman</th>
                                            </tr> 
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="11" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

@include('tools.epurchasingv6.detail_epurchasing')
@endsection

@section('scripts')
    
    <script>
        let table_epurchasingv6;

        $(function(){
            fil_perangkat_daerah()
            loadData()

            $('#fil_status, #fil_status_pengiriman').select2({
                placeholder: 'Semua Status',
                allowClear: true
            }).on('change', function(){
                if (undefined !== table_epurchasingv6) table_epurchasingv6.ajax.reload(null, false);
            });
        }) 

        fil_perangkat_daerah = function() {
            $('select#fil_skpd').select2({
                placeholder: 'Pilih Perangkat Daerah',
                allowClear: true,
                ajax: {
                    url: "{{ route('tools.integrasi.epurchasingv6.skpd') }}",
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
                table_epurchasingv6.ajax.reload(null, false);
            }).off('select2:unselect').on('select2:unselect', function() {
                table_epurchasingv6.ajax.reload(null, false);
            }).val(null).trigger('change');
        };

        loadData = function(){
            if (undefined !== table_epurchasingv6) {
                table_epurchasingv6.destroy()
                table_epurchasingv6.clear().draw();
            }

            table_epurchasingv6 = $('table#table_epurchasingv6').DataTable({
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
                    url: "{{ route('tools.integrasi.epurchasingv6.data') }}",
                    data: function(data){
                        data.kodeskpd = $('select#fil_skpd').val()
                        data.status_paket = $('#fil_status').val()
                        data.status_pengiriman = $('#fil_status_pengiriman').val()
                    }
                },
                drawCallback: function(settings){
                    $('table#table_epurchasingv6 tr').on('click', '#detail_epurchasing_trigger', function(e){
                        e.preventDefault();

                        let data = table_epurchasingv6.row($(this).parents('tr')).data()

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
                            return `<span class="badge bg-info">KD RUP : ${row.kd_rup}</span><br>
                                    <span class="badge bg-success"><i class="ti-link"></i> KD SEIMBANG : ${row.kodepekerjaan ? row.kodepekerjaan : '-'}</span><br>`
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.kd_paket
                        }
                    },
                    { 
                        data: "rup_nama_pkt",
                        width: "20%",
                        class: 'fixed-side',
                        render: function(data, type, row) {
                            let html = `
                            <span>
                                <a href="javascript:void(0)" id="detail_epurchasing_trigger">
                                ${data}
                                </a>
                            </span>
                            <br>
                            `;

                            if (row.id_rup == null) {
                            html += `
                                <span class="text-danger fw-bold">
                                Kode sirup tidak ditemukan dalam referensi data Inaproc!
                                </span>
                            `;
                            }

                            return html;
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.sumber_dana
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.kd_penyedia_ppn ?? '-'
                        }
                    },
                    { 
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.jml_produk
                        }
                    },
                    { 
                        width: "15%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return money(row.total_harga)
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return row.tgl_order
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.status_pkt
                        }
                    },
                    { 
                        width: "10%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.status_pengiriman
                        }
                    },
                ]
            });
            table_epurchasingv6.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        detail = function (data) {
            $.ajax({
                url: "{{ route('tools.integrasi.epurchasingv6.detail') }}",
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
                                                ${value.kd_paket} - ${value.rup_nama_pkt}
                                                
                                            </a>
                                        </h5>
                                    </div>
                                    <div id="collapse_d_ecat_${value.kd_paket}" class="collapse ${(key === 0) ? 'show' : ''}" data-bs-parent="#accordion_epurchasing">
                                        <div class="card-body">
                                            <table class="table table-bordered table-sm">
                                                <tr><td width="30%">Tahun Anggaran</td><td>${value.tahun_anggaran}</td></tr>
                                                <tr><td>Kode Paket</td><td>${value.kd_paket}</td></tr>
                                                <tr><td>Kode KLPD</td><td>${value.kd_klpd ?? '-'}</td></tr>
                                                <tr><td>Kode Satker</td><td>${value.kd_satker_str ?? '-'}</td></tr>
                                                <tr><td>Nama Satker</td><td>${value.nama_satker ?? '-'}</td></tr>
                                                <tr><td>Kode RUP</td><td>${value.kd_rup}</td></tr>
                                                <tr><td>Kode RUP Baru</td><td>${value.kd_rup_baru ?? '-'}</td></tr>
                                                <tr><td>Kode SEIMBANG</td><td>${value.kodepekerjaan ?? '-'}</td></tr>
                                                <tr><td>Nama Paket</td><td>${value.rup_nama_pkt}</td></tr>
                                                <tr><td>Deskripsi RUP</td><td>${value.rup_desc ?? '-'}</td></tr>
                                                <tr><td>Sumber Dana</td><td>${value.sumber_dana}</td></tr>
                                                <tr><td>MAK</td><td>${value.mak ?? '-'}</td></tr>
                                                <tr><td>Kode Penyedia</td><td>${value.kd_penyedia_ppn ?? '-'}</td></tr>
                                                <tr><td>Product ID</td><td>${value.product_id ?? '-'}</td></tr>
                                                <tr><td>Rekan ID</td><td>${value.rekan_id ?? '-'}</td></tr>
                                                <tr><td>Jumlah Jenis Produk</td><td>${value.jml_jenis_produk}</td></tr>
                                                <tr><td>Jumlah Produk</td><td>${value.jml_produk}</td></tr>
                                                <tr><td>Ongkir (Rp)</td><td>${money(value.ongkir)}</td></tr>
                                                <tr><td>Total Harga (Rp)</td><td>${money(value.total_harga)}</td></tr>
                                                <tr><td>Tanggal Order</td><td>${value.tgl_order}</td></tr>
                                                <tr><td>Status Paket</td><td>${value.status_pkt}</td></tr>
                                                <tr><td>Status Pengiriman</td><td>${value.status_pengiriman}</td></tr>
                                                <tr><td>Last Update Ref</td><td style="word-break:break-all;font-size:11px">${value.last_update_ref ?? '-'}</td></tr>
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

