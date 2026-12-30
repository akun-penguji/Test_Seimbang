<?php

namespace App\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ServiceRealisasiDthrth implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $id;

    /**
     * Create a new job instance.
     *
     * @param  int  $id  The ID of the task in tools.task_dthrth
     */
    public function __construct(int $id)
    {
        $this->id = $id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        DB::beginTransaction();

        try {
            // 1) Ambil record task
            $task = DB::table('tools.task_dthrth')
                ->where('id', $this->id)
                ->first();

            if (! $task) {
                Log::error("Task dengan ID {$this->id} tidak ditemukan.");
                return;
            }

            // 2) Build path file dan cek eksistensi
            $filePath = "sedot/{$task->tahun}/{$task->id_history}_jurnal/realkeujurnalrincian.json";

            if (! Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File tidak ditemukan: {$filePath}");
                return;
            }

            // 3) Baca dan decode JSON
            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList    = json_decode($fileContent, true, 512, JSON_THROW_ON_ERROR);

            // 5) Siapkan array data untuk insert
            $insertData = [];
            foreach ($dataList as $data) {
                $insertData[] = [
                    'tahun'               => $data['tahun'],
                    'jumlah'              => $data['jumlah'],
                    'manual'              => $data['manual'],
                    'nobukti'             => $data['nobukti'],
                    'tanggal'             => $data['tanggal'],
                    'kodeakun'            => $data['kodeakun'],
                    'kodeskpd'            => $data['kodeskpd'],
                    'jenissp2d_text'      => $data['jenissp2d'],
                    'kodejenis'           => $data['kodejenis'],
                    'kodeobjek'           => $data['kodeobjek'],
                    'kodebidang'          => $data['kodebidang'],
                    'kodeprogram'         => $data['kodeprogram'],
                    'kodekegiatan'        => $data['kodekegiatan'],
                    'kodekelompok'        => $data['kodekelompok'],
                    'deskripsisp2d'       => $data['deskripsisp2d'],
                    'kodepekerjaan'       => $data['kodepekerjaan'],
                    'kodesubkegiatan'     => $data['kodesubkegiatan'],
                    'koderincianobjek'    => $data['koderincianobjek'],
                    'kodesubrincianobjek' => $data['kodesubrincianobjek'],
                    'tipe'                => 'SP2D',
                    'sumber'              => 'DTH/RTH SIPD RI'
                ];
            }

            // 6) Insert batch per 1.000 baris untuk hindari limit parameter PDO
            if (! empty($insertData)) {
                $batchSize = 1000;
                foreach (array_chunk($insertData, $batchSize) as $batch) {
                    DB::table('transaksi.jurnalrincian')->insert($batch);
                }
            }

            // 7) Tandai task selesai
            DB::table('tools.task_dthrth')
                ->where('id', $this->id)
                ->update([
                    'sync_status'    => 'selesai',
                    'last_data_sync' => now(),
                ]);

            DB::commit();
            Log::info("Job Service Realisasi (ID: {$this->id}) berhasil diproses.");
        } catch (\Throwable $e) {
            DB::rollBack();

            // Update status gagal
            DB::table('tools.task_dthrth')
                ->where('id', $this->id)
                ->update([
                    'sync_status'    => 'gagal',
                    'last_data_sync' => now(),
                ]);

            Log::error(
                "Error pada Job Service Realisasi (ID: {$this->id}): " .
                $e->getMessage()
            );
        }
    }
}
