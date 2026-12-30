<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SyncSpsePekerjaanPenyelesaian extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Anda bisa memanggil:
     *   php artisan sync:pekerjaan-penyelesaian --tahun=2025
     */
    protected $signature = 'sync:pekerjaan-penyelesaian 
                            {--tahun= : Tahun anggaran (default: tahun sekarang)}';

    /**
     * The console command description.
     */
    protected $description = 'Sinkronisasi data SPSE BAP/BAST ke tabel transaksi.pekerjaan_penyelesaian';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tahun = $this->option('tahun') 
                 ? (int) $this->option('tahun') 
                 : Carbon::now()->year;

        $this->info("🔄 Mulai sinkron SPSE BAP/BAST untuk tahun: {$tahun}");

        // Ambil data
        $data = DB::table('transaksi.pekerjaan as p')
            ->join('tarik.spse as s', function ($join) {
                $join->on('s.tahun_anggaran', '=', 'p.tahun')
                     ->whereRaw('CAST(s.kd_spse AS VARCHAR) = CAST(p.kode_spse AS VARCHAR)')
                     ->where('s.kd_klpd', '=', DB::raw('public.idkldi()'));
            })
            ->join('tarik.spse_ekontrak_bapbast as seb', function ($join) {
                $join->on('seb.tahun_anggaran', '=', 'p.tahun')
                     ->whereRaw('CAST(seb.kd_spse AS VARCHAR) = CAST(p.kode_spse AS VARCHAR)')
                     ->where('seb.kd_klpd', '=', DB::raw('public.idkldi()'));
            })
            ->select(
                'p.tahun',
                'p.kodeskpd',
                'p.kodebidang',
                'p.kodeprogram',
                'p.kodekegiatan',
                'p.kodesubkegiatan',
                'p.kodepekerjaan',
                DB::raw('MAX(seb.tgl_bast) as tanggal_bast'),
                DB::raw('MAX(seb.no_bast) as nomor_bast'),
                DB::raw('MAX(seb.tgl_bap) as tanggal_bap'),
                DB::raw('MAX(seb.no_bap) as nomor_bap')
            )
            ->where('p.tahun', $tahun)
            ->where('p.jenis_integrasi', 'spse')
            ->groupBy(
                'p.tahun',
                'p.kodeskpd',
                'p.kodebidang',
                'p.kodeprogram',
                'p.kodekegiatan',
                'p.kodesubkegiatan',
                'p.kodepekerjaan',
                'p.kode_spse'
            )
            ->get();

        // Upsert ke pekerjaan_penyelesaian
        // Hanya isi field yang masih NULL — tidak menimpa data yang sudah diisi
        foreach ($data as $item) {
            $existing = DB::table('transaksi.pekerjaan_penyelesaian')
                ->where('tahun',            $item->tahun)
                ->where('kodeskpd',         $item->kodeskpd)
                ->where('kodebidang',       $item->kodebidang)
                ->where('kodeprogram',      $item->kodeprogram)
                ->where('kodekegiatan',     $item->kodekegiatan)
                ->where('kodesubkegiatan',  $item->kodesubkegiatan)
                ->where('kodepekerjaan',    $item->kodepekerjaan)
                ->first();

            if (!$existing) {
                // Belum ada → insert baru
                DB::table('transaksi.pekerjaan_penyelesaian')->insert([
                    'tahun'             => $item->tahun,
                    'kodeskpd'          => $item->kodeskpd,
                    'kodebidang'        => $item->kodebidang,
                    'kodeprogram'       => $item->kodeprogram,
                    'kodekegiatan'      => $item->kodekegiatan,
                    'kodesubkegiatan'   => $item->kodesubkegiatan,
                    'kodepekerjaan'     => $item->kodepekerjaan,
                    'tanggal_bast'      => $item->tanggal_bast,
                    'nomor_bast'        => $item->nomor_bast,
                    'tanggal_bap'       => $item->tanggal_bap,
                    'nomor_bap'         => $item->nomor_bap,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            } else {
                // Sudah ada → hanya update field yang masih NULL
                $updates = [];
                if (is_null($existing->tanggal_bast) && !is_null($item->tanggal_bast)) $updates['tanggal_bast'] = $item->tanggal_bast;
                if (is_null($existing->nomor_bast)   && !is_null($item->nomor_bast))   $updates['nomor_bast']   = $item->nomor_bast;
                if (is_null($existing->tanggal_bap)  && !is_null($item->tanggal_bap))  $updates['tanggal_bap']  = $item->tanggal_bap;
                if (is_null($existing->nomor_bap)    && !is_null($item->nomor_bap))    $updates['nomor_bap']    = $item->nomor_bap;

                if (!empty($updates)) {
                    $updates['updated_at'] = now();
                    DB::table('transaksi.pekerjaan_penyelesaian')
                        ->where('tahun',            $item->tahun)
                        ->where('kodeskpd',         $item->kodeskpd)
                        ->where('kodebidang',       $item->kodebidang)
                        ->where('kodeprogram',      $item->kodeprogram)
                        ->where('kodekegiatan',     $item->kodekegiatan)
                        ->where('kodesubkegiatan',  $item->kodesubkegiatan)
                        ->where('kodepekerjaan',    $item->kodepekerjaan)
                        ->update($updates);
                }
            }
        }

        $this->info("✅ Selesai sinkron SPSE BAP/BAST untuk tahun: {$tahun}");
    }
}
