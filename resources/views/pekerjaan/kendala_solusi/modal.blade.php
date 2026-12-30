<!-- Modal -->
<div class="modal fade" id="modalKendalaSolusi" tabindex="-1" role="dialog" aria-labelledby="modalKendalaSolusiLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKendalaSolusiLabel">Form Kendala dan Solusi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formKendalaSolusi" autocomplete="off">
                <div class="modal-body">
                    <input type="hidden" name="id" id="id_kendala_solusi">
                    
                    @if(Auth::user()->hasRole(['root', 'admin']))
                    <div class="form-group mb-3">
                        <label for="kodeskpd" class="fw-bold">Perangkat Daerah <span class="text-danger">*</span></label>
                        <select class="form-control" id="kodeskpd" name="kodeskpd" style="width: 100%;" required></select>
                    </div>
                    @else
                    <input type="hidden" name="kodeskpd" id="kodeskpd" value="{{ Auth::user()->kodeskpd }}">
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="tanggal_kendala" class="fw-bold">Tanggal Kendala <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_kendala" name="tanggal_kendala" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="tanggal_solusi" class="fw-bold">Tanggal Solusi</label>
                                <input type="date" class="form-control" id="tanggal_solusi" name="tanggal_solusi">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="kendala" class="fw-bold">Deskripsi Kendala <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="kendala" name="kendala" rows="4" required></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="solusi" class="fw-bold">Deskripsi Solusi</label>
                        <textarea class="form-control" id="solusi" name="solusi" rows="4"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times"></i> Tutup</button>
                    <button type="submit" class="btn btn-primary btn-save"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>


