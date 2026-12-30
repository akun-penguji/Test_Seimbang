<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8" />
    <title>Login - {{ settings('app_name') }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ $provider_share_favicon }}">

    {{-- Pace Progress --}}
    <?php
    $loading_animation_color = 'silver';
    ?>

    <link href="{{ asset('assets/libs/pace-progress/themes/' . $loading_animation_color . '/pace-theme-minimal.css') }}" rel="stylesheet">

    <!-- Select2 -->
    <link href="{{ asset('assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />

     {{-- Sweetalert --}}
     <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />

    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- App Css-->
    <link href="{{ asset('assets/css/app.css') }}" id="app-style" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="vh-100"> 
    <style>
        #select_tahun_login + .select2-container .select2-selection {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>  

    <div class="auth-wrapper d-flex justify-content-center align-items-center vh-100"
        style="background: url('{{ $background }}') no-repeat center center; background-size: cover;">
        <div class="card animate__animated animate__flipInX"
            style="width: 50rem; border-radius: 15px; background: rgba(255, 255, 255, 0.4); border-radius: 16px; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
            <div class="card-body">
                <div id="loginform">
                    <div class="row">
                        <div class="col-md-6 d-flex text-center justify-content-center align-items-center">
                            <div class="d-flex flex-column align-items-center">
                                <img src="{{ $provider_share_logo }}" class="img-fluid d-block d-md-none" style="width: 150px;" alt="Logo Aplikasi Kecil">
                                <img src="{{ $provider_share_logo }}" class="img-fluid d-none d-md-block" style="width: 200px;" alt="Logo Aplikasi Besar">
                                <img src="{{ $provider_share_appName }}" class="img-fluid d-none d-md-block mt-3" style="width: 350px;" alt="Nama Aplikasi Besar">
                            </div>
                        
                        </div>
                        <div class="col-md-6 text-center">
                            <div class="">
                                <h3 class="box-title mb-3">Selamat Datang</h3>
                                <small>{{ settings('nama_aplikasi') }}</small>
                            </div>
                            <form class="form-horizontal mt-3 form-material xform" id="loginform" action="{{ route('auth.login') }}"
                                method="POST">
                                @csrf
                                <div class="form-group mb-3 d-flex">
                                    <select name="tahun" id="select_tahun_login" class="form-control select2"
                                        style="width: 100%; height:20px; ">
                                        @foreach ($tahun as $key => $value)
                                            <option value="{{ $value->tahun }}"
                                                {{ $value->tahun == date('Y') ? 'selected' : '' }}>Tahun Anggaran
                                                {{ $value->tahun }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback" id="feedback"></div>
                                </div>

                                <div class="form-group mb-3">
                                    <input class="form-control" type="text" id="username" name="username"
                                        placeholder="Username" autofocus
                                        style="background: rgba(255, 255, 255, 0.2); border-radius: 16px; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.3);">
                                </div>
                                <div class="form-group mb-3">
                                    <div style="position: relative;">
                                        <input class="form-control" type="password" id="password" name="password" placeholder="Password"
                                            style="background: rgba(255, 255, 255, 0.2); border-radius: 16px; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.3);">
                                        
                                        <!-- Show/Hide Password Toggle Button -->
                                        <button type="button" onclick="togglePassword()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none;">
                                            <i id="toggleIcon" class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col">
                                            <div class="captcha d-flex align-items-center">
                                                <span>{!! App\Http\Controllers\Auth\LoginController::generateManualCaptcha() !!}</span>
                                                <button type="button" class="btn btn-primary waves-effect waves-light text-white ms-2" class="reload" id="reload">
                                                    <i class="fa fa-sync"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="input-group">
                                                <input class="form-control" type="text" id="captcha" name="captcha" placeholder="Masukan captcha..." style="background: rgba(255, 255, 255, 0.2); border-radius: 16px; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.3);">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group text-center">
                                    <div class="d-grid gap-2">
                                        <button class="btn text-uppercase" type="submit"
                                            style="border-radius: 16px; background: #FF9F30; color: #fff">Masuk</button>
                                        <a href="{{ route('auth.login.whatsapp') }}" class="btn btn-success text-uppercase" type="button"
                                            style="border-radius: 16px;">Masuk Via Whatsapp <i
                                                class="bi bi-whatsapp"></i></a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JAVASCRIPT -->
    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

    {{-- Select2 --}}
    <script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>

    {{-- Pace Progress --}}
    <script src="{{ asset('assets/libs/pace-progress/pace.min.js') }}"></script>

    {{-- Sweetalert --}}
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script src="{{ asset('assets/js/jsku.js') }}"></script>

    <script src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        $('#select_tahun_login').select2().css("border-radius", "16px");

        $('#reload').click(function() {
            $.ajax({
                type: 'GET',
                url: "{{ route('auth.reload-capcha') }}",
                success: function(data) {
                    $(".captcha span").html(data.captcha);
                }
            });
        });

        function togglePassword() {
            const passwordField = document.getElementById("password");
            const toggleIcon = document.getElementById("toggleIcon");
            
            // Toggle the type attribute
            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            }
        }
    </script>

</body>

</html>
