<!-- Modal Tambah -->
<div class="modal fade" id="tambahDataModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="tambahDataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="content_tambahData">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahDataModalLabel">Tambah Modul API</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.api-registry.store') }}" method="POST" id="tambahDataForm" class="xform">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="module_name" class="form-label">Nama Modul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="module_name" name="module_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="module_initial" class="form-label">Inisial / Slug Modul <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="module_initial" name="module_initial" placeholder="misal: master_skpd" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="module_description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="module_description" name="module_description" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="disk" class="form-label">Storage Disk</label>
                            <input type="text" class="form-control" id="disk" name="disk" placeholder="misal: public, local, s3">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="path" class="form-label">Storage Path</label>
                            <input type="text" class="form-control" id="path" name="path" placeholder="misal: json/master_skpd.json">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="validations" class="form-label">Validations (Format JSON)</label>
                            <textarea class="form-control text-monospace" id="validations" name="validations" rows="5" placeholder='{ "tahun": "required|integer", "id": "nullable" }'></textarea>
                            <small class="text-muted">Gunakan format JSON yang valid. Biarkan kosong jika tidak memerlukan validasi parameter tambahan.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
