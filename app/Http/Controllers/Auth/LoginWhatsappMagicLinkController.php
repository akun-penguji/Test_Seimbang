<?php

namespace App\Http\Controllers\Auth;

use Exception;
use App\Models\User;
use GuzzleHttp\Client;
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

class LoginWhatsappMagicLinkController extends Controller
{
    use ThrottlesLogins;

    private $passwordlessLoginService;
    private $urlGenerator;

    private $user;
    private $route_name;
    private $route_expires;
    private $redirect_url;


    public function __construct(PasswordlessLoginService $passwordlessLoginService, UrlGenerator $urlGenerator)
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
        
        $this->passwordlessLoginService = $passwordlessLoginService;
        $this->urlGenerator = $urlGenerator;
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
        return view('auth.login_whatsapp_magic_link', compact('tahun', 'background'));
    }

    public function whatsapp_magic_link(Request $request)
    {
        $request->validate([
            'tahun'          => 'required|numeric',
            'nomor_whatsapp' => 'required|string',
            'captcha'        => 'required|string',
        ]);
    
        if (Str::lower($request->captcha) !== Str::lower(Session::get('manual_captcha'))) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'Captcha tidak valid!',
                'resets'    => 'captcha'
            ]);
        }
    
        try {
            DB::beginTransaction();
    
            $this->user = User::where('whatsapp', $request->nomor_whatsapp)->first();

            if(!$this->user){
                return response()->json([
                    'status'    => 'error',
                    'message'   => 'Nomor whatsapp anda tidak terdaftar!',
                ]);
            }

            $this->route_expires = now()->addMinutes($this->user->login_route_expires_in ?? (int)env('LPL_LOGIN_ROUTE_EXPIRES', 5));
            $this->route_name = 'auth.login.magic-link';
    
            $url = URL::temporarySignedRoute(
                $this->route_name,
                $this->route_expires,
                [
                    'uid'         => QrisHelper::encryptQris($this->user->getAuthIdentifier()),
                    'redirect_to' => $this->redirect_url,
                    'user_type'   => User::toSlug(get_class($this->user)),
                    'tahun'       => $request->tahun
                ]
            );
    
            $magicLink = MagicLink::create([
                'url'       => $url,
                'logged_at' => now(),
                'expires'   => now()->addMinutes($this->user->login_route_expires_in ?? (int)env('LPL_LOGIN_ROUTE_EXPIRES', 5))
            ]);
    
            $magicLinkUrl = route('auth.login.magic-link-redirect', $magicLink->id);
    
            DB::commit();
    
            $konten = "*Login Magic Link — " . config('app.name') . "*\n"
                    . "Halo {$this->user->nama},\n\n"
                    . "Silakan klik tautan berikut untuk memverifikasi secara otomatis:\n"
                    . "{$magicLinkUrl}\n\n"
                    . "_Demi keamanan, mohon tidak membagikan tautan ini kepada siapapun._";

            $this->sendWhatsappMessage($request->nomor_whatsapp, $konten);
    
            return response()->json([
                'status'        => 'success',
                'message'       => 'Tautan berhasil dikirim ke whatsapp anda.',
                'resets'        => 'all'
            ]);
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
    
    public function login(Request $request)
    {
        if (env('APP_ENV') == 'production' && $request->getScheme() === 'http') {
            $url = Str::replaceFirst('http://', 'https://', $request->fullUrl());
            $request->server->set('QUERY_STRING', parse_url($url, PHP_URL_QUERY));
        }
        
        if (!$this->urlGenerator->hasCorrectSignature($request) ||
            ($this->urlGenerator->signatureHasNotExpired($request) && !$this->passwordlessLoginService->requestIsNew())) {
            throw new InvalidSignatureException();
        } else if (!$this->urlGenerator->signatureHasNotExpired($request)) {
            throw new ExpiredSignatureException();
        }

        $this->passwordlessLoginService->cacheRequest($request);

        $user = $this->passwordlessLoginService->user;

        $guard = $user->guard_name ?? env('LPL_USER_GUARD', 'web');

        $rememberLogin = $user->should_remember_login ?? env('LPL_REMEMBER_LOGIN', false);

        $redirectUrl = $user->redirect_url ?? ($request->redirect_to ?: env('LPL_REDIRECT_ON_LOGIN', '/'));

        if (method_exists(Auth::guard($guard), 'login')) {
            Auth::guard($guard)->login($user, $rememberLogin);
            $session = [
                'tahun'         => $request->tahun,
                'username'      => Str::trim($user->username)
            ];
            
            Session::put($session);

            abort_unless($user == Auth::guard($guard)->user(), 401);
        }

        return $user->guard_name ? $user->onPasswordlessLoginSuccess($request) : redirect($redirectUrl);
    }

    public function whatsapp_magic_link_redirect(Request $request, $uuid)
    {
        $data = MagicLink::findOrFail($uuid);

        return redirect($data->url);
    }
}
