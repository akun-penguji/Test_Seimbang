<div class="modal fade" id="detailSp2dRekapModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_detailSp2dRekap">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="detailSp2dRekaplabel"><i class="fas fa-folder-open"></i> Detail SP2D Rekap</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="placeholder_detail_sp2d_rekap">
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
                
                <div class="row" id="section_detail_sp2d_rekap">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-3 text-end">
                                <span>Perangkat Daerah :</span>
                            </div>
                            <div class="col-md-9">
                                <span id="skpd_sp2d_view_rekap"></span>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-3 text-end">
                                <span>Tanggal :</span>
                            </div>
                            <div class="col-md-9">
                                <span id="tanggal_sp2d_view_rekap"></span>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-3 text-end">
                                <span>Nomor :</span>
                            </div>
                            <div class="col-md-9">
                                <span id="nosp2d_sp2d_view_rekap"></span>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-3 text-end">
                                <span>Jenis :</span>
                            </div>
                            <div class="col-md-9">
                                <span id="jenissp2d_sp2d_view_rekap"></span>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-3 text-end">
                                <span>Deskripsi :</span>
                            </div>
                            <div class="col-md-9">
                                <span id="deskripsisp2d_sp2d_view_rekap"></span>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-3 text-end">
                                <span>Jumlah (Rp) :</span>
                            </div>
                            <div class="col-md-9">
                                <span id="jumlah_sp2d_view_rekap"></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 text-end">
                                <span>Rekening :</span>
                            </div>
                            <div class="col-md-9">
                                <span id="rekening_sp2d_view">
                                    <table class="table table-bordered table-md">
                                        <thead class="bg-light">
                                            <tr class="text-center">
                                                <th class="fw-bold">No</th>
                                                <th class="fw-bold">Kode</th>
                                                <th class="fw-bold">Uraian</th>
                                                <th class="fw-bold">Pekerjaan</th>
                                                <th class="fw-bold">Jumlah (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="detail_data_rekening">
                                            
                                        </tbody>
                                    </table>
                                </span>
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