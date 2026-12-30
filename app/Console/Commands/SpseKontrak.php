<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SpseKontrak extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:spse-kontrak {--tahun= : Tahun anggaran (default tahun sekarang)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 1. Ambil opsi tahun (jika tidak ada, pakai tahun sekarang)
        $tahun = $this->option('tahun') ?: date('Y');
        $this->info("🔄 Mulai sinkron SPSE Kontrak untuk tahun: {$tahun}");

        // 2. Query builder
        $rows = DB::table('transaksi.pekerjaan as p')
            ->leftJoin('tarik.spse as s', function($join){
                $join->on('s.tahun_anggaran', '=', 'p.tahun')
                     ->on(DB::raw('s.kd_spse::varchar'), '=', DB::raw('p.kode_spse::varchar'))
                     ->whereRaw('s.kd_klpd = public.idkldi()');
            })
            ->leftJoin('tarik.spse_ekontrak_sppbj as ses', function($join){
                $join->on('ses.tahun_anggaran', '=', 'p.tahun')
                     ->on('ses.kd_spse', '=', 'p.kode_spse')
                     ->whereRaw('s.kd_klpd = public.idkldi()');
            })
            ->leftJoin('tarik.spse_ekontrak_spmkspp as ses2', function($join){
                $join->on('ses2.tahun_anggaran', '=', 'p.tahun')
                     ->on('ses2.kd_spse', '=', 'p.kode_spse')
                     ->whereRaw('s.kd_klpd = public.idkldi()');
            })
            ->leftJoin('tarik.spse_ekontrak_kontrak as ses3', function($join){
                $join->on('ses3.tahun_anggaran', '=', 'p.tahun')
                     ->on('ses3.kd_spse', '=', 'p.kode_spse')
                     ->whereRaw('s.kd_klpd = public.idkldi()');
            })
            ->leftJoin('master.jenis_kontrak as jk', function($join){
                $join->on(
                    DB::raw('LOWER(jk.urai)'),
                    '=',
                    DB::raw('LOWER(ses3.jenis_kontrak)')
                );
            })
            ->select([
                'p.tahun',
                'p.kodeskpd',
                'p.kodebidang',
                'p.kodeprogram',
                'p.kodekegiatan',
                'p.kodesubkegiatan',
                'p.kodepekerjaan',
                DB::raw('MAX(ses3.tgl_kontrak_awal)   AS tanggal_pelaksanaan_mulai'),
                DB::raw('MAX(ses3.tgl_kontrak_akhir)  AS tanggal_pelaksanaan_akhir'),
                DB::raw('MAX(ses.tgl_sppbj)            AS tanggal_sppbj'),
                DB::raw('MAX(ses.no_sppbj)             AS nomor_sppbj'),
                DB::raw('MAX(ses2.tgl_spmk_spp)         AS tanggal_spmk'),
                DB::raw('MAX(ses2.no_spmk_spp)         AS nomor_spmk'),
                DB::raw('MAX(ses3.tgl_kontrak)         AS tanggal_kontrak'),
                DB::raw('MAX(ses3.no_kontrak)          AS nomor_kontrak'),
                DB::raw('MAX(jk.id)                    AS jenis_kontrak'),
                DB::raw('MAX(ses3.nilai_kontrak)       AS nilai_kontrak'),
                DB::raw('MAX(s.hps)                    AS hps'),
                DB::raw('MAX(ses3.nama_penyedia)       AS pelaksana_nama'),
                DB::raw('MAX(ses2.alamat_penyedia)     AS pelaksana_alamat'),
                DB::raw('NULL                          AS pelaksana_telepon'),
            ])
            ->where('p.tahun', $tahun)
            ->where('p.jenis_integrasi', 'spse')
            ->groupBy([
                'p.tahun',
                'p.kodeskpd',
                'p.kodebidang',
                'p.kodeprogram',
                'p.kodekegiatan',
                'p.kodesubkegiatan',
                'p.kodepekerjaan',
            ])
            ->get();

        $count = $rows->count();
        $this->info("✅ Ditemukan {$count} paket.");

        if ($count) {
            // 1) Siapkan data untuk upsert
            $now = now();
            $upsertData = $rows->map(function($r) use($now){
                return [
                    'tahun'                         => $r->tahun,
                    'kodeskpd'                      => $r->kodeskpd,
                    'kodebidang'                    => $r->kodebidang,
                    'kodeprogram'                   => $r->kodeprogram,
                    'kodekegiatan'                  => $r->kodekegiatan,
                    'kodesubkegiatan'               => $r->kodesubkegiatan,
                    'kodepekerjaan'                 => $r->kodepekerjaan,
                    'tanggal_pelaksanaan_mulai'     => $r->tanggal_pelaksanaan_mulai ? date('Y-m-d', strtotime($r->tanggal_pelaksanaan_mulai)) : null,
                    'tanggal_pelaksanaan_akhir'     => $r->tanggal_pelaksanaan_akhir ? date('Y-m-d', strtotime($r->tanggal_pelaksanaan_akhir)) : null,
                    'tanggal_sppbj'                 => $r->tanggal_sppbj ? date('Y-m-d', strtotime($r->tanggal_sppbj)) : null,
                    'nomor_sppbj'                   => $r->nomor_sppbj,
                    'tanggal_spmk'                  => $r->tanggal_spmk ? date('Y-m-d', strtotime($r->tanggal_spmk)) : null,
                    'nomor_spmk'                    => $r->nomor_spmk,
                    'tanggal_kontrak'               => $r->tanggal_kontrak ? date('Y-m-d', strtotime($r->tanggal_kontrak)) : null,
                    'nomor_kontrak'                 => $r->nomor_kontrak,
                    'jenis_kontrak'                 => $r->jenis_kontrak,
                    'nilai_kontrak'                 => $r->nilai_kontrak,
                    'hps'                           => $r->hps,
                    'pelaksana_nama'                => $r->pelaksana_nama,
                    'pelaksana_alamat'              => $r->pelaksana_alamat,
                    'pelaksana_telepon'             => $r->pelaksana_telepon,
                    'created_at'                    => $now,
                    'updated_at'                    => $now,
                ];
            })->toArray();

            // 2) Simpan ke transaksi.pekerjaan_pelaksanaan
            // Hanya isi field yang masih NULL — tidak menimpa data yang sudah diisi manual
            foreach ($upsertData as $row) {
                $existing = DB::table('transaksi.pekerjaan_pelaksanaan')
                    ->where('tahun',            $row['tahun'])
                    ->where('kodeskpd',         $row['kodeskpd'])
                    ->where('kodebidang',       $row['kodebidang'])
                    ->where('kodeprogram',      $row['kodeprogram'])
                    ->where('kodekegiatan',     $row['kodekegiatan'])
                    ->where('kodesubkegiatan',  $row['kodesubkegiatan'])
                    ->where('kodepekerjaan',    $row['kodepekerjaan'])
                    ->first();

                if (!$existing) {
                    // Belum ada → insert baru
                    DB::table('transaksi.pekerjaan_pelaksanaan')->insert($row);
                } else {
                    // Sudah ada → hanya update field yang masih NULL
                    $updates = [];
                    $fields = [
                        'tanggal_pelaksanaan_mulai',
                        'tanggal_pelaksanaan_akhir',
                        'tanggal_sppbj',
                        'nomor_sppbj',
                        'tanggal_spmk',
                        'nomor_spmk',
                        'tanggal_kontrak',
                        'nomor_kontrak',
                        'jenis_kontrak',
                        'nilai_kontrak',
                        'hps',
                        'pelaksana_nama',
                        'pelaksana_alamat',
                        'pelaksana_telepon',
                    ];

                    foreach ($fields as $field) {
                        if (is_null($existing->$field) && !is_null($row[$field])) {
                            $updates[$field] = $row[$field];
                        }
                    }

                    if (!empty($updates)) {
                        $updates['updated_at'] = now();
                        DB::table('transaksi.pekerjaan_pelaksanaan')
                            ->where('tahun',            $row['tahun'])
                            ->where('kodeskpd',         $row['kodeskpd'])
                            ->where('kodebidang',       $row['kodebidang'])
                            ->where('kodeprogram',      $row['kodeprogram'])
                            ->where('kodekegiatan',     $row['kodekegiatan'])
                            ->where('kodesubkegiatan',  $row['kodesubkegiatan'])
                            ->where('kodepekerjaan',    $row['kodepekerjaan'])
                            ->update($updates);
                    }
                }
            }

            $this->info("✅ Data berhasil disimpan ke transaksi.pekerjaan_pelaksanaan.");
        }

        return 0;
    }
}
