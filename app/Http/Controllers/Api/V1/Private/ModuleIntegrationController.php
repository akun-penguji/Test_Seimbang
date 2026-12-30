<?php

namespace App\Http\Controllers\Api\V1\Private;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Helpers\QrisHelper;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;

class ModuleIntegrationController extends Controller
{

    /**
     * Modul Integrasi SSO Whatsapp 
     */
    public function index(Request $request)
    {
        try {
            $request->validate([
                'access_token'  => 'required',
                'client_id'     => 'required'
            ]);

            $access_token = $request->access_token;
            $client_id = $request->client_id;

            // Validasi Client ID
            if (!isset($client_id) || $client_id !== env('SSO_CLIENT_ID')) {
                return ApiResponse::unauthorized("Client ID tidak valid.");
            }

            // Dekripsi Token
            $decrypted = QrisHelper::decryptQris($access_token, env('SSO_ENCRYPT_KEY'));
            $access_token_data = json_decode($decrypted, true);

            // Pastikan hasil dekripsi valid
            if (!is_array($access_token_data) || !isset($access_token_data['whatsapp'])) {
                return ApiResponse::error(400, 'Invalid Token', 'Token tidak valid atau telah rusak.');
            }

            // Base query tanpa select
            $baseQuery = DB::table('public.users as u')
                ->leftJoin('public.model_has_roles as mhr', 'u.id', '=', 'mhr.model_id')
                ->leftJoin('public.roles as r', 'r.id', '=', 'mhr.role_id')
                ->leftJoin('public.userskpd as u2', 'u.id', '=', 'u2.iduser')
                ->leftJoin('master.skpd as s', function ($join) {
                    $join->on('s.tahun', '=', 'u2.tahun')
                        ->on('s.kodeskpd', '=', 'u2.kodeskpd');
                })
                ->where('u.whatsapp', $access_token_data['whatsapp'])
                ->where('u.status', 'aktif')
                ->whereNot('r.skpd', 'all')
                ->whereNot(function ($query) {
                    $query->whereIn('r.skpd', ['one', 'arranged'])
                        ->whereNull('s.kodeskpd');
                })
                ->groupBy(
                    'u.username',
                    'u.nama',
                    'u.whatsapp',
                    'r.uraian',
                    'u2.tahun',
                );

            // Hitung total data
            $totalRecords = DB::table(DB::raw("({$baseQuery->toSql()}) as sub"))
                ->mergeBindings($baseQuery)
                ->count();

            $perPage = max(1, min((int) $request->query('per_page', 10), 1000));

            // Eksekusi query dengan cursor pagination
            $data = $baseQuery->select(
                    'u.username',
                    'u.nama',
                    'u.whatsapp',
                    'r.uraian as role',
                    'u2.tahun',
                    DB::raw('JSONB_AGG(DISTINCT s.kodeskpd) AS kodeskpd'),
                    DB::raw('JSONB_AGG(DISTINCT s.uraiskpd) AS uraiskpd')
                )
                ->orderBy('u2.tahun')
                ->orderBy('u.nama')
                ->orderBy('u.username')
                ->cursorPaginate($perPage);

            // Jika tidak ada data ditemukan
            if ($data->isEmpty()) {
                return ApiResponse::notFound("Akun tidak ditemukan.");
            }

            // Tambahkan callback ke setiap item
            $data->getCollection()->transform(function ($item) use (&$client_id) {
                $params = [
                    'whatsapp'  => $item->whatsapp,
                    'username'  => $item->username,
                    'tahun'     => $item->tahun,
                    "client_id" => $client_id,
                    "expired_at"=> Carbon::now()->addMinutes(15)->timestamp
                ];

                $item->callback = route('auth.integrated.sso-callback', [
                    "token"         => QrisHelper::encryptQris(json_encode($params), env('SSO_ENCRYPT_KEY'))
                ]);
                return $item;
            });

            return ApiResponse::success([
                'items' => $data->items(),
                'next_cursor' => $data->nextCursor()?->encode() ?? "",
                'prev_cursor' => $data->previousCursor()?->encode() ?? "",
                'per_page' => $data->perPage(),
            ], "Data berhasil ditemukan.", 200, $totalRecords);
        } catch (\Exception $e) {
            return ApiResponse::serverError('Terjadi kesalahan pada server: ' . $e->getMessage());
        }
    }
}
