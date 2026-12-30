<!-- Modal Detail -->
<div class="modal fade" id="detailDataModal" tabindex="-1" role="dialog" aria-labelledby="detailDataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailDataModalLabel">Detail Modul API</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="30%">Nama Modul</th>
                        <td width="5%">:</td>
                        <td id="detail_module_name" class="fw-bold"></td>
                    </tr>
                    <tr>
                        <th>Inisial / Slug</th>
                        <td>:</td>
                        <td><code id="detail_module_initial" class="text-primary"></code></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>:</td>
                        <td id="detail_module_description"></td>
                    </tr>
                    <tr>
                        <th>Storage Disk</th>
                        <td>:</td>
                        <td id="detail_disk"></td>
                    </tr>
                    <tr>
                        <th>Storage Path</th>
                        <td>:</td>
                        <td id="detail_path"></td>
                    </tr>
                    <tr>
                        <th>Validations (JSON)</th>
                        <td>:</td>
                        <td><pre><code id="detail_validations" class="bg-light p-2 d-block text-monospace" style="white-space: pre-wrap; word-wrap: break-word;"></code></pre></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
