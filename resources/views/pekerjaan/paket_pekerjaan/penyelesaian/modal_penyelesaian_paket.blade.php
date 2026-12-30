<form action="" method="POST" class="xform" id="bastForm" enctype="multipart/form-data">
    <div class="modal fade" id="bastModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" id="content_bast">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="bastlabel"><i class="far fa-check-square"></i> Serah Terima Pekerjaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    @method('put')
                    
                    <div class="form-group">
                        <label class="control-label" for="ubah_tanggal_bast">Tanggal Berita Acara Serah Terima (BAST)</label>
                        <input type="text" name="tanggal_bast" class="form-control" id="ubah_tanggal_bast" placeholder="..." autocomplete="off">
                    </div>  

                    <div class="form-group mt-2">
                        <label class="control-label" for="ubah_nomor_bast">Nomor Berita Acara Serah Terima (BAST)</label>
                        <input type="text" name="nomor_bast" class="form-control" id="ubah_nomor_bast" placeholder="..." autocomplete="off">
                    </div> 

                    <div class="form-group mt-2">
                        <label class="control-label">Lampiran BAST</label>
                        <div id="bast_dropzone" class="dropzone">
                            <div class="dz-message">
                                <h4>Klik atau tarik file ke sini untuk mengunggah</h4>
                                <span class="text-muted">Maksimal 2MB (PDF)</span>
                            </div>
                        </div>
                        <div id="bast_file_container" class="mt-2" style="display:none;">
                            <a href="#" id="bast_file_link" target="_blank" class="btn btn-sm btn-info">
                                <i class="fas fa-download"></i> Unduh Lampiran BAST Saat Ini
                            </a>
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

<form action="" method="POST" class="xform" id="bapForm" enctype="multipart/form-data">
    <div class="modal fade" id="bapModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" id="content_bap">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="baplabel"><i class="far fa-check-square"></i> Penyelesaian Pekerjaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    @method('put')
                    
                    <div class="form-group mt-2">
                        <label class="control-label" for="ubah_tanggal_bap">Tanggal Berita Acara Penyelesaian (BAP)</label>
                        <input type="text" name="tanggal_bap" class="form-control" id="ubah_tanggal_bap" placeholder="..." autocomplete="off">
                    </div> 

                    <div class="form-group mt-2">
                        <label class="control-label" for="ubah_nomor_bap">Nomor Berita Acara Penyelesaian (BAP)</label>
                        <input type="text" name="nomor_bap" class="form-control" id="ubah_nomor_bap" placeholder="..." autocomplete="off">
                    </div> 

                    <div class="form-group mt-2">
                        <label class="control-label">Lampiran BAP</label>
                        <div id="bap_dropzone" class="dropzone">
                            <div class="dz-message">
                                <h4>Klik atau tarik file ke sini untuk mengunggah</h4>
                                <span class="text-muted">Maksimal 2MB (PDF)</span>
                            </div>
                        </div>
                        <div id="bap_file_container" class="mt-2" style="display:none;">
                            <a href="#" id="bap_file_link" target="_blank" class="btn btn-sm btn-info">
                                <i class="fas fa-download"></i> Unduh Lampiran BAP Saat Ini
                            </a>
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