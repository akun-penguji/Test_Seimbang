<div class="modal fade" id="ubahSkpdModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_ubahSkpd">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="ubahSkpdModal">Ubah Perangkat Daerah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="POST" class="xform" id="ubahSkpdForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    @method('put')
    
                    <div class="form-group mb-2">
                        <label class="control-label" for="satker">Satker Sirup</label>
                        <select name="satker" id="ubah_satker" class="form-control custom-select" style="width: 100%;height: 36px;" @if (!Auth::user()->hasRole('root')) disabled @endif></select>
                    </div>

                    <div class="form-group mb-2">
                        <label class="control-label" for="k_asisten">Asisten</label>
                        <select name="k_asisten" id="ubah_k_asisten" class="form-control custom-select" style="width: 100%;height: 36px;" @if (!Auth::user()->hasRole('root')) disabled @endif></select>
                    </div>
    
                    <div class="form-group mb-2">
                        <label class="control-label" for="uraiskpd">Nama Perangkat Daerah</label>
                        <input type="text" class="form-control" id="ubah_uraiskpd" name="uraiskpd" placeholder="Masukan Nama SKPD..." autocomplete="off">
                    </div>
    
                    <div class="form-group mb-2">
                        <label class="control-label" for="singkatskpd">Nama Singkat Perangkat Daerah</label>
                        <input type="text" class="form-control" id="ubah_singkatskpd" name="singkatskpd" placeholder="Masukan Nama Singkat SKPD..." autocomplete="off">
                    </div>
    
                    <div class="form-group mb-2">
                        <label class="control-label" for="kepala_nama">Nama Kepala Dinas</label>
                        <input type="text" class="form-control" id="ubah_kepala_nama" name="kepala_nama" placeholder="Masukan Nama SKPD..." autocomplete="off">
                    </div>
    
                    <div class="form-group mb-2">
                        <label class="control-label" for="kepala_nip">NIP Kepala Dinas</label>
                        <input type="text" class="form-control" id="ubah_kepala_nip" name="kepala_nip" placeholder="Masukan NIP Kepala Dinas..." autocomplete="off">
                    </div>
    
                    <div class="form-group mb-2">
                        <label class="control-label" for="kepala_pangkat">Pangkat Kepala Dinas</label>
                        <input type="text" class="form-control" id="ubah_kepala_pangkat" name="kepala_pangkat" placeholder="Masukan Pangkat Kepala Dinas..." autocomplete="off">
                    </div>
    
                    <div class="form-group mb-2">
                        <label class="control-label" for="kepala_jabatan">Jabatan Kepala Dinas</label>
                        <input type="text" class="form-control" id="ubah_kepala_jabatan" name="kepala_jabatan" placeholder="Masukan Jabatan Kepala Dinas..." autocomplete="off">
                    </div>

                    <div class="form-group mb-2 mt-3">
                        <div class="form-check form-switch form-switch-md mb-3" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="ubah_sp2d_manual" name="sp2d_manual" value="1" @if (!Auth::user()->hasRole('root')) disabled @endif>
                            <label class="form-check-label fw-bold" for="ubah_sp2d_manual">SP2D Manual</label>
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