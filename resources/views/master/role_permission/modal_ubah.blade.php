<div class="modal fade" id="ubahRoleModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_ubahRole">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="ubahRoleModal">Ubah Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="POST" class="xform" id="ubahRoleForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    @method('put')
    
                    <div class="form-group">
                        <label class="control-label" for="uraian">Uraian</label>
                        <input type="text" class="form-control" id="ubah_uraian" name="uraian" placeholder="Masukan uraian..." autocomplete="off">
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