<?php

namespace App\Http\Middleware;

use Closure;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenPrivateMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiToken = $request->api_key;

        if (!$apiToken || $apiToken !== env('API_PRIVATE_KEY')) {
            return ApiResponse::unauthorized('Akses ditolak. Token yang Anda gunakan tidak valid atau telah kedaluwarsa.');
        }

        return $next($request);
    }
}
