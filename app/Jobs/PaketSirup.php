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

class PaketSirup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }

    public function handle(): void
    {
        try {
            $task = DB::table('tools.task_isb')->where('id', $this->id)->first();

            if (!$task) {
                Log::error("Task dengan ID {$this->id} tidak ditemukan.");
                return;
            }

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

            DB::table($task->table_exist)->where($where)->delete();

            $insertData = [];

            foreach ($dataList as $value) {
                $commonData = [
                    "tipe"                  => $where['tipe'],
                    "tahun_anggaran"        => $value['tahun_anggaran'],
                    "kd_klpd"               => $value['kd_klpd'],
                    "id_rup"                => $value['kd_rup'],
                    "nama_paket"            => $value['nama_paket'],
                    "jumlah_pagu"           => $value['pagu'],
                    "nama_satker"           => $value['nama_satker'],
                    "kode_satker"           => $value['kd_satker_str'],
                    "volume"                => $value['volume_pekerjaan'],
                    "status_umumkan"        => $value['status_umumkan_rup'],
                    "ppk"                   => $value['nama_ppk'],
                    "nip_ppk"               => $value['nip_ppk'],
                    "username"              => $value['username_ppk'],
                    "tanggal_pengumuman"    => $value['tgl_pengumuman_paket'],
                    "status_delete_paket"   => $value['status_delete_rup'],
                    "status_aktif_paket"    => $value['status_aktif_rup'],
                    'tgl_update'            => now()
                ];

                if ($where['tipe'] == 'penyedia') {
                    $insertData[] = array_merge($commonData, [
                        "metode_pengadaan"        => explode(";", $value['metode_pengadaan'])[0],
                        "id_metode_pengadaan"     => explode(";", $value['kd_metode_pengadaan'])[0],
                        "jenis_pengadaan"         => explode(";", $value['jenis_pengadaan'])[0],
                        "id_jenis_pengadaan"      => explode(";", $value['kd_jenis_pengadaan'])[0],
                        "spesifikasi"             => $value['spesifikasi_pekerjaan'],
                        "keterangan"              => $value['urarian_pekerjaan'],
                        "tanggal_awal_kebutuhan"  => $value['tgl_awal_pemanfaatan'],
                        "tanggal_akhir_kebutuhan" => $value['tgl_akhir_pemanfaatan'],
                        "tanggal_awal_pemilihan"  => $value['tgl_awal_pemilihan'],
                        "tanggal_akhir_pemilihan" => $value['tgl_akhir_pemilihan'],
                        "tanggal_awal_pekerjaan"  => $value['tgl_awal_kontrak'],
                        "tanggal_akhir_pekerjaan" => $value['tgl_akhir_kontrak'],
                        "status_pradipta"         => $value['status_pradipa'],
                        "status_pdn"              => $value['status_pdn'],
                        "status_ukm"              => $value['status_ukm']
                    ]);
                } elseif ($where['tipe'] == 'swakelola') {
                    $insertData[] = array_merge($commonData, [
                        "keterangan"                => $value['uraian_pekerjaan'],
                        "tipe_swakelola"            => $value['tipe_swakelola'],
                        "tanggal_awal_pekerjaan"    => $value['tgl_awal_pelaksanaan_kontrak'],
                        "tanggal_akhir_pekerjaan"   => $value['tgl_akhir_pelaksanaan_kontrak']
                    ]);
                }
            }

            if (!empty($insertData)) {
                $batchSize = 100;
                $chunks = array_chunk($insertData, $batchSize);
                
                $constraintColumns = ['tipe', 'id_rup', 'kd_klpd'];
                
                // Get table columns once for performance
                $tableColumns = DB::getSchemaBuilder()
                    ->getColumnListing($task->table_exist);
                
                $excludeColumns = array_intersect($constraintColumns, $tableColumns);
                
                foreach ($chunks as $chunk) {
                    // Get columns to update (all table columns except constraints)
                    $updateColumns = array_diff($tableColumns, $excludeColumns);
                    
                    // Filter only columns that exist in the data
                    $dataColumns = array_keys($chunk[0]);
                    $finalUpdateColumns = array_intersect($updateColumns, $dataColumns);
                    
                    DB::table($task->table_exist)
                        ->upsert(
                            $chunk,
                            $constraintColumns,
                            array_values($finalUpdateColumns)
                        );
                }
                
                DB::table('tools.task_isb')
                    ->where('id', $this->id)
                    ->update(['sync_status' => 'selesai', 'last_data_sync' => now()]);
            }

            Log::info("Job PaketSirup (ID: {$this->id}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::table('tools.task_isb')->where('id', $this->id)->update(['sync_status' => 'gagal', 'last_data_sync' => now()]);
            Log::error("Error pada Job PaketSirup (ID: {$this->id}): " . $e->getMessage());
        }
    }
}
