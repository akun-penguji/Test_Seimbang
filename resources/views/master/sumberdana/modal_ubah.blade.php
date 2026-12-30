<div class="modal fade" id="ubahSumberDanaModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_ubahSumberDana">
            <div class="modal-header">
                <h5 class="modal-title align-self-center"
                    id="ubahSumberDanaModal">Ubah Dokumen Pendukung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="POST" action="" class="xform" id="ubahSumberDanaForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    @method('put')

                    <div class="form-group mt-2">
                        <label for="ubah_kodedana">Kode Dana</label>
                        <input
                            type="text"
                            name="kodedana"
                            class="form-control"
                            id="ubah_kodedana"
                            placeholder="Kode Dana...">
                    </div>

                    <div class="form-group mt-2">
                        <label for="ubah_uraisumberdana">Nama Sumber Dana</label>
                        <input
                            type="text"
                            name="uraisumberdana"
                            class="form-control"
                            id="ubah_uraisumberdana"
                            placeholder="Nama Sumber Dana...">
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