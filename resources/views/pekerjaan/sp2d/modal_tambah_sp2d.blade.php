<form action="{{ route('pekerjaan.sp2d.store') }}" method="POST" class="xform" id="tambahSp2dForm" enctype="multipart/form-data">
<div class="modal fade" id="tambahSp2dModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_tambahSp2d">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="tambahSp2dlabel"><i class="fas fa-pencil-alt"></i> Tambah SP2D</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="add_skpd">Perangkat Daerah</label>
                            <select
                                name="kodeskpd"
                                class="form-control custom-select"
                                style="width: 100%; height:36px;"
                                id="add_skpd">
                            </select>
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_program">Program</label>
                            <select
                                name="kodeprogram"
                                class="form-control custom-select"
                                style="width: 100%; height:36px;"
                                id="add_program">
                            </select>
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_kegiatan">Kegiatan</label>
                            <select
                                name="kodekegiatan"
                                class="form-control custom-select"
                                style="width: 100%; height:36px;"
                                id="add_kegiatan">
                            </select>
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_subkegiatan">Sub Kegiatan</label>
                            <select
                                name="kodesubkegiatan"
                                class="form-control custom-select"
                                style="width: 100%; height:36px;"
                                id="add_subkegiatan">
                            </select>
                        </div>
                        
                        <div class="form-group mt-2">
                            <label for="add_rekening">Rekening</label>
                            <select
                                name="koderekening"
                                class="form-control custom-select"
                                style="width: 100%; height:36px;"
                                id="add_rekening">
                            </select>
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_nonor_sp2d">Nomor</label>
                            <input
                                type="text"
                                name="nomor_sp2d"
                                class="form-control"
                                id="add_nonor_sp2d"
                                placeholder="Nomor..."
                                autocomplete="false">
                        </div>
                        
                        <div class="form-group mt-2">
                            <label for="add_tanggal_sp2d">Tanggal</label>
                            <input
                                type="text"
                                name="tanggal_sp2d"
                                class="form-control"
                                id="add_tanggal_sp2d"
                                placeholder="Tanggal..."
                                autocomplete="false">
                        </div>

                        <div class="form-group mt-2">
                            <label class="form-label mb-2" for="jenis_sp2d">Jenis</label>
                            
                            <div>
                                <input type="radio" class="btn-check" name="jenis_sp2d" id="sp2d-ls" value="LS" autocomplete="off" checked>
                                <label class="btn btn-sm btn-outline-success me-2" for="sp2d-ls">LS</label>
                        
                                <input type="radio" class="btn-check" name="jenis_sp2d" id="sp2d-up" value="UP" autocomplete="off">
                                <label class="btn btn-sm btn-outline-success me-2" for="sp2d-up">UP</label>

                                <input type="radio" class="btn-check" name="jenis_sp2d" id="sp2d-gu" value="GU" autocomplete="off">
                                <label class="btn btn-sm btn-outline-success me-2" for="sp2d-gu">GU</label>

                                <input type="radio" class="btn-check" name="jenis_sp2d" id="sp2d-tu" value="TU" autocomplete="off">
                                <label class="btn btn-sm btn-outline-success me-2" for="sp2d-tu">TU</label>
                            </div>
                        </div>
                        
                        <div class="form-group mt-2">
                            <label class="form-label mb-2" for="tipe_sp2d">Tipe</label>
                            
                            <div>
                                <input type="radio" class="btn-check" name="tipe_sp2d" id="sp2d" value="SP2D" autocomplete="off" checked>
                                <label class="btn btn-sm btn-outline-info me-2" for="sp2d">SP2D</label>
                        
                                <input type="radio" class="btn-check" name="tipe_sp2d" id="sp2b" value="SP2B" autocomplete="off">
                                <label class="btn btn-sm btn-outline-info me-2" for="sp2b">SP2B</label>
                                
                                <input type="radio" class="btn-check" name="tipe_sp2d" id="sp3b" value="SP3B" autocomplete="off">
                                <label class="btn btn-sm btn-outline-info me-2" for="sp3b">SP3B</label>

                                <input type="radio" class="btn-check" name="tipe_sp2d" id="spj" value="SPJ" autocomplete="off">
                                <label class="btn btn-sm btn-outline-info me-2" for="spj">SPJ</label>

                                <input type="radio" class="btn-check" name="tipe_sp2d" id="tbp" value="TBP" autocomplete="off">
                                <label class="btn btn-sm btn-outline-info me-2" for="tbp">TBP</label>

                                <input type="radio" class="btn-check" name="tipe_sp2d" id="cp" value="CP" autocomplete="off">
                                <label class="btn btn-sm btn-outline-info me-2" for="cp">CP</label>

                            </div>
                        </div>
                        
                        <div class="form-group mt-2">
                            <label for="add_deskripsi">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" id="add_deskripsi" cols="30" rows="5" placeholder="Deskripsi..."></textarea>
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_jumlah">Jumlah (Rp)</label>
                            <input
                                type="text"
                                name="jumlah"
                                class="form-control"
                                id="add_jumlah"
                                placeholder="Jumlah..."
                                autocomplete="false">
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