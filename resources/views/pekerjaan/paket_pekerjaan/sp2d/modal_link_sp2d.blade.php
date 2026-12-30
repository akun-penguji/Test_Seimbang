<form method="post" action="{{ route('pekerjaan.paket.link-sp2d') }}" class="xform" id="form_link_sp2d">
    <div class="modal fade" id="linkSp2dModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content" id="content_linkSp2d">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="linkSp2dlabel"><i class="fas fa-link"></i> Link SP2D</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row" id="placeholder_link_sp2d">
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
                    
                    <div class="row" id="section_link_sp2d">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Perangkat Daerah :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="skpd_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Program :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="program_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Kegiatan :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="kegiatan_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Sub Kegiatan :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="subkegiatan_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Rekening :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="rekening_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Tanggal :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="tanggal_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Nomor :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="nosp2d_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Jenis :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="jenissp2d_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Deskripsi :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="deskripsisp2d_l_sp2d_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Jumlah (Rp) :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="jumlah_l_sp2d_view"></span>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="alokasi_jumlah_sp2d">Alokasi (Rp)</label>
                                        <input type="text" name="jumlah" class="form-control text-right" id="alokasi_jumlah_sp2d" placeholder="Alokasi (Rp)">
                                    </div>
                                </div>
                            </div>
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