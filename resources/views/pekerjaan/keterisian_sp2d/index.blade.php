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
                                    <h5 class="card-title">Monitoring Keterisian SP2D</h5>
									<p class="card-title-desc">Data Monitoring Keterisian SP2D</p>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display table-hover" width="100%" id="table_keterisian_sp2d">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="2" class="align-middle fw-bold text-center">No</th>
                                                <th rowspan="2" class="align-middle fw-bold text-center">Perangkat Daerah</th>
                                                <th colspan="2" class="align-middle fw-bold">Belum Terhubung</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Telah Terhubung</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Keseluruhan</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold text-center">Total</th>
                                                <th class="align-middle fw-bold text-center">Jumlah (Rp)</th>
                                                <th class="align-middle fw-bold text-center">Total</th>
                                                <th class="align-middle fw-bold text-center">Jumlah (Rp)</th>
                                                <th class="align-middle fw-bold text-center">Total</th>
                                                <th class="align-middle fw-bold text-center">Jumlah (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="8" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                                            </tr>
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <tr>
                                                <th colspan="2" class="text-end fw-bold">Total:</th>
                                                <th class="text-center"></th>
                                                <th class="text-end"></th>
                                                <th class="text-center"></th>
                                                <th class="text-end"></th>
                                                <th class="text-center"></th>
                                                <th class="text-end"></th>
                                            </tr>
                                        </tfoot>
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
        let table_keterisian_sp2d;

        $(function(){
            data()
        })

        data = function(data){
            if (undefined !== table_keterisian_sp2d) {
                table_keterisian_sp2d.destroy()
                table_keterisian_sp2d.clear().draw();
            }

            table_keterisian_sp2d = $('table#table_keterisian_sp2d').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                processing: true,
                serverSide: true,
                paging: true,
                info: true,
                ordering: true,
                order: [[0, 'desc']],
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: -1,
                ajax: {
                    url: "{{ route('pekerjaan.keterisian-sp2d.data') }}"
                },
                drawCallback: function(settings) {
                    // Tambahkan Callback
                },
                columns: [
                    {
                        width: "5%",
                        class: 'title-row fixed-side text-center',
                        render: function(data, type, row){
                            return row.nomor
                        }
                    },
                    {
                        data: "uraiskpd",
                        width: "35%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "total_belum_terhubung",
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return `<span class="fw-bold text-danger">${numberFormat(data)}</span>`
                        }
                    },
                    {
                        data: "jumlah_belum_terhubung",
                        width: "15%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return `<span class="fw-bold text-danger">${money(data)}</span>`
                        }
                    },
                    {
                        data: "total_telah_terhubung",
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return `<span class="fw-bold text-success">${numberFormat(data)}</span>`
                        }
                    },
                    {
                        data: "jumlah_telah_terhubung",
                        width: "15%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return `<span class="fw-bold text-success">${money(data)}</span>`
                        }
                    },
                    {
                        data: "total",
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return `<span class="fw-bold text-info">${numberFormat(data)}</span>`
                        }
                    },
                    {
                        data: "jumlah",
                        width: "15%",
                        class: 'fixed-side text-end',
                        render: function(data, type, row){
                            return `<span class="fw-bold text-info">${money(data)}</span>`
                        }
                    }
                ],
                footerCallback: function ( row, data, start, end, display ) {
                    var api = this.api();

                    // Fungsi untuk mengubah data menjadi nilai numerik (menghapus formatting HTML dan karakter)
                    var intVal = function ( i ) {
                        if (typeof i === 'string') {
                            return parseFloat(i.replace(/<[^>]*>/g, '').replace(/[^0-9\.-]+/g,"")) || 0;
                        } else if (typeof i === 'number') {
                            return i;
                        }
                        return 0;
                    };

                    // Menghitung sum untuk masing-masing kolom (menggunakan data dari halaman yang sedang tampil)
                    var totalCol2 = api.column(2, { page: 'current' }).data().reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalCol3 = api.column(3, { page: 'current' }).data().reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalCol4 = api.column(4, { page: 'current' }).data().reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalCol5 = api.column(5, { page: 'current' }).data().reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalCol6 = api.column(6, { page: 'current' }).data().reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
                    var totalCol7 = api.column(7, { page: 'current' }).data().reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                    // Memperbarui sel footer dengan hasil perhitungan, menggunakan fungsi numberFormat dan money untuk formatting
                    $(api.column(2).footer()).html('<span class="fw-bold text-danger">' + numberFormat(totalCol2) + '</span>');
                    $(api.column(3).footer()).html('<span class="fw-bold text-danger">' + money(totalCol3) + '</span>');
                    $(api.column(4).footer()).html('<span class="fw-bold text-success">' + numberFormat(totalCol4) + '</span>');
                    $(api.column(5).footer()).html('<span class="fw-bold text-success">' + money(totalCol5) + '</span>');
                    $(api.column(6).footer()).html('<span class="fw-bold text-info">' + numberFormat(totalCol6) + '</span>');
                    $(api.column(7).footer()).html('<span class="fw-bold text-info">' + money(totalCol7) + '</span>');
                },
            });
            table_keterisian_sp2d.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })
        }
    </script>
@endsection
