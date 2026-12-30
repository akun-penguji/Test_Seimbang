<form method="POST" action="{{ route('pekerjaan.paket.pengaturan.update-rules') }}" class="xform" id="form_pengaturan">
    @csrf
    @method('put')
    <div class="modal fade" id="PengaturanModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content" id="content_Pengaturan">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="Pengaturanlabel"><i class="fas fa-cogs"></i> Pengaturan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-centered table-hover mb-0" id="tables_pengaturan_rules">
                            <thead>
                                <tr class="text-center">
                                    <th class="align-middle fw-bold">Bulan</th>
                                    <th class="align-middle fw-bold">Target Keuangan</th>
                                    <th class="align-middle fw-bold">Target Fisik</th>
                                    <th class="align-middle fw-bold">Realisasi Fisik</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                        </table>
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