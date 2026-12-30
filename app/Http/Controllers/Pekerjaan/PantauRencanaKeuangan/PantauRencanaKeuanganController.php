<?php

namespace App\Http\Controllers\Pekerjaan\PantauRencanaKeuangan;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class PantauRencanaKeuanganController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:pekerjaan.pantau-rencana-keuangan');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Pantau Anggaran Keuangan'         => null
        ]);

        return view('pekerjaan.pantau_rencana_keuangan.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $tahun = $request->tahun ?? session('tahun');
        $bulan = (int) ($request->bulan ?? 12);

        $rows = DB::select(
            'SELECT * FROM rpt.lap_real_keu_fis_manual(?, ?)',
            [$tahun, $bulan]
        );

        $data = collect($rows)
            ->whereIn('kodeskpd', $this->aksesKegiatan('skpd'))
            ->values();

        return DataTables::of($data)
            ->addIndexColumn()
            ->filter(function ($instance) use ($request) {
                $search = $request->get('search')['value'] ?? null;
                if ($search) {
                    $search = Str::lower($search);
                    $instance->collection = $instance->collection->filter(function ($row) use ($search) {
                        $haystack = Str::lower(
                            $row->kodeskpd . ' ' .
                            $row->uraian_skpd
                        );

                        return Str::contains($haystack, $search)
                            || Str::contains((string) $row->anggaran, $search)
                            || Str::contains((string) $row->rencana_keu, $search)
                            || Str::contains((string) $row->realisasi_keu, $search);
                    })->values();
                }
            })
            ->addColumn('uraiskpd_str', function ($item) {
                return "{$item->kodeskpd}. {$item->uraian_skpd}";
            })
            ->addColumn('pagu', fn($row) => (float) ($row->anggaran ?? 0))
            ->addColumn('rencana_keu', fn($row) => (float) ($row->rencana_keu ?? 0))
            ->addColumn('realisasi_keu', fn($row) => (float) ($row->realisasi_keu ?? 0))
            ->addColumn('rencana_keu_pr', fn($row) => (float) ($row->rencana_keu_pr ?? 0))
            ->addColumn('realisasi_keu_pr', fn($row) => (float) ($row->realisasi_keu_pr ?? 0))
            ->addColumn('deviasi_keu', fn($row) => (float) ($row->deviasi_keu ?? 0))
            ->addColumn('rencana_fis', fn($row) => (float) ($row->rencana_fis ?? 0))
            ->addColumn('realisasi_fis', fn($row) => (float) ($row->realisasi_fis ?? 0))
            ->addColumn('deviasi_fis', fn($row) => (float) ($row->deviasi_fis ?? 0))
            ->rawColumns(['action'])
            ->make(true);
    }

}
