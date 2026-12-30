<div class="modal fade" id="sp2dModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_sp2d">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="sp2dlabel"><i class="fas fa-folder-open"></i> SP2D Paket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link tab_sp2d_belum_terhubung active" data-bs-toggle="tab" href="#sp2d_belum_terhubung"
                                    role="tab">SP2D Belum Terhubung <span class="badge bg-danger" id="info_total_sp2d_belum_terhubung" style="display: none;">0</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link tab_sp2d_telah_terhubung" data-bs-toggle="tab" href="#sp2d_telah_terhubung"
                                    role="tab">SP2D Telah Terhubung <span class="badge bg-success" id="info_total_sp2d_telah_terhubung" style="display: none;">0</span></a>
                            </li>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div class="tab-pane active p-3" id="sp2d_belum_terhubung" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_sp2d_belum_terhubung">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">Aksi</th>
                                                <th class="align-middle fw-bold">Nomor</th>
                                                <th class="align-middle fw-bold">Deskripsi</th>
                                                <th class="align-middle fw-bold">Jenis</th>
                                                <th class="align-middle fw-bold">Nilai (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="5" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                                            </tr>
                                        </tbody>
                                        <tfoot id="tfoot_sp2d_belum_terhubung" class="bg-light" style="display: none;">
                                            <tr>
                                                <td colspan="4" class="text-center fw-bold">Total (Rp)</td>
                                                <td class="text-end fw-bold">0</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane p-3" id="sp2d_telah_terhubung" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_sp2d_telah_terhubung">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">Aksi</th>
                                                <th class="align-middle fw-bold">Nomor</th>
                                                <th class="align-middle fw-bold">Deskripsi</th>
                                                <th class="align-middle fw-bold">Jenis</th>
                                                <th class="align-middle fw-bold">Nilai (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="5" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                                            </tr>
                                        </tbody>
                                        <tfoot id="tfoot_sp2d_telah_terhubung" class="bg-light" style="display: none">
                                            <tr>
                                                <td colspan="4" class="text-center fw-bold">Total (Rp)</td>
                                                <td class="text-end fw-bold">0</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>