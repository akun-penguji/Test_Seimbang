<form action="{{ route('master.sumberdana.store') }}" method="POST" class="xform" id="tambahSumberdanaForm" enctype="multipart/form-data">
<div class="modal fade" id="tambahSumberdanaModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_tambahSumberdana">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="tambahSumberdanalabel"><i class="fas fa-pencil-alt"></i> Tambah Sumber Dana</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
    
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mt-2">
                            <label for="add_kodedana">Kode Dana</label>
                            <input
                                type="text"
                                name="kodedana"
                                class="form-control"
                                id="add_kodedana"
                                placeholder="Kode Dana...">
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_uraisumberdana">Nama Sumber Dana</label>
                            <input
                                type="text"
                                name="uraisumberdana"
                                class="form-control"
                                id="add_uraisumberdana"
                                placeholder="Nama Sumber Dana...">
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