@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                                <h5 class="card-title mb-0">Pantau Progres</h5>
                                <span class="badge bg-primary px-3 py-2 shadow-sm" style="font-size: 13px;">
                                    <i class="far fa-calendar-alt me-1"></i> Data Kondisi per: {{ $kondisi }}
                                </span>
                            </div>
						</div>

                        <div class="col-md-12 mb-3">
                            <div class="alert alert-info shadow-sm border-0" role="alert">
                                <h5 class="alert-heading fw-bold mb-2" style="font-size: 15px;"><i class="fas fa-info-circle me-1"></i> Informasi & Cara Membaca Data</h5>
                                <p class="mb-2" style="font-size: 14px;">Menu <strong>Pantau Progres</strong> digunakan untuk memantau capaian pelaksanaan kegiatan secara kumulatif (Target vs Realisasi) dari sisi Keuangan dan Fisik untuk setiap Perangkat Daerah.</p>
                                <hr class="border-info opacity-25 my-2">
                                <p class="mb-1 fw-bold" style="font-size: 14px;">Panduan Kolom:</p>
                                <ul class="mb-0 ps-3" style="font-size: 13.5px;">
                                    <li class="mb-1"><strong>Bobot (%):</strong> Porsi anggaran Perangkat Daerah terhadap total keseluruhan pagu.</li>
                                    <li class="mb-1"><strong>Target vs Realisasi:</strong> Membandingkan rencana (Target) dengan capaian aktual di lapangan (Realisasi).</li>
                                    <li class="mb-1"><strong>(%) Tertimbang:</strong> Hasil kali antara persentase capaian Fisik dengan Bobot (Fisik x Bobot). Menunjukkan kontribusi capaian riil Perangkat Daerah tersebut terhadap keseluruhan daerah.</li>
                                    <li class="mb-1"><strong>Deviasi:</strong> Selisih antara Realisasi dan Target (Realisasi - Target). Deviasi positif/0 berarti aman, sedangkan deviasi negatif berarti capaian mengalami keterlambatan.</li>
                                    <li><strong>Kendala & Solusi:</strong> Tombol <strong>Info</strong> digunakan untuk melihat rincian hambatan di lapangan beserta solusi penanganannya.</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <span class="fw-bold">Grup / Urutkan Berdasar:</span><br>
                            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                <input type="radio" class="btn-check group-by" name="group_order" id="real_keu" autocomplete="off" value="lb_realkeu_pr" checked>
                                <label class="btn btn-outline-success" for="real_keu">Realisasi Keuangan</label>
                              
                                <input type="radio" class="btn-check group-by" name="group_order" id="real_fisik" autocomplete="off" value="lb_realfisik_ttb">
                                <label class="btn btn-outline-success" for="real_fisik">Realisasi Fisik</label>

                                <input type="radio" class="btn-check group-by" name="group_order" id="grup_asisten" autocomplete="off" value="k_asisten_urai">
                                <label class="btn btn-outline-success" for="grup_asisten">Asisten</label>
                              
                                <input type="radio" class="btn-check group-by" name="group_order" id="hapus_filter" autocomplete="off" value="">
                                <label class="btn btn-outline-danger" for="hapus_filter">Hapus Filter</label>
                              </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <span class="fw-bold">Filter Berdasarkan Asisten:</span><br>
                            <select id="filter_asisten" class="form-control form-select" style="width: 100%;">
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <span class="fw-bold me-3" style="font-size: 15px;">Keterangan Warna:</span>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="toggleKeteranganWarna" style="cursor: pointer;">
                                    <label class="form-check-label text-muted" for="toggleKeteranganWarna" style="font-size: 14px; cursor: pointer;">Tampilkan Blok Warna & Keterangan</label>
                                </div>
                            </div>
                            <div id="keteranganWarnaWrapper">
                                <div class="d-flex flex-wrap p-3 bg-light border rounded">
                                <div class="me-5">
                                    <span class="fw-bold d-block mb-2 text-primary border-bottom border-primary pb-1">Target & Realisasi</span>
                                    <div class="d-flex align-items-center mb-2">
                                        <div style="width: 25px; height: 25px; background-color: #D4EDDA; border: 1px solid #c3e6cb; border-radius: 4px;" class="me-2 shadow-sm"></div>
                                        <span style="font-size: 14px;">Tercapai <strong>&ge; 80%</strong></span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div style="width: 25px; height: 25px; background-color: #FFD8B1; border: 1px solid #ffc999; border-radius: 4px;" class="me-2 shadow-sm"></div>
                                        <span style="font-size: 14px;">Tercapai <strong>50% - 79.9%</strong></span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 25px; height: 25px; background-color: #FFB3B3; border: 1px solid #ff9999; border-radius: 4px;" class="me-2 shadow-sm"></div>
                                        <span style="font-size: 14px;">Tercapai <strong>&lt; 50%</strong></span>
                                    </div>
                                </div>
                                
                                <div>
                                    <span class="fw-bold d-block mb-2 text-primary border-bottom border-primary pb-1">Deviasi</span>
                                    <div class="d-flex align-items-center mb-2">
                                        <div style="width: 25px; height: 25px; background-color: #D4EDDA; border: 1px solid #c3e6cb; border-radius: 4px;" class="me-2 shadow-sm"></div>
                                        <span style="font-size: 14px;">Deviasi <strong>Positif / 0%</strong> (Sesuai/Melampaui Target)</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div style="width: 25px; height: 25px; background-color: #FFB3B3; border: 1px solid #ff9999; border-radius: 4px;" class="me-2 shadow-sm"></div>
                                        <span style="font-size: 14px;">Deviasi <strong>Negatif (&lt; 0%)</strong> (Di Bawah Target)</span>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>

						<div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_pantau_progres">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="3" class="align-middle fw-bold text-center">Perangkat Daerah</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu Induk (Rp)</th>
                                                <th rowspan="3" class="align-middle fw-bold text-center">Pagu (Rp.)</th>
                                                <th rowspan="3" class="align-middle fw-bold text-center">Bobot (%)</th>
                                                <th colspan="4" class="align-middle fw-bold text-center">Target</th>
                                                <th colspan="4" class="align-middle fw-bold text-center">Realisasi</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Deviasi</th>
                                                <th rowspan="3" class="align-middle fw-bold text-center">Kendala & Solusi</th>
                                            </tr>
                                            <tr>
                                                <th colspan="2" class="align-middle fw-bold text-center">Keuangan</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Fisik</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Keuangan</th>
                                                <th colspan="2" class="align-middle fw-bold text-center">Fisik</th>
                                                <th rowspan="2" class="align-middle fw-bold text-center">Keuangan (%)</th>
                                                <th rowspan="2" class="align-middle fw-bold text-center">Fisik (%)</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold text-center">(Rp.)</th>
                                                <th class="align-middle fw-bold text-center">(%)</th>
                                                <th class="align-middle fw-bold text-center">(%)</th>
                                                <th class="align-middle fw-bold text-center">(%) Tertimbang</th>
                                                <th class="align-middle fw-bold text-center">(Rp.)</th>
                                                <th class="align-middle fw-bold text-center">(%)</th>
                                                <th class="align-middle fw-bold text-center">(%)</th>
                                                <th class="align-middle fw-bold text-center">(%) Tertimbang</th>
                                            </tr>
                                            <tr style="font-size: 11px;">
                                                <th class="align-middle text-center">(1)</th>
                                                <th class="align-middle text-center">(2)</th>
                                                <th class="align-middle text-center">(3)</th>
                                                <th class="align-middle text-center">(4)=(3)/(Tot 3)*100</th>
                                                <th class="align-middle text-center">(5)</th>
                                                <th class="align-middle text-center">(6)=(5)/(3)*100</th>
                                                <th class="align-middle text-center">(7)</th>
                                                <th class="align-middle text-center">(8)=(7)*(4)/100</th>
                                                <th class="align-middle text-center">(9)</th>
                                                <th class="align-middle text-center">(10)=(9)/(3)*100</th>
                                                <th class="align-middle text-center">(11)</th>
                                                <th class="align-middle text-center">(12)=(11)*(4)/100</th>
                                                <th class="align-middle text-center">(13)=(10)-(6)</th>
                                                <th class="align-middle text-center">(14)=(11)-(7)</th>
                                                <th class="align-middle text-center">(15)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="15" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

<!-- Modal Kendala -->
<div class="modal fade" id="modalKendala" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kendala & Solusi - <span id="nama_skpd_kendala"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body table-responsive">
                <table class="table table-bordered display" width="100%" id="table_detail_kendala">
                    <thead class="bg-apik text-center">
                        <tr>
                            <th class="align-middle fw-bold" width="5%">No</th>
                            <th class="align-middle fw-bold" width="15%">Tgl Kendala</th>
                            <th class="align-middle fw-bold" width="35%">Deskripsi Kendala</th>
                            <th class="align-middle fw-bold" width="15%">Tgl Solusi</th>
                            <th class="align-middle fw-bold" width="30%">Deskripsi Solusi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
    <script>
        let table_pantau_progres;

        $(function(){
            let showKeteranganWarna = localStorage.getItem('pantau_progres_show_keterangan');
            if (showKeteranganWarna === null) {
                showKeteranganWarna = 'true';
                localStorage.setItem('pantau_progres_show_keterangan', 'true');
            }

            if (showKeteranganWarna === 'true') {
                $('#toggleKeteranganWarna').prop('checked', true);
                $('#keteranganWarnaWrapper').show();
            } else {
                $('#toggleKeteranganWarna').prop('checked', false);
                $('#keteranganWarnaWrapper').hide();
            }

            $('#toggleKeteranganWarna').on('change', function() {
                let isChecked = $(this).is(':checked');
                localStorage.setItem('pantau_progres_show_keterangan', isChecked ? 'true' : 'false');
                if (isChecked) {
                    $('#keteranganWarnaWrapper').slideDown();
                } else {
                    $('#keteranganWarnaWrapper').slideUp();
                }
                if (undefined !== table_pantau_progres) {
                    table_pantau_progres.ajax.reload(null, false);
                }
            });

            data()

            $('input.group-by').on( 'change', function (e) {            
                group_order = $('input[name=group_order]:checked').val();

                if (group_order == '') {
                    $('table#table_pantau_progres').DataTable().order([0, 'asc']).rowGroup().disable().draw();
                } else {
                    $('table#table_pantau_progres').DataTable().rowGroup().enable();
                    $('table#table_pantau_progres').DataTable().ajax.reload( null, false );

                    if(group_order == 'lb_realkeu_pr'){
                        $('table#table_pantau_progres').DataTable().order([9, 'desc']).draw();
                    }
                    
                    if(group_order == 'lb_realfisik_ttb'){
                        $('table#table_pantau_progres').DataTable().order([10, 'desc']).draw();
                    }

                    if(group_order == 'k_asisten_urai'){
                        $('table#table_pantau_progres').DataTable().order([0, 'asc']).draw();
                    }
                }

            } );

            $('select#filter_asisten').select2({
                placeholder: 'Semua Asisten',
                allowClear: true,
                ajax: {
                    url: "{{ route('master.skpd.k_asisten') }}", 
                    dataType: 'json', 
                    delay: 250, 
                    data: function(params) {
                        return {
                            q: params.term || ''
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    id: item.id,
                                    text: item.urai
                                };
                            })
                        };
                    },
                    cache: true
                }
            }).val(null).trigger('change');

            $('select#filter_asisten').on('change', function() {
                if (undefined !== table_pantau_progres) {
                    table_pantau_progres.ajax.reload();
                }
            });
        })

        function applyColorClassify(td, cellData) {
            if (!$('#toggleKeteranganWarna').is(':checked')) return;
            if (!cellData) return;
            let val = parseFloat(cellData.replace(/\./g, '').replace(',', '.'));
            if (isNaN(val)) return;
            
            if (val >= 80) {
                $(td).css({'background-color': '#D4EDDA', 'color': '#000'}); // Soft Green
            } else if (val >= 50) {
                $(td).css({'background-color': '#FFD8B1', 'color': '#000'}); // Soft Orange
            } else {
                $(td).css({'background-color': '#FFB3B3', 'color': '#000'}); // Soft Pinkish Red
            }
        }

        function applyDeviasiColor(td, cellData) {
            if (!$('#toggleKeteranganWarna').is(':checked')) return;
            if (!cellData) return;
            let val = parseFloat(cellData.replace(/\./g, '').replace(',', '.'));
            if (isNaN(val)) return;
            
            if (val >= 0) {
                $(td).css({'background-color': '#D4EDDA', 'color': '#000'}); // Soft Green
            } else {
                $(td).css({'background-color': '#FFB3B3', 'color': '#000'}); // Soft Pinkish Red
            }
        }

        data = function(data){
            if (undefined !== table_pantau_progres) {
                table_pantau_progres.destroy()
                table_pantau_progres.clear().draw();
            }

            table_pantau_progres = $('table#table_pantau_progres').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                processing: true,
                serverSide: false,
                paging: true,
                info: true,
                ordering: true,
                order: [[9, 'desc']],
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: -1,
                ajax: {
                    url: "{{ route('pekerjaan.pantau-progres.data') }}",
                    data: function(d) {
                        d.koderekening = 5;
                        d.asisten = $('#filter_asisten').val();
                    }
                },
                drawCallback: function(settings) {
                    // Tambahkan Callback
                },
                rowGroup: {
                    dataSrc: function(row) {
                        group_order = $('input[name=group_order]:checked').val();
                        return row[group_order];
                    },
                    startRender: function(rows, group) {
                        group_order = $('input[name=group_order]:checked').val();
                        let bgColor = '';
                        if (group_order === 'k_asisten_urai') {
                            bgColor = '#E2E3E5'; // Light gray for Assistant
                        } else if (group === 'Realisasi Keuangan Antara 80% s/d 100%' || group === 'Realisasi Fisik Antara 80% s/d 100%') {
                            bgColor = '#D4EDDA'; // Soft Green
                        } else if (group === 'Realisasi Keuangan Antara 50% s/d 80%' || group === 'Realisasi Fisik Antara 50% s/d 80%') {
                            bgColor = '#FFD8B1'; // Soft Orange
                        } else if (group === 'Realisasi Keuangan Antara 0% s/d 50%' || group === 'Realisasi Fisik Antara 0% s/d 50%') {
                            bgColor = '#FFB3B3'; // Soft Pinkish Red
                        }

                        let allData = table_pantau_progres.rows().data().toArray();
                        let rowCount = allData.filter(row => row[group_order] === group).length;

                        return $('<tr/>')
                            .css('background-color', bgColor)
                            .css('font-weight', 'bold')
                            .append('<td colspan="12">' + group +'</td>') // Display row count next to the group name
                            .append('<td colspan="3" class="text-center">' + rowCount + ' SKPD</td>'); // Display row count next to the group name
                    }
                },
                columns: [
                    {
                        data: "urai",
                        width: "35%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "pagu",
                        width: "15%",
                        class: 'fixed-side text-end',
                        orderable: false
                    },
                    {
                        data: "pagu_p",
                        width: "15%",
                        class: 'fixed-side text-end',
                        orderable: false
                    },
                    {
                        data: "bobot",
                        width: "5%",
                        class: 'fixed-side text-center',
                        orderable: false
                    },
                    {
                        data: "target_keu",
                        width: "15%",
                        class: 'fixed-side text-end',
                        orderable: false
                    },
                    {
                        data: "target_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center',
                        createdCell: applyColorClassify
                    },
                    {
                        data: "target_fis",
                        width: "5%",
                        class: 'fixed-side text-center',
                        createdCell: applyColorClassify
                    },
                    {
                        data: "target_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center',
                        orderable: false
                    },
                    {
                        data: "real_keu",
                        width: "15%",
                        class: 'fixed-side text-end',
                        orderable: false
                    },
                    {
                        data: "real_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center',
                        createdCell: applyColorClassify
                    },
                    {
                        data: "real_fis",
                        width: "5%",
                        class: 'fixed-side text-center',
                        createdCell: applyColorClassify
                    },
                    {
                        data: "real_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center',
                        orderable: false
                    },
                    {
                        data: "deviasi_keu",
                        width: "5%",
                        class: 'fixed-side text-center',
                        orderable: false,
                        createdCell: applyDeviasiColor
                    },
                    {
                        data: "deviasi_fis",
                        width: "5%",
                        class: 'fixed-side text-center',
                        orderable: false,
                        createdCell: applyDeviasiColor
                    },
                    {
                        data: "kendala_solusi",
                        width: "5%",
                        class: 'fixed-side text-center',
                        orderable: false
                    },
                ]
            });
            table_pantau_progres.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()

                $('.btn-kendala').off('click').on('click', function() {
                    let kodeskpd = $(this).data('kodeskpd');
                    let uraiskpd = $(this).data('uraiskpd');
                    $('#nama_skpd_kendala').text(uraiskpd);
                    loadDetailKendala(kodeskpd);
                    $('#modalKendala').modal('show');
                });
            })
        }

        let table_detail_kendala;
        function loadDetailKendala(kodeskpd) {
            if (undefined !== table_detail_kendala) {
                table_detail_kendala.destroy();
                table_detail_kendala.clear().draw();
            }

            table_detail_kendala = $('table#table_detail_kendala').DataTable({
                responsive: true,
                searching: false,
                paging: false,
                info: false,
                autoWidth: false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('pekerjaan.kendala-solusi.data') }}",
                    data: function(d) {
                        d.kodeskpd = kodeskpd;
                    }
                },
                columns: [
                    {
                        data: "nomor",
                        class: 'text-center',
                        searchable: false,
                        orderable: false,
                        width: '5%'
                    },
                    {
                        data: "tanggal_kendala",
                        class: 'text-center',
                        searchable: false,
                        width: '15%',
                        render: function(data) {
                            return data ? formatTanggalTanpaJam(data) : '-';
                        }
                    },
                    {
                        data: "kendala",
                        searchable: false,
                        width: '35%'
                    },
                    {
                        data: "tanggal_solusi",
                        class: 'text-center',
                        searchable: false,
                        width: '15%',
                        render: function(data) {
                            return data ? formatTanggalTanpaJam(data) : '-';
                        }
                    },
                    {
                        data: "solusi",
                        searchable: false,
                        width: '30%',
                        render: function(data) {
                            return data ? data : '-';
                        }
                    }
                ]
            });
        }

        function formatTanggalTanpaJam(tanggal) {
            if (!tanggal) return '-';
            const date = new Date(tanggal);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
        }
    </script>
@endsection
