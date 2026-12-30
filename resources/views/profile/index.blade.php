@extends('layouts.app')

@section('styles')

<style>
    .avatar-upload {
        position: relative;
        max-width: 205px;
        margin: 50px auto;
    }
    .avatar-upload .avatar-edit {
        position: absolute;
        right: 12px;
        z-index: 1;
        top: 10px;
    }
    .avatar-upload .avatar-edit input {
        display: none;
    }
    .avatar-upload .avatar-edit input + label {
        display: inline-block;
        width: 34px;
        height: 34px;
        margin-bottom: 0;
        border-radius: 100%;
        background: #FFFFFF;
        border: 1px solid transparent;
        box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
        cursor: pointer;
        font-weight: normal;
        transition: all 0.2s ease-in-out;
    }
    .avatar-upload .avatar-edit input + label:hover {
        background: #f1f1f1;
        border-color: #d6d6d6;
    }
    .avatar-upload .avatar-edit input + label:after {
        font-family: 'FontAwesome';
        color: #757575;
        position: absolute;
        top: 10px;
        left: 0;
        right: 0;
        text-align: center;
        margin: auto;
    }
    .avatar-upload .avatar-preview {
        width: 192px;
        height: 192px;
        position: relative;
        border-radius: 100%;
        border: 6px solid #F8F8F8;
        box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.1);
    }
    .avatar-upload .avatar-preview > div {
        width: 100%;
        height: 100%;
        border-radius: 100%;
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
    }
    .container2 .btn {
        position: absolute;
        top: 90%;
        left: 50%;
        transform: translate(-50%, -50%);
        -ms-transform: translate(-50%, -50%);
        
        color: white;
        font-size: 16px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        text-align: center;
    }
    #image {
        display: block;
        /* This rule is very important, please don't ignore this */
        max-width: 100%;
    }
    .cropper-container {
        width: 100% !important;
    }
</style>

@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-7">
			<div class="card">
				<div class="card-body">
                    <form action="{{ route('profile.update') }}" method="post" class="xform" id="editPrifilForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex flex-wrap">
                                    <div>
                                        <h5 class="card-title">Perbarui Profil Anda</h5>
                                        <p class="card-title-desc">Sesuaikan informasi profil Anda dengan cepat dan mudah. Gunakan formulir ini untuk memperbarui detail pribadi dan memastikan data Anda tetap akurat.</p>
                                    </div>
                                </div>
                            </div>
    
                            <div class="col-md-12">
                                <div class="alert alert-primary" role="alert">
                                    Harap diperhatikan bahwa setiap kali mengganti nomor WhatsApp, diwajibkan untuk melakukan aktivasi ulang agar dapat menggunakan fitur SSO.
                                </div>
                                @if(!Auth::user()->hasRole('root'))
                                    <div class="form-group row mb-2">
                                        <label for="skpd" class="col-sm-3 col-form-label text-right">Perangkat Daerah</label>
                                        <div class="col-sm-9">
                                            <div style="max-height: 250px; overflow-y: auto;" class="border rounded">
                                                <ul class="list-group list-group-flush">
                                                    @foreach ($skpd as $item)
                                                    <li class="list-group-item py-2">{{ $item->uraiskpd }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endif
    
                                <div class="form-group row">
                                    <label for="level" class="col-sm-3 col-form-label text-right">Level</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control-plaintext" id="level" name="level" autocomplete="off" value="{{ $level }}" disabled>
                                    </div>
                                </div>
    
                                <div class="form-group row mt-2">
                                    <label for="username" class="col-sm-3 col-form-label text-right">Username</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control-plaintext" id="username" name="username" placeholder="Masukan username..." autocomplete="off" value="{{ $user->username }}" disabled>
                                    </div>
                                </div>
    
                                <div class="form-group row mt-2">
                                    <label for="current_password" class="col-sm-3 col-form-label text-right">Password Lama</label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Masukkan password lama..." autocomplete="off">
                                    </div>
                                </div>
                                
                                <div class="form-group row mt-2">
                                    <label for="password" class="col-sm-3 col-form-label text-right">Password Baru</label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password baru..." autocomplete="off">
                                    </div>
                                </div>
                                
                                <div class="form-group row mt-2">
                                    <label for="konfirmasi_password" class="col-sm-3 col-form-label text-right">Konfirmasi Password</label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Konfirmasi password..." autocomplete="off">
                                    </div>
                                </div>                                
    
                                <div class="form-group row mt-2">
                                    <label for="email" class="col-sm-3 col-form-label text-right">Email</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="email" name="email" placeholder="Masukan email..." autocomplete="off" value="{{ $user->email }}">
                                    </div>
                                </div>
    
                                <div class="form-group row mt-2">
                                    <label for="nama" class="col-sm-3 col-form-label text-right">Nama</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukan nama..." autocomplete="off" value="{{ $user->nama }}">
                                    </div>
                                </div>
    
                                <div class="form-group row mt-2">
                                    <label for="phone" class="col-sm-3 col-form-label text-right">No. Telepon</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Masukan nomor telepon..." autocomplete="off" value="{{ $user->phone }}">
                                    </div>
                                </div>
                                
                                <div class="form-group row mt-2">
                                    <label for="whatsapp" class="col-sm-3 col-form-label text-right">No. Whatsapp</label>
                                    <div class="col-sm-9">
                                        @if($user->whatsapp)
                                            <div class="input-group">
                                                <input type="text" name="whatsapp" class="form-control" id="whatsapp" placeholder="No. Whatsapp" autocomplete="off" value="{{ $user->whatsapp }}">
                                                @if(is_null($user->whatsapp_verify_at))
                                                    <button class="btn btn-primary" type="button"  id='kirim_aktivasi_whatsapp'><i class='fas fa-paper-plane'></i> Kirim Kode Aktivasi</button>
                                                @endif
                                            </div>
                                            @if(is_null($user->whatsapp_verify_at))
                                                <small class="text-danger fw-bold d-block mt-1"><i class="fas fa-times-circle"></i> Nomor WhatsApp belum terverifikasi!</small>
                                            @else
                                                <small class="text-success fw-bold d-block mt-1"><i class="fas fa-check-circle"></i> Nomor WhatsApp telah terverifikasi.</small>
                                            @endif
                                        @else
                                            <input type="text" name="whatsapp" class="form-control" id="whatsapp" placeholder="No. Whatsapp" autocomplete="off">
                                        @endif
                                    </div>
                                </div>
                                                             
    
                                @if(Auth::user()->roles->pluck('detailinfo')[0])
                                    <div class="form-group row mt-2">
                                        <label for="alamat" class="col-sm-3 col-form-label text-right">Alamat</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="alamat" class="form-control" id="alamat" placeholder="Masukan alamat" autocomplete="off" value="{{ $user->alamat }}">
                                        </div>
                                    </div>
    
                                    @if($user->pns)
                                        <div class="form-group row mt-2">
                                            <label for="nip" class="col-sm-3 col-form-label text-right">NIP</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="nip" name="nip" placeholder="Masukan nip..." autocomplete="off" value="{{ $user->nip }}">
                                            </div>
                                        </div>
                                    @else
                                        <div class="form-group row mt-2">
                                            <label for="nik" class="col-sm-3 col-form-label text-right">NIK</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukan nik..." autocomplete="off" value="{{ $user->nik }}">
                                            </div>
                                        </div>
                                    @endif
    
                                    <div class="form-group row mt-2">
                                        <label for="jabatan" class="col-sm-3 col-form-label text-right">Jabatan</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="Masukan jabatan..." autocomplete="off" value="{{ $user->jabatan }}">
                                        </div>
                                    </div>
    
                                    <div class="form-group row mt-2">
                                        <label for="golongan" class="col-sm-3 col-form-label text-right">Golongan</label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" id="golongan" name="golongan" placeholder="Masukan golongan..." autocomplete="off" value="{{ $user->golongan }}">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-3"></div>
                            <div class="col-9">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-save"></i>
                                    Update
                                </button>
                            </div>
                        </div>
                    </form>
				</div>
			</div>
        </div>

        <div class="col-md-5">
			<div class="card">
				<div class="card-body">
                    <form action="{{ route('profile.update') }}" method="post" class="xform" id="editPrifilForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex flex-wrap">
                                    <div>
                                        <h5 class="card-title">Perbarui Foto Profil</h5>
                                        <p class="card-title-desc">Unggah foto terbaru untuk memperbarui tampilan profil Anda. Pastikan gambar memiliki format JPG, PNG, atau JPEG dengan ukuran maksimal 2MB.</p>
                                    </div>
                                </div>
                            </div>
    
                            <div class="col-md-12">
                                <div class="avatar-upload">
                                    <div class="avatar-edit">
                                        <input type='file' id="imageUpload" accept=".png, .jpg, .jpeg" name="imageUpload" class=" imageUpload" />
                                    </div>

                                    <div class="avatar-preview container2">
                                        <div id="imagePreview" style="background-image:url({{ foto_profile() }})"></div>
                                    </div>

                                </div>

                                <div class="text-center">
                                    <button type="button" id="btn-upload" class="btn btn-success"><i class="fas fa-camera-retro"></i> Upload Foto</button>
                                </div>
                            </div>
                        </div>
                    </form>
				</div>
			</div>
        </div>
    </div>
</div> 

@include('profile.cropimage_modal')
@endsection

@section('scripts')
<script>
    var modal = $('.imagecrop');
    var image = $('#image');
    var cropper;

    $(function(){

        $('#kirim_aktivasi_whatsapp').on('click', function(){
            kirim_aktivasi_whatsapp()
        })

        $('#btn-upload').on('click', function(){
            $("#imageUpload").click();

            $('#imageUpload').on('change', function(e){
                var files = e.target.files;
                var done = function(url) {
                    image.attr('src', url)
                    modal.modal('show');
                };
                var reader;
                var file;
                var url;
                if (files && files.length > 0) {
                    file = files[0];
                    if (URL) {
                        done(URL.createObjectURL(file));
                    } else if (FileReader) {
                        reader = new FileReader();
                        reader.onload = function(e) {
                            done(reader.result);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            })

            modal.on('shown.bs.modal', function() {
                options = {
                    aspectRatio: 1,
                    viewMode: 1,
                    modal: true
                }

                cropper = image.cropper(options)

                $( ".zoom" ).each(function(index) {
                    $(this).on("click", function(){
                        data = $(this).data()
                        image.cropper(data.method, data.option)
                    });
                });

                $( ".move" ).each(function(index) {
                    $(this).on("click", function(){
                        data = $(this).data()
                        image.cropper(data.method, data.option, data.second_option)
                    });
                });

                $( ".rotate" ).each(function(index) {
                    $(this).on("click", function(){
                        data = $(this).data()
                        image.cropper(data.method, data.option)
                    });
                });
            }).on('hidden.bs.modal', function() {
                image.cropper('destroy');
            });

            $('#crop').on('click', function(){
                canvas = image.cropper('getCroppedCanvas', {
                    width: 160,
                    height: 160,
                });
                canvas.toBlob(function(blob) {
                    url = URL.createObjectURL(blob);
                    var reader = new FileReader();
                    reader.readAsDataURL(blob);
                    reader.onloadend = function() {
                        var base64data = reader.result;
                        document.getElementById('imagePreview').style.backgroundImage = "url("+base64data+")";
                        profileUpload(base64data)
                    }
                });
            })
        })
    })

    profileUpload = function(base64image){
        $.ajax({
            url: "{{ route('profile.profile-upload') }}",
            data: {
                _token : "{{csrf_token()}}",
                base64image : base64image
            },
            type: 'POST',
            success: function(result){
                if(result.status == 'success'){
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: result.message
                    });
                    $('.imagecrop').modal('hide')
                } else if(result.status == 'error'){
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: result.message
                    });
                }

            },
            error: function(err){
                let errorMessage = err.statusText;
                if(err.responseJSON){
                    errorMessage += ' | ' + err.responseJSON.message;
                }
                        
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: errorMessage
                });
            }
        })
    }

    kirim_aktivasi_whatsapp = function(){
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ingin Mengirim Kode Aktivasi?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Kirim'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('master.pengguna.kirim-aktivasi-whatsapp') }}",
                    data: {
                        kode: "{{ encrypt($user->id) }}"
                    },
                    type: 'POST',
                    success: function(res){
                        if(res.status == 'success'){
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                if (res.redirect) {
                                    Swal.fire({
                                        icon: 'info',
                                        title: 'Mengalihkan...',
                                        html: `
                                        <p class="mt-3">Anda akan dialihkan ke halaman lain.</p>
                                        <div class="spinner-border text-primary" role="status" style="width: 2rem; height: 2rem;">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                        `,
                                        showConfirmButton: false,
                                        timer: 500,
                                        willClose: () => {
                                            window.location.href = res.redirect;
                                        }
                                    });
                                }
                            });
                        } else if(res.status == 'error'){
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: res.message
                            });
                        }
                    },
                    error: function(err){
                        let message = err.statusText;
                        if(err.responseJSON){
                            message += ' | ' + err.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: message
                        });
                    }
                })
            }
        })
    }
</script>
@endsection
