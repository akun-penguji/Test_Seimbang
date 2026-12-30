<?php

namespace App\Http\Controllers\Auth;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use GuzzleHttp\Client;
use Ichtrojan\Otp\Otp;
use App\Models\OtpLink;
use App\Models\MagicLink;
use App\Helpers\QrisHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Service\PasswordlessLoginService;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Grosv\LaravelPasswordlessLogin\Exceptions\ExpiredSignatureException;
use Grosv\LaravelPasswordlessLogin\Exceptions\InvalidSignatureException;

class LoginWhatsappOtpController extends Controller
{
    use ThrottlesLogins;

    private $redirect_url;
    private $otp_expired;


    public function __construct()
    {
        $this->middleware('guest');

        $this->otp_expired = 10;
    }

    // Login Whatsapp
    public function showLoginFormWhatsapp()
    {
        $background = Cache::remember('background_login', 15, function () {
            $path = 'images/background_login/background_login.png';
            $defaultPath = 'images/default_background_login.png';
        
            $disk = Storage::disk('minio_utility');
            $publicDisk = Storage::disk('public');
        
            $imageData = $disk->exists($path) ? $disk->get($path) : $publicDisk->get($defaultPath);
        
            return 'data:image/jpeg;base64,' . base64_encode($imageData);
        });
        
        $tahun = DB::table('master.settingtahun')->orderBy('tahun', 'desc')->get();
        return view('auth.login_whatsapp_otp', compact('tahun', 'background'));
    }

    public function send_otp(Request $request)
    {
        $validatedData = $request->validate([
            'tahun'          => 'required|numeric',
            'nomor_whatsapp' => 'required|string',
            'captcha'        => 'required|string',
        ]);
    
        if (Str::lower($validatedData['captcha']) !== Str::lower(Session::get('manual_captcha'))) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'Captcha tidak valid!',
                'resets'    => 'captcha'
            ]);
        }
    
        try {
            DB::beginTransaction();
            $user = User::where('whatsapp', format_whatsapp($validatedData['nomor_whatsapp']))
                    ->whereNotNull('whatsapp_verify_at')
                    ->where('status', 'aktif')
                    ->orderBy('id', 'desc')
                    ->first();

            if(!$user){
                return response()->json([
                    'status'    => 'error',
                    'message'   => 'Nomor whatsapp anda tidak valid!',
                ]);
            }

            $genrate_otp = (new Otp)->generate($request->tahun . '-' . $user ->id. '-' . format_whatsapp($validatedData['nomor_whatsapp']) . '-' . Carbon::now()->addMinutes($this->otp_expired)->timestamp , 'numeric', 6,  $this->otp_expired);

            if($genrate_otp->status == true){
                $url = route('auth.login-whatsapp.form-verify-otp', encrypt(QrisHelper::encryptQris($request->tahun . '-' . $user->id . '-' . format_whatsapp($validatedData['nomor_whatsapp'])  . '-' . Carbon::now()->addMinutes($this->otp_expired)->timestamp)));

                $otp_link = OtpLink::create([
                    'url'           => $url,
                    'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                    'expired_at'    => Carbon::now()->addMinutes($this->otp_expired)->format('Y-m-d H:i:s')
                ]);

                $short_url = route('auth.login-whatsapp.otp-redirect', $otp_link->id);
                DB::commit();

                $konten = "*Login OTP — " . config('app.name') . "*\n"
                        . "Halo {$user->nama},\n\n"
                        . "Kode OTP Anda adalah: *{$genrate_otp->token}*\n\n"
                        . "Atau Anda bisa klik tautan berikut untuk memverifikasi secara otomatis:\n"
                        . "{$short_url}\n\n"
                        . "_Demi keamanan, mohon tidak membagikan kode ini kepada siapapun._";

                $this->sendWhatsappMessage(format_whatsapp($validatedData['nomor_whatsapp']), $konten);
        
                return response()->json([
                    'status'        => 'success',
                    'message'       => $genrate_otp->message,
                    'resets'        => 'all',
                    'redirect'      => $url
                ]);
            }else{
                return response()->json([
                    'status'    => 'error',
                    'message'   => 'Gagal Mengirim OTP',
                    'resets'    => 'all'
                ]);
            }
        } catch (RequestException $e) {
            DB::rollBack();
            return response()->json([
                'status'    => 'error',
                'message'   => 'Gagal mengirim pesan WhatsApp. Terjadi masalah teknis. Silahkan coba lagi!',
                'resets'    => 'all'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'    => 'error',
                'message'   => 'Terjadi kesalahan Teknis. Silahkan coba lagi!',
                'resets'    => 'all'
            ]);
        }
    }
    
    public function form_verifikasi(Request $request, $identifier)
    {
        $code = QrisHelper::decryptQris(decrypt($identifier));
        list($tahun, $iduser, $nomor_whatsapp, $expired_at) = explode('-', $code);
        $nomor_whatsapp = substr($nomor_whatsapp, 0, 4) . str_repeat('*', strlen($nomor_whatsapp) - 7) . substr($nomor_whatsapp, -3);
        $route_verify = route('auth.login-whatsapp.verify-otp', $identifier);
        $route_resend = route('auth.login-whatsapp.resend-otp', $identifier);

        if ($expired_at && Carbon::now()->gt(Carbon::createFromTimestamp($expired_at))) { 
            return redirect()->route('auth.login.show-whatsapp');
        }

        $background = Cache::remember('background_login', 15, function () {
            $path = 'images/background_login/background_login.png';
            $defaultPath = 'images/default_background_login.png';
        
            $disk = Storage::disk('minio_utility');
            $publicDisk = Storage::disk('public');
        
            $imageData = $disk->exists($path) ? $disk->get($path) : $publicDisk->get($defaultPath);
        
            return 'data:image/jpeg;base64,' . base64_encode($imageData);
        });
        
        return view('auth.verifikasi_otp', compact('nomor_whatsapp', 'route_verify', 'route_resend', 'background'));
    }

    public function verify_otp(Request $request, $identifier)
    {
        try {
            $request->validate([
                'otp1' => 'required|numeric',
                'otp2' => 'required|numeric',
                'otp3' => 'required|numeric',
                'otp4' => 'required|numeric',
                'otp5' => 'required|numeric',
                'otp6' => 'required|numeric',
            ]);

            $identifier = QrisHelper::decryptQris(decrypt($identifier));
            list($tahun, $iduser, $nomor_whatsapp, $expired_at) = explode('-', $identifier);

            $otp = implode('', [
                $request->otp1,
                $request->otp2,
                $request->otp3,
                $request->otp4,
                $request->otp5,
                $request->otp6,
            ]);

            $validate_otp = (new Otp)->validate($identifier, $otp);

            if ($validate_otp->status) {
                $user = User::select('users.*')
                    ->leftJoin('public.model_has_roles as mhr', 'users.id', 'mhr.model_id')
                    ->where('whatsapp', $nomor_whatsapp)
                    ->where('status', 'aktif')
                    ->orderBy('id', 'desc')
                    ->first();

                if ($user) {
                    Auth::login($user);

                    // Regenerate session untuk menghindari session fixation attack
                    session()->regenerate();

                    $session = [
                        'tahun'         => $tahun,
                        'username'      => Str::trim($request->username)
                    ];
                    
                    Session::put($session);
            
                    $properties = [
                        'attributes'    => [
                            'nomor_whatsapp'  => $nomor_whatsapp
                        ]
                    ];
            
                    $this->Activitylog('auth', $user, $properties, 'Login Berhasil...!');

                    return response()->json([
                        'status'        => 'success',
                        'toast'         => 'Login berhasil',
                        'resets'        => 'all',
                        'redirect'      => route('dashboard')
                    ]);
                } else {
                    return response()->json([
                        'status'    => 'error',
                        'toast'     => "Login gagal, silahkan coba lagi atau hubungi administrator.",
                        'resets'    => 'all'
                    ]);
                }
            } else {
                return response()->json([
                    'status'    => 'error',
                    'toast'     => "Kode OTP tidak valid atau sudah kadaluarsa.",
                    'resets'    => 'all'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'status'    => 'error',
                'toast'     => $e->getMessage(),
                'resets'    => 'all'
            ]);
        }
    }

    public function resend_otp(Request $request, $identifier_encrypted)
    {
        try {
            $identifier = QrisHelper::decryptQris(decrypt($identifier_encrypted));
            list($tahun, $iduser, $nomor_whatsapp, $expired_at) = explode('-', $identifier);

            if ($expired_at && Carbon::now()->gt(Carbon::createFromTimestamp($expired_at))) { 
                return response()->json([
                    'status'    => 'error',
                    'message'   => 'Sesi OTP Anda telah kadaluarsa. Silakan login kembali.',
                ]);
            }

            $user = User::where('whatsapp', $nomor_whatsapp)
                    ->whereNotNull('whatsapp_verify_at')
                    ->where('status', 'aktif')
                    ->orderBy('id', 'desc')
                    ->first();

            if (!$user) {
                return response()->json([
                    'status'    => 'error',
                    'message'   => 'Pengguna tidak ditemukan atau tidak valid.',
                ]);
            }

            // Generate new OTP for the same identifier
            $generate_otp = (new Otp)->generate($identifier, 'numeric', 6, $this->otp_expired);

            if ($generate_otp->status == true) {
                $url = route('auth.login-whatsapp.form-verify-otp', $identifier_encrypted);

                $otp_link = OtpLink::create([
                    'url'           => $url,
                    'created_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                    'expired_at'    => Carbon::now()->addMinutes($this->otp_expired)->format('Y-m-d H:i:s')
                ]);

                $short_url = route('auth.login-whatsapp.otp-redirect', $otp_link->id);

                $konten = "*Login OTP — " . config('app.name') . "*\n"
                        . "Halo {$user->nama},\n\n"
                        . "Kode OTP (Kirim Ulang) Anda adalah: *{$generate_otp->token}*\n\n"
                        . "Atau Anda bisa klik tautan berikut untuk memverifikasi secara otomatis:\n"
                        . "{$short_url}\n\n"
                        . "_Demi keamanan, mohon tidak membagikan kode ini kepada siapapun._";

                $this->sendWhatsappMessage($nomor_whatsapp, $konten);
        
                return response()->json([
                    'status'        => 'success',
                    'message'       => 'Kode OTP berhasil dikirim ulang ke WhatsApp Anda.',
                ]);
            } else {
                return response()->json([
                    'status'    => 'error',
                    'message'   => 'Gagal mengirim ulang OTP.',
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'Terjadi kesalahan Teknis saat mengirim ulang OTP.',
            ]);
        }
    }

    public function otp_link_redirect(Request $request, $uuid)
    {
        $data = OtpLink::findOrFail($uuid);

        if ($data->expired_at && Carbon::now()->gt($data->expired_at)) {
            return redirect()->route('auth.login.show-whatsapp');
        }

        return redirect($data->url);
    }
}
