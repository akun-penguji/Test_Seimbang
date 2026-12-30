<?php

namespace App\Http\Controllers\Pekerjaan\RencanaKeuangan;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class RencanaKeuanganController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        // $this->middleware('permission:pekerjaan.rencana-keuangan');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Input Anggaran Keuangan'         => null
        ]);

        return view('pekerjaan.rencana_keuangan.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $where = collect([
            'sk.kodeskpd'        => $request->kodeskpd,
            'sk.kodebidang'      => $request->kodeprogram ? Str::substr($request->kodeprogram, 0, 4) : null,
            'sk.kodeprogram'     => $request->kodeprogram,
            'sk.kodekegiatan'    => $request->kodekegiatan,
            'sk.kodesubkegiatan' => $request->kodesubkegiatan,
        ])->filter()->all();

        $data = DB::table('master.subkegiatan as sk')
            ->select(
                "sk.tahun",
                "sk.kodeskpd",
                "s.uraiskpd",
                "sk.kodebidang",
                "b.uraibidang",
                "sk.kodeprogram",
                "p.uraiprogram",
                "sk.kodekegiatan",
                "k.uraikegiatan",
                "sk.kodesubkegiatan",
                "sk.uraisubkegiatan",
                "bsk.pagu",
                "bsk.pagu_p",

                "rk.angkas_1","rk.angkas_2","rk.angkas_3","rk.angkas_4","rk.angkas_5","rk.angkas_6",
                "rk.angkas_7","rk.angkas_8","rk.angkas_9","rk.angkas_10","rk.angkas_11","rk.angkas_12",

                "rk.realkeu_1","rk.realkeu_2","rk.realkeu_3","rk.realkeu_4","rk.realkeu_5","rk.realkeu_6",
                "rk.realkeu_7","rk.realkeu_8","rk.realkeu_9","rk.realkeu_10","rk.realkeu_11","rk.realkeu_12",

                "rk.targetfis_1","rk.targetfis_2","rk.targetfis_3","rk.targetfis_4","rk.targetfis_5","rk.targetfis_6",
                "rk.targetfis_7","rk.targetfis_8","rk.targetfis_9","rk.targetfis_10","rk.targetfis_11","rk.targetfis_12",

                "rk.realfis_1","rk.realfis_2","rk.realfis_3","rk.realfis_4","rk.realfis_5","rk.realfis_6",
                "rk.realfis_7","rk.realfis_8","rk.realfis_9","rk.realfis_10","rk.realfis_11","rk.realfis_12"
            )
            ->join('master.skpd as s', function($join){
                $join->on('s.tahun', 'sk.tahun');
                $join->on('s.kodeskpd', 'sk.kodeskpd');
            })
            ->join('master.bidang as b', function($join){
                $join->on('b.tahun', 'sk.tahun');
                $join->on('b.kodebidang', 'sk.kodebidang');
            })
            ->join('master.program as p', function($join){
                $join->on('p.tahun', 'sk.tahun');
                $join->on('p.kodeskpd', 'sk.kodeskpd');
                $join->on('p.kodebidang', 'sk.kodebidang');
                $join->on('p.kodeprogram', 'sk.kodeprogram');
            })
            ->join('master.kegiatan as k', function($join){
                $join->on('k.tahun', 'sk.tahun');
                $join->on('k.kodeskpd', 'sk.kodeskpd');
                $join->on('k.kodebidang', 'sk.kodebidang');
                $join->on('k.kodeprogram', 'sk.kodeprogram');
                $join->on('k.kodekegiatan', 'sk.kodekegiatan');
            })
            ->join('transaksi.view_belanja_sk as bsk', function($join){
                $join->on('bsk.tahun', 'sk.tahun');
                $join->on('bsk.kodeskpd', 'sk.kodeskpd');
                $join->on('bsk.kodebidang', 'sk.kodebidang');
                $join->on('bsk.kodeprogram', 'sk.kodeprogram');
                $join->on('bsk.kodekegiatan', 'sk.kodekegiatan');
                $join->on('bsk.kodesubkegiatan', 'sk.kodesubkegiatan');
            })
            ->leftJoin('transaksi.rencana_keuangan as rk', function($join){
                $join->on('rk.tahun', 'sk.tahun');
                $join->on('rk.kodeskpd', 'sk.kodeskpd');
                $join->on('rk.kodebidang', 'sk.kodebidang');
                $join->on('rk.kodeprogram', 'sk.kodeprogram');
                $join->on('rk.kodekegiatan', 'sk.kodekegiatan');
                $join->on('rk.kodesubkegiatan', 'sk.kodesubkegiatan');
            })
            ->whereIn('sk.kodeskpd', $this->aksesKegiatan('skpd'))
            ->whereIn('sk.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
            ->when($where, function ($query, $where) {
                foreach ($where as $column => $value) {
                    $query->where($column, $value);
                }
            })
            ->orderBy('sk.tahun')
            ->orderBy('sk.kodeskpd')
            ->orderBy('sk.kodebidang')
            ->orderBy('sk.kodeprogram')
            ->orderBy('sk.kodekegiatan')
            ->orderBy('sk.kodesubkegiatan');

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->get('search')['value']) {
                        $query->where(function($q) use ($search) {
                            $q->orWhere('sk.kodeskpd', 'ILIKE', $search)
                            ->orWhere('s.uraiskpd', 'ILIKE', $search)
                            ->orWhere('sk.kodebidang', 'ILIKE', $search)
                            ->orWhere('b.uraibidang', 'ILIKE', $search)
                            ->orWhere('sk.kodeprogram', 'ILIKE', $search)
                            ->orWhere('p.uraiprogram', 'ILIKE', $search)
                            ->orWhere('sk.kodekegiatan', 'ILIKE', $search)
                            ->orWhere('k.uraikegiatan', 'ILIKE', $search)
                            ->orWhere('sk.kodesubkegiatan', 'ILIKE', $search)
                            ->orWhere('sk.uraisubkegiatan', 'ILIKE', $search)
                            ->orWhereRaw('CAST(bsk.pagu AS TEXT) ILIKE ?', [$search])
                            ->orWhereRaw('CAST(bsk.pagu_p AS TEXT) ILIKE ?', [$search]);
                        });
                    }
                })
                ->addColumn('id', function ($row) {
                    $kode = implode('|', [$row->tahun, $row->kodeskpd, $row->kodebidang, $row->kodeprogram, $row->kodekegiatan, $row->kodesubkegiatan]);
                    return encrypt($kode);
                })
                ->addColumn('uraiskpd_str', fn($item) => "{$item->kodeskpd}. {$item->uraiskpd}")
                ->addColumn('uraibidang_str', fn($item) => "{$item->kodebidang}. {$item->uraibidang}")
                ->addColumn('uraiprogram_str', fn($item) => "{$item->kodeprogram}. {$item->uraiprogram}")
                ->addColumn('uraikegiatan_str', fn($item) => "{$item->kodekegiatan}. {$item->uraikegiatan}")
                ->addColumn('uraisubkegiatan_str', fn($item) => "{$item->kodesubkegiatan}. {$item->uraisubkegiatan}")
                ->addColumn('angkas', function($row){
                    $out = [];
                    for ($i=1; $i<=12; $i++) {
                        $out[$i] = (float) ($row->{'angkas_'.$i} ?? 0);
                    }
                    return $out;
                })
                ->addColumn('angkas_akumulate', function($row){
                    $akum = []; $total = 0;
                    for ($i=1; $i<=12; $i++) {
                        $total += (float) ($row->{'angkas_'.$i} ?? 0);
                        $akum[$i] = (float) $total;
                    }
                    return $akum;
                })
                ->addColumn('angkas_akumulate_pr', function($row){
                    $akum = 0; $pr = []; $pagu_p = (float) ($row->pagu_p ?? 0);
                    for ($i=1; $i<=12; $i++) {
                        $akum += (float) ($row->{'angkas_'.$i} ?? 0);
                        $pr[$i] = $pagu_p > 0 ? round(($akum / $pagu_p) * 100, 2) : 0.0;
                    }
                    return $pr;
                })
                ->addColumn('realkeu', function($row){
                    $out = [];
                    for ($i=1; $i<=12; $i++) {
                        $out[$i] = (float) ($row->{'realkeu_'.$i} ?? 0);
                    }
                    return $out;
                })
                ->addColumn('targetfis', function($row){
                    $out = [];
                    for ($i=1; $i<=12; $i++) {
                        $v = (float) ($row->{'targetfis_'.$i} ?? 0);
                        $out[$i] = max(0, min(100, $v));
                    }
                    return $out;
                })
                ->addColumn('realfis', function($row){
                    $out = [];
                    for ($i=1; $i<=12; $i++) {
                        $v = (float) ($row->{'realfis_'.$i} ?? 0);
                        $out[$i] = max(0, min(100, $v));
                    }
                    return $out;
                })
                ->addColumn('pagu_terpakai', function($row){
                    $total = 0;
                    for ($i=1; $i<=12; $i++) $total += (float) ($row->{'angkas_'.$i} ?? 0);
                    return (float) $total;
                })
                ->addColumn('pagu_sisa', function($row){
                    $total = 0;
                    for ($i=1; $i<=12; $i++) $total += (float) ($row->{'angkas_'.$i} ?? 0);
                    $pagu_p = (float) ($row->pagu_p ?? 0);
                    return max(0, $pagu_p - $total);
                })

                ->addColumn('action', function ($item) {
                    $kode = implode('|', [$item->tahun, $item->kodeskpd, $item->kodebidang, $item->kodeprogram, $item->kodekegiatan, $item->kodesubkegiatan]);
                    $route_angkas = route('pekerjaan.rencana-keuangan.list-angkas', encrypt($kode));
                    $route_update = route('pekerjaan.rencana-keuangan.update', encrypt($kode));

                    $action  = "<div class='badge-icon'><div class='dropdown d-inline-block'>";
                    $action .= "<a class='nav-link dropdown-toggle arrow-none' id='dLabel3' data-bs-toggle='dropdown' href='javascript:void(0)' role='button' aria-haspopup='false' aria-expanded='false'>";
                    $action .= "<i class='fa fa-ellipsis-h text-dark'></i></a>";
                    $action .= "<div class='dropdown-menu' aria-labelledby='dLabel3'>";
                    $action .= "<a class='dropdown-item' href='javascript:void(0)' id='input_angkas' data-url_1='" . $route_angkas . "' data-url_2='" . $route_update . "'>";
                    $action .= "<b class='fas fa-pencil-alt'></b> Input Anggaran Keuangan</a>";
                    $action .= "</div></div></div>";

                    return $action;
                })
                ->removeColumn([
                    'angkas_1','angkas_2','angkas_3','angkas_4','angkas_5','angkas_6',
                    'angkas_7','angkas_8','angkas_9','angkas_10','angkas_11','angkas_12',

                    'realkeu_1','realkeu_2','realkeu_3','realkeu_4','realkeu_5','realkeu_6',
                    'realkeu_7','realkeu_8','realkeu_9','realkeu_10','realkeu_11','realkeu_12',

                    'targetfis_1','targetfis_2','targetfis_3','targetfis_4','targetfis_5','targetfis_6',
                    'targetfis_7','targetfis_8','targetfis_9','targetfis_10','targetfis_11','targetfis_12',

                    'realfis_1','realfis_2','realfis_3','realfis_4','realfis_5','realfis_6',
                    'realfis_7','realfis_8','realfis_9','realfis_10','realfis_11','realfis_12',
                ])
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function listAngakas(Request $request, $kode)
    {
        try {
            [$tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan] = explode('|', decrypt($kode));

            $rencana_keu = DB::table('transaksi.rencana_keuangan')
                ->where(compact('tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan', 'kodesubkegiatan'))
                ->first();

            if (!$rencana_keu) {
                DB::table('transaksi.rencana_keuangan')->insert([
                    'tahun'           => $tahun,
                    'kodeskpd'        => $kodeskpd,
                    'kodebidang'      => $kodebidang,
                    'kodeprogram'     => $kodeprogram,
                    'kodekegiatan'    => $kodekegiatan,
                    'kodesubkegiatan' => $kodesubkegiatan,
                    'last_update'     => now()
                ]);
                $rencana_keu = DB::table('transaksi.rencana_keuangan')
                    ->where(compact('tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan', 'kodesubkegiatan'))
                    ->first();
            }

            $belanja = DB::table('transaksi.view_belanja_sk')
                ->where(compact('tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan', 'kodesubkegiatan'))
                ->first();

            $pagu_p = (float) ($belanja->pagu_p ?? 0);
            $bulan = $this->loadBulan();

            $angkas = $realkeu = $targetfis = $realfis = $angkas_akumulate = $angkas_akumulate_pr = [];
            $total = 0;

            foreach ($bulan as $i => $nama) {
                $nilai = (float) ($rencana_keu->{'angkas_' . $i} ?? 0);
                $total += $nilai;

                $angkas[$i] = (float) $nilai;
                $angkas_akumulate[$i] = (float) $total;
                $angkas_akumulate_pr[$i] = (float) ($pagu_p > 0 ? round(($total / $pagu_p) * 100, 2) : 0);

                $realkeu[$i] = (float) ($rencana_keu->{'realkeu_' . $i} ?? 0);
                $targetfis[$i] = (float) ($rencana_keu->{'targetfis_' . $i} ?? 0);
                $realfis[$i] = (float) ($rencana_keu->{'realfis_' . $i} ?? 0);
            }

            $belanja->pagu_terpakai = $total;
            $belanja->pagu_sisa = max(0, $pagu_p - $total);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data retrieved successfully',
                'data'    => compact('belanja', 'bulan', 'angkas', 'angkas_akumulate', 'angkas_akumulate_pr', 'realkeu', 'targetfis', 'realfis')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan dalam pencarian data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $kode)
    {
        DB::beginTransaction();
        try {
            $kode = decrypt($kode);
            [
                $tahun, $kodeskpd, $kodebidang, $kodeprogram, 
                $kodekegiatan, $kodesubkegiatan
            ] = explode('|', $kode);
    
            $totalinputpagu = array_sum(array_map('decimalFormat', $request->angkas));
            $pekerjaan = DB::table('transaksi.view_belanja_sk')
                ->select('pagu', 'pagu_p')
                ->where([
                    'tahun' => $tahun,
                    'kodeskpd' => $kodeskpd,
                    'kodebidang' => $kodebidang,
                    'kodeprogram' => $kodeprogram,
                    'kodekegiatan' => $kodekegiatan,
                    'kodesubkegiatan' => $kodesubkegiatan
                ])->first();
    
            if ($totalinputpagu > $pekerjaan->pagu_p) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Target Keuangan Melebihi Pagu Paket'
                ]);
            }

            $update_data = [
                'last_update' => now()
            ];

            foreach (range(1, 12) as $i) {
                $update_data["angkas_$i"] = decimalFormat($request->angkas[$i-1]);
                $update_data["realkeu_$i"] = decimalFormat($request->realkeu[$i-1]);
                $update_data["targetfis_$i"] = floatval($request->targetfis[$i-1]);
                $update_data["realfis_$i"] = floatval($request->realfis[$i-1]);
            }
    
            DB::table('transaksi.rencana_keuangan')
                ->where([
                    'tahun' => $tahun,
                    'kodeskpd' => $kodeskpd,
                    'kodebidang' => $kodebidang,
                    'kodeprogram' => $kodeprogram,
                    'kodekegiatan' => $kodekegiatan,
                    'kodesubkegiatan' => $kodesubkegiatan
                ])
                ->update($update_data);
    
            DB::commit();
    
            // Clear cache and optimize
            Artisan::call('optimize:clear');
            Cache::flush();
    
            return response()->json([
                'status' => 'success',
                'message' => 'Rencana Keuangan Berhasil Diupdate'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => 'Rencana Keuangan Gagal Diupdate'
            ]);
        }
    }

}
