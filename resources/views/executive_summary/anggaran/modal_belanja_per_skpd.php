<div class="modal fade" id="dataBelanjaPerSkpdModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen" role="document">
        <div class="modal-content" id="content_dataBelanjaPerSkpd">
            <div class="modal-header">
                <span class="modal-title align-self-center fw-bold"
                    id="dataBelanjaPerSkpdLabel"></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="chart_progres_skpd" style="height:400px;" data-echart-responsive="true">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                                <div class="spinner-border" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 table-responsive">
                        <table class="table table-bordered table-hover display" width="100%" id="table_belanja_per_skpd">
                            <thead class="bg-apik text-center">
                                <tr>
                                    <th rowspan="3" class="align-middle fw-bold">No</th>
                                    <th rowspan="3" class="align-middle fw-bold">Rekening</th>
                                    <th rowspan="3" class="align-middle fw-bold">Pagu Murni (Rp)</th>
                                    <th rowspan="3" class="align-middle fw-bold">Pagu (Rp) <i class="fas fa-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" title="Pagu ini merupakan pagu perubahan / pergeseran terakhir."></i></th>
                                    <th rowspan="3" class="align-middle fw-bold">Bobot (%)</th>
                                    <th colspan="4" class="align-middle fw-bold">Realisasi</th>
                                </tr>
                                <tr>
                                    <th colspan="2" class="align-middle fw-bold">Keuangan</th>
                                    <th colspan="2" class="align-middle fw-bold">Fisik</th>
                                </tr>
                                <tr>
                                    <th class="align-middle fw-bold">(Rp)</th>
                                    <th class="align-middle fw-bold">(%)</th>
                                    <th class="align-middle fw-bold">(%)</th>
                                    <th class="align-middle fw-bold">(%) Tertimbang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="9" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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