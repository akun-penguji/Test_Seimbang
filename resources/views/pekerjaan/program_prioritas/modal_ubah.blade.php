<div class="modal fade" id="ubahProgramPrioritasModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_ubahProgramPrioritas">
            <div class="modal-header">
                <h5 class="modal-title align-self-center"
                    id="ubahProgramPrioritasModal">Ubah Program Prioritas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="POST" action="" class="xform" id="ubahProgramPrioritasForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    @method('put')

                    <div class="form-group mt-2">
                        <label for="ubah_uraian">Nama Program Prioritas</label>
                        <input
                            type="text"
                            name="uraian"
                            class="form-control"
                            id="ubah_uraian"
                            placeholder="Nama Program Prioritas...">
                    </div>         
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>