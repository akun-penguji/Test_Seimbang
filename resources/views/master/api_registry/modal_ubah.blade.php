<!-- Modal Ubah -->
<div class="modal fade" id="ubahDataModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="ubahDataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="content_ubahData">
            <div class="modal-header">
                <h5 class="modal-title" id="ubahDataModalLabel">Ubah Modul API</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="ubahDataForm" class="xform">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ubah_module_name" class="form-label">Nama Modul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ubah_module_name" name="module_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="ubah_module_initial" class="form-label">Inisial / Slug Modul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ubah_module_initial" name="module_initial" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="ubah_module_description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="ubah_module_description" name="module_description" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="ubah_disk" class="form-label">Storage Disk</label>
                            <input type="text" class="form-control" id="ubah_disk" name="disk">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="ubah_path" class="form-label">Storage Path</label>
                            <input type="text" class="form-control" id="ubah_path" name="path">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="ubah_validations" class="form-label">Validations (Format JSON)</label>
                            <textarea class="form-control text-monospace" id="ubah_validations" name="validations" rows="5"></textarea>
                            <small class="text-muted">Gunakan format JSON yang valid. Biarkan kosong jika tidak memerlukan validasi parameter tambahan.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnUbah">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
