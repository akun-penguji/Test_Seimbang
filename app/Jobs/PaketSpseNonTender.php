<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class PaketSpseNonTender implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }

    public function handle(): void
    {
        DB::beginTransaction();
        try {
            $task = DB::table('tools.task_isb')->where('id', $this->id)->first();

            if (!$task) {
                Log::error("Task dengan ID {$this->id} tidak ditemukan.");
                return;
            }

            $where = json_decode($task->where, true);
            DB::table($task->table_exist)->where($where)->delete();
            DB::table('tarik.spse_ekontrak_sppbj')->where($where)->delete();
            DB::table('tarik.spse_ekontrak_spmkspp')->where($where)->delete();
            DB::table('tarik.spse_ekontrak_kontrak')->where($where)->delete();

            $filePaths = [
                'pengumuman' => "isb/{$task->tahun}/v1-tender-non-tender-pengumuman.json",
                'selesai'    => "isb/{$task->tahun}/v1-tender-non-tender-selesai.json",
                'sppbj'      => "isb/{$task->tahun}/SPSE-NonTenderSPPBJ.json",
                'spmkspp'    => "isb/{$task->tahun}/SPSE-NonTenderEkontrak-SPMKSPP.json",
                'kontrak'    => "isb/{$task->tahun}/v1-tender-non-tender-ekontrak-kontrak.json",
                'bast'       => "isb/{$task->tahun}/SPSE-NonTenderBAST.json",
            ];

            // Cek keberadaan file sebelum membaca
            foreach ($filePaths as $key => $path) {
                if (!Storage::disk('integrasi')->exists($path)) {
                    Log::warning("File {$path} tidak ditemukan.");
                    return;
                }
            }

            $spse_pengumuman = collect(json_decode(Storage::disk('integrasi')->get($filePaths['pengumuman']), true) ?? [])
                ->map(fn($item) => [
                    'tipe'                  => 'non_tender',
                    'kd_klpd'               => $item['kd_klpd'],
                    'tahun_anggaran'        => $item['tahun_anggaran'] ?? null,
                    'kd_satker'             => $item['kd_satker_str'] ?? null,
                    'nama_satker'           => $item['nama_satker'] ?? null,
                    'kd_spse'               => $item['kd_nontender'] ?? null,
                    'kd_spse_dce'           => $item['kd_pkt_dce'] ?? null,
                    'kd_rup'                => $item['kd_rup'] ?? null,
                    'nama_paket'            => $item['nama_paket'] ?? null,
                    'pagu'                  => $item['pagu'] ?? null,
                    'hps'                   => $item['hps'] ?? null,
                    'mak'                   => $item['mak'] ?? null,
                    'jenis_pengadaan'       => $item['kategori_pengadaan'] ?? null,
                    'mtd_pemilihan'         => $item['mtd_pengadaan'] ?? null,
                    'kontrak_pembayaran'    => $item['kontrak_pembayaran'] ?? null,
                    'status_paket'          => $item['status_nontender'] ?? null,
                    'kualifikasi_paket'     => $item['kualifikasi_paket'] ?? null,
                    'sumber_dana'           => $item['sumber_dana'] ?? null,
                    'tgl_pengumuman'        => $item['tgl_pengumuman_nontender'] ?? null,
                    'lokasi_pekerjaan'      => $item['lokasi_pekerjaan'] ?? null,
                    'tgl_buat_paket'        => $item['tgl_buat_paket'] ?? null,
                    'tgl_kolektif_kolegial' => $item['tgl_kolektif_kolegial'] ?? null,
                    'nip_nama_ppk'          => $item['nip_nama_ppk'] ?? null,
                    'nip_nama_pp'           => $item['nip_nama_pp'] ?? null,
                    'nip_nama_pokja'        => $item['nip_nama_pokja'] ?? null,
                ])
                ->values();

            $spse_selesai = collect(json_decode(Storage::disk('integrasi')->get($filePaths['selesai']), true) ?? [])
                ->map(fn($item) => [
                    'tipe'               => 'non_tender',
                    'kd_klpd'            => $item['kd_klpd'],
                    'tahun_anggaran'     => $item['tahun_anggaran'] ?? null,
                    'kd_satker'          => $item['kd_satker_str'] ?? null,
                    'kd_spse'            => $item['kd_nontender'] ?? null,
                    'kd_rup'             => $item['kd_rup'] ?? null,
                    'pagu'               => $item['pagu'] ?? null,
                    'hps'                => $item['hps'] ?? null,
                    'nilai_penawaran'    => $item['nilai_penawaran'] ?? null,
                    'nilai_terkoreksi'   => $item['nilai_terkoreksi'] ?? null,
                    'nilai_negosiasi'    => $item['nilai_negosiasi'] ?? null,
                    'nilai_kontrak'      => $item['nilai_kontrak'] ?? null,
                    'nilai_pdn_kontrak'  => $item['nilai_pdn_Kontrak'] ?? null,
                    'nilai_umk_kontrak'  => $item['nilai_umk_Kontrak'] ?? null,
                    'mak'                => $item['mak'] ?? null,
                    'jenis_pengadaan'    => $item['jenis_pengadaan'] ?? null,
                    'mtd_pemilihan'      => $item['mtd_pemilihan'] ?? null,
                    'kontrak_pembayaran' => $item['kontrak_pembayaran'] ?? null,
                    'status_paket'       => $item['status_nontender'] ?? null,
                    'npwp_penyedia'      => $item['npwp_penyedia'] ?? null,
                    'nama_penyedia'      => $item['nama_penyedia'] ?? null,
                    'tgl_selesai_paket'  => $item['tgl_selesai_nontender'] ?? null,
                ])
                ->filter(fn($item) => isset($item['tahun_anggaran'], $item['kd_spse']))
                ->keyBy(fn($item) => "{$item['tahun_anggaran']}-{$item['kd_spse']}");

            $defaultFields = [
                'tipe',
                'tahun_anggaran',
                'kd_klpd', 
                'kd_satker',
                'nama_satker',
                'kd_spse',
                'kd_spse_dce',
                'kd_rup',
                'nama_paket',
                'pagu',
                'hps',
                'nilai_penawaran',
                'nilai_terkoreksi',
                'nilai_negosiasi',
                'nilai_kontrak',
                'nilai_pdn_kontrak',
                'nilai_umk_kontrak',
                'sumber_dana',
                'mak',
                'kualifikasi_paket',
                'jenis_pengadaan',
                'mtd_pemilihan',
                'mtd_evaluasi',
                'mtd_kualifikasi',
                'kontrak_pembayaran',
                'status_paket',
                'tgl_pengumuman',
                'tgl_selesai_paket',
                'tgl_buat_paket',
                'tgl_kolektif_kolegial',
                'lokasi_pekerjaan',
                'npwp_penyedia',
                'nama_penyedia',
                'tgl_update',
                'nip_nama_ppk',
                'nip_nama_pp',
                'nip_nama_pokja'
            ];

            $data = $spse_pengumuman->map(function ($item) use ($spse_selesai, $defaultFields) {
                $key = "{$item['tahun_anggaran']}-{$item['kd_spse']}";
                $selesaiData = $spse_selesai->get($key, []);
                
                $defaultValues = array_fill_keys($defaultFields, null);
                $pengumumanData = array_replace($defaultValues, $item);

                return array_merge($pengumumanData, $selesaiData ?? []);
            });

            // Menggunakan chunk untuk menghindari insert besar
            $data->chunk(500)->each(fn($chunk) => DB::table($task->table_exist)->insert($chunk->toArray()));

            DB::table('tools.task_isb')->where('id', $this->id)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            $this->insertSppbj($filePaths);
            $this->insertSpmkSpp($filePaths);
            $this->insertKontrak($filePaths);
            $this->insertBast($filePaths);

            DB::commit();
            Log::info("Job SPSE Non Tender (ID: {$this->id}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();
            DB::table('tools.task_isb')->where('id', $this->id)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job SPSE Non Tender (ID: {$this->id}): " . $e->getMessage());
        }
    }

        // Tambahkan di dalam class PaketSpseTender
    private function insertSppbj(array $filePaths): void
    {
        $sppbj = collect(json_decode(Storage::disk('integrasi')->get($filePaths['sppbj']), true) ?? [])
            ->map(fn($item) => [
                    'tahun_anggaran'                    => $item['tahun_anggaran'],
                    'kd_klpd'                           => $item['kd_klpd'],
                    'nama_klpd'                         => $item['nama_klpd'],
                    'jenis_klpd'                        => $item['jenis_klpd'],
                    'kd_satker'                         => $item['kd_satker'],
                    'kd_satker_str'                     => $item['kd_satker_str'],
                    'nama_satker'                       => $item['nama_satker'],
                    'alamat_satker'                     => $item['alamat_satker'],
                    'kd_lpse'                           => $item['kd_lpse'],
                    'kd_spse'                           => $item['kd_nontender'],
                    'nama_paket'                        => $item['nama_paket'],
                    'no_sppbj'                          => $item['no_sppbj'],
                    'lampiran_sppbj'                    => $item['lampiran_sppbj'],
                    'tgl_sppbj'                         => $item['tgl_sppbj'],
                    'kota_sppbj'                        => $item['kota_sppbj'],
                    'nip_ppk'                           => $item['nip_ppk'],
                    'nama_ppk'                          => $item['nama_ppk'],
                    'jabatan_ppk'                       => $item['jabatan_ppk'],
                    'nama_penyedia'                     => $item['nama_penyedia'],
                    'npwp_penyedia'                     => $item['npwp_penyedia'],
                    'harga_final'                       => $item['harga_final'],
                    'nilai_jaminan_pelaksanaan'         => $item['nilai_jaminan_pelaksanaan'],
                    'masa_berlaku_jaminan'              => $item['masa_berlaku_jaminan'],
                    'status_kontrak'                    => $item['status_kontrak'],
                    'tgl_penetapan_status_kontrak'      => $item['tgl_penetapan_status_kontrak'],
                    'alasan_penetapan_status_kontrak'   => $item['alasan_penetapan_status_kontrak'],
                    'apakah_addendum'                   => $item['apakah_addendum'],
                    'versi_addendum'                    => $item['versi_addendum'],
                    'alasan_addendum'                   => $item['alasan_addendum'],
                    'tipe'                              => 'non_tender',
                    'last_update'                       => now()
                ])
            ->values()
            ->all();

        collect($sppbj)->chunk(500)->each(fn($chunk) =>
            DB::table('tarik.spse_ekontrak_sppbj')->insert($chunk->toArray())
        );
    }

    private function insertSpmkSpp(array $filePaths): void
    {
        $spmkSpp = collect(json_decode(Storage::disk('integrasi')->get($filePaths['spmkspp']), true) ?? [])
            ->map(fn($item) => [
                'tahun_anggaran'                            => $item['tahun_anggaran'],
                'kd_klpd'                                   => $item['kd_klpd'],
                'nama_klpd'                                 => $item['nama_klpd'],
                'jenis_klpd'                                => $item['jenis_klpd'],
                'kd_satker'                                 => $item['kd_satker'],
                'kd_satker_str'                             => $item['kd_satker_str'],
                'nama_satker'                               => $item['nama_satker'],
                'alamat_satker'                             => $item['alamat_satker'],
                'kd_lpse'                                   => $item['kd_lpse'],
                'kd_spse'                                   => $item['kd_nontender'],
                'nama_paket'                                => $item['nama_paket'],
                'no_sppbj'                                  => $item['no_sppbj'],
                'no_kontrak'                                => $item['no_kontrak'],
                'no_spmk_spp'                               => $item['no_spmk_spp'],
                'tgl_spmk_spp'                              => $item['tgl_spmk_spp'],
                'tgl_mulai_pekerjaan'                       => $item['tgl_mulai_pekerjaan'],
                'tgl_selesai_pekerjaan'                     => $item['tgl_selesai_pekerjaan'],
                'waktu_penyelesaian'                        => $item['waktu_penyelesaian'],
                'kota_spmk_spp'                             => $item['kota_spmk_spp'],
                'alamat_pengiriman'                         => $item['alamat_pengiriman'],
                'nama_ppk'                                  => $item['nama_ppk'],
                'nip_ppk'                                   => $item['nip_ppk'],
                'jabatan_ppk'                               => $item['jabatan_ppk'],
                'nama_penyedia'                             => $item['nama_penyedia'],
                'alamat_penyedia'                           => $item['alamat_penyedia'],
                'npwp_penyedia'                             => $item['npwp_penyedia'],
                'wakil_sah_penyedia'                        => $item['wakil_sah_penyedia'],
                'jabatan_wakil_penyedia'                    => $item['jabatan_wakil_penyedia'],
                'tipe'                                      => 'non_tender',
                'last_update'                               => now()
            ]) // salin isi dari map SPMKSPP
            ->values()
            ->all();

        DB::table('tarik.spse_ekontrak_spmkspp')->insert($spmkSpp);
    }

    private function insertKontrak(array $filePaths): void
    {
        $kontrakPaket = collect(json_decode(Storage::disk('integrasi')->get($filePaths['kontrak']), true) ?? [])
            ->map(fn($item) => [
                    'tahun_anggaran'                            => $item['tahun_anggaran'],
                    'kd_klpd'                                   => $item['kd_klpd'],
                    'nama_klpd'                                 => $item['nama_klpd'],
                    'jenis_klpd'                                => $item['jenis_klpd'],
                    'kd_satker'                                 => $item['kd_satker'],
                    'kd_satker_str'                             => $item['kd_satker_str'],
                    'nama_satker'                               => $item['nama_satker'],
                    'alamat_satker'                             => $item['alamat_satker'],
                    'kd_lpse'                                   => $item['kd_lpse'],
                    'kd_spse'                                   => $item['kd_nontender'],
                    'nama_paket'                                => $item['nama_paket'],
                    'lingkup_pekerjaan'                         => $item['lingkup_pekerjaan'],
                    'no_sppbj'                                  => $item['no_sppbj'],
                    'no_kontrak'                                => $item['no_kontrak'],
                    'tgl_kontrak'                               => $item['tgl_kontrak'],
                    'tgl_kontrak_awal'                          => $item['tgl_kontrak_awal'],
                    'tgl_kontrak_akhir'                         => $item['tgl_kontrak_akhir'],
                    'kota_kontrak'                              => $item['kota_kontrak'],
                    'nip_ppk'                                   => $item['nip_ppk'],
                    'nama_ppk'                                  => $item['nama_ppk'],
                    'jabatan_ppk'                               => $item['jabatan_ppk'],
                    'no_sk_ppk'                                 => $item['no_sk_ppk'],
                    'nama_penyedia'                             => $item['nama_penyedia'],
                    'npwp_penyedia'                             => $item['npwp_penyedia'],
                    'bentuk_usaha_penyedia'                     => $item['bentuk_usaha_penyedia'],
                    'tipe_penyedia'                             => $item['tipe_penyedia'],
                    'anggota_kso'                               => $item['anggota_kso'],
                    'wakil_sah_penyedia'                        => $item['wakil_sah_penyedia'],
                    'jabatan_wakil_penyedia'                    => $item['jabatan_wakil_penyedia'],
                    'nama_rek_bank'                             => $item['nama_rek_bank'],
                    'no_rek_bank'                               => $item['no_rek_bank'],
                    'nama_pemilik_rek_bank'                     => $item['nama_pemilik_rek_bank'],
                    'nilai_kontrak'                             => $item['nilai_kontrak'],
                    'alasan_ubah_nilai_kontrak'                 => $item['alasan_ubah_nilai_kontrak'],
                    'alasan_nilai_kontrak_10_persen'            => $item['alasan_nilai_kontrak_10_persen'],
                    'nilai_pdn_kontrak'                         => $item['nilai_pdn_kontrak'],
                    'nilai_umk_kontrak'                         => $item['nilai_umk_kontrak'],
                    'jenis_kontrak'                             => $item['jenis_kontrak'],
                    'informasi_lainnya'                         => $item['informasi_lainnya'],
                    'status_kontrak'                            => $item['status_kontrak'],
                    'tgl_penetapan_status_kontrak'              => $item['tgl_penetapan_status_kontrak'],
                    'alasan_penetapan_status_kontrak'           => $item['alasan_penetapan_status_kontrak'],
                    'apakah_addendum'                           => $item['apakah_addendum'],
                    'versi_addendum'                            => $item['versi_addendum'],
                    'alasan_addendum'                           => $item['alasan_addendum'],
                    'tipe'                                      => 'non_tender',
                    'last_update'                               => now()
                ]) // salin isi dari map KONTRAK
            ->values()
            ->all();

        foreach (array_chunk($kontrakPaket, 250) as $batch) {
            DB::table('tarik.spse_ekontrak_kontrak')->insert($batch);
        }
    }

    private function insertBast(array $filePaths): void
    {
        $bast = collect(json_decode(Storage::disk('integrasi')->get($filePaths['bast']), true) ?? [])
            ->map(fn($item) => [
                    'tahun_anggaran'                                => $item['tahun_anggaran'],
                    'kd_klpd'                                       => $item['kd_klpd'],
                    'nama_klpd'                                     => $item['nama_klpd'],
                    'jenis_klpd'                                    => $item['jenis_klpd'],
                    'kd_satker'                                     => $item['kd_satker'],
                    'kd_satker_str'                                 => $item['kd_satker_str'],
                    'nama_satker'                                   => $item['nama_satker'],
                    'alamat_satker'                                 => $item['alamat_satker'],
                    'kd_lpse'                                       => $item['kd_lpse'],
                    'kd_spse'                                       => $item['kd_nontender'],
                    'nama_paket'                                    => $item['nama_paket'],
                    'mtd_pengadaan'                                 => $item['mtd_pengadaan'],
                    'lingkup_pekerjaan'                             => $item['lingkup_pekerjaan'],
                    'no_sppbj'                                      => $item['no_sppbj'],
                    'no_kontrak'                                    => $item['no_kontrak'],
                    'tgl_kontrak'                                   => $item['tgl_kontrak'],
                    'nilai_kontrak'                                 => $item['nilai_kontrak'],
                    'nip_ppk'                                       => $item['nip_ppk'],
                    'nama_ppk'                                      => $item['nama_ppk'],
                    'jabatan_ppk'                                   => $item['jabatan_ppk'],
                    'no_sk_ppk'                                     => $item['no_sk_ppk'],
                    'jabatan_penandatangan_sk'                      => $item['jabatan_penandatangan_sk'],
                    'nama_penyedia'                                 => $item['nama_penyedia'],
                    'alamat_penyedia'                               => $item['alamat_penyedia'],
                    'npwp_penyedia'                                 => $item['npwp_penyedia'],
                    'wakil_sah_penyedia'                            => $item['wakil_sah_penyedia'],
                    'jabatan_wakil_penyedia'                        => $item['jabatan_wakil_penyedia'],
                    'no_bast'                                       => $item['no_bast'],
                    'tgl_bast'                                      => $item['tgl_bast'],
                    'no_bap'                                        => $item['no_bap'],
                    'tgl_bap'                                       => $item['tgl_bap'],
                    'besar_pembayaran'                              => $item['besar_pembayaran'],
                    'progres_pekerjaan'                             => $item['progres_pekerjaan'],
                    'cara_pembayaran_kontrak'                       => $item['cara_pembayaran_kontrak'],
                    'status_kontrak'                                => $item['status_kontrak'],
                    'tgl_penetapan_status_kontrak'                  => $item['tgl_penetapan_status_kontrak'],
                    'alasan_penetapan_status_kontrak'               => $item['alasan_penetapan_status_kontrak'],
                    'apakah_addendum'                               => $item['apakah_addendum'],
                    'versi_addendum'                                => $item['versi_addendum'],
                    'alasan_addendum'                               => $item['alasan_addendum'],
                    'tipe'                                          => 'non_tender',
                    'last_update'                                   => now(),
                ]) // salin isi dari map BAST
            ->values()
            ->all();

        DB::table('tarik.spse_ekontrak_bapbast')->insert($bast);
    }

}
