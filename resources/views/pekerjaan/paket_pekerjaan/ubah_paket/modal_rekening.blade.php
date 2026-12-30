<div class="modal fade" id="ubahrekeningpaketModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_ubahrekeningpaket">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="ubahrekeningpaketlabel"><i class="fas fa-pencil-alt"></i> Rekening Belanja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-hover" id="ubah_rekening">
                    <thead class="bg-apik text-white">
                        <tr>
                            <th class="text-center align-middle fw-bold">
                                <div class="checkbox">
                                    <div class="form-check">
                                        <input
                                            type="checkbox"
                                            name="all_rekening"
                                            id="ubah_all_rekening_check" 
                                            class="form-check-input"
                                            checked>
                                        <label for="ubah_all_rekening_check" class="form-check-label text-white ms-3">
                                            Rekening
                                        </label> 
                                    </div>
                                </div>
                            </th>
                            <th class="text-center align-middle fw-bold">Pagu</th>
                            <th class="text-center align-middle fw-bold">Digunakan Paket Lain</th>
                            <th class="text-center align-middle fw-bold">Sisa</th>
                            <th class="text-center align-middle fw-bold">Pagu Paket</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>