<form action="" method="POST" class="xform" id="ubahPaketPekerjaanForm" enctype="multipart/form-data">
    <div class="modal fade" id="ubahPaketPekerjaanModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content" id="content_ubahPaketPekerjaan">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="ubahPaketPekerjaanlabel"><i class="fas fa-pencil-alt"></i> Ubah Paket Pekerjaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    @method('put')
                    <div class="row">
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_skpd">Perangkat Daerah</label>
                                <input class="form-control-plaintext" id="ubah_skpd" name="skpd" disabled>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_program">Program</label>
                                <input class="form-control-plaintext" id="ubah_program" name="program" disabled>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_kegiatan">Kegiatan</label>
                                <input class="form-control-plaintext" id="ubah_kegiatan" name="kegiatan" disabled>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_subkegiatan">Sub Kegiatan</label>
                                <input class="form-control-plaintext" id="ubah_subkegiatan" name="subkegiatan" disabled>
                            </div>
                        </div>
    
                        <div class="form-group mt-2">
                            <label class="control-label" for="ubah_nama_paket">Nama Paket</label>
                            <input type="text" name="nama_paket" class="form-control" id="ubah_nama_paket" placeholder="Nama Paket..." autocomplete="off">
                        </div>
                            
                        <div class="form-group mt-2">
                            <label class="control-label" for="ubah_spesifikasi">Spesifikasi</label>
                            <textarea name="spesifikasi" id="ubah_spesifikasi" class="form-control" placeholder="Spesifikasi Paket..." autocomplete="off" cols="30" rows="10"></textarea>
                        </div>
    
                        <div class="form-group mt-2">
                            <label class="control-label" for="ubah_volume">Volume</label>
                            <input type="text" name="volume" class="form-control" id="ubah_volume" placeholder="Volume..." autocomplete="off">
                        </div>
    
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_viewrekening">Pagu</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <button class="btn btn-success text-white" id="ubah_trigger_rekening" onclick="return false">
                                            <i class="fas fa-dollar-sign"></i> Buka Rekening Belanja
                                        </button>
                                    </div>
                                    <input type="text" name="pagu" class="form-control text-end" id="ubah_viewrekening" placeholder="Pagu" readonly value="{{ moneyFormat(0) }}">
                                </div>
                            </div>
                        </div>
    
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_jenispengadaan">Jenis Pengadaan</label>
                                <select class="form-control" id="ubah_jenispengadaan" name="jenispengadaan" style="width: 100%; height:36px;"></select>
                            </div>
                        </div>
    
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_metodepengadaan">Metode Pengadaan</label>
                                <select class="form-control" id="ubah_metodepengadaan" name="metodepengadaan" style="width: 100%; height:36px;"></select>
                            </div>
                        </div>
    
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_sumberdana">Sumber Dana</label>
                                <select class="form-control" id="ubah_sumberdana" name="sumberdana[]" multiple="multiple" style="width: 100%; height:36px;"></select>
                            </div>
                        </div>
    
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_tanggalkebutuhan">Tanggal Kebutuhan</label>
                                <input type="text" name="tanggalkebutuhan" class="form-control" id="ubah_tanggalkebutuhan" placeholder="Tanggal Kebutuhan" autocomplete="off">
                            </div>
                        </div>
    
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_tanggalpekerjaan">Tanggal Pekerjaan</label>
                                <input type="text" name="tanggalpekerjaan" class="form-control" id="ubah_tanggalpekerjaan" placeholder="Tanggal Pekerjaan" autocomplete="off">
                            </div>
                        </div>
    
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <label for="ubah_tanggalpemilihan">Tanggal Pemilihan</label>
                                <input type="text" name="tanggalpemilihan" class="form-control" id="ubah_tanggalpemilihan" placeholder="Tanggal Pemilihan" autocomplete="off">
                            </div>
                        </div>
                            
                        <div class="col-md-12 mt-1">
                            <div class="form-group mt-4">
                                <label>Status Penggunaan</label><br>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="proyekstrategis" id="ubah_proyekstrategis_check" class="form-check-input">
                                    <label for="ubah_proyekstrategis_check" class="form-check-label">
                                        Proyek Strategis
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="dak" id="ubah_dak_check" class="form-check-input">
                                    <label for="ubah_dak_check" class="form-check-label">
                                        DAK
                                    </label>
                                </div>
                                <div class="form-check form-check-inline ubah_hideifswakelola">
                                    <input type="checkbox" name="pradipa" id="ubah_pradipa_check" class="form-check-input">
                                    <label for="ubah_pradipa_check" class="form-check-label">
                                        Pradipa
                                    </label>
                                </div>
                                <div class="form-check form-check-inline ubah_hideifswakelola">
                                    <input type="checkbox" name="pdn" id="ubah_pdn_check" class="form-check-input">
                                    <label for="ubah_pdn_check" class="form-check-label">
                                        PDN
                                    </label>
                                </div>
                                <div class="form-check form-check-inline ubah_hideifswakelola">
                                    <input type="checkbox" name="ukm" id="ubah_ukm_check" class="form-check-input">
                                    <label for="ubah_ukm_check" class="form-check-label">
                                        UKM (Usaha Kecil dan Menengah)
                                    </label>
                                </div>
                            </div>
                        </div>
    
                        <div class="form-group mt-2 ubah_hidenilaipdn">
                            <label for="ubah_nilai_pdn">Nilai PDN (%)</label>
                            <input type="text" id="ubah_nilai_pdn" name="nilai_pdn">
                        </div>
    
                        <div class="form-group mt-2">
                            <label for="ubah_provinsi">Provinsi</label>
                            <select name="provinsi" class="form-control custom-select" style="width: 100%; height:36px;" id="ubah_provinsi"></select>
                        </div>
    
                        <div class="form-group mt-2">
                            <label for="ubah_kabupaten">Kabupaten</label>
                            <select name="kabupaten" class="form-control custom-select" style="width: 100%; height:36px;" id="ubah_kabupaten"></select>
                        </div>
                        
                        <div class="form-group mt-2">
                            <label for="ubah_kecamatan">Kecamatan</label>
                            <select name="kecamatan" class="form-control custom-select" style="width: 100%; height:36px;" id="ubah_kecamatan"></select>
                        </div>
    
                        <div class="form-group mt-2">
                            <label for="ubah_detaillokasi">Detail Lokasi</label>
                            <input type="text" name="detaillokasi" class="form-control" id="ubah_detaillokasi" placeholder="Detail Lokasi">
                        </div>

                        <div class="form-group mt-2">
                            <label for="ubah_paket_ppk">Pejabat Pembuat Komitmen</label>
                            <select name="ppk" class="form-control custom-select" style="width: 100%; height:36px;" id="ubah_paket_ppk"></select>
                        </div>
                        
                        <div class="form-group mt-2">
                            <label for="ubah_paket_pptk">Pejabat Pelaksana Teknis Kegiatan</label>
                            <select name="pptk" class="form-control custom-select" style="width: 100%; height:36px;" id="ubah_paket_pptk"></select>
                        </div>

                        <div class="form-group mt-2">
                            <label for="ubah_tag">Tag</label>
                            <select name="tag[]" class="form-control custom-select" style="width: 100%; height:36px;" id="ubah_tag" multiple></select>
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
    @include('pekerjaan.paket_pekerjaan.ubah_paket.modal_rekening')
    </form>