<form action="{{ route('pekerjaan.paket.store') }}" method="POST" class="xform" id="tambahPaketPekerjaanForm" enctype="multipart/form-data">
<div class="modal fade" id="tambahPaketPekerjaanModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_tambahPaketPekerjaan">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="tambahPaketPekerjaanlabel"><i class="fas fa-pencil-alt"></i> Tambah Paket Pekerjaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @csrf
    
                <div class="row">
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_skpd">Perangkat Daerah</label>
                            <select class="form-control" id="add_skpd" name="skpd" style="width: 100%; height:36px;"></select>
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_program">Program</label>
                            <select class="form-control" id="add_program" name="program" style="width: 100%; height:36px;"></select>
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_kegiatan">Kegiatan</label>
                            <select class="form-control" id="add_kegiatan" name="kegiatan" style="width: 100%; height:36px;"></select>
                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_subkegiatan">Sub Kegiatan</label>
                            <select class="form-control" id="add_subkegiatan" name="subkegiatan" style="width: 100%; height:36px;"></select>
                        </div>
                    </div>

                    <div class="form-group mt-2">
                        <label class="control-label" for="add_nama_paket">Nama Paket</label>
                        <input type="text" name="nama_paket" class="form-control" id="add_nama_paket" placeholder="Nama Paket..." autocomplete="off">
                    </div>
                        
                    <div class="form-group mt-2">
                        <label class="control-label" for="add_spesifikasi">Spesifikasi</label>
                        <textarea name="spesifikasi" id="add_spesifikasi" class="form-control" placeholder="Spesifikasi Paket..." autocomplete="off" cols="30" rows="10"></textarea>
                    </div>

                    <div class="form-group mt-2">
                        <label class="control-label" for="add_volume">Volume</label>
                        <input type="text" name="volume" class="form-control" id="add_volume" placeholder="Volume..." autocomplete="off">
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_viewrekening">Pagu</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <button class="btn btn-success text-white" id="add_trigger_rekening" onclick="return false">
                                        <i class="fas fa-dollar-sign"></i> Buka Rekening Belanja
                                    </button>
                                </div>
                                <input type="text" name="pagu" class="form-control text-end" id="add_viewrekening" placeholder="Pagu" readonly value="{{ moneyFormat(0) }}">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_jenispengadaan">Jenis Pengadaan</label>
                            <select class="form-control" id="add_jenispengadaan" name="jenispengadaan" style="width: 100%; height:36px;"></select>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_metodepengadaan">Metode Pengadaan</label>
                            <select class="form-control" id="add_metodepengadaan" name="metodepengadaan" style="width: 100%; height:36px;"></select>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_sumberdana">Sumber Dana</label>
                            <select 
                                class="form-control" 
                                id="add_sumberdana" 
                                name="sumberdana[]" 
                                multiple="multiple"
                                style="width: 100%; height:36px;">
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_tanggalkebutuhan">Tanggal Kebutuhan</label>
                            <input type="text" name="tanggalkebutuhan" class="form-control" id="add_tanggalkebutuhan" placeholder="Tanggal Kebutuhan" autocomplete="off">
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_tanggalpekerjaan">Tanggal Pekerjaan</label>
                            <input type="text" name="tanggalpekerjaan" class="form-control" id="add_tanggalpekerjaan" placeholder="Tanggal Pekerjaan" autocomplete="off">
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="form-group">
                            <label for="add_tanggalpemilihan">Tanggal Pemilihan</label>
                            <input type="text" name="tanggalpemilihan" class="form-control" id="add_tanggalpemilihan" placeholder="Tanggal Pemilihan" autocomplete="off">
                        </div>
                    </div>
                        
                    <div class="col-md-12 mt-1 add_hideifswakelola">
                        <div class="form-group mt-4">
                            <label>Status Penggunaan</label><br>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" name="proyekstrategis" id="add_proyekstrategis_check" class="form-check-input">
                                <label for="add_proyekstrategis_check" class="form-check-label">
                                    Proyek Strategis
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" name="pradipa" id="add_pradipa_check" class="form-check-input">
                                <label for="add_pradipa_check" class="form-check-label">
                                    Pradipa
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" name="dak" id="add_dak_check" class="form-check-input">
                                <label for="add_dak_check" class="form-check-label">
                                    DAK
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" name="pdn" id="add_pdn_check" class="form-check-input">
                                <label for="add_pdn_check" class="form-check-label">
                                    PDN
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" name="ukm" id="add_ukm_check" class="form-check-input">
                                <label for="add_ukm_check" class="form-check-label">
                                    UKM (Usaha Kecil dan Menengah)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-2 add_hidenilaipdn">
                        <label for="add_nilai_pdn">Nilai PDN (%)</label>
                        <input type="text" id="add_nilai_pdn" name="nilai_pdn">
                    </div>

                    <div class="form-group mt-2">
                        <label for="add_provinsi">Provinsi</label>
                        <select name="provinsi" class="form-control custom-select" style="width: 100%; height:36px;" id="add_provinsi"></select>
                    </div>

                    <div class="form-group mt-2">
                        <label for="add_kabupaten">Kabupaten</label>
                        <select name="kabupaten" class="form-control custom-select" style="width: 100%; height:36px;" id="add_kabupaten"></select>
                    </div>
                    
                    <div class="form-group mt-2">
                        <label for="add_kecamatan">Kecamatan</label>
                        <select name="kecamatan" class="form-control custom-select" style="width: 100%; height:36px;" id="add_kecamatan"></select>
                    </div>

                    <div class="form-group mt-2">
                        <label for="add_detaillokasi">Detail Lokasi</label>
                        <input type="text" name="detaillokasi" class="form-control" id="add_detaillokasi" placeholder="Detail Lokasi">
                    </div>
                        
                    <div class="form-group mt-2">
                        <label for="add_tag">Tag</label>
                        <select name="tag[]" class="form-control custom-select" style="width: 100%; height:36px;" id="add_tag" multiple></select>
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
@include('pekerjaan.paket_pekerjaan.tambah_paket.modal_rekening')
</form>