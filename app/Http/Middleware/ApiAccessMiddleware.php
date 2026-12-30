<?php

namespace App\Http\Middleware;

use Closure;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use App\Models\Master\ApiAccess\ApiAccess;
use Symfony\Component\HttpFoundation\Response; // Perbaikan: Gunakan Response dari Symfony

class ApiAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $access_key = $request->header('Access-Key');

        // Validasi jika tidak ada akses key
        if (!$access_key) {
            return ApiResponse::unauthorized("Access Key wajib diisi.");
        }

        $check = ApiAccess::where("access_key", $access_key)->first();

        if (!$check) {
            return ApiResponse::unauthorized("Access Key salah.");
        }

        return $next($request);
    }
}
