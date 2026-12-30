<form action="" method="POST" class="xform" id="pelaksanaanForm" enctype="multipart/form-data">
    <div class="modal fade" id="pelaksanaanModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" id="content_pelaksanaan">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="pelaksanaanlabel"><i class="far fa-calendar"></i> Pelaksanaan Paket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    @method('put')
                    
                    <div class="form-group">
                        <label for="edit_tanggalpelaksanaan">Tanggal Pelaksanaan</label>
                        <div class="input-group mb-3">
                            <input
                                type="text"
                                name="tanggalpelaksanaan"
                                class="form-control"
                                id="edit_tanggalpelaksanaan"
                                placeholder="Tanggal Pelaksanaan">
                            <div class="input-group-append">
                                <span class="input-group-text" id="pelaksanaan_hitung_hari">0 Hari</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_tanggal_sppbj">Tanggal SPPBJ</label>
                        <input
                            type="text"
                            name="tanggal_sppbj"
                            class="form-control"
                            id="edit_tanggal_sppbj"
                            placeholder="Tanggal SPPBJ">
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_nomor_sppbj">Nomor SPPBJ</label>
                        <input
                            type="text"
                            name="nomor_sppbj"
                            class="form-control"
                            id="edit_nomor_sppbj"
                            placeholder="Nomor SPPBJ">
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_tanggal_spmk">Tanggal SPMK</label>
                        <input
                            type="text"
                            name="tanggal_spmk"
                            class="form-control"
                            id="edit_tanggal_spmk"
                            placeholder="Tanggal SPMK">
                    </div>
                    
                    <div class="form-group mt-2">
                        <label for="edit_nomor_spmk">Nomor SPMK</label>
                        <input
                            type="text"
                            name="nomor_spmk"
                            class="form-control"
                            id="edit_nomor_spmk"
                            placeholder="Nomor SPMK">
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_pelaksana_tanggalkontrak">Tanggal Kontrak</label>
                        <input
                            type="text"
                            name="tanggal_kontrak"
                            class="form-control"
                            id="edit_pelaksana_tanggalkontrak"
                            placeholder="Tanggal Kontrak">
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_pelaksana_nomorkontrak">Nomor Kontrak</label>
                        <input
                            type="text"
                            name="nomor_kontrak"
                            class="form-control"
                            id="edit_pelaksana_nomorkontrak"
                            placeholder="Nomor Kontrak">
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_jeniskontrak">Jenis Kontrak</label>
                        <select
                            name="jenis_kontrak"
                            class="form-control custom-select"
                            style="width: 100%; height:36px;"
                            id="edit_jeniskontrak">
                        </select>
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_pelaksana_nilaikontrak">Nilai Kontrak</label>
                        <input
                            type="text"
                            name="nilai_kontrak"
                            class="form-control"
                            id="edit_pelaksana_nilaikontrak"
                            placeholder="Nilai Kontrak">
                    </div>
                    
                    <div class="form-group mt-2">
                        <label for="edit_pelaksana_hps">HPS ( Harga Perkiraan Sendiri )</label>
                        <input
                            type="text"
                            name="hps"
                            class="form-control"
                            id="edit_pelaksana_hps"
                            placeholder="Nilai HPS">
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_pelaksana_nama">Nama Pelaksana</label>
                        <input
                            type="text"
                            name="pelaksana_nama"
                            class="form-control"
                            id="edit_pelaksana_nama"
                            placeholder="Nama Pelaksana">
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_pelaksana_alamat">Alamat</label>
                        <input
                            type="text"
                            name="pelaksana_alamat"
                            class="form-control"
                            id="edit_pelaksana_alamat"
                            placeholder="Alamat Pelaksana">
                    </div>

                    <div class="form-group mt-2">
                        <label for="edit_pelaksana_telepon">Telepon</label>
                        <input
                            type="text"
                            name="pelaksana_telepon"
                            class="form-control"
                            id="edit_pelaksana_telepon"
                            placeholder="Telepon">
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