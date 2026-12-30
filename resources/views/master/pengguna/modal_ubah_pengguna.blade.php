<div class="modal fade" id="ubahPenggunaModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_ubahPengguna">
            <div class="modal-header">
                <h5 class="modal-title align-self-center"
                    id="ubahPenggunaModal">Ubah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="POST" action="" class="xform" id="ubahPenggunaForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf
                    @method('put')
                    
                    <div class="form-group">
                        <label for="ubah_level">Level</label>
                        <select
                            name="level"
                            class="form-control custom-select"
                            style="width: 100%; height:36px;"
                            id="ubah_level">
                        </select>
                    </div>

                    <div class="form-group mt-2">
                        <label for="ubah_email">Email</label>
                        <input
                            type="text"
                            name="email"
                            class="form-control"
                            id="ubah_email"
                            placeholder="Email">
                    </div>

                    <div class="form-group mt-2">
                        <label for="ubah_username">Username (Authentication Name)</label>
                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            id="ubah_username"
                            placeholder="Username (Authentication Name)">
                    </div>

                    <div class="form-group mt-2">
                        <label for="ubah_password">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            id="ubah_password"
                            placeholder="Password">
                    </div>

                    <div class="form-group mt-2">
                        <label for="ubah_confirmpassword">Konfirmasi Password</label>
                        <input
                            type="password"
                            name="confirmpassword"
                            class="form-control"
                            id="ubah_confirmpassword"
                            placeholder="Konfirmasi Password">
                    </div>

                    <div class="form-group mt-2">
                        <label for="ubah_nama">Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            id="ubah_nama"
                            placeholder="Nama Lengkap">
                    </div>

                    <div class="form-group mt-2 ubah-alamat" style="display: none;">
                        <label for="ubah_alamat">Alamat</label>
                        <input
                            type="text"
                            name="alamat"
                            class="form-control"
                            id="ubah_alamat"
                            placeholder="Alamat">
                    </div>

                    <div class="form-group mt-2">
                        <label for="ubah_phone">No. Telepon</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            id="ubah_phone"
                            placeholder="No. Telepon">
                    </div>

                    <div class="form-group mt-2">
                        <label for="ubah_whatsapp">No. Whatsapp</label>
                        <input
                            type="text"
                            name="whatsapp"
                            class="form-control"
                            id="ubah_whatsapp"
                            placeholder="No. Whatsapp">
                    </div>

                    <div class="form-group mt-2 ubah-statuspns" style="display: none;">
                        <div class="checkbox my-2">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="statuspns" id="ubah_statuspns">
                                <label class="form-check-label"
                                    for="ubah_statuspns">PNS</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-2 ubah-nik" style="display: none;">
                        <label for="ubah_nik">NIK</label>
                        <input
                            type="text"
                            name="nik_nip"
                            class="form-control"
                            id="ubah_nik"
                            placeholder="NIK">
                    </div>
                    
                    <div class="form-group mt-2 ubah-jabatan" style="display: none;">
                        <label for="ubah_jabatan">Jabatan</label>
                        <input
                            type="text"
                            name="jabatan"
                            class="form-control"
                            id="ubah_jabatan"
                            placeholder="Jabatan">
                    </div>

                    <div class="form-group mt-2 ubah-golongan" style="display: none;">
                        <label for="ubah_golongan">Golongan</label>
                        <input
                            type="text"
                            name="golongan"
                            class="form-control"
                            id="ubah_golongan"
                            placeholder="Golongan">
                    </div>

                    <div class="form-group mt-2 ubah-status">
                        <label for="ubah_status">Status</label>
                        <div>
                            <input type="radio" class="btn-check" name="status" id="success-outlined" value="aktif" autocomplete="off">
                            <label class="btn btn-outline-success" for="success-outlined">Aktif</label>
                    
                            <input type="radio" class="btn-check" name="status" id="secondary-outlined" value="non_aktif" autocomplete="off">
                            <label class="btn btn-outline-secondary" for="secondary-outlined">Non Aktif</label>
                            
                            <input type="radio" class="btn-check" name="status" id="danger-outlined" value="blokir" autocomplete="off">
                            <label class="btn btn-outline-danger" for="danger-outlined">Blokir</label>
                        </div>
                    </div>                    

                    <div class="form-group ubah-skpd mt-2" style="display: none;">
                        <label for="ubah_skpd">Akses SKPD</label>
                        <select
                            name="skpd"
                            class="form-control custom-select"
                            style="width: 100%; height:36px;"
                            id="ubah_skpd">
                        </select>
                    </div>

                    <div class="form-group ubah-programkegiatan mt-2" style="display: none;" data-simplebar style="height: 500px;">
                        <label for="ubah_programkegiatan">Akses Program Kegiatan</label>
                        <div id="ubah_programkegiatan"></div>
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