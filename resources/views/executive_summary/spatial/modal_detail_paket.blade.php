<div class="modal fade" id="detailPaketModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_detailPaket">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="detailPaketlabel"><i class="fas fa-search-plus"></i> Detail Paket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="placeholder_detail_paket">
                    <div class="col-md-12">
                        <div>
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                                <div class="spinner-border" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" id="detail_paket_show">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Perangkat Daerah :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="pd_view_detail">-</span>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Bidang Urusan :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="bidang_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Program :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="program_view_detail">-</span>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Kegiatan :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="kegiatan_view_detail">-</span>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Sub Kegiatan :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="subkegiatan_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Paket Pekerjaan :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="namapaket_view_detail">-</span>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Volume :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="volume_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Spesifikasi :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="spesifikasi_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Lokasi :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="lokasi_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Jenis Pengadaan :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="jenispengadaan_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Metode Pengadaan :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="metodepengadaan_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Sumber Dana :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="sumberdana_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Pagu (Rp)</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="pagu_view_detail">-</span>
                            </div>
                            <div class="control-label text-end col-md-4">
                            </div>
                            <div class="col-md-8">
                                <table class="table" id="rekening_view_detail">
                                    <tbody >
                                        <tr>
                                            <td colspan="2">Tidak Ada Rekening</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Tanggal Kebutuhan :</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="tanggalkebutuhan_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Tanggal Pekerjaan</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="tanggalpekerjaan_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Tanggal Pemilihan</span>
                            </div>
                            <div class="col-md-8">
                                <span class="fs-6" id="tanggalpemilihan_view_detail">-</span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Pradipa :</span>
                            </div>
                            <div class="col-md-1">
                                <span class="fs-6" id="pradipa_view_detail">-</span>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">DAK :</span>
                            </div>
                            <div class="col-md-3">
                                <span class="fs-6" id="dak_view_detail">-</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">PDN :</span>
                            </div>
                            <div class="col-md-1">
                                <span class="fs-6" id="pdn_view_detail">-</span>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">UKM</span>
                            </div>
                            <div class="col-md-3">
                                <span class="fs-6" id="ukm_view_detail">-</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 text-end">
                                <span class="fw-bold fs-6 d-block">Proyek Strategis :</span>
                            </div>
                            <div class="col-md-1">
                                <span class="fs-6" id="proyek_strategis_view_detail">-</span>
                            </div>
                        </div>
        
                        <hr />
        
                        <div class="row">
                            <div class="col-md-12">
                                <div style="width: 100%; height: 500px;" id="detail_map"></div>
                            </div>        
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>