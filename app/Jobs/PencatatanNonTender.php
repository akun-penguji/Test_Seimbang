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

class PencatatanNonTender implements ShouldQueue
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

            $filePaths = [
                'pencatatan_nt'             => "isb/{$task->tahun}/v1-tender-pencatatan-non-tender.json",
                'pencatatan_nt_realisasi'   => "isb/{$task->tahun}/v1-tender-pencatatan-non-tender-realisasi.json"
            ];

            // Cek keberadaan file sebelum membaca
            foreach ($filePaths as $key => $path) {
                if (!Storage::disk('integrasi')->exists($path)) {
                    Log::warning("File {$path} tidak ditemukan.");
                    return;
                }
            }

            $realisasi = collect(json_decode(Storage::disk('integrasi')->get($filePaths['pencatatan_nt_realisasi']), true) ?? [])->groupBy('kd_nontender_pct');

            $data = collect(json_decode(Storage::disk('integrasi')->get($filePaths['pencatatan_nt']), true) ?? [])
                    ->map(function ($item) use ($realisasi) {
                        $kd_pct = $item['kd_nontender_pct'] ?? null;

                        return [
                            'tahun_anggaran'      => $item['tahun_anggaran'] ?? null,
                            'jenis'               => 'pencatatan_non_tender',
                            'kode_satker'         => $item['kd_satker_str'] ?? null,
                            'nama_satker'         => $item['nama_satker'] ?? null,
                            'kd_pct'              => $kd_pct,
                            'kd_pkt_dce'          => $item['kd_pkt_dce'] ?? null,
                            'kd_rup'              => $item['kd_rup'] ?? null,
                            'nama_paket'          => $item['nama_paket'] ?? null,
                            'pagu'                => $item['pagu'] ?? null,
                            'total_realisasi'     => $item['total_realisasi'] ?? null,
                            'nilai_pdn_pct'       => $item['nilai_pdn_pct'] ?? null,
                            'nilai_umk_pct'       => $item['nilai_umk_pct'] ?? null,
                            'sumber_dana'         => $item['sumber_dana'] ?? null,
                            'uraian_pekerjaan'    => $item['uraian_pekerjaan'] ?? null,
                            'informasi_lainnya'   => $item['informasi_lainnya'] ?? null,
                            'kategori_pengadaan'  => $item['kategori_pengadaan'] ?? null,
                            'mtd_pemilihan'       => $item['mtd_pemilihan'] ?? null,
                            'bukti_pembayaran'    => $item['bukti_pembayaran'] ?? null,
                            'status_pct'          => $item['status_nontender_pct'] ?? null,
                            'status_pct_ket'      => $item['status_nontender_pct_ket'] ?? null,
                            'alasan_pembatalan'   => $item['alasan_pembatalan'] ?? null,
                            'tipe_swakelola'      => null,
                            'tipe_swakelola_nama' => null,
                            'nip_ppk'             => $item['nip_ppk'] ?? null,
                            'nama_ppk'            => $item['nama_ppk'] ?? null,
                            'tgl_buat_paket'      => $item['tgl_buat_paket'] ?? null,
                            'tgl_mulai_paket'     => $item['tgl_mulai_paket'] ?? null,
                            'tgl_selesai_paket'   => $item['tgl_selesai_paket'] ?? null,
                            'realisasi'           => json_encode($realisasi->get($kd_pct, collect())->values()->toArray()),
                            'tgl_update'          => now(),
                            'kd_klpd'             => $item['kd_klpd'] ?? null,
                            'nama_klpd'           => $item['nama_klpd'] ?? null,
                            'jenis_klpd'          => $item['jenis_klpd'] ?? null
                        ];
                    })
                    ->values();

            // Menggunakan chunk untuk menghindari insert besar
            $data->chunk(500)->each(fn($chunk) => DB::table($task->table_exist)->insert($chunk->toArray()));

            DB::table('tools.task_isb')->where('id', $this->id)->update([
                'sync_status'    => 'selesai',
                'last_data_sync' => now(),
            ]);

            DB::commit();
            Log::info("Job Pencatatan Non Tender (ID: {$this->id}) berhasil diproses.");
        } catch (\Exception $e) {
            DB::rollBack();
            DB::table('tools.task_isb')->where('id', $this->id)->update([
                'sync_status'    => 'gagal',
                'last_data_sync' => now(),
            ]);

            Log::error("Error pada Job Pencatatan Non Tender (ID: {$this->id}): " . $e->getMessage());
        }
    }

}
