@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title">Pantau Anggaran Keuangan</h5>
									<p class="card-title-desc mb-0">Data Pantau Anggaran Keuangan</p>
                                </div>

                                <div class="mt-2 mt-md-0">
                                    <div class="input-group input-group">
                                        <span class="input-group-text bg-light fw-semibold">
                                            Bulan
                                        </span>
                                        <select id="filter_bulan" class="form-select">
                                            <option value="">Semua</option>
                                            <option value="01">Januari</option>
                                            <option value="02">Februari</option>
                                            <option value="03">Maret</option>
                                            <option value="04">April</option>
                                            <option value="05">Mei</option>
                                            <option value="06">Juni</option>
                                            <option value="07">Juli</option>
                                            <option value="08">Agustus</option>
                                            <option value="09">September</option>
                                            <option value="10">Oktober</option>
                                            <option value="11">November</option>
                                            <option value="12">Desember</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_pantau_rencana_anggaran">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="3" class="align-middle fw-bold text-center">No</th>
                                                <th rowspan="3" class="align-middle fw-bold text-center">Perangkat Daerah</th>
                                                <th rowspan="3" class="align-middle fw-bold text-center">Anggaran</th>
                                                <th colspan="4" class="align-middle fw-bold text-center">Keuangan</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Fisik</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Deviasi</th>
                                            </tr>
                                            <tr>
                                                <th colspan="2" class="align-middle fw-bold text-center">Rencana</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Realisasi</th>
                                                <th rowspan="2" class="align-middle fw-bold text-center">Rencana (%)</th>
                                                <th rowspan="2" class="align-middle fw-bold text-center">Realisasi (%)</th>
                                                <th rowspan="2" class="align-middle fw-bold text-center">Keuangan (%)</th>
                                                <th rowspan="2" class="align-middle fw-bold text-center">Fisik (%)</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold text-center">Rp</th>
                                                <th class="align-middle fw-bold text-center">(%)</th>
                                                <th class="align-middle fw-bold text-center">Rp</th>
                                                <th class="align-middle fw-bold text-center">(%)</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold text-center">(1)</th>
                                                <th class="align-middle fw-bold text-center">(2)</th>
                                                <th class="align-middle fw-bold text-center">(3)</th>
                                                <th class="align-middle fw-bold text-center">(4)</th>
                                                <th class="align-middle fw-bold text-center">(5)</th>
                                                <th class="align-middle fw-bold text-center">(6)</th>
                                                <th class="align-middle fw-bold text-center">(7)</th>
                                                <th class="align-middle fw-bold text-center">(8)</th>
                                                <th class="align-middle fw-bold text-center">(9)</th>
                                                <th class="align-middle fw-bold text-center">(10)</th>
                                                <th class="align-middle fw-bold text-center">(11)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="11" class="text-center">
                                                    <i class="fa fa-spin fa-spinner"></i> Memuat
                                                </td>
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
@endsection

@section('scripts')
    <script>
        let table_pantau_rencana_anggaran;

        $(function(){
            $('#filter_bulan').select2({
                width: '150px',
                placeholder: 'Pilih Bulan',
                allowClear: true
            });

            let bulanNow = ("0" + (new Date().getMonth() + 1)).slice(-2);
            $('#filter_bulan').val(bulanNow).trigger('change.select2');

            data();

            $('#filter_bulan').on('change', function () {
                if (table_pantau_rencana_anggaran) {
                    table_pantau_rencana_anggaran.ajax.reload();
                }
            });
        });

        data = function(){
            if (typeof table_pantau_rencana_anggaran !== 'undefined') {
                table_pantau_rencana_anggaran.destroy();
                table_pantau_rencana_anggaran.clear().draw();
            }

            table_pantau_rencana_anggaran = $('table#table_pantau_rencana_anggaran').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                processing: true,
                serverSide: false,
                paging: true,
                info: true,
                ordering: true,
                order: [[5, 'desc']],
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: -1,
                ajax: {
                    url: "{{ route('pekerjaan.pantau-rencana-keuangan.data') }}",
                    data: function (d) {
                        d.koderekening = 5;
                        d.bulan        = $('#filter_bulan').val();
                    }
                },
                drawCallback: function(settings) {

                },
                columns: [
                    {
                        data: "nomor",
                        width: "4%",
                        className: "text-center align-middle fixed-side"
                    },
                    {
                        data: "uraian_skpd",
                        width: "26%",
                        className: "align-middle fixed-side"
                    },
                    {
                        data: "anggaran",
                        width: "10%",
                        className: "text-end align-middle",
                        render: function(data){
                            return money(data);
                        }
                    },
                    {
                        data: "rencana_keu",
                        width: "8%",
                        className: "text-end align-middle",
                        render: function(data){
                            return money(data);
                        }
                    },
                    {
                        data: "rencana_keu_pr",
                        width: "8%",
                        className: "text-center align-middle",
                        render: function(data){
                            return numberFormat(data,2);
                        }
                    },
                    {
                        data: "realisasi_keu",
                        width: "8%",
                        className: "text-end align-middle",
                        render: function(data){
                            return money(data);
                        }
                    },
                    {
                        data: "realisasi_keu_pr",
                        width: "8%",
                        className: "text-center align-middle",
                        render: function(data){
                            return numberFormat(data,2);
                        }
                    },
                    {
                        data: "rencana_fis",
                        width: "8%",
                        className: "text-center align-middle",
                        render: function(data){
                            return numberFormat(data,2);
                        }
                    },
                    {
                        data: "realisasi_fis",
                        width: "8%",
                        className: "text-center align-middle",
                        render: function(data){
                            return numberFormat(data,2);
                        }
                    },
                    {
                        data: "deviasi_keu",
                        width: "6%",
                        className: "text-center align-middle",
                        render: function(data){
                            return money(data);
                        }
                    },
                    {
                        data: "deviasi_fis",
                        width: "6%",
                        className: "text-center align-middle",
                        render: function(data){
                            return numberFormat(data,2);
                        }
                    },
                ]
            });

            table_pantau_rencana_anggaran.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip();
            });
        }
    </script>
@endsection
