@extends('layouts.app')

@section('styles')
<style>
    .c_card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        flex: 1;
    }

    .section-title {
        font-weight: bold;
        font-size: 1.5rem;
        color: #6c757d;
        text-align: center;
        margin-bottom: 2rem;
    }

    .c_card-title {
        font-size: 1.25rem;
        font-weight: bold;
    }

    .c_card-text {
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }

    .highlight {
        font-size: 1.5rem;
        font-weight: bold;
    }

    .c_row {
        display: flex;
        align-items: stretch;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row c_row mb-4">
        @foreach($bappeda_0 as $list)
            @if(1 == $list['xstyle'])
            <div class="col-md-3 mb-4">
                <div class="card c_card bg-primary text-white text-center h-100">
                    <div class="card-body d-flex justify-content-center align-items-center flex-column">
                        <h4 class="card-title c_card-title">{{$list['kode']}} - {{$list['urai']}}</h4>
                        <p class="highlight">Rp. {{ moneyFormat($list['pagu_p']) }}</p>
                        <p class="card-text c_card-text">Realisasi Keuangan: <b>{{ persenFormat($list['real_keu_pr']) }}%</b> | Realisasi Fisik: <b>{{ persenFormat($list['real_fis']) }}%</b></p>
                        <p class="card-text c_card-text">Realisasi Keuangan: <b>Rp. {{ persenFormat($list['real_keu']) }}</b></p>
                    </div>
                </div>
            </div>
            @endif
            
            <div class="col-md-9">
                <div class="row c_row">
                    @foreach($list['sub'] as $sub)
                    <?php 
                        switch ($sub['kode']) {
                            case '5.1':
                                $card_bg = 'bg-danger';
                                break;
                            case '5.2':
                                $card_bg = 'bg-warning';
                                break;
                            case '5.3':
                                $card_bg = 'bg-success';
                                break;
                            default:
                                $card_bg = 'bg-info';
                                break;
                        }
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card c_card {{ $card_bg }} text-white text-center h-100">
                            <div class="card-body c_card-body d-flex justify-content-center align-items-center flex-column">
                                <h5 class="card-title c_card-title">{{$sub['kode']}} - {{$sub['urai']}}</h5>
                                <p class="highlight">Rp. {{ moneyFormat($sub['pagu_p']) }}</p>
                                <p class="card-text c_card-text">Realisasi Keuangan: <b>{{ persenFormat($sub['real_keu_pr']) }}%</b> | Realisasi Fisik: <b>{{ persenFormat($sub['real_fis']) }}%</b></p>
                                <p class="card-text c_card-text">Realisasi Keuangan: <b>Rp. {{ persenFormat($sub['real_keu']) }}</b></p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Kurva S</h5>
									<p class="card-title-desc">Visualisasi Data Anggaran, Target Fisik, Target Keuangan dan Realiasi Keuangan</p>
                                </div>
                            </div>
						</div>
                        <div class="col-md-12 mb-3">
                            <div class="col-md-6 mt-2">
                                <div class="form-group">
                                    <label for="fil_skpd">Perangkat Daerah</label>
                                    <select class="form-control" id="fil_skpd"
                                        name="fil_skpd"
                                        style="width: 100%; height:36px;"></select>
                                </div>
                            </div>
                        </div>
						<div class="col-md-12">
							<div id="chart_kurva_s" style="height:500px;" data-echart-responsive="true">
                                <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
						</div>
					</div>
				</div>
			</div>
        </div>

        @if(in_array(optional(Auth::user()->roles()->first())->skpd, ['all']))
        <div class="col-md-5">
            <div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Belanja Bidang</h5>
									<p class="card-title-desc">Data Belanja per-Bidang Urusan</p>
                                </div>
                            </div>
						</div>
                        
						<div class="col-md-12">
							<div id="chart_belanja_bidang" style="height:580px;">
                                <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>                          
						</div>
					</div>
				</div>
			</div>
        </div>
        @endif
    </div>

    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Pendapatan Daerah</h5>
									<p class="card-title-desc">Data Pendapatan {{ settings('ibukota') }}</p>
                                </div>
                            </div>
						</div>
                        
						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-hover display" width="100%" id="table_pendapatan_daerah">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="3" class="align-middle fw-bold">No</th>
                                                <th rowspan="3" class="align-middle fw-bold">Rekening</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu Murni (Rp)</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu (Rp) <i class="fas fa-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Pagu ini merupakan pagu perubahan / pergeseran terakhir."></i></th>
                                                <th rowspan="3" class="align-middle fw-bold">Bobot (%)</th>
                                                <th colspan="4" class="align-middle fw-bold">Realisasi</th>
                                            </tr>
                                            <tr>
                                                <th colspan="2" class="align-middle fw-bold">Keuangan</th>
                                                <th colspan="2" class="align-middle fw-bold">Fisik</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold">(Rp)</th>
                                                <th class="align-middle fw-bold">(%)</th>
                                                <th class="align-middle fw-bold">(%)</th>
                                                <th class="align-middle fw-bold">(%) Tertimbang</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="9" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Belanja Daerah</h5>
									<p class="card-title-desc">Data Belanja {{ settings('ibukota') }}</p>
                                </div>
                            </div>
						</div>
                        
						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-hover display" width="100%" id="table_belanja_daerah">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="3" class="align-middle fw-bold">No</th>
                                                <th rowspan="3" class="align-middle fw-bold">Rekening</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu Murni (Rp)</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu (Rp) <i class="fas fa-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Pagu ini merupakan pagu perubahan / pergeseran terakhir."></i></th>
                                                <th rowspan="3" class="align-middle fw-bold">Bobot (%)</th>
                                                <th colspan="4" class="align-middle fw-bold">Realisasi</th>
                                            </tr>
                                            <tr>
                                                <th colspan="2" class="align-middle fw-bold">Keuangan</th>
                                                <th colspan="2" class="align-middle fw-bold">Fisik</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold">(Rp)</th>
                                                <th class="align-middle fw-bold">(%)</th>
                                                <th class="align-middle fw-bold">(%)</th>
                                                <th class="align-middle fw-bold">(%) Tertimbang</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="9" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

    @if(in_array(optional(Auth::user()->roles()->first())->skpd, ['all', 'arranged']) && $jumlahSkpd > 1)
    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Pagu Anggaran Perangkat Daerah</h5>
									<p class="card-title-desc">Data Pagu Anggaran Perangkat Daerah</p>
                                </div>
                            </div>
						</div>
                        
						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-hover display" width="100%" id="table_pagu_anggaran_per_pd">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="3" class="align-middle fw-bold">No</th>
                                                <th rowspan="3" class="align-middle fw-bold">Perangkat Daerah</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu Murni (Rp)</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu (Rp) <i class="fas fa-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Pagu ini merupakan pagu perubahan / pergeseran terakhir."></i></th>
                                                <th rowspan="3" class="align-middle fw-bold">Bobot (%)</th>
                                                <th colspan="4" class="align-middle fw-bold">Realisasi</th>
                                            </tr>
                                            <tr>
                                                <th colspan="2" class="align-middle fw-bold">Keuangan</th>
                                                <th colspan="2" class="align-middle fw-bold">Fisik</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold">(Rp)</th>
                                                <th class="align-middle fw-bold">(%)</th>
                                                <th class="align-middle fw-bold">(%)</th>
                                                <th class="align-middle fw-bold">(%) Tertimbang</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="9" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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
    @endif
</div> 

@include('executive_summary.anggaran.modal_skpd_per_rekening')
@include('executive_summary.anggaran.modal_kegiatan_per_skpd')
@include('executive_summary.anggaran.modal_rekening_per_kegiatan')
@include('executive_summary.anggaran.modal_belanja_per_skpd')

@endsection

@section('scripts')
    <script>
        let table_belanja_daerah,
            table_pagu_anggaran_per_pd,
            table_data_skpd_per_rekening,
            table_data_kegiatan_per_skpd,
            table_rekening_per_kegiatan,
            table_belanja_per_skpd,
            table_pendapatan_daerah;
        
        $(function() {
            pendapatan();
            belanja();
            fil_perangkat_daerah();
            kurva_s('chart_kurva_s');

            @if($roleSkpd === 'all')
                chart_belanja_bidang('chart_belanja_bidang');
            @endif

            @if(in_array($roleSkpd, ['all', 'arranged']) && $jumlahSkpd > 1)
                pagu_anggaran_per_pd();
            @endif
        });

        fil_perangkat_daerah = function() {
            $('select#fil_skpd').select2({
                placeholder: 'Pilih Perangkat Daerah',
                allowClear: true,
                ajax: {
                    url: "{{ route('eis.anggaran.list-skpd') }}",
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
                kurva_s('chart_kurva_s', e.params.data.id)
            }).off('select2:unselect').on('select2:unselect', function() {
                kurva_s('chart_kurva_s')
            }).val(null).trigger('change');
        }; 

        // Belanja dan Pendapatan Daerah
        pendapatan = function() {
            if (undefined !== table_pendapatan_daerah) {
                table_pendapatan_daerah.destroy()
                table_pendapatan_daerah.clear().draw();
            }

            table_pendapatan_daerah = $('table#table_pendapatan_daerah').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: false,
                processing: true,
                serverSide: true,
                paging: false,
                info: false,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                scrollY: '600px',          
                scrollCollapse: true,   
                ajax: {
                    url: "{{ route('eis.anggaran.pendapatan') }}"
                },
                drawCallback: function(settings) {
                    $('table#table_pendapatan_daerah').off('click', '.skpd-per-rekening-trigger');
                    $('table#table_pendapatan_daerah').on('click', '.skpd-per-rekening-trigger', function(e) {
                        e.preventDefault();
                        let data = table_pendapatan_daerah.row($(this).closest('tr')).data();
                        
                        skpd_per_rekening(data)
                    });
                },
                columns: [
                    {
                        data: "nomor",
                        width: "5%",
                        class: 'title-row fixed-side text-center'
                    },
                    {
                        data: "urai",
                        width: "30%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "pagu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "pagu_p",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "bobot",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_keu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "real_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                ],
                createdRow: function(row, data){

                    if (1 == data.xstyle) {

                        $(row).addClass('table-row-1').find('td.title-row').addClass('title-row-1')

                    } else if (2 == data.xstyle) {

                        $(row).addClass('table-row-2').find('td.title-row').addClass('title-row-2')

                    } else if (3 == data.xstyle) {

                        $(row).addClass('table-row-3').find('td.title-row').addClass('title-row-3')

                    } else if (4 == data.xstyle) {

                        $(row).addClass('table-row-4').find('td.title-row').addClass('title-row-4')

                    } else if (5 == data.xstyle) {

                        $(row).addClass('table-row-5').find('td.title-row').addClass('title-row-5')

                    } else if (6 == data.xstyle) {

                        $(row).addClass('table-row-6').find('td.title-row').addClass('title-row-6')

                    }

                    if (true == data.is_click) {
                        $(row).addClass('skpd-per-rekening-trigger').addClass('cursor-pointer').addClass('text-info')
                        $(row).find('td').attr('title', 'Klik untuk menampilkan detail ' + data.urai)
                        $(row).find('td').attr('data-toggle', 'tooltip')
                    }
                },
            });
            table_pendapatan_daerah.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        belanja = function() {
            if (undefined !== table_belanja_daerah) {
                table_belanja_daerah.destroy()
                table_belanja_daerah.clear().draw();
            }

            table_belanja_daerah = $('table#table_belanja_daerah').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: false,
                processing: true,
                serverSide: true,
                paging: false,
                info: false,
                scrollY: '600px',          
                scrollCollapse: true,   
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                ajax: {
                    url: "{{ route('eis.anggaran.belanja') }}",
                    data: {
                        rekening: 5
                    }
                },
                drawCallback: function(settings) {
                    $('table#table_belanja_daerah').off('click', '.skpd-per-rekening-trigger');
                    $('table#table_belanja_daerah').on('click', '.skpd-per-rekening-trigger', function(e) {
                        e.preventDefault();
                        let data = table_belanja_daerah.row($(this).closest('tr')).data();
                        
                        skpd_per_rekening(data)
                    });
                },
                columns: [
                    {
                        data: "nomor",
                        width: "5%",
                        class: 'title-row fixed-side text-center'
                    },
                    {
                        data: "urai",
                        width: "30%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "pagu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "pagu_p",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "bobot",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_keu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "real_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                ],
                createdRow: function(row, data){

                    if (1 == data.xstyle) {

                        $(row).addClass('table-row-1').find('td.title-row').addClass('title-row-1')

                    } else if (2 == data.xstyle) {

                        $(row).addClass('table-row-2').find('td.title-row').addClass('title-row-2')

                    } else if (3 == data.xstyle) {

                        $(row).addClass('table-row-3').find('td.title-row').addClass('title-row-3')

                    } else if (4 == data.xstyle) {

                        $(row).addClass('table-row-4').find('td.title-row').addClass('title-row-4')

                    } else if (5 == data.xstyle) {

                        $(row).addClass('table-row-5').find('td.title-row').addClass('title-row-5')

                    } else if (6 == data.xstyle) {

                        $(row).addClass('table-row-6').find('td.title-row').addClass('title-row-6')

                    }

                    if (true == data.is_click) {
                        $(row).addClass('skpd-per-rekening-trigger').addClass('cursor-pointer').addClass('text-info')
                        $(row).find('td').attr('title', 'Klik untuk menampilkan detail ' + data.urai)
                        $(row).find('td').attr('data-toggle', 'tooltip')
                    }
                },
            });
            table_belanja_daerah.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        skpd_per_rekening = function(data){
            $('#skpdPerRekeningLabel').html('<i class="fas fa-chart-bar"></i> ' + data.urai)

            if (undefined !== table_data_skpd_per_rekening) {
                table_data_skpd_per_rekening.destroy()
                table_data_skpd_per_rekening.clear().draw();
            }

            table_data_skpd_per_rekening = $('table#table_data_skpd_per_rekening').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: true,
                processing: true,
                serverSide: true,
                paging: true,
                info: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                ajax: {
                    url: "{{ route('eis.anggaran.pagu-anggaran-per-rekening') }}",
                    data: {
                        koderekening: data.kode
                    }
                },
                drawCallback: function(settings) {
                    $('table#table_data_skpd_per_rekening').off('click', '.kegiatan-per-skpd-trigger');
                    $('table#table_data_skpd_per_rekening').on('click', '.kegiatan-per-skpd-trigger', function(e) {
                        e.preventDefault();
                        let data = table_data_skpd_per_rekening.row($(this).closest('tr')).data();
                        
                        kegiatan_per_skpd(data)
                    });
                },
                columns: [
                    {
                        data: "nomor",
                        width: "5%",
                        class: 'title-row fixed-side text-center'
                    },
                    {
                        data: "urai",
                        width: "30%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "pagu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "pagu_p",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "bobot",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_keu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "real_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                ],
                createdRow: function(row, data){
                    if (true == data.is_click) {
                        $(row).addClass('kegiatan-per-skpd-trigger').addClass('cursor-pointer').addClass('text-info')
                        $(row).find('td').attr('title', 'Klik untuk menampilkan detail ' + data.urai)
                        $(row).find('td').attr('data-toggle', 'tooltip')
                    }
                },
            });
            table_data_skpd_per_rekening.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })

            $('#skpdPerRekeningModal').modal('show')
        }

        kegiatan_per_skpd = function(data){
            $('#kegiatanPerSkpdLabel').html('<i class="fas fa-chart-bar"></i> ' + data.urai)

            if (undefined !== table_data_kegiatan_per_skpd) {
                table_data_kegiatan_per_skpd.destroy()
                table_data_kegiatan_per_skpd.clear().draw();
            }

            table_data_kegiatan_per_skpd = $('table#table_data_kegiatan_per_skpd').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: false,
                processing: true,
                serverSide: true,
                paging: true,
                info: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                ajax: {
                    url: "{{ route('eis.anggaran.data-kegiatan-per-skpd') }}",
                    data: {
                        kode: data.kode
                    }
                },
                drawCallback: function(settings) {
                    $('table#table_data_kegiatan_per_skpd').off('click', '.rekening-per-kegiatan-trigger');
                    $('table#table_data_kegiatan_per_skpd').on('click', '.rekening-per-kegiatan-trigger', function(e) {
                        e.preventDefault();
                        let data = table_data_kegiatan_per_skpd.row($(this).closest('tr')).data();
                        
                        rekening_per_kegiatan(data)
                    });
                },
                columns: [
                    {
                        data: "nomor",
                        width: "5%",
                        class: 'title-row fixed-side text-center'
                    },
                    {
                        data: "urai",
                        width: "30%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "pagu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "pagu_p",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "bobot",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_keu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "real_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                ],
                createdRow: function(row, data){

                    if (1 == data.xstyle) {

                        $(row).addClass('table-row-1').find('td.title-row').addClass('title-row-1')

                    } else if (2 == data.xstyle) {

                        $(row).addClass('table-row-2').find('td.title-row').addClass('title-row-2')

                    } else if (3 == data.xstyle) {

                        $(row).addClass('table-row-3').find('td.title-row').addClass('title-row-3')

                    } else if (4 == data.xstyle) {

                        $(row).addClass('table-row-4').find('td.title-row').addClass('title-row-4')

                    } else if (5 == data.xstyle) {

                        $(row).addClass('table-row-5').find('td.title-row').addClass('title-row-5')

                    } else if (6 == data.xstyle) {

                        $(row).addClass('table-row-6').find('td.title-row').addClass('title-row-6')

                    }

                    if (true == data.is_click) {
                        $(row).addClass('rekening-per-kegiatan-trigger').addClass('cursor-pointer').addClass('text-info')
                        $(row).find('td').attr('title', 'Klik untuk menampilkan detail ' + data.urai)
                        $(row).find('td').attr('data-toggle', 'tooltip')
                    }
                },
            });
            table_data_kegiatan_per_skpd.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })

            $('#kegiatanPerSkpdModal').modal('show')
        }

        rekening_per_kegiatan = function(data){
            $('#rekeningPerKegiatanLabel').html('<i class="fas fa-chart-bar"></i> ' + data.urai)

            if (undefined !== table_rekening_per_kegiatan) {
                table_rekening_per_kegiatan.destroy()
                table_rekening_per_kegiatan.clear().draw();
            }

            table_rekening_per_kegiatan = $('table#table_rekening_per_kegiatan').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: false,
                processing: true,
                serverSide: true,
                paging: true,
                info: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                ajax: {
                    url: "{{ route('eis.anggaran.data-rekening-per-kegiatan') }}",
                    data: {
                        kodeskpd: data.kodeskpd,
                        kodebidang: data.kodebidang,
                        kodeprogram: data.kodeprogram,
                        kodekegiatan: data.kodekegiatan,
                        kodesubkegiatan: data.kodesubkegiatan,
                    }
                },
                columns: [
                    {
                        data: "nomor",
                        width: "5%",
                        class: 'title-row fixed-side text-center'
                    },
                    {
                        data: "urai",
                        width: "30%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "pagu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "pagu_p",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "bobot",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_keu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "real_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                ],
                createdRow: function(row, data){

                    if (1 == data.xstyle) {

                        $(row).addClass('table-row-1').find('td.title-row').addClass('title-row-1')

                    } else if (2 == data.xstyle) {

                        $(row).addClass('table-row-2').find('td.title-row').addClass('title-row-2')

                    } else if (3 == data.xstyle) {

                        $(row).addClass('table-row-3').find('td.title-row').addClass('title-row-3')

                    } else if (4 == data.xstyle) {

                        $(row).addClass('table-row-4').find('td.title-row').addClass('title-row-4')

                    } else if (5 == data.xstyle) {

                        $(row).addClass('table-row-5').find('td.title-row').addClass('title-row-5')

                    } else if (6 == data.xstyle) {

                        $(row).addClass('table-row-6').find('td.title-row').addClass('title-row-6')

                    }
                },
            });
            table_rekening_per_kegiatan.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })

            $('#rekeningPerKegiatanModal').modal('show')
        }

        // Pagu Anggaran Perangkat Daerah
        pagu_anggaran_per_pd = function() {
            if (undefined !== table_pagu_anggaran_per_pd) {
                table_pagu_anggaran_per_pd.destroy()
                table_pagu_anggaran_per_pd.clear().draw();
            }

            table_pagu_anggaran_per_pd = $('table#table_pagu_anggaran_per_pd').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: true,
                processing: true,
                serverSide: true,
                paging: true,
                info: true,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                ajax: {
                    url: "{{ route('eis.anggaran.pagu-anggaran-per-rekening') }}",
                    data: {
                        koderekening: 5
                    }
                },
                drawCallback: function(settings) {
                    $('table#table_pagu_anggaran_per_pd').off('click', '.belanja-per-skpd-trigger');
                    $('table#table_pagu_anggaran_per_pd').on('click', '.belanja-per-skpd-trigger', function(e) {
                        e.preventDefault();
                        let data = table_pagu_anggaran_per_pd.row($(this).closest('tr')).data();
                        
                        $('#dataBelanjaPerSkpdLabel').html('<i class="fas fa-chart-bar"></i> ' + data.urai)
                        belanja_per_skpd(data)
                        $('#dataBelanjaPerSkpdModal').modal('show')

                        kurva_s('chart_progres_skpd', data.kode)
                    });
                },
                columns: [
                    {
                        data: "nomor",
                        width: "5%",
                        class: 'title-row fixed-side text-center'
                    },
                    {
                        data: "urai",
                        width: "30%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "pagu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "pagu_p",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "bobot",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_keu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "real_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                ],
                createdRow: function(row, data){
                    if (true == data.is_click) {
                        $(row).addClass('belanja-per-skpd-trigger').addClass('cursor-pointer').addClass('text-info')
                        $(row).find('td').attr('title', 'Klik untuk menampilkan detail ' + data.urai)
                        $(row).find('td').attr('data-toggle', 'tooltip')
                    }
                },
            });
            table_pagu_anggaran_per_pd.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        belanja_per_skpd = function(data){
            if (undefined !== table_belanja_per_skpd) {
                table_belanja_per_skpd.destroy()
                table_belanja_per_skpd.clear().draw();
            }

            table_belanja_per_skpd = $('table#table_belanja_per_skpd').DataTable({
                responsive: true,
                searching: true,
                autoWidth: true,
                ordering: false,
                processing: true,
                serverSide: true,
                paging: false,
                info: false,
                aLengthMenu: [
                    [5, 10, 25, 50, 100, 250, 500, -1],
                    [5, 10, 25, 50, 100, 250, 500, "All"]
                ],
                pageLength: 25,
                ajax: {
                    url: "{{ route('eis.anggaran.belanja') }}",
                    data: {
                        kodeskpd: data.kode
                    }
                },
                columns: [
                    {
                        data: "nomor",
                        width: "5%",
                        class: 'title-row fixed-side text-center'
                    },
                    {
                        data: "urai",
                        width: "30%",
                        class: 'title-row fixed-side'
                    },
                    {
                        data: "pagu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "pagu_p",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "bobot",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_keu",
                        width: "15%",
                        class: 'fixed-side text-end'
                    },
                    {
                        data: "real_keu_pr",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                    {
                        data: "real_fis_ttb",
                        width: "5%",
                        class: 'fixed-side text-center'
                    },
                ],
                createdRow: function(row, data){

                    if (1 == data.xstyle) {

                        $(row).addClass('table-row-1').find('td.title-row').addClass('title-row-1')

                    } else if (2 == data.xstyle) {

                        $(row).addClass('table-row-2').find('td.title-row').addClass('title-row-2')

                    } else if (3 == data.xstyle) {

                        $(row).addClass('table-row-3').find('td.title-row').addClass('title-row-3')

                    } else if (4 == data.xstyle) {

                        $(row).addClass('table-row-4').find('td.title-row').addClass('title-row-4')

                    } else if (5 == data.xstyle) {

                        $(row).addClass('table-row-5').find('td.title-row').addClass('title-row-5')

                    } else if (6 == data.xstyle) {

                        $(row).addClass('table-row-6').find('td.title-row').addClass('title-row-6')

                    }
                },
            });
            table_belanja_per_skpd.on('draw', function() {
                $('[data-toggle="tooltip"]').tooltip()
            })
        }

        kurva_s = function (chartElementId, kodeskpd = null) {
            $.ajax({
                url: "{{ route('eis.anggaran.kurva-s') }}",
                data: { kodeskpd: kodeskpd },
                success: function (result) {
                    $('#' + chartElementId + ' .spinner-border').remove(); // Remove spinner from the specified element
                    
                    // Get data from the response
                    const responseData = result.data;

                    const processData = (key) =>
                        responseData[key]?.map((value) => parseFloat(value).toFixed(2)) || [];

                    const targetfisik = processData("targetfisik"),
                        targetkeu = processData("targetkeu_pr"),
                        realfisik = processData("realfisik"),
                        realkeu = processData("realkeu_pr");

                    const chart_progresskpd = echarts.init(
                        document.getElementById(chartElementId) // Initialize chart in the specified element
                    );

                    const createSeries = (name, data, color) => ({
                        name,
                        type: "line",
                        data,
                        markPoint: {
                            data: [
                                { type: "max", name: "Max" },
                                { type: "min", name: "Min" },
                            ],
                        },
                        lineStyle: {
                            normal: {
                                width: 3,
                                shadowColor: "rgba(0,0,0,0.1)",
                                shadowBlur: 10,
                                shadowOffsetY: 10,
                            },
                        },
                        itemStyle: {
                            color,
                        },
                    });

                    const chart_progresskpd_option = {
                        grid: {
                            left: "1%",
                            right: "2%",
                            bottom: "3%",
                            containLabel: true,
                        },
                        tooltip: { trigger: "axis" },
                        legend: {
                            data: [
                                "Target Fisik",
                                "Target Keuangan",
                                "Realisasi Fisik",
                                "Realisasi Keuangan",
                            ],
                        },
                        color: ["#e83e8c", "#7460ee", "#4fc3f7", "#39c449"],
                        calculable: true,
                        xAxis: [
                            {
                                type: "category",
                                boundaryGap: false,
                                data: responseData.bulan,
                            },
                        ],
                        yAxis: [
                            {
                                type: "value",
                                axisLabel: { formatter: "{value}%" },
                            },
                        ],
                        series: [
                            createSeries("Target Fisik", targetfisik, "#e83e8c"),
                            createSeries("Target Keuangan", targetkeu, "#7460ee"),
                            createSeries("Realisasi Fisik", realfisik, "#4fc3f7"),
                            createSeries("Realisasi Keuangan", realkeu, "#39c449"),
                        ],
                    };

                    chart_progresskpd.setOption(chart_progresskpd_option);

                    const resizeChart = () => chart_progresskpd.resize();

                    $(document).ready(resizeChart);
                    $(window).on("resize", resizeChart);
                    $(".sidebartoggler").on("click", resizeChart);
                },
            });
        };

        chart_belanja_bidang = function (chartElementId, kodeskpd = null) {
            $.ajax({
                url: "{{ route('eis.anggaran.chart-bidang') }}",
                data: { kodeskpd: kodeskpd },
                success: function (result) {
                    $('#' + chartElementId + ' .spinner-border').remove(); // Remove spinner
                    
                    const responseData = result.data;
                    let chart_data = [];

                    responseData.map(function(item) {
                        chart_data.push([
                            item.full_bidang, parseFloat(item.pagu)
                        ]);
                    });

                    let chart_bidang = Highcharts.chart(chartElementId, {
                        chart: {
                            type: 'pie',
                            options3d: {
                                enabled: true,
                                alpha: 45
                            }
                        },
                        title: {
                            text: ''
                        },
                        subtitle: {
                            text: ''
                        },
                        tooltip: {
                            trigger: 'item',
                            formatter: function () {
                                return this.point.name + '<br>Rp. ' + money(this.y) + ' (' + this.percentage.toFixed(2) + '%)';
                            }
                        },
                        plotOptions: {
                            pie: {
                                innerSize: 100,
                                depth: 45,
                                size: '80%',
                                dataLabels: {
                                    enabled: true,
                                    style: {
                                        fontSize: '8px',
                                        fontWeight: 'bold'
                                    },
                                    allowOverlap: false, // Hindari tumpang tindih
                                    formatter: function () {
                                        return this.point.name.length > 25 
                                            ? this.point.name.substring(0, 25) + '...' 
                                            : this.point.name;
                                    },
                                }
                            }
                        },
                        series: [{
                            name: 'Pagu',
                            data: chart_data
                        }],
                        credits: {
                            enabled: false
                        }
                    });

                    chart_bidang_resize = function() {
                        setTimeout(function() {
                            chart_bidang.reflow();
                        }, 500);
                    }

                    $(window).on('resize', chart_bidang_resize);
                    $('.sidebartoggler').on('click', chart_bidang_resize);
                },
            });
        };

    </script>
@endsection

