<header id="page-topbar">
    <div class="navbar-header-marque">
        <div class="w-100 px-3">
            <marquee class="foter" id="marquee_footer" scrollamount="5" scrolldelay="0" direction="left" onMouseOver="this.stop();" onMouseOut="this.start();">
                <small class="text-white fw-bold">{{ settings('text_berjalan') }}</small>
            </marquee>	
        </div>
    </div>
    
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="{{ route('dashboard') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ $provider_share_hlogo }}" alt="" height="35">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ $provider_share_na_dark }}" alt="" height="60">
                    </span>
                </a>

                <a href="{{ route('dashboard') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ $provider_share_hlogo }}" alt="" height="35">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ $provider_share_na_light }}" alt="" height="60">
                    </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-24 header-item waves-effect" id="vertical-menu-btn">
                <i class="mdi mdi-menu"></i>
            </button>
            
            <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button" class="btn header-item noti-icon waves-effect font-size-16 fw-bold text-start font-monospace">
                    <div>{{ getAksesSkpd() }}</div>
                </button>
            </div>            

        </div>

        <div class="d-flex">
            <!-- User -->
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item waves-effect user-step font-monospace" id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user" src="{{ foto_profile() }}"
                        alt="Header Avatar">
                    <span class="d-none d-xl-inline-block ms-1">{{ ambilDuaKataPertama(Auth::user()->nama) }}</span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <!-- item-->
                    <a class="dropdown-item" href="{{ route('profile') }}"><i class="dripicons-user d-inline-block text-muted me-2"></i>
                        Profile</a>
                    @if(Auth::user()->dark_mode == true)
                        <div id="div_dark_mode">
                            <a class="dropdown-item" href="javascript:void(0)" onclick="darkMode(event, 0)"><i class="fas fa-sun d-inline-block text-muted me-2"></i>
                                Mode Terang</a>
                        </div>
                    @else
                        <div id="div_dark_mode">
                            <a class="dropdown-item" href="javascript:void(0)" onclick="darkMode(event, 1)"><i class="fas fa-moon d-inline-block text-muted me-2"></i>
                                Mode Gelap</a>
                        </div>
                    @endif
                    <a class="dropdown-item" href="javascript:void(0)" onclick="activateLockscreen(event)"><i class="dripicons-lock d-inline-block text-muted me-2"></i> Kunci Layar</a>
                    <div class="dropdown-divider"></div>
                    <form id="logout-form" action="{{ route('auth.logout') }}" method="post">
                        @csrf
                        <button type="button" class="dropdown-item" id="logout-button"><i class="dripicons-exit d-inline-block text-muted me-2"></i> Keluar</button>
                    </form>
                </div>
            </div>

            <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button"
                    class="btn header-item noti-icon waves-effect font-size-16 fw-bold text-start font-monospace
                        d-flex align-items-center gap-1"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-calendar-alt fs-6"></i>
                    <span>{{ Session::get('tahun') }}</span>
                    <i class="mdi mdi-chevron-down fs-6"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-end">
                    @foreach($daftarTahun as $row)
                        <a class="dropdown-item {{ Session::get('tahun') == $row->tahun ? 'active fw-bold' : '' }}"
                        href="javascript:void(0)"
                        onclick="switchTahun({{ $row->tahun }})">
                            Tahun Anggaran {{ $row->tahun }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- full-screen -->
            <div class="dropdown d-none d-lg-inline-block ms-1">
                <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                    <i class="mdi mdi-fullscreen"></i>
                </button>
            </div>

        </div>
    </div>
</header>