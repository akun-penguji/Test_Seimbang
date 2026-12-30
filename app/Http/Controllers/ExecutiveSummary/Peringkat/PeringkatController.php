<?php

namespace App\Http\Controllers\ExecutiveSummary\Peringkat;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use PDO;

class PeringkatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Peringkat'         => null
        ]);

        return view('executive_summary.peringkat.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');
        $rekening = 5;
        $type = $request->type;
        $tingkat = $request->tingkat ?? 'skpd';
        $asisten = $request->asisten;
        $tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');
        $name = '';

        if ($asisten) {
            $data = collect(
                DB::select("
                    SELECT b.uraiskpd, b.real_keu_pr, b.real_fis 
                    FROM bappeda_1(:tahun, :rekening, :tanggal) b
                    JOIN master.skpd s ON s.uraiskpd = b.uraiskpd AND s.tahun = :tahun2
                    JOIN master.k_asisten ka ON ka.id = s.k_asisten
                    WHERE ka.urai = :asisten
                ", 
                    [
                        'tahun'     => $tahun,
                        'tahun2'    => $tahun,
                        'rekening'  => $rekening,
                        'tanggal'   => $tanggal,
                        'asisten'   => $asisten
                    ]
                )
            );
        } elseif ($tingkat == 'asisten') {
            $data = collect(
                DB::select("
                    SELECT ka.urai as uraiskpd, AVG(b.real_keu_pr) as real_keu_pr, AVG(b.real_fis) as real_fis
                    FROM bappeda_1(:tahun, :rekening, :tanggal) b
                    JOIN master.skpd s ON s.uraiskpd = b.uraiskpd AND s.tahun = :tahun2
                    JOIN master.k_asisten ka ON ka.id = s.k_asisten
                    GROUP BY ka.urai
                ", 
                    [
                        'tahun'     => $tahun,
                        'tahun2'    => $tahun,
                        'rekening'  => $rekening,
                        'tanggal'   => $tanggal
                    ]
                )
            );
        } else {
            $data = collect(
                DB::select("SELECT uraiskpd, real_keu_pr, real_fis FROM bappeda_1(:tahun, :rekening, :tanggal)", 
                    [
                        'tahun'     => $tahun,
                        'rekening'  => $rekening,
                        'tanggal'   => $tanggal
                    ]
                )
            );
        }

        if ($type == 'realkeu') {
            $data = $data->sortBy('real_keu_pr');
            $name .= "Realisasi Keuangan";
        }

        if ($type == 'realfis') {
            $data = $data->sortBy('real_fis');
            $name .= "Realisasi Fisik";
        }

        if ($asisten) {
            $name .= " - Khusus " . $asisten;
        } elseif ($tingkat == 'asisten') {
            $name .= " (Rata-Rata Tingkat Asisten)";
        }

        $data = $data->values()->map(function($item) use (&$type, $tingkat){
            $result = [
                'uraiskpd'      => $item->uraiskpd
            ];

            if ($type == 'realkeu' || $type == 'realfis') {
                $field = ($type == 'realkeu') ? 'real_keu_pr' : 'real_fis';
                $result['persentase'] = (float)number_format($item->$field, 2);
                
                if ($item->$field >= 80) {
                    $result['color'] = 'darkgreen';
                } elseif ($item->$field >= 50) {
                    $result['color'] = 'darkorange';
                } else {
                    $result['color'] = 'darkred';
                }
            }          

            return $result;
        });

        return response()->json([
            'status'        => 'success',
            'message'       => 'Data retrieved successfully',
            'data'          => [
                'name'      => $name,
                'list'      => $data,
                'chart'     => [
                    'name'  => $name,
                    'label' => $data->pluck('uraiskpd')->reverse()->values(),
                    'value' => $data->pluck('persentase')->reverse()->values(),
                    'color' => $data->pluck('color')->reverse()->values()
                ]
            ]
        ]);
    }

}
