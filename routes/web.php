<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LoginWhatsappOtpController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\ExecutiveSummary\Anggaran\AnggaranController;
use App\Http\Controllers\ExecutiveSummary\Peringkat\PeringkatController;
use App\Http\Controllers\ExecutiveSummary\ProyekStrategis\ProyekStrategisController;
use App\Http\Controllers\ExecutiveSummary\Spatial\SpatialController;
use App\Http\Controllers\Landing\LandingController;
use App\Http\Controllers\Laporan\LaporanController;
use App\Http\Controllers\Master\DokumenPendukung\DokumenPendukungController;
use App\Http\Controllers\Master\Menu\MenuController;
use App\Http\Controllers\Master\Pengguna\PenggunaController;
use App\Http\Controllers\Master\RolePermission\RolePermissionController;
use App\Http\Controllers\Master\Skpd\SkpdController;
use App\Http\Controllers\Master\Sumberdana\SumberdanaController;
use App\Http\Controllers\Master\Taggings\TaggingsController;
use App\Http\Controllers\Master\ApiAccess\ApiAccessController;
use App\Http\Controllers\Master\ApiRegistry\ApiRegistryController;
use App\Http\Controllers\Pekerjaan\DaftarSirup\DaftarSirupController;
use App\Http\Controllers\Pekerjaan\KeterisianSp2d\KeterisianSp2dController;
use App\Http\Controllers\Pekerjaan\KontrolPagu\KontrolPaguController;
use App\Http\Controllers\Pekerjaan\NrbPengecualian\NrbPengecualianController;
use App\Http\Controllers\Pekerjaan\PaketPekerjaan\PaketPekerjaanController;
use App\Http\Controllers\Pekerjaan\PantauProgres\PantauProgresController;
use App\Http\Controllers\Pekerjaan\KendalaSolusi\KendalaSolusiController;
use App\Http\Controllers\Pekerjaan\PantauRencanaKeuangan\PantauRencanaKeuanganController;
use App\Http\Controllers\Pekerjaan\ProgramPrioritas\ProgramPrioritasController;
use App\Http\Controllers\Pekerjaan\RencanaKeuangan\RencanaKeuanganController;
use App\Http\Controllers\Pekerjaan\Sp2d\Sp2dController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Tools\Epurchasing\EpurchasingController;
use App\Http\Controllers\Tools\Epurchasingv6\Epurchasingv6Controller;
use App\Http\Controllers\Tools\ImportRealiasasiKeuangan\ImportRealiasasiKeuanganController;
use App\Http\Controllers\Tools\PencatatanNonTender\PencatatanNonTenderController;
use App\Http\Controllers\Tools\PencatatanSwakelola\PencatatanSwakelolaController;
use App\Http\Controllers\Tools\ServiceAnggaran\ServiceAnggaranController;
use App\Http\Controllers\Tools\ServiceRealisasi\ServiceRealisasiController;
use App\Http\Controllers\Tools\Spse\SpseController;
use App\Http\Controllers\Tools\TarikDataIsb\TarikDataIsbController;
use App\Http\Controllers\Utility\Pengaturan\PengaturanController;
use App\Http\Controllers\Utility\RiwayatAktivitas\RiwayatAktivitasController;
use App\Http\Controllers\Utility\RiwayatSistem\RiwayatSistemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\ScalarController;

// Dynamic theme
Route::get('css/dynamic-theme.css', function () {
    $css = View::make('css.theme')->render();
    return Response::make($css, 200, ['Content-Type' => 'text/css']);
})->name('css.dynamic-theme');

Route::get('privacy-policy', function () {
    return view('privacy_policy.index');
});

// Proxy for minio storage
Route::get('/dokumen-minio/{path}', function ($path) {
    if (Storage::disk('minio_dokumen')->exists($path)) {
        $file = Storage::disk('minio_dokumen')->get($path);
        $mimeType = Storage::disk('minio_dokumen')->mimeType($path);
        return Response::make($file, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
        ]);
    }
    abort(404);
})->where('path', '.*')->name('storage.minio');

Route::post('/switch-tahun', function (Request $request) {

    $request->validate([
        'tahun' => 'required|integer'
    ]);

    $user  = Auth::user();
    $tahun = $request->tahun;

    $role = $user->roles()->first();

    if (! $role) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Role pengguna tidak ditemukan'
        ], 403);
    }

    switch ($role->kegiatan) {

        case 'one':
        case 'arranged':

            $exists = DB::table('userskpd')
                ->where('iduser', $user->id)
                ->where('tahun', $tahun)
                ->exists();

            if (! $exists) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Anda tidak terdaftar pada SKPD di tahun tersebut'
                ], 403);
            }

            break;

        case 'all':

            break;

        default:
            return response()->json([
                'status'  => 'error',
                'message' => 'Konfigurasi role tidak valid'
            ], 403);
    }

    session(['tahun' => $tahun]);

    return response()->json([
        'status'  => 'success',
        'message' => 'Tahun aktif berhasil diubah'
    ]);

})->middleware('auth')->name('switch.tahun');

// Halaman Utama
Route::controller(DashboardController::class)->group(function () {
    Route::get('/', 'index')->name('dashboard');
    Route::get('/chart-belanja-pendapatan-by-kelompok', 'chartBelanjaPendapatanByKelompok')->name('dashboard.chart-belanja-pendapatan-by-kelompok');
    Route::get('/chart-pekerjaan-by-sumberdana', 'chartPekerjaanBySumberDana')->name('dashboard.chart-pekerjaan-by-sumberdana');
    Route::get('/chart-pekerjaan-by-metode-pengadaan', 'chartPekerjaanByMetodePengadaan')->name('dashboard.chart-pekerjaan-by-metode-pengadaan');
    Route::get('/chart-penyedia-by-jenis-pengadaan', 'chartPenyediaByJenisPengadaan')->name('dashboard.chart-penyedia-by-jenis-pengadaan');
    Route::get('/chart-alokasi-pdn-by-jenis-pengadaan', 'chartAlokasiPdnByJenisPengadaan')->name('dashboard.chart-alokasi-pdn-by-jenis-pengadaan');
    Route::get('/chart-alokasi-ukm-by-jenis-pengadaan', 'chartAlokasiUkmByJenisPengadaan')->name('dashboard.chart-alokasi-ukm-by-jenis-pengadaan');
    Route::get('/visualisasi-aktivitas', 'visualisasiAktivitas')->name('dashboard.visualisasi-aktivitas');
    Route::put('/update-url-panduan', 'updateUrlPanduan')->name('dashboard.update-url-panduan');
});

// Landing Page
Route::controller(LandingController::class)->group(function () {
    Route::get('/landing', 'index')->name('landing');
});

// Authenticate
Route::prefix('/auth')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('login', 'showLoginForm')->name('auth.login.show');
        Route::get('login-whatsapp', 'showLoginFormWhatsapp')->name('auth.login.show-whatsapp');
        Route::post('login-whatsapp', 'attemptLoginWhhatsapp')->name('auth.login.whatsapp');
        Route::post('login', 'authenticate')->name('auth.login');
        Route::post('logout', 'logout')->name('auth.logout');
        Route::get('reload-capcha', 'reloadCaptcha')->name('auth.reload-capcha');

        Route::get('integrated/sso-callback', 'sso_callback')->name('auth.integrated.sso-callback');
    });

    Route::controller(LoginWhatsappOtpController::class)->group(function () {
        Route::get('login-whatsapp', 'showLoginFormWhatsapp')->name('auth.login.show-whatsapp');
        Route::post('login-whatsapp/send-otp', 'send_otp')->name('auth.login-whatsapp.send-otp');
        Route::get('login-whatsapp/form-verifikasi/{identifier}', 'form_verifikasi')->name('auth.login-whatsapp.form-verify-otp');
        Route::get('login-whatsapp/{uuid}', 'otp_link_redirect')->name('auth.login-whatsapp.otp-redirect');
        Route::post('login-whatsapp/verify-otp/{identifier}', 'verify_otp')->name('auth.login-whatsapp.verify-otp');
        Route::post('login-whatsapp/resend-otp/{identifier}', 'resend_otp')->name('auth.login-whatsapp.resend-otp');
    });

    // Route::controller(LoginWhatsappMagicLinkController::class)->group(function () {
    //     Route::get('login-whatsapp', 'showLoginFormWhatsapp')->name('auth.login.show-whatsapp');
    //     Route::post('login-whatsapp', 'whatsapp_magic_link')->name('auth.login.whatsapp');
    //     Route::get('magic-link/{uid}', 'login')->name('auth.login.magic-link');
    //     Route::get('magic-link/redirect/{uuid}', 'whatsapp_magic_link_redirect')->name('auth.login.magic-link-redirect');
    // });

});

Route::prefix('/profile')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/', 'index')->name('profile');
        Route::put('/update', 'update')->name('profile.update');
        Route::post('/profile-upload', 'profileUpload')->name('profile.profile-upload');
        
    });
});

Route::prefix('/whatsapp')->group(function () {
    Route::controller(PenggunaController::class)->group(function () {
        Route::get('/aktivasi/{payload}', 'whatsapp_aktivasi')->name('whatsapp.aktivasi');
    });
});

// Executive Information System
Route::prefix('/eis')->group(function () {
    // Anggaran
    Route::prefix('/anggaran')->group(function () {
        Route::controller(AnggaranController::class)->group(function () {
            Route::get('/', 'index')->name('eis.anggaran');
            Route::get('/convert-shp-to-geo-json', 'convertShpToGeoJson')->name('convertShpToGeoJson');
            Route::get('/belanja', 'belanja')->name('eis.anggaran.belanja');
            Route::get('/pendapatan', 'pendapatan')->name('eis.anggaran.pendapatan');
            Route::get('/data-kegiatan-per-skpd', 'data_kegiatan_per_skpd')->name('eis.anggaran.data-kegiatan-per-skpd');
            Route::get('/data-rekening-per-kegiatan', 'data_rekening_per_kegiatan')->name('eis.anggaran.data-rekening-per-kegiatan');
            
            Route::get('/list-skpd', 'getskpd')->name('eis.anggaran.list-skpd');

            Route::get('/pagu-anggaran-per-rekening', 'pagu_anggaran_per_rekening')->name('eis.anggaran.pagu-anggaran-per-rekening');
            Route::get('/kurva-s', 'kurva_s')->name('eis.anggaran.kurva-s');
            Route::get('/chart-bidang', 'chart_bidang')->name('eis.anggaran.chart-bidang');
        });
    });
    
    // Peringkat
    Route::prefix('/peringkat')->group(function () {
        Route::controller(PeringkatController::class)->group(function () {
            Route::get('/', 'index')->name('eis.peringkat');
            Route::get('/data', 'data')->name('eis.peringkat.data');
        });
    });
    
    // Proyek Strategis
    Route::prefix('/proyek-strategis')->group(function () {
        Route::controller(ProyekStrategisController::class)->group(function () {
            Route::get('/list-skpd', 'getskpd')->name('eis.proyek-strategis.list-skpd');
            Route::get('/list-program', 'getprogram')->name('eis.proyek-strategis.list-program');
            Route::get('/list-kegiatan', 'getkegiatan')->name('eis.proyek-strategis.list-kegiatan');
            Route::get('/list-subkegiatan', 'getsubkegiatan')->name('eis.proyek-strategis.list-subkegiatan');
            Route::get('/list-sumberdana', 'getsumberdana')->name('eis.proyek-strategis.list-sumberdana');
            Route::get('/list-jenispengadaan', 'getjenispengadaan')->name('eis.proyek-strategis.list-jenispengadaan');
            Route::get('/list-metodepengadaan', 'getmetodepengadaan')->name('eis.proyek-strategis.list-metodepengadaan');
            Route::get('/list-provinsi', 'getProvinsi')->name('eis.proyek-strategis.list-provinsi');
            Route::get('/list-kabkot', 'getKabkot')->name('eis.proyek-strategis.list-kabkot');
            Route::get('/list-tag', 'getTag')->name('eis.proyek-strategis.list-tag');

            Route::get('/', 'index')->name('eis.proyek-strategis');
            Route::get('/data', 'data')->name('eis.proyek-strategis.data');

            // Detail
            Route::get('/{kode}/detail', 'detail')->name('eis.proyek-strategis.detail');
        });
    });
    
    // Spatial
    Route::prefix('/spatial')->group(function () {
        Route::controller(SpatialController::class)->group(function () {
            Route::get('/', 'index')->name('eis.spatial');

            Route::get('/list-skpd', 'getskpd')->name('eis.spatial.list-skpd');
            Route::get('/list-program', 'getprogram')->name('eis.spatial.list-program');
            Route::get('/list-kegiatan', 'getkegiatan')->name('eis.spatial.list-kegiatan');
            Route::get('/list-subkegiatan', 'getsubkegiatan')->name('eis.spatial.list-subkegiatan');
            Route::get('/list-sumberdana', 'getsumberdana')->name('eis.spatial.list-sumberdana');
            Route::get('/list-jenispengadaan', 'getjenispengadaan')->name('eis.spatial.list-jenispengadaan');
            Route::get('/list-metodepengadaan', 'getmetodepengadaan')->name('eis.spatial.list-metodepengadaan');
            Route::get('/list-tag', 'getTag')->name('eis.spatial.list-tag');

            Route::get('/data', 'data')->name('eis.spatial.data');
            Route::get('/{kode}/detail', 'detail')->name('eis.spatial.detail');

            Route::post('/change-filter', 'changeFilter')->name('eis.spatial.change-filter');
        });
    });
});

// Pekerjaan
Route::prefix('/pekerjaan')->group(function () {
    // Paket Pekerjaan
    Route::prefix('/paket')->group(function () {
        Route::controller(PaketPekerjaanController::class)->group(function () {
            Route::get('/list-skpd', 'getskpd')->name('pekerjaan.paket.list-skpd');
            Route::get('/list-program', 'getprogram')->name('pekerjaan.paket.list-program');
            Route::get('/list-kegiatan', 'getkegiatan')->name('pekerjaan.paket.list-kegiatan');
            Route::get('/list-subkegiatan', 'getsubkegiatan')->name('pekerjaan.paket.list-subkegiatan');
            Route::get('/list-sumberdana', 'getsumberdana')->name('pekerjaan.paket.list-sumberdana');
            Route::get('/list-jenispengadaan', 'getjenispengadaan')->name('pekerjaan.paket.list-jenispengadaan');
            Route::get('/list-metodepengadaan', 'getmetodepengadaan')->name('pekerjaan.paket.list-metodepengadaan');
            Route::get('/list-provinsi', 'getProvinsi')->name('pekerjaan.paket.list-provinsi');
            Route::get('/list-kabkot', 'getKabkot')->name('pekerjaan.paket.list-kabkot');
            Route::get('/list-kec', 'getKec')->name('pekerjaan.paket.list-kec');
            Route::get('/list-tag', 'getTag')->name('pekerjaan.paket.list-tag');
            Route::get('/list-indikator', 'getIndiikator')->name('pekerjaan.paket.list-indikator');

            Route::get('/', 'index')->name('pekerjaan.paket');
            Route::get('/data', 'data')->name('pekerjaan.paket.data');
            Route::get('/list-rekening', 'getRekening')->name('pekerjaan.paket.list-rekening');

            Route::post('/store', 'store')->name('pekerjaan.paket.store');
            Route::put('/{id}/update', 'update')->name('pekerjaan.paket.update');
            Route::put('/{id}/update-koordinat', 'update_koordinat')->name('pekerjaan.paket.update-koordinat');

            // QRCode
            Route::get('/{kode}/qrcode-paket', 'qrcode_paket')->name('pekerjaan.paket.qrcode-paket');

            // Progres Fisik
            Route::get('/{kode}/progres-fisik-keuangan', 'progres_fisik_keuangan')->name('pekerjaan.paket.progres-fisik-keuangan');
            Route::put('/{kode}/update-progres-fisik-keuangan', 'update_progres_fisik_keuangan')->name('pekerjaan.paket.update-progres-fisik-keuangan');
            
            // SP2D
            Route::get('/sp2d-belum-terhubung', 'sp2d_belum_terhubung')->name('pekerjaan.paket.sp2d-belum-terhubung');
            Route::get('/sp2d-telah-terhubung', 'sp2d_telah_terhubung')->name('pekerjaan.paket.sp2d-telah-terhubung');
            Route::get('/detail-sp2d-belum-terhubung', 'detail_sp2d_belum_terhubung')->name('pekerjaan.paket.detail-sp2d-belum-terhubung');
            Route::get('/detail-sp2d-telah-terhubung', 'detail_sp2d_telah_terhubung')->name('pekerjaan.paket.detail-sp2d-telah-terhubung');
            Route::post('/link-sp2d', 'link_sp2d')->name('pekerjaan.paket.link-sp2d');
            Route::post('/unlink-sp2d', 'unlink_sp2d')->name('pekerjaan.paket.unlink-sp2d');

            // Detail
            Route::get('/{kode}/detail', 'detail')->name('pekerjaan.paket.detail');
            Route::get('/{kode}/detail-koordinat', 'detail_koordinat')->name('pekerjaan.paket.detail-koordinat');

            // Penyelesaian
            Route::put('/{kode}/update-penyelesaian', 'updatePenyelesaian')->name('pekerjaan.paket.update-penyelesaian');
            Route::get('/{kode}/detail-penyelesaian', 'detailPenyelesaian')->name('pekerjaan.paket.detail-penyelesaian');
            
            // Pelaksanaan
            Route::put('/{kode}/update-pelaksanaan', 'updatePelaksanaan')->name('pekerjaan.paket.update-pelaksanaan');
            Route::get('/{kode}/detail-pelaksanaan', 'detailPelaksanaan')->name('pekerjaan.paket.detail-pelaksanaan');
            Route::get('/jenis-kontrak', 'getJenisKontrak')->name('pekerjaan.paket.jenis-kontrak');

            // Dokumen Pendudukung
            Route::get('/list-dokumen-pendukung', 'ListDokumenPendukung')->name('pekerjaan.paket.list-dokumen-pendukung');
            Route::post('/sinkronisasi-dokumen-pendukung', 'SinkronisasiDokumenPendukung')->name('pekerjaan.paket.sinkronisasi-dokumen-pendukung');
            Route::post('/upload-dokumen-pendukung', 'UploadDokumenPendukung')->name('pekerjaan.paket.upload-dokumen-pendukung');
            Route::get('/{id}/download-dokumen-pendukung', 'DownloadDokumenPendukung')->name('pekerjaan.paket.download-dokumen-pendukung');
            
            // Laporan Lapangan
            Route::get('/list-laporan-lapangan', 'listLaporanLapangan')->name('pekerjaan.paket.list-laporan-lapangan');

            // Hapus
            Route::delete('/{kode}/delete', 'delete')->name('pekerjaan.paket.delete');

            // Paket Selesai
            Route::post('/paket-selesai', 'paketSelesai')->name('pekerjaan.paket.paket-selesai');

            // Set PPK dan PPTK
            Route::get('/list-ppk', 'getPpk')->name('pekerjaan.paket.list-ppk');
            Route::get('/list-pptk', 'getPptk')->name('pekerjaan.paket.list-pptk');
            Route::put('/set-ppk-pptk', 'setPpkPptk')->name('pekerjaan.paket.set-ppk-pptk');
            
            // Integrasi
            Route::get('/integrasi-detail-spse', 'integrasiDetailSpse')->name('pekerjaan.paket.integrasi-detail-spse');
            Route::get('/integrasi-detail-pencatatan-non-tender', 'integrasiDetailPencatatanNonTender')->name('pekerjaan.paket.integrasi-detail-pencatatan-non-tender');
            Route::get('/integrasi-detail-pencatatan-swakelola', 'integrasiDetailPencatatanSwakelola')->name('pekerjaan.paket.integrasi-detail-pencatatan-swakelola');

            
            // Pengaturan
            Route::get('/pengaturan/rules-list', 'rules_list')->name('pekerjaan.paket.pengaturan.rules-list');
            Route::put('/pengaturan/update-rules', 'rules_update')->name('pekerjaan.paket.pengaturan.update-rules');

        });
    });
    
    // Daftar Sirup
    Route::prefix('/sirup')->group(function () {
        Route::controller(DaftarSirupController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.sirup');
            Route::get('/data', 'data')->name('pekerjaan.sirup.data');
            
            Route::post('/insert-to-simpok', 'insertToSimpok')->name('pekerjaan.sirup.insert-to-simpok');
            Route::post('/unlink', 'unlink')->name('pekerjaan.sirup.unlink');
            Route::get('/pilih-paket', 'pilihPaket')->name('pekerjaan.sirup.pilih-paket');
            Route::post('/select-paket-exec', 'selectPaketExec')->name('pekerjaan.sirup.select-paket-exec');
            Route::delete('/{kode}/hapus', 'hapus')->name('pekerjaan.sirup.hapus');
            Route::get('/pilih-sub-pd', 'pilih_sub_pd')->name('pekerjaan.sirup.pilih-sub-pd');
        });
    });

    // NRB Pengecualian
    Route::prefix('/nrb-pengecualian')->group(function () {
        Route::controller(NrbPengecualianController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.nrb-pengecualian');
            Route::get('/data', 'data')->name('pekerjaan.nrb-pengecualian.data');
            Route::get('/list-pengecualian', 'list_pengecualian')->name('pekerjaan.nrb-pengecualian.list-pengecualian');
            Route::put('/{kode}/kecualikan-subkegiatan', 'kecualikan_subkegiatan')->name('pekerjaan.nrb-pengecualian.kecualikan-subkegiatan');
        });
    });

    // Kontrol Penggunaan Pagu
    Route::prefix('/kontrol-pagu')->group(function () {
        Route::controller(KontrolPaguController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.kontrol-pagu');
            Route::get('/cetak-pdf', 'cetakPdf')->name('pekerjaan.kontrol-pagu.cetak-pdf');
            Route::get('/subkegiatan-paket-summary', 'subkegiatanPaketSummary')->name('pekerjaan.kontrol-pagu.subkegiatan-paket-summary');

            Route::get('/list-skpd', 'getskpd')->name('pekerjaan.kontrol-pagu.list-skpd');
            Route::get('/list-program', 'getprogram')->name('pekerjaan.kontrol-pagu.list-program');
            Route::get('/list-kegiatan', 'getkegiatan')->name('pekerjaan.kontrol-pagu.list-kegiatan');
            Route::get('/list-subkegiatan', 'getsubkegiatan')->name('pekerjaan.kontrol-pagu.list-subkegiatan');
        });
    });

    // Kontrol Target Keuangan
    Route::prefix('/kontrol-target-keuangan')->group(function () {
        Route::controller(\App\Http\Controllers\Pekerjaan\KontrolTargetKeuangan\KontrolTargetKeuanganController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.kontrol-target-keuangan');
            Route::get('/data', 'data')->name('pekerjaan.kontrol-target-keuangan.data');
            Route::get('/detail', 'detail')->name('pekerjaan.kontrol-target-keuangan.detail');
        });
    });
    
    // Program Prioritas
    Route::prefix('/program-prioritas')->group(function () {
        Route::controller(ProgramPrioritasController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.program-prioritas');
            Route::get('/data', 'data')->name('pekerjaan.program-prioritas.data');
            Route::get('/list-program', 'listProgram')->name('pekerjaan.program-prioritas.list-program');
            Route::put('/{kode}/update-prioritas', 'updatePrioritas')->name('pekerjaan.nrb-pengecualian.update-prioritas');

            Route::post('/store', 'store')->name('pekerjaan.program-prioritas.store');
            Route::put('/{id}/update', 'update')->name('pekerjaan.program-prioritas.update');
            Route::delete('/{id}/destroy', 'destroy')->name('pekerjaan.program-prioritas.destroy');
            Route::get('/{id}/detail', 'detail')->name('pekerjaan.program-prioritas.detail');
        });
    });

    // SP2D
    Route::prefix('/sp2d')->group(function () {
        Route::controller(Sp2dController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.sp2d');

            Route::get('/list-skpd', 'getskpd')->name('pekerjaan.sp2d.list-skpd');
            Route::get('/list-program', 'getprogram')->name('pekerjaan.sp2d.list-program');
            Route::get('/list-kegiatan', 'getkegiatan')->name('pekerjaan.sp2d.list-kegiatan');
            Route::get('/list-subkegiatan', 'getsubkegiatan')->name('pekerjaan.sp2d.list-subkegiatan');
            Route::get('/list-rekening', 'getrekening')->name('pekerjaan.sp2d.list-rekening');

            Route::get('/sp2d', 'sp2d')->name('pekerjaan.sp2d.sp2d');
            Route::get('/sp2d-belum-terhubung', 'sp2d_belum_terhubung')->name('pekerjaan.sp2d.sp2d-belum-terhubung');
            Route::get('/sp2d-telah-terhubung', 'sp2d_telah_terhubung')->name('pekerjaan.sp2d.sp2d-telah-terhubung');
            Route::get('/sp2d-rekap', 'sp2d_rekap')->name('pekerjaan.sp2d.sp2d-rekap');

            Route::post('/store', 'store')->name('pekerjaan.sp2d.store');
            Route::delete('/{id}/destroy', 'destroy')->name('pekerjaan.sp2d.destroy');

            Route::get('/detail-sp2d', 'detail_sp2d')->name('pekerjaan.sp2d.detail-sp2d');
            Route::get('/detail-sp2d-belum-terhubung', 'detail_sp2d_belum_terhubung')->name('pekerjaan.sp2d.detail-sp2d-belum-terhubung');
            Route::get('/detail-sp2d-telah-terhubung', 'detail_sp2d_telah_terhubung')->name('pekerjaan.sp2d.detail-sp2d-telah-terhubung');
            Route::get('/detail-sp2d-rekap', 'detail_sp2d_rekap')->name('pekerjaan.sp2d.detail-sp2d-rekap');

            Route::get('/pre-tautan-paket', 'pre_tautan_paket')->name('pekerjaan.sp2d.pre-tautan-paket');
            Route::post('/tautan-paket', 'tautan_paket')->name('pekerjaan.sp2d.tautan-paket');
            Route::post('/lepaskan-paket', 'lepaskan_paket')->name('pekerjaan.sp2d.lepaskan-paket');
        });
    });

    // Pantau Progres
    Route::prefix('/pantau-progres')->group(function () {
        Route::controller(PantauProgresController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.pantau-progres');
            Route::get('/data', 'data')->name('pekerjaan.pantau-progres.data');
        });
    });
    
    // Pantau Progres
    Route::prefix('/keterisian-sp2d')->group(function () {
        Route::controller(KeterisianSp2dController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.keterisian-sp2d');
            Route::get('/data', 'data')->name('pekerjaan.keterisian-sp2d.data');
        });
    });

    // Kendala dan Solusi
    Route::prefix('/kendala-solusi')->group(function () {
        Route::controller(KendalaSolusiController::class)->group(function () {
            Route::get('/list-skpd', 'getskpd')->name('pekerjaan.kendala-solusi.list-skpd');
            Route::get('/', 'index')->name('pekerjaan.kendala-solusi');
            Route::get('/data', 'data')->name('pekerjaan.kendala-solusi.data');
            Route::post('/store', 'store')->name('pekerjaan.kendala-solusi.store');
            Route::get('/edit/{id}', 'edit')->name('pekerjaan.kendala-solusi.edit');
            Route::post('/update/{id}', 'update')->name('pekerjaan.kendala-solusi.update');
            Route::post('/destroy/{id}', 'destroy')->name('pekerjaan.kendala-solusi.destroy');
        });
    });

    // Laporan
    Route::prefix('/laporan')->group(function () {
        Route::controller(LaporanController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.laporan');
            Route::get('/bulan', 'bulan')->name('pekerjaan.laporan.bulan');
            Route::get('/pengguna', 'pengguna')->name('pekerjaan.laporan.pengguna');
            Route::get('/skpd', 'getskpd')->name('pekerjaan.laporan.skpd');
            Route::get('/form-cetak', 'formCetak')->name('pekerjaan.laporan.form-cetak');
            Route::post('/report-cetak', 'reportCetak')->name('pekerjaan.laporan.cetak');
            Route::get('/jenis-pengadaan', 'jenisPengadaan')->name('pekerjaan.laporan.jenis-pengadaan');
        });
    });

    // Rencana Keuangan
    Route::prefix('/rencana-keuangan')->group(function () {
        Route::controller(RencanaKeuanganController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.rencana-keuangan');
            Route::get('/data', 'data')->name('pekerjaan.rencana-keuangan.data');
            Route::get('/{kode}/list-angkas', 'listAngakas')->name('pekerjaan.rencana-keuangan.list-angkas');
            Route::put('/{kode}/update', 'update')->name('pekerjaan.rencana-keuangan.update');
        });
    });
    
    // Pantau Rencana Keuangan
    Route::prefix('/pantau-rencana-keuangan')->group(function () {
        Route::controller(PantauRencanaKeuanganController::class)->group(function () {
            Route::get('/', 'index')->name('pekerjaan.pantau-rencana-keuangan');
            Route::get('/data', 'data')->name('pekerjaan.pantau-rencana-keuangan.data');
        });
    });
});

// Tools
Route::prefix('/tools')->group(function () {
    // Realisasi Keuangan
    Route::prefix('/service-realisasi')->group(function () {
        Route::controller(ServiceRealisasiController::class)->group(function () {
            Route::get('/', 'index')->name('tools.service-realisasi');
            Route::get('/data', 'data')->name('tools.service-realisasi.data');

            Route::post('/sync-realisasi', 'sync_realisasi')->name('tools.service-realisasi.sync-realisasi');
        });
    });
    
    // DTHRTH
    Route::prefix('/import-realisasi-keuangan')->group(function () {
        Route::controller(ImportRealiasasiKeuanganController::class)->group(function () {
            Route::get('/', 'index')->name('tools.import-realisasi-keuangan');
            Route::get('/data', 'data')->name('tools.import-realisasi-keuangan.data');
            Route::post('/perbarui-tahapan', 'perbarui_tahapan')->name('tools.import-realisasi-keuangan.perbarui-tahapan');
            Route::post('/sync-dthrth', 'sync_realisasi')->name('tools.import-realisasi-keuangan.sync-dthrth');
            Route::post('/import-dthrth', 'importDthrth')->name('tools.import-realisasi-keuangan.import-dthrth');
            Route::post('/destroy', 'destroy')->name('tools.import-realisasi-keuangan.destroy');
            Route::post('/update-order', 'update_order')->name('tools.import-realisasi-keuangan.update-order');
        });
    });
    
    // Tarik Data ISB
    Route::prefix('/tarik-data-isb')->group(function () {
        Route::controller(TarikDataIsbController::class)->group(function () {
            Route::get('/', 'index')->name('tools.tarik-data-isb');
            Route::get('/data', 'data')->name('tools.tarik-data-isb.data');

            Route::post('/sync-paket', 'sync_paket')->name('tools.tarik-data-isb.sync-paket');
            Route::post('/sync-paket-anggaran', 'sync_paket_anggaran')->name('tools.tarik-data-isb.sync-paket-anggaran');
            Route::post('/sync-spse-non-tender', 'sync_spse_non_tender')->name('tools.tarik-data-isb.sync-spse-non-tender');
            Route::post('/sync-spse-tender', 'sync_spse_tender')->name('tools.tarik-data-isb.sync-spse-tender');
            Route::post('/sync-pencatatan-non-tender', 'sync_pencatatan_non_tender')->name('tools.tarik-data-isb.sync-pencatatan-non-tender');
            Route::post('/sync-pencatatan-swakelola', 'sync_pencatatan_swakelola')->name('tools.tarik-data-isb.sync-pencatatan-swakelola');
            Route::post('/sync-epurchasingv5', 'sync_epurchasingv5')->name('tools.tarik-data-isb.sync-epurchasingv5');
            Route::post('/sync-epurchasingv6', 'sync_epurchasingv6')->name('tools.tarik-data-isb.sync-epurchasingv6');


            Route::get('/{id}/download', 'download')->name('tools.tarik-data-isb.download');
            Route::get('/{id}/download-excel', 'downloadExcel')->name('tools.tarik-data-isb.download-excel');
            Route::get('/download-list', 'downloadList')->name('tools.tarik-data-isb.download-list');
        });
    });
    
    // Tarik Data SIPD
    Route::prefix('/service-anggaran')->group(function () {
        Route::controller(ServiceAnggaranController::class)->group(function () {
            Route::get('/', 'index')->name('tools.service-anggaran');
            Route::get('/data', 'data')->name('tools.service-anggaran.data');
            Route::post('/perbarui-tahapan', 'perbarui_tahapan')->name('tools.service-anggaran.perbarui-tahapan');

            Route::post('/sync-belanja', 'sync_belanja')->name('tools.service-anggaran.sync-belanja');
            Route::post('/sync-pendapatan', 'sync_pendapatan')->name('tools.service-anggaran.sync-pendapatan');
        });
    });

    // Integrasi
    Route::prefix('/integreasi')->group(function () {
        // SPSE
        Route::prefix('/spse')->group(function () {
            Route::controller(SpseController::class)->group(function () {
                Route::get('/', 'index')->name('tools.integrasi.spse');
                Route::get('/skpd', 'getskpd')->name('tools.integrasi.spse.skpd');
                Route::get('/data', 'data')->name('tools.integrasi.spse.data');
                Route::get('/detail-spse', 'detailSpse')->name('tools.integrasi.spse.detail-spse');
            });
        });

        // Epurchasing
        Route::prefix('/epurchasing')->group(function () {
            Route::controller(EpurchasingController::class)->group(function () {
                Route::get('/', 'index')->name('tools.integrasi.epurchasing');
                Route::get('/skpd', 'getskpd')->name('tools.integrasi.epurchasing.skpd');
                Route::get('/data', 'data')->name('tools.integrasi.epurchasing.data');
                Route::get('/detail', 'detail')->name('tools.integrasi.epurchasing.detail');
            });
        });
        
        Route::prefix('/epurchasingv6')->group(function () {
            Route::controller(Epurchasingv6Controller::class)->group(function () {
                Route::get('/', 'index')->name('tools.integrasi.epurchasingv6');
                Route::get('/skpd', 'getskpd')->name('tools.integrasi.epurchasingv6.skpd');
                Route::get('/data', 'data')->name('tools.integrasi.epurchasingv6.data');
                Route::get('/detail', 'detail')->name('tools.integrasi.epurchasingv6.detail');
            });
        });

        // Pencatatan Non Tender
        Route::prefix('/pencatatan-non-tender')->group(function () {
            Route::controller(PencatatanNonTenderController::class)->group(function () {
                Route::get('/', 'index')->name('tools.integrasi.pencatatan-non-tender');
                Route::get('/skpd', 'getskpd')->name('tools.integrasi.pencatatan-non-tender.skpd');
                Route::get('/data', 'data')->name('tools.integrasi.pencatatan-non-tender.data');
                Route::get('/detail', 'detail')->name('tools.integrasi.pencatatan-non-tender.detail');
            });
        });

        // Pencatatan Swakelola
        Route::prefix('/pencatatan-swakelola')->group(function () {
            Route::controller(PencatatanSwakelolaController::class)->group(function () {
                Route::get('/', 'index')->name('tools.integrasi.pencatatan-swakelola');
                Route::get('/skpd', 'getskpd')->name('tools.integrasi.pencatatan-swakelola.skpd');
                Route::get('/data', 'data')->name('tools.integrasi.pencatatan-swakelola.data');
                Route::get('/detail', 'detail')->name('tools.integrasi.pencatatan-swakelola.detail');
            });
        });
    });
});

// Master
Route::prefix('/master')->group(function () {

    // Menu
    Route::prefix('/menu')->group(function () {
        Route::controller(MenuController::class)->group(function () {
            Route::get('/', 'index')->name('master.menu');
            Route::get('/data', 'data')->name('master.menu.data');
            Route::post('/store', 'store')->name('master.menu.store');
            Route::put('/{id}/update', 'update')->name('master.menu.update');
            Route::put('/status', 'status')->name('master.menu.status');
            Route::delete('/{id}/destroy', 'destroy')->name('master.menu.destroy');
            Route::get('/one', 'menuOne')->name('master.menu.one');

            Route::get('/level', 'level')->name('master.menu.level');
            Route::get('/parent', 'parent')->name('master.menu.parent');
            Route::get('/label', 'label')->name('master.menu.label');
            Route::get('/icon', 'icon')->name('master.menu.icon');
        });
    });
    
    // Role Permission
    Route::prefix('/role-permission')->group(function () {
        Route::controller(RolePermissionController::class)->group(function () {
            Route::get('/', 'index')->name('master.role-permission');
            Route::get('/data', 'data')->name('master.role-permission.data');
            Route::put('/{id}/update', 'update')->name('master.role-permission.update');
            Route::get('/detail', 'detail')->name('master.role-permission.detail');

            Route::get('/{id}/permissions-list', 'permissions_list')->name('master.role-permission.permissions-list');
            Route::put('/{id}/permissions-update', 'permissions_update')->name('master.role-permission.permissions-update');
            Route::post('/get-role-permissions', 'get_role_permissions')->name('master.role-permission.get-role-permissions');
        });
    });

    // Pengguna
    Route::prefix('/pengguna')->group(function () {
        Route::controller(PenggunaController::class)->group(function () {
            Route::get('/akses-skpd', 'getskpd')->name('master.pengguna.akses-skpd');
            Route::get('/akses-program', 'getprogram')->name('master.pengguna.akses-program');
            Route::get('/akses-kegiatan', 'getkegiatan')->name('master.pengguna.akses-kegiatan');
            Route::get('/akses-subkegiatan', 'getsubkegiatan')->name('master.pengguna.akses-subkegiatan');

            Route::get('/', 'index')->name('master.pengguna');
            Route::get('/data', 'data')->name('master.pengguna.data');
            Route::post('/store', 'store')->name('master.pengguna.store');
            Route::put('/{id}/update', 'update')->name('master.pengguna.update');
            Route::get('/{id}/detail', 'detail')->name('master.pengguna.detail');
            Route::delete('/{id}/destroy', 'destroy')->name('master.pengguna.destroy');
            
            Route::get('/level', 'level')->name('master.pengguna.level');
            Route::get('/add-tree-program-kegiatan', 'add_tree_program_kegiatan')->name('master.pengguna.add-tree-program-kegiatan');
            Route::get('/edit-tree-program-kegiatan', 'edit_tree_program_kegiatan')->name('master.pengguna.edit-tree-program-kegiatan');
            
            Route::post('/kirim-aktivasi-whatsapp', 'kirimAktivasiWhatsapp')->name('master.pengguna.kirim-aktivasi-whatsapp');
        });
    });
    
    // Skpd
    Route::prefix('/skpd')->group(function () {
        Route::controller(SkpdController::class)->group(function () {
            Route::get('/', 'index')->name('master.skpd');
            Route::get('/data', 'data')->name('master.skpd.data');
            Route::put('/{kodeskpd}/update', 'update')->name('master.skpd.update');
            Route::put('/{kodeskpd}/toggle-sp2d-manual', 'toggleSp2dManual')->name('master.skpd.toggle-sp2d-manual');
            Route::get('/detail', 'detail')->name('master.skpd.detail');
            Route::get('/satker', 'satker')->name('master.skpd.satker');
            Route::get('/k-asisten', 'k_asisten')->name('master.skpd.k_asisten');
        });
    });

    // Taggings
    Route::prefix('/tagging')->group(function () {
        Route::controller(TaggingsController::class)->group(function () {
            Route::get('/', 'index')->name('master.tagging');
            Route::get('/data', 'data')->name('master.tagging.data');
            Route::post('/store', 'store')->name('master.tagging.store');
            Route::put('/{id}/update', 'update')->name('master.tagging.update');
            Route::delete('/{id}/delete', 'delete')->name('master.tagging.delete');
            Route::get('/detail', 'detail')->name('master.tagging.detail');
            Route::get('/group', 'group')->name('master.tagging.group');
        });
    });

    // Dokumen Pendukung
    Route::prefix('/dokumen-pendukung')->group(function () {
        Route::controller(DokumenPendukungController::class)->group(function () {
            Route::get('/', 'index')->name('master.dokumen-pendukung');
            Route::get('/data', 'data')->name('master.dokumen-pendukung.data');
            Route::post('/store', 'store')->name('master.dokumen-pendukung.store');
            Route::put('/{id}/update', 'update')->name('master.dokumen-pendukung.update');
            Route::delete('/{id}/destroy', 'destroy')->name('master.dokumen-pendukung.destroy');
            Route::get('/{id}/detail', 'detail')->name('master.dokumen-pendukung.detail');
        });
    });

    // Sumber Dana
    Route::prefix('/sumberdana')->group(function () {
        Route::controller(SumberdanaController::class)->group(function () {
            Route::get('/', 'index')->name('master.sumberdana');
            Route::get('/data', 'data')->name('master.sumberdana.data');
            Route::post('/store', 'store')->name('master.sumberdana.store');
            Route::put('/{id}/update', 'update')->name('master.sumberdana.update');
            Route::delete('/{id}/destroy', 'destroy')->name('master.sumberdana.destroy');
            Route::get('/{id}/detail', 'detail')->name('master.sumberdana.detail');

            Route::put('/status', 'status')->name('master.sumberdana.status');
        });
    });

    // API Access
    Route::prefix('/api-access')->group(function () {
        Route::controller(ApiAccessController::class)->group(function () {
            Route::get('/', 'index')->name('master.api-access');
            Route::get('/data', 'data')->name('master.api-access.data');
            Route::post('/store', 'store')->name('master.api-access.store');
            Route::put('/{id}/update', 'update')->name('master.api-access.update');
            Route::delete('/{id}/destroy', 'destroy')->name('master.api-access.destroy');
            Route::get('/detail', 'detail')->name('master.api-access.detail');
        });
    });

    // API Registry
    Route::prefix('/api-registry')->group(function () {
        Route::controller(ApiRegistryController::class)->group(function () {
            Route::get('/', 'index')->name('master.api-registry');
            Route::get('/data', 'data')->name('master.api-registry.data');
            Route::post('/store', 'store')->name('master.api-registry.store');
            Route::put('/{id}/update', 'update')->name('master.api-registry.update');
            Route::delete('/{id}/destroy', 'destroy')->name('master.api-registry.destroy');
            Route::get('/detail', 'detail')->name('master.api-registry.detail');
        });
    });
});

// Utility
Route::prefix('/utility')->group(function () {
    // Pengaturan
    Route::prefix('/pengaturan')->group(function () {
        Route::controller(PengaturanController::class)->group(function () {
            Route::get('/', 'index')->name('utility.pengaturan');

            Route::post('lockscreen', 'lock')->name('pengaturan.lockscreen');
            Route::post('lockscreen/unlock', 'unlock')->name('pengaturan.lockscreen.unlock');
            Route::post('dark-mode', 'darkMode')->name('pengaturan.dark-mode');
            
            Route::put('update-info-app', 'updateInfoApp')->name('pengaturan.update-info-app');
            Route::put('update-pengaturan-landing', 'updatePengaturanLanding')->name('pengaturan.update-pengaturan-landing');
            Route::put('update-info-pengaturan', 'updateInfoPengaturan')->name('pengaturan.update-info-pengaturan');
            
            Route::put('upload-logo-aplikasi', 'uploadLogoAplikasi')->name('pengaturan.upload-logo-aplikasi');
            Route::put('upload-nama-aplikasi-login', 'uploadNamaAplikasiLogin')->name('pengaturan.upload-nama-aplikasi-login');
            Route::put('upload-background-login', 'uploadBackgroundLogin')->name('pengaturan.upload-background-login');
            Route::put('upload-nama-aplikasi-light', 'uploadNamaAplikasiLight')->name('pengaturan.upload-nama-aplikasi-light');
            Route::put('upload-nama-aplikasi-dark', 'uploadNamaAplikasiDark')->name('pengaturan.upload-nama-aplikasi-dark');
            Route::put('upload-landing-hero', 'uploadLandingHero')->name('pengaturan.upload-landing-hero');
            Route::put('upload-landing-about', 'uploadLandingAbout')->name('pengaturan.upload-landing-about');
        });
    });

    // Riwayat Aktivitas
    Route::prefix('/riwayat-aktifitas')->group(function () {
        Route::controller(RiwayatAktivitasController::class)->group(function () {
            Route::get('/', 'index')->name('utility.riwayat-aktifitas');
            Route::get('/data', 'data')->name('utility.riwayat-aktifitas.data');
            Route::get('/pengguna', 'pengguna')->name('utility.riwayat-aktifitas.pengguna');
        });
    });

    // Riwayat Sistem
    Route::prefix('/riwayat-sistem')->group(function () {
        Route::controller(RiwayatSistemController::class)->group(function () {
            Route::get('/', 'index')->name('utility.riwayat-sistem');
        });
    });
});

Route::group([
    'domain' => config('scalar.domain', null),
    'prefix' => config('scalar.path', 'scalar'),
    'middleware' => config('scalar.middleware', 'web'),
], function () {
    Route::get('/', ScalarController::class)->name('scalar');
});
