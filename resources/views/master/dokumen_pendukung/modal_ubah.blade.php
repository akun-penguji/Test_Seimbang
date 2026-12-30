<div class="modal fade" id="ubahDokumenModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_ubahDokumen">
            <div class="modal-header">
                <h5 class="modal-title align-self-center"
                    id="ubahDokumenModal">Ubah Dokumen Pendukung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="POST" action="" class="xform" id="ubahDokumenForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    @method('put')

                    <div class="form-group mt-2">
                        <label for="ubah_nama_dokumen">Nama Dokumen</label>
                        <input
                            type="text"
                            name="nama_dokumen"
                            class="form-control"
                            id="ubah_nama_dokumen"
                            placeholder="Nama Dokumen...">
                    </div>

                    <div class="form-group mt-2 ubah-status">
                        <label for="ubah_status">Status</label>
                        <div>
                            <input type="radio" class="btn-check" name="status" id="success-outlined" value="aktif" autocomplete="off">
                            <label class="btn btn-outline-success" for="success-outlined">Aktif</label>
                    
                            <input type="radio" class="btn-check" name="status" id="danger-outlined" value="non_aktif" autocomplete="off">
                            <label class="btn btn-outline-danger" for="danger-outlined">Non Aktif</label>
                        </div>
                    </div>                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>