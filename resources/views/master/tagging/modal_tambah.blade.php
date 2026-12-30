<form action="{{ route('master.tagging.store') }}" method="POST" class="xform" id="tambahTaggingForm" enctype="multipart/form-data">
<div class="modal fade" id="tambahTaggingModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_tambahTagging">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="tambahTagginglabel"><i class="fas fa-pencil-alt"></i> Tambah Tagging</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
    
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="add_group">Group</label>
                            <select
                                name="group"
                                class="form-control custom-select"
                                style="width: 100%; height:36px;"
                                id="add_group">
                            </select>
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_tagging">Tagging</label>
                            <input
                                type="text"
                                name="tagging"
                                class="form-control"
                                id="add_tagging"
                                placeholder="Masukan uraian tagging">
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