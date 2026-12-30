<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class LockscreenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('auth.login');
        }
        
        if (Auth::user()->lockscreen == true) {
            $background = Cache::remember('background_login', 15, function () {
                $path = 'images/background_login/background_login.png';
                $defaultPath = 'images/default_background_login.png';
            
                $disk = Storage::disk('minio_utility');
                $publicDisk = Storage::disk('public');
            
                $imageData = $disk->exists($path) ? $disk->get($path) : $publicDisk->get($defaultPath);
            
                return 'data:image/jpeg;base64,' . base64_encode($imageData);
            });
            return response()->view('utility.pengaturan.lockscreen', compact('background'));
        }

        return $next($request);
    }
}
