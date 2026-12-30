<form method="POST" action="" class="xform" id="form_input_angkas">
    @csrf
    @method('put')
    <div class="modal fade" id="InputAngkasModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content" id="content_InputAngkas">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold" id="InputAngkaslabel">
                        <i class="fas fa-bitcoin"></i> Input Angkas
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <!-- INFORMASI KEGIATAN -->
                        <div class="col-md-12">
                            <div class="alert alert-secondary" role="alert">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Tahun Anggaran</span>
                                                <span class="fs-6" id="progres_ket_tahun">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Perangkat Daerah</span>
                                                <span class="fs-6" id="progres_ket_skpd">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Bidang Urusan</span>
                                                <span class="fs-6" id="progres_ket_bidang">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Program</span>
                                                <span class="fs-6" id="progres_ket_program">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Kegiatan</span>
                                                <span class="fs-6" id="progres_ket_kegiatan">-</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row">
                                            
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Sub Kegiatan</span>
                                                <span class="fs-6" id="progres_ket_sub_kegiatan">-</span>
                                            </div>
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Pagu (Rp)</span>
                                                <span class="fw-bold fs-6 text-success" id="progres_ket_pagu">-</span>
                                            </div>
                                            <!-- Tambahan: Pagu Sudah Digunakan dan Sisa -->
                                            <div class="col-md-12 mb-2">
                                                <span class="fw-bold fs-6 d-block">Pagu Sudah Digunakan (Rp)</span>
                                                <span class="fw-bold fs-6 text-primary" id="progres_ket_terpakai">0</span>
                                            </div>
                                            <div class="col-md-12">
                                                <span class="fw-bold fs-6 d-block">Sisa Pagu (Rp)</span>
                                                <span class="fw-bold fs-6 text-danger" id="progres_ket_sisa">0</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TABEL INPUT -->
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-striped table-centered table-hover mb-0" id="tables_input_angkas">
                                    <thead>
                                        <tr class="text-center">
                                            <th rowspan="2" class="align-middle fw-bold">Bulan</th>
                                            <th colspan="3" class="align-middle fw-bold">Rencana Keuangan</th>
                                            <th colspan="2" class="align-middle fw-bold">Realisasi Keuangan</th>
                                            <th colspan="2" class="align-middle fw-bold">Fisik</th>
                                        </tr>
                                        <tr class="text-center">
                                            <th class="align-middle fw-bold">(Rp)</th>
                                            <th class="align-middle fw-bold">Akumulasi (Rp)</th>
                                            <th class="align-middle fw-bold">Persen (%)</th>
                                            <th class="align-middle fw-bold">(Rp)</th>
                                            <th class="align-middle fw-bold">Persen (%)</th>
                                            <th class="align-middle fw-bold">Rencana (%)</th>
                                            <th class="align-middle fw-bold">Realisasi (%)</th>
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
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </div>
        </div>
    </div>
</form>
