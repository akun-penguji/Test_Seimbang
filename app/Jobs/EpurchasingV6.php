<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class EpurchasingV6 implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }

    public function handle(): void
    {
        $this->_paket($this->id);
    }

    private function _paket($id)
    {
        DB::beginTransaction();
        try {
            $task = DB::table('tools.task_isb')->where('id', $id)->first();

            if (!$task) {
                Log::error("Task dengan ID {$id} tidak ditemukan.");
                return;
            }

            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File ePurchasing tidak ditemukan: {$filePath}");
                return;
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList = json_decode($fileContent, true);

            if (!is_array($dataList)) {
                Log::error("Format data JSON tidak valid: {$filePath}");
                return;
            }

            // Hapus semua data berdasarkan tahun_anggaran (agar lebih aman dan terkontrol)
            DB::table('tarik.epurchasingv6')->where('tahun_anggaran', $task->tahun)->delete();

            // Chunk data agar tidak overload insert
            $chunks = array_chunk($dataList, 100);

            foreach ($chunks as $chunk) {
                $insertData = [];

                foreach ($chunk as $item) {
                    $insertData[] = [
                        'kd_paket'             => $item['order_id'],
                        'tahun_anggaran'       => $item['fiscal_year'],
                        'jenis_instansi'       => $item['jenis_instansi'] ?? null,
                        'nama_instansi'        => $item['nama_instansi'] ?? null,
                        'nama_satker'          => $item['nama_satker'],
                        'kd_klpd'              => $item['kode_klpd'],
                        'kd_satker_str'        => $item['kode_satker'],
                        'kd_rup'               => $item['rup_code'],
                        'rup_nama_pkt'         => $item['rup_name'],
                        'rup_desc'             => $item['rup_desc'] ?? null,
                        'sumber_dana'          => $item['funding_source'],
                        'mak'                  => $item['mak'],
                        'kd_penyedia_ppn'      => $item['kode_penyedia'],
                        'product_id'           => $item['product_id'] ?? null,
                        'rekan_id'             => $item['rekan_id'] ?? null,
                        'jml_jenis_produk'     => $item['count_product'],
                        'jml_produk'           => $item['total_qty'],
                        'ongkir'               => $item['shipping_fee'],
                        'total_harga'          => $item['total'],
                        'tgl_order'            => $item['order_date'],
                        'status_pkt'           => $item['status'],
                        'status_pengiriman'    => $item['shipment_status'],
                        'last_update_ref'      => $item['last_update_ref'] ?? null,
                    ];
                }

                DB::table('tarik.epurchasingv6')->insert($insertData);
            }

            DB::table('tools.task_isb')->where('id', $id)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job EpurchasingV6 (ID: {$id}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();

            DB::table('tools.task_isb')->where('id', $id)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job EpurchasingV6 (ID: {$id}): " . $e->getMessage());
        }
    }
}
