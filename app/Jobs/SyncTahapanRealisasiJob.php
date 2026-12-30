<?php

namespace App\Jobs;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncTahapanRealisasiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $tahun;
    protected $kodepemda;

    public function __construct($tahun, $kodepemda)
    {
        $this->tahun = $tahun;
        $this->kodepemda = $kodepemda;
    }

    public function handle(): void
    {
        try {
            $response = Http::withHeaders([
                'X-API-KEY'         => env('SERVICES_SEDOT_API_KEY'),
                'Content-Type'      => 'application/json'
            ])->withoutVerifying()->post(env('SERVICES_SEDOT_URL') . "/api/v1/realkeu_history", [
                'tahun'             => $this->tahun,
                'kodepemda'         => $this->kodepemda
            ]);

            if (!$response->successful()) {
                Log::error("Gagal mengambil data dari API Simda (Realisasi)", [
                    'status' => $response->status(),
                    'body'   => $response->body()
                ]);
                return;
            }

            $data = $response->json();

            if (!isset($data['data']) || !is_array($data['data'])) {
                Log::warning("Format data tidak sesuai (Realisasi)", ['response' => $data]);
                return;
            }

            DB::beginTransaction();
            foreach ($data['data'] as $value) {
                if($value['status'] == 'success'){
                    $insert = [
                        "tahun"             => $value['tahun'] ?? null,
                        "id_history"        => $value['id_history'] ?? null,
                        "versi"             => $value['versi'] ?? null,
                        "kodepemda"         => $value['kodepemda'] ?? null,
                        "uraipemda"         => $value['uraipemda'] ?? null,
                        "jenis_kode"        => $value['jenis_kode'] ?? null,
                        "total_realisasi"   => $value['total_realisasi'] ?? null
                    ];
    
                    DB::table('tools.task_dthrth')->upsert(
                        $insert,
                        ['tahun', 'id_history'], // Kolom unik
                        ['versi', 'tahapan', 'jenis_kode', 'total_realisasi']
                    );
                }
            }
            DB::commit();

            Log::info("Berhasil sinkronisasi tahapan realisasi DTH/RTH via Queue.");
        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Terjadi kesalahan saat memperbarui tahapan realisasi", [
                'error' => $e->getMessage()
            ]);
        }
    }
}
