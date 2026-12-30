<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictedDocsAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        // Izinkan akses di lingkungan lokal
        // if (app()->environment('local')) {
        //     return $next($request);
        // }
        
        // Jika sudah ada cookie 'docs_access' berarti pengguna telah terotentikasi
        if ($request->cookie('docs_access') === 'true') {
            return $next($request);
        }

        $staticUsername = env('staticUsernameApiDocs', 'api');
        $staticPassword = env('staticPasswordApiDocs', 's1mpok_ap1');

        // Cek kredensial login menggunakan HTTP Basic Authentication
        if ($request->getUser() === $staticUsername && $request->getPassword() === $staticPassword) {
            $response = $next($request);
            // Set cookie 'docs_access' dengan lifetime 2 jam (120 menit)
            return $response->cookie('docs_access', 'true', 120);
        }

        // Menampilkan popup login jika autentikasi gagal
        return response('Unauthorized', 401, [
            'WWW-Authenticate' => 'Basic realm="Restricted Area"',
        ]);
    }
}
