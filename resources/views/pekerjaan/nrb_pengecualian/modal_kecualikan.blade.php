<form action="" method="POST" class="xform" id="kecualikanKegiatanForm" enctype="multipart/form-data">
    @csrf
    @method('put')
    <div class="modal fade" id="kecualikanKegiatanModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content" id="content_kecualikanKegiatan">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="kecualikanKegiatanlabel"><i class="fas fa-folder-open"></i> Daftar Pengecualian Sub Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" data-simplebar style="height: 500px;">
                    <div class="row" id="placeholder_kecualikan_kegiatan">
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
                    
                    <div class="row" id="section_kecualikan_kegiatan">
                        <div class="col-md-12">
                            <div id="list_subkegiatan_dikecualikan"></div>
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