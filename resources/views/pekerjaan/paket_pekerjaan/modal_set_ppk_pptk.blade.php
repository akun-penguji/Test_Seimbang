<form action="{{ route('pekerjaan.paket.set-ppk-pptk') }}" method="POST" class="xform" id="setPpkPptkForm" enctype="multipart/form-data">
    <div class="modal fade" id="setPpkPptkModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" id="content_setPpkPptk">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="setPpkPptklabel"><i class="fas fa-pencil-alt"></i> Set PPK dan PPTK</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    @method('put')
                    
                    <div class="form-group mt-2">
                        <label for="ubah_ppk">Pejabat Pembuat Komitmen</label>
                        <select name="ppk" class="form-control custom-select" style="width: 100%; height:36px;" id="ubah_ppk"></select>
                    </div>
                    
                    <div class="form-group mt-2">
                        <label for="ubah_pptk">Pejabat Pelaksana Teknis Kegiatan</label>
                        <select name="pptk" class="form-control custom-select" style="width: 100%; height:36px;" id="ubah_pptk"></select>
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