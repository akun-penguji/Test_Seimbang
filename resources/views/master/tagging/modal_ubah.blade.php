<div class="modal fade" id="ubahTaggingModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_ubahTagging">
            <div class="modal-header">
                <h5 class="modal-title align-self-center"
                    id="ubahTaggingModal">Ubah Tagging</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="POST" class="xform" id="ubahTaggingForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    @method('put')
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="ubah_group">Group</label>
                                <select
                                    name="group"
                                    class="form-control custom-select"
                                    style="width: 100%; height:36px;"
                                    id="ubah_group">
                                </select>
                            </div>
    
                            <div class="form-group mt-2">
                                <label for="ubah_tagging">Tagging</label>
                                <input
                                    type="text"
                                    name="tagging"
                                    class="form-control"
                                    id="ubah_tagging"
                                    placeholder="Masukan uraian tagging">
                            </div>
                        </div>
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