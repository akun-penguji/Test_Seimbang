<?php

namespace App\Providers;

use App\Models\Permission;
use Dedoc\Scramble\Scramble;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use anlutro\LaravelSettings\Facades\Setting;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Gate::define('viewScalar', function ($user = null) {
            return true;
        });

        Scramble::configure()
        ->withDocumentTransformers(function (OpenApi $openApi) {
            $openApi->secure(
                SecurityScheme::apiKey('header', 'Access-Key')
            );
            $openApi->info->title = 'API ' . settings('app_name');
            $openApi->info->description = "API ".settings('app_name')." merupakan antarmuka layanan web yang menyediakan akses terintegrasi ke dalam ".settings('app_name').", sebuah aplikasi yang dikembangkan khusus untuk mendukung pelaksanaan administrasi pembangunan di lingkungan ".settings('pemda').". API ini memungkinkan pengguna dan pengembang untuk melakukan monitoring proyek pembangunan, mengelola laporan realisasi, serta mengakses data perencanaan, pelaksanaan, dan evaluasi pembangunan secara efisien, transparan, dan akuntabel. Melalui API ".settings('app_name').", integrasi antara aplikasi pihak ketiga dan sistem ".settings('app_name')." dapat dilakukan dengan mudah, mendukung proses pengambilan keputusan yang lebih cepat dan tepat dalam upaya peningkatan kinerja pembangunan di pemerintah daerah.";
        });
        
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['auth.login', 'auth.login_whatsapp', 'auth.login_whatsapp_otp'], function ($view) {
            $logoPath = 'images/logo/login_logo.png';
            $appNamePath = 'images/nama_aplikasi/gambar_nama_aplikasi_login.png';
            $defaultLogo = 'images/default_login_logo.png';
            $defaultAppName = 'images/default_gambar_nama_aplikasi_login.png';
        
            $disk = Storage::disk('minio_utility');
            $publicDisk = Storage::disk('public');
        
            $provider_share_logo = Cache::remember('provider_share_logo', 15, function () use ($disk, $publicDisk, $logoPath, $defaultLogo) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($logoPath) ? $disk->get($logoPath) : $publicDisk->get($defaultLogo));
            });
        
            $provider_share_appName = Cache::remember('provider_share_appName', 15, function () use ($disk, $publicDisk, $appNamePath, $defaultAppName) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($appNamePath) ? $disk->get($appNamePath) : $publicDisk->get($defaultAppName));
            });
        
            $view->with(compact('provider_share_logo', 'provider_share_appName'));
        });

        View::composer(['auth.login', 'auth.login_whatsapp', 'auth.login_whatsapp_otp', 'auth.verifikasi_otp', 'layouts.app', 'landing.home.index', 'utility.pengaturan.lockscreen', 'master.pengguna.aktivasi.index', 'vendor.scramble.docs'], function ($view) {
            $faviconPath = 'images/logo/favicon.png';
            $defaultFavicon = 'images/default_favicon.png';
        
            $disk = Storage::disk('minio_utility');
            $publicDisk = Storage::disk('public');
        
            // Simpan favicon di Redis selama 15 menit
            $provider_share_favicon = Cache::remember('provider_share_favicon', 15, function () use ($disk, $publicDisk, $faviconPath, $defaultFavicon) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($faviconPath) ? $disk->get($faviconPath) : $publicDisk->get($defaultFavicon));
            });
        
            $view->with(compact('provider_share_favicon'));
        });

        View::composer(['partials.header', 'landing.home.index'], function ($view) {
            $hlogoPath = 'images/logo/logo.png';
            $defaulthlogo = 'images/default_logo.png';
            $GambarNamaAplikasiDark = 'images/nama_aplikasi/gambar_nama_aplikasi_dark.png';
            $GambarNamaAplikasiLight = 'images/nama_aplikasi/gambar_nama_aplikasi_light.png';
            $defaultGambarNamaAplikasiDark = 'images/default_gambar_nama_aplikasi_dark.png';
            $defaultGambarNamaAplikasiLight = 'images/default_gambar_nama_aplikasi_light.png';
        
            $disk = Storage::disk('minio_utility');
            $publicDisk = Storage::disk('public');
        
            // Simpan logo dan gambar nama aplikasi di Redis selama 15 menit
            $provider_share_hlogo = Cache::remember('provider_share_hlogo', 15, function () use ($disk, $publicDisk, $hlogoPath, $defaulthlogo) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($hlogoPath) ? $disk->get($hlogoPath) : $publicDisk->get($defaulthlogo));
            });
        
            $provider_share_na_dark = Cache::remember('provider_share_na_dark', 15, function () use ($disk, $publicDisk, $GambarNamaAplikasiDark, $defaultGambarNamaAplikasiDark) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($GambarNamaAplikasiDark) ? $disk->get($GambarNamaAplikasiDark) : $publicDisk->get($defaultGambarNamaAplikasiDark));
            });
        
            $provider_share_na_light = Cache::remember('provider_share_na_light', 15, function () use ($disk, $publicDisk, $GambarNamaAplikasiLight, $defaultGambarNamaAplikasiLight) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($GambarNamaAplikasiLight) ? $disk->get($GambarNamaAplikasiLight) : $publicDisk->get($defaultGambarNamaAplikasiLight));
            });
        
            $view->with(compact('provider_share_hlogo', 'provider_share_na_dark', 'provider_share_na_light'));
        });

        View::composer(['landing.home.index'], function ($view) {
            $landingHero = 'images/landing/landing_hero.png';
            $defaultLandingHero = 'images/default_landing_hero.webp';
            $LandingAbout = 'images/landing/landing_about.png';
            $defaultLandingAbout = 'images/default_landing_about.webp';
        
            $disk = Storage::disk('minio_utility');
            $publicDisk = Storage::disk('public');
        
            $provider_landing_hero = Cache::remember('provider_landing_hero', 15, function () use ($disk, $publicDisk, $landingHero, $defaultLandingHero) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($landingHero) ? $disk->get($landingHero) : $publicDisk->get($defaultLandingHero));
            });
        
            $provider_landing_about = Cache::remember('provider_landing_about', 15, function () use ($disk, $publicDisk, $LandingAbout, $defaultLandingAbout) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($LandingAbout) ? $disk->get($LandingAbout) : $publicDisk->get($defaultLandingAbout));
            });
        
            $view->with(compact('provider_landing_hero', 'provider_landing_about'));
        });

        View::composer('partials.header', function ($view) {
            $daftarTahun = DB::table('master.settingtahun')->orderBy('tahun', 'desc')->get();
            $tahun = Session::get('tahun');
            $user = Auth::user();
            
            // Ambil role user
            $userRole = $user->roles()->first();
            
            // Jika user memiliki akses semua SKPD
            if ($userRole && $userRole->skpd === 'all') {
                $akses_skpd = 'Semua Akses Perangkat Daerah';
            } else {
                // Ambil daftar SKPD yang diakses user
                $skpd = DB::table('master.skpd')
                    ->leftJoin('userskpd', 'userskpd.kodeskpd', '=', 'skpd.kodeskpd')
                    ->where('userskpd.tahun', $tahun)
                    ->where('skpd.tahun', $tahun)
                    ->where('userskpd.iduser', $user->id)
                    ->orderBy('skpd.tahun')
                    ->orderBy('skpd.kodeskpd')
                    ->pluck('skpd.uraiskpd')
                    ->toArray();
        
                $total_skpd = count($skpd);
                
                if ($total_skpd === 1) {
                    $akses_skpd = $skpd[0];
                } elseif ($total_skpd > 1) {
                    $akses_skpd = $skpd[0] . ' dan ' . min(3, $total_skpd - 1) . ' lainnya';
                } else {
                    $akses_skpd = 'Tidak Memiliki Akses Perangkat Daerah';
                }
            }
        
            view()->share(
                [
                    'akses_skpd' => $akses_skpd,
                    'daftarTahun' => $daftarTahun
                ]
            );
        });
        
    }

    public function terminate($request, $response)
    {
        DB::purge('pgsql');
    }
}
