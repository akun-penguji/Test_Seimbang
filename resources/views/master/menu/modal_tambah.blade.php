<div class="modal fade" id="tambahMenuModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_tambahMenu">
            <div class="modal-header">
                <h5 class="modal-title align-self-center"
                    id="tambahMenuModal">Tambah Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{ route('master.menu.store') }}" method="POST" class="xform" id="tambahMenuForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
    
                    <div class="form-group mb-3">
                        <label class="control-label" for="label">Label</label>
                        <select name="label" id="label" class="form-control" style="width: 100%;height: 36px;"></select>
                    </div>
    
                    <div class="form-group mb-3">
                        <label class="control-label" for="parent">Parent</label>
                        <select name="parent" id="parent" class="form-control" style="width: 100%;height: 36px;"></select>
                    </div>
    
                    <div class="form-group mb-3">
                        <label class="control-label" for="no_urut">No Urut</label>
                        <input type="text" class="form-control" id="no_urut" name="no_urut" placeholder="Nomor Urut..." autocomplete="off">
                    </div>
    
                    <div class="form-group mb-3">
                        <label class="control-label" for="nama">Nama</label>
                        <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama..." autocomplete="off">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="control-label" for="deskripsi">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" id="deskripsi" placeholder="Deskripsi..." autocomplete="off">
                    </div>
    
                    <div class="form-group mb-3">
                        <label class="control-label" for="icon">Icon</label>
                        <select name="icon" id="icon" class="form-control custom-select" style="width: 100%;height: 36px;"></select>
                    </div>
    
                    <div class="form-group mb-3">
                        <label class="control-label" for="level">Level</label>
                        <select name="role[]" id="level" class="form-control select2" multiple style="width: 100%; height:36px;"></select> 
                    </div>
    
                    <div class="form-group mb-3">
                        <label class="control-label d-block">Tipe Akses</label>
                        <div class="d-flex flex-wrap gap-4">
                            <div>
                                <label class="d-block mb-1 font-weight-normal text-muted" style="font-weight: 400;" for="is_menu">Sebagai Menu?</label>
                                <div>
                                    <input type="checkbox" id="is_menu" name="is_menu" data-size="xs" checked>
                                </div>
                            </div>
                            <div>
                                <label class="d-block mb-1 font-weight-normal text-muted" style="font-weight: 400;" for="is_link">Sebagai Link?</label>
                                <div>
                                    <input type="checkbox" id="is_link" name="is_link" data-size="xs">
                                </div>
                            </div>
                            <div>
                                <label class="d-block mb-1 font-weight-normal text-muted" style="font-weight: 400;" for="is_action">Sebagai Action/Aksi?</label>
                                <div>
                                    <input type="checkbox" id="is_action" name="is_action" data-size="xs">
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="form-group mb-3">
                        <label class="control-label" for="isactive">Aktif?</label>
                        <div>
                            <input type="checkbox" class="custom-control-input" id="isactive" name="isactive" data-size="xs">
                        </div>
                    </div>
    
                    <div class="form-group mb-3">
                        <label class="control-label" for="route">Route</label>
                        <input type="text" name="route" class="form-control" id="route" placeholder="Route..." autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>