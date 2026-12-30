<?php

namespace App\Jobs;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class PaketSirupAnggaran implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $id;

    /**
     * Create a new job instance.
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
        try {
            // Ambil task berdasarkan ID
            $task = DB::table('tools.task_isb')->where('id', $this->id)->first();

            if (!$task) {
                Log::error("Task dengan ID {$this->id} tidak ditemukan.");
                return;
            }

            // Bangun path file
            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File tidak ditemukan: {$filePath}");
                return;
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList = json_decode($fileContent, true);

            if (!is_array($dataList)) {
                Log::error("Format file tidak valid: {$filePath}");
                return;
            }

            $where = json_decode($task->where, true);

            if (!is_array($where)) {
                Log::error("Format 'where' tidak valid pada task ID {$this->id}");
                return;
            }

            // Hapus data lama berdasarkan kondisi where
            DB::table($task->table_exist)->where($where)->delete();

            // Persiapkan data untuk insert
            $insertData = [];
            foreach ($dataList as $value) {
                $insertData[] = [
                    "tipe"                  => $where['tipe'] ?? null,
                    "tahun_anggaran"        => $value['tahun_anggaran'] ?? null,
                    "kd_klpd"               => settings('idkldi') ?? null,  // Pastikan settings('idkldi') valid
                    "kode_satker"           => $value['kd_satker_str'],
                    "koderup"               => $value['kd_rup'] ?? null,
                    "kode_kegiatan"         => $value['kd_kegiatan'] ?? null,
                    "kode_subkegiatan"      => $value['kd_subkegiatan'] ?? null,
                    "pagu"                  => $value['pagu'] ?? 0,
                    "mak"                   => $value['mak'] ?? null,
                    "sumberdana"            => $value['sumber_dana'] ?? null,
                    "status_aktif_rup"      => $value['status_aktif_rup'] ?? null,
                    "status_delete_rup"     => $value['status_delete_rup'] ?? null,
                    "status_umumkan_rup"    => $value['status_umumkan_rup'] ?? null,
                ];
            }

            // Insert batch untuk efisiensi
            if (!empty($insertData)) {
                // Bagi data menjadi beberapa batch untuk mencegah batasan parameter pada SQL
                $batchSize = 100; // Ukuran batch, sesuaikan sesuai kebutuhan
                $chunks = array_chunk($insertData, $batchSize);

                foreach ($chunks as $chunk) {
                    DB::table($task->table_exist)->insert($chunk);
                }

                // Update status setelah data berhasil dimasukkan
                DB::table('tools.task_isb')->where('id', $this->id)->update(['sync_status' => 'selesai', 'last_data_sync' => now()]);
            }

            Log::info("Job PaketSirup (ID: {$this->id}) berhasil diproses.");

        } catch (\Exception $e) {
            DB::table('tools.task_isb')->where('id', $this->id)->update(['sync_status' => 'gagal', 'last_data_sync' => now()]);
            Log::error("Error pada Job PaketSirup (ID: {$this->id}): " . $e->getMessage());
        }
    }
}
