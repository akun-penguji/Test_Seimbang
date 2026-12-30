<form action="{{ route('master.pengguna.store') }}" method="POST" class="xform" id="tambahPenggunaForm" enctype="multipart/form-data">
<div class="modal fade" id="tambahPenggunaModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_tambahPengguna">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="tambahPenggunalabel"><i class="fas fa-pencil-alt"></i> Tambah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
    
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="add_level">Level</label>
                            <select
                                name="level"
                                class="form-control custom-select"
                                style="width: 100%; height:36px;"
                                id="add_level">
                            </select>
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_email">Email</label>
                            <input
                                type="text"
                                name="email"
                                class="form-control"
                                id="add_email"
                                placeholder="Email">
                        </div>
    
                        <div class="form-group mt-2">
                            <label for="add_username">Username (Authentication Name)</label>
                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                id="add_username"
                                placeholder="Username (Authentication Name)">
                        </div>
    
                        <div class="form-group mt-2">
                            <label for="add_password">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                id="add_password"
                                placeholder="Password">
                        </div>
    
                        <div class="form-group mt-2">
                            <label for="add_confirmpassword">Konfirmasi Password</label>
                            <input
                                type="password"
                                name="confirmpassword"
                                class="form-control"
                                id="add_confirmpassword"
                                placeholder="Konfirmasi Password">
                        </div>
    
                        <div class="form-group mt-2">
                            <label for="add_nama">Nama Lengkap</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                id="add_nama"
                                placeholder="Nama Lengkap">
                        </div>

                        <div class="form-group mt-2 add-alamat" style="display: none;">
                            <label for="add_alamat">Alamat</label>
                            <input
                                type="text"
                                name="alamat"
                                class="form-control"
                                id="add_alamat"
                                placeholder="Alamat">
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_phone">No. Telepon</label>
                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                id="add_phone"
                                placeholder="No. Telepon">
                        </div>

                        <div class="form-group mt-2">
                            <label for="add_whatsapp">No. Whatsapp</label>
                            <input
                                type="text"
                                name="whatsapp"
                                class="form-control"
                                id="add_whatsapp"
                                placeholder="No. Whatsapp">
                        </div>

                        <div class="form-group mt-2 add-statuspns" style="display: none;">
                            <div class="checkbox my-2">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="statuspns" id="add_statuspns">
                                    <label class="form-check-label"
                                        for="add_statuspns">PNS</label>
                                </div>
                            </div>
                        </div>
    
                        <div class="form-group mt-2 add-nik" style="display: none;">
                            <label for="add_nik">NIK</label>
                            <input
                                type="text"
                                name="nik"
                                class="form-control"
                                id="add_nik"
                                placeholder="NIK">
                        </div>
                        
                        <div class="form-group mt-2 add-jabatan" style="display: none;">
                            <label for="add_jabatan">Jabatan</label>
                            <input
                                type="text"
                                name="jabatan"
                                class="form-control"
                                id="add_jabatan"
                                placeholder="Jabatan">
                        </div>

                        <div class="form-group mt-2 add-golongan" style="display: none;">
                            <label for="add_golongan">Golongan</label>
                            <input
                                type="text"
                                name="golongan"
                                class="form-control"
                                id="add_golongan"
                                placeholder="Golongan">
                        </div>

                        <div class="form-group add-skpd mt-2" style="display: none;">
                            <label for="add_skpd">Akses SKPD</label>
                            <select
                                name="skpd"
                                class="form-control custom-select"
                                style="width: 100%; height:36px;"
                                id="add_skpd">
                            </select>
                        </div>
    
                        <div class="form-group add-programkegiatan mt-2" style="display: none;">
                            <label for="add_programkegiatan">Akses Program Kegiatan</label>
                            <div id="add_programkegiatan"></div>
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