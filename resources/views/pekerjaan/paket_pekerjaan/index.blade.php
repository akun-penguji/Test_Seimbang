@extends('layouts.app')


@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-4">
                                    <div class="d-flex flex-wrap">
                                        <div>
                                            <h5 class="card-title">Paket Pekerjaan</h5>
                                            <p class="card-title-desc">Data Paket Pekerjaan</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="d-flex flex-wrap justify-content-end">
                                        @if(Auth::user()->hasRole(['root', 'admin', 'ppk', 'pptk']))
                                        <button type="button" class="btn btn-soft-success btn-rounded me-2" id="tanda_paket_selesai" style="display: none;"><i class="fas fa-check"></i>Tandai Paket Telah Selesai</button>
                                        @endif

                                        @if(Auth::user()->hasRole(['root', 'admin']))
                                        <button type="button" class="btn btn-soft-primary btn-rounded me-2" id="set_ppk_pptk_trigger" style="display: none;"><i class="fas fa-edit"></i>Set PPK dan PPTK</button>
                                        @endif

                                        @can('pekerjaan.paket.pengaturan.update-rules')
                                        <button type="button" class="btn btn-primary btn-rounded me-2" id="pengaturanPaket"><i class="fas fa-cogs"></i> Pengaturan</button>
                                        @endcan
                                        
                                        @can('pekerjaan.paket.store')
                                        <button type="button" class="btn btn-success btn-rounded" id="tambahPaketPekerjaan"><i class="fas fa-pencil-alt"></i> Tambah Paket Pekerjaan</button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
						</div>

                        @if(Auth::user()->hasRole(['root', 'admin']))
                        <div class="col-md-12">
                            <div class="alert alert-primary d-flex align-items-center" role="alert">
                                <div>
                                    <i class=" fas fa-info-circle"></i> 
                                    Kepada pengguna aplikasi, untuk menetapkan bahwa paket pekerjaan telah selesai serta melakukan penugasan PPK dan PPTK, silakan centang paket pekerjaan yang dimaksud, kemudian tekan tombol yang tersedia di bagian atas, sejajar dengan tombol 'Tambah'.
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <div class="col-md-12 mb-4">
                            <div class="accordion" id="accordionPanelsStayOpenFilter">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                                    <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                                        <i class="fas fa-filter"></i> Filter Data Paket Pekerjaan
                                    </button>
                                  </h2>
                                  <div id="panelsStayOpen-collapseFilter" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-filter">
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
                                                    <label for="fil_jenispengadaan">Jenis Pengadaan</label>
                                                    <select class="form-control" id="fil_jenispengadaan"
                                                        name="fil_jenispengadaan"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_metodepengadaan">Metode Pengadaan</label>
                                                    <select class="form-control" id="fil_metodepengadaan"
                                                        name="fil_metodepengadaan"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_sumberdana">Sumber Dana</label>
                                                    <select class="form-control" id="fil_sumberdana"
                                                        name="fil_sumberdana"
                                                        style="width: 100%; height:36px;"></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_tags">Tags</label>
                                                    <select name="fil_tags[]" class="form-control custom-select" style="width: 100%; height:36px;" id="fil_tags" multiple></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_indikator">Indikator Prioritas Derah</label>
                                                    <select name="fil_indikator[]" class="form-control custom-select" style="width: 100%; height:36px;" id="fil_indikator" multiple></select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label class="form-label d-block mb-2">Rentang Pagu</label>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="check_range_pagu" id="filter_1" value="lt_0" checked>
                                                        <label class="form-check-label" for="filter_1">Semua Pagu</label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="check_range_pagu" id="filter_2" value="lt_1">
                                                        <label class="form-check-label" for="filter_2">Kurang dari 1 M</label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="check_range_pagu" id="filter_3" value="1_100">
                                                        <label class="form-check-label" for="filter_3">1 M – 100 M</label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="check_range_pagu" id="filter_4" value="100_300">
                                                        <label class="form-check-label" for="filter_4">100 M – 300 M</label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="check_range_pagu" id="filter_5" value="gt_300">
                                                        <label class="form-check-label" for="filter_5">Lebih dari 300 M</label>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <input type="text" name="range_pagu" id="range_pagu" >
                                                </div>
                                            </div>

                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label class="form-label d-block mb-2">Status Paket</label>

                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_status_semua" name="status_paket" value="semua" checked>
                                                        <label class="form-check-label" for="fil_status_semua">
                                                            Semua
                                                        </label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_status_selesai" name="status_paket" value="1">
                                                        <label class="form-check-label" for="fil_status_selesai">
                                                            Selesai
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_status_belum_selesai" name="status_paket" value="0">
                                                        <label class="form-check-label" for="fil_status_belum_selesai">
                                                            Belum Selesai
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label class="form-label d-block mb-2">Integrasi</label>

                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_semua" name="link_integrasi" value="semua" checked>
                                                        <label class="form-check-label" for="fil_semua">
                                                            Semua
                                                        </label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_spse" name="link_integrasi" value="spse">
                                                        <label class="form-check-label" for="fil_spse">
                                                            SPSE
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_epurchasing" name="link_integrasi" value="epurchasing">
                                                        <label class="form-check-label" for="fil_epurchasing">
                                                            e-Purchasing v5
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_epurchasingv6" name="link_integrasi" value="epurchasingv6">
                                                        <label class="form-check-label" for="fil_epurchasingv6">
                                                            e-Purchasing v6
                                                        </label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_pencatatan_non_tender" name="link_integrasi" value="pencatatan_non_tender">
                                                        <label class="form-check-label" for="fil_pencatatan_non_tender">
                                                            Pencatatan Non Tender
                                                        </label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input type="radio" class="form-check-input" id="fil_pencatatan_swakelola" name="link_integrasi" value="pencatatan_swakelola">
                                                        <label class="form-check-label" for="fil_pencatatan_swakelola">
                                                            Pencatatan Swakelola
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            @if(Auth::user()->hasRole(['root', 'admin']))
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label for="fil_ppk">Pejabat Pembuat Komitmen</label>
                                                    <select name="ppk[]" class="form-control custom-select" style="width: 100%; height:36px;" id="fil_ppk" multiple></select>
                                                </div>
                                            </div>
                                            @endif

                                            <div class="col-md-6 mt-2">
                                                <div class="form-group">
                                                    <label class="form-label d-block mb-2">Temuan Ketidaksesuaian Data</label>

                                                    <div class="form-check form-check-inline">
                                                        <input type="checkbox" class="form-check-input permasalahan-checkbox" id="fil_subkegiatan_tidak_sesuai" name="temuan_data[]" value="pagu_subkegiatan">
                                                        <label class="form-check-label" for="fil_subkegiatan_tidak_sesuai">
                                                            Pagu Sub Kegiaatan
                                                        </label>
                                                    </div>
                                                    
                                                    <div class="form-check form-check-inline">
                                                        <input type="checkbox" class="form-check-input permasalahan-checkbox" id="fil_pagu_paket_tidak_sesuai" name="temuan_data[]" value="pagu_paket">
                                                        <label class="form-check-label" for="fil_pagu_paket_tidak_sesuai">
                                                            Pagu Paket
                                                        </label>
                                                    </div>
                                                    
                                                    <div class="form-check form-check-inline">
                                                        <input type="checkbox" class="form-check-input permasalahan-checkbox" id="fil_kode_rup_tidak_sesuai" name="temuan_data[]" value="kode_rup">
                                                        <label class="form-check-label" for="fil_kode_rup_tidak_sesuai">
                                                            Kode RUP
                                                        </label>
                                                    </div>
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
                                    <table class="table table-bordered display" width="100%" id="table_paket_pekerjaan">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th rowspan="3">
                                                    <label>
                                                      <input type="checkbox" class="select-checkbox form-check-input">
                                                      <span class="sr-only">Check All</span>
                                                    </label>
                                                </th>
                                                <th rowspan="3" class="align-middle fw-bold">Aksi</th>
                                                <th rowspan="3" class="align-middle fw-bold">No</th>
                                                <th rowspan="3" class="align-middle fw-bold">Paket</th>
                                                <th rowspan="3" class="align-middle fw-bold">Pagu (Rp)</th>
                                                <th colspan="3" class="align-middle fw-bold border-end">Progres Target</th>
                                                <th colspan="3" class="align-middle fw-bold">Progres Realisasi</th>
                                            </tr>
                                            <tr>
                                                <th rowspan="2" class="align-middle fw-bold border-end">Fisik (%)</th>
                                                <th colspan="2" class="align-middle fw-bold border-end">Keuangan</th>
                                                <th rowspan="2" class="align-middle fw-bold border-end">Fisik (%)</th>
                                                <th colspan="2" class="align-middle fw-bold">Keuangan (SP2D)</th>
                                            </tr>
                                            <tr>
                                                <th class="align-middle fw-bold border-end">(%)</th>
                                                <th class="align-middle fw-bold border-end">(Rp)</th>
                                                <th class="align-middle fw-bold border-end">(%)</th>
                                                <th class="align-middle fw-bold">(Rp)</th>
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

{{-- Pengaturan --}}
@include('pekerjaan.paket_pekerjaan.modal_pengaturan')

{{-- Tambah Paket --}}
@include('pekerjaan.paket_pekerjaan.tambah_paket.modal_tambah_paket')

{{-- Ubah Paket --}}
@include('pekerjaan.paket_pekerjaan.ubah_paket.modal_ubah_paket')

{{-- Detail Paket --}}
@include('pekerjaan.paket_pekerjaan.modal_detail_paket')

{{-- QRCode --}}
@include('pekerjaan.paket_pekerjaan.modal_qrcode')

{{-- SP2D --}}
@include('pekerjaan.paket_pekerjaan.sp2d.modal_sp2d')
@include('pekerjaan.paket_pekerjaan.sp2d.modal_detail_sp2d')
@include('pekerjaan.paket_pekerjaan.sp2d.modal_link_sp2d')

{{-- Progres --}}
@include('pekerjaan.paket_pekerjaan.modal_progres_fis_keu')

{{-- Pelaksanaan --}}
@include('pekerjaan.paket_pekerjaan.pelaksanaan.modal_pelaksanaan_paket')

{{-- Penyelesaian --}}
@include('pekerjaan.paket_pekerjaan.penyelesaian.modal_penyelesaian_paket')

{{-- Titik Koordinas --}}
@include('pekerjaan.paket_pekerjaan.koordinat.modal_titik_koordinat')

{{-- Dokumen Pendukung --}}
@include('pekerjaan.paket_pekerjaan.dokumen_pendukung.dokumen_pendukung')

{{-- Laporan Lapangan --}}
@include('pekerjaan.paket_pekerjaan.laporan_lapangan.modal_laporan_lapangan')

{{-- Set PPK dan PPTK --}}
@include('pekerjaan.paket_pekerjaan.modal_set_ppk_pptk')

{{-- Integrasi --}}
@include('pekerjaan.paket_pekerjaan.integrasi.detail_pencatatan_non_tender')
@include('pekerjaan.paket_pekerjaan.integrasi.detail_pencatatan_swakelola')
@include('pekerjaan.paket_pekerjaan.integrasi.detail_purchasing')
@include('pekerjaan.paket_pekerjaan.integrasi.detail_epurchasingv6')
@include('pekerjaan.paket_pekerjaan.integrasi.detail_spse')

@endsection


@section('scripts')
<script>
    function _showLoading() {
        Pace.start();
        Swal.fire({
            title: 'Memuat...',
            text: 'Mohon tunggu sebentar...',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }
    function _hideLoading() {
        Pace.stop();
        Swal.close();
    }
</script>

<script>
    let table_paket_pekerjaan,
        table_sp2d_belum_terhubung,
        table_sp2d_telah_terhubung,
        table_dokumenpendukung,
        tables_pengaturan_rules,
        table_laporan_lapangan,
        chart_progres,
        detail_map = null,
        edit_map = null,
        table_paket_pekerjaan_selected = 0;

    $(function() {
        $('#fil_program, #fil_kegiatan, #fil_subkegiatan').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        $('#tambahPaketPekerjaan').on('click', function(){
            tambah_paket_pekerjaan()
        })
        
        $('#pengaturanPaket').on('click', function(){
            pengaturan_paket()
        })

        tippy(".tippy-btn");
        tippy("#infoJadwal", {
            html: document.querySelector("#feature__html"),
            arrow: true,
            animation: "fade",
        });

        fil_perangkat_daerah()
        fil_sumberdana()
        fil_jenispengadaan()
        fil_metodepengadaan()
        fil_tag()
        fil_indikator()

        @if(Auth::user()->hasRole(['root', 'admin']))
        fil_ppk()
        @endif

        loadData()

        $('#table_paket_pekerjaan').on('change', 'th input[type="checkbox"]', function () {
            const isChecked = $(this).is(':checked');
            $('#table_paket_pekerjaan tbody input.dt-checkboxes').prop('checked', isChecked).trigger('change');
        });

        $('#table_paket_pekerjaan tbody').on('change', 'input.dt-checkboxes', function () {
            updateTandaPaketSelesai();
            setPpkPptk_f();
        });


        $('#tanda_paket_selesai').on('click', function(){
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menandai paket ini sebagai selesai?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Selesai',
                cancelButtonText: 'Batal'
                }).then((result) => {
                if(result.isConfirmed){
                    // Ubah tampilan tombol menjadi loading
                    var $btn = $(this);
                    $btn.prop('disabled', true);
                    $btn.html('<i class="fas fa-spinner fa-spin"></i> Sedang Memproses...');
                    paket_selesai();
                }
            });
        })
        
        $('#set_ppk_pptk_trigger').on('click', function () {
            setPpkPptk()
        });

        $('input[name=link_integrasi]').off('change').change(function(){
			table_paket_pekerjaan.ajax.reload(null, false);
		})
        
        $('input[name=status_paket]').off('change').change(function(){
			table_paket_pekerjaan.ajax.reload(null, false);
		})

        $('input.permasalahan-checkbox').off('change').change(function(){
           table_paket_pekerjaan.ajax.reload(null, false);
        });

    })

    $(document).ready(function () {
        // 0. (Opsional) Pastikan hanya filter_1 checked
        $('input[name="check_range_pagu"]').prop('checked', false);
        $('#filter_1').prop('checked', true);

        // cari wrapper slider untuk hide/show
        var $range   = $("#range_pagu"),
            $wrapper = $range.closest(".form-group");

        // 1. Inisialisasi Ion.RangeSlider
        $range.ionRangeSlider({
            skin: "flat",
            type: "double",
            grid: true,
            min: 0,
            max: 500000000000,
            from: 300000000000,
            to: 500000000000,
            step: 1000000000,
            prettify: function (num) {
                if (num >= 1e9) return "Rp " + (num / 1e9).toFixed(1) + " M";
                return "Rp " + (num / 1e6).toFixed(0) + " Jt";
            },
            onFinish: function (data) {
                // Reload table hanya saat user selesai geser slider
                table_paket_pekerjaan.ajax.reload(null, false);
            }
        });

        // 2. Ambil instance & batas
        var slider = $range.data("ionRangeSlider"),
            minVal = slider.options.min,
            maxVal = slider.options.max;

        // 3. Handler radio change
        $('input[name="check_range_pagu"]').on("change", function () {
            var v = this.value, from, to, min, max, step;

            if (v === "lt_0") {
                table_paket_pekerjaan.ajax.reload(null, false);
                // Semua Pagu → sembunyikan slider
                $wrapper.hide();
                return;
            }

            // pilihan lain → tampilkan slider
            $wrapper.show();

            switch (v) {
                case "lt_1":
                    step = 1000000;
                    min = minVal;
                    max = 1e9;
                    from = minVal;
                    to = 1e9;
                    break;
                case "1_100":
                    step = 1000000000;
                    min = 1e9;
                    max = 100e9;
                    from = 1e9;
                    to = 100e9;
                    break;
                case "100_300":
                    step = 1000000000;
                    min = 100e9;
                    max = 300e9;
                    from = 100e9;
                    to = 300e9;
                    break;
                case "gt_300":
                    step = 1000000000;
                    min = 300e9;
                    max = maxVal;
                    from = 300e9;
                    to = maxVal;
                    break;
            }

            slider.update({ step: step, min: min, max: max, from: from, to: to });
            table_paket_pekerjaan.ajax.reload(null, false);
        });

        // 4. Trigger awal untuk menerapkan default
        $('input[name="check_range_pagu"]:checked').trigger("change");
    });

    function updateTandaPaketSelesai() {
        var selectedCount = $("table#table_paket_pekerjaan tbody input.dt-checkboxes:checked").length;
        $('button#tanda_paket_selesai').toggle(selectedCount > 0);
    }
    
    function setPpkPptk_f() {
        var selectedCount = $("table#table_paket_pekerjaan tbody input.dt-checkboxes:checked").length;
        $('button#set_ppk_pptk_trigger').toggle(selectedCount > 0);
    }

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

            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_program').val(null).trigger('change'); 
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_program, #fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_paket_pekerjaan.ajax.reload(null, false);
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

            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_kegiatan').val(null).trigger('change');
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_kegiatan, #fil_subkegiatan').prop('disabled', true);

            table_paket_pekerjaan.ajax.reload(null, false);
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

            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            $('#fil_subkegiatan').val(null).trigger('change'); 
            $('#fil_subkegiatan').prop('disabled', true);

            table_paket_pekerjaan.ajax.reload(null, false);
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
            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_jenispengadaan = function() {
        $('select#fil_jenispengadaan').select2({
            placeholder: 'Pilih Jenis Pengadaan',
            allowClear: true,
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
                                id: item.kodejenispengadaan,
                                text: item.uraijenispengadaan
                            };
                        })
                    };
                },
                cache: true
            }
        }).off('select2:select').on('select2:select', function(e) {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_metodepengadaan = function() {
        $('select#fil_metodepengadaan').select2({
            placeholder: 'Pilih Metode Pengadaan',
            allowClear: true,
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
                                id: child_index,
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
            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_sumberdana = function() {
        $('select#fil_sumberdana').select2({
            placeholder: 'Pilih Sumber Dana',
            allowClear: true,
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
                                id: item.kodesumberdana,
                                text: item.uraisumberdana
                            };
                        })
                    };
                },
                cache: true
            }
        }).off('select2:select').on('select2:select', function(e) {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_tag = function(){
        $('select#fil_tags').select2({
            placeholder: 'Pilih Tag',
            allowClear: true,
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
                                        id: child.id,
                                        text: child.text
                                    };
                                })
                            };
                        })
                    };
                },
                cache: true
            }
        }).off('select2:select').on('select2:select', function(e) {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).val(null).trigger('change');
    }

    fil_indikator = function() {
        $('select#fil_indikator').select2({
            placeholder: 'Pilih Indikator',
            allowClear: true,
            multiple: true,
            ajax: {
                url: "{{ route('pekerjaan.paket.list-indikator') }}",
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
                                id: item.id,
                                text: item.uraian
                            };
                        })
                    };
                },
                cache: true
            }
        }).off('select2:select').on('select2:select', function(e) {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).off('select2:unselect').on('select2:unselect', function() {
            table_paket_pekerjaan.ajax.reload(null, false);
        }).val(null).trigger('change');
    };

    fil_ppk = function () {
        $('select#fil_ppk').select2({
            placeholder: 'Pilih Pejabat Pembuat Komitmen',
            allowClear: true,
            multiple: true,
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
        })
        .off('select2:select').on('select2:select', function (e) {
            table_paket_pekerjaan.ajax.reload(null, false);
        })
        .off('select2:unselect').on('select2:unselect', function () {
            table_paket_pekerjaan.ajax.reload(null, false);
        })
        .val(null).trigger('change');
    };

    // Section Tabel Pekerjaan
    loadData = function() {
        if (undefined !== table_paket_pekerjaan) {
            table_paket_pekerjaan.destroy()
            table_paket_pekerjaan.clear().draw();
        }

        table_paket_pekerjaan = $('table#table_paket_pekerjaan').DataTable({
            responsive: false,
            searching: true,
            search: {
                return: true,
                regex: true
            },
            searchDelay: 3000,
            autoWidth: false,
            ordering: true,
            processing: true,
            serverSide: true,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500, -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: 25,
            select: {
                style: 'multi'  // Memungkinkan pemilihan banyak baris
            },
            ajax: {
                url: "{{ route('pekerjaan.paket.data') }}",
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
                    
                    if ($('#fil_jenispengadaan').val()) {
                        d.jenispengadaan = $('#fil_jenispengadaan').val()
                    }

                    if ($('#fil_metodepengadaan').val()) {
                        d.metodepengadaan = $('#fil_metodepengadaan').val()
                    }

                    if ($('#fil_sumberdana').val()) {
                        d.kodesumberdana = $('#fil_sumberdana').val()
                    }
                    
                    if ($('#fil_tags').val()) {
                        d.tags = $('#fil_tags').val()
                    }
                    
                    const checkedPagu = $('input[name="check_range_pagu"]:checked').val();
                    if (checkedPagu != "lt_0" && $('#range_pagu').val()) {
                        d.range_pagu = $('#range_pagu').val();
                    }

                    if ($('#fil_indikator').val()) {
                        d.indikator = $('#fil_indikator').val(); 
                    }
                    
                    if ($('#fil_ppk').val()) {
                        d.ppk = $('#fil_ppk').val(); 
                    }
                    
                    if ($('input[name=link_integrasi]:checked').val()) {
                        d.integrasi = $('input[name=link_integrasi]:checked').val()
                    }
                    
                    if ($('input[name=status_paket]:checked').val()) {
                        d.status_paket = $('input[name=status_paket]:checked').val()
                    }

                    d.temuan_data = [];
                    $('input[name="temuan_data[]"]:checked').each(function() {
                        d.temuan_data.push($(this).val());
                    });
                }
            },
            order: [[2, 'asc']],
            rowGroup: {
                startRender: function (rows, group, level) {
                    // Tambah di level 1 (program)
                    if (level === 2) {
                        var data = rows.data();
                        let urai_program_prioritas = data[0]?.urai_program_prioritas ?? '[]';
                        let badge = '';

                        try {
                            let arr = urai_program_prioritas;
                            if (arr.length > 0) {
                                badge = arr.map(item => `<span class="text-info me-1"># ${item}</span>`).join(' <br>');
                            } else {
                                badge = `<span class="text-muted">Tidak ada indikator prioritas daerah</span>`;
                            }
                        } catch (e) {
                            badge = `<span class="text-muted">Format tidak valid</span>`;
                        }

                        if(urai_program_prioritas.length){
                            return $('<tr/>')
                                .append('<th colspan="9">' + group + '<br>' + badge + '</th>')
                                .append('<th colspan="2"> Mendukung ' + urai_program_prioritas.length + ' Indikator Prioritas Daerah</th>');
                        }else{
                            return $('<tr/>')
                                .append('<th colspan="11">' + group + '<br>' + badge + '</th>');
                        }
                    }

                    if (level === 4) { 
                        var data = rows.data();

                        var total_paket_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_jumlahpaket) || 0);
                        }, 0);
                        
                        var pagu_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_pagu) || 0);
                        }, 0);
                        
                        var pagu_digunakan_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_pagu_digunakan) || 0);
                        }, 0);
                        
                        var sisa_pagu_sub_keg = data.reduce(function(max, row) {
                            let sisa = parseFloat(row.sk_pagu_sisa) || 0;
                            return sisa > max ? sisa : max; 
                        }, -Infinity);

                        var target_keu_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_targetkeu) || 0);
                        }, 0);
                        target_keu_sub_keg = Math.round(target_keu_sub_keg * 100) / 100;

                        var target_keu_pr_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_targetkeu_pr) || 0);
                        }, 0);
                        target_keu_pr_sub_keg = Math.round(target_keu_pr_sub_keg * 100) / 100;

                        var target_fisik_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_targetfisik) || 0);
                        }, 0);
                        target_fisik_sub_keg = Math.round(target_fisik_sub_keg * 100) / 100;

                        var realkeu_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_realkeu) || 0);
                        }, 0);
                        
                        realkeu_sub_keg = Math.round(realkeu_sub_keg * 100) / 100;

                        var realfisik_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_realfisik) || 0);
                        }, 0);
                        realfisik_sub_keg = Math.round(realfisik_sub_keg * 100) / 100;

                        var realkeu_pr_sub_keg = data.reduce(function(max, row) {
                            return Math.max(max, parseFloat(row.sk_realkeu_pr) || 0);
                        }, 0);
                        realkeu_pr_sub_keg = Math.round(realkeu_pr_sub_keg * 100) / 100;

                        var result = `
                            <th colspan="5">
                                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div>
                                            ${sisa_pagu_sub_keg < 0 ? `
                                                <i 
                                                    class="fas fa-exclamation-triangle text-danger fa-lg blinking-icon" 
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Pagu Kegiatan yang digunakan melebihi batas! Silahkan untuk melakukan penyesuaian pagu sesuai rekening yang telah ditetapkan.">
                                                </i>` : ''
                                            }    
                                        </div>
                                        <div>
                                            <span>${group}</span><br>
                                            <span class="text-info">Pagu (Rp) : ${money(pagu_sub_keg)}</span> | 
                                            <span class="text-info">Pagu Digunakan (Rp) : ${money(pagu_digunakan_sub_keg)}</span> | 
                                            <span class="${sisa_pagu_sub_keg > 0 ? 'text-orange-700' : sisa_pagu_sub_keg < 0 ? 'text-danger' : 'text-info'}">
                                                Sisa Pagu (Rp): ${money(sisa_pagu_sub_keg)}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="font-weight-bold text-end pe-3">
                                        ${numberFormat(total_paket_sub_keg)} Paket
                                    </div>
                                </div>
                            </th>
                        `;

                        return $('<tr class="bg-light"/>')
                            .append(result)
                            .append('<th class="text-center text-dark fw-bold align-middle border-end">' + target_fisik_sub_keg.toFixed(2) + '</th>')
                            .append('<th class="text-center text-dark fw-bold align-middle border-end">' + target_keu_pr_sub_keg.toFixed(2) + '</th>')
                            .append('<th class="text-end text-dark fw-bold align-middle border-end">' + money(target_keu_sub_keg) + '</th>')
                            .append('<th class="text-center text-dark fw-bold align-middle border-end">' + realfisik_sub_keg.toFixed(2) + '</th>')
                            .append('<th class="text-center text-dark fw-bold align-middle border-end">' + realkeu_pr_sub_keg.toFixed(2) + '</th>')
                            .append('<th class="text-end text-dark fw-bold align-middle">' + money(realkeu_sub_keg) + '</th>');
                    }
                    
                    return $('<tr/>').append('<th colspan="11">' + group + '</th>');
                },
                dataSrc: ['uraiskpd', 'uraibidang', 'uraiprogram', 'uraikegiatan', 'uraisubkegiatan'],
            },
            drawCallback: function(settings) {
                $('table#table_paket_pekerjaan tr').on('click', '#detail_paket_trigger', function(e){
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    detail(data, url)
                });

                $('table#table_paket_pekerjaan tr').on('click', '#titik_koordinat_trigger', function(e){
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    var url_2 = $(this).data('url_2')
                    koordinat(data, url, url_2)
                });
                
                $('table#table_paket_pekerjaan tr').on('click', '#edit_paket_trigger', function(e){
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    var url_2 = $(this).data('url_2')
                    ubah_paket_pekerjaan(data, url, url_2)
                });

                $('table#table_paket_pekerjaan tr').on('click', '#pelaksanaan_trigger, .timeline_pelaksanaan', function(e){
                    e.preventDefault();

                    if($(this).data('has_access') !== undefined && $(this).data('has_access') == 0){
                        Swal.fire({
                            title: 'Akses Ditolak',
                            text: 'Anda tidak memiliki hak akses untuk melakukan aksi ini.',
                            icon: 'error',
                        });
                        return false;
                    }

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    var url_2 = $(this).data('url_2')
                    pelaksanaan(data, url, url_2)
                });

                $('table#table_paket_pekerjaan tr').on('click', '#bast_trigger, .timeline_serah_terima', function(e){
                    e.preventDefault();

                    if($(this).data('has_access') !== undefined && $(this).data('has_access') == 0){
                        Swal.fire({
                            title: 'Akses Ditolak',
                            text: 'Anda tidak memiliki hak akses untuk melakukan aksi ini.',
                            icon: 'error',
                        });
                        return false;
                    }

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    var url_2 = $(this).data('url_2')
                    bast(data, url, url_2)
                });

                $('table#table_paket_pekerjaan tr').on('click', '#bap_trigger, .timeline_penyelesaian', function(e){
                    e.preventDefault();

                    if($(this).data('has_access') !== undefined && $(this).data('has_access') == 0){
                        Swal.fire({
                            title: 'Akses Ditolak',
                            text: 'Anda tidak memiliki hak akses untuk melakukan aksi ini.',
                            icon: 'error',
                        });
                        return false;
                    }

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    var url_2 = $(this).data('url_2')
                    bap(data, url, url_2)
                });

                $('table#table_paket_pekerjaan tr').on('click', '#qr_paket_trigger', function(e){
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    qrcode_paket(data, url)
                });
                
                $('table#table_paket_pekerjaan tr').on('click', '#progres_fis_keu_trigger, .timeline_real_fisik', function(e){
                    e.preventDefault();

                    if($(this).data('has_access') !== undefined && $(this).data('has_access') == 0){
                        Swal.fire({
                            title: 'Akses Ditolak',
                            text: 'Anda tidak memiliki hak akses untuk melakukan aksi ini.',
                            icon: 'error',
                        });
                        return false;
                    }

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    progres_fisik_keuangan(data, url)
                });
                
                $('table#table_paket_pekerjaan tr').on('click', '#laporan_lapangan_trigger', function(e){
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var kode = $(this).data('kode')

                    // Buka modal
                    $('div#laporanLapanganModal').modal('show');

                    // Hapus event lama sebelum menambahkan event baru
                    $('div#laporanLapanganModal').off('shown.bs.modal').on('shown.bs.modal', function () {
                        // Jalankan fungsi hanya sekali setiap modal dibuka
                        laporan_lapangan(data, kode);
                    });

                    // Mencegah body scroll terganggu saat modal ditutup
                    $('div#laporanLapanganModal').off('hidden.bs.modal').on('hidden.bs.modal', function () {
                        $('body').addClass('modal-open');
                    });
                });
                
                $('table#table_paket_pekerjaan tr').on('click', '#delete_paket_trigger', function(e){
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    hapus(data, url)
                });
                
                $('table#table_paket_pekerjaan tr').on('click', '#sp2d_trigger, .timeline_real_keu', function(e){
                    e.preventDefault();

                    if($(this).data('has_access') !== undefined && $(this).data('has_access') == 0){
                        Swal.fire({
                            title: 'Akses Ditolak',
                            text: 'Anda tidak memiliki hak akses untuk melakukan aksi ini.',
                            icon: 'error',
                        });
                        return false;
                    }

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var kode = $(this).data('kode')
                    
                    sp2d_belum_terhubung(data, kode);
                    sp2d_telah_terhubung(data, kode);

                    $(document).off('shown.bs.tab', '.tab_sp2d_belum_terhubung, .tab_sp2d_telah_terhubung').on('shown.bs.tab', '.tab_sp2d_belum_terhubung, .tab_sp2d_telah_terhubung', function (e) {
                        var targetTab = $(e.target).attr('href'); 
                        if (targetTab === '#sp2d_belum_terhubung') {
                            sp2d_belum_terhubung(data, kode);
                        } else if (targetTab === '#sp2d_telah_terhubung') {
                            sp2d_telah_terhubung(data, kode);
                        }
                    });

                    $('div#sp2dModal').on('show.bs.modal', function() {
                        $('div#sp2dModal').off('hidden.bs.modal');

                        if ($('body').hasClass('modal-open')) {
                            $('div#sp2dModal').on('hidden.bs.modal', function() {
                                $('body').addClass('modal-open');
                            });
                        }
                    }).modal('show');

                });
                
                $('table#table_paket_pekerjaan tr').on('click', '#dokumen_pendukung_trigger, .timeline_dokumen', function(e){
                    e.preventDefault();

                    if($(this).data('has_access') !== undefined && $(this).data('has_access') == 0){
                        Swal.fire({
                            title: 'Akses Ditolak',
                            text: 'Anda tidak memiliki hak akses untuk melakukan aksi ini.',
                            icon: 'error',
                        });
                        return false;
                    }

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()

                    var kode = $(this).data('kode')

                    // Buka modal
                    $('div#dokumenPendukungModal').modal('show');

                    // Hapus event lama sebelum menambahkan event baru
                    $('div#dokumenPendukungModal').off('shown.bs.modal').on('shown.bs.modal', function () {
                        // Jalankan fungsi hanya sekali setiap modal dibuka
                        ListDokumenPendukung(data, kode);
                    });

                    // Mencegah body scroll terganggu saat modal ditutup
                    $('div#dokumenPendukungModal').off('hidden.bs.modal').on('hidden.bs.modal', function () {
                        $('body').addClass('modal-open');
                    });

                });

                $('table#table_paket_pekerjaan tbody').off('click', '#detail_spse_trigger').on('click', '#detail_spse_trigger', function(e) {
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()
                    detail_spse(data)
                });
                
                $('table#table_paket_pekerjaan tbody').off('click', '#detail_epurchasing_trigger').on('click', '#detail_epurchasing_trigger', function(e) {
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()
                    detail_purchasing(data)
                });
                
                $('table#table_paket_pekerjaan tbody').off('click', '#detail_epurchasingv6_trigger').on('click', '#detail_epurchasingv6_trigger', function(e) {
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()
                    detail_purchasingv6(data)
                });

                $('table#table_paket_pekerjaan tbody').off('click', '#detail_pencatatan_nt_trigger').on('click', '#detail_pencatatan_nt_trigger', function(e) {
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()
                    detail_pencatatan_non_tender(data)
                });

                $('table#table_paket_pekerjaan tbody').off('click', '#detail_pencatatan_sw_trigger').on('click', '#detail_pencatatan_sw_trigger', function(e) {
                    e.preventDefault();

                    let data = table_paket_pekerjaan.row($(this).parents('tr')).data()
                    detail_pencatatan_swakelola(data)
                });
            },
            columns: [
                {
                    data: null,
                    width: "3%",
                    checkboxes: {
                        selectRow: true
                    },
                },
                {
                    data: "action",
                    width: "5%",
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    data: "nomor",
                    width: "5%",
                    class: 'text-center',
                    searchable: false,
                    orderable: false
                },
                {
                    data: "uraipekerjaan",
                    name: "uraipekerjaan",
                    searchable: true,
                    width: "27%",
                    render: function(data, type, row){
                        uraipekerjaan = ``
                        uraipekerjaan += `<span data-toggle="tooltip" title="${data}" >${data}</span>`

                        if(row.status_proyekstrategis){
                            uraipekerjaan += `<span class="text-warning ms-2" data-toggle="tooltip" title="Proyek Strategis"><i class="fas fa-star"></i></span>`
                        }else{
                            uraipekerjaan += ''
                        }
                        
                        if(row.paket_selesai){
                            uraipekerjaan += `<span class="text-success ms-2" data-toggle="tooltip" title="Paket Pekerjaan Telah Selesai"><i class="fas fa-check-double"></i></span> <br>`
                        }else{
                            uraipekerjaan += '<br>'
                        }

                        uraipekerjaan += `<span class="badge bg-primary me-1" data-toggle="tooltip" title="Kode RUP : ${row.kode_rup ? row.kode_rup : '-'}">Kode RUP : ${row.kode_rup ? row.kode_rup : '-'}</span>`

                        uraipekerjaan += `<span class="badge bg-info me-1" data-toggle="tooltip" title="${row.status_pdn == true ? 'PDN' : 'NON PDN'}">${row.status_pdn == true ? 'PDN' : 'NON PDN'}</span>`

                        uraipekerjaan += `<span class="badge bg-purple me-1" data-toggle="tooltip" title="${row.status_ukm == true ? 'UKM' : 'NON UKM'}">${row.status_ukm == true ? 'UKM' : 'NON UKM'}</span>`

                        uraipekerjaan += `<span class="badge bg-success me-1" data-toggle="tooltip" title="${row.uraikabkot}"><i class="fas fa-map-marker-alt"></i> ${row.uraikabkot}</span><br>`

                        if(row.uraijenispengadaan) {
                            uraipekerjaan += `<span class="badge bg-dark me-1" data-toggle="tooltip" title="Jenis Pengadaan : ${row.uraijenispengadaan}"><i class="fas fa-shopping-cart"></i> ${row.uraijenispengadaan}</span>`
                        }

                        if(row.metodepengadaan) {
                            uraipekerjaan += `<span class="badge bg-secondary me-1" data-toggle="tooltip" title="Metode Pengadaan : ${row.metodepengadaan} - ${row.uraimetodepengadaan}"><i class="fas fa-truck"></i> ${row.metodepengadaan} - ${row.uraimetodepengadaan}</span>`
                        }

                        if(row.uraisumberdana) {
                            let sumberdana_formatted = row.uraisumberdana.split(';').join(', ');
                            uraipekerjaan += `<span class="badge bg-danger me-1" data-toggle="tooltip" title="Sumber Dana : ${sumberdana_formatted}"><i class="fas fa-money-bill-wave"></i> ${sumberdana_formatted}</span><br>`
                        } else {
                            uraipekerjaan += `<br>`;
                        }

                        if(row.kode_spse){
                            uraipekerjaan += `<a href="javascript:void(0)" class="badge bg-info me-1 text-white cursor-pointer" id="detail_spse_trigger" data-toggle="tooltip" title=Detail SPSE"><i class="ti-link"></i> ID SPSE : ${row.kode_spse}</a> <br>`
                        }

                        if(row.kode_epurchasing){
                            uraipekerjaan += `<a href="javascript:void(0)" class="badge bg-info me-1 text-white cursor-pointer detail_epurchasing_trigger" id="detail_epurchasing_trigger" data-toggle="tooltip" title=Detail E-Purchasing V5"><i class="ti-link"></i> ID E-Purchasing v5 : ${row.kode_epurchasing_str}</a> <br>`
                        }
                       
                        if(row.kode_epurchasingv6){
                            uraipekerjaan += `<a href="javascript:void(0)" class="badge bg-info me-1 text-white cursor-pointer detail_epurchasingv6_trigger" id="detail_epurchasingv6_trigger" data-toggle="tooltip" title=Detail E-Purchasing V6"><i class="ti-link"></i> ID E-Purchasing V6 : ${row.kode_epurchasingv6_str}</a> <br>`
                        }

                        if(row.kode_pencatatan_non_tender){
                            uraipekerjaan += `<a href="javascript:void(0)" class="badge bg-info me-1 text-white cursor-pointer" id="detail_pencatatan_nt_trigger" data-toggle="tooltip" title=Detail Pencatatan Non Tender"><i class="ti-link"></i> ID Pencatatan Non Tender : ${row.kode_pencatatan_non_tender}</a> <br>`
                        }

                        if(row.kode_pencatatan_swakelola){
                            uraipekerjaan += `<a href="javascript:void(0)" class="badge bg-info me-1 text-white cursor-pointer" id="detail_pencatatan_sw_trigger" data-toggle="tooltip" title=Detail Pencatatan Swakelola"><i class="ti-link"></i> ID Pencatatan Swakelola : ${row.kode_pencatatan_swakelola}</a> <br>`
                        }

                        uraipekerjaan += `<span class="badge bg-secondary me-1" data-toggle="tooltip" title="PPK : ${row.ppk ?? '-'}"><i class="fas fa-user-tie"></i> PPK : ${row.ppk ?? '-'}</span>`
                        uraipekerjaan += `<span class="badge bg-secondary me-1" data-toggle="tooltip" title="PPTK : ${row.pptk ?? '-'}"><i class="fas fa-user-tie"></i> PPTK : ${row.pptk ?? '-'}</span><br>`

                        uraipekerjaan += `<span class="fst-italic fw-bold">${row.taggings}</span>` 
                        
                        uraipekerjaan += row.timeline
                        
                        if (row.lokasi_b && 
                            row.lokasi_b.features && 
                            Array.isArray(row.lokasi_b.features) && 
                            row.lokasi_b.features.length === 0) {
                            
                            uraipekerjaan += `<br> <span class="fst-italic"><i class="fas fa-exclamation-circle text-warning"></i> Koordinat lokasi belum dipetakan</span>`;
                        }
                        
                        if (row.id_rup == null) {
                            uraipekerjaan += `<br> <span class="fst-italic"><i class="fas fa-exclamation-circle text-danger"></i>  Kode sirup tidak ditemukan dalam referensi data Inaproc!</span>`;
                        }

                        uraipekerjaan += `
                            <div class="mt-2 small text-muted border-top pt-2">
                                <i class="fas fa-plus-circle me-1"></i><strong>${row.created ?? '-'}</strong>, ${formatTanggal(row.created_at)} 
                                &nbsp;|&nbsp; 
                                <i class="fas fa-edit me-1"></i><strong>${row.updated ?? '-'}</strong>, ${formatTanggal(row.updated_at)}
                            </div>
                        `;

                        return uraipekerjaan
                    }
                },
                {
                    data: "pagu_p",
                    width: "10%",
                    searchable: true,
                    class: 'text-end',
                    render: function(data, type, row){
                        result = ``

                        if(row.pagu_perlu_penyesuaian){
                            result += `<i class="fas fa-exclamation-triangle text-danger fa-lg blinking-icon" 
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Pagu paket yang digunakan melebihi batas! Silahkan untuk melakukan penyesuaian pagu sesuai rekening yang telah ditetapkan.">
                                        </i>`
                        }

                        result += ` <span>${money(data)}</span>`

                        if(row.metodepengadaan == 'Penyedia'){
                            result += `<br><span class="fw-bold text-primary">Nilai PDN (${numberFormat(row.nilai_pdn,2)}%) <br> ${money(row.nilai_pdn_rp)}</span>`
                        }

                        return result
                    }
                },
                {
                    data: "target_fisik",
                    width: "5%",
                    class: 'text-center border-end',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return numberFormat(data, 2)
                    }
                },
                {
                    data: "target_keuangan_pr",
                    width: "5%",
                    class: 'text-center border-end',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return numberFormat(data, 2)
                    }
                },
                {
                    data: "target_keuangan",
                    width: "10%",
                    class: 'text-end border-end',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return money(data)
                    }
                },
                {
                    data: "realfisik",
                    width: "5%",
                    class: 'text-center border-end',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return numberFormat(data, 2)
                    }
                },
                {
                    data: "realisasi_keuangan_pr",
                    width: "5%",
                    class: 'text-center border-end',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return numberFormat(data,2)
                    }
                },
                {
                    data: "realisasi_keuangan",
                    width: "10%",
                    class: 'text-end',
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row){
                        return money(data)
                    }
                }
            ]
        });
        table_paket_pekerjaan.on('draw', function() {
            $('[data-toggle="tooltip"]').tooltip()
        })

    }

    // Section Tambah Data
    tambah_paket_pekerjaan = function(){
        let form = $('#tambahPaketPekerjaanForm');
        TriggerReset(form)

        $('#add_program, #add_kegiatan, #add_subkegiatan').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        // Kecamatan dan Kabupaten jangan di-disable dulu
        $('#add_kecamatan, #add_kabupaten').select2({
            placeholder: 'Pilih...',
            allowClear: true
        });

        $('div.add_hideifswakelola').hide()
        $('div.add_hidenilaipdn').hide()

        // ===== AMBIL DATA DEFAULT DARI ENV =====
        const defaultProvinceCode = "{{ env('KODE_PROV', '32') }}";
        const defaultProvinceName = "{{ env('URAI_PROV', 'Jawa Barat') }}";
        const defaultCityCode = "{{ env('KODE_KABKOT', '32.05') }}";
        const defaultCityName = "{{ env('URAI_KABKOT', 'Garut') }}";
        
        // Format untuk select2
        const defaultProvinsiId = defaultProvinceCode + '-' + defaultProvinceName.replace(/\s+/g, '');
        const defaultProvinsiText = defaultProvinceCode + ' - ' + defaultProvinceName;
        
        const defaultKabupatenId = defaultCityCode + '-' + defaultCityName.replace(/\s+/g, '');
        const defaultKabupatenText = defaultCityCode + ' - ' + defaultCityName;

        // Perangkat Daerah
        $('select#add_skpd').select2({ 
            placeholder: 'Pilih Perangkat Daerah',
            dropdownParent: $('div#content_tambahPaketPekerjaan'),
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
                                id: item.kodeskpd + '-' + item.uraiskpd,
                                text: item.kodeskpd + ' - ' + item.uraiskpd
                            };
                        })
                    };
                },
                cache: true
            }
        }).val(null).trigger('change');

        // Program
        $('#add_skpd').on('change', function() {
            let kodeskpd = $(this).val();
            $('#add_program').val(null).trigger('change'); 
            $('#add_kegiatan').val(null).trigger('change');
            $('#add_subkegiatan').val(null).trigger('change'); 

            if (kodeskpd) {
                $('#add_program').prop('disabled', false); 

                $('select#add_program').select2({
                    placeholder: 'Pilih Program',
                    allowClear: true,
                    dropdownParent: $('div#content_tambahPaketPekerjaan'),
                    ajax: {
                        url: "{{ route('pekerjaan.paket.list-program') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                kodeskpd: kodeskpd.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        id: item.kodeprogram + '-' + item.uraiprogram,
                                        text: item.kodeprogram + ' - ' + item.uraiprogram,
                                        kodeskpd: item.kodeskpd,
                                        kodebidang: item.kodebidang
                                    };
                                })
                            };
                        },
                        cache: true
                    }
                }).val(null).trigger('change');
            } else {
                $('#add_program, #add_kegiatan, #add_subkegiatan').prop('disabled', true);
            }
        }).val(null).trigger('change');

        // Kegiatan
        $('#add_program').on('change', function() {
            let kodeskpd = $('#add_skpd').val();
            let kodeprogram = $(this).val();
            $('#add_kegiatan').val(null).trigger('change');
            $('#add_subkegiatan').val(null).trigger('change');

            if (kodeprogram) {
                $('#add_kegiatan').prop('disabled', false); 
                $('select#add_kegiatan').select2({
                    placeholder: 'Pilih Kegiatan',
                    allowClear: true,
                    dropdownParent: $('div#content_tambahPaketPekerjaan'),
                    ajax: {
                        url: "{{ route('pekerjaan.paket.list-kegiatan') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                kodeskpd: kodeskpd.split('-')[0],
                                kodebidang: kodeprogram.split('-')[0].substring(0,4),
                                kodeprogram: kodeprogram.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        id: item.kodekegiatan + '-' + item.uraikegiatan,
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
                }).val(null).trigger('change');
            } else {
                $('#add_kegiatan, #add_subkegiatan').prop('disabled', true); 
            }
        }).val(null).trigger('change');

        // Sub Kegiatan
        $('#add_kegiatan').on('change', function() {
            let kodeskpd = $('#add_skpd').val();
            let kodeprogram = $('#add_program').val();
            let kodekegiatan = $(this).val();
            $('#add_subkegiatan').val(null).trigger('change');

            if (kodekegiatan) {
                $('#add_subkegiatan').prop('disabled', false); 

                $('select#add_subkegiatan').select2({
                    placeholder: 'Pilih Sub Kegiatan',
                    allowClear: true,
                    dropdownParent: $('div#content_tambahPaketPekerjaan'),
                    ajax: {
                        url: "{{ route('pekerjaan.paket.list-subkegiatan') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                kodeskpd: kodeskpd.split('-')[0],
                                kodebidang: kodeprogram.split('-')[0].substring(0,4),
                                kodeprogram: kodeprogram.split('-')[0],
                                kodekegiatan: kodekegiatan.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        id: item.kodesubkegiatan + '-' + item.uraisubkegiatan,
                                        text: item.kodesubkegiatan + ' - ' + item.uraisubkegiatan
                                    };
                                })
                            };
                        },
                        cache: true
                    }
                }).val(null).trigger('change');
            } else {
                $('#add_subkegiatan').prop('disabled', true); 
            }
        }).val(null).trigger('change');

        // Jenis Pengadaan
        $('select#add_jenispengadaan').select2({
            placeholder: 'Pilih Jenis Pengadaan',
            allowClear: true,
            dropdownParent: $('div#content_tambahPaketPekerjaan'),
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

        // Metode Pengadaan
        $('select#add_metodepengadaan').select2({
            placeholder: 'Pilih Metode Pengadaan',
            allowClear: true,
            dropdownParent: $('div#content_tambahPaketPekerjaan'),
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
            $('input#add_pradipa_check').prop('checked', false)
            $('input#add_pdn_check').prop('checked', false)
            $('input#add_ukm_check').prop('checked', false)
            $('input#add_dak_check').prop('checked', false)
            
            if (e.params.data.id.split('-')[0] == 'SWA') {
                $('div.add_hideifswakelola').hide()
            } else {
                $('div.add_hideifswakelola').show()
            }
        }).off('select2:unselect').on('select2:unselect', function() {
            $('input#add_pradipa_check').prop('checked', false)
            $('input#add_pdn_check').prop('checked', false)
            $('input#add_ukm_check').prop('checked', false)
            $('input#add_dak_check').prop('checked', false)

            $('div.add_hideifswakelola').hide()
        }).val(null).trigger('change');

        // Sumber Dana
        $('select#add_sumberdana').select2({
            placeholder: 'Pilih Sumber Dana',
            allowClear: true,
            multiple: true,
            closeOnSelect: false,
            dropdownParent: $('div#content_tambahPaketPekerjaan'),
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

        $('button#add_trigger_rekening').on('click', function(){
            let skpd = $('#add_skpd').val();
            let program = $('#add_program').val();
            let kegiatan = $('#add_kegiatan').val();
            let subkegiatan = $('#add_subkegiatan').val();

            if(skpd && program && kegiatan && subkegiatan){
                add_load_rekening(skpd, program, kegiatan, subkegiatan)
            }else{
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Perangkat Daerah, Program, Kegiatan, Sub Kegiatan Silahkan Dilengkapi Dahulu!',
                    icon: 'warning',
                    timer: 3000,
                    confirmButtonText: 'OK'
                });
            }
        })

        // Tanggal Kebutuhan, Pekerjaan, dan Pemilihan
        $('input#add_tanggalkebutuhan').daterangepicker({
            autoApply: true,
            parentEl: 'div#modal_form_addpaket',
            locale: {
                format: 'DD/MM/YYYY'
            }
        }).val(null)

        $('input#add_tanggalpekerjaan').daterangepicker({
            autoApply: true,
            parentEl: 'div#modal_form_addpaket',
            locale: {
                format: 'DD/MM/YYYY'
            }
        }).val(null)

        $('input#add_tanggalpemilihan').daterangepicker({
            autoApply: true,
            parentEl: 'div#modal_form_addpaket',
            locale: {
                format: 'DD/MM/YYYY'
            }
        }).val(null)

        $('input#add_pdn_check').change(function(){
            if($(this).is(':checked')){
                $('div.add_hidenilaipdn').show()
                $('#add_nilai_pdn').val(0).attr('disabled', false)
                $("#add_nilai_pdn").ionRangeSlider({
                    skin: "flat",
                    min: 0,
                    max: 100,
                    from: 0,
                    step: 0.01
                });
            } else {
                $('div.add_hidenilaipdn').hide()
                $("#add_nilai_pdn").ionRangeSlider({
                    skin: "flat",
                    min: 0,
                    max: 100,
                    from: 0,
                    step: 0.01
                });
            }
        })

        // ===== PROVINSI DEFAULT TAPI BISA DIUBAH =====
        $('#add_provinsi').select2({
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
            dropdownParent: $('div#content_tambahPaketPekerjaan'),
            placeholder: 'Pilih Provinsi',
            allowClear: true,
        });

        // Set default provinsi
        let defaultProvinsiOption = new Option(defaultProvinsiText, defaultProvinsiId, true, true);
        $('#add_provinsi').append(defaultProvinsiOption).trigger('change');

        // ===== KABUPATEN DEFAULT TAPI BISA DIUBAH =====
        $('#add_kabupaten').select2({
            ajax: {
                url: "{{ route('pekerjaan.paket.list-kabkot') }}",
                data: function(params) {
                    return {
                        q: params.term || '',
                        edit: '',
                        id_prov: $('#add_provinsi').val() ? $('#add_provinsi').val().split('-')[0] : defaultProvinceCode
                    };
                },
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data.data, function (item) {
                            return {
                                id: item.kodekabkot +'-'+ item.uraikabkot,
                                text: item.kodekabkot +' - '+ item.uraikabkot,
                            }
                        })
                    };
                },
                cache: true
            },
            dropdownParent: $('div#content_tambahPaketPekerjaan'),
            placeholder: 'Pilih Kabupaten / Kota',
            allowClear: true,
        });

        // Set default kabupaten
        setTimeout(function() {
            let defaultKabupatenOption = new Option(defaultKabupatenText, defaultKabupatenId, true, true);
            $('#add_kabupaten').append(defaultKabupatenOption).trigger('change');
        }, 500);

        // ===== KABUPATEN BERUBAH SAAT PROVINSI BERUBAH =====
        $('#add_provinsi').on('change', function() {
            let provinsiId = $(this).val();
            $('#add_kabupaten').val(null).trigger('change');
            $('#add_kecamatan').val(null).trigger('change');

            if (provinsiId) {
                $('#add_kabupaten').prop('disabled', false);
                
                // Refresh data kabupaten
                $('#add_kabupaten').select2({
                    ajax: {
                        url: "{{ route('pekerjaan.paket.list-kabkot') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                id_prov: provinsiId.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function (item) {
                                    return {
                                        id: item.kodekabkot +'-'+ item.uraikabkot,
                                        text: item.kodekabkot +' - '+ item.uraikabkot,
                                    }
                                })
                            };
                        },
                        cache: true
                    },
                    dropdownParent: $('div#content_tambahPaketPekerjaan'),
                    placeholder: 'Pilih Kabupaten / Kota',
                    allowClear: true,
                });
            } else {
                $('#add_kabupaten').prop('disabled', true);
                $('#add_kecamatan').prop('disabled', true);
            }
        });

        // ===== KECAMATAN DENGAN DATA PERTAMA OTOMATIS =====
        $('#add_kecamatan').select2({
            ajax: {
                url: "{{ route('pekerjaan.paket.list-kec') }}",
                data: function(params) {
                    return {
                        q: params.term || '',
                        edit: '',
                        id_prov: $('#add_provinsi').val() ? $('#add_provinsi').val().split('-')[0] : defaultProvinceCode,
                        id_kabkot: $('#add_kabupaten').val() ? $('#add_kabupaten').val().split('-')[0] : defaultCityCode
                    };
                },
                dataType: 'json',
                delay: 250,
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
            dropdownParent: $('div#content_tambahPaketPekerjaan'),
            placeholder: 'Pilih Kecamatan',
            allowClear: true,
            minimumInputLength: 0, // Bisa langsung muncul tanpa mengetik
        });

        // Kecamatan berubah saat kabupaten berubah
        $('#add_kabupaten').on('change', function() {
            let provinsiId = $('#add_provinsi').val();
            let kabupatenId = $(this).val();
            $('#add_kecamatan').val(null).trigger('change');

            if (kabupatenId) {
                $('#add_kecamatan').prop('disabled', false);

                $('#add_kecamatan').select2({
                    ajax: {
                        url: "{{ route('pekerjaan.paket.list-kec') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                id_prov: provinsiId ? provinsiId.split('-')[0] : defaultProvinceCode,
                                id_kabkot: kabupatenId.split('-')[0]
                            };
                        },
                        dataType: 'json',
                        delay: 250,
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
                    dropdownParent: $('div#content_tambahPaketPekerjaan'),
                    placeholder: 'Pilih Kecamatan',
                    allowClear: true,
                    minimumInputLength: 0,
                });
            } else {
                $('#add_kecamatan').prop('disabled', true);
            }
        });

        // Tagging
        $('select#add_tag').select2({
            placeholder: 'Pilih Tag',
            allowClear: true,
            dropdownParent: $('div#content_tambahPaketPekerjaan'),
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

        $('div#tambahPaketPekerjaanModal').on('show.bs.modal', function(){
            $('div#tambahPaketPekerjaanModal').off('hidden.bs.modal')

            if ($('body').hasClass('modal-open')){
                $('div#tambahPaketPekerjaanModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-success').on('xform-success', function(){
            table_paket_pekerjaan.ajax.reload(null, false)
            $('div#tambahPaketPekerjaanModal').modal('hide')
        })
    }

    add_load_rekening = function(skpd, program, kegiatan, subkegiatan){
        let kodeskpd = skpd.split('-')[0];
        let kodeprogram = program.split('-')[0];
        let kodebidang = program.split('-')[0].substring(0,4);
        let kodekegiatan = kegiatan.split('-')[0];
        let kodesubkegiatan = subkegiatan.split('-')[0];

        _showLoading();
        $.ajax({
            url : "{{ route('pekerjaan.paket.list-rekening') }}",
            data : {
                kodeskpd : kodeskpd,
                kodebidang: kodebidang,
                kodeprogram : kodeprogram,
                kodekegiatan : kodekegiatan,
                kodesubkegiatan : kodesubkegiatan
            },
            success: function(res){
                res = res.data;

                let add_rekening_tr = ''
                $.each(res, function(_, item) {

                    let
                        koderekening_id = item.kode.replace(/\./g, '_'),
                        jumlah = money(item.pagu),
                        sisa = money(item.sisa),
                        dipakai_paket_lain = money(item.pagu_paket_lain),
                        disabledAttr = item.sisa == 0 ? 'disabled' : '';

                    add_rekening_tr += '<tr>'
                    add_rekening_tr += '    <td width="35%">'
                    add_rekening_tr += '        <div class="checkbox">'
                    add_rekening_tr += '            <div class="form-check">'
                    add_rekening_tr += '                <input'
                    add_rekening_tr += '                    type="checkbox"'
                    add_rekening_tr += '                    name="rekening_check' + koderekening_id + '"'
                    add_rekening_tr += '                    id="add_rekening_check' + koderekening_id + '"'
                    add_rekening_tr += '                    class="form-check-input add_rekening_check"'
                    add_rekening_tr += '                    koderekening="' + item.kode + '"'
                    add_rekening_tr += '                    add_rekening_id="add_rekening' + koderekening_id + '"'
                    add_rekening_tr += '                    ' + disabledAttr + '>'; 
                    add_rekening_tr += '                <label for="add_rekening_check' + koderekening_id + '" class="form-check-label ms-3">'
                    add_rekening_tr +=                      item.kode + ' - ' + item.urai
                    add_rekening_tr += '                </label>'
                    add_rekening_tr += '            </div>'
                    add_rekening_tr += '        </div>'
                    add_rekening_tr += '    </td>'
                    add_rekening_tr += '    <td class="text-end" width="15%">' + jumlah + '</td>'
                    add_rekening_tr += '    <td class="text-end" width="15%">' + dipakai_paket_lain + '</td>'

                    add_rekening_tr += '    <td class="text-end" width="15%">';
                    add_rekening_tr += '        <label';
                    add_rekening_tr += '            class="cursor-pointer add_sisa_rekening"';
                    add_rekening_tr += '            data-add-rekening-id="add_rekening' + koderekening_id + '"';
                    add_rekening_tr += '            data-add-rekening-check="add_rekening_check' + koderekening_id + '">';
                    add_rekening_tr +=              sisa;
                    add_rekening_tr += '        </label>';
                    add_rekening_tr += '    </td>';

                    add_rekening_tr += '    <td width="20%">'
                    add_rekening_tr += '        <input'
                    add_rekening_tr += '            type="text"'
                    add_rekening_tr += '            name="rekening[' + item.kode + ']"'
                    add_rekening_tr += '            id="add_rekening' + koderekening_id + '"'
                    add_rekening_tr += '            value="0" max="' + item.sisa + '"'
                    add_rekening_tr += '            class="form-control add_rekening text-end">'
                    add_rekening_tr += '    </td>'
                    add_rekening_tr += '</tr>'
                })

                if ('' !== add_rekening_tr) {
                    $('tbody', 'table#add_rekening').html(add_rekening_tr)
                }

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

                        $('input.add_rekening').each( function(){
                            let
                                add_rekening = $(this),
                                money = money_obj(0),
                                input = add_rekening.val(),
                                max_input = add_rekening.attr('max')

                            if (input && max_input > 0) {
                                let dec_input = decimal_format(input)
                                if (parseFloat(dec_input) <= parseFloat(max_input)) {
                                    money = money_obj(dec_input)
                                } else {
                                    money = money_obj(max_input)
                                }
                            }

                            add_rekening.val(money.format())
                            pagu = pagu.add(money)
                        })

                        $('input#add_viewrekening').val(pagu.format())
                    },
                    refresh_rekening_check = function(){
                        let checkeds = []

                        $('input.add_rekening_check').each(function(){

                            let
                                add_rekening_check = $(this),
                                add_rekening = $('input#' + add_rekening_check.attr('add_rekening_id'))

                            if (add_rekening_check.is(':checked')) {

                                add_rekening.attr('disabled', false)

                            } else {

                                add_rekening.val('').attr('disabled', true)
                            }

                            checkeds.push(add_rekening_check.is(':checked'))
                        })

                        if (-1 == $.inArray(false, checkeds)) {

                            if (!$('input#add_all_rekening_check').is(':checked')) {

                                $('input#add_all_rekening_check').prop({checked: true})
                            }
                        } else {

                            if ($('input#add_all_rekening_check').is(':checked')) {

                                $('input#add_all_rekening_check').prop({checked: false})
                            }
                        }

                        refresh_rekening_and_pagu_format()
                    }

                    $('input#add_all_rekening_check').change(function(){
                        const add_all_rekening_check = $(this);

                        $('input.add_rekening_check').each(function(){
                            let add_rekening_check = $(this),
                                add_rekening = $('input#' + add_rekening_check.attr('add_rekening_id'));

                            // Cek apakah checkbox tidak dalam keadaan disabled sebelum mengubah statusnya
                            if (!add_rekening_check.prop('disabled')) {
                                if (add_all_rekening_check.is(':checked') && !add_rekening_check.is(':checked')) {
                                    add_rekening_check.prop('checked', true);
                                    add_rekening.attr('disabled', false).val('');
                                } else if (!add_all_rekening_check.is(':checked') && add_rekening_check.is(':checked')) {
                                    add_rekening_check.prop('checked', false);
                                    add_rekening.val('').attr('disabled', true);
                                }
                            }
                        });

                        refresh_rekening_and_pagu_format();
                    });



                $('input.add_rekening').on('blur', refresh_rekening_and_pagu_format)
                
                $('input.add_rekening_check').change(function(){
                    refresh_rekening_check()
                    $('input#' + $(this).attr('add_rekening_id')).select()
                })
                
                $('label.add_sisa_rekening').on('click', function () {
                    let targetInputId = $(this).data('add-rekening-id');
                    let add_rekening_check = $('#' + $(this).data('add-rekening-check'));

                    if (add_rekening_check.is(':checked')) { // Perbaikan dari ':check' ke ':checked'
                        $('#' + targetInputId).val($(this).text().trim()).trigger('blur');
                    }
                });

                refresh_rekening_check()

                $('[data-toggle="tooltip"]').tooltip()

                _hideLoading();
            }
        })

        $('div#addrekeningpaketModal').modal('show')
    }

    // Section Ubah Data
    ubah_paket_pekerjaan = function(data, url, url_2){
        _showLoading();
        $('form#ubahPaketPekerjaanForm').trigger("reset");
        $('div.ubah_hideifswakelola').hide()
        $('div.ubah_hidenilaipdn').hide()

        $('#ubah_kabupaten, #ubah_kecamatan').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function(res){
                if (res.status == 'success') {
                    let form = $('#ubahPaketPekerjaanForm');
                    form.attr('action', url_2)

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

                    // ===== JENIS PENGADAAN =====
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

                    if (res.data.paket.jenispengadaan.jenispengadaan_code) {
                        var option_jenispengadaan = new Option(
                            res.data.paket.jenispengadaan.uraijenispengadaan, 
                            res.data.paket.jenispengadaan.jenispengadaan_code, 
                            true, 
                            true
                        );
                        $('select#ubah_jenispengadaan').append(option_jenispengadaan).trigger('change');
                    }

                    // ===== METODE PENGADAAN =====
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

                    if (res.data.paket.metodepengadaan.metodepengadaan_code) {
                        var option_metodepengadaan = new Option(
                            res.data.paket.metodepengadaan.uraimetodepengadaan, 
                            res.data.paket.metodepengadaan.metodepengadaan_code, 
                            true, 
                            true
                        );
                        $('select#ubah_metodepengadaan').append(option_metodepengadaan).trigger('change');
                    }

                    // ===== CEK STATUS METODE PENGADAAN =====
                    if (res.data.paket.metodepengadaan.metodepengadaan_code && 
                        res.data.paket.metodepengadaan.metodepengadaan_code.split('|')[0] == 'SWA') {
                        $('div.ubah_hideifswakelola').hide()
                    } else {
                        if (1 == res.data.paket.pekerjaan.status_pradipa) {
                            $('input#ubah_pradipa_check').prop('checked', true)
                        }

                        if (1 == res.data.paket.pekerjaan.status_pdn) {
                            $('input#ubah_pdn_check').prop('checked', true)
                            $('.ubah_hidenilaipdn').show()
                            
                            $("#ubah_nilai_pdn").ionRangeSlider({
                                skin: "flat",
                                min: 0,
                                max: 100,
                                from: res.data.paket.pekerjaan.nilai_pdn || 0,
                                step: 0.01
                            })
                        }

                        if (1 == res.data.paket.pekerjaan.status_ukm) {
                            $('input#ubah_ukm_check').prop('checked', true)
                        }

                        $('div.ubah_hideifswakelola').show()
                    }

                    // ===== SUMBER DANA =====
                    $('select#ubah_sumberdana').select2({
                        placeholder: 'Pilih Sumber Dana',
                        allowClear: true,
                        dropdownParent: $('div#content_ubahPaketPekerjaan'),
                        multiple: true,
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

                    if (res.data.paket.sumberdana.sumberdana_code) {
                        $('select#ubah_sumberdana').empty()
                        var selectedOptions = res.data.paket.sumberdana.sumberdana_code.split(';');
                        selectedOptions.forEach(function(item) {
                            var option_sumberdana = new Option(
                                res.data.paket.sumberdana.uraisumberdana.split(';')[selectedOptions.indexOf(item)], 
                                item, 
                                true, 
                                true  
                            );
                            $('select#ubah_sumberdana').append(option_sumberdana).trigger('change');
                        });
                    }

                    // ===== CEK STATUS =====
                    if (1 == res.data.paket.pekerjaan.status_dak) {
                        $('input#ubah_dak_check').prop('checked', true)
                    }

                    if (1 == res.data.paket.pekerjaan.status_proyekstrategis) {
                        $('input#ubah_proyekstrategis_check').prop('checked', true)
                    }
                    
                    // ===== TANGGAL =====
                    if (res.data.paket.tanggalkebutuhan.tanggalkebutuhan_str) {
                        $('input#ubah_tanggalkebutuhan').daterangepicker({
                            autoApply: true,
                            parentEl: 'div#modal_form_addpaket',
                            locale: {
                                format: 'DD/MM/YYYY'
                            }
                        }).val(res.data.paket.tanggalkebutuhan.tanggalkebutuhan_str)
                    }

                    if (res.data.paket.tanggalpekerjaan.tanggalpekerjaan_str) {
                        $('input#ubah_tanggalpekerjaan').daterangepicker({
                            autoApply: true,
                            parentEl: 'div#modal_form_addpaket',
                            locale: {
                                format: 'DD/MM/YYYY'
                            }
                        }).val(res.data.paket.tanggalpekerjaan.tanggalpekerjaan_str)
                    }

                    if (res.data.paket.tanggalpemilihan.tanggalpemilihan_str) {
                        $('input#ubah_tanggalpemilihan').daterangepicker({
                            autoApply: true,
                            parentEl: 'div#modal_form_addpaket',
                            locale: {
                                format: 'DD/MM/YYYY'
                            }
                        }).val(res.data.paket.tanggalpemilihan.tanggalpemilihan_str)
                    }

                    // ===== EVENT PDN CHECKBOX =====
                    $('input#ubah_pdn_check').off('change').on('change', function(){
                        if($(this).is(':checked')){
                            $('div.ubah_hidenilaipdn').show()
                            $("#ubah_nilai_pdn").ionRangeSlider({
                                skin: "flat",
                                min: 0,
                                max: 100,
                                from: res.data.paket.pekerjaan.nilai_pdn || 0,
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

                    // ===== TAGGING =====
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

                    // Set tag yang sudah dipilih
                    if (res.data.paket.pekerjaan.taggings && res.data.paket.pekerjaan.taggings.length > 0) {
                        $.each(res.data.paket.pekerjaan.taggings, function(key, value){
                            var option_tag = new Option(
                                value.uraian, 
                                value.id + '|' + value.uraian, 
                                true, 
                                true
                            );
                            $('select#ubah_tag').append(option_tag).trigger('change');
                        })
                    }

                    // ===== TAMPILKAN MODAL =====
                    $('div#ubahPaketPekerjaanModal').on('show.bs.modal', function(){
                        $('div#ubahPaketPekerjaanModal').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){
                            $('div#ubahPaketPekerjaanModal').on('hidden.bs.modal', function(){
                                $('body').addClass('modal-open')
                            })
                        }
                    }).modal('show')

                    // ===== FORM SUCCESS =====
                    form.off('xform-success').on('xform-success', function(){
                        table_paket_pekerjaan.ajax.reload(null, false)
                        $('div#ubahPaketPekerjaanModal').modal('hide')
                    })
                    
                    
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#ubahPaketPekerjaanModal').modal('hide');
                }
                _hideLoading();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#ubahPaketPekerjaanModal').modal('hide');
                _hideLoading();
            }
        });
    }

    ubah_load_rekening = function(kodeskpd, kodeprogram, kodekegiatan, kodesubkegiatan, kodepekerjaan){
        _showLoading();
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

                _hideLoading();
            }
        })
    }

    // Hapus Paket
    hapus = function(data, url) {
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
                        table_paket_pekerjaan.ajax.reload(null, false);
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

    // Section Koordinat
    koordinat = function (data, url, url_2) {
        _showLoading();
        $('form#koordinatForm').trigger("reset");

        // Simpan konten asli modal
        const originalContent = $('#content_koordinat').html();
        
        // Tampilkan modal dengan loading spinner
        $('#content_koordinat').html(`
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-map-marker-alt text-primary me-2"></i> 
                    Titik Koordinat Pekerjaan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-5">
                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5>Memuat data koordinat...</h5>
                <p class="text-muted">Harap tunggu sebentar</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
                <button type="button" class="btn btn-success" disabled>
                    <i class="fas fa-save me-1"></i>Simpan Perubahan
                </button>
            </div>
        `);
        
        // Tampilkan modal
        $('#koordinatModal').modal('show');

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json', 
            success: function (res) {
                if (res.status === 'success') {
                    // Kembalikan konten asli
                    $('#content_koordinat').html(originalContent);
                    
                    let form = $('#koordinatForm');
                    form.attr('action', url_2);

                    let geojsonLayer, batasLayer, batasLayerKecamatan;
                    let edit_map = null;
                    let markers = [];
                    let polygons = [];
                    let polylines = [];
                    let nextMarkerId = 0;
                    let nextPolygonId = 0;
                    let nextPolylineId = 0;
                    let kecamatanList = [];
                    let activeKecamatan = null;
                    let allBatasLayer = null; // Untuk menyimpan layer batas administrasi lengkap

                    // ==================== FUNGSI-FUNGSI ====================

                    // Fungsi untuk memuat daftar kecamatan dari data batas administrasi
                    function loadKecamatanList() {
                        if (res.batas_administrasi) {
                            try {
                                const batasData = JSON.parse(res.batas_administrasi);
                                const kecSet = new Set();
                                
                                batasData.features.forEach(feature => {
                                    const kecamatan = feature.properties.kecamatan;
                                    if (kecamatan) {
                                        kecSet.add(kecamatan);
                                    }
                                });
                                
                                kecamatanList = Array.from(kecSet).sort();
                                
                                // Render list kecamatan
                                let kecListHtml = '';
                                kecamatanList.forEach((kec, index) => {
                                    kecListHtml += `
                                        <tr class="kecamatan-item" data-kecamatan="${kec}">
                                            <td class="text-muted" style="width: 50px;">${index + 1}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-map-marked-alt text-primary me-2" style="font-size: 14px;"></i>
                                                    <span class="fw-medium">${kec}</span>
                                                </div>
                                            </td>
                                            <td class="text-end" style="width: 80px;">
                                                <button type="button" class="btn btn-sm btn-outline-primary btn-filter-kecamatan" data-kecamatan="${kec}" title="Tampilkan kecamatan ini">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                });
                                
                                $('#kecamatanListBody').html(kecListHtml);
                                $('#totalKecamatan').text(kecamatanList.length);
                                
                                // Event listener untuk tombol filter per kecamatan
                                $('.btn-filter-kecamatan').off('click').on('click', function() {
                                    const kecamatan = $(this).data('kecamatan');
                                    filterKecamatan(kecamatan);
                                    
                                    // Highlight row yang dipilih
                                    $('.kecamatan-item').removeClass('table-primary');
                                    $(this).closest('tr').addClass('table-primary');
                                });
                                
                            } catch (e) {
                                console.error('Error parsing batas administrasi:', e);
                            }
                        }
                    }

                    // Fungsi untuk highlight kecamatan
                    function highlightKecamatan(kecamatan) {
                        // Hapus layer highlight kecamatan yang sudah ada
                        if (batasLayerKecamatan) {
                            edit_map.removeLayer(batasLayerKecamatan);
                        }
                        
                        if (!kecamatan) return;
                        
                        // Filter hanya kecamatan yang dipilih untuk di-highlight
                        const batasData = JSON.parse(res.batas_administrasi);
                        const filteredFeatures = batasData.features.filter(
                            feature => feature.properties.kecamatan === kecamatan
                        );
                        
                        const filteredGeoJSON = {
                            type: "FeatureCollection",
                            features: filteredFeatures
                        };
                        
                        // Tambahkan layer highlight dengan style berbeda
                        batasLayerKecamatan = L.geoJSON(filteredGeoJSON, {
                            style: {
                                color: "#2563eb",
                                weight: 3,
                                fillOpacity: 0.2,
                                fillColor: "#3b82f6",
                                dashArray: null
                            },
                            interactive: true,
                            onEachFeature: function (feature, layer) {
                                if (layer.pm) layer.pm.disable();
                                layer.options.pmIgnore = true;
                                layer.on({
                                    click: function (e) {
                                        edit_map.fitBounds(e.target.getBounds());
                                    }
                                });
                            }
                        }).addTo(edit_map);
                        
                        // Tampilkan info kecamatan
                        $('#kecamatanInfoText').html(`
                            <strong>Highlight kecamatan:</strong> ${kecamatan} 
                            <span class="badge bg-primary text-white ms-2">${filteredFeatures.length} polygon</span>
                        `);
                        $('#kecamatanInfo').removeClass('d-none');
                        $('#kecamatanTerfilter').text(kecamatan);
                        
                        activeKecamatan = kecamatan;
                        
                        // Zoom ke batas kecamatan yang dipilih tapi tetap tampilkan semua layer
                        if (filteredFeatures.length > 0) {
                            const bounds = L.geoJSON(filteredGeoJSON).getBounds();
                            
                            // Gabungkan dengan bounds dari semua layer yang ada
                            if (geojsonLayer && geojsonLayer.getBounds().isValid()) {
                                bounds.extend(geojsonLayer.getBounds());
                            }
                            
                            if (markers.length > 0) {
                                markers.forEach(m => bounds.extend(m.getLatLng()));
                            }
                            if (polygons.length > 0) {
                                polygons.forEach(p => bounds.extend(p.getBounds()));
                            }
                            if (polylines.length > 0) {
                                polylines.forEach(p => bounds.extend(p.getBounds()));
                            }
                            
                            edit_map.fitBounds(bounds, { padding: [50, 50] });
                        }
                    }

                    // Fungsi untuk filter kecamatan (tanpa menghilangkan batas administrasi)
                    function filterKecamatan(kecamatan) {
                        if (!kecamatan) {
                            // Hapus highlight
                            if (batasLayerKecamatan) {
                                edit_map.removeLayer(batasLayerKecamatan);
                            }
                            
                            $('#kecamatanInfo').addClass('d-none');
                            $('#kecamatanTerfilter').text('-');
                            
                            // Reset highlight row
                            $('.kecamatan-item').removeClass('table-primary');
                            activeKecamatan = null;
                            
                            // Kembalikan view ke semua layer
                            let bounds = L.latLngBounds();
                            
                            if (geojsonLayer && geojsonLayer.getBounds().isValid()) {
                                bounds.extend(geojsonLayer.getBounds());
                            }
                            
                            if (allBatasLayer && allBatasLayer.getBounds().isValid()) {
                                bounds.extend(allBatasLayer.getBounds());
                            }
                            
                            if (markers.length > 0 || polygons.length > 0 || polylines.length > 0) {
                                markers.forEach(m => bounds.extend(m.getLatLng()));
                                polygons.forEach(p => bounds.extend(p.getBounds()));
                                polylines.forEach(p => bounds.extend(p.getBounds()));
                            }
                            
                            if (bounds.isValid()) {
                                edit_map.fitBounds(bounds, { padding: [50, 50] });
                            }
                            
                        } else {
                            highlightKecamatan(kecamatan);
                        }
                    }

                    // Fungsi untuk reset filter kecamatan
                    function resetKecamatanFilter() {
                        filterKecamatan('');
                        $('#searchKecamatan').val('');
                        filterKecamatanList('');
                    }

                    // Fungsi untuk filter list kecamatan berdasarkan pencarian
                    function filterKecamatanList(searchTerm) {
                        if (!searchTerm) {
                            $('.kecamatan-item').show();
                            return;
                        }
                        
                        searchTerm = searchTerm.toLowerCase();
                        $('.kecamatan-item').each(function() {
                            const kecamatan = $(this).data('kecamatan').toLowerCase();
                            if (kecamatan.includes(searchTerm)) {
                                $(this).show();
                            } else {
                                $(this).hide();
                            }
                        });
                    }

                    // Fungsi untuk mengatur bounds peta berdasarkan semua layer
                    function setMapBounds() {
                        if (!edit_map) return;
                        
                        let bounds = L.latLngBounds();
                        let hasValidBounds = false;
                        
                        // Tambahkan bounds dari geojson layer (data koordinat)
                        if (geojsonLayer && geojsonLayer.getBounds().isValid()) {
                            bounds.extend(geojsonLayer.getBounds());
                            hasValidBounds = true;
                        }
                        
                        // Tambahkan bounds dari batas administrasi
                        if (allBatasLayer && allBatasLayer.getBounds().isValid()) {
                            bounds.extend(allBatasLayer.getBounds());
                            hasValidBounds = true;
                        }
                        
                        // Tambahkan bounds dari markers
                        if (markers.length > 0) {
                            markers.forEach(m => {
                                if (m.getLatLng()) {
                                    bounds.extend(m.getLatLng());
                                    hasValidBounds = true;
                                }
                            });
                        }
                        
                        // Tambahkan bounds dari polygons
                        if (polygons.length > 0) {
                            polygons.forEach(p => {
                                if (p.getBounds().isValid()) {
                                    bounds.extend(p.getBounds());
                                    hasValidBounds = true;
                                }
                            });
                        }
                        
                        // Tambahkan bounds dari polylines
                        if (polylines.length > 0) {
                            polylines.forEach(p => {
                                if (p.getBounds().isValid()) {
                                    bounds.extend(p.getBounds());
                                    hasValidBounds = true;
                                }
                            });
                        }
                        
                        if (hasValidBounds) {
                            edit_map.fitBounds(bounds, { padding: [50, 50] });
                        } else {
                            // Jika tidak ada data, gunakan center default
                            edit_map.setView([{{ settings('latitude') }}, {{ settings('longitude') }}], {{ settings('mapzoom') }});
                        }
                    }

                    // Fungsi untuk reset semua tabel
                    function resetAllTables() {
                        markers = [];
                        polygons = [];
                        polylines = [];
                        nextMarkerId = 0;
                        nextPolygonId = 0;
                        nextPolylineId = 0;
                        
                        if (edit_map) {
                            edit_map.eachLayer(function(layer) {
                                if (!(layer instanceof L.TileLayer)) {
                                    edit_map.removeLayer(layer);
                                }
                            });
                        }
                        
                        $('#markerTableBody').empty().html(`
                            <tr>
                                <td colspan="3" class="coord-empty-state">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>Belum ada marker</div>
                                </td>
                            </tr>
                        `);
                        
                        $('#polygonTableBody').empty().html(`
                            <tr>
                                <td colspan="4" class="coord-empty-state">
                                    <i class="fas fa-draw-polygon"></i>
                                    <div>Belum ada polygon</div>
                                </td>
                            </tr>
                        `);
                        
                        $('#polylineTableBody').empty().html(`
                            <tr>
                                <td colspan="4" class="coord-empty-state">
                                    <i class="fas fa-slash"></i>
                                    <div>Belum ada polyline</div>
                                </td>
                            </tr>
                        `);
                        
                        updateTotalCounts();
                    }

                    function updateTotalCounts() {
                        $('#totalMarkers span').first().text(markers.length);
                        $('#totalPolygons span').first().text(polygons.length);
                        $('#totalPolylines span').first().text(polylines.length);
                        $('#markerCount').text(markers.length);
                        $('#polygonCount').text(polygons.length);
                        $('#polylineCount').text(polylines.length);
                    }

                    function updateMarkerTable() {
                        let tbody = $('#markerTableBody');
                        tbody.empty();
                        
                        if (markers.length === 0) {
                            tbody.html(`
                                <tr>
                                    <td colspan="3" class="coord-empty-state">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <div>Belum ada marker</div>
                                    </td>
                                </tr>
                            `);
                            return;
                        }

                        let html = '';
                        markers.forEach((marker, index) => {
                            let latlng = marker.getLatLng();
                            html += `
                                <tr data-id="${marker._customId}">
                                    <td class="fw-bold text-muted">${index + 1}</td>
                                    <td>
                                        <div class="coord-preview marker-preview">
                                            <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                            ${latlng.lng.toFixed(6)}, ${latlng.lat.toFixed(6)}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-coord-action remove-marker" data-id="${marker._customId}" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });
                        tbody.html(html);
                    }

                    function updatePolygonTable() {
                        let tbody = $('#polygonTableBody');
                        tbody.empty();
                        
                        if (polygons.length === 0) {
                            tbody.html(`
                                <tr>
                                    <td colspan="4" class="coord-empty-state">
                                        <i class="fas fa-draw-polygon"></i>
                                        <div>Belum ada polygon</div>
                                    </td>
                                </tr>
                            `);
                            return;
                        }

                        let html = '';
                        polygons.forEach((polygon, index) => {
                            let coords = polygon.getLatLngs();
                            let titikCount = coords[0] ? coords[0].length : 0;
                            
                            let coordText = '';
                            if (coords[0] && coords[0].length > 0) {
                                let coordList = [];
                                coords[0].forEach((latlng, i) => {
                                    if (i < 2) {
                                        coordList.push(`${latlng.lng.toFixed(6)}, ${latlng.lat.toFixed(6)}`);
                                    }
                                });
                                coordText = coordList.join('; ');
                                if (titikCount > 2) {
                                    coordText += ` ... (+${titikCount - 2})`;
                                }
                            }
                            
                            html += `
                                <tr data-id="${polygon._customId}">
                                    <td class="fw-bold text-muted">${index + 1}</td>
                                    <td>
                                        <strong>${polygon._name || 'Polygon ' + (index + 1)}</strong>
                                        <br><small class="text-muted">${titikCount} titik</small>
                                    </td>
                                    <td>
                                        <div class="coord-preview polygon-preview">
                                            <i class="fas fa-draw-polygon text-success me-1"></i>
                                            ${coordText || '-'}
                                        </div>
                                        <button type="button" class="btn btn-link btn-sm p-0 mt-1 view-polygon-detail" data-id="${polygon._customId}" style="font-size: 11px;">
                                            <i class="fas fa-eye"></i> Lihat Detail
                                        </button>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-coord-action remove-polygon" data-id="${polygon._customId}" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        });
                        tbody.html(html);
                    }

                    function updatePolylineTable() {
                        let tbody = $('#polylineTableBody');
                        tbody.empty();
                        
                        if (polylines.length === 0) {
                            tbody.html(`
                                <tr>
                                    <td colspan="4" class="coord-empty-state">
                                        <i class="fas fa-slash"></i>
                                        <div>Belum ada polyline</div>
                                    </td>
                                </tr>
                            `);
                            return;
                        }

                        let html = '';
                        polylines.forEach((polyline, index) => {
                            let coords = polyline.getLatLngs();
                            let titikCount = coords.length;
                            
                            let coordText = '';
                            if (coords.length > 0) {
                                let coordList = [];
                                coords.forEach((latlng, i) => {
                                    if (i < 2) {
                                        coordList.push(`${latlng.lng.toFixed(6)}, ${latlng.lat.toFixed(6)}`);
                                    }
                                });
                                coordText = coordList.join(' → ');
                                if (titikCount > 2) {
                                    coordText += ` ... (+${titikCount - 2})`;
                                }
                            }
                            
                            html += `
                                <tr data-id="${polyline._customId}">
                                    <td class="fw-bold text-muted">${index + 1}</td>
                                    <td>
                                        <strong>${polyline._name || 'Polyline ' + (index + 1)}</strong>
                                        <br><small class="text-muted">${titikCount} titik</small>
                                    </td>
                                    <td>
                                        <div class="coord-preview polyline-preview">
                                            <i class="fas fa-slash text-warning me-1"></i>
                                            ${coordText || '-'}
                                        </div>
                                        <button type="button" class="btn btn-link btn-sm p-0 mt-1 view-polyline-detail" data-id="${polyline._customId}" style="font-size: 11px;">
                                            <i class="fas fa-eye"></i> Lihat Detail
                                        </button>
                                    </td>
                                    <td>
                                        <div class="action-group">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-coord-action remove-polyline" data-id="${polyline._customId}" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        });
                        tbody.html(html);
                    }

                    function showPolygonDetail(polygon) {
                        let coords = polygon.getLatLngs();
                        
                        let html = `
                            <div class="coord-detail-table">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px;">No</th>
                                            <th>Longitude</th>
                                            <th>Latitude</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                        `;
                        
                        if (coords[0] && coords[0].length > 0) {
                            coords[0].forEach((latlng, i) => {
                                html += `
                                    <tr>
                                        <td class="fw-bold text-muted">${i + 1}</td>
                                        <td><code>${latlng.lng.toFixed(6)}</code></td>
                                        <td><code>${latlng.lat.toFixed(6)}</code></td>
                                    </tr>
                                `;
                            });
                        }
                        
                        html += `
                                    </tbody>
                                </table>
                            </div>
                        `;
                        
                        Swal.fire({
                            title: `Detail Polygon: ${polygon._name || 'Polygon'}`,
                            html: html,
                            icon: 'info',
                            width: '650px',
                            confirmButtonText: 'Tutup',
                            confirmButtonColor: '#3085d6'
                        });
                    }

                    function showPolylineDetail(polyline) {
                        let coords = polyline.getLatLngs();
                        
                        let html = `
                            <div class="coord-detail-table">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px;">No</th>
                                            <th>Longitude</th>
                                            <th>Latitude</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                        `;
                        
                        if (coords.length > 0) {
                            coords.forEach((latlng, i) => {
                                html += `
                                    <tr>
                                        <td class="fw-bold text-muted">${i + 1}</td>
                                        <td><code>${latlng.lng.toFixed(6)}</code></td>
                                        <td><code>${latlng.lat.toFixed(6)}</code></td>
                                    </tr>
                                `;
                            });
                        }
                        
                        html += `
                                    </tbody>
                                </table>
                            </div>
                        `;
                        
                        Swal.fire({
                            title: `Detail Polyline: ${polyline._name || 'Polyline'}`,
                            html: html,
                            icon: 'info',
                            width: '650px',
                            confirmButtonText: 'Tutup',
                            confirmButtonColor: '#3085d6'
                        });
                    }

                    function showObjectOptions(obj) {
                        let type = obj._type;
                        let title = '';
                        let message = '';
                        
                        if (type === 'marker') {
                            let latlng = obj.getLatLng();
                            title = 'Opsi Marker';
                            message = `<div class="text-center">
                                <div class="coord-code mb-2">${latlng.lng.toFixed(6)}, ${latlng.lat.toFixed(6)}</div>
                            </div>`;
                        } else if (type === 'polygon') {
                            let coords = obj.getLatLngs();
                            title = 'Opsi Polygon';
                            message = `<div class="text-center">
                                <div><strong>${obj._name || 'Polygon'}</strong></div>
                                <div class="text-muted">${coords[0].length} titik</div>
                            </div>`;
                        } else if (type === 'polyline') {
                            let coords = obj.getLatLngs();
                            title = 'Opsi Polyline';
                            message = `<div class="text-center">
                                <div><strong>${obj._name || 'Polyline'}</strong></div>
                                <div class="text-muted">${coords.length} titik</div>
                            </div>`;
                        }

                        Swal.fire({
                            title: title,
                            html: message,
                            icon: 'info',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: '<i class="fas fa-trash"></i> Hapus',
                            cancelButtonText: '<i class="fas fa-times"></i> Tutup',
                            showDenyButton: false,
                            buttonsStyling: true,
                            customClass: {
                                confirmButton: 'btn btn-danger btn-sm mx-1',
                                cancelButton: 'btn btn-secondary btn-sm mx-1'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                edit_map.removeLayer(obj);
                            }
                        });
                    }

                    // ==================== REGISTER EVENT LISTENER ====================
                    function registerDeleteEvents() {
                        
                        // Hapus semua event listener lama
                        $(document).off('click', '.remove-marker');
                        $(document).off('click', '.remove-polygon');
                        $(document).off('click', '.remove-polyline');
                        $(document).off('click', '.view-polygon-detail');
                        $(document).off('click', '.view-polyline-detail');
                        
                        // EVENT LISTENER UNTUK HAPUS MARKER
                        $(document).on('click', '.remove-marker', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            let id = $(this).data('id');
                            
                            // Cari dan hapus marker
                            let markerIndex = markers.findIndex(m => m._customId === id);
                            if (markerIndex !== -1) {
                                let marker = markers[markerIndex];
                                if (edit_map && marker) {
                                    edit_map.removeLayer(marker);
                                    markers.splice(markerIndex, 1);
                                    updateMarkerTable();
                                    updateTotalCounts();
                                    setMapBounds(); // Update bounds setelah menghapus
                                }
                            }
                        });

                        // EVENT LISTENER UNTUK HAPUS POLYGON
                        $(document).on('click', '.remove-polygon', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            let id = $(this).data('id');
                            
                            // Cari polygon di array
                            let polygonIndex = polygons.findIndex(p => p._customId === id);
                            if (polygonIndex !== -1) {
                                let polygon = polygons[polygonIndex];
                                if (edit_map && polygon) {
                                    // Hapus dari peta
                                    edit_map.removeLayer(polygon);
                                    
                                    // Hapus dari array
                                    polygons.splice(polygonIndex, 1);
                                    
                                    // Update tabel
                                    updatePolygonTable();
                                    updateTotalCounts();
                                    setMapBounds(); // Update bounds setelah menghapus
                                }
                            }
                        });

                        // EVENT LISTENER UNTUK HAPUS POLYLINE
                        $(document).on('click', '.remove-polyline', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            let id = $(this).data('id');
                            
                            let polylineIndex = polylines.findIndex(p => p._customId === id);
                            if (polylineIndex !== -1) {
                                let polyline = polylines[polylineIndex];
                                if (edit_map && polyline) {
                                    edit_map.removeLayer(polyline);
                                    polylines.splice(polylineIndex, 1);
                                    updatePolylineTable();
                                    updateTotalCounts();
                                    setMapBounds(); // Update bounds setelah menghapus
                                }
                            }
                        });

                        // EVENT LISTENER UNTUK LIHAT DETAIL POLYGON
                        $(document).on('click', '.view-polygon-detail', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            let id = $(this).data('id');
                            let polygon = polygons.find(p => p._customId === id);
                            if (polygon) {
                                showPolygonDetail(polygon);
                            }
                        });

                        // EVENT LISTENER UNTUK LIHAT DETAIL POLYLINE
                        $(document).on('click', '.view-polyline-detail', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            let id = $(this).data('id');
                            let polyline = polylines.find(p => p._customId === id);
                            if (polyline) {
                                showPolylineDetail(polyline);
                            }
                        });
                    }

                    // ==================== INISIALISASI PETA ====================
                    
                    if (edit_map == null) {
                        edit_map = L.map('edit_map', {
                            center: [{{ settings('latitude') }}, {{ settings('longitude') }}],
                            zoom: {{ settings('mapzoom') }},
                            preferCanvas: true
                        });

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(edit_map);

                        edit_map.pm.addControls({
                            position: 'topleft',
                            drawMarker: true,
                            drawPolygon: true,
                            drawPolyline: true,
                            drawRectangle: false,
                            drawCircleMarker: false,
                            drawCircle: false,
                            editMode: true,
                            dragMode: true,
                            cutPolygon: false,
                            removalMode: true
                        });
                    } else {
                        resetAllTables();
                        edit_map.eachLayer(function (layer) {
                            if (!(layer instanceof L.TileLayer)) {
                                edit_map.removeLayer(layer);
                            }
                        });
                    }

                    // ==================== EVENT LISTENER PETA ====================
                    
                    edit_map.on('pm:create', function(e) {
                        let layer = e.layer;
                        let shape = e.shape;
                        
                        if (shape === 'Marker') {
                            let id = nextMarkerId++;
                            layer._customId = 'marker_' + id;
                            layer._type = 'marker';
                            markers.push(layer);
                            updateMarkerTable();
                        } else if (shape === 'Polygon') {
                            let id = nextPolygonId++;
                            layer._customId = 'polygon_' + id;
                            layer._type = 'polygon';
                            layer._name = `Polygon ${polygons.length + 1}`;
                            polygons.push(layer);
                            updatePolygonTable();
                        } else if (shape === 'Line') {
                            let id = nextPolylineId++;
                            layer._customId = 'polyline_' + id;
                            layer._type = 'polyline';
                            layer._name = `Polyline ${polylines.length + 1}`;
                            polylines.push(layer);
                            updatePolylineTable();
                        }
                        
                        updateTotalCounts();
                        setMapBounds(); // Update bounds setelah menambah layer baru
                        
                        layer.on('click', function() {
                            showObjectOptions(this);
                        });
                    });

                    edit_map.on('pm:remove', function(e) {
                        let layer = e.layer;
                        
                        if (layer._type === 'marker') {
                            markers = markers.filter(m => m._customId !== layer._customId);
                            updateMarkerTable();
                        } else if (layer._type === 'polygon') {
                            polygons = polygons.filter(p => p._customId !== layer._customId);
                            updatePolygonTable();
                        } else if (layer._type === 'polyline') {
                            polylines = polylines.filter(p => p._customId !== layer._customId);
                            updatePolylineTable();
                        }
                        updateTotalCounts();
                        setMapBounds(); // Update bounds setelah menghapus layer
                    });

                    // ==================== FUNGSI TAMBAH MANUAL ====================

                    $('#addMarkerManual').off('click').on('click', function() {
                        let lng = $('#markerLongitude').val();
                        let lat = $('#markerLatitude').val();
                        
                        if (!lng || !lat) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Input Tidak Lengkap',
                                text: 'Masukkan longitude dan latitude',
                                timer: 2000
                            });
                            return;
                        }

                        lng = parseFloat(lng);
                        lat = parseFloat(lat);
                        
                        if (isNaN(lng) || isNaN(lat) || lng < -180 || lng > 180 || lat < -90 || lat > 90) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Format Tidak Valid',
                                text: 'Masukkan koordinat yang valid',
                                timer: 2500
                            });
                            return;
                        }

                        let marker = L.marker([lat, lng]).addTo(edit_map);
                        let id = nextMarkerId++;
                        marker._customId = 'marker_' + id;
                        marker._type = 'marker';
                        markers.push(marker);
                        
                        marker.on('click', function() {
                            showObjectOptions(this);
                        });
                        
                        updateMarkerTable();
                        updateTotalCounts();
                        setMapBounds(); // Update bounds setelah menambah marker
                        
                        $('#markerLongitude').val('');
                        $('#markerLatitude').val('');
                    });

                    $('#addPolygonManual').off('click').on('click', function() {
                        let coordsText = $('#polygonCoordinates').val();
                        let name = $('#polygonName').val() || `Polygon ${polygons.length + 1}`;
                        
                        if (!coordsText) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Input Tidak Lengkap',
                                text: 'Masukkan koordinat polygon',
                                timer: 2000
                            });
                            return;
                        }

                        let points = [];
                        let lines = coordsText.split(',').map(l => l.trim());
                        
                        for (let line of lines) {
                            let parts = line.split(' ').filter(p => p.trim() !== '');
                            if (parts.length >= 2) {
                                let lng = parseFloat(parts[0]);
                                let lat = parseFloat(parts[1]);
                                if (!isNaN(lng) && !isNaN(lat)) {
                                    points.push([lat, lng]);
                                }
                            }
                        }

                        if (points.length < 3) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Titik Tidak Cukup',
                                text: 'Polygon minimal membutuhkan 3 titik',
                                timer: 2000
                            });
                            return;
                        }

                        let polygon = L.polygon(points, {
                            color: '#28a745',
                            weight: 2,
                            opacity: 0.8,
                            fillColor: '#28a745',
                            fillOpacity: 0.2
                        }).addTo(edit_map);
                        
                        let id = nextPolygonId++;
                        polygon._customId = 'polygon_' + id;
                        polygon._type = 'polygon';
                        polygon._name = name;
                        polygons.push(polygon);
                        
                        polygon.on('click', function() {
                            showObjectOptions(this);
                        });
                        
                        updatePolygonTable();
                        updateTotalCounts();
                        setMapBounds(); // Update bounds setelah menambah polygon
                        
                        $('#polygonCoordinates').val('');
                        $('#polygonName').val('');
                    });

                    $('#addPolylineManual').off('click').on('click', function() {
                        let coordsText = $('#polylineCoordinates').val();
                        let name = $('#polylineName').val() || `Polyline ${polylines.length + 1}`;
                        
                        if (!coordsText) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Input Tidak Lengkap',
                                text: 'Masukkan koordinat polyline',
                                timer: 2000
                            });
                            return;
                        }

                        let points = [];
                        let lines = coordsText.split(',').map(l => l.trim());
                        
                        for (let line of lines) {
                            let parts = line.split(' ').filter(p => p.trim() !== '');
                            if (parts.length >= 2) {
                                let lng = parseFloat(parts[0]);
                                let lat = parseFloat(parts[1]);
                                if (!isNaN(lng) && !isNaN(lat)) {
                                    points.push([lat, lng]);
                                }
                            }
                        }

                        if (points.length < 2) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Titik Tidak Cukup',
                                text: 'Polyline minimal membutuhkan 2 titik',
                                timer: 2000
                            });
                            return;
                        }

                        let polyline = L.polyline(points, {
                            color: '#ffc107',
                            weight: 3,
                            opacity: 0.8
                        }).addTo(edit_map);
                        
                        let id = nextPolylineId++;
                        polyline._customId = 'polyline_' + id;
                        polyline._type = 'polyline';
                        polyline._name = name;
                        polylines.push(polyline);
                        
                        polyline.on('click', function() {
                            showObjectOptions(this);
                        });
                        
                        updatePolylineTable();
                        updateTotalCounts();
                        setMapBounds(); // Update bounds setelah menambah polyline
                        
                        $('#polylineCoordinates').val('');
                        $('#polylineName').val('');
                    });

                    // ==================== LOAD DATA AWAL ====================

                    // Load data kecamatan
                    loadKecamatanList();

                    // Event listener untuk search kecamatan
                    $('#searchKecamatan').on('keyup', function() {
                        filterKecamatanList($(this).val());
                    });

                    // Event listener untuk reset filter
                    $('#resetKecamatanFilter').off('click').on('click', function() {
                        resetKecamatanFilter();
                    });

                    // Load data koordinat (markers, polygons, polylines)
                    if (res.data && res.data.features) {
                        geojsonLayer = L.geoJSON(res.data, {
                            onEachFeature: function(feature, layer) {
                                if (layer instanceof L.Marker) {
                                    let id = nextMarkerId++;
                                    layer._customId = 'marker_' + id;
                                    layer._type = 'marker';
                                    markers.push(layer);
                                } else if (layer instanceof L.Polygon) {
                                    let id = nextPolygonId++;
                                    layer._customId = 'polygon_' + id;
                                    layer._type = 'polygon';
                                    layer._name = feature.properties?.name || `Polygon ${polygons.length + 1}`;
                                    polygons.push(layer);
                                } else if (layer instanceof L.Polyline) {
                                    let id = nextPolylineId++;
                                    layer._customId = 'polyline_' + id;
                                    layer._type = 'polyline';
                                    layer._name = feature.properties?.name || `Polyline ${polylines.length + 1}`;
                                    polylines.push(layer);
                                }
                                
                                layer.on('click', function() {
                                    showObjectOptions(this);
                                });
                            }
                        }).addTo(edit_map);
                    }

                    // Load batas administrasi (tetap ditampilkan)
                    if (res.batas_administrasi) {
                        allBatasLayer = L.geoJSON(JSON.parse(res.batas_administrasi), {
                            style: {
                                color: "#444",
                                weight: 1,
                                fillOpacity: 0.1
                            },
                            interactive: true,
                            onEachFeature: function (feature, layer) {
                                if (layer.pm) layer.pm.disable();
                                layer.options.pmIgnore = true;
                                layer.on({
                                    click: function (e) {
                                        edit_map.fitBounds(e.target.getBounds());
                                    }
                                });
                            }
                        }).addTo(edit_map);
                        
                        batasLayer = allBatasLayer; // Untuk kompatibilitas
                        
                        // Update polygon aktif
                        $('#polygonAktif').text(allBatasLayer.getLayers().length || 0);
                    }

                    // ==================== INITIALIZATION ====================

                    registerDeleteEvents();
                    updateMarkerTable();
                    updatePolygonTable();
                    updatePolylineTable();
                    updateTotalCounts();

                    // Set bounds peta berdasarkan semua layer yang ada
                    setTimeout(function() {
                        setMapBounds();
                    }, 300);

                    // ==================== MODAL EVENTS ====================

                    // Hapus event listener lama
                    $('#koordinatModal').off('shown.bs.modal');
                    
                    // Tambahkan event listener baru
                    $('#koordinatModal').on('shown.bs.modal', function () {
                        if (edit_map) {
                            edit_map.invalidateSize();
                            setMapBounds(); // Gunakan fungsi setMapBounds yang sudah dibuat
                        }
                    });

                    $('#koordinatModal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
                        if (edit_map) {
                            resetAllTables();
                        }
                    });

                    // ==================== FORM SUBMIT ====================

                    form.off('xform-submit').on('xform-submit', function (_, data) {
                        let allLayers = [...markers, ...polygons, ...polylines];
                        let group = L.featureGroup();

                        allLayers.forEach(layer => {
                            group.addLayer(layer);
                        });

                        let geojson = group.toGeoJSON();
                        
                        if (geojson.features) {
                            geojson.features.forEach((feature, index) => {
                                if (!feature.properties) feature.properties = {};
                                if (index < markers.length) {
                                    feature.properties.type = 'marker';
                                } else if (index < markers.length + polygons.length) {
                                    feature.properties.type = 'polygon';
                                    feature.properties.name = polygons[index - markers.length]._name;
                                } else {
                                    feature.properties.type = 'polyline';
                                    feature.properties.name = polylines[index - markers.length - polygons.length]._name;
                                }
                            });
                        }

                        data.append('lokasi_b', JSON.stringify(geojson));
                    });

                    form.off('xform-success').on('xform-success', function () {
                        $('#koordinatModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Data koordinat berhasil disimpan',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        if (typeof table_paket_pekerjaan !== 'undefined') {
                            table_paket_pekerjaan.ajax.reload(null, false);
                        }
                    });

                    // Pastikan peta diresize setelah konten dimuat
                    setTimeout(function() {
                        if (edit_map) {
                            edit_map.invalidateSize();
                        }
                    }, 300);

                } else {
                    $('#koordinatModal').modal('hide');
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });
                }

                _hideLoading();
            },
            error: function (xhr, status, error) {
                $('#koordinatModal').modal('hide');
                let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });
                _hideLoading();
            }
        });
    };

    // QR Code Paket
    qrcode_paket = function(data, url){        
        _showLoading();
        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder').show();
                $('#qrcode_show').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder').hide();
                    $('#qrcode_show').show();

                    // Update the modal with the received data
                    $('#qrcode_paket').attr('src', 'data:image/png;base64,' + res.data.qrcode_data);
                    $('span#qr_kodepekerjaan').text('#' + res.data.paket.kodepekerjaan + '#');

                    $('span#qr_ket_tahun').text(res.data.paket.tahun || '-');
                    $('span#qr_ket_skpd').text(res.data.paket.uraiskpd || '-');
                    $('span#qr_ket_bidang').text(res.data.paket.uraibidang || '-');
                    $('span#qr_ket_program').text(res.data.paket.uraiprogram || '-');
                    $('span#qr_ket_kegiatan').text(res.data.paket.uraikegiatan || '-');
                    $('span#qr_ket_sub_kegiatan').text(res.data.paket.uraisubkegiatan || '-');
                    $('span#qr_ket_nama_paket').text(res.data.paket.uraipekerjaan || '-');
                    $('span#qr_ket_pagu').text(money(res.data.paket.pagu) || '-');

                    $('#btn-download-qr').off('click').on('click', function() {
                        const img = document.getElementById('qrcode_paket');
                        if (!img || !img.src) {
                            Swal.fire('QR Code belum tersedia.', '', 'warning');
                            return;
                        }

                        const link = document.createElement('a');
                        link.href = img.src;
                        link.download = 'qrcode_' + ($('#qr_kodepekerjaan').text().replace(/#/g, '')) + '.png';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    });

                    // Bersihkan isi tabel terlebih dahulu
                    const tbody = $('#qrcode_show table tbody');
                    tbody.empty();

                    const today = new Date();
                    const currentYear = today.getFullYear();
                    const currentMonth = today.getMonth() + 1; // getMonth() = 0-11
                    const isCurrentYear = parseInt(res.data.paket.tahun) === currentYear;

                    // Fungsi: Generate baris untuk data keuangan (dengan nominal dan persentase)
                    function generateRowRp(label, nominalObj, persenObj) {
                        let row = `<tr><td class="sticky-col bg-white fw-bold" style="left: 0;">${label}</td>`;
                        for (let i = 1; i <= 12; i++) {
                            const nominal = nominalObj[i.toString()] || 0;
                            const persen = persenObj[i.toString()] || 0;

                            // Highlight bulan berjalan atau Desember jika bukan tahun berjalan
                            const isHighlight = (isCurrentYear && i === currentMonth) || (!isCurrentYear && i === 12);
                            const highlightClass = isHighlight ? 'table-warning' : '';

                            row += `<td class="text-end ${highlightClass}">${money(nominal)}<br><small>(${numberFormat(persen, 2)}%)</small></td>`;
                        }
                        row += '</tr>';
                        return row;
                    }

                    // Fungsi: Generate baris untuk data fisik (hanya persentase)
                    function generateRowPr(label, persenObj) {
                        let row = `<tr><td class="sticky-col bg-white fw-bold" style="left: 0;">${label}</td>`;
                        for (let i = 1; i <= 12; i++) {
                            const persen = persenObj[i.toString()] || 0;

                            const isHighlight = (isCurrentYear && i === currentMonth) || (!isCurrentYear && i === 12);
                            const highlightClass = isHighlight ? 'table-warning' : '';

                            row += `<td class="text-center ${highlightClass}">${numberFormat(persen, 2)}%</td>`;
                        }
                        row += '</tr>';
                        return row;
                    }

                    // Tambahkan baris ke tabel
                    tbody.append(generateRowRp('Target Keuangan', res.data.targetkeu, res.data.targetkeupr));
                    tbody.append(generateRowRp('Realisasi Keuangan', res.data.realisasi_keu, res.data.realisasi_keu_pr));
                    tbody.append(generateRowPr('Target Fisik', res.data.targetfisik));
                    tbody.append(generateRowPr('Realisasi Fisik', res.data.realfisik));
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder').show();
                    $('#qrcode_show').hide();

                    $('#qrcodePaketModal').modal('hide');
                }
                _hideLoading();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#qrcodePaketModal').modal('hide');
                _hideLoading();
            }
        });

        $('#qrcodePaketModal').modal('show');
    }

    // Progres Paket Pekerjaan
    progres_fisik_keuangan = function(data, url){
        _showLoading();

        $('form#form_paket_progres').trigger("reset");
        let target_keu_pr_temp = {}
        resetSum()

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function(res){
                if (res.status == 'success') {
                    var result = res.data
                    $('#placeholder_paket_progres').hide();
                    $('#body_progres_fisik_keu').show();

                    $('span#progres_ket_tahun').text(result.pekerjaan.tahun || '-');
                    $('span#progres_ket_skpd').text(result.pekerjaan.uraiskpd || '-');
                    $('span#progres_ket_bidang').text(result.pekerjaan.uraibidang || '-');
                    $('span#progres_ket_program').text(result.pekerjaan.uraiprogram || '-');
                    $('span#progres_ket_kegiatan').text(result.pekerjaan.uraikegiatan || '-');
                    $('span#progres_ket_sub_kegiatan').text(result.pekerjaan.uraisubkegiatan || '-');
                    $('span#progres_ket_nama_paket').text(result.pekerjaan.uraipekerjaan || '-');
                    $('span#progres_ket_pagu').text(money(result.pekerjaan.pagu) || '-');

                    let chart_progres_id = 'chart_paket_progres';
                    let form = $('#form_paket_progres');
                    let pagu_paket = parseFloat(result.pekerjaan.pagu);

                    form.attr('action', result.url_update)

                    $('#pagu_paket').val(result.pekerjaan.pagu)

                    bulan = $.map(result.bulan, function(value, index){
                        return value
                    })

                    targetkeupr = $.map(result.targetkeupr, function(value, index){
                        return numberFormat(value,2)
                    })

                    realisasi_keu_pr = $.map(result.realisasi_keu_pr, function(value, index){
                        return numberFormat(value,2)
                    })

                    targetfisik = $.map(result.targetfisik, function(value, index){
                        return numberFormat(value,2)
                    })

                    realfisik = $.map(result.realfisik, function(value, index){
                        return numberFormat(value,2)
                    })

                    // Simpan option chart — akan di-init setelah modal benar-benar tampil (shown.bs.modal)
                    // agar ECharts bisa mengukur dimensi container dengan benar
                    option = {
                        grid: {
                            left: '1%',
                            right: '2%',
                            bottom: '3%',
                            containLabel: true
                        },
                        tooltip : {
                            trigger: 'axis'
                        },
                        legend: {
                            show: true,
                            data: ['Target Keuangan', 'Realisasi Keuangan', 'Target Fisik', 'Realisasi Fisik'],
                            top: '5%',
                            left: 'center',
                            orient: 'horizontal'
                        },
                        color: ["#e83e8c", "#7460ee", "#4fc3f7", "#39c449"],
                        calculable : true,
                        xAxis : [
                            {
                                type : 'category',
                                boundaryGap : true,
                                data: bulan
                            }
                        ],
                        yAxis : [
                            {
                                type : 'value',
                                axisLabel : {
                                    formatter: '{value}%'
                                },
                                min: 0,
                                max: 100,
                                interval: 20,
                            }
                        ],
                        series : [
                            {
                                name: 'Target Keuangan',
                                type: 'line',
                                data: targetkeupr,
                                symbol: 'circle',
                                markPoint : {
                                    data : [
                                        {type : 'max', name: 'Max'},
                                        {type : 'min', name: 'Min'}
                                    ]
                                },
                                lineStyle: {
                                    normal: {
                                        width: 3,
                                        shadowColor: 'rgba(0,0,0,0.1)',
                                        shadowBlur: 10,
                                        shadowOffsetY: 10
                                    }
                                },
                            },
                            {
                                name: 'Realisasi Keuangan',
                                type: 'line',
                                data: realisasi_keu_pr,
                                symbol: 'circle',
                                markPoint : {
                                    data : [
                                        {type : 'max', name: 'Max'},
                                        {type : 'min', name: 'Min'}
                                    ]
                                },
                                lineStyle: {
                                    normal: {
                                        width: 3,
                                        shadowColor: 'rgba(0,0,0,0.1)',
                                        shadowBlur: 10,
                                        shadowOffsetY: 10
                                    }
                                },
                            },
                            {
                                name: 'Target Fisik',
                                type: 'line',
                                data: targetfisik,
                                symbol: 'circle',
                                markPoint : {
                                    data : [
                                        {type : 'max', name: 'Max'},
                                        {type : 'min', name: 'Min'}
                                    ]
                                },
                                lineStyle: {
                                    normal: {
                                        width: 3,
                                        shadowColor: 'rgba(0,0,0,0.1)',
                                        shadowBlur: 10,
                                        shadowOffsetY: 10
                                    }
                                },
                            },
                            {
                                name: 'Realisasi Fisik',
                                type: 'line',
                                data: realfisik,
                                symbol: 'circle',
                                markPoint : {
                                    data : [
                                        {type : 'max', name: 'Max'},
                                        {type : 'min', name: 'Min'}
                                    ]
                                },
                                lineStyle: {
                                    normal: {
                                        width: 3,
                                        shadowColor: 'rgba(0,0,0,0.1)',
                                        shadowBlur: 10,
                                        shadowOffsetY: 10
                                    }
                                },
                            }
                        ]
                    }


                    // Table Progres
                    if(sum_temp != 0){
                       sum_temp = 0;
                    }

                    view_targetkeu_persen = function(input_targetkeu){
                        let
                            targetkeu = parseFloat(input_targetkeu.toString().replace(/\./g, '').replace(/\,/g, '.')),
                            target_keuangan_persen = numberFormat(0,2) + '%'

                        if (0 == parseFloat($('#pagu_paket').val())) {
                            return numberFormat(target_keuangan_persen,2) + '%'
                        }

                        if(input_targetkeu == 0){
                            return numberFormat(0,2) + '%'
                        }

                        target_keuangan_persen = (targetkeu * 100) / parseFloat($('#pagu_paket').val())

                        if (target_keuangan_persen > 100) {
                            return numberFormat(100,2) + '%'
                        }

                        return numberFormat(target_keuangan_persen,2) + '%'
                    }

                    $('div#progrespanel_pagupaket').html('Pagu Paket: Rp' + money(parseFloat($('#pagu_paket').val())))
                    let keu = result.targetkeu,
                    sisa = []

                    $.each(result.targetkeu, function(ind, va){
                        sisa.push(parseInt(va))
                    })

                    let total_sisa = parseFloat($('#pagu_paket').val()) - sisa.reduce((a, b)=> a + b, 0)
                    $('div#progrespanel_sisapagupaket').html('Sisa Pagu Paket: Rp' + money(total_sisa))

                    $('input.view-targetkeu').hide()
                    $('input.update-targetkeu').hide()

                    $.each(result.targetkeu, function(index, value){
                        let sum_attr = []

                        value = value.toString().replace(/\./g, ',')
                        $.each(result.targetkeu, function(ind, va){
                            if(va != 0){
                                sum_attr.push(parseInt(ind))
                            } 
                        })

                        let i,
                            v = Math.max.apply(Math, sum_attr),
                            sum = [];
                                
                        for(i=1; i <= v; i++){
                            sum.push(parseInt(result.targetkeu[i]))
                        }

                        let total = sum ? sum.reduce((a, b) => a + b, 0) : 0
                        let ii = Math.max.apply(Math, sum_attr)
                        if(parseInt(index) >= ii){
                            $('input#view_targetkeu_persen'+parseInt(index)).val(view_targetkeu_persen(value) + '%')
                        }

                        $('input#view_targetkeu_persen' + ii).val(view_targetkeu_persen(total) + '%')

                        $('input#view_targetkeu' + index).val(value)
                        $('input#update_targetkeu' + index).val(value)
                        $('input#update_targetkeu' + index).attr('data-pagu', parseFloat(result.pagu));

                        if (result.rules.rules_target_keuangan[index]) {
                            $('input#update_targetkeu' + index).show()
                        } else {
                            $('input#view_targetkeu' + index).show()
                        }
                    })

                    $.each(result.targetkeupr, function(index, value){
                        $('input#view_targetkeu_persen' + index).val(value + '%')
                    })

                    $('input.view-targetfisik').hide()
                    $('input.update-targetfisik').hide()
                    $.each(result.targetfisik, function(index, value){
                        $('input#view_targetfisik' + index).val(value.toString().replace(/\./g, ','))
                        $('input#update_targetfisik' + index).val(value.toString().replace(/\./g, ','))

                        if (result.rules.rules_target_fisik[index]) {
                            $('input#update_targetfisik' + index).show()
                        } else {
                            $('input#view_targetfisik' + index).show()
                        }
                    })

                    $.each(result.realisasi_keu, function(index, value){
                        $('input#view_realkeu' + index).val(money(value))
                    })
                    
                    $.each(result.realisasi_keu_pr, function(index, value){
                        $('input#view_realkeu_persen' + index).val(value + '%')
                    })

                    $('input.view-realfisik').hide()
                    $('input.update-realfisik').hide()
                    $.each(result.realfisik, function(index, value){
                        $('input#view_realfisik' + index).val(value.toString().replace(/\./g, ','))
                        $('input#update_realfisik' + index).val(value.toString().replace(/\./g, ','))

                        if (result.rules.rules_realisasi_fisik[index]) {
                            $('input#update_realfisik' + index).show()
                        } else {
                            $('input#view_realfisik' + index).show()
                        }
                    })

                    $('input.update-targetkeu').inputmask({
                        alias: 'decimal',
                        min: 0,
                        groupSeparator: '.',
                        radixPoint: ',',
                        digits: 2,
                        autoGroup: true
                    })

                    $('input.view-targetkeu').inputmask({
                        alias: 'decimal',
                        min: 0,
                        groupSeparator: '.',
                        radixPoint: ',',
                        digits: 2,
                        autoGroup: true
                    })

                    $('input.update-targetfisik').inputmask({
                        alias: 'decimal',
                        min: 0,
                        max:100,
                        radixPoint: ',',
                        digits: 2
                    })

                    $('input.view-targetfisik').inputmask({
                        alias: 'decimal',
                        min: 0,
                        max:100,
                        radixPoint: ',',
                        digits: 2
                    })

                    $('input.update-realfisik').inputmask({
                        alias: 'decimal',
                        min: 0,
                        max:100,
                        radixPoint: ',',
                        digits: 2
                    })

                    $('input.view-realfisik').inputmask({
                        alias: 'decimal',
                        min: 0,
                        max:100,
                        radixPoint: ',',
                        digits: 2
                    })

                    $('input.update-targetkeu').on('keyup', function () {
                        let changes = $(this);

                        // Validasi input (tidak boleh negatif atau kosong)
                        if (changes.val() < 0 || changes.val() === '') {
                            changes.val(0);
                        }

                        let calculateCumulativePercentage = function() {
                            let total_input = 0;
                            let cumulative_sum = 0;
                            let pagu_paket = parseFloat($('#pagu_paket').val());

                            // Loop untuk menghitung nilai kumulatif dan persentase
                            $('input.update-targetkeu').each(function (index) {
                                let input_value = $(this).val() ? parseFloat($(this).val().replace(/\./g, '').replace(/\,/g, '.')) : 0;

                                cumulative_sum += input_value; // Total kumulatif
                                total_input += input_value;

                                // Hitung persentase kumulatif, maksimal 100%
                                let percentage = pagu_paket > 0 ? Math.min((cumulative_sum / pagu_paket) * 100, 100) : 0;

                                // Set nilai kumulatif pada kolom persentase
                                $(`#view_targetkeu_persen${index + 1}`).val(percentage.toFixed(2) + '%');
                            });

                            return { total_input, pagu_paket };
                        };

                        let { total_input, pagu_paket } = calculateCumulativePercentage();

                        // Validasi jika total input melebihi pagu
                        if (total_input > pagu_paket) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Warning!',
                                text: 'Nilai tidak boleh lebih dari pagu!',
                                showConfirmButton: false,
                                timer: 2000
                            });

                            // Kembalikan nilai input terakhir ke nol
                            changes.val(0);

                            // Hitung ulang setelah reset agar persentase ikut diperbarui
                            ({ total_input, pagu_paket } = calculateCumulativePercentage());
                        }

                        // Update sisa pagu
                        let remaining_pagu = pagu_paket - total_input;
                        $('div#progrespanel_sisapagupaket').html('Sisa Pagu Paket: Rp' + money(remaining_pagu));
                    });



                    $('input.update-targetfisik').on('keyup', function(){
                                
                        let changes = $(this)

                        if (changes.val() > 100) {
                            changes.val(100)
                        }

                        if (changes.val() < 0) {
                            changes.val(0)
                        }

                        $('input.view-targetfisik').each(function(){
                            if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                $(this).val(changes.val())
                            }
                        })

                        $('input.update-targetfisik').each(function(){
                            if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                $(this).val(changes.val())
                            }
                        })
                    })

                    $('input.update-targetfisik').on('keydown', function(e){
                        if (e.key !== 'Enter') return;

                        let changes = $(this)
                        let before = $('input.update-targetfisik[i='+(parseInt(changes.attr('i')) - 1)+']')

                        if (before.length && parseFloat(changes.val()) < parseFloat(before.val())) {
                            e.preventDefault();
                            Swal.fire({
                                icon: 'warning',
                                title: 'Warning!',
                                text: 'Nilai harus lebih besar atau sama dengan bulan sebelumnya!',
                                showConfirmButton: false,
                                timer: 2000
                            })
                            changes.val(before.val())
                            $('input.view-targetfisik').each(function(){
                                if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                    $(this).val(before.val())
                                }
                            })
                            $('input.update-targetfisik').each(function(){
                                if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                    $(this).val(before.val())
                                }
                            })
                        }
                    })

                    $('input.update-realfisik').on('keyup', function(){

                        let changes = $(this)

                        if (changes.val() > 100) {
                            changes.val(100)
                        }

                        if (changes.val() < 0) {
                            changes.val(0)
                        }

                        $('input.view-realfisik').each(function(){
                            if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                $(this).val(changes.val())
                            }
                        })

                        $('input.update-realfisik').each(function(){
                            if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                $(this).val(changes.val())
                            }
                        })
                    })

                    $('input.update-realfisik').on('keydown', function(e){
                        if (e.key !== 'Enter') return;

                        let changes = $(this)
                        let before = $('input.update-realfisik[i='+(parseInt(changes.attr('i')) - 1)+']')

                        if (before.length && parseFloat(changes.val()) < parseFloat(before.val())) {
                            e.preventDefault();
                            Swal.fire({
                                icon: 'warning',
                                title: 'Warning!',
                                text: 'Nilai harus lebih besar atau sama dengan bulan sebelumnya!',
                                showConfirmButton: false,
                                timer: 2000
                            })
                            changes.val(before.val())
                            $('input.view-realfisik').each(function(){
                                if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                    $(this).val(before.val())
                                }
                            })
                            $('input.update-realfisik').each(function(){
                                if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                    $(this).val(before.val())
                                }
                            })
                        }
                    })

                    $('input.update-targetfisik').on('blur', function(){
                        let changes = $(this)
                        let before = $('input.update-targetfisik[i='+(parseInt(changes.attr('i')) - 1)+']')

                        if(parseInt(changes.val()) < parseInt(before.val())){
                            Swal.fire({
								icon: 'warning',
								title: 'Warning!',
								text: 'Nilai harus lebih besar!',
								showConfirmButton: false,
								timer: 2000
							})

                            let val = parseInt(before.val()) + 1
                            $(this).val(val)

                            $('input.view-targetfisik').each(function(){
                                if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                    $(this).val(val)
                                }
                            })
                            $('input.update-targetfisik').each(function(){
                                if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                    $(this).val(val)
                                }
                            })
                        }
                    })

                    $('input.update-realfisik').on('blur', function(){
                        let changes = $(this)
                        let before = $('input.update-realfisik[i='+(parseInt(changes.attr('i')) - 1)+']')

                        if(parseInt(changes.val()) < parseInt(before.val())){
                            Swal.fire({
								icon: 'warning',
								title: 'Warning!',
								text: 'Nilai harus lebih besar!',
								showConfirmButton: false,
								timer: 2000
							})

                            let val = parseInt(before.val()) + 1
                            $(this).val(val)
                            $('input.update-realfisik').each(function(){
                                if (parseInt($(this).attr('i')) > parseInt(changes.attr('i'))) {
                                    $(this).val(val)
                                }
                            })
                        }
                    })

                    $('div#progresFisKeuModal').off('show.bs.modal shown.bs.modal').on('show.bs.modal', function(){

                        $('div#progresFisKeuModal').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){
                            $('div#progresFisKeuModal').on('hidden.bs.modal', function(){
                                $('body').addClass('modal-open')
                            })
                        }
                    }).on('shown.bs.modal', function() {
                        // Init chart setelah modal fully visible agar ECharts bisa ukur dimensi
                        if (chart_progres) {
                            chart_progres.dispose();
                        }
                        chart_progres = echarts.init(document.getElementById(chart_progres_id));
                        chart_progres.setOption(option);

                        chart_progres_resize = function() {
                            chart_progres.resize();
                        };
                        $(window).off('resize', chart_progres_resize).on('resize', chart_progres_resize);
                        $('.sidebartoggler').off('click', chart_progres_resize).on('click', chart_progres_resize);

                        // Sembunyikan loading SETELAH chart selesai dirender
                        chart_progres.on('finished', function() {
                            _hideLoading();
                        });
                    }).modal('show')

                        form.off('xform-success').on('xform-success', function(){
                            table_paket_pekerjaan.ajax.reload(null, false)
                        $('div#progresFisKeuModal').modal('hide')
                    })
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#progresFisKeuModal').modal('hide');
                    _hideLoading();
                }
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#progresFisKeuModal').modal('hide');
                _hideLoading();
            }
        });
    }

    function resetSum() {
        sum_temp = 0;
    }

    // SP2D Realisasi Keuangan
    sp2d_belum_terhubung = function(data, kode){
        if (undefined !== table_sp2d_belum_terhubung) {
            table_sp2d_belum_terhubung.destroy();
            table_sp2d_belum_terhubung.clear().draw();
        }

        table_sp2d_belum_terhubung = $('table#table_sp2d_belum_terhubung').DataTable({
            responsive: true,
            searching: true,
            autoWidth: true,
            ordering: false,
            processing: true,
            info: true,
            paging: true,
            serverSide: false,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500,  -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: 10,
            ajax: {
                url: "{{ route('pekerjaan.paket.sp2d-belum-terhubung') }}",
                data: {
                    kode: kode
                }
            },
            rowGroup: {
                dataSrc: ['urairekening']
            },
            drawCallback: function(settings){
                $('table#table_sp2d_belum_terhubung tr').on('click', '#detail_sp2d_belum_terhubung', function(e){
                    e.preventDefault();

                    let data = table_sp2d_belum_terhubung.row($(this).parents('tr')).data()

                    var kode = $(this).data('kode')
                    detail_sp2d_belum_terhubung(data)
                });
                
                $('table#table_sp2d_belum_terhubung tr').on('click', '#link_sp2d', function(e){
                    e.preventDefault();

                    let data = table_sp2d_belum_terhubung.row($(this).parents('tr')).data()

                    var kode = $(this).data('kode')
                    link_sp2d(data)
                });
            },
            columns: [
                { 
                    data: 'action',
                    width: "5%",
                    class: 'fixed-side text-center'
                },
                { 
                    data: 'nomor_sp2d',
                    name: 'nobukti',
                    width: "20%",
                    class: 'fixed-side text-start',
                    render: function(data, type, row){
                        return `<span>${data}</span><br><span>${row.tanggal_sp2d}</span>`
                    }
                },
                { 
                    data: 'deskripsisp2d',
                    name: 'deskripsisp2d',
                    width: "50%",
                    class: 'fixed-side text-start'
                },
                { 
                    data: 'jenissp2d',
                    name: 'jenissp2d',
                    width: "10%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return data ? data : '-';
                    }
                },
                { 
                    data: 'jumlah',
                    name: 'jumlah',
                    width: "15%",
                    class: 'fixed-side text-end',
                    render: function(data, type, row){
                        return money(data);
                    }
                },
            ],
            footerCallback: function (row, data, start, end, display) {
                var api = this.api();

                const jumlah = []
                $.each(data, function(_, v){
                    jumlah.push(parseInt(v.jumlah))
                })

                // Update the footer
                if (data.length == 0) {
                    $('#tfoot_sp2d_belum_terhubung').hide();
                } else {
                    $('#tfoot_sp2d_belum_terhubung').show();
                    $( api.column( 4 ).footer() ).html(
                        jumlah.length ? money(jumlah.reduce((a, b) => a + b, 0)) : money(0)
                    );
                }
            },
        });

        table_sp2d_belum_terhubung.on('draw', function(){
            $('[data-toggle="tooltip"]').tooltip();

            let
                page_info = table_sp2d_belum_terhubung.page.info(),
                records_total = page_info.recordsTotal

            if (0 != records_total) {
                $('span#info_total_sp2d_belum_terhubung').text(records_total).show()
            } else {
                $('span#info_total_sp2d_belum_terhubung').hide()
            }
        });
    }

    sp2d_telah_terhubung = function(data, kode){
        if (undefined !== table_sp2d_telah_terhubung) {
            table_sp2d_telah_terhubung.destroy();
            table_sp2d_telah_terhubung.clear().draw();
        }

        table_sp2d_telah_terhubung = $('table#table_sp2d_telah_terhubung').DataTable({
            responsive: true,
            searching: true,
            autoWidth: true,
            ordering: false,
            processing: true,
            info: true,
            paging: true,
            serverSide: false,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500,  -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: 10,
            ajax: {
                url: "{{ route('pekerjaan.paket.sp2d-telah-terhubung') }}",
                data: {
                    kode: kode
                }
            },
            rowGroup: {
                dataSrc: ['urairekening']
            },
            drawCallback: function(settings){
                $('table#table_sp2d_telah_terhubung tr').on('click', '#detail_sp2d_telah_terhubung', function(e){
                    e.preventDefault();

                    let data = table_sp2d_telah_terhubung.row($(this).parents('tr')).data()

                    var kode = $(this).data('kode')
                    detail_sp2d_telah_terhubung(data)
                });

                $('table#table_sp2d_telah_terhubung tr').on('click', '#unlink_sp2d', function(e){
                    e.preventDefault();

                    let data = table_sp2d_telah_terhubung.row($(this).parents('tr')).data()

                    var kode = $(this).data('kode')
                    unlink_sp2d(data)
                });
            },
            columns: [
                { 
                    data: "action",
                    width: "2%",
                    class: 'fixed-side text-center'
                },
                { 
                    data: 'nomor_sp2d',
                    name: 'nobukti',
                    width: "23%",
                    class: 'fixed-side text-start',
                    render: function(data, type, row){
                        return `<span>${data}</span><br><span>${row.tanggal_sp2d}</span>`
                    }
                },
                { 
                    data: 'deskripsisp2d',
                    name: 'deskripsisp2d',
                    width: "50%",
                    class: 'fixed-side text-start'
                },
                { 
                    data: 'jenissp2d',
                    name: 'jenissp2d',
                    width: "10%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return data ? data : '-';
                    }
                },
                { 
                    data: 'jumlah',
                    name: 'jumlah',
                    width: "15%",
                    class: 'fixed-side text-end',
                    render: function(data, type, row){
                        return money(data);
                    }
                },
            ],
            footerCallback: function (row, data, start, end, display) {
                var api = this.api();

                const jumlah = []
                $.each(data, function(_, v){
                    jumlah.push(parseInt(v.jumlah))
                })

                // Update the footer
                if (data.length == 0) {
                    $('#tfoot_sp2d_telah_terhubung').hide();
                } else {
                    $('#tfoot_sp2d_telah_terhubung').show();
                    $( api.column( 4 ).footer() ).html(
                        jumlah.length ? money(jumlah.reduce((a, b) => a + b, 0)) : money(0)
                    );
                }
            },
        });

        table_sp2d_telah_terhubung.on('draw', function(){
            $('[data-toggle="tooltip"]').tooltip();

            let
                page_info = table_sp2d_telah_terhubung.page.info(),
                records_total = page_info.recordsTotal

            if (0 != records_total) {
                $('span#info_total_sp2d_telah_terhubung').text(records_total).show()
            } else {
                $('span#info_total_sp2d_telah_terhubung').hide()
            }
        });
    }

    detail_sp2d_belum_terhubung = function(data){
        _showLoading();
        $.ajax({
            url: "{{ route('pekerjaan.paket.detail-sp2d-belum-terhubung') }}",
            data: {
                kodeskpd: data.kodeskpd,
                kodebidang: data.kodebidang,
                kodeprogram: data.kodeprogram,
                kodekegiatan: data.kodekegiatan,
                kodesubkegiatan: data.kodesubkegiatan,
                koderekening: data.koderekening,
                nomor_sp2d: data.nomor_sp2d,
                sumber: data.sumber
            },
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_detail_sp2d').show();
                $('#section_detail_sp2d').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder_detail_sp2d').hide();
                    $('#section_detail_sp2d').show();

                    // Update the modal with the received data
                    $('span#skpd_sp2d_view').text(res.data.uraiskpd)
                    $('span#program_sp2d_view').text(res.data.uraiprogram)
                    $('span#kegiatan_sp2d_view').text(res.data.uraikegiatan)
                    $('span#subkegiatan_sp2d_view').text(res.data.uraisubkegiatan)
                    $('span#rekening_sp2d_view').text(res.data.urairekening)
                    $('span#tanggal_sp2d_view').text(res.data.tanggal_sp2d)
                    $('span#nosp2d_sp2d_view').text(res.data.nomor_sp2d)
                    $('span#jenissp2d_sp2d_view').text(res.data.jenissp2d)
                    $('span#deskripsisp2d_sp2d_view').text(res.data.deskripsisp2d)
                    $('span#jumlah_sp2d_view').text(res.data.jumlah)
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_detail_sp2d').show();
                    $('#section_detail_sp2d').hide();

                    $('#detailSp2dModal').modal('hide');
                }
                _hideLoading();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#detailSp2dModal').modal('hide');
                _hideLoading();
            }
        });

        $('#detailSp2dModal').modal('show')
    }

    detail_sp2d_telah_terhubung = function(data){
        _showLoading();
        $.ajax({
            url: "{{ route('pekerjaan.paket.detail-sp2d-telah-terhubung') }}",
            data: {
                kodeskpd: data.kodeskpd,
                kodebidang: data.kodebidang,
                kodeprogram: data.kodeprogram,
                kodekegiatan: data.kodekegiatan,
                kodesubkegiatan: data.kodesubkegiatan,
                koderekening: data.koderekening,
                nomor_sp2d: data.nomor_sp2d,
                sumber: data.sumber,
                kodepekerjaan: data.kodepekerjaan
            },
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_detail_sp2d').show();
                $('#section_detail_sp2d').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder_detail_sp2d').hide();
                    $('#section_detail_sp2d').show();

                    // Update the modal with the received data
                    $('span#skpd_sp2d_view').text(res.data.uraiskpd)
                    $('span#program_sp2d_view').text(res.data.uraiprogram)
                    $('span#kegiatan_sp2d_view').text(res.data.uraikegiatan)
                    $('span#subkegiatan_sp2d_view').text(res.data.uraisubkegiatan)
                    $('span#rekening_sp2d_view').text(res.data.urairekening)
                    $('span#tanggal_sp2d_view').text(res.data.tanggal_sp2d)
                    $('span#nosp2d_sp2d_view').text(res.data.nomor_sp2d)
                    $('span#jenissp2d_sp2d_view').text(res.data.jenissp2d)
                    $('span#deskripsisp2d_sp2d_view').text(res.data.deskripsisp2d)
                    $('span#jumlah_sp2d_view').text(res.data.jumlah)
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_detail_sp2d').show();
                    $('#section_detail_sp2d').hide();

                    $('#detailSp2dModal').modal('hide');
                }
                _hideLoading();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#detailSp2dModal').modal('hide');
                _hideLoading();
            }
        });

        $('#detailSp2dModal').modal('show')
    }

    link_sp2d = function(data){
        _showLoading();
        $.ajax({
            url: "{{ route('pekerjaan.paket.detail-sp2d-belum-terhubung') }}",
            data: {
                kodeskpd: data.kodeskpd,
                kodebidang: data.kodebidang,
                kodeprogram: data.kodeprogram,
                kodekegiatan: data.kodekegiatan,
                kodesubkegiatan: data.kodesubkegiatan,
                koderekening: data.koderekening,
                nomor_sp2d: data.nomor_sp2d,
                sumber: data.sumber,
                kodepekerjaan: data.kodepekerjaan
            },
            method: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#placeholder_link_sp2d').show();
                $('#section_link_sp2d').hide();
            },
            success: function(res){
                if (res.status == 'success') {
                    $('#placeholder_link_sp2d').hide();
                    $('#section_link_sp2d').show();

                    const form_link_sp2d = $('form#form_link_sp2d')
                    form_link_sp2d.trigger('reset')

                    form_link_sp2d.data('nomor_sp2d', res.data.nomor_sp2d)
                    form_link_sp2d.data('kodeskpd', res.data.kodeskpd)
                    form_link_sp2d.data('kodebidang', res.data.kodebidang)
                    form_link_sp2d.data('kodeprogram', res.data.kodeprogram)
                    form_link_sp2d.data('kodekegiatan', res.data.kodekegiatan)
                    form_link_sp2d.data('kodesubkegiatan', res.data.kodesubkegiatan)
                    form_link_sp2d.data('kodepekerjaan', data.kodepekerjaan)
                    form_link_sp2d.data('koderekening', res.data.koderekening)

                    // Update the modal with the received data
                    $('span#skpd_l_sp2d_view').text(res.data.uraiskpd)
                    $('span#program_l_sp2d_view').text(res.data.uraiprogram)
                    $('span#kegiatan_l_sp2d_view').text(res.data.uraikegiatan)
                    $('span#subkegiatan_l_sp2d_view').text(res.data.uraisubkegiatan)
                    $('span#rekening_l_sp2d_view').text(res.data.urairekening)
                    $('span#tanggal_l_sp2d_view').text(res.data.tanggal_sp2d)
                    $('span#nosp2d_l_sp2d_view').text(res.data.nomor_sp2d)
                    $('span#jenissp2d_l_sp2d_view').text(res.data.jenissp2d)
                    $('span#deskripsisp2d_l_sp2d_view').text(res.data.deskripsisp2d)
                    $('span#jumlah_l_sp2d_view').text(res.data.jumlah)

                    $('input#alokasi_jumlah_sp2d').inputmask({
                        alias: 'decimal',
                        min: 0,
                        groupSeparator: '.',
                        radixPoint: ',',
                        digits: 2,
                        autoGroup: true
                    })

                    $('div#linkSp2dModal').on('show.bs.modal', function(){

                        $('div#linkSp2dModal').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){

                            $('div#linkSp2dModal').on('hidden.bs.modal', function(){

                                $('body').addClass('modal-open')
                            })
                        }
                    }).modal('show')

                    form_link_sp2d.off('xform-success').on('xform-success', function(){
                        
                        table_sp2d_belum_terhubung.ajax.reload(null, false)
                        table_sp2d_telah_terhubung.ajax.reload(null, false)
                        table_paket_pekerjaan.ajax.reload(null, false)

                        $('div#linkSp2dModal').modal('hide')
                    })
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#placeholder_link_sp2d').show();
                    $('#section_link_sp2d').hide();

                    $('#linkSp2dModal').modal('hide');
                }
                _hideLoading();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#linkSp2dModal').modal('hide');
                _hideLoading();
            }
        });

        $('#linkSp2dModal').modal('show')
    }

    unlink_sp2d = function(data){
        // Tampilkan dialog konfirmasi terlebih dahulu
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Aksi ini akan melepaskan SP2D. Apakah Anda ingin melanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, lepaskan!',
            cancelButtonText: 'Tidak, batalkan!'
        }).then((result) => {
            if (result.isConfirmed) {
                _showLoading();
                $.ajax({
                    url: "{{ route('pekerjaan.paket.unlink-sp2d') }}",
                    data: {
                        kodeskpd: data.kodeskpd,
                        kodebidang: data.kodebidang,
                        kodeprogram: data.kodeprogram,
                        kodekegiatan: data.kodekegiatan,
                        kodesubkegiatan: data.kodesubkegiatan,
                        koderekening: data.koderekening,
                        nomor_sp2d: data.nomor_sp2d,
                        sumber: data.sumber,
                        kodepekerjaan: data.kodepekerjaan
                    },
                    method: 'post',
                    success: function(res){
                        if ('success' == res.status) {
                            // Tampilkan SweetAlert dengan icon success
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message
                            });

                            table_sp2d_belum_terhubung.ajax.reload(null, false)
                            table_sp2d_telah_terhubung.ajax.reload(null, false)
                            table_paket_pekerjaan.ajax.reload(null, false)
                        } else if ('error' == res.status) {
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: res.message
                            });
                        }

                        _hideLoading();

                    },
                    error: function(xhr, status, error){
                        let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                            ? xhr.responseJSON.message 
                            : 'Terjadi kesalahan. Silakan coba lagi.';
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi kesalahan',
                            text: errorMessage,
                        });
                        _hideLoading();
                    }
                });
            }
        });
    }

    detail = function(data, url) {
        _showLoading();
        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.status == 'success') {
                    $('#placeholder_detail_paket').hide();
                    $('#detail_paket_show').show();

                    $('span#pd_view_detail').text(res.data.paket.skpd.uraiskpd);
                    $('span#bidang_view_detail').text(res.data.paket.bidang.uraibidang);
                    $('span#program_view_detail').text(res.data.paket.program.uraiprogram);
                    $('span#kegiatan_view_detail').text(res.data.paket.kegiatan.uraikegiatan);
                    $('span#subkegiatan_view_detail').text(res.data.paket.subkegiatan.uraisubkegiatan);
                    $('span#namapaket_view_detail').text(res.data.paket.pekerjaan.uraipekerjaan_str);
                    $('span#volume_view_detail').text(res.data.paket.pekerjaan.volume);
                    $('span#spesifikasi_view_detail').text(res.data.paket.pekerjaan.spesifikasi);
                    $('span#lokasi_view_detail').text(res.data.paket.lokasi.detail_lokasi + ', ' + res.data.paket.lokasi.uraikabkot + ', ' + res.data.paket.lokasi.uraiprov);
                    $('span#jenispengadaan_view_detail').text(res.data.paket.jenispengadaan.uraijenispengadaan);
                    $('span#metodepengadaan_view_detail').text(res.data.paket.metodepengadaan.metodepengadaan + " ( " + res.data.paket.metodepengadaan.uraimetodepengadaan + ' )');
                    $('span#sumberdana_view_detail').html(res.data.paket.sumberdana.uraisumberdana.split(';').join('<br>'));
                    $('span#pagu_view_detail').text(money(res.data.paket.pekerjaan.pagu));
                    $('span#tanggalkebutuhan_view_detail').text(res.data.paket.tanggalkebutuhan.tanggalkebutuhan_str);
                    $('span#tanggalpekerjaan_view_detail').text(res.data.paket.tanggalpekerjaan.tanggalpekerjaan_str);
                    $('span#tanggalpemilihan_view_detail').text(res.data.paket.tanggalpemilihan.tanggalpemilihan_str);

                    function updateStatus(selector, status) {
                        const icon = status == 1
                            ? '<i class="fas fa-check text-success"></i>'
                            : '<i class="fas fa-times text-danger"></i>';
                        $(selector).html(icon);
                    }

                    updateStatus('span#pradipa_view_detail', res.data.paket.pekerjaan.status_pradipa);
                    updateStatus('span#dak_view_detail', res.data.paket.pekerjaan.status_dak);
                    updateStatus('span#pdn_view_detail', res.data.paket.pekerjaan.status_pdn);
                    updateStatus('span#ukm_view_detail', res.data.paket.pekerjaan.status_ukm);
                    updateStatus('span#proyek_strategis_view_detail', res.data.paket.pekerjaan.status_proyekstrategis);

                    // Rekening
                    $('tbody', 'table#rekening_view_detail').html('<tr><td>Tidak Ada Rekening</td></tr>');
                    let rekening_view_detail_tr = '';
                    $.each(res.data.rekening, function(_, item) {
                        if (item.pagu_paket != 0) {
                            const jumlah = money(item.pagu),
                                dipakai = money(item.pagu_paket),
                                dipakai_paket_lain = money(item.pagu_paket_lain),
                                sisa = money(item.sisa);

                            rekening_view_detail_tr += `
                                <tr>
                                    <td>
                                        <span class="fs-6">${item.kode} - ${item.urai}</span><br>
                                        <span class="badge bg-success cursor-pointer" data-toggle="tooltip" title="${jumlah}">
                                            Jumlah (Rp) : <b>${jumlah}</b>
                                        </span>
                                        <span class="badge bg-primary cursor-pointer" data-toggle="tooltip" title="${dipakai}">
                                            Digunakan (Rp) : <b>${dipakai}</b>
                                        </span>
                                        <span class="badge bg-dark-warning text-white cursor-pointer" data-toggle="tooltip" title="${dipakai_paket_lain}">
                                            Digunakan Paket Lain (Rp) : <b>${dipakai_paket_lain}</b>
                                        </span>
                                        <span class="badge bg-danger cursor-pointer" data-toggle="tooltip" title="${sisa}">
                                            Sisa (Rp): <b>${sisa}</b>
                                        </span>
                                    </td>
                                </tr>
                            `;
                        }
                    });

                    if (rekening_view_detail_tr !== '') {
                        $('tbody', 'table#rekening_view_detail').html(rekening_view_detail_tr);
                    }

                    // Maps
                    if (detail_map == null) {
                        detail_map = L.map('detail_map', {
                            center: [{{ settings('latitude') }}, {{ settings('longitude') }}],
                            zoom: {{ settings('mapzoom') }},
                            preferCanvas: true
                        });

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(detail_map);
                    } else {
                        detail_map.eachLayer(function(layer) {
                            if (!(layer instanceof L.TileLayer)) {
                                detail_map.removeLayer(layer);
                            }
                        });
                    }

                    // Tambahkan batas admin dulu
                    let batasAdminLayer = L.geoJSON(JSON.parse(res.data.batas_administrasi), {
                        style: {
                            color: "#444",
                            weight: 2,
                            fill: false
                        },
                        interactive: true, // agar bisa diklik/hover
                        onEachFeature: function (feature, layer) {
                            layer.pm.disable(); // tidak bisa diedit

                            // Highlight saat hover
                            layer.on({
                                mouseover: function (e) {
                                    e.target.setStyle({
                                        weight: 3,
                                        color: '#ff7800',
                                        fillOpacity: 0
                                    });
                                },
                                mouseout: function (e) {
                                    batasAdminLayer.resetStyle(e.target);
                                },
                                click: function (e) {
                                    detail_map.fitBounds(e.target.getBounds());
                                }
                            });
                        }
                    }).addTo(detail_map);

                    // Tambahkan poligon lokasi (jika valid)
                    let lokasiLayer = null;
                    let lokasiData = res.data.paket.lokasi.lokasi_b;
                    let lokasiValid = false;

                    try {
                        let geojsonData = JSON.parse(lokasiData);
                        lokasiLayer = L.geoJSON(geojsonData).addTo(detail_map);
                        lokasiValid = lokasiLayer.getBounds().isValid();
                    } catch (err) {
                        
                    }

                    // Saat modal tampil
                    $('#detailPaketModal').off('shown.bs.modal').on('shown.bs.modal', function () {
                        detail_map.invalidateSize();

                        if (lokasiValid) {
                            detail_map.fitBounds(lokasiLayer.getBounds());
                        } else {
                            detail_map.fitBounds(batasAdminLayer.getBounds());
                        }
                    }).modal('show');

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });
                    $('#placeholder_detail_paket').show();
                    $('#detail_paket_show').hide();
                    $('#detailPaketModal').modal('hide');
                }
                _hideLoading();
            },
            error: function(xhr, status, error) {
                let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });
                $('#detailPaketModal').modal('hide');
                _hideLoading();
            }
        });
    }

    // Pelaksanaan
    pelaksanaan = function(data, url, url_2){
        _showLoading();
        $('form#pelaksanaanForm').trigger("reset");

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.status == 'success') {
                    let form = $('#pelaksanaanForm');
                    form.attr('action', url_2)

                    $('input#edit_tanggalpelaksanaan').daterangepicker({
                        autoApply: true,
                        parentEl: 'div#pelaksanaanModal',
                        locale: {
                            format: 'DD/MM/YYYY'
                        }
                    }).on('apply.daterangepicker', function(ev, picker) {
                        // Mengambil tanggal awal dan tanggal akhir
                        let startDate = picker.startDate;
                        let endDate = picker.endDate;
                                
                        // Menghitung selisih hari
                        let totalDays = endDate.diff(startDate, 'days');
                                
                        $('#pelaksanaan_hitung_hari').text(totalDays + ' Hari');
                    }).val(res.data ? res.data.tanggal_pelaksanaan : null)

                    if(res.data && res.data.tanggal_pelaksanaan){
                        let tanggalPelaksanaan = res.data.tanggal_pelaksanaan; 
                        let dates = tanggalPelaksanaan.split(' - ');
    
                        let startDate = moment(dates[0], 'DD/MM/YYYY');
                        let endDate = moment(dates[1], 'DD/MM/YYYY');
                        let totalDays = endDate.diff(startDate, 'days');
    
                        $('#pelaksanaan_hitung_hari').text(totalDays + ' Hari');
                                
                    }else{
                        $('#pelaksanaan_hitung_hari').text('0 Hari');
                    }

                    $('input#edit_pelaksana_nilaikontrak').inputmask({
                        alias: 'decimal',
                        min: 0,
                        groupSeparator: '.',
                        radixPoint: ',',
                        digits: 2,
                        autoGroup: true
                    }).val(res.data ? res.data.nilai_kontrak : null)
                            
                    $('input#edit_pelaksana_hps').inputmask({
                        alias: 'decimal',
                        min: 0,
                        groupSeparator: '.',
                        radixPoint: ',',
                        digits: 2,
                        autoGroup: true
                    }).val(res.data ? res.data.hps : null)

                    $('input#edit_tanggal_sppbj').daterangepicker({
                        singleDatePicker: true,
                        autoApply: false,
                        locale: {
                            format: 'DD/MM/YYYY'
                        }
                    }).val(res.data ? res.data.tanggal_sppbj : null)

                    $('input#edit_tanggal_spmk').daterangepicker({
                        singleDatePicker: true,
                        autoApply: false,
                        locale: {
                            format: 'DD/MM/YYYY'
                        }
                    }).val(res.data ? res.data.tanggal_spmk : null)

                    $('input#edit_pelaksana_tanggalkontrak').daterangepicker({
                        singleDatePicker: true,
                        autoApply: false,
                        locale: {
                            format: 'DD/MM/YYYY'
                        }
                    }).val(res.data ? res.data.tanggal_kontrak : null)

                    $.ajax({
                        url: "{{ route('pekerjaan.paket.jenis-kontrak') }}",
                        data: {
                            jenispengadaan : data.kodejenispengadaan
                        },  
                        success: function(response){
                            $('select#edit_jeniskontrak').empty().select2({
                                dropdownParent: $('div#content_pelaksanaan'),
                                placeholder: 'Jenis Kontrak',
                                allowClear: true,
                                data: $.map(response.data, function(item){
                                    return {
                                        id: item.jenis_kontrak_id,
                                        text: item.jenis_kontrak_urai
                                    }
                                })
                            }).val((res.data && res.data.jenis_kontrak) ? res.data.jenis_kontrak : null).trigger('change')
                        }
                    })

                    $('#edit_nomor_sppbj').val(res.data ? res.data.nomor_sppbj : null)
                    $('#edit_nomor_spmk').val(res.data ? res.data.nomor_spmk : null)
                    $('#edit_pelaksana_nomorkontrak').val(res.data ? res.data.nomor_kontrak : null)
                    $('#edit_pelaksana_nama').val(res.data ? res.data.pelaksana_nama : null)
                    $('#edit_pelaksana_alamat').val(res.data ? res.data.pelaksana_alamat : null)
                    $('#edit_pelaksana_telepon').val(res.data ? res.data.pelaksana_telepon : null)
                    

                    $('div#pelaksanaanModal').on('show.bs.modal', function(){

                        $('div#pelaksanaanModal').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){
                            $('div#pelaksanaanModal').on('hidden.bs.modal', function(){
                                $('body').addClass('modal-open')
                            })
                        }
                        }).modal('show')

                        form.off('xform-success').on('xform-success', function(){
                            table_paket_pekerjaan.ajax.reload(null, false)
                        $('div#pelaksanaanModal').modal('hide')
                    })
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#pelaksanaanModal').modal('hide');
                }
                _hideLoading();
            },
            error: function (xhr, status, error) {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Terjadi kesalahan. Silakan coba lagi.';

                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#pelaksanaanModal').modal('hide');
                _hideLoading();
            }
        });
    }

    // Serah Terima (BAST)
    bast = function(data, url, url_2){
        _showLoading();
        $('form#bastForm').trigger("reset");

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.status == 'success') {
                    let form = $('#bastForm');
                    form.attr('action', url_2)

                    $('#ubah_nomor_bast').val(res.data ? res.data.nomor_bast : null)
                    $('input#ubah_tanggal_bast').daterangepicker({
                        singleDatePicker: true,
                        autoApply: true,
                        locale: {
                            format: 'DD/MM/YYYY'
                        }
                    }).val(res.data ? res.data.tanggal_bast : null)

                    if (res.data && res.data.file_bast) {
                        $('#bast_file_container').show();
                        // Assume there's a route to download or view the file, adjust as necessary
                        $('#bast_file_link').attr('href', '/dokumen-minio/' + res.data.file_bast); 
                    } else {
                        $('#bast_file_container').hide();
                        $('#bast_file_link').attr('href', '#');
                    }

                    // Initialize Dropzone
                    if (Dropzone.instances.length > 0) {
                        Dropzone.instances.forEach(dz => {
                            if (dz.element.id === 'bast_dropzone') {
                                dz.destroy();
                            }
                        });
                    }

                    var myDropzoneBast = new Dropzone("#bast_dropzone", {
                        url: url_2, // URL is not used because autoProcessQueue is false, but required
                        autoProcessQueue: false,
                        uploadMultiple: false,
                        maxFiles: 1,
                        maxFilesize: 2, // MB
                        acceptedFiles: ".pdf",
                        addRemoveLinks: true,
                        dictRemoveFile: "Hapus",
                    });

                    $('div#bastModal').on('show.bs.modal', function(){

                        $('div#bastModal').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){
                            $('div#bastModal').on('hidden.bs.modal', function(){
                                $('body').addClass('modal-open')
                            })
                        }
                        }).modal('show')

                        form.off('xform-submit').on('xform-submit', function(e, formData){
                            if (myDropzoneBast.getAcceptedFiles().length > 0) {
                                formData.append("file_bast", myDropzoneBast.getAcceptedFiles()[0]);
                            }
                        })

                        form.off('xform-success').on('xform-success', function(){
                            table_paket_pekerjaan.ajax.reload(null, false)
                            $('div#bastModal').modal('hide')
                        })
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#bastModal').modal('hide');
                }
                _hideLoading();
            },
            error: function (xhr, status, error) {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Terjadi kesalahan. Silakan coba lagi.';

                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#bastModal').modal('hide');
                _hideLoading();
            }
        });
    }

    // Penyelesaian (BAP)
    bap = function(data, url, url_2){
        _showLoading();
        $('form#bapForm').trigger("reset");

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (res.status == 'success') {
                    let form = $('#bapForm');
                    form.attr('action', url_2)

                    $('#ubah_nomor_bap').val(res.data ? res.data.nomor_bap : null)
                    $('input#ubah_tanggal_bap').daterangepicker({
                        singleDatePicker: true,
                        autoApply: true,
                        locale: {
                            format: 'DD/MM/YYYY'
                        }
                    }).val(res.data ? res.data.tanggal_bap : null)

                    if (res.data && res.data.file_bap) {
                        $('#bap_file_container').show();
                        $('#bap_file_link').attr('href', '/dokumen-minio/' + res.data.file_bap); 
                    } else {
                        $('#bap_file_container').hide();
                        $('#bap_file_link').attr('href', '#');
                    }

                    // Initialize Dropzone
                    if (Dropzone.instances.length > 0) {
                        Dropzone.instances.forEach(dz => {
                            if (dz.element.id === 'bap_dropzone') {
                                dz.destroy();
                            }
                        });
                    }

                    var myDropzoneBap = new Dropzone("#bap_dropzone", {
                        url: url_2,
                        autoProcessQueue: false,
                        uploadMultiple: false,
                        maxFiles: 1,
                        maxFilesize: 2, // MB
                        acceptedFiles: ".pdf",
                        addRemoveLinks: true,
                        dictRemoveFile: "Hapus",
                    });

                    $('div#bapModal').on('show.bs.modal', function(){

                        $('div#bapModal').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){
                            $('div#bapModal').on('hidden.bs.modal', function(){
                                $('body').addClass('modal-open')
                            })
                        }
                        }).modal('show')

                        form.off('xform-submit').on('xform-submit', function(e, formData){
                            if (myDropzoneBap.getAcceptedFiles().length > 0) {
                                formData.append("file_bap", myDropzoneBap.getAcceptedFiles()[0]);
                            }
                        })

                        form.off('xform-success').on('xform-success', function(){
                            table_paket_pekerjaan.ajax.reload(null, false)
                            $('div#bapModal').modal('hide')
                        })
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal memuat data',
                        text: res.message || 'Silakan coba lagi.',
                    });

                    $('#bapModal').modal('hide');
                }
                _hideLoading();
            },
            error: function (xhr, status, error) {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Terjadi kesalahan. Silakan coba lagi.';

                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#bapModal').modal('hide');
                _hideLoading();
            }
        });
    }

    // Dokumen Pendukung
    ListDokumenPendukung = function(data, kode){
        if (undefined !== table_dokumenpendukung) {
            table_dokumenpendukung.destroy();
            table_dokumenpendukung.clear().draw();
        }

        table_dokumenpendukung = $('table#table_dokumenpendukung').DataTable({
            responsive: true,
            searching: true,
            autoWidth: true,
            ordering: false,
            processing: true,
            info: true,
            paging: true,
            serverSide: false,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500,  -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: 10,
            ajax: {
                url: "{{ route('pekerjaan.paket.list-dokumen-pendukung') }}",
                data: {
                    kode: kode
                }
            },
            drawCallback: function(settings){
                $('table#table_dokumenpendukung tr').on('click', '#download_dokumen', function(e){
                    e.preventDefault();

                    let data = table_dokumenpendukung.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    window.open(url, '_blank');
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
                    data: "nama_dokumen",
                    width: "40%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        res = `<span>${data}</span><br>`

                        if(row.tgl_upload){
                            res += `<span class="fst-italic">Diupload oleh ${row.uploaded_by} pada ${row.tgl_upload}</span>`
                        }
                        
                        return res
                    } 
                },
                { 
                    width: "35%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return `
                            <form id='form-upload-${row.id}' action="{{ route('pekerjaan.paket.upload-dokumen-pendukung') }}" method='POST' enctype='multipart/form-data'>
                                @csrf
                                <div class='alert alert-danger print-error-msg${row.id}' style='display:none'>
                                    <a href='javascript:void(0)' class='close' data-berkas_id='${row.id}' aria-label='close'>&times;</a>
                                        <ul class='ul${row.id}'></ul>
                                </div>
                
                                <div>
                                    <input type='hidden' name='id' value='${row.id}'>
                                    <input type='hidden' name='kodeskpd' value='${row.kodeskpd}'>
                                    <input type='hidden' name='kodebidang' value='${row.kodebidang}'>
                                    <input type='hidden' name='kodeprogram' value='${row.kodeprogram}'>
                                    <input type='hidden' name='kodekegiatan' value='${row.kodekegiatan}'>
                                    <input type='hidden' name='kodesubkegiatan' value='${row.kodesubkegiatan}'>
                                    <input type='hidden' name='kodepekerjaan' value='${row.kodepekerjaan}'>
                                    <input type='file' name='berkas' class='filetoupload filestyle rounded custom-file-input' required style='display:inline;' data-id='${row.id}'>
                                </div> 
                
                                <div class='mt-2'>
                                    <div class='progress progress-${row.id}' style='display: none; height: 15px;'>
                                        <div class='progress-bar bg-dark-warning' role='progressbar' style='width: 0%; padding-left:2px;' aria-valuenow='0' aria-valuemin='0' aria-valuemax='100'>0%</div>
                                    </div>
                                </div>
                                            
                            </form>
                        `
                    }
                },
                { 
                    width: "15%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.download
                    }
                },
            ]
        });

        table_dokumenpendukung.on('draw', function(){
            $('[data-toggle="tooltip"]').tooltip();

            $('.filestyle').filestyle({
                'text' :'Pilih File',
                'btnClass' :'btn-primary',
                'placeholder':'Tidak ada file yang dipilih',
                'size' :'sm'
            });

            // Pastikan event tidak terikat berulang kali dengan off() sebelum on()
            $(document).off('change', 'input.filetoupload').on('change', 'input.filetoupload', function () {
                var id = $(this).data('id');
                var form = $('#form-upload-' + id)[0];
                var formData = new FormData(form);

                var percent = $('#form-upload-' + id + ' .progress .progress-bar .sr-only');
                var progressbar = $('#form-upload-' + id + ' .progress .progress-bar');

                // Menampilkan progress bar
                $('div.progress-' + id).show();

                $.ajax({
                    url: form.action,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    xhr: function () {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function (evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                                var percentVal = percentComplete + '%';
                                progressbar.attr('aria-valuenow', percentComplete).css('width', percentVal).text(percentVal);
                                percent.html(percentVal);
                            }
                        }, false);
                        return xhr;
                    },
                    success: function (res) {
                        resetProgressBar(id, progressbar, percent);
                        if (res.status === 'success') {
                            dismissalert(id);
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message
                            });

                            table_dokumenpendukung.ajax.reload(null, false);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: res.message
                            });
                            table_dokumenpendukung.ajax.reload(null, false);
                            printErrorMsg(res.errors, id);
                        }
                        $('div.progress-' + id).hide();
                    },
                    error: function (xhr) {
                        resetProgressBar(id, progressbar, percent);
                        let errorMessage = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Terjadi kesalahan. Silakan coba lagi.';

                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: errorMessage,
                        });

                        table_dokumenpendukung.ajax.reload(null, false);
                        $('div.progress-' + id).hide();
                    }
                });
            });

            // Pastikan tombol close tidak memiliki event double binding
            $(document).off('click', 'a.close').on('click', 'a.close', function () {
                dismissalert($(this).data('berkas_id'));
            });

        });

        $('#ambil_data_master').on('click', function () {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Tindakan ini akan menyinkronkan format dokumen pendukung!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, sinkronkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    _showLoading();
                    $.ajax({
                        url: "{{ route('pekerjaan.paket.sinkronisasi-dokumen-pendukung') }}",
                        type: 'POST',
                        data: {
                            kode: kode
                        },
                        success: function (res) {
                            if ('success' == res.status) {
                                // Tampilkan SweetAlert dengan icon success
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: res.message
                                });

                                table_dokumenpendukung.ajax.reload(null, false)
                            } else if ('error' == res.status) {
                                
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Terjadi Kesalahan',
                                    text: res.message
                                });
                            }

                            _hideLoading();
                        },
                        error: function(xhr, status, error){
                            let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                                ? xhr.responseJSON.message 
                                : 'Terjadi kesalahan. Silakan coba lagi.';
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi kesalahan',
                                text: errorMessage,
                            });
                            _hideLoading();
                        }
                    });
                }
            });
        });
    }

    function resetProgressBar(id, progressbar, percent) {
        setTimeout(function () {
            progressbar.attr('aria-valuenow', 0).css('width', '0%').text('0%');
            percent.html('0%');
        }, 2000);
    }

    printErrorMsg = function(msg,id) {
        let message = msg['berkas']

        $(".print-error-msg"+id).find(".ul"+id).html('');
        $(".print-error-msg"+id).css('display','block');
        $(".print-error-msg"+id).find('.ul'+id).append('<li>'+message+'</li>');
    }
    
    dismissalert = function(id){
        $(".print-error-msg"+id).find(".ul"+id).html('');
        $(".print-error-msg"+id).css('display','none');
    }

    paket_selesai = function(){
        // Ambil elemen <tr> terkait checkbox yang tercentang
        var selectedNodes = $("table#table_paket_pekerjaan tbody input.dt-checkboxes:checked").closest('tr');

        // Kumpulkan data setiap baris, hanya mengambil properti yang diperlukan
        var rowsData = [];
        $(selectedNodes).each(function(index, tr) {
            var rowData = table_paket_pekerjaan.row(tr).data();
            var item = {
                kodeskpd: rowData.kodeskpd,
                kodebidang: rowData.kodebidang,
                kodeprogram: rowData.kodeprogram,
                kodekegiatan: rowData.kodekegiatan,
                kodesubkegiatan: rowData.kodesubkegiatan,
                kodepekerjaan: rowData.kodepekerjaan
            };
            rowsData.push(item);
        });

        // Mulai tampilan loading
        _showLoading();

        // Lakukan POST data berupa array item data yang sudah dikumpulkan
        $.ajax({
            url: "{{ route('pekerjaan.paket.paket-selesai') }}",
            method: 'POST',
            dataType: 'json',
            data: {
                rowsData: rowsData
            },
            success: function(res){
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Paket telah berhasil ditandai selesai!',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                // Kembalikan tampilan tombol
                $('#tanda_paket_selesai').prop('disabled', false);
                $('#tanda_paket_selesai').html('<i class="fas fa-check-square"></i> Tandai Paket Telah Selesai');

                if(res.redirect){
                    setTimeout(function(){
                        window.location.href = res.redirect;
                    }, 1500);
                } else {
                    // Reload table jika tidak ada redirect
                    table_paket_pekerjaan.ajax.reload(null, false);
                }
                // Hentikan loading dan lakukan aksi lanjutan bila perlu
                _hideLoading();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });
                
                _hideLoading();

                $('#tanda_paket_selesai').prop('disabled', false);
                $('#tanda_paket_selesai').html('<i class="fas fa-check-square"></i> Tandai Paket Telah Selesai');
            }
        });
    }

    setPpkPptk = function(){
        let form = $('#setPpkPptkForm');
        TriggerReset(form);

        $('select#ubah_ppk').select2({
            placeholder: 'Pilih Pejabat Pembuat Komitmen',
            allowClear: true,
            dropdownParent: $('div#content_setPpkPptk'),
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
        }).val(null).trigger('change');

        $('select#ubah_pptk').select2({
            placeholder: 'Pilih Pejabat Pelaksana Teknis Kegiatan',
            allowClear: true,
            dropdownParent: $('div#content_setPpkPptk'),
            ajax: {
                url: "{{ route('pekerjaan.paket.list-pptk') }}",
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
                                id: item.id,
                                text: item.nama + ' | ' + item.uraiskpd
                            };
                        })
                    };
                },
                cache: true
            }
        }).val(null).trigger('change');

        // Pastikan hanya bind 1x saat modal ditampilkan
        $('div#setPpkPptkModal')
            .off('show.bs.modal') // hindari duplikasi
            .on('show.bs.modal', function () {
                // Tangani bug scroll ketika modal ditutup
                $('div#setPpkPptkModal').off('hidden.bs.modal');
                if ($('body').hasClass('modal-open')) {
                    $('div#setPpkPptkModal').on('hidden.bs.modal', function () {
                        $('body').addClass('modal-open');
                    });
                }
            })
            .modal('show');

        // Tangani event submit form
        form.off('xform-submit').on('xform-submit', function (_, data) {
            let selectedRows = $('#table_paket_pekerjaan tbody input.dt-checkboxes:checked').closest('tr');

            let rowsData = $.map(selectedRows, function (tr) {
                let rowData = table_paket_pekerjaan.row(tr).data();
                return {
                    kodeskpd: rowData.kodeskpd,
                    kodebidang: rowData.kodebidang,
                    kodeprogram: rowData.kodeprogram,
                    kodekegiatan: rowData.kodekegiatan,
                    kodesubkegiatan: rowData.kodesubkegiatan,
                    kodepekerjaan: rowData.kodepekerjaan
                };
            });

            data.append('rowsData', JSON.stringify(rowsData)); // pastikan serialisasi
        });

        // Tangani event sukses form
        form.off('xform-success').on('xform-success', function () {
            $('#set_ppk_pptk_trigger').hide();
            $('#tanda_paket_selesai').hide();
            $('#setPpkPptkModal').modal('hide');

            table_paket_pekerjaan.one('draw', function () {
                // Uncheck all checkboxes setelah DataTable selesai reload
                $('#table_paket_pekerjaan thead th input[type="checkbox"]').prop('checked', false);
                $('#table_paket_pekerjaan tbody input.dt-checkboxes').prop('checked', false);

                // Update tampilan trigger dan tanda
                updateTandaPaketSelesai();
                setPpkPptk_f();
            });

            table_paket_pekerjaan.ajax.reload(null, false);
        });


    }

    laporan_lapangan = function(data, kode){
        if (undefined !== table_laporan_lapangan) {
            table_laporan_lapangan.destroy();
            table_laporan_lapangan.clear().draw();
        }

        table_laporan_lapangan = $('table#table_laporan_lapangan').DataTable({
            responsive: true,
            searching: true,
            autoWidth: true,
            ordering: false,
            processing: true,
            info: true,
            paging: true,
            serverSide: false,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500,  -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: 10,
            ajax: {
                url: "{{ route('pekerjaan.paket.list-laporan-lapangan') }}",
                data: {
                    kode: kode
                }
            },
            rowGroup: {
                dataSrc: ['bulan']
            },
            drawCallback: function(settings) {
                $('.leaflet-map').each(function() {
                    const mapContainer = $(this);
                    const mapId = mapContainer.attr('id');

                    // Hindari inisialisasi ulang
                    if (mapContainer.hasClass('map-initialized')) return;

                    const rowData = table_laporan_lapangan
                        .rows()
                        .data()
                        .toArray()
                        .find(row => `map-${row.id}` === mapId);

                    if (!rowData || !rowData.lokasi?.features?.[0]) return;

                    const coords = rowData.lokasi.features[0].geometry.coordinates;
                    const latlng = [coords[1], coords[0]];

                    const map = L.map(mapId).setView(latlng, 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);

                    L.marker(latlng).addTo(map);

                    mapContainer.addClass('map-initialized');
                });
            },
            columns: [
                {
                    data: 'nomor',
                    width: "5%",
                    class: 'text-center',
                    render: function(data, type, row) {
                        return row.nomor;
                    }
                },
                {
                    data: 'foto',
                    width: "35%",
                    class: 'text-center',
                    render: function(data, type, row) {
                        if (!data || data.length === 0) return '-';

                        const carouselId = `carousel-${row.id}`;
                        let indicators = '';
                        let innerItems = '';

                        data.forEach((img, index) => {
                            const isActive = index === 0 ? 'active' : '';
                            indicators += `
                                <button type="button" data-bs-target="#${carouselId}" data-bs-slide-to="${index}" class="${isActive}" aria-current="${isActive ? 'true' : 'false'}" aria-label="Slide ${index + 1}"></button>
                            `;
                            innerItems += `
                                <div class="carousel-item ${isActive} d-flex justify-content-center align-items-center" style="height: 250px;">
                                    <img class="img-fluid rounded" style="max-height: 100%; max-width: 100%; object-fit: contain;" src="${img.base64}" alt="${img.original}">
                                </div>
                            `;
                        });

                        return `
                        <div id="${carouselId}" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                ${indicators}
                            </div>
                            <div class="carousel-inner">
                                ${innerItems}
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#${carouselId}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#${carouselId}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>`;
                    }
                },
                {
                    data: 'lokasi',
                    width: "20%",
                    class: 'text-center',
                    render: function(data, type, row) {
                        try {
                            let feature = data.features[0];
                            let coords = feature.geometry.coordinates;
                            let mapId = `map-${row.id}`;
                            let lat = coords[1].toFixed(5);
                            let lng = coords[0].toFixed(5);

                            return `
                                <div id="${mapId}" style="width: 100%; height: 200px;" class="leaflet-map mb-2 rounded shadow-sm border"></div>
                                <a href="https://www.google.com/maps?q=${lat},${lng}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fa fa-map-marker-alt me-1"></i> Lihat di Google Maps
                                </a>
                            `;
                        } catch (e) {
                            return '-';
                        }
                    }
                },
                {
                    data: 'keterangan',
                    width: "30%",
                    class: 'text-left',
                    render: function(data, type, row) {
                        let res = ``;
                        res += `<span>${data || '-'}</span><br>`;
                        res += `<span class="fst-italic">Diupload oleh ${row.created_by} pada ${row.created_at}</span>`

                        return res;
                    }
                },
                {
                    data: 'realfisik',
                    width: "10%",
                    class: 'text-center',
                    render: function(data) {
                        return data ? `${parseFloat(data).toFixed(2)}` : '0.00';
                    }
                }
            ]
        });

        table_laporan_lapangan.on('draw', function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
    }

    // Integrasi
    detail_spse = function(data){
        _showLoading(); // Mulai loading

        $.ajax({
            url: "{{ route('pekerjaan.paket.integrasi-detail-spse') }}",
            data: {
                kode_spse: data.kode_spse
            },
            beforeSend: function(){
                $('#detail_spse_show').hide();
                $('#detailspseModal').modal('show');
                $('#placeholder_detail_spse').show('fade');
            },
            success: function(result){
                $('#placeholder_detail_spse').hide('fade');
                $('#detailspseLabel').text('Detail Paket SPSE');

                $('#tahun_anggaran').text(result.data.tahun_anggaran);
                $('#kode_spse').text(result.data.kd_spse);
                $('#nama_paket').text(result.data.nama_paket);
                $('#tanggal_pembuatan').text(result.data.tgl_buat_paket);
                $('#klpd').text('Pemerintah Daerah Kabupaten Bojonegoro');

                $('#satuan_kerja').text(result.data.urai_satker);
                $('#jenis_pengadaan').text(result.data.jenis_pengadaan);
                $('#metode_pengadaan').text(result.data.mtd_pemilihan + ' - ' + result.data.mtd_kualifikasi + ' - ' + result.data.mtd_evaluasi);
                $('#pagu').text(result.data.pagu);
                $('#hps').text(result.data.hps);

                $('#jenis_kontrak').text(result.data.kontrak_pembayaran);
                $('#lokasi').text(result.data.lokasi_pekerjaan);
                $('#kualifikasi_usaha').text(result.data.kualifikasi_paket);

                if (result.data.nip_nama_ppk) {
                    $('#ppk').text(result.data.nip_nama_ppk);
                } else {
                    $('#ppk').text(result.data.nip_ppk + ' - ' + result.data.nama_ppk);
                }

                $('#penyedia').text(result.data.npwp_penyedia + ' - ' + result.data.nama_penyedia);

                $('#harga_penawaran').text(result.data.nilai_penawaran);
                $('#harga_terkoreksi').text(result.data.nilai_terkoreksi);
                $('#harga_negosiasi').text(result.data.nilai_negosiasi);
                $('#nilai_kontrak').text(result.data.nilai_kontrak);
                $('#nilai_pdn').text(result.data.nilai_pdn_kontrak);
                $('#nilai_umk').text(result.data.nilai_umk_kontrak);

                $('#npwp_penyedia').text(result.data.npwp_penyedia || '-');
                $('#nama_penyedia').text(result.data.nama_penyedia || '-');
                $('#alamat_penyedia').text(result.data.alamat_penyedia || '-');
                $('#wakil_sah_penyedia').text(result.data.wakil_sah_penyedia || '-');
                $('#jabatan_wakil_penyedia').text(result.data.jabatan_wakil_penyedia || '-');
                $('#bentuk_usaha_penyedia').text(result.data.bentuk_usaha_penyedia || '-');
                $('#tipe_penyedia').text(result.data.tipe_penyedia || '-');

                $('#nomor_sppbj').text(result.data.no_sppbj || '-');
                $('#tanggal_sppbj').text(result.data.tgl_sppbj || '-');
                $('#kota_sppbj').text(result.data.kota_sppbj || '-');

                $('#nomor_ekontrak').text(result.data.no_kontrak || '-');
                $('#tanggal_ekontrak').text(result.data.tgl_kontrak || '-');
                $('#kota_ekontrak').text(result.data.kota_kontrak || '-');
                $('#tanggal_awal_ekontrak').text(result.data.tgl_kontrak_awal || '-');
                $('#tanggal_akhir_ekontrak').text(result.data.tgl_kontrak_akhir || '-');
                $('#nilai_pdn_ekontrak').text(result.data.nilai_pdn_ekontrak || '-');
                $('#nilai_umk_ekontrak').text(result.data.nilai_umk_ekontrak || '-');
                $('#jenis_ekontrak').text(result.data.jenis_kontrak || '-');

                $('#nomor_spmk_spp').text(result.data.no_spmk_spp || '-');
                $('#tanggal_spmk_spp').text(result.data.tgl_spmk_spp || '-');
                $('#kota_spmk_spp').text(result.data.kota_spmk_spp || '-');
                $('#tanggal_mulai_pekerjaan').text(result.data.tgl_mulai_pekerjaan || '-');
                $('#tanggal_selesai_pekerjaan').text(result.data.tgl_selesai_pekerjaan || '-');
                $('#waktu_penyelesaian').text(result.data.waktu_penyelesaian || '-');

                $('#nomor_bap').text(result.data.no_bap || '-');
                $('#tanggal_bap').text(result.data.tgl_bap || '-');
                $('#nomor_bast').text(result.data.no_bast || '-');
                $('#tanggal_bast').text(result.data.tgl_bast || '-');
                $('#besar_pembayaran').text(result.data.besar_pembayaran || '-');
                $('#cara_pembayaran').text(result.data.cara_pembayaran_kontrak || '-');

                $('#detail_spse_show').show('fade');
                _hideLoading(); // Selesai loading
            },
            error: function(xhr, status, error) {
                let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });
                $('#detailspseModal').modal('hide');
                _hideLoading(); // Pastikan stop juga saat error
            }
        });
    }

    detail_purchasing = function(data){
        $.ajax({
            url: "{{ route('tools.integrasi.epurchasing.detail') }}",
            data: {
                kd_paket: data.kode_epurchasing
            },
            beforeSend: function () {
                $('#data_ecat_detail').hide();
                $('#detailEpurchasingModal').modal('show');
                $('#memuat_detail_ecat').show('fade');
            },
            success: function (result) {
                $('#memuat_detail_ecat').hide('fade');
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

                $('#data_ecat_detail').html(content);
                $('#data_ecat_detail').show('fade');
            },
            error: function(xhr, status, error) {
                let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });
                $('#detailEpurchasingModal').modal('hide');
                _hideLoading(); // Pastikan stop juga saat error
            }
        });
    }

    detail_purchasingv6 = function(data){
        $.ajax({
                url: "{{ route('tools.integrasi.epurchasingv6.detail') }}",
                data: {
                    kd_paket: data.kode_epurchasingv6
                },
                beforeSend: function () {
                    $('#data_detail').hide();
                    $('#detailEpurchasingv6Modal').modal('show');
                    $('#memuat_detail').show('fade');
                },
                success: function (result) {
                    $('#memuat_detail').hide('fade');
                    $('#detailEpurchasingv6Label').text('Detail Paket E-Purchasing');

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
                                                <tr><td>Kode RUP</td><td>${value.kd_rup}</td></tr>
                                                <tr><td>Kode SEIMBANG</td><td>${value.kodepekerjaan}</td></tr>
                                                <tr><td>Nama Paket</td><td>${value.rup_nama_pkt}</td></tr>
                                                <tr><td>Sumber Dana</td><td>${value.sumber_dana}</td></tr>
                                                <tr><td>Jumlah Produk</td><td>${value.jml_produk}</td></tr>
                                                <tr><td>Ongkir (Rp)</td><td>${money(value.ongkir)}</td></tr>
                                                <tr><td>Total Harga (Rp)</td><td>${money(value.total_harga)}</td></tr>
                                                <tr><td>Tanggal Order</td><td>${value.tgl_order}</td></tr>
                                                <tr><td>Status Paket</td><td>${value.status_pkt}</td></tr>
                                                <tr><td>Status Pengiriman</td><td>${value.status_pengiriman}</td></tr>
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
                    $('#detailEpurchasingv6Modal').modal('hide');
                }
            });
    }

    detail_pencatatan_non_tender = function(data){
        $.ajax({
            url: "{{ route('pekerjaan.paket.integrasi-detail-pencatatan-non-tender') }}",
            data: {
                kd_paket: data.kode_pencatatan_non_tender
            },
            beforeSend: function(){
                $('#detail_pnt_show').hide()
                $('#detailPencatatanNonTenderModal').modal('show')
                $('#placeholder_detail_pnt').show('fade')
            },
            success: function(result){
                    $('#placeholder_detail_pnt').hide('fade')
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
                    $('#pnt_data_sirup').html(table_sirup)

                    $('#pnt_tahun_anggaran').text(result.tahun_anggaran)
                    $('#pnt_kode_paket').text(result.kd_pct)
                    $('#pnt_nama_paket').text(result.nama_paket)
                    $('#pnt_klpd').text(result.klpd)
                    $('#pnt_tanggal_pembuatan').text(result.tgl_buat_paket)
                    $('#pnt_satuan_kerja').text(result.nama_satker)
                    $('#pnt_jenis_pengadaan').text(result.kategori_pengadaan)
                    $('#pnt_metode_pengadaan').text(result.mtd_pemilihan)
                    $('#pnt_pagu').text(money(result.pagu))

                    $('#p_pnt_nama_paket').text(result.nama_paket)
                    $('#p_pnt_metode_pengadaan').text(result.mtd_pemilihan)
                    $('#p_pnt_klpd').text(result.klpd)
                    $('#p_pnt_satuan_kerja').text(result.nama_satker)
                    $('#p_pnt_pagu').text(money(result.pagu))
                    $('#p_pnt_nilai_realisasi').text(money(result.total_realisasi))
                    $('#p_pnt_nilai_umk').text(money(result.nilai_umk_pct))
                    $('#p_pnt_tanggal_paket_selesai').text(result.tgl_selesai_paket)
                    $('#p_pnt_nilai_pdn').text(money(result.nilai_pdn_pct))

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
                    
                    $('#pnt_data_realisasi').html(table_realisasi)

                    $('#detail_pnt_show').show('fade') 
            },
            error: function(xhr, status, error) {
                let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });
                $('#detailspseModal').modal('hide');
                _hideLoading(); // Pastikan stop juga saat error
            }
        })
    }

    detail_pencatatan_swakelola = function(data){
        $.ajax({
            url: "{{ route('pekerjaan.paket.integrasi-detail-pencatatan-swakelola') }}",
            data: {
                kd_paket: data.kode_pencatatan_swakelola
            },
            beforeSend: function(){
                $('#detail_ps_show').hide()
                $('#detailPencatatanSwakelolaModal').modal('show')
                $('#placeholder_detail_ps').show('fade')
            },
            success: function(result){
                $('#placeholder_detail_ps').hide('fade')
                $('#detailPencatatanSwakelolaLabel').text('Detail Paket Pencatatan Non Tender')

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

                $('#ps_data_sirup').html(table_sirup)

                $('#ps_tahun_anggaran').text(result.tahun_anggaran)
                $('#ps_kode_paket').text(result.kd_pct)
                $('#ps_nama_paket').text(result.nama_paket)
                $('#ps_klpd').text(result.klpd)
                $('#ps_tanggal_pembuatan').text(result.tgl_buat_paket)
                $('#ps_satuan_kerja').text(result.nama_satker)
                $('#ps_jenis_pengadaan').text(result.kategori_pengadaan)
                $('#ps_metode_pengadaan').text(result.mtd_pemilihan)
                $('#ps_pagu').text(money(result.pagu))

                $('#p_ps_nama_paket').text(result.nama_paket)
                $('#p_ps_metode_pengadaan').text(result.mtd_pemilihan)
                $('#p_ps_klpd').text(result.klpd)
                $('#p_ps_satuan_kerja').text(result.nama_satker)
                $('#p_ps_pagu').text(money(result.pagu))
                $('#p_ps_nilai_realisasi').text(money(result.total_realisasi))
                $('#p_ps_nilai_umk').text(money(result.nilai_umk_pct))
                $('#p_ps_tanggal_paket_selesai').text(result.tgl_selesai_paket)
                $('#p_ps_nilai_pdn').text(money(result.nilai_pdn_pct))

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
                    
                $('#ps_data_realisasi').html(table_realisasi)
                $('#detail_ps_show').show('fade') 
            },
            error: function(xhr, status, error) {
                let errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });
                $('#detailPencatatanSwakelolaModal').modal('hide');
                _hideLoading(); // Pastikan stop juga saat error
            }
        })
    }

    // Pengaturan
    pengaturan_paket = function(){
        let form = $('#form_pengaturan');
        TriggerReset(form)

        data_rules()

        $('div#PengaturanModal').on('show.bs.modal', function(){

            $('div#PengaturanModal').off('hidden.bs.modal')

            if ($('body').hasClass('modal-open')){
                $('div#PengaturanModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-success').on('xform-success', function(){
            $('div#PengaturanModal').modal('hide')
        })
    }

    data_rules = function(){
        if (undefined !== tables_pengaturan_rules) {
            tables_pengaturan_rules.destroy()
            tables_pengaturan_rules.clear().draw();
        }

        tables_pengaturan_rules = $('table#tables_pengaturan_rules').DataTable({
            responsive: true,
            searching: true,
            autoWidth: false,
            ordering: false,
            processing: true,
            serverSide: true,
            paging: false,
            info: false,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500,  -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: -1,
            ajax: {
                url: "{{ route('pekerjaan.paket.pengaturan.rules-list') }}"
            },
            drawCallback: function(settings) {
                
            },
            columns: [
                { 
                    data: "bulan",
                    width: "55%",
                    class: 'fixed-side',
                }, 
                { 
                    width: "15%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return `
                            <div class="form-check form-switch d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" name="target_keu[]" value="${row.id}" ${row.target_keuangan ? 'checked' : ''}>
                            </div>
                        `;
                    }
                }, 
                { 
                    width: "15%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return `
                            <div class="form-check form-switch d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" name="target_fis[]" value="${row.id}" ${row.target_fisik ? 'checked' : ''}>
                            </div>
                        `
                    }
                }, 
                { 
                    width: "15%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return `
                            <div class="form-check form-switch d-flex justify-content-center">
                                <input class="form-check-input" type="checkbox" name="real_fis[]" value="${row.id}" ${row.realisasi_keuangan ? 'checked' : ''}>
                            </div>
                        `
                    }
                }, 
            ]
        });
        tables_pengaturan_rules.on('draw', function(){
			$('[data-toggle="tooltip"]').tooltip()
		})
    }
</script> 
@endsection

