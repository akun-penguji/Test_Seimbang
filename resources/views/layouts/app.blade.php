<!doctype html>
<html lang="en">

    <head>

        <meta charset="utf-8" /> 

        <?php $get_pagename = array_keys($breadcrumb) ?>
        <title>{{ end($get_pagename)  }} | {{ settings('app_name') }}</title>

        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Pace Progress --}}
        <?php $loading_animation_color = 'silver'; ?>

        <link href="{{ asset('assets/libs/pace-progress/themes/' . $loading_animation_color . '/pace-theme-minimal.css') }}" rel="stylesheet">

        <!-- App favicon -->
        <link rel="icon" type="image/png" sizes="16x16" href="{{ $provider_share_favicon }}">

        <link href="{{ asset('assets/libs/metrojs/release/MetroJs.Full/MetroJs.min.css') }}" rel="stylesheet" type="text/css" />

        {{-- Datatable --}}
        <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/libs/datatables.net-rowgroup/css/rowGroup.bootstrap5.css') }}" rel="stylesheet" type="text/css" />
        
        {{-- Datatables Checkbox--}}
        <link href="{{ asset('assets/libs/jquery-datatables-checkboxes/css/dataTables.checkboxes.css') }}" rel="stylesheet">
        
        {{-- Sweetalert --}}
        <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
        
        {{-- bootstrap-switch --}}
        <link href="{{ asset('assets/libs/bootstrap-switch/bootstrap-switch.css') }}" rel="stylesheet" type="text/css" />
        
        {{-- select2 --}}
        <link href="{{ asset('assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />

        {{-- Bootstrap Date range picker --}}
        <link href="{{ asset('assets/libs/daterangepicker/daterangepicker.css') }}" rel="stylesheet">
        
        {{-- Bootstrap Date picker --}}
        <link href="{{ asset('assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}" rel="stylesheet">

        <!-- Icons Css -->
        <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- ION Slider -->
        <link href="{{ asset('assets/libs/ion-rangeslider/css/ion.rangeSlider.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- Swiper CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

        {{-- Leaflet --}}
        <link rel="stylesheet" type="text/css" href="{{asset('assets/libs/leaflet/leaflet.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('assets/libs/leaflet/leaflet-geoman.css')}}">
        
        {{-- Jstree --}}
        <link rel="stylesheet" type="text/css" href="{{asset('assets/libs/jstree/themes/default/style.min.css')}}">

        <!-- Dropzone -->
        <link href="{{ asset('assets/libs/dropzone/min/dropzone.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/libs/dropify/css/dropify.min.css') }}" rel="stylesheet" type="text/css" />

        <!-- Cropper CSS -->
        <link href="{{ asset('assets/libs/cropper/dist/cropper.min.css') }}" rel="stylesheet">

        {{-- Color Picker --}}
        <link href="{{ asset('assets/libs/spectrum-colorpicker2/spectrum.min.css') }}" rel="stylesheet" type="text/css">

        <link href="{{ route('css.dynamic-theme') }}" rel="stylesheet">

        @if(Auth::user()->dark_mode == true)
            <link href="{{ asset('assets/css/bootstrap-dark.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
            <link href="{{ asset('assets/css/app-dark.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
        @else
            <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
            <link href="{{ asset('assets/css/app.css') }}" id="app-style" rel="stylesheet" type="text/css" />
        @endif

        {{-- Custom CSS --}}
        <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet" type="text/css" />

        @yield('styles')
    </head>

    <body data-topbar="dark">

        <div id="preloader">
            <div id="status">
                <div class="spinner-chase">
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                    <div class="chase-dot"></div>
                </div>
            </div>
        </div>

        <!-- Begin page -->
        <div id="layout-wrapper">
            @include('partials.header')
            @include('partials.verticalbar')

            <div class="main-content mt-4">

                <div class="page-content">
                    <div class="container-fluid">
                        @include('partials.breadcrumb')

                        @yield('content')
                    </div>
                </div>

                @include('partials.footer')
            </div>

        </div>

        @include('partials.rightbar')
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>


        <!-- JAVASCRIPT -->
        <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/libs/jquery/jquery.form.min.js') }}"></script>
        <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script> 

        {{-- Sweetalert --}}
        <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
        
        {{-- bootstrap-switch --}}
        <script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>
        
        {{-- select2 --}}
        <script src="{{ asset('assets/libs/bootstrap-switch/bootstrap-switch.min.js') }}"></script>
        
        {{-- Datatable --}}
        <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('assets/libs/datatables.net-rowgroup/js/dataTables.rowGroup.min.js') }}"></script>
        
        {{-- Datatable Checkbox --}}
        <script src="{{ asset('assets/libs/jquery-datatables-checkboxes/js/dataTables.checkboxes.min.js') }}"></script>

        {{-- Pace Progress --}}
        <script src="{{ asset('assets/libs/pace-progress/pace.min.js') }}"></script>

        {{-- checkboxtree --}}
        <script src="{{ asset('assets/libs/checkboxtree/js/checktree.js') }}"></script>

        {{-- moment Js --}}
        <script src="{{ asset('assets/libs/moment/min/moment.min.js') }}"></script>
        <script src="{{ asset('assets/libs/moment/min/locales.min.js') }}"></script>

        {{-- Date Range Picker --}}
        <script src="{{ asset('assets/libs/daterangepicker/daterangepicker.js') }}"></script>
        
        {{-- Date Picker --}}
        <script src="{{ asset('assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>

        <script src="{{ asset('assets/libs/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>

        {{-- EChart JS --}}
        <script src="{{asset('assets/libs/echarts/dist/echarts-en.min.js')}}"></script>

        <!-- Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

        {{-- Chart JS --}}
        <script src="{{asset('assets/libs/chart.js/Chartjs.min.js')}}"></script>
        
        {{-- Chart JS --}}
        <script src="{{asset('assets/libs/tippy.js/tippy.all.min.js')}}"></script>

        {{-- Input Mask --}}
        <script src="{{asset('assets/libs/inputmask/min/jquery.inputmask.bundle.min.js')}}"></script>
        <script src="{{asset('assets/libs/inputmask/inputmask/inputmask.extensions.js')}}"></script>
        <script src="{{asset('assets/libs/inputmask/inputmask/inputmask.numeric.extensions.js')}}"></script>
        <script src="{{asset('assets/libs/inputmask/inputmask/inputmask.date.extensions.js')}}"></script>
        <script src="{{asset('assets/libs/inputmask/inputmask/jquery.inputmask.js')}}"></script>
        <script src="{{asset('assets/libs/inputmask/inputmask/inputmask.extensions.js')}}"></script>

        {{-- Leaflet --}}
        <script src="{{asset('assets/libs/leaflet/leaflet.js')}}"></script>
        <script src="{{asset('assets/libs/leaflet/leaflet-geoman.min.js')}}"></script>

        {{-- Jstree --}}
        <script src="{{asset('assets/libs/jstree/jstree.min.js')}}"></script>

        {{-- Dropzone --}}
        <script src="{{ asset('assets/libs/dropzone/min/dropzone.min.js') }}"></script>
        <script src="{{ asset('assets/libs/dropify/js/dropify.min.js') }}"></script>

        {{-- Color Picker --}}
        <script src="{{ asset('assets/libs/spectrum-colorpicker2/spectrum.min.js') }}"></script>

        <!-- Cropper JS -->
        <script src="{{ asset('assets/libs/cropper/dist/cropper.min.js') }}"></script>

        {{-- bs filestyle --}}
        <script src="{{url('assets/libs/bootstrap-filestyle/src/bootstrap-filestyle.js')}}"></script>

        <script src="https://code.highcharts.com/highcharts.js"></script>
        <script src="https://code.highcharts.com/highcharts-3d.js"></script>
        <script src="https://code.highcharts.com/modules/accessibility.js"></script>

        <script>
            const isDarkModeEnabled = "{{ Auth::user()->dark_mode ? 'dark-mode-switch' : 'light-mode-switch' }}"

            function switchTahun(tahun) {
                Swal.fire({
                    title: 'Ganti Tahun?',
                    text: 'Data akan ditampilkan sesuai tahun ' + tahun,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, ganti',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#556ee6',
                    cancelButtonColor: '#f46a6a'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    Swal.fire({
                        title: 'Memproses...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    $.ajax({
                        url: "{{ route('switch.tahun') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            tahun: tahun
                        },
                        success: function (res) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Tahun berhasil diganti',
                                timer: 1200,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function (xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: xhr.responseJSON?.message || 'Terjadi kesalahan'
                            });
                        }
                    });
                });
            }

            if (isDarkModeEnabled === "dark-mode-switch") {
                sessionStorage.setItem("is_visited", "dark-mode-switch");
            } else if (isDarkModeEnabled === "light-mode-switch") {
                sessionStorage.setItem("is_visited", "light-mode-switch");
            }

            $(document).ready(function() {
                $.extend($.fn.dataTable.defaults, {
                    language: {
                        url: "{{ asset('assets/libs/datatables.net/indonesia.json') }}"
                    }
                });
            })
    
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('button#logout-button').on('click', function(event) {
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

            function activateLockscreen(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Apakah Anda ingin mengaktifkan layar kunci?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, aktifkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('pengaturan.lockscreen') }}",
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: 'Layar kunci telah diaktifkan. Halaman akan dimuat ulang.',
                                        icon: 'success',
                                        showConfirmButton: false,
                                        timer: 2000
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Kesalahan',
                                        text: 'Terjadi kesalahan saat mengaktifkan layar kunci.',
                                        icon: 'error',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    title: 'Kesalahan',
                                    text: 'Gagal terhubung ke server.',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            }

            function darkMode(event, value){
                event.preventDefault();
                let data = $(this).data()

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Apakah Anda ingin mengubah mode tampilan?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('pengaturan.dark-mode') }}",
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                value: value
                            },
                            success: function(response) {
                                if (response.status === 'success') {
                                    if(response.result == 'dark-mode-switch'){
                                        $("#bootstrap-style").attr("href", "{{ asset('assets/css/bootstrap-dark.min.css') }}");
                                        $("#app-style").attr("href", "{{ asset('assets/css/app-dark.min.css') }}");

                                        $('#div_dark_mode').html(`
                                            <a class="dropdown-item" href="javascript:void(0)" onclick="darkMode(event, 0)"><i class="fas fa-sun d-inline-block text-muted me-2"></i>
                                                Mode Terang</a>
                                        `)
                                    }

                                    if(response.result == 'light-mode-switch'){
                                        $("#bootstrap-style").attr("href", "{{ asset('assets/css/bootstrap.min.css') }}");
                                        $("#app-style").attr("href", "{{ asset('assets/css/app.css') }}");

                                        $('#div_dark_mode').html(`
                                            <a class="dropdown-item" href="javascript:void(0)" onclick="darkMode(event, 1)"><i class="fas fa-moon d-inline-block text-muted me-2"></i>
                                                Mode Gelap</a>
                                        `)
                                    }

                                    sessionStorage.setItem("is_visited", response.result);
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    title: 'Kesalahan',
                                    text: 'Gagal terhubung ke server.',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            }

        </script>
        <script src="{{ asset('assets/js/feather.min.js') }}"></script>
        <script src="{{ asset('assets/js/currency.min.js') }}"></script>
        <script src="{{ asset('assets/js/jsku.js') }}"></script>
        <script src="{{ asset('assets/js/app.js') }}"></script>

        @yield('scripts')
    </body>

</html>