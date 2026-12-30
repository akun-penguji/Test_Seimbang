@extends('layouts.app')

@section('content')
<style>
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 20px 0;
        font-weight: bold;
    }
    .divider::before,
    .divider::after {
        content: "";
        flex: 1;
        border-bottom: 1px solid #ccc;
    }
    .divider:not(:empty)::before {
        margin-right: 10px;
    }
    .divider:not(:empty)::after {
        margin-left: 10px;
    }

    #cropperModal .modal-body {
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }

    #cropper-image {
        max-width: 100%;
        max-height: 80vh; /* Batas tinggi agar tidak melampaui modal */
        object-fit: contain; /* Pastikan gambar sesuai dengan kontainer */
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex flex-wrap">
                                    <div>
                                        <h5 class="card-title">Informasi Aplikasi</h5>
                                        <p class="card-title-desc">Form Ubah Informasi Aplikasi</p>
                                    </div>
                                </div>
                            </div>
                            
                            <form method="post" action="{{ route('pengaturan.update-info-app') }}" class="xform" id="InfoAppForm" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
    
                                <div class="col-md-12">
                                    <div class="form-group row mt-2">
                                        <label for="nama_aplikasi" class="col-sm-3 col-form-label text-right">Nama Aplikasi</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="nama_aplikasi" name="nama_aplikasi" placeholder="Masukan Nama Aplikasi..." autocomplete="off" value="{{ settings('nama_aplikasi') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="nama_aplikasi_singkat" class="col-sm-3 col-form-label text-right">Nama Singkat Aplikasi</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="nama_aplikasi_singkat" name="nama_aplikasi_singkat" placeholder="Masukan Nama Singkat Aplikasi..." autocomplete="off" value="{{ settings('app_name') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="pemda" class="col-sm-3 col-form-label text-right">Pemda</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="pemda" name="pemda" placeholder="Masukan Pemda..." autocomplete="off" value="{{ settings('pemda') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="ibukota" class="col-sm-3 col-form-label text-right">Ibu Kota</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="ibukota" name="ibukota" placeholder="Masukan Ibu Kota..." autocomplete="off" value="{{ settings('ibukota') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="kldi" class="col-sm-3 col-form-label text-right">Kode KLPD</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kldi" name="kldi" placeholder="Masukan Kode KLPD..." autocomplete="off" value="{{ settings('idkldi') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="klpd" class="col-sm-3 col-form-label text-right">KLPD</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="klpd" name="klpd" placeholder="Masukan KLPD..." autocomplete="off" value="{{ settings('klpd') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="klpd" class="col-sm-3 col-form-label text-right">Text Berjalan</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control" id="text_berjalan" name="text_berjalan" placeholder="Masukan text berjalan..." autocomplete="off" cols="30" rows="5">{{ settings('text_berjalan') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="latitude" class="col-sm-3 col-form-label text-right">Latitude</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="latitude" name="latitude" placeholder="Masukan latitude..." autocomplete="off" value="{{ settings('latitude') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="longitude" class="col-sm-3 col-form-label text-right">Longitude</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="longitude" name="longitude" placeholder="Masukan longitude..." autocomplete="off" value="{{ settings('longitude') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="mapzoom" class="col-sm-3 col-form-label text-right">Mapzoom</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="mapzoom" name="mapzoom" placeholder="Masukan mapzoom..." autocomplete="off" value="{{ settings('mapzoom') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="warna_header" class="col-sm-3 col-form-label text-right">Warna Header</label>
                                        <div class="col-sm-9">
                                            <div class="input-daterange input-group">
                                                <input type="text" class="form-control colorpicker-showinput-intial" placeholder="Warna 1" name="warna_header_1" value="{{ settings('warna_header_1') }}"/>
                                                <input type="text" class="form-control colorpicker-showinput-intial" placeholder="Warna 2"name="warna_header_2" value="{{ settings('warna_header_2') }}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="warna_header_marque" class="col-sm-3 col-form-label text-right">Warna Header Marque</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control colorpicker-showinput-intial" id="warna_header_marque" name="warna_header_marque" placeholder="Masukan Warna Header Marque..." autocomplete="off" value="{{ settings('warna_header_marque') }}">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-2">
                                        <label for="copyright_pengelola" class="col-sm-3 col-form-label text-right">Copyright Pengelola</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="copyright_pengelola" name="copyright_pengelola" placeholder="Masukan Copyright Pengelola..." autocomplete="off" value="{{ settings('copyright_pengelola') }}">
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-md-12 mt-3">
                                    <div class="row">
                                        <div class="col-3"></div>
                                        <div class="col-9">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fa fa-save"></i>
                                                Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex flex-wrap">
                                    <div>
                                        <h5 class="card-title">Pengaturan Landing</h5>
                                        <p class="card-title-desc">Form Ubah Pengaturan Landing</p>
                                    </div>
                                </div>
                            </div>
                            
                            <form method="post" action="{{ route('pengaturan.update-pengaturan-landing') }}" class="xform" id="InfoAppForm" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                
                                <div class="col-md-12">
                                    <div class="form-group row mt-2">
                                        <label for="aktifkan_landing" class="col-sm-3 col-form-label text-right">Aktifkan Landing ?</label>
                                        <div class="col-sm-9">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="aktifkan_landing" name="aktifkan_landing" {{ settings('is_aktifkan_landing') == 'aktif' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="aktifkan_landing"></label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="landing_accent_color" class="col-sm-3 col-form-label text-right">Warna Akses</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control colorpicker-showinput-intial" id="landing_accent_color" name="landing_accent_color" placeholder="Masukan Warna Akses..." autocomplete="off" value="{{ settings('landing_accent_color') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="hero_dekripsi" class="col-sm-3 col-form-label text-right">Hero Deskripsi</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control" id="hero_dekripsi" name="hero_dekripsi" placeholder="Masukan Hero Deskripsi..." autocomplete="off" cols="30" rows="5">{{ settings('hero_dekripsi') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="tentang_deskripsi_p1" class="col-sm-3 col-form-label text-right">Tentang Deskripsi</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control mb-1" id="tentang_deskripsi_p1" name="tentang_deskripsi_p1" placeholder="Masukan Tentang Deskripsi..." autocomplete="off" cols="30" rows="5">{{ settings('tentang_deskripsi_p1') }}</textarea>
                                            <textarea class="form-control mb-1" id="tentang_deskripsi_p2" name="tentang_deskripsi_p2" placeholder="Masukan Tentang Deskripsi..." autocomplete="off" cols="30" rows="5">{{ settings('tentang_deskripsi_p2') }}</textarea>
                                            <textarea class="form-control mb-1" id="tentang_deskripsi_p3" name="tentang_deskripsi_p3" placeholder="Masukan Tentang Deskripsi..." autocomplete="off" cols="30" rows="5">{{ settings('tentang_deskripsi_p3') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_alamat" class="col-sm-3 col-form-label text-right">Alamat Kantor</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_alamat" name="kontak_alamat" placeholder="Masukan Alamat Kantor..." autocomplete="off" value="{{ settings('kontak_alamat') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_telepon" class="col-sm-3 col-form-label text-right">Telepon</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_telepon" name="kontak_telepon" placeholder="Masukan Telepon..." autocomplete="off" value="{{ settings('kontak_telepon') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_whatsapp" class="col-sm-3 col-form-label text-right">Whatsapp</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_whatsapp" name="kontak_whatsapp" placeholder="Masukan Whatsapp..." autocomplete="off" value="{{ settings('kontak_whatsapp') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_email_1" class="col-sm-3 col-form-label text-right">Email</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control mb-1" id="kontak_email_1" name="kontak_email_1" placeholder="Masukan Email 1..." autocomplete="off" value="{{ settings('kontak_email_1') }}">
                                            <input type="text" class="form-control" id="kontak_email_2" name="kontak_email_2" placeholder="Masukan Email 2..." autocomplete="off" value="{{ settings('kontak_email_2') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_hari_kerja" class="col-sm-3 col-form-label text-right">Hari Kerja</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_hari_kerja" name="kontak_hari_kerja" placeholder="Masukan Copyright Pengelola..." autocomplete="off" value="{{ settings('kontak_hari_kerja') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_jam_kerja" class="col-sm-3 col-form-label text-right">Jam Kerja</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_jam_kerja" name="kontak_jam_kerja" placeholder="Masukan Copyright Pengelola..." autocomplete="off" value="{{ settings('kontak_jam_kerja') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_iframe_lokasi" class="col-sm-3 col-form-label text-right">Lokasi Kantor</label>
                                        <div class="col-sm-9">
                                            <textarea class="form-control mb-1" id="kontak_iframe_lokasi" name="kontak_iframe_lokasi" placeholder="Masukan Lokasi Kantor..." autocomplete="off" cols="30" rows="10">{{ settings('kontak_iframe_lokasi') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_twitter" class="col-sm-3 col-form-label text-right">Twitter</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_twitter" name="kontak_twitter" placeholder="Masukan Twitter..." autocomplete="off" value="{{ settings('kontak_twitter') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_facebook" class="col-sm-3 col-form-label text-right">Facebook</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_facebook" name="kontak_facebook" placeholder="Masukan Facebook..." autocomplete="off" value="{{ settings('kontak_facebook') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_instagram" class="col-sm-3 col-form-label text-right">Instagram</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_instagram" name="kontak_instagram" placeholder="Masukan Instagram..." autocomplete="off" value="{{ settings('kontak_instagram') }}">
                                        </div>
                                    </div>

                                    <div class="form-group row mt-2">
                                        <label for="kontak_linkedin" class="col-sm-3 col-form-label text-right">LinkedIn</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="kontak_linkedin" name="kontak_linkedin" placeholder="Masukan LinkedIn..." autocomplete="off" value="{{ settings('kontak_linkedin') }}">
                                        </div>
                                    </div>
                                    
                                </div>
    
                                <div class="col-md-12 mt-3">
                                    <div class="row">
                                        <div class="col-3"></div>
                                        <div class="col-9">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fa fa-save"></i>
                                                Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex flex-wrap">
                                    <div>
                                        <h5 class="card-title">Informasi Pengaturan Pekerjaan</h5>
                                        <p class="card-title-desc">Form Ubah Informasi Pengaturan Pekerjaan</p>
                                    </div>
                                </div>
                            </div>
                            
                            <form method="post" action="{{ route('pengaturan.update-info-pengaturan') }}" class="xform" id="InfoAppForm" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
    
                                <div class="col-md-12">
                                    <div class="form-group row mt-2">
                                        <label for="nomenklatur" class="col-sm-3 col-form-label text-right">Nomenklatur</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="nomenklatur" name="nomenklatur" placeholder="Masukan Nomenklatur..." autocomplete="off" value="{{ $setting->nomenklatur }}">
                                        </div>
                                    </div>
    
                                    <div class="divider">Identitas Kepala Daerah</div>
    
                                    <div class="form-group row mt-2">
                                        <label for="nama_kepala_daerah" class="col-sm-3 col-form-label text-right">Nama</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="nama_kepala_daerah" name="nama_kepala_daerah" placeholder="Masukan Nama Kepala Daerah..." autocomplete="off" value="{{ $setting->kepala_nama }}">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row mt-2">
                                        <label for="jabatan_kepala_daerah" class="col-sm-3 col-form-label text-right">Jabatan</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="jabatan_kepala_daerah" name="jabatan_kepala_daerah" placeholder="Masukan Jabatan Kepala Daerah..." autocomplete="off" value="{{ $setting->kepala_jabatan }}">
                                        </div>
                                    </div>
    
                                    <div class="divider">Identitas Kepala Bagian Administrasi Pembangungan</div>
    
                                    <div class="form-group row mt-2">
                                        <label for="nama_kepala_adbang" class="col-sm-3 col-form-label text-right">Nama</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="nama_kepala_adbang" name="nama_kepala_adbang" placeholder="Masukan Nama..." autocomplete="off" value="{{ $setting->ttd_nama }}">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row mt-2">
                                        <label for="nip_kepala_adbang" class="col-sm-3 col-form-label text-right">NIP</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="nip_kepala_adbang" name="nip_kepala_adbang" placeholder="Masukan NIP ..." autocomplete="off" value="{{ $setting->ttd_nip }}">
                                        </div>
                                    </div>
    
                                    <div class="form-group row mt-2">
                                        <label for="jabatan_kepala_adbang" class="col-sm-3 col-form-label text-right">Jabatan</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="jabatan_kepala_adbang" name="jabatan_kepala_adbang" placeholder="Masukan Jabatan..." autocomplete="off" value="{{ $setting->ttd_jabatan }}">
                                        </div>
                                    </div>
    
                                    <div class="form-group row mt-2">
                                        <label for="pangkat_kepala_adbang" class="col-sm-3 col-form-label text-right">Pangkat</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="pangkat_kepala_adbang" name="pangkat_kepala_adbang" placeholder="Masukan Pangkat..." autocomplete="off" value="{{ $setting->ttd_pangkat }}">
                                        </div>
                                    </div>
                                    
                                    <div class="divider">Lainnya</div>
    
                                    <div class="form-group row mt-2">
                                        <label for="show_pendapatan" class="col-sm-3 col-form-label text-right">Tampilkan Pendapatan ?</label>
                                        <div class="col-sm-9">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="show_pendapatan" name="show_pendapatan" {{ $setting->is_show_pendapatan == true ? 'checked' : '' }}>
                                                <label class="form-check-label" for="show_pendapatan"></label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
    
                                <div class="col-md-12 mt-3">
                                    <div class="row">
                                        <div class="col-3"></div>
                                        <div class="col-9">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fa fa-save"></i>
                                                Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('pengaturan.upload-logo-aplikasi') }}" class="xform cropper-form" id="uploadLogoForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h5 class="card-title">Logo Aplikasi</h5>
                            <p class="card-title-desc">Manage Logo Aplikasi</p>
                            <input type="file" id="logo_aplikasi" class="dropify cropper-input" data-max-file-size="3M" data-show-remove="false" data-default-file="" data-owidth="300" data-oheight="300" data-rasio="1"/>
                            <input type="hidden" id="cropped-image" class="cropped-image" name="logo_aplikasi">
                        </form>                                            
                    </div>
                </div>
            </div>
    
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('pengaturan.upload-nama-aplikasi-login') }}" class="xform cropper-form" id="NamaAplikasiLoginForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h5 class="card-title">Nama Aplikasi Login</h5>
                            <p class="card-title-desc">Manage Nama Aplikasi Login</p>
                            <input type="file" id="nama_aplikasi_login" class="dropify cropper-input" data-max-file-size="3M" data-show-remove="false" data-default-file="" data-owidth="482" data-oheight="100" data-rasio="16/9"/>      
                            <input type="hidden" id="cropped-image" class="cropped-image" name="nama_aplikasi_login"> 
                        </form>                                            
                    </div>
                </div>
            </div>
    
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('pengaturan.upload-background-login') }}" class="xform cropper-form" id="BackgroundLoginForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h5 class="card-title">Background Login</h5>
                            <p class="card-title-desc">Manage Background Login</p>
                            <input type="file" id="background_login" class="dropify cropper-input" data-max-file-size="3M" data-show-remove="false" data-default-file="" data-owidth="1600" data-oheight="900" data-rasio="16/9"/>     
                            <input type="hidden" id="cropped-image" class="cropped-image" name="background_login">  
                        </form>                                            
                    </div>
                </div>
            </div>
    
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('pengaturan.upload-nama-aplikasi-light') }}" class="xform cropper-form" id="NamaAplikasiLightForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h5 class="card-title">Nama Aplikasi Light</h5>
                            <p class="card-title-desc">Manage Nama Aplikasi Light</p>
                            <input type="file" id="nama_aplikasi_light" class="dropify cropper-input" data-max-file-size="3M" data-show-remove="false" data-default-file="" data-owidth="300" data-oheight="100" data-rasio="16/9"/>    
                            <input type="hidden" id="cropped-image" class="cropped-image" name="nama_aplikasi_light">   
                        </form>                                            
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('pengaturan.upload-nama-aplikasi-dark') }}" class="xform cropper-form" id="NamaAplikasiDarkForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h5 class="card-title">Nama Aplikasi Dark</h5>
                            <p class="card-title-desc">Manage Nama Aplikasi Dark</p>
                            <input type="file" id="nama_aplikasi_dark" class="dropify cropper-input" data-max-file-size="3M" data-show-remove="false" data-default-file="" data-owidth="300" data-oheight="100" data-rasio="16/9"/>     
                            <input type="hidden" id="cropped-image" class="cropped-image" name="nama_aplikasi_dark">  
                        </form>                                            
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('pengaturan.upload-landing-hero') }}" class="xform cropper-form" id="landingHeroForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h5 class="card-title">Landing Hero</h5>
                            <p class="card-title-desc">Manage Landing Hero</p>
                            <input type="file" id="landing_hero" class="dropify cropper-input" data-max-file-size="3M" data-show-remove="false" data-default-file="" data-owidth="796" data-oheight="612" data-rasio="4/3"/>     
                            <input type="hidden" id="cropped-image" class="cropped-image" name="landing_hero">  
                        </form>                                            
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('pengaturan.upload-landing-about') }}" class="xform cropper-form" id="LandingAboutForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h5 class="card-title">Landing About</h5>
                            <p class="card-title-desc">Manage Landing About</p>
                            <input type="file" id="landing_about" class="dropify cropper-input" data-max-file-size="3M" data-show-remove="false" data-default-file="" data-owidth="1024" data-oheight="683" data-rasio="3/2"/>     
                            <input type="hidden" id="cropped-image" class="cropped-image" name="landing_about">  
                        </form>                                            
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="cropperModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="content_cropper">
            <div class="modal-header">
                <h5 class="modal-title align-self-center">Cropper Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <img id="cropper-image" style="max-width: 100%;">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" id="crop-button"> Crop dan Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<script>
    $(document).ready(function () {
        $(".colorpicker-showinput-intial").spectrum({
            showInitial: !0,
            showInput: !0,
        });

        $(function(){
            resetPreview('logo_aplikasi', "{{ $mdata['logo']['file'] }}", "{{ $mdata['logo']['filename'] }}")
            resetPreview('nama_aplikasi_login', "{{ $mdata['nama_aplikasi_login']['file'] }}", "{{ $mdata['nama_aplikasi_login']['filename'] }}")
            resetPreview('background_login', "{{ $mdata['background_login']['file'] }}", "{{ $mdata['background_login']['filename'] }}")
            resetPreview('nama_aplikasi_light', "{{ $mdata['nama_aplikasi_light']['file'] }}", "{{ $mdata['nama_aplikasi_light']['filename'] }}")
            resetPreview('nama_aplikasi_dark', "{{ $mdata['nama_aplikasi_dark']['file'] }}", "{{ $mdata['nama_aplikasi_dark']['filename'] }}")
            resetPreview('landing_hero', "{{ $mdata['landing_hero']['file'] }}", "{{ $mdata['landing_hero']['filename'] }}")
            resetPreview('landing_about', "{{ $mdata['landing_about']['file'] }}", "{{ $mdata['landing_about']['filename'] }}")
        })

        // Inisialisasi Dropify
        $('.dropify').dropify();

        var cropper;
        var activeInput;  // Menyimpan input file yang sedang digunakan

        // Event untuk setiap input file yang memiliki atribut `data-cropper="true"`
        $(document).on('change', '.cropper-input', function (event) {
            var input = $(this);
            var files = event.target.files;

            if (files && files.length > 0) {
                activeInput = input; // Simpan input aktif yang sedang digunakan
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#cropper-image').attr('src', e.target.result);
                    $('#cropperModal').modal('show');

                    // Tunggu modal terbuka sepenuhnya sebelum inisialisasi Cropper.js
                    setTimeout(function () {
                        if (cropper) {
                            $('#cropper-image').cropper('destroy');
                        }
                        
                        var imageElement = document.getElementById('cropper-image');
                        cropper = $('#cropper-image').cropper(imageElement, {
                            aspectRatio: activeInput.data('rasio'),
                            viewMode: 2,
                            autoCropArea: 1,
                            modal: true,
                            background: true,
                            movable: true,
                            zoomable: true,
                            scalable: true,
                            rotatable: true
                        });

                        imageElement.style.maxWidth = '100%';
                        imageElement.style.maxHeight = '100%';
                    }, 300);
                };

                reader.readAsDataURL(files[0]);
            }
        });

        // Saat tombol "Crop dan Simpan" ditekan
        $('#crop-button').on('click', function () {
            if (cropper && activeInput) {

                var canvas = $('#cropper-image').cropper('getCroppedCanvas', {
                    width: activeInput.data('owidth'),
                    height: activeInput.data('oheight'),
                });

                canvas.toBlob(function (blob) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        // Menggunakan resetPreview untuk mengganti gambar di Dropify
                        resetPreview(activeInput.attr('id'), e.target.result, 'cropped_image.png');
                        
                        // Simpan gambar dalam input hidden untuk dikirim ke backend
                        activeInput.closest('.cropper-form').find('.cropped-image').val(canvas.toDataURL('image/png'));

                        // Tutup modal dan submit form yang terkait
                        $('#cropperModal').modal('hide');

                        setTimeout(function () {
                            activeInput.closest('.cropper-form').submit();
                        }, 500);
                    };

                    reader.readAsDataURL(blob);
                });
            }
        });

        // Fungsi reset preview
        function resetPreview(name, src, fname = '') {
            let input = $('input#' + name );
            let wrapper = input.closest('.dropify-wrapper');
            let preview = wrapper.find('.dropify-preview');
            let filename = wrapper.find('.dropify-filename-inner');
            let render = wrapper.find('.dropify-render').html('');

            input.val('').attr('title', fname);
            wrapper.removeClass('has-error').addClass('has-preview');
            filename.html(fname);

            render.append($('<img />').attr('src', src).css('max-height', input.data('height') || ''));
            preview.fadeIn();
        }
    });
</script>

@endsection
