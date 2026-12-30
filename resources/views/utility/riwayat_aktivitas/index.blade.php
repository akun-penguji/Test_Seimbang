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
                                    <h5 class="card-title">Riwayat Aktivitas</h5>
									<p class="card-title-desc">Data Riwayat Aktivitas</p>
                                </div>
                            </div>
						</div>
                        
                        <div class="col-md-12 mb-4">
                            <div class="accordion" id="accordionPanelsStayOpenExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="true" aria-controls="panelsStayOpen-collapseFilter">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                  </h2>
                                  <div id="panelsStayOpen-collapseFilter" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-filter">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="fil_pengguna">Pengguna</label>
                                                    <select class="form-control" id="fil_pengguna"
                                                        name="fil_pengguna"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="fil_tanggal">Tanggal</label>
                                                    <input type="text" class="form-control" id="fil_tanggal"
                                                        name="fil_tanggal" placeholder="Masukan Tanggal..."
                                                        autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                        </div>
                        
						<div class="col-md-12">
                            <div class="alert alert-info" role="alert">
                                Data yang ditampilkan di tabel secara default adalah riwayat aktivitas hari ini. Jika ingin melihat riwayat aktivitas pada tanggal tertentu, silakan gunakan filter tanggal yang telah disediakan.
                            </div>
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-striped display" width="100%" id="table_riwayat_aktivitas">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Pengguna</th>
                                                <th class="align-middle fw-bold">Timestamp</th>
                                                <th class="align-middle fw-bold">Alamat IP</th>
                                                <th class="align-middle fw-bold">User Agent</th>
                                                <th class="align-middle fw-bold">Nama Log</th>
                                                <th class="align-middle fw-bold">Aktivitas	</th>
                                                <th class="align-middle fw-bold">Aksi</th>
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

@include('utility.riwayat_aktivitas.modal_detail')
@endsection


@section('scripts')
    <script>
        let table_riwayat_aktivitas;

        $(function() {
            pengguna()

            var start = moment().subtract(29, 'days');
            var end = moment();

            function cb(start, end) {
                $('#fil_tanggal').val('');
            }

            $('#fil_tanggal').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    'Hari ini': [moment(), moment().add(1, 'days')],
                    'Kemarin': [moment().subtract(1, 'days'), moment()],
                    '7 hari terakhir': [moment().subtract(6, 'days'), moment()],
                    '30 hari terakhir': [moment().subtract(29, 'days'), moment()],
                    'Bulan ini': [moment().startOf('month'), moment().endOf('month')],
                    'Bulan lalu': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')],
                    'Tahun ini': [moment().startOf('year'), moment().endOf('year')],
                    'Tahun lalu': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1,
                        'year').endOf('year')]
                }
            }, cb);

            cb(start, end);

            $('#fil_tanggal').change(function() {
                table_riwayat_aktivitas.ajax.reload()
            })

            loadData()
        })

        loadData = function() {
            if (undefined !== table_riwayat_aktivitas) {
                table_riwayat_aktivitas.destroy()
                table_riwayat_aktivitas.clear().draw();
            }

            table_riwayat_aktivitas = $('table#table_riwayat_aktivitas').DataTable({
                responsive: true,
                searching: true,
                autoWidth: false,
                ordering: false,
                processing: true,
                serverSide: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                ajax: {
                    url: "{{ route('utility.riwayat-aktifitas.data') }}",
                    data: function(d) {
                        if ($('select#fil_pengguna').val() != null) {
                            d.pengguna = $('select#fil_pengguna').val()
                        }

                        if ($('#fil_tanggal').val()) {
                            d.tanggal = $('#fil_tanggal').val()
                        }
                    }
                },
                rowGroup: {
                    dataSrc: ['tanggal'],
                },
                drawCallback: function(settings) {

                    $('.btn-modal-info').on('click', function(e) {
                        var data = table_riwayat_aktivitas.row($(this).closest('tr')).data();

                        var jsonStrattributes = JSON.stringify(data.attributes, null,
                            2);
                        var jsonHtmlattributes = '<pre>' + jsonStrattributes +
                            '</pre>';

                        var jsonStrold = JSON.stringify(data.old, null,
                            2);
                        var jsonHtmlold = '<pre>' + jsonStrold +
                            '</pre>';

                        $('#modalDataattributes').html(jsonHtmlattributes);
                        $('#modalDataold').html(jsonHtmlold);
                        $('#infoModal').modal('show');
                    });
                },
                columns: [{
                        data: "nomor",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "user",
                        width: "10%",
                        class: 'fixed-side',
                        render: function(data, type, row) {
                            return `<span>${data}</span><br>
                                <span>(${row.role})<span>`
                        }
                    },
                    {
                        data: "timestamp",
                        width: "10%",
                        class: 'fixed-side'
                    },
                    {
                        data: "ip",
                        width: "10%",
                        class: 'fixed-side'
                    },
                    {
                        data: "user_agent",
                        width: "15%",
                        class: 'fixed-side'
                    },
                    {
                        data: "log_name",
                        width: "10%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "description",
                        width: "30%",
                        class: 'fixed-side'
                    },
                    {
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row) {
                            return `<button type="button" class="btn btn-primary btn-sm btn-modal-info" data-toggle="modal" data-target="#modal-log"><i class="fas fa-info"></i> Info</button>
                        `;
                        }
                    }

                ]
            });
            table_riwayat_aktivitas.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        pengguna = function() {
            $('select#fil_pengguna').select2({
                placeholder: 'Pilih Pengguna',
                allowClear: true,
                ajax: {
                    url: "{{ route('utility.riwayat-aktifitas.pengguna') }}",
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    id: item.username,
                                    text: item.nama + ' | ' + item.role
                                };
                            })
                        };
                    },
                    cache: true
                }
            })
            .off('select2:select').on('select2:select', function(e) {
                table_riwayat_aktivitas.ajax.reload();
            })
            .off('select2:unselect').on('select2:unselect', function() {
                table_riwayat_aktivitas.ajax.reload();
            })
            .val(null).trigger('change');
        };

    </script>
@endsection

