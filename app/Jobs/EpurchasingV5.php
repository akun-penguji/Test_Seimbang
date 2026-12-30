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

class EpurchasingV5 implements ShouldQueue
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
        $this->_satker('Ecat-InstansiSatker');
        $this->_distributor('Ecat-PenyediaDistributorDetail');
        $this->_penyedia('Ecat-PenyediaDetail');
        $this->_komoditas('Ecat-KomoditasDetail');
        $this->_produk('Ecat-ProdukDetail');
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
            DB::table('tarik.epurchasingv5')->where('tahun_anggaran', $task->tahun)->delete();

            // Chunk data agar tidak overload insert
            $chunks = array_chunk($dataList, 1000);

            foreach ($chunks as $chunk) {
                $insertData = [];

                foreach ($chunk as $item) {
                    $insertData[] = [
                        'tahun_anggaran'             => (int) $item['tahun_anggaran'],
                        'kd_klpd'                    => $item['kd_klpd'],
                        'satker_id'                  => $item['satker_id'],
                        'nama_satker'                => $item['nama_satker'],
                        'alamat_satker'              => $item['alamat_satker'],
                        'npwp_satker'                => $item['npwp_satker'],
                        'kd_paket'                   => $item['kd_paket'],
                        'no_paket'                   => $item['no_paket'],
                        'nama_paket'                 => $item['nama_paket'],
                        'kd_rup'                     => $item['kd_rup'],
                        'nama_sumber_dana'           => $item['nama_sumber_dana'],
                        'kode_anggaran'              => $item['kode_anggaran'],
                        'kd_komoditas'               => $item['kd_komoditas'],
                        'kd_produk'                  => $item['kd_produk'],
                        'kd_penyedia'                => $item['kd_penyedia'],
                        'kd_penyedia_distributor'    => $item['kd_penyedia_distributor'],
                        'jml_jenis_produk'           => $item['jml_jenis_produk'],
                        'kuantitas'                  => $item['kuantitas'],
                        'harga_satuan'               => $item['harga_satuan'],
                        'ongkos_kirim'               => $item['ongkos_kirim'],
                        'total_harga'                => $item['total_harga'],
                        'kd_user_pokja'              => $item['kd_user_pokja'],
                        'no_telp_user_pokja'         => $item['no_telp_user_pokja'],
                        'email_user_pokja'           => $item['email_user_pokja'],
                        'kd_user_ppk'                => $item['kd_user_ppk'],
                        'ppk_nip'                    => $item['ppk_nip'],
                        'jabatan_ppk'                => $item['jabatan_ppk'],
                        'tanggal_buat_paket'         => $item['tanggal_buat_paket'],
                        'tanggal_edit_paket'         => $item['tanggal_edit_paket'],
                        'deskripsi'                  => $item['deskripsi'],
                        'status_paket'               => $item['status_paket'],
                        'paket_status_str'           => $item['paket_status_str'],
                        'catatan_produk'             => $item['catatan_produk'],
                        'kd_provinsi_wilayah_harga'  => $item['kd_provinsi_wilayah_harga'],
                        'kd_kabupaten_wilayah_harga' => $item['kd_kabupaten_wilayah_harga'],
                    ];
                }

                DB::table('tarik.epurchasingv5')->insert($insertData);
            }

            DB::table('tools.task_isb')->where('id', $id)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job EpurchasingV5 (ID: {$id}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();

            DB::table('tools.task_isb')->where('id', $id)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job EpurchasingV5 (ID: {$id}): " . $e->getMessage());
        }
    }

    private function _satker($name)
    {
        DB::beginTransaction();
        try {
            $task = DB::table('tools.task_isb')->where('name', $name)->first();

            if (!$task) {
                Log::error("Task dengan name {$name} tidak ditemukan.");
                return;
            }

            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File ePurchasing Satker tidak ditemukan: {$filePath}");
                return;
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList = json_decode($fileContent, true);

            if (!is_array($dataList)) {
                Log::error("Format data JSON tidak valid untuk Satker: {$filePath}");
                return;
            }

            $chunks = array_chunk($dataList, 1000);
            foreach ($chunks as $chunk) {
                $insertData = [];

                foreach ($chunk as $item) {
                    $insertData[] = [
                        'kd_klpd'       => $item['kd_klpd'] ?? null,
                        'nama_klpd'     => $item['nama_klpd'] ?? null,
                        'jenis_klpd'    => $item['jenis_klpd'] ?? null,
                        'kd_satker'     => $item['kd_satker'],
                        'kd_satker_str' => $item['kd_satker_str'] ?? null,
                        'nama_satker'   => $item['nama_satker'] ?? null,
                    ];
                }

                DB::table('tarik.epurchasingv5_satker')->upsert(
                    $insertData,
                    ['kd_satker'], // unique key
                    [ // fields to update if exists
                        'kd_klpd',
                        'nama_klpd',
                        'jenis_klpd',
                        'kd_satker_str',
                        'nama_satker'
                    ]
                );
            }

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job EpurchasingV5 Satker (name: {$name}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job EpurchasingV5 Satker (name: {$name}): " . $e->getMessage());
        }
    }

    private function _distributor($name)
    {
        DB::beginTransaction();
        try {
            $task = DB::table('tools.task_isb')->where('name', $name)->first();

            if (!$task) {
                Log::error("Task dengan name {$name} tidak ditemukan.");
                return;
            }

            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File ePurchasing Distributor tidak ditemukan: {$filePath}");
                return;
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList = json_decode($fileContent, true);

            if (!is_array($dataList)) {
                Log::error("Format data JSON tidak valid untuk Distributor: {$filePath}");
                return;
            }

            $chunks = array_chunk($dataList, 1000);
            foreach ($chunks as $chunk) {
                $insertData = [];

                foreach ($chunk as $item) {
                    $insertData[] = [
                        'kd_penyedia_distributor' => $item['kd_penyedia_distributor'],
                        'nama_distributor'        => $item['nama_distributor'] ?? null,
                        'alamat_distributor'      => $item['alamat_distributor'] ?? null,
                        'email_distributor'       => $item['email_distributor'] ?? null,
                        'no_telp_distributor'     => $item['no_telp_distributor'] ?? null,
                        'npwp_distributor'        => $item['npwp_distributor'] ?? null,
                    ];
                }

                DB::table('tarik.epurchasingv5_distributor')->upsert(
                    $insertData,
                    ['kd_penyedia_distributor'],
                    [
                        'nama_distributor',
                        'alamat_distributor',
                        'email_distributor',
                        'no_telp_distributor',
                        'npwp_distributor'
                    ]
                );
            }

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job EpurchasingV5 Distributor (name: {$name}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job EpurchasingV5 Distributor (name: {$name}): " . $e->getMessage());
        }
    }

    private function _penyedia($name)
    {
        DB::beginTransaction();
        try {
            $task = DB::table('tools.task_isb')->where('name', $name)->first();

            if (!$task) {
                Log::error("Task dengan name {$name} tidak ditemukan.");
                return;
            }

            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File ePurchasing Penyedia tidak ditemukan: {$filePath}");
                return;
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList = json_decode($fileContent, true);

            if (!is_array($dataList)) {
                Log::error("Format data JSON tidak valid untuk Penyedia: {$filePath}");
                return;
            }

            $chunks = array_chunk($dataList, 1000);
            foreach ($chunks as $chunk) {
                $insertData = [];

                foreach ($chunk as $item) {
                    $insertData[] = [
                        'kd_penyedia'          => $item['kd_penyedia'],
                        'nama_penyedia'        => $item['nama_penyedia'] ?? null,
                        'kode_penyedia_sikap'  => $item['kode_penyedia_sikap'] ?? null,
                        'penyedia_ukm'         => $item['penyedia_ukm'] ?? null,
                        'alamat_penyedia'      => $item['alamat_penyedia'] ?? null,
                        'email_penyedia'       => $item['email_penyedia'] ?? null,
                        'no_telp_penyedia'     => $item['no_telp_penyedia'] ?? null,
                        'npwp_penyedia'        => $item['npwp_penyedia'] ?? null,
                        'npwp_16'              => $item['npwp_16'] ?? null,
                        'kbli2020_penyedia'    => $item['kbli2020_penyedia'] ?? null,
                    ];
                }

                DB::table('tarik.epurchasingv5_penyedia')->upsert(
                    $insertData,
                    ['kd_penyedia'],
                    [
                        'nama_penyedia',
                        'kode_penyedia_sikap',
                        'penyedia_ukm',
                        'alamat_penyedia',
                        'email_penyedia',
                        'no_telp_penyedia',
                        'npwp_penyedia',
                        'npwp_16',
                        'kbli2020_penyedia'
                    ]
                );
            }

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job EpurchasingV5 Penyedia (name: {$name}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job EpurchasingV5 Penyedia (name: {$name}): " . $e->getMessage());
        }
    }

    private function _komoditas($name)
    {
        DB::beginTransaction();
        try {
            $task = DB::table('tools.task_isb')->where('name', $name)->first();

            if (!$task) {
                Log::error("Task dengan name {$name} tidak ditemukan.");
                return;
            }

            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File ePurchasing Komoditas tidak ditemukan: {$filePath}");
                return;
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList = json_decode($fileContent, true);

            if (!is_array($dataList)) {
                Log::error("Format data JSON tidak valid untuk Komoditas: {$filePath}");
                return;
            }

            // Jika array berupa array dalam array (seperti [[{...}], [{...}]]), flatten dulu
            if (isset($dataList[0]) && is_array($dataList[0]) && array_is_list($dataList[0])) {
                $dataList = array_merge(...$dataList);
            }

            $chunks = array_chunk($dataList, 1000);
            foreach ($chunks as $chunk) {
                $insertData = [];

                foreach ($chunk as $item) {
                    $insertData[] = [
                        'kd_komoditas'         => $item['kd_komoditas'],
                        'nama_komoditas'       => $item['nama_komoditas'] ?? null,
                        'jenis_katalog'        => $item['jenis_katalog'] ?? null,
                        'nama_instansi_katalog'=> $item['nama_instansi_katalog'] ?? null,
                        'kd_instansi_katalog'  => $item['kd_instansi_katalog'] ?? null,
                    ];
                }

                DB::table('tarik.epurchasingv5_komoditas')->upsert(
                    $insertData,
                    ['kd_komoditas'], // unique key
                    [
                        'nama_komoditas',
                        'jenis_katalog',
                        'nama_instansi_katalog',
                        'kd_instansi_katalog'
                    ]
                );
            }

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job EpurchasingV5 Komoditas (name: {$name}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job EpurchasingV5 Komoditas (name: {$name}): " . $e->getMessage());
        }
    }

    private function _produk($name)
    {
        DB::beginTransaction();
        try {
            $task = DB::table('tools.task_isb')->where('name', $name)->first();

            if (!$task) {
                Log::error("Task dengan name {$name} tidak ditemukan.");
                return;
            }

            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                Log::error("File ePurchasing Produk tidak ditemukan: {$filePath}");
                return;
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $dataList = json_decode($fileContent, true);

            if (!is_array($dataList)) {
                Log::error("Format data JSON tidak valid untuk Produk: {$filePath}");
                return;
            }

            $chunks = array_chunk($dataList, 500);
            foreach ($chunks as $chunk) {
                $insertData = [];

                foreach ($chunk as $item) {
                    $insertData[] = [
                        'kd_produk'                    => $item['kd_produk'],
                        'no_kontrak'                  => $item['no_kontrak'] ?? null,
                        'nama_penyedia'               => $item['nama_penyedia'] ?? null,
                        'no_produk'                   => $item['no_produk'] ?? null,
                        'no_produk_penyedia'          => $item['no_produk_penyedia'] ?? null,
                        'nama_manufaktur'             => $item['nama_manufaktur'] ?? null,
                        'nama_produk'                 => $item['nama_produk'] ?? null,
                        'nama_kategori_terkecil'      => $item['nama_kategori_terkecil'] ?? null,
                        'nama_sub_kategori_1'         => $item['nama_sub_kategori_1'] ?? null,
                        'nama_sub_kategori_2'         => $item['nama_sub_kategori_2'] ?? null,
                        'nama_sub_kategori_3'         => $item['nama_sub_kategori_3'] ?? null,
                        'nama_sub_kategori_4'         => $item['nama_sub_kategori_4'] ?? null,
                        'harga'                       => !empty($item['harga']) ? json_encode($item['harga']) : null,
                        'nama_komoditas'              => $item['nama_komoditas'] ?? null,
                        'jumlah_stok'                 => $item['jumlah_stok'] ?? null,
                        'setuju_tolak_tanggal'        => $item['setuju_tolak_tanggal'] ?? null,
                        'berlaku_sampai'              => $item['berlaku_sampai'] ?? null,
                        'unit_pengukuran'             => $item['unit_pengukuran'] ?? null,
                        'jenis_produk'                => $item['jenis_produk'] ?? null,
                        'kbki_id'                     => $item['kbki_id'] ?? null,
                        'nomor_tkdn'                  => $item['nomor_tkdn'] ?? null,
                        'nama_pemilik_sertifikat_tkdn'=> $item['nama_pemilik_sertifikat_tkdn'] ?? null,
                        'tkdn_produk'                 => $item['tkdn_produk'] ?? null,
                        'nilai_bmp'                   => $item['nilai_bmp'] ?? null,
                        'masa_berlaku_kontrak'        => $item['masa_berlaku_kontrak'] ?? null,
                        'tglkontrak_mulai'            => $item['tglkontrak_mulai'] ?? null,
                        'tglkontrak_selesai'          => $item['tglkontrak_selesai'] ?? null,
                        'nie_id'                      => $item['nie_id'] ?? null,
                        'nie_nib'                     => $item['nie_nib'] ?? null,
                        'nie_nama_usaha'              => $item['nie_nama_usaha'] ?? null,
                        'nie_npwp'                    => $item['nie_npwp'] ?? null,
                        'nie_klasifikasi_izin'        => $item['nie_klasifikasi_izin'] ?? null,
                        'nie_tgl_terbit'              => $item['nie_tgl_terbit'] ?? null,
                        'nie_tgl_expire'              => $item['nie_tgl_expire'] ?? null,
                        'nie_nama_produk'             => $item['nie_nama_produk'] ?? null,
                        'nie_kategori'                => $item['nie_kategori'] ?? null,
                        'nie_sub_kategori'            => $item['nie_sub_kategori'] ?? null,
                        'nie_jenis_produk'            => $item['nie_jenis_produk'] ?? null,
                        'nie_hscode'                  => $item['nie_hscode'] ?? null,
                        'nie_kelas'                   => $item['nie_kelas'] ?? null,
                        'nie_kelas_resiko'            => $item['nie_kelas_resiko'] ?? null,
                        'nie_ukuran'                  => $item['nie_ukuran'] ?? null,
                        'nie_kemasan'                 => $item['nie_kemasan'] ?? null,
                        'nie_nama_pabrik'             => $item['nie_nama_pabrik'] ?? null,
                        'nie_negara_pabrik'           => $item['nie_negara_pabrik'] ?? null,
                        'nie_alamat_pabrik'           => $item['nie_alamat_pabrik'] ?? null,
                        'nie_last_update'             => $item['nie_last_update'] ?? null,
                        'no_suket_alkes'              => $item['no_suket_alkes'] ?? null,
                        'kd_produk_kategori'          => $item['kd_produk_kategori'] ?? null,
                        'active'                      => $item['active'] ?? null,
                        'created_date'                => $item['created_date'] ?? null,
                        'modified_date'               => $item['modified_date'] ?? null,
                        'status'                      => $item['status'] ?? null,
                        'status_tayang'               => $item['status_tayang'] ?? null,
                        'apakah_dapat_dibeli'         => $item['apakah_dapat_dibeli'] ?? null,
                        'nie'                         => $item['nie'] ?? null,
                    ];
                }

                DB::table('tarik.epurchasingv5_produk')->upsert(
                    $insertData,
                    ['kd_produk'],
                    array_keys($insertData[0]) // update semua kecuali PK
                );
            }

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job EpurchasingV5 Produk (name: {$name}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();

            DB::table('tools.task_isb')->where('name', $name)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job EpurchasingV5 Produk (name: {$name}): " . $e->getMessage());
        }
    }

    // private function _produk($name)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $task = DB::table('tools.task_isb')->where('name', $name)->first();

    //         if (!$task) {
    //             Log::error("Task dengan name {$name} tidak ditemukan.");
    //             return;
    //         }

    //         $filePath = "isb/{$task->tahun}/{$task->name}.json";

    //         if (!Storage::disk('integrasi')->exists($filePath)) {
    //             Log::error("File ePurchasing Produk tidak ditemukan: {$filePath}");
    //             return;
    //         }

    //         $fileContent = Storage::disk('integrasi')->get($filePath);
    //         $dataList = json_decode($fileContent, true);

    //         if (!is_array($dataList)) {
    //             Log::error("Format data JSON tidak valid untuk Produk: {$filePath}");
    //             return;
    //         }

    //         // Bersihkan seluruh data sebelum insert ulang
    //         DB::table('tarik.epurchasingv5_produk')->delete();

    //         $chunks = array_chunk($dataList, 500);
    //         foreach ($chunks as $chunk) {
    //             $insertData = [];

    //             foreach ($chunk as $item) {
    //                 $insertData[] = [
    //                     'kd_produk'                    => $item['kd_produk'],
    //                     'no_kontrak'                  => $item['no_kontrak'] ?? null,
    //                     'nama_penyedia'               => $item['nama_penyedia'] ?? null,
    //                     'no_produk'                   => $item['no_produk'] ?? null,
    //                     'no_produk_penyedia'          => $item['no_produk_penyedia'] ?? null,
    //                     'nama_manufaktur'             => $item['nama_manufaktur'] ?? null,
    //                     'nama_produk'                 => $item['nama_produk'] ?? null,
    //                     'nama_kategori_terkecil'      => $item['nama_kategori_terkecil'] ?? null,
    //                     'nama_sub_kategori_1'         => $item['nama_sub_kategori_1'] ?? null,
    //                     'nama_sub_kategori_2'         => $item['nama_sub_kategori_2'] ?? null,
    //                     'nama_sub_kategori_3'         => $item['nama_sub_kategori_3'] ?? null,
    //                     'nama_sub_kategori_4'         => $item['nama_sub_kategori_4'] ?? null,
    //                     'harga'                       => !empty($item['harga']) ? json_encode($item['harga']) : null,
    //                     'nama_komoditas'              => $item['nama_komoditas'] ?? null,
    //                     'jumlah_stok'                 => $item['jumlah_stok'] ?? null,
    //                     'setuju_tolak_tanggal'        => $item['setuju_tolak_tanggal'] ?? null,
    //                     'berlaku_sampai'              => $item['berlaku_sampai'] ?? null,
    //                     'unit_pengukuran'             => $item['unit_pengukuran'] ?? null,
    //                     'jenis_produk'                => $item['jenis_produk'] ?? null,
    //                     'kbki_id'                     => $item['kbki_id'] ?? null,
    //                     'nomor_tkdn'                  => $item['nomor_tkdn'] ?? null,
    //                     'nama_pemilik_sertifikat_tkdn'=> $item['nama_pemilik_sertifikat_tkdn'] ?? null,
    //                     'tkdn_produk'                 => $item['tkdn_produk'] ?? null,
    //                     'nilai_bmp'                   => $item['nilai_bmp'] ?? null,
    //                     'masa_berlaku_kontrak'        => $item['masa_berlaku_kontrak'] ?? null,
    //                     'tglkontrak_mulai'            => $item['tglkontrak_mulai'] ?? null,
    //                     'tglkontrak_selesai'          => $item['tglkontrak_selesai'] ?? null,
    //                     'nie_id'                      => $item['nie_id'] ?? null,
    //                     'nie_nib'                     => $item['nie_nib'] ?? null,
    //                     'nie_nama_usaha'              => $item['nie_nama_usaha'] ?? null,
    //                     'nie_npwp'                    => $item['nie_npwp'] ?? null,
    //                     'nie_klasifikasi_izin'        => $item['nie_klasifikasi_izin'] ?? null,
    //                     'nie_tgl_terbit'              => $item['nie_tgl_terbit'] ?? null,
    //                     'nie_tgl_expire'              => $item['nie_tgl_expire'] ?? null,
    //                     'nie_nama_produk'             => $item['nie_nama_produk'] ?? null,
    //                     'nie_kategori'                => $item['nie_kategori'] ?? null,
    //                     'nie_sub_kategori'            => $item['nie_sub_kategori'] ?? null,
    //                     'nie_jenis_produk'            => $item['nie_jenis_produk'] ?? null,
    //                     'nie_hscode'                  => $item['nie_hscode'] ?? null,
    //                     'nie_kelas'                   => $item['nie_kelas'] ?? null,
    //                     'nie_kelas_resiko'            => $item['nie_kelas_resiko'] ?? null,
    //                     'nie_ukuran'                  => $item['nie_ukuran'] ?? null,
    //                     'nie_kemasan'                 => $item['nie_kemasan'] ?? null,
    //                     'nie_nama_pabrik'             => $item['nie_nama_pabrik'] ?? null,
    //                     'nie_negara_pabrik'           => $item['nie_negara_pabrik'] ?? null,
    //                     'nie_alamat_pabrik'           => $item['nie_alamat_pabrik'] ?? null,
    //                     'nie_last_update'             => $item['nie_last_update'] ?? null,
    //                     'no_suket_alkes'              => $item['no_suket_alkes'] ?? null,
    //                     'kd_produk_kategori'          => $item['kd_produk_kategori'] ?? null,
    //                     'active'                      => $item['active'] ?? null,
    //                     'created_date'                => $item['created_date'] ?? null,
    //                     'modified_date'               => $item['modified_date'] ?? null,
    //                     'status'                      => $item['status'] ?? null,
    //                     'status_tayang'               => $item['status_tayang'] ?? null,
    //                     'apakah_dapat_dibeli'         => $item['apakah_dapat_dibeli'] ?? null,
    //                     'nie'                         => $item['nie'] ?? null,
    //                 ];
    //             }

    //             DB::table('tarik.epurchasingv5_produk')->insert($insertData);
    //         }

    //         DB::table('tools.task_isb')->where('name', $name)->update([
    //             'sync_status'    => 'selesai',
    //             'last_data_sync' => now(),
    //         ]);

    //         DB::commit();
    //         Log::info("Job EpurchasingV5 Produk (name: {$name}) berhasil diproses.");
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         DB::table('tools.task_isb')->where('name', $name)->update([
    //             'sync_status'    => 'gagal',
    //             'last_data_sync' => now(),
    //         ]);

    //         Log::error("Error pada Job EpurchasingV5 Produk (name: {$name}): " . $e->getMessage());
    //     }
    // }

}
