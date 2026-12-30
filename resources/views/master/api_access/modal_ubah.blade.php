<!-- Modal Ubah -->
<div class="modal fade" id="ubahDataModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="ubahDataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="content_ubahData">
            <div class="modal-header">
                <h5 class="modal-title" id="ubahDataModalLabel">Ubah Kredensial API</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="ubahDataForm" class="xform">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="ubah_name" class="form-label">Nama Client <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="ubah_name" name="name" required>
                    </div>
                    <hr>
                    <div class="alert alert-warning">
                        <strong>Perhatian:</strong> Kosongkan kolom di bawah ini jika Anda tidak ingin mengubah kunci akses saat ini.
                    </div>
                    <div class="mb-3">
                        <label for="ubah_access_key" class="form-label">Access Key Baru (Opsional)</label>
                        <input type="text" class="form-control" id="ubah_access_key" name="access_key" placeholder="Ketik manual atau biarkan kosong">
                    </div>
                    <div class="mb-3">
                        <label for="ubah_secret_key" class="form-label">Secret Key Baru (Opsional)</label>
                        <input type="text" class="form-control" id="ubah_secret_key" name="secret_key" placeholder="Ketik manual atau biarkan kosong">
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
