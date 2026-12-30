<?php

namespace App\Jobs;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;

class PerbaruiTahapanJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tahun;
    public $kodePemda;
    public $sedotApiKey;
    public $sedotUrl;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($tahun, $kodePemda, $sedotApiKey, $sedotUrl)
    {
        $this->tahun = $tahun;
        $this->kodePemda = $kodePemda;
        $this->sedotApiKey = $sedotApiKey;
        $this->sedotUrl = $sedotUrl;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $response = Http::withHeaders([
                'X-API-KEY'         => $this->sedotApiKey,
                'Content-Type'      => 'application/json'
            ])->withoutVerifying()->post($this->sedotUrl . "/api/v1/realkeu_history", [
                'tahun'             => $this->tahun,
                'kodepemda'         => $this->kodePemda
            ]);

            if (!$response->successful()) {
                Log::error("Gagal mengambil data dari API Simda", [
                    'status' => $response->status(),
                    'body'   => $response->body()
                ]);
                return;
            }

            $data = $response->json();

            if (!isset($data['data']) || !is_array($data['data'])) {
                Log::warning("Format data tidak sesuai", ['response' => $data]);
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

            // === Tambahan: panggil dthrth:pull setelah commit ===
            try {
                $exitCode = Artisan::call('dthrth:pull');
                $output   = trim(Artisan::output());

                Log::info('Berhasil menjalankan dthrth:pull setelah perbarui_tahapan', [
                    'exitCode' => $exitCode,
                    'output'   => $output,
                ]);

            } catch (\Throwable $t) {
                Log::error('Gagal menjalankan dthrth:pull setelah perbarui_tahapan', [
                    'error'  => $t->getMessage(),
                    'trace'  => $t->getTraceAsString(),
                ]);
            }

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Terjadi kesalahan saat memperbarui tahapan", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
