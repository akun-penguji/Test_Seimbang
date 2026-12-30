<form action="{{ route('pekerjaan.program-prioritas.store') }}" method="POST" class="xform" id="tambahProgramPrioritasForm" enctype="multipart/form-data">
<div class="modal fade" id="tambahProgramPrioritasModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_tambahProgramPrioritas">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="tambahProgramPrioritaslabel"><i class="fas fa-pencil-alt"></i> Tambah Program Prioritas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
    
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mt-2">
                            <label for="add_uraian">Nama Program Prioritas</label>
                            <input
                                type="text"
                                name="uraian"
                                class="form-control"
                                id="add_uraian"
                                placeholder="Nama Program Prioritas...">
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