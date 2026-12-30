<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8" />
    <title>Login - {{ settings('app_name') }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ 'data:image/jpeg;base64,' . base64_encode($provider_share_favicon) }}">

    {{-- Pace Progress --}}
    <?php
    $loading_animation_color = 'silver';
    ?>

    <link href="{{ asset('assets/libs/pace-progress/themes/' . $loading_animation_color . '/pace-theme-minimal.css') }}" rel="stylesheet">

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
            style="width: 30rem; border-radius: 15px; background: rgba(255, 255, 255, 0.4); border-radius: 16px; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
            <div class="card-body">
                <div id="lockscreenform">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <div class="">
                                <img class="rounded-circle" width="150px" src="{{ foto_profile() }}" alt="{{ Auth::user()->nama }}">
                                <h3 class="box-title mb-3 mt-2">{{ Auth::user()->nama }}</h3>
                            </div>
                            <form class="form-horizontal mt-3 form-material xform" id="lockscreenform" action="{{ route('pengaturan.lockscreen.unlock') }}" method="POST">
                                @csrf

                                <div class="form-group mb-3">
                                    <div style="position: relative;">
                                        <input class="form-control" type="password" id="password" name="password" placeholder="Password"
                                            style="background: rgba(255, 255, 255, 0.2); border-radius: 16px; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.3);">
                                        
                                        <button type="button" onclick="togglePassword()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none;">
                                            <i id="toggleIcon" class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="form-group text-center mb-2">
                                    <div class="d-grid gap-1">
                                        <button class="btn text-uppercase" type="submit"
                                            style="border-radius: 16px; background: #FF9F30; color: #fff" ><li class="fas fa-sign-in-alt"></li> Buka Kunci</button>
                                    </div>
                                </div>
                            </form>
                            <form id="logout-form" action="{{ route('auth.logout') }}" method="post">
                                @csrf
                                <button class="btn btn-danger w-100 text-uppercase" type="button"
                                    id="logout-button" style="border-radius: 16px;"><i class="fas fa-sign-out-alt"></i> Keluar </button>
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

    {{-- Pace Progress --}}
    <script src="{{ asset('assets/libs/pace-progress/pace.min.js') }}"></script>

    {{-- Sweetalert --}}
    <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script src="{{ asset('assets/js/jsku.js') }}"></script>

    <script src="{{ asset('assets/js/app.js') }}"></script>

    <script>
        $('#logout-button').on('click', function(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Apakah anda yakin ingin keluar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, keluar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#logout-form').submit();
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
