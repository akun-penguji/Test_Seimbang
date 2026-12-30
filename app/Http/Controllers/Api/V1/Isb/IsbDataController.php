<?php

namespace App\Http\Controllers\Api\V1\Isb;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Support\ApiResponse;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\QueryParameter;

/**
 * Integrasi Sistem
 *
 * Kumpulan endpoint yang digunakan untuk keperluan penarikan dan 
 * sinkronisasi data antar sistem (ISB, SPSE, dsb).
 */
#[Group('Integrasi Sistem')]
class IsbDataController extends Controller
{
    /**
     * Ambil Data Integrasi
     *
     * Endpoint ini digunakan untuk mengunduh atau membaca berkas JSON
     * hasil penarikan data ISB berdasarkan tahun dan nama data.
     *
     * @param Request $request
     * @param string $tahun Tahun anggaran (contoh: 2024)
     * @param string $name Nama file JSON (tanpa ekstensi)
     */
    #[QueryParameter('cursor', description: 'Kursor halaman (opsional).')]
    #[QueryParameter('per_page', description: 'Jumlah data per halaman.', type: 'int', example: 10)]
    public function data(Request $request, $tahun, $name)
    {
        try {
            $token = $request->query('token') ?? $request->bearerToken();

            if ($token !== env('ISB2_TOKEN')) {
                return ApiResponse::error(401, 'Unauthorized', 'Token tidak valid.');
            }

            $filePath = "isb/{$tahun}/{$name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                return ApiResponse::notFound('Data tidak ditemukan');
            }

            $data = Storage::disk('integrasi')->get($filePath);
            $jsonData = json_decode($data, true, 512, JSON_THROW_ON_ERROR);

            $perPage = max(1, min((int) $request->query('per_page', 10), 1000));
            $cursorString = $request->query('cursor');
            
            $offset = 0;
            if ($cursorString) {
                $decoded = base64_decode($cursorString);
                if (str_starts_with($decoded, 'offset_')) {
                    $offset = (int) str_replace('offset_', '', $decoded);
                }
            }

            // Slice array
            $items = array_slice($jsonData, $offset, $perPage + 1);
            $hasMore = count($items) > $perPage;
            if ($hasMore) {
                array_pop($items);
            }

            $nextCursor = $hasMore ? base64_encode('offset_' . ($offset + $perPage)) : "";
            $prevCursor = $offset > 0 ? base64_encode('offset_' . max(0, $offset - $perPage)) : "";

            return ApiResponse::success([
                'items' => $items,
                'next_cursor' => $nextCursor,
                'prev_cursor' => $prevCursor,
                'per_page' => $perPage,
            ], "Data berhasil ditemukan.", 200, count($jsonData));
            
        } catch (\Exception $e) {
            return ApiResponse::serverError("Terjadi kesalahan server: " . $e->getMessage());
        }
    }
}
