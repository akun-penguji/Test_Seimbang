<div class="modal fade" id="dokumenPendukungModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_dokumenPendukung">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="dokumenPendukunglabel"><i class="fas fa-file-alt"></i> Dokumen Pendukung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-end align-self-center d-none d-md-flex mb-3">
                            <a href="javascript:void(0)" class="btn btn-primary btn-sm rounded" id="ambil_data_master">
                                <i class="fa fw fa-sync"></i>
                                Ambil Data Master
                            </a>
                        </div>
                    </div>
                    <div class="col-md-12 table-responsive">
                        <table class="table table-bordered table-hover" width="100%" id="table_dokumenpendukung">
                            <thead class="bg-apik text-white">
                                <tr>
                                    <th class="text-center">No.</th>
                                    <th class="text-center">Nama Dokumen</th>
                                    <th class="text-center">Upload</th>
                                    <th class="text-center">Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>