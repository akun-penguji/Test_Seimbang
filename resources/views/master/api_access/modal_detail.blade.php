<!-- Modal Detail -->
<div class="modal fade" id="detailDataModal" tabindex="-1" role="dialog" aria-labelledby="detailDataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailDataModalLabel">Detail Kredensial API</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="35%">Nama Client</th>
                        <td width="5%">:</td>
                        <td id="detail_name" class="fw-bold"></td>
                    </tr>
                    <tr>
                        <th>Access Key</th>
                        <td>:</td>
                        <td><code id="detail_access_key" class="text-primary" style="word-break: break-all;"></code></td>
                    </tr>
                    <tr>
                        <th>Secret Key</th>
                        <td>:</td>
                        <td><code id="detail_secret_key" class="text-danger" style="word-break: break-all;"></code></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
