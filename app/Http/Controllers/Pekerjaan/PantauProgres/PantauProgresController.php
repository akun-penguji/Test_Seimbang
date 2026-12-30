<?php

namespace App\Http\Controllers\Pekerjaan\PantauProgres;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class PantauProgresController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Pantau Progres'         => null
        ]);

        $tahun = Session::get('tahun') ?? date('Y');
        $tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');
        $kondisi = tgl_indo($tanggal);

        return view('pekerjaan.pantau_progres.index', compact('breadcrumb', 'kondisi'));
    }

    // public function data(Request $request)
    // {
    //     $tahun = Session::get('tahun');
    //     $rekening = $request->koderekening;
    //     $tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');

    //     $bulan = (int) date('m', strtotime($tanggal));

    //     $data = collect(
    //         DB::select("
    //             SELECT b.*, ka.urai as k_asisten_urai, ka.id as k_asisten_id
    //             FROM bappeda_1_v2(:tahun, :rekening, :tanggal) b
    //             JOIN master.skpd s ON s.uraiskpd = b.uraiskpd AND s.tahun = :tahun2
    //             LEFT JOIN master.k_asisten ka ON ka.id = s.k_asisten
    //         ", 
    //             [
    //                 'tahun'     => $tahun,
    //                 'tahun2'    => $tahun,
    //                 'rekening'  => $rekening,
    //                 'tanggal'   => $tanggal
    //             ]
    //         )
    //     )->whereIn('kodeskpd', $this->aksesKegiatan('skpd'));

    //     if ($request->asisten) {
    //         $data = $data->where('k_asisten_id', $request->asisten);
    //     }

    //     if ($request->ajax()) {
    //         return Datatables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('urai', function ($item) {
    //                 return $item->kodeskpd . ' - ' . $item->uraiskpd;
    //             })
    //             ->addColumn('pagu', function ($item) {
    //                 return moneyFormat($item->pagu);
    //             })
    //             ->addColumn('pagu_p', function ($item) {
    //                 return moneyFormat($item->pagu_p);
    //             })
    //             ->addColumn('real_keu', function ($item) {
    //                 return moneyFormat($item->real_keu);
    //             })
    //             ->addColumn('real_keu_pr', function ($item) {
    //                 return persenFormat($item->real_keu_pr);
    //             })
    //             ->addColumn('bobot', function ($item) {
    //                 return persenFormat($item->bobot);
    //             })
    //             ->addColumn('real_fis', function ($item) {
    //                 return persenFormat($item->real_fis);
    //             })
    //             ->addColumn('real_fis_ttb', function ($item) {
    //                 return persenFormat($item->real_fis_ttb);
    //             })
    //             ->addColumn('deviasi_keu', function ($item) {
    //                 return 0;
    //             })
    //             ->addColumn('deviasi_fis', function ($item) {
    //                 return 0;
    //             })
    //             ->addColumn('kendala_solusi', function ($item) {
    //                 return '<button type="button" class="btn btn-sm btn-info btn-kendala" data-kodeskpd="'.$item->kodeskpd.'" data-uraiskpd="'.htmlspecialchars($item->uraiskpd, ENT_QUOTES).'" title="Lihat Kendala & Solusi"><i class="fas fa-info-circle"></i> Info</button>';
    //             })
    //             ->addColumn('lb_realkeu_pr', function ($item) {
    //                 if ($item->real_keu_pr >= 80) {
    //                     return 'Realisasi Keuangan Antara 80% s/d 100%';
    //                 } elseif ($item->real_keu_pr >= 50) {
    //                     return 'Realisasi Keuangan Antara 50% s/d 80%';
    //                 } else {
    //                     return 'Realisasi Keuangan Antara 0% s/d 50%';
    //                 }
    //             })
    //             ->addColumn('lb_realfisik_ttb', function ($item) {
    //                 if ($item->real_fis >= 80) {
    //                     return 'Realisasi Fisik Antara 80% s/d 100%';
    //                 } elseif ($item->real_fis >= 50) {
    //                     return 'Realisasi Fisik Antara 50% s/d 80%';
    //                 } else {
    //                     return 'Realisasi Fisik Antara 0% s/d 50%';
    //                 }
    //             })
    //             ->addColumn('k_asisten_urai', function ($item) {
    //                 return $item->k_asisten_urai ?? 'Tanpa Asisten';
    //             })
    //             ->rawColumns(['kendala_solusi'])
    //             ->make(true);
    //     }
    // }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');
        $rekening = $request->koderekening;
        $tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');

        $bulan = (int) date('m', strtotime($tanggal));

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
                LEFT JOIN transaksi.v_target_keu_skpd vtk ON vtk.kodeskpd = b.kodeskpd AND vtk.tahun = :tahun3
            ", 
                [
                    'tahun'     => $tahun,
                    'tahun2'    => $tahun,
                    'tahun3'    => $tahun,
                    'rekening'  => $rekening,
                    'tanggal'   => $tanggal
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
                    return moneyFormat($item->pagu);
                })
                ->addColumn('pagu_p', function ($item) {
                    return moneyFormat($item->pagu_p);
                })
                ->addColumn('target_keu', function ($item) {
                    return moneyFormat($item->target_keu);
                })
                ->addColumn('target_keu_pr', function ($item) {
                    $pr = $item->pagu_p > 0 ? ($item->target_keu / $item->pagu_p) * 100 : 0;
                    return persenFormat($pr);
                })
                ->addColumn('real_keu', function ($item) {
                    return moneyFormat($item->real_keu);
                })
                ->addColumn('real_keu_pr', function ($item) {
                    return persenFormat($item->real_keu_pr);
                })
                ->addColumn('bobot', function ($item) {
                    return persenFormat($item->bobot);
                })
                ->addColumn('target_fis', function ($item) {
                    return persenFormat($item->target_fis);
                })
                ->addColumn('target_fis_ttb', function ($item) {
                    return persenFormat($item->target_fis_ttb);
                })
                ->addColumn('real_fis', function ($item) {
                    return persenFormat($item->real_fis);
                })
                ->addColumn('real_fis_ttb', function ($item) {
                    return persenFormat($item->real_fis_ttb);
                })
                ->addColumn('deviasi_keu', function ($item) {
                    $target_keu_pr = $item->pagu_p > 0 ? ($item->target_keu / $item->pagu_p) * 100 : 0;
                    return persenFormat($item->real_keu_pr - $target_keu_pr);
                })
                ->addColumn('deviasi_fis', function ($item) {
                    return persenFormat($item->real_fis - $item->target_fis);
                })
                ->addColumn('kendala_solusi', function ($item) {
                    return '<button type="button" class="btn btn-sm btn-info btn-kendala" data-kodeskpd="'.$item->kodeskpd.'" data-uraiskpd="'.htmlspecialchars($item->uraiskpd, ENT_QUOTES).'" title="Lihat Kendala & Solusi"><i class="fas fa-info-circle"></i> Info</button>';
                })
                ->addColumn('lb_realkeu_pr', function ($item) {
                    if ($item->real_keu_pr >= 80) {
                        return 'Realisasi Keuangan Antara 80% s/d 100%';
                    } elseif ($item->real_keu_pr >= 50) {
                        return 'Realisasi Keuangan Antara 50% s/d 80%';
                    } else {
                        return 'Realisasi Keuangan Antara 0% s/d 50%';
                    }
                })
                ->addColumn('lb_realfisik_ttb', function ($item) {
                    if ($item->real_fis >= 80) {
                        return 'Realisasi Fisik Antara 80% s/d 100%';
                    } elseif ($item->real_fis >= 50) {
                        return 'Realisasi Fisik Antara 50% s/d 80%';
                    } else {
                        return 'Realisasi Fisik Antara 0% s/d 50%';
                    }
                })
                ->addColumn('k_asisten_urai', function ($item) {
                    return $item->k_asisten_urai ?? 'Tanpa Asisten';
                })
                ->rawColumns(['kendala_solusi'])
                ->make(true);
        }
    }

}
