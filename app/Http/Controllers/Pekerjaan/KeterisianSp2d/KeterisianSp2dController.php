<?php

namespace App\Http\Controllers\Pekerjaan\KeterisianSp2d;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;

class KeterisianSp2dController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Monitoring Keterisian SP2D'         => null
        ]);

        return view('pekerjaan.keterisian_sp2d.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');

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

        $data = DB::table('transaksi.view_jurnalrincian_monitor')
                ->where('tahun', $tahun)
                ->whereIn('kodeskpd', $aksesSKPD)
                ->get();

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()     
                ->rawColumns([])
                ->make(true);
        }
    }
}
