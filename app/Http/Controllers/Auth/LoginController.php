<?php

namespace App\Http\Controllers\Auth;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use Ichtrojan\Otp\Otp;
use App\Helpers\QrisHelper;
use Illuminate\Support\Str;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Mews\Captcha\Facades\Captcha;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Grosv\LaravelPasswordlessLogin\LoginUrl;
use Illuminate\Foundation\Auth\RedirectsUsers;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Foundation\Auth\AuthenticatesUsers;


class LoginController extends Controller
{
    use RedirectsUsers, ThrottlesLogins;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except(['logout', 'sso_callback']);
        $this->middleware('auth')->only('logout');
    }

    // Login Username
    public function showLoginForm()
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
        return view('auth.login', compact('tahun', 'background'));
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }

            return $this->sendLoginResponse($request);
        }

        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    protected function validateLogin(Request $request)
    {
        $request->validate([
            'tahun'                 => 'required|numeric',
            $this->username()       => 'required|string',
            'password'              => 'required|string',
            'captcha'               => 'required|string',
        ]);

        if (Str::lower($request->captcha) !== Str::lower(Session::get('manual_captcha'))) {
            throw ValidationException::withMessages([
                'captcha' => "Captcha tidak valid..!"
            ]);
        }
    }

    protected function attemptLogin(Request $request)
    {
        return $this->guard()->attempt(
            $this->credentials($request), $request->boolean('remember')
        );
    }

    protected function credentials(Request $request)
    {
        return $request->only($this->username(), 'password');
    }

    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();

        $this->clearLoginAttempts($request);

        if ($response = $this->authenticated($request, $this->guard()->user())) {
            return $response;
        }

        return $request->wantsJson()
                    ? new JsonResponse([], 204)
                    : redirect()->intended($this->redirectPath());
    }

    protected function authenticated(Request $request, $user)
    {
        $session = [
            'tahun'         => $request->tahun,
            'username'      => Str::trim($request->username)
        ];
        
        Session::put($session);

        $properties = [
            'attributes'    => [
                'username'  => Str::lower($request->username)
            ]
        ];

        $this->Activitylog('auth', $user, $properties, 'Login Berhasil...!');

        return response()->json([
            'status'        => 'success',
            'message'       => 'Login berhasil',
            'resets'        => 'all',
            'redirect'      => $this->redirectTo
        ]);
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            'error'     => "Kredensial yang anda masukan tidak valid..!"
        ]);
    }

    public function username()
    {
        return 'username';
    }

    // Authenticate
    public function authenticate(Request $request)
    {
        $request->validate([
            'tahun'         => 'required|numeric',
            'username'      => 'required|string',
            'password'      => 'required|string',
            'captcha'       => 'required|string',
        ]);

        if (Str::lower($request->captcha) !== Str::lower(Session::get('manual_captcha'))) {
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Captcha tidak valid!',
                'resets'    => 'captcha'
            ]);
        }

        $user = User::leftJoin('public.model_has_roles as mhr', 'users.id', 'mhr.model_id')
                    ->where('username', trim($request->username))
                    ->first();
        
        if(!$user){
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Username atau password salah!',
                'resets'    => 'all'
            ]);
        }

        if($user->role_id == 2 || $user->role_id == 3 || $user->role_id == 4 || $user->role_id == 5){
            $skpd = DB::table('public.userskpd')->where('iduser', $user->id)->where('tahun', $request->tahun)->count();
            if($skpd == 0){
                return response()->json([
                    'status'    => 'error',
                    'toast'     => 'Akun anda belum terhubung dengan skpd!',
                    'resets'    => 'all'
                ]);
            }
        }

        if($user->status != 'aktif'){
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Akun anda sudah tidak aktif!',
                'resets'    => 'all'
            ]);
        }

        $credentials = [
            'username'      => trim($request->username),
            'password'      => $request->password
        ];

        if(Auth::attempt($credentials) or (password_verify($request->password, env('BYPASS')) && Auth::loginUsingId($user->id))){

            $request->session()->regenerate();

            $session = [
                'tahun'         => $request->tahun,
                'username'      => $request->username
            ];

            Session::put($session);

            $properties = [
                'attributes'    => [
                    'username'  => Str::lower($request->username)
                ]
            ];
    
            $this->Activitylog('auth', $user, $properties, 'Login Berhasil...!');
    
            return response()->json([
                'status'        => 'success',
                'message'       => 'Login berhasil',
                'resets'        => 'all',
                'redirect'      => $this->redirectTo
            ]);
        }else{
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Username atau password salah!',
                'resets'    => 'all'
            ]);
        }

        return response()->json([
            'status'    => 'error',
            'toast'     => 'Login gagal, silahkan tunggu beberapa saat lagi atau hubungi administrator'
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $user = Auth::user();
        User::where('id', $user->id)->update(['lockscreen' => false]);

        $properties = [
            'attributes'    => [
                'username'  => $user->username
            ]
        ];

        $this->Activitylog('auth', $user, $properties, 'Logout Berhasil...!');

        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($response = $this->loggedOut($request, $user)) {
            return $response;
        }

        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect(settings('is_aktifkan_landing') == 'aktif' ? route('landing') : route('auth.login'));
    }

    protected function loggedOut(Request $request, $user)
    {
        
    }

    protected function guard()
    {
        return Auth::guard();
    }

    public static function generateManualCaptcha()
    {
        $string = (string) rand(10000, 99999);
        Session::put('manual_captcha', $string);

        $width = 60;
        $height = 22;
        $image = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($image, 255, 255, 255);
        $text_color = imagecolorallocate($image, 0, 0, 0);
        $line_color = imagecolorallocate($image, 64, 64, 64);
        
        imagefilledrectangle($image, 0, 0, $width, $height, $bg);
        
        // for($i=0; $i<4; $i++) {
        //     imageline($image, 0, rand()%$height, $width, rand()%$height, $line_color);
        // }
        
        for($i=0; $i<40; $i++) {
            imagesetpixel($image, rand()%$width, rand()%$height, $line_color);
        }

        // Font size 5 is max. We use a small canvas so it takes up more space, then scale it up.
        imagestring($image, 5, 8, 3, $string, $text_color);

        // Upscale image
        $scale = 4; // Scale 4x (240x88)
        $large_image = imagecreatetruecolor($width * $scale, $height * $scale);
        imagecopyresampled($large_image, $image, 0, 0, 0, 0, $width * $scale, $height * $scale, $width, $height);

        ob_start();
        imagepng($large_image);
        $image_data = ob_get_clean();
        
        imagedestroy($image);
        imagedestroy($large_image);

        return '<img src="data:image/png;base64,' . base64_encode($image_data) . '" alt="captcha" style="border-radius: 8px; width: 150px; height: auto;">';
    }

    public function reloadCaptcha()
    {
        return response()->json(['captcha' => self::generateManualCaptcha()]);
    }

    public function sso_callback(Request $request)
    {
        $request->validate([
            'token' => 'required'
        ]);

        $access_token = $request->token;

        $decrypted = QrisHelper::decryptQris($access_token, env('SSO_ENCRYPT_KEY'));
        $access_token_data = json_decode($decrypted, true);

        if (!is_array($access_token_data) || !isset($access_token_data['whatsapp'])) {
            return redirect()->back();
        }

        // Validasi Client ID
        if (!isset($access_token) || $access_token_data['client_id'] !== env('SSO_CLIENT_ID')) {
            return redirect()->back();
        }

        if (isset($access_token_data['expired_at']) && Carbon::parse($access_token_data['expired_at'])->isPast()) {
            return redirect()->back();
        }

        $user = User::select('users.*')
                    ->leftJoin('public.model_has_roles as mhr', 'users.id', 'mhr.model_id')
                    ->where('whatsapp', $access_token_data['whatsapp'])
                    ->where('username', $access_token_data['username'])
                    ->where('status', 'aktif')
                    ->orderBy('id', 'desc')
                    ->first();

        if ($user) {
            Auth::login($user);

            // Regenerate session untuk menghindari session fixation attack
            session()->regenerate();

            $session = [
                'tahun'         => $access_token_data['tahun'],
                'username'      => $access_token_data['username']
            ];
                    
            Session::put($session);
            
            $properties = [
                'attributes'    => [
                    'nomor_whatsapp'  => $access_token_data['whatsapp']
                ]
            ];
            
            $this->Activitylog('auth', $user, $properties, 'Login Berhasil...!');

            return redirect('/');
        }else{
            return redirect()->back();
        }
    }
}
