<!-- Modal Tambah -->
<div class="modal fade" id="tambahDataModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="tambahDataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="content_tambahData">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahDataModalLabel">Tambah Kredensial API</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.api-access.store') }}" method="POST" id="tambahDataForm" class="xform">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Client <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama client" required>
                    </div>
                    <div class="alert alert-info">
                        <strong>Info:</strong> Access Key dan Secret Key akan digenerate otomatis oleh sistem secara aman.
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
