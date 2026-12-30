<?php

namespace App\Http\Controllers\Api\V1\Service;


use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Models\Master\ApiRegistry\ApiRegistry;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use OpenApi\Attributes as OA;
use Dedoc\Scramble\Attributes\QueryParameter;

class ServiceModuleController extends Controller
{
    /**
     * Daftar Module
     * 
     * Endpoint ini digunakan untuk mendapatkan daftar seluruh module yang tersedia di sistem.
     */
    #[QueryParameter('cursor', description: 'Kursor halaman (opsional).')]
    #[QueryParameter('per_page', description: 'Jumlah data per halaman.', type: 'int', example: 10)]
    public function getModuleList(Request $request)
    {
        try {
            $perPage = max(1, min((int) $request->query('per_page', 10), 1000));
            
            $query = ApiRegistry::select('id', 'module_name', 'module_initial', 'module_description')
                ->orderBy('id');
                
            $totalRecords = $query->count();
            
            $data = $query->cursorPaginate($perPage);

            // Enkripsi ID menggunakan AES murni yang diperpendek (menghasilkan string ~22 karakter)
            // tanpa payload JSON MAC & IV yang membuat bawaan Laravel terlalu panjang.
            $items = $data->getCollection()->map(function ($item) {
                $array = $item->toArray();
                
                $key = hash('sha256', env('APP_KEY'), true);
                $iv = str_repeat("\0", 16);
                $encrypted = openssl_encrypt((string)$item->id, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);
                $array['id'] = rtrim(strtr(base64_encode($encrypted), '+/', '-_'), '=');
                
                return $array;
            });

            return ApiResponse::success([
                'items' => $items,
                'next_cursor' => $data->nextCursor()?->encode() ?? "",
                'prev_cursor' => $data->previousCursor()?->encode() ?? "",
                'per_page' => $data->perPage(),
            ], "Daftar module berhasil diambil.", 200, $totalRecords);
            
        } catch (\Exception $e) {
            return ApiResponse::serverError("Terjadi kesalahan server: " . $e->getMessage());
        }
    }

    /**
     * Service
     * 
     * Endpoint ini digunakan untuk mengambil data dari modul tertentu.
     */
    #[QueryParameter('module', description: 'Initial/nama modul yang terdaftar.', example: 'isb')]
    #[QueryParameter('tahun', description: 'Tahun anggaran berjalan.', example: 2026)]
    #[QueryParameter('cursor', description: 'Kursor halaman (opsional).')]
    #[QueryParameter('per_page', description: 'Jumlah data per halaman.', type: 'int', example: 10)]
    public function service(Request $request)
    {
        try {
            $request->validate([
                'module'    => 'required',
                'tahun'     => 'required|int|digits:4'
            ]);

            $apiModule = ApiRegistry::where('module_initial', $request->module)->firstOrFail();

            $validations = json_decode($apiModule->validations, true) ?? [];
            if (!empty($validations)) {
                $request->validate($validations);
            }

            $tahun = $request->input('tahun');

            $path = str_replace('{tahun}', $tahun, $apiModule->path) . '/' . $apiModule->module_initial . '.json';

            if (!Storage::disk($apiModule->disk)->exists($path)) {
                return ApiResponse::notFound("Data tidak ditemukan untuk module: {$request->module}.");
            }

            $data = Storage::disk($apiModule->disk)->get($path);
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

            // Pastikan jsonData adalah array numerik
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

        } catch (ModelNotFoundException $e) {
            return ApiResponse::notFound("Module '{$request->module}' tidak ditemukan.");
        } catch (ValidationException $e) {
            return ApiResponse::validationError($e->errors());
        } catch (JsonException $e) {
            return ApiResponse::serverError("Terjadi kesalahan dalam membaca data JSON.");
        } catch (\Exception $e) {
            return ApiResponse::serverError("Terjadi kesalahan server: " . $e->getMessage());
        }
    }
}
