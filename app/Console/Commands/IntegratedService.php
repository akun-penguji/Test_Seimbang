<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class IntegratedService extends Command
{
    protected $signature = 'app:integrated-service {--tahun= : Tahun anggaran (default tahun sekarang)}';
    protected $description = 'Mengintegrasikan data ISB ke tabel transaksi.pekerjaan berdasarkan kode RUP dan satker';

    public function handle()
    {
        $tahun = (int) ($this->option('tahun') ?? date('Y'));

        $this->info("Menjalankan integrasi untuk tahun: {$tahun}");

        $spse = DB::table('tarik.spse as s')
                ->selectRaw("
                    s.tahun_anggaran,
                    s.kd_satker as kode_satker,
                    'spse' as jenis_integrasi,
                    CAST(kd_rup_split AS INTEGER) as kd_rup,
                    s.kd_spse::varchar as kd_integrasi,
                    p.kodepekerjaan
                ")
                ->join(DB::raw("LATERAL unnest(string_to_array(s.kd_rup, ';')) as kd_rup_split"), DB::raw('true'), '=', DB::raw('true'))
                ->leftJoin('transaksi.pekerjaan as p', function ($join) {
                    $join->on('p.tahun', '=', 's.tahun_anggaran')
                        ->on('p.kodeskpd', '=', 's.kd_satker')
                        ->on(DB::raw('p.kode_rup'), '=', DB::raw('CAST(kd_rup_split AS INTEGER)'));
                })
                ->where('s.tahun_anggaran', $tahun)
                ->whereRaw('s.kd_klpd = public.idkldi()')
                ->whereIn('s.status_paket', ['Berlangsung', 'Selesai'])
                ->whereNotNull('p.kodepekerjaan');

        $nonTender = DB::table('tarik.pencatatan_non_tender as pnt')
                    ->selectRaw("
                        pnt.tahun_anggaran,
                        pnt.kode_satker as kode_satker,
                        'pencatatan_non_tender' as jenis_integrasi,
                        CAST(kd_rup_split AS INTEGER) as kd_rup,
                        pnt.kd_pct::varchar as kd_integrasi,
                        p.kodepekerjaan
                    ")
                    ->join(DB::raw("LATERAL unnest(string_to_array(pnt.kd_rup, ';')) as kd_rup_split"), DB::raw('true'), '=', DB::raw('true'))
                    ->leftJoin('transaksi.pekerjaan as p', function ($join) {
                        $join->on('p.tahun', '=', 'pnt.tahun_anggaran')
                            ->on('p.kodeskpd', '=', 'pnt.kode_satker')
                            ->on(DB::raw('p.kode_rup'), '=', DB::raw('CAST(kd_rup_split AS INTEGER)'));
                    })
                    ->where('pnt.tahun_anggaran', $tahun)
                    ->whereRaw('pnt.kd_klpd = public.idkldi()')
                    ->whereIn('pnt.status_pct_ket', ['Paket Sudah Selesai', 'Paket Sedang Berjalan'])
                    ->whereNotNull('p.kodepekerjaan');

        $swakelola = DB::table('tarik.pencatatan_swakelola as ps')
                    ->selectRaw("
                        ps.tahun_anggaran,
                        ps.kode_satker as kode_satker,
                        'pencatatan_swakelola' as jenis_integrasi,
                        CAST(kd_rup_split AS INTEGER) as kd_rup,
                        ps.kd_pct::varchar as kd_integrasi,
                        p.kodepekerjaan
                    ")
                    ->join(DB::raw("LATERAL unnest(string_to_array(ps.kd_rup, ';')) as kd_rup_split"), DB::raw('true'), '=', DB::raw('true'))
                    ->leftJoin('transaksi.pekerjaan as p', function ($join) {
                        $join->on('p.tahun', '=', 'ps.tahun_anggaran')
                            ->on('p.kodeskpd', '=', 'ps.kode_satker')
                            ->on(DB::raw('p.kode_rup'), '=', DB::raw('CAST(kd_rup_split AS INTEGER)'));
                    })
                    ->where('ps.tahun_anggaran', $tahun)
                    ->whereRaw('ps.kd_klpd = public.idkldi()')
                    ->whereIn('ps.status_pct_ket', ['Paket Sudah Selesai', 'Paket Sedang Berjalan'])
                    ->whereNotNull('p.kodepekerjaan');

        $sub = DB::table('tarik.epurchasingv5 as e')
                ->selectRaw("
                    e.tahun_anggaran,
                    es.kd_satker_str AS kode_satker,
                    'epurchasing' AS jenis_integrasi,
                    CAST(kd_rup_split AS INTEGER) AS kd_rup,
                    e.kd_paket AS kd_integrasi,
                    p.kodepekerjaan
                ")
                ->leftJoin('tarik.epurchasingv5_satker as es', 'es.kd_satker', '=', 'e.satker_id')
                ->join(DB::raw("LATERAL unnest(string_to_array(e.kd_rup, ';')) AS kd_rup_split"), DB::raw('true'), '=', DB::raw('true'))
                ->leftJoin('transaksi.pekerjaan as p', function ($join) {
                    $join->on('p.tahun', '=', 'e.tahun_anggaran')
                        ->on('p.kodeskpd', '=', 'es.kd_satker_str')
                        ->on(DB::raw('p.kode_rup'), '=', DB::raw('CAST(kd_rup_split AS INTEGER)'));
                })
                ->where('e.tahun_anggaran', 2025)
                ->where('e.kd_klpd', DB::raw('public.idkldi()'))
                ->whereIn('e.paket_status_str', ['Paket Proses', 'Paket Selesai'])
                ->whereNotNull('p.kodepekerjaan')
                ->groupByRaw('e.tahun_anggaran, es.kd_satker_str, e.kd_paket, kd_rup_split, p.kodepekerjaan');

        $epurchasing = DB::table(DB::raw("({$sub->toSql()}) as x"))
                ->mergeBindings($sub)
                ->selectRaw("
                    x.tahun_anggaran,
                    x.kode_satker,
                    x.jenis_integrasi,
                    x.kd_rup,
                    string_agg(x.kd_integrasi::text, ';' ORDER BY x.kd_integrasi) AS kd_integrasi,
                    x.kodepekerjaan
                ")
                ->groupByRaw('x.tahun_anggaran, x.kode_satker, x.jenis_integrasi, x.kd_rup, x.kodepekerjaan');
        
        $sub_epurchasingv6 = DB::table('tarik.epurchasingv6 as e')
                ->selectRaw("
                    e.tahun_anggaran,
                    sirup.kode_satker        AS kode_satker,
                    'epurchasingv6'        AS jenis_integrasi,
                    CAST(kd_rup_split AS INTEGER) AS kd_rup,
                    e.kd_paket::varchar    AS kd_integrasi,
                    p.kodepekerjaan
                ")
                // Lateral unnest untuk memecah kd_rup yang dipisah ';'
                ->join(
                    DB::raw("LATERAL unnest(string_to_array(e.kd_rup, ';')) AS kd_rup_split"),
                    DB::raw('true'),
                    '=',
                    DB::raw('true')
                )
                ->leftJoin('tarik.sirup as sirup', function($join) {
                    $join->on('sirup.tahun_anggaran', '=', 'e.tahun_anggaran')
                        ->on('sirup.id_rup',           '=', DB::raw('CAST(kd_rup_split AS INTEGER)'));
                })
                ->leftJoin('transaksi.pekerjaan as p', function ($join) {
                    $join->on('p.tahun', '=', 'e.tahun_anggaran')
                        ->on('p.kodeskpd', '=', 'sirup.kode_satker')
                        ->on(DB::raw('p.kode_rup'), '=', DB::raw('CAST(kd_rup_split AS INTEGER)'));
                })
                ->where('e.tahun_anggaran', $tahun)
                ->whereRaw('e.kd_klpd = public.idkldi()')
                ->whereNotNull('p.kodepekerjaan');

        $epurchasingv6 = DB::table(DB::raw("({$sub_epurchasingv6->toSql()}) as x"))
                ->mergeBindings($sub_epurchasingv6)
                ->selectRaw("
                    x.tahun_anggaran,
                    x.kode_satker,
                    x.jenis_integrasi,
                    x.kd_rup,
                    string_agg(x.kd_integrasi::text, ';' ORDER BY x.kd_integrasi) AS kd_integrasi,
                    x.kodepekerjaan
                ")
                ->groupByRaw('x.tahun_anggaran, x.kode_satker, x.jenis_integrasi, x.kd_rup, x.kodepekerjaan');

        $data = $spse
            ->unionAll($nonTender)
            ->unionAll($swakelola)
            ->unionAll($epurchasing)
            ->unionAll($epurchasingv6)
            ->get();

        $this->info("Ditemukan " . $data->count() . " data untuk diintegrasikan.");

        foreach ($data as $item) {
            $update = [];
        
            switch ($item->jenis_integrasi) {
                case 'spse':
                    $update = [
                        'jenis_integrasi' => 'spse',
                        'kode_spse'       => $item->kd_integrasi,
                    ];
                    break;
        
                case 'pencatatan_non_tender':
                    $update = [
                        'jenis_integrasi'            => 'pencatatan_non_tender',
                        'kode_pencatatan_non_tender' => $item->kd_integrasi,
                    ];
                    break;
        
                case 'pencatatan_swakelola':
                    $update = [
                        'jenis_integrasi'           => 'pencatatan_swakelola',
                        'kode_pencatatan_swakelola' => $item->kd_integrasi,
                    ];
                    break;
        
                case 'epurchasing':
                    $update = [
                        'jenis_integrasi' => 'epurchasing',
                        'kode_epurchasing' => $item->kd_integrasi,
                    ];
                    break;

                case 'epurchasingv6':
                    $update = [
                        'jenis_integrasi' => 'epurchasingv6',
                        'kode_epurchasingv6' => $item->kd_integrasi,
                    ];
                    break;
        
                default:
                    $this->warn("❌ Jenis integrasi tidak dikenali: {$item->jenis_integrasi}");
                    continue 2; // skip ke iterasi selanjutnya
            }
        
            $updated = DB::table('transaksi.pekerjaan')
                ->where([
                    'tahun'    => $item->tahun_anggaran,
                    'kodeskpd' => $item->kode_satker,
                    'kode_rup' => $item->kd_rup,
                ])
                ->update($update);
        
            if ($updated) {
                $this->line("✔️  Update sukses untuk kode_rup: {$item->kd_rup} ({$item->jenis_integrasi})");
            } else {
                $this->warn("⚠️  Tidak ada perubahan untuk kode_rup: {$item->kd_rup}");
            }
        }        

        $this->info("Integrasi selesai.");
    }
}
