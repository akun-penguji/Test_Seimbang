<form action="{{ route('master.dokumen-pendukung.store') }}" method="POST" class="xform" id="tambahDokumenForm" enctype="multipart/form-data">
<div class="modal fade" id="tambahDokumenModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_tambahDokumen">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="tambahDokumenlabel"><i class="fas fa-pencil-alt"></i> Tambah Dokumen Pendukung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
    
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mt-2">
                            <label for="add_nama_dokumen">Dokumen Pendukung</label>
                            <input
                                type="text"
                                name="nama_dokumen"
                                class="form-control"
                                id="add_nama_dokumen"
                                placeholder="Dokumen Pendukung...">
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