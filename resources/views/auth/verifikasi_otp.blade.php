<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <title>Verifikasi OTP - {{ settings('app_name') }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Verifikasi OTP untuk Login" name="description" />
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

    <style>
        .otp-input {
            width: 40px;
            height: 50px;
            font-size: 2rem;
            text-align: center;
            margin: 0 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
    </style>
</head>

<body class="vh-100">
    <div class="auth-wrapper d-flex justify-content-center align-items-center vh-100"
        style="background: url('{{  $background }}') no-repeat center center; background-size: cover;">
        <div class="card animate__animated animate__flipInX"
            style="width: 30rem; border-radius: 15px; background: rgba(255, 255, 255, 0.4); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1); backdrop-filter: blur(20px);">
            <div class="card-body text-center">
                <h3 class="mb-3 text-dark fw-bold">Verifikasi OTP</h3>
                <p class="text-dark fw-medium">Masukkan kode OTP yang telah dikirim ke nomor <b class="text-black">{{ $nomor_whatsapp }}</b></p>
                <form action="{{ $route_verify }}" method="POST" class="xform">
                    @csrf
                    <div class="form-group mb-3 d-flex justify-content-center">
                        <input type="text" name="otp1" class="otp-input" maxlength="1" required pattern="[0-9]*" inputmode="numeric" autofocus>
                        <input type="text" name="otp2" class="otp-input" maxlength="1" required pattern="[0-9]*" inputmode="numeric">
                        <input type="text" name="otp3" class="otp-input" maxlength="1" required pattern="[0-9]*" inputmode="numeric">
                        <input type="text" name="otp4" class="otp-input" maxlength="1" required pattern="[0-9]*" inputmode="numeric">
                        <input type="text" name="otp5" class="otp-input" maxlength="1" required pattern="[0-9]*" inputmode="numeric">
                        <input type="text" name="otp6" class="otp-input" maxlength="1" required pattern="[0-9]*" inputmode="numeric">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary w-100 fw-bold" style="border-radius: 16px;">Verifikasi</button>
                    </div>
                </form>
                <div class="mt-3">
                    <p class="text-dark fw-medium mb-2">Tidak menerima OTP?</p>
                    <button id="resendOTP" class="btn btn-secondary btn-sm fw-bold px-3" disabled style="border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">Kirim ulang (60s)</button>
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
        $(document).ready(function () {
            $('.otp-input').on('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length === 1) {
                    $(this).next('.otp-input').focus();
                }
            });

            $('.otp-input').on('keydown', function (e) {
                if (e.key === 'Backspace' && this.value.length === 0) {
                    $(this).prev('.otp-input').focus();
                }
            });

            $('.otp-input').on('paste', function (e) {
                let pasteData = e.originalEvent.clipboardData || window.clipboardData;
                let pastedText = pasteData.getData('text').replace(/[^0-9]/g, '');
                
                if (pastedText.length > 0) {
                    let inputs = $('.otp-input');
                    let startIdx = inputs.index(this);
                    
                    for (let i = 0; i < pastedText.length; i++) {
                        if (startIdx + i < inputs.length) {
                            inputs.eq(startIdx + i).val(pastedText[i]);
                        }
                    }
                    
                    let focusIdx = Math.min(startIdx + pastedText.length, inputs.length - 1);
                    inputs.eq(focusIdx).focus();
                    
                    e.preventDefault();
                }
            });

            // Resend OTP Logic
            let countdown = 60;
            let resendBtn = $('#resendOTP');
            let timerInterval;

            function startTimer() {
                countdown = 60;
                resendBtn.prop('disabled', true).removeClass('btn-primary').addClass('btn-secondary');
                timerInterval = setInterval(function () {
                    countdown--;
                    resendBtn.text('Kirim ulang (' + countdown + 's)');
                    if (countdown <= 0) {
                        clearInterval(timerInterval);
                        resendBtn.text('Kirim ulang OTP');
                        resendBtn.prop('disabled', false).removeClass('btn-secondary').addClass('btn-primary');
                    }
                }, 1000);
            }

            startTimer();

            resendBtn.on('click', function (e) {
                e.preventDefault();
                $.ajax({
                    url: '{{ $route_resend }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    beforeSend: function () {
                        resendBtn.text('Mengirim...');
                        resendBtn.prop('disabled', true).removeClass('btn-primary').addClass('btn-secondary');
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message
                            });
                            startTimer();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message
                            });
                            resendBtn.text('Kirim ulang OTP');
                            resendBtn.prop('disabled', false).removeClass('btn-secondary').addClass('btn-primary');
                        }
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: 'Gagal mengirim ulang OTP. Silakan coba lagi.'
                        });
                        resendBtn.text('Kirim ulang OTP');
                        resendBtn.prop('disabled', false).removeClass('btn-secondary').addClass('btn-primary');
                    }
                });
            });
        });
    </script>
</body>
</html>
