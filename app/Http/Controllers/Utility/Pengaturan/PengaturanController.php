<?php

namespace App\Http\Controllers\Utility\Pengaturan;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use anlutro\LaravelSettings\Facades\Setting;
use Illuminate\Validation\ValidationException;

class PengaturanController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen')->except('unlock');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Pengaturan'         => null
        ]);

        $tahun = Session::get('tahun');
        $setting = DB::table('master.settingtahun')->where('tahun', $tahun)->first();

        $path_logo = 'images/logo/logo.png';
        $logo = Storage::disk('minio_utility')->get($path_logo);
        $mimeType = Storage::disk('minio_utility')->mimeType($path_logo);
        $logo = 'data:'.$mimeType.';base64,' . base64_encode($logo);

        $disk = 'minio_utility';
        $default_disk = 'public';
        $paths = [
            'logo'                  => [
                'path'              => 'images/logo/logo.png', 
                'default'           => 'images/default_logo.png'
            ],
            'nama_aplikasi_login'   => [
                'path'              => 'images/nama_aplikasi/gambar_nama_aplikasi_login.png', 
                'default'           => 'images/default_gambar_nama_aplikasi_login.png'
            ],
            'background_login'      => [
                'path'              => 'images/background_login/background_login.png', 
                'default'           => 'images/default_background_login.png'
            ],
            'nama_aplikasi_light'   => [
                'path'              => 'images/nama_aplikasi/gambar_nama_aplikasi_light.png', 
                'default'           => 'images/default_gambar_nama_aplikasi_light.png'
            ],
            'nama_aplikasi_dark'    => [
                'path'              => 'images/nama_aplikasi/gambar_nama_aplikasi_dark.png', 
                'default'           => 'images/default_gambar_nama_aplikasi_dark.png'
            ],
            'landing_hero'    => [
                'path'              => 'images/landing/landing_hero.png', 
                'default'           => 'images/default_landing_hero.webp'
            ],
            'landing_about'    => [
                'path'              => 'images/landing/landing_about.png', 
                'default'           => 'images/default_landing_about.webp'
            ]
        ];

        $mdata = [];
        foreach ($paths as $key => $file) {
            $mdata[$key] = $this->_getBase64EncodedFile($disk, $default_disk, $file['path'], $file['default']);
        }
    
        return view('utility.pengaturan.index', compact('breadcrumb', 'setting', 'mdata'));
    }

    private function _getBase64EncodedFile($disk, $default_disk, $path, $defaultPath) {
        if (!Storage::disk($disk)->exists($path)) {
            $disk = $default_disk;
            $path = $defaultPath;
        }
        $fileContent = Storage::disk($disk)->get($path);
        $mimeType = Storage::disk($disk)->mimeType($path);
        return [
            'file' => 'data:' . $mimeType . ';base64,' . base64_encode($fileContent),
            'filename' => basename($path)
        ];
    }
    
    public function lock()
    {
        if (!Auth::check()) {
            return redirect()->route('auth.login');
        }
        $user = Auth::user();
        User::where('id', $user->id)->update(['lockscreen' => true]);

        return response()->json([
            'status'        => 'success',
            'message'       => 'lock berhasil'
        ]);
    }

    public function unlock(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('auth.login');
        }

        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        if (Hash::check($request->password, $user->password)) {
            User::where('id', $user->id)->update(['lockscreen' => false]);
            return response()->json([
                'status'        => 'success',
                'message'       => 'Buka kunci berhasil',
                'resets'        => 'all',
                'redirect'      => url()->previous()
            ]);
        }

        throw ValidationException::withMessages([
            'error'     => "Buka kunci gagal...!"
        ]);
    }

    public function darkMode(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!Auth::check()) {
                return redirect()->route('auth.login');
            }
            
            $user = Auth::user();
            User::where('id', $user->id)->update(['dark_mode' => $request->value]); 
            
            $result = '';
            if($request->value){
                $result .= 'dark-mode-switch';
            }else{
                $result .= 'light-mode-switch';
            }

            DB::commit();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Ubah Mode berhasil',
                'result'    => $result
            ]);
    
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500); 
        }
    }

    public function updateInfoApp(Request $request)
    {
        DB::beginTransaction();
		try {
            
            $data = [
                "app_name"              => $request->nama_aplikasi_singkat,
                "nama_aplikasi"         => $request->nama_aplikasi,
                "pemda"                 => $request->pemda,
                "ibukota"               => $request->ibukota,
                "idkldi"                => $request->kldi,
                "klpd"                  => $request->klpd,
                "text_berjalan"         => $request->text_berjalan,
                "latitude"              => $request->latitude,
                "longitude"             => $request->longitude,
                "mapzoom"               => $request->mapzoom,
                "warna_header_1"        => $request->warna_header_1,
                "warna_header_2"        => $request->warna_header_2,
                "warna_header_marque"   => $request->warna_header_marque,
                "copyright_pengelola"   => $request->copyright_pengelola
            ];

            Setting::set($data);
            Setting::save();
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    public function updatePengaturanLanding(Request $request)
    {
        DB::beginTransaction();
		try {

            $data = [
                "is_aktifkan_landing"       => $request->aktifkan_landing ? 'aktif' : 'non_aktif',
                "landing_accent_color"      => $request->landing_accent_color,
                "hero_dekripsi"             => $request->hero_dekripsi,
                "tentang_deskripsi_p1"      => $request->tentang_deskripsi_p1,
                "tentang_deskripsi_p2"      => $request->tentang_deskripsi_p2,
                "tentang_deskripsi_p3"      => $request->tentang_deskripsi_p3,
                "kontak_whatsapp"           => $request->kontak_whatsapp,
                "kontak_telepon"            => $request->kontak_telepon,
                "kontak_alamat"             => $request->kontak_alamat,
                "kontak_email_1"            => $request->kontak_email_1,
                "kontak_hari_kerja"         => $request->kontak_hari_kerja,
                "kontak_jam_kerja"          => $request->kontak_jam_kerja,
                "kontak_iframe_lokasi"      => $request->kontak_iframe_lokasi,
                "kontak_facebook"           => $request->kontak_facebook,
                "kontak_instagram"          => $request->kontak_instagram,
                "kontak_linkedin"           => $request->kontak_linkedin
            ];

            Setting::set($data);
            Setting::save();
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    public function updateInfoPengaturan(Request $request)
    {
        DB::beginTransaction();
		try {
            $tahun = Session::get('tahun');

            $data = [
                "nomenklatur"          => $request->nomenklatur,
                "kepala_nama"          => $request->nama_kepala_daerah,
                "kepala_jabatan"       => $request->jabatan_kepala_daerah,
                "ttd_nama"             => $request->nama_kepala_adbang,
                "ttd_nip"              => $request->nip_kepala_adbang,
                "ttd_jabatan"          => $request->jabatan_kepala_adbang,
                "ttd_pangkat"          => $request->pangkat_kepala_adbang,
                "is_show_pendapatan"   => $request->show_pendapatan ? true : false
            ];

            DB::table('master.settingtahun')->where('tahun', $tahun)->update($data);
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    public function uploadLogoAplikasi(Request $request)
    {
        DB::beginTransaction();
		try {
            
            if ($request->logo_aplikasi || $request->logo_aplikasi != '0') {
                $image_parts = explode(";base64,", $request->logo_aplikasi);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $favicon = 'favicon.'. $image_type;
                $login_logo = 'login_logo.'. $image_type;
                $logo = 'logo.'. $image_type;
                
                Storage::disk('minio_utility')->put('images/logo/' . $favicon, $image_base64);
                Storage::disk('minio_utility')->put('images/logo/' . $login_logo, $image_base64);
                Storage::disk('minio_utility')->put('images/logo/' . $logo, $image_base64);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'toast'     => 'Data gagal disimpan'
                ]); 
            }
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    public function uploadNamaAplikasiLogin(Request $request)
    {
        DB::beginTransaction();
		try {
            
            if ($request->nama_aplikasi_login || $request->nama_aplikasi_login != '0') {
                $image_parts = explode(";base64,", $request->nama_aplikasi_login);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $nama_aplikasi_login = 'gambar_nama_aplikasi_login.'. $image_type;
                
                Storage::disk('minio_utility')->put('images/nama_aplikasi/' . $nama_aplikasi_login, $image_base64);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'toast'     => 'Data gagal disimpan'
                ]); 
            }
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    public function uploadBackgroundLogin(Request $request)
    {
        DB::beginTransaction();
		try {
            
            if ($request->background_login || $request->background_login != '0') {
                $image_parts = explode(";base64,", $request->background_login);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $background_login = 'background_login.'. $image_type;
                
                Storage::disk('minio_utility')->put('images/background_login/' . $background_login, $image_base64);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'toast'     => 'Data gagal disimpan'
                ]); 
            }
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    public function uploadNamaAplikasiLight(Request $request)
    {
        DB::beginTransaction();
		try {
            
            if ($request->nama_aplikasi_light || $request->nama_aplikasi_light != '0') {
                $image_parts = explode(";base64,", $request->nama_aplikasi_light);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $nama_aplikasi_light = 'gambar_nama_aplikasi_light.'. $image_type;
                
                Storage::disk('minio_utility')->put('images/nama_aplikasi/' . $nama_aplikasi_light, $image_base64);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'toast'     => 'Data gagal disimpan'
                ]); 
            }
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    public function uploadNamaAplikasiDark(Request $request)
    {
        DB::beginTransaction();
		try {
            
            if ($request->nama_aplikasi_dark || $request->nama_aplikasi_dark != '0') {
                $image_parts = explode(";base64,", $request->nama_aplikasi_dark);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $nama_aplikasi_dark = 'gambar_nama_aplikasi_dark.'. $image_type;
                
                Storage::disk('minio_utility')->put('images/nama_aplikasi/' . $nama_aplikasi_dark, $image_base64);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'toast'     => 'Data gagal disimpan'
                ]); 
            }
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    public function uploadLandingHero(Request $request)
    {
        DB::beginTransaction();
		try {
            
            if ($request->landing_hero || $request->landing_hero != '0') {
                $image_parts = explode(";base64,", $request->landing_hero);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $landing_hero = 'landing_hero.'. $image_type;
                
                Storage::disk('minio_utility')->put('images/landing/' . $landing_hero, $image_base64);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'toast'     => 'Data gagal disimpan'
                ]); 
            }
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }
    
    public function uploadLandingAbout(Request $request)
    {
        DB::beginTransaction();
		try {
            
            if ($request->landing_about || $request->landing_about != '0') {
                $image_parts = explode(";base64,", $request->landing_about);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $landing_about = 'landing_about.'. $image_type;
                
                Storage::disk('minio_utility')->put('images/landing/' . $landing_about, $image_base64);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'toast'     => 'Data gagal disimpan'
                ]); 
            }
            
			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil disimpan'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal disimpan'
            ]);
		}
    }

    // public function convertShpToGeoJson(Request $request)
	// {
	// 	// Ambil file ZIP dari MinIO dan simpan sementara
	// 	$zipContents = Storage::disk('minio_utility')->get('shp_batas_admin_garut_v2.zip');
	// 	$zipTempPath = storage_path('app/temp_shp_' . uniqid() . '.zip');
	// 	file_put_contents($zipTempPath, $zipContents);

	// 	// Ekstrak isi ZIP
	// 	$extractPath = storage_path('app/converted/' . uniqid('shp_'));
	// 	mkdir($extractPath, 0777, true);

	// 	$zip = new \ZipArchive;
	// 	if ($zip->open($zipTempPath) === TRUE) {
	// 		$zip->extractTo($extractPath);
	// 		$zip->close();
	// 		unlink($zipTempPath);
	// 	} else {
	// 		return response()->json(['error' => 'Gagal ekstrak shapefile'], 500);
	// 	}

	// 	// Cari file SHP
	// 	$shpFile = collect(scandir($extractPath))
	// 		->first(fn($f) => str_ends_with($f, '.shp'));

	// 	if (!$shpFile) {
	// 		return response()->json(['error' => 'File .shp tidak ditemukan'], 500);
	// 	}

	// 	$inputShp = "$extractPath/$shpFile";
	// 	$outputGeojson = "$extractPath/output.geojson";

	// 	// Konversi SHP ke GeoJSON
	// 	$process = new Process([
	// 		'ogr2ogr', '-f', 'GeoJSON', $outputGeojson, $inputShp
	// 	]);
	// 	$process->run();

	// 	if (!$process->isSuccessful()) {
	// 		return response()->json([
	// 			'error' => 'Gagal konversi dengan ogr2ogr',
	// 			'detail' => $process->getErrorOutput()
	// 		], 500);
	// 	}

	// 	// Simpan hasil GeoJSON ke MinIO
	// 	$geojsonContents = file_get_contents($outputGeojson);
	// 	$filename = 'converted/batas_admin_' . now()->format('Ymd_His') . '.json';

	// 	Storage::disk('minio_utility')->put($filename, $geojsonContents);

	// 	return response()->json([
	// 		'status' => 'success',
	// 		'filename' => $filename,
	// 		'url' => Storage::disk('minio_utility')->url($filename),
	// 	]);
	// }
}
