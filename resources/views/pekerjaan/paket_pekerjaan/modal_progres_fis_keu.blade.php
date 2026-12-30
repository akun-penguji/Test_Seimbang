<form method="POST" action="" class="xform" id="form_paket_progres">
    @csrf
    @method('put')
    <div class="modal fade" id="progresFisKeuModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-fullscreen" role="document">
            <div class="modal-content" id="content_progresFisKeu">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="progresFisKeulabel"><i class="fas fa-chart-line"></i> Progres Fisik dan Keuangan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div id="placeholder_paket_progres">
                                <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="body_progres_fisik_keu">
                        <input type="hidden" id="pagu_paket">

                        <div class="col-md-12">
                            <div class="alert alert-secondary" role="alert">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Tahun Anggaran</span>
                                                <span class="fs-6" id="progres_ket_tahun">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Perangkat Daerah</span>
                                                <span class="fs-6" id="progres_ket_skpd">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Bidang Urusan</span>
                                                <span class="fs-6" id="progres_ket_bidang">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Program</span>
                                                <span class="fs-6" id="progres_ket_program">-</span>
                                            </div>
                                        </div>
                                    </div>
            
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Kegiatan</span>
                                                <span class="fs-6" id="progres_ket_kegiatan">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Sub Kegiatan</span>
                                                <span class="fs-6" id="progres_ket_sub_kegiatan">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Nama Paket</span>
                                                <span class="fs-6" id="progres_ket_nama_paket">-</span>
                                            </div>
                                            <div class="col-md-12">
                                                <span class="fw-bold fs-6 d-block">Pagu (Rp)</span>
                                                <span class="fs-6" id="progres_ket_pagu">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div id="chart_paket_progres" style="height:400px;" data-echart-responsive="true">
                            </div>
                        </div>

                        <div class="col-md-2 mt-2 mb-2 text-start">
                        <div id="note"><b style="color:red">*) Kondisi Sampai Dengan</b></div>
                        </div>

                        <div class="col-md-6 mt-2 mb-2 text-end fw-bold fs-6">
                            <div id="progrespanel_sisapagupaket"></div>
                        </div>

                        <div class="col-md-4 mt-2 mb-2 text-end fw-bold fs-6">
                            <div id="progrespanel_pagupaket"></div>
                        </div>

                        <div class="col-md-12">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-apik text-center">
                                    <tr>
                                        <th class="text-center align-middle" width="25%">Bulan</th>
                                        <th class="text-center align-middle" width="25%">Target Keuangan (Rp)</th>
                                        <th class="text-center align-middle" width="25%">Realisasi Keuangan (Rp)</th>
                                        <th class="text-center align-middle" width="10%">Target Fisik (%)</th>
                                        <th class="text-center align-middle" width="15%">Realisasi Fisik (%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $i = 1;
                                        $label_bulan = labelBulan();
                                    ?>
                                    @foreach($label_bulan as $bulan)
                                        <tr>
                                            <th class="input-row-1 fw-bold">{{$bulan}}</th>
                                            <td class="input-row-2">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <input
                                                            type="text"
                                                            name=""
                                                            id="view_targetkeu{{$i}}"
                                                            i="{{$i}}"
                                                            class="form-control-plaintext text-right view-targetkeu"
                                                            disabled>
                                                        <input
                                                            type="text"
                                                            name="targetkeu[{{$i}}]"
                                                            id="update_targetkeu{{$i}}"
                                                            i="{{$i}}"
                                                            class="form-control text-right update-targetkeu" autocomplete="off">

                                                    </div>
                                                    <div class="col-md-4">
                                                        <input
                                                            type="text"
                                                            name=""
                                                            id="view_targetkeu_persen{{$i}}"
                                                            i="{{$i}}"
                                                            class="form-control-plaintext text-center view-targetkeu-persen"
                                                            disabled>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="input-row-2">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <input
                                                            type="text"
                                                            name=""
                                                            id="view_realkeu{{$i}}"
                                                            i="{{$i}}"
                                                            class="form-control-plaintext text-end view-realkeu"
                                                            disabled>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input
                                                            type="text"
                                                            name=""
                                                            id="view_realkeu_persen{{$i}}"
                                                            i="{{$i}}"
                                                            class="form-control-plaintext text-center view-realkeu-persen"
                                                            disabled>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="input-row-3">
                                                <input
                                                    type="text"
                                                    name=""
                                                    id="view_targetfisik{{$i}}"
                                                    i="{{$i}}"
                                                    class="form-control-plaintext text-center view-targetfisik"
                                                    disabled>
                                                <input
                                                    type="text"
                                                    name="targetfisik[{{$i}}]"
                                                    id="update_targetfisik{{$i}}"
                                                    i="{{$i}}"
                                                    class="form-control text-center update-targetfisik">
                                            </td>
                                            <td class="input-row-4">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <input
                                                            type="text"
                                                            name=""
                                                            id="view_realfisik{{$i}}"
                                                            i="{{$i}}"
                                                            class="form-control-plaintext text-center view-realfisik"
                                                            disabled>
                                                        <input
                                                            type="text"
                                                            name="realfisik[{{$i}}]"
                                                            id="update_realfisik{{$i}}"
                                                            i="{{$i}}"
                                                            class="form-control text-center update-realfisik">
                                                    </div>
                                                    {{-- <div class="col-md-4 text-center">
                                                        <button
                                                            onclick="return false"
                                                            class="btn btn-sm waves-effect waves-light btn-success foto_paket_trigger"
                                                            i="{{$i}}">
                                                            <i class="ti-image"></i>
                                                        </button>
                                                    <div> --}}
                                                </div>
                                            </td>
                                        </tr>
                                        <?php $i++ ?>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>
</form>