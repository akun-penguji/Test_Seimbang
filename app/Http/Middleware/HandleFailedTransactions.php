<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class HandleFailedTransactions
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            return $next($request);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '25P02') {
                DB::rollBack(); // Rollback jika transaksi gagal
            }
            throw $e;
        }
    }
}
