<?php

namespace App\Http\Controllers\Pekerjaan\KontrolTargetKeuangan;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class KontrolTargetKeuanganController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Kontrol Target Keuangan' => null
        ]);

        $tahun = Session::get('tahun') ?? date('Y');
        $tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');
        $kondisi = tgl_indo($tanggal);

        return view('pekerjaan.kontrol_target_keuangan.index', compact('breadcrumb', 'kondisi'));
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');
        $rekening = $request->koderekening;
        $bulan = $request->bulan ?? date('n');

        if ($tahun < date('Y')) {
            $tanggal = $tahun . '-12-31';
        } else {
            if ($bulan == date('n')) {
                $tanggal = date('Y-m-d');
            } else {
                $lastDay = date('t', strtotime($tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-01'));
                $tanggal = $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-' . $lastDay;
            }
        }

        $aksesSKPD = $this->aksesKegiatan('skpd')->toArray();
        $induk_skpds = array_filter($aksesSKPD, function($k) { return substr($k, -4) === '0000'; });

        if (!empty($induk_skpds)) {
            $all_skpd = collect(DB::select("select * from public.status_pemaketan_kegiatan_0(?)", [$tahun]))->pluck('kodeskpd')->toArray();
            foreach ($induk_skpds as $induk) {
                $prefix = substr($induk, 0, -4);
                foreach ($all_skpd as $k) {
                    if (substr($k, 0, -4) === $prefix) {
                        $aksesSKPD[] = $k;
                    }
                }
            }
            $aksesSKPD = array_unique($aksesSKPD);
        }

        $data = collect(
            DB::select("
                SELECT 
                    b.*, 
                    ka.urai as k_asisten_urai, 
                    ka.id as k_asisten_id,
                    vtk.targetkeu as target_keu
                FROM bappeda_1_v2(:tahun, :rekening, :tanggal) b
                JOIN master.skpd s ON s.uraiskpd = b.uraiskpd AND s.tahun = :tahun2
                LEFT JOIN master.k_asisten ka ON ka.id = s.k_asisten
                LEFT JOIN transaksi.f_target_keu_skpd(:tahun3, NULL, :bulan) vtk ON vtk.kodeskpd = b.kodeskpd
            ", 
                [
                    'tahun'     => $tahun,
                    'tahun2'    => $tahun,
                    'tahun3'    => $tahun,
                    'rekening'  => $rekening,
                    'tanggal'   => $tanggal,
                    'bulan'     => $bulan
                ]
            )
        )->whereIn('kodeskpd', $aksesSKPD);

        if ($request->asisten) {
            $data = $data->where('k_asisten_id', $request->asisten);
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('urai', function ($item) {
                    return $item->kodeskpd . ' - ' . $item->uraiskpd;
                })
                ->addColumn('pagu', function ($item) {
                    return \moneyFormat($item->pagu);
                })
                ->addColumn('pagu_p', function ($item) {
                    return \moneyFormat($item->pagu_p);
                })
                ->addColumn('target_keu', function ($item) {
                    return \moneyFormat($item->target_keu);
                })
                ->addColumn('target_keu_pr', function ($item) {
                    $pr = $item->pagu_p > 0 ? ($item->target_keu / $item->pagu_p) * 100 : 0;
                    return \persenFormat($pr);
                })
                ->addColumn('bobot', function ($item) {
                    return \persenFormat($item->bobot);
                })
                ->addColumn('deviasi_rp', function ($item) {
                    $deviasi_rp = $item->pagu_p - $item->target_keu;
                    return \moneyFormat($deviasi_rp);
                })
                ->addColumn('deviasi_pr', function ($item) {
                    $pr = $item->pagu_p > 0 ? ($item->target_keu / $item->pagu_p) * 100 : 0;
                    $deviasi_pr = 100 - $pr;
                    return \persenFormat($deviasi_pr);
                })
                ->addColumn('lb_target_keu_pr', function ($item) {
                    $pr = $item->pagu_p > 0 ? ($item->target_keu / $item->pagu_p) * 100 : 0;
                    if ($pr >= 80) {
                        return 'Target Keuangan Antara 80% s/d 100%';
                    } elseif ($pr >= 50) {
                        return 'Target Keuangan Antara 50% s/d 80%';
                    } else {
                        return 'Target Keuangan Antara 0% s/d 50%';
                    }
                })
                ->addColumn('k_asisten_urai', function ($item) {
                    return $item->k_asisten_urai ?? 'Tanpa Asisten';
                })
                ->make(true);
        }
    }

    public function detail(Request $request)
    {
        $tahun = Session::get('tahun') ?? date('Y');
        $kodeskpd = $request->kodeskpd;
        $bulan = $request->bulan ?? date('n');

        $data = collect(DB::select("SELECT * FROM transaksi.get_target_keu_kumulatif_bulan(?, ?, ?)", [$tahun, $kodeskpd, $bulan]));

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addColumn('pagu', function ($item) {
                    return \moneyFormat($item->pagu);
                })
                ->addColumn('pagu_p', function ($item) {
                    return \moneyFormat($item->pagu_p);
                })
                ->addColumn('target_kumulatif', function ($item) {
                    return \moneyFormat($item->target_kumulatif);
                })
                ->addColumn('target_kumulatif_pr', function ($item) {
                    $pagu = $item->pagu_p > 0 ? $item->pagu_p : $item->pagu;
                    return $pagu > 0 ? \moneyFormat(($item->target_kumulatif / $pagu) * 100) : '0,00';
                })
                ->addColumn('deviasi_rp', function ($item) {
                    return \moneyFormat($item->sisa_target);
                })
                ->addColumn('deviasi_pr', function ($item) {
                    $pagu = $item->pagu_p > 0 ? $item->pagu_p : $item->pagu;
                    $persen = $pagu > 0 ? ($item->target_kumulatif / $pagu) * 100 : 0;
                    return \moneyFormat(100 - $persen);
                })
                ->make(true);
        }

        // Return a view for modal or new page if not ajax
        // We will likely just use ajax for a modal in index.
    }
}
