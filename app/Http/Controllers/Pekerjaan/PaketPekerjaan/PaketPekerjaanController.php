<?php

namespace App\Http\Controllers\Pekerjaan\PaketPekerjaan;

use Exception;
use App\Helpers\QrisHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Master\Tag\Tag;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Master\Sumberdana\Sumberdana;
use App\Models\Master\Jenispengadaan\Jenispengadaan;
use App\Models\Master\Metodepengadaan\Metodepengadaan;
use App\Models\Pekerjaan\PaketPekerjaan\PaketPekerjaan;
use App\Models\Pekerjaan\PaketPekerjaan\PaketPelaksanaan;
use App\Models\Pekerjaan\PaketPekerjaan\PaketPenyelesaian;
use App\Models\Pekerjaan\ProgramPrioritas\ProgramPrioritas;

class PaketPekerjaanController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:pekerjaan.paket', ['only' => ['index', 'getskpd', 'getprogram', 'getkegiatan', 'getsubkegiatan', 'getjenispengadaan', 'getmetodepengadaan', 'getsumberdana', 'getProvinsi', 'getKabkot', 'getTag', 'data', 'getRekening']]);
        $this->middleware('permission:pekerjaan.paket.store', ['only' => ['store']]);
        $this->middleware('permission:pekerjaan.paket.update', ['only' => ['update']]);
        $this->middleware('permission:pekerjaan.paket.detail', ['only' => ['detail']]);
        $this->middleware('permission:pekerjaan.paket.qrcode-paket', ['only' => ['qrcode_paket']]);
        $this->middleware('permission:pekerjaan.paket.progres-fisik-keuangan', ['only' => ['progres_fisik_keuangan', 'update_progres_fisik_keuangan']]);
        $this->middleware('permission:pekerjaan.paket.link-sp2d', ['only' => ['sp2d_belum_terhubung', 'sp2d_telah_terhubung', 'detail_sp2d_belum_terhubung', 'detail_sp2d_telah_terhubung', 'link_sp2d', 'unlink_sp2d']]);
        $this->middleware('permission:pekerjaan.paket.update-koordinat', ['only' => ['detail_koordinat', 'update_koordinat']]);
        $this->middleware('permission:pekerjaan.paket.list-dokumen-pendukung', ['only' => ['ListDokumenPendukung', 'UploadDokumenPendukung', 'DownloadDokumenPendukung', 'SinkronisasiDokumenPendukung']]);
        $this->middleware('permission:pekerjaan.paket.update-penyelesaian', ['only' => ['updatePenyelesaian', 'detailPenyelesaian']]);
        $this->middleware('permission:pekerjaan.paket.delete', ['only' => ['delete']]);
        $this->middleware('permission:pekerjaan.paket.pengaturan.update-rules', ['only' => ['rules_update']]);
    }

    // Load Halaman Paket pekerjaan
    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Paket Pekerjaan'         => null
        ]);

        $defaultProvinceCode = env('KODE_PROV');
        $defaultProvinceName = env('URAI_PROV');
        $defaultCityCode = env('KODE_KABKOT');
        $defaultCityName = env('URAI_KABKOT');

        return view('pekerjaan.paket_pekerjaan.index', compact('breadcrumb', 'defaultProvinceCode', 'defaultProvinceName', 'defaultCityCode', 'defaultCityName'));
    }

    // Load Filter atau Select option
    public function getskpd(Request $request)
    {
        $search = $request->get('q');
        $data = $this->skpd();

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraiskpd, $search) !== false ||
                       stripos($item->kodeskpd, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'kodeskpd'          => $item->kodeskpd,
                'uraiskpd'          => $item->uraiskpd,
                'singkat'           => $item->singkat
            ];
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function getprogram(Request $request)
    {
        $search = $request->get('q');
        $kodeskpd = $request->kodeskpd;

        $data = $this->program($kodeskpd);

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraiprogram, $search) !== false ||
                       stripos($item->kodeprogram, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'kodeskpd'          => $item->kodeskpd,
                'kodebidang'        => $item->kodebidang,
                'kodeprogram'       => $item->kodeprogram,
                'uraiprogram'       => $item->uraiprogram
            ];
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function getkegiatan(Request $request)
    {
        $search = $request->get('q');
        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;

        $data = $this->kegiatan($kodeskpd, $kodebidang, $kodeprogram);

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraikegiatan, $search) !== false ||
                       stripos($item->kodekegiatan, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'kodeskpd'          => $item->kodeskpd,
                'kodebidang'        => $item->kodebidang,
                'kodeprogram'       => $item->kodeprogram,
                'kodekegiatan'      => $item->kodekegiatan,
                'uraikegiatan'      => $item->uraikegiatan
            ];
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function getsubkegiatan(Request $request)
    {
        $search = $request->get('q');
        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;
        $kodekegiatan = $request->kodekegiatan;

        $data = $this->subkegiatan($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan);

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraisubkegiatan, $search) !== false ||
                       stripos($item->kodesubkegiatan, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'kodeskpd'          => $item->kodeskpd,
                'kodebidang'        => $item->kodebidang,
                'kodeprogram'       => $item->kodeprogram,
                'kodekegiatan'      => $item->kodekegiatan,
                'kodesubkegiatan'   => $item->kodesubkegiatan,
                'uraisubkegiatan'   => $item->uraisubkegiatan
            ];
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function getjenispengadaan(Request $request)
    {
        $query = Jenispengadaan::query();

        if ($request->has('q') && !empty($request->q)) {
            $query->where('kodejenispengadaan', 'ilike', '%' . $request->q . '%')
                ->orWhere('uraijenispengadaan', 'ilike', '%' . $request->q . '%');
        }

        $data = $query->orderBy('kodejenispengadaan', 'asc')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ]);
    }

    public function getmetodepengadaan(Request $request)
    {
        $metodepengadaan = [];
        $query = Metodepengadaan::query();

        if ($request->has('q') && !empty($request->q)) {
            $query->where('kodemetodepengadaan', 'ilike', '%' . $request->q . '%')
                ->orWhere('uraimetodepengadaan', 'ilike', '%' . $request->q . '%');
        }

        $data = $query->orderBy('metodepengadaan', 'asc')
                ->orderBy('kodemetodepengadaan', 'asc')->get();

        $data = $data->map(function($item) use (&$metodepengadaan){
            if (!isset($metodepengadaan[$item->metodepengadaan])) {

				$metodepengadaan[$item->metodepengadaan] = [];
			}

			if ($item->keterangan){

				$metodepengadaan[$item->metodepengadaan]
					[$item->kodemetodepengadaan] =
						"$item->uraimetodepengadaan ($item->keterangan)";

			} else {

				$metodepengadaan[$item->metodepengadaan]
					[$item->kodemetodepengadaan] =
						$item->uraimetodepengadaan;
			}
        });
        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $metodepengadaan,
        ]);
    }

    public function getsumberdana(Request $request)
    {
        $query = Sumberdana::query();

        if ($request->has('q') && !empty($request->q)) {
            $query->where('kodesumberdana', 'ilike', '%' . $request->q . '%')
                ->orWhere('uraisumberdana', 'ilike', '%' . $request->q . '%');
        }

        $data = $query->where('set_input', true)->orderBy('kodesumberdana', 'asc')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ]);
    }

    public function getProvinsi(Request $request)
    {
        $searchTerm = $request->input('q');
        $query = DB::table('master.lokasi_prov');

        if ($searchTerm) {
            $query->where('uraiprov', 'ILIKE', '%' . $searchTerm . '%');
        }

        $data = $query->orderBy('kodeprov', 'asc')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ]);
    }

    public function getKabkot(Request $request)
    {
        $searchTerm = $request->input('q');
        $id_prov = $request->id_prov;

        $query = DB::table('master.lokasi_kabkot')->where('kodeprov', $id_prov);

        if ($searchTerm) {
            $query->where('uraikabkot', 'ILIKE', '%' . $searchTerm . '%');
        }

        $data = $query->orderBy('kodeprov', 'asc')
                ->orderBy('kodekabkot', 'asc')
                ->get();

        return response()->json([
            'status'        => 'success',
            'data'          => $data,
            'message'       => 'Data retrieved successfully',
        ]);
    }

    public function getKec(Request $request)
    {
        $searchTerm = $request->input('q');
        $id_prov = $request->id_prov;
        $id_kabkot = $request->id_kabkot;

        $query = DB::table('master.lokasi_kec')
                ->where('kodeprov', $id_prov)
                ->where('kodekabkot', $id_kabkot);

        if ($searchTerm) {
            $query->where('uraikec', 'ILIKE', '%' . $searchTerm . '%');
        }

        $data = $query->orderBy('kodeprov', 'asc')
                ->orderBy('kodekabkot', 'asc')
                ->orderBy('kodekec', 'asc')
                ->get();

        return response()->json([
            'status'        => 'success',
            'data'          => $data,
            'message'       => 'Data retrieved successfully',
        ]);
    }

    public function getTag(Request $request)
    {
        $data = Tag::select('id', 'group', 'uraian')->orderBy('group', 'asc')->orderBy('id', 'asc')->get();

        $formattedData = $data->groupBy('group')->map(function ($items, $group) {
            return [
                'text' => $group,
                'children' => $items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'text' => $item->uraian,
                    ];
                })->values()->toArray(),
            ];
        })->values()->toArray();

        return response()->json([
            'status'        => 'success',
            'data'          => $formattedData,
            'message'       => 'Data retrieved successfully',
        ]);
    }

    public function getIndiikator(Request $request)
    {
        $tahun = Session::get('tahun');
        $searchTerm = $request->input('q');

        $query = ProgramPrioritas::select(
                    'tahun',
                    'id',
                    'uraian'
                 )
                 ->where('tahun', $tahun);

        if ($searchTerm) {
            $query->where('uraian', 'ILIKE', '%' . $searchTerm . '%');
        }

        $data = $query->orderBy('id', 'asc')
                ->get();

        return response()->json([
            'status'        => 'success',
            'data'          => $data,
            'message'       => 'Data retrieved successfully',
        ]);
    }

    // Load Data Pekerjaan
    public function data(Request $request)
    {
        $tahun   = Session::get('tahun');
        $bulan   = $tahun < date('Y') ? 12 : (int)date('m');
        $tanggal = $tahun < date('Y')
            ? $tahun . '-12-31'
            : date('Y-m-d');

        $where = collect([
            'pekerjaan.kodeskpd' => $request->kodeskpd,
            'pekerjaan.kodebidang' => $request->kodeprogram ? Str::substr($request->kodeprogram, 0, 4) : null,
            'pekerjaan.kodeprogram' => $request->kodeprogram,
            'pekerjaan.kodekegiatan' => $request->kodekegiatan,
            'pekerjaan.kodesubkegiatan' => $request->kodesubkegiatan,
            'pekerjaan.kodejenispengadaan' => $request->jenispengadaan,
            'pekerjaan.kodemetodepengadaan' => $request->metodepengadaan,
            // 'pekerjaan.kodesumberdana' => $request->kodesumberdana,
        ])->filter()->all();

        $tagsJson = $request->tags
            ? json_encode(array_map(fn($id) => ['id' => (int)$id], $request->tags))
            : null;

        $subProgramPrioritas = DB::table('master.program as p')
            ->select(
                'p.tahun',
                'p.kodeskpd',
                'p.kodebidang',
                'p.kodeprogram',
                DB::raw("COALESCE(json_agg(ppd.id) FILTER (WHERE ppd.id IS NOT NULL), '[]') AS id_program_prioritas"),
                DB::raw("COALESCE(json_agg(ppd.uraian) FILTER (WHERE ppd.uraian IS NOT NULL), '[]') AS urai_program_prioritas")
            )
            ->leftJoin('master.map_program_prioritas_daerah as mppd', function ($join) {
                $join->on('p.tahun', '=', 'mppd.tahun')
                    ->on('p.kodeskpd', '=', 'mppd.kodeskpd')
                    ->on('p.kodebidang', '=', 'mppd.kodebidang')
                    ->on('p.kodeprogram', '=', 'mppd.kodeprogram');
            })
            ->leftJoin('master.program_prioritas_daerah as ppd', function ($join) {
                $join->on('ppd.id', '=', 'mppd.id_prioritas')
                    ->whereNull('ppd.deleted_at');
            })
            ->groupBy('p.tahun', 'p.kodeskpd', 'p.kodebidang', 'p.kodeprogram');

        $targetKeuCols = [];
        for ($i = 1; $i <= $bulan; $i++) {
            $targetKeuCols[] = "COALESCE(pr.targetkeu_{$i}, 0)";
        }
        $targetKeuKumulatif = implode(' + ', $targetKeuCols);

        $data = PaketPekerjaan::select(
                    'pekerjaan.tahun',
                    'pekerjaan.kodeskpd',
                    DB::raw("pekerjaan.kodeskpd||'. '||pekerjaan.uraiskpd AS uraiskpd"),
                    'pekerjaan.kodebidang',
                    DB::raw("pekerjaan.kodebidang||'. '||pekerjaan.uraibidang AS uraibidang"),
                    'pekerjaan.kodeprogram',
                    DB::raw("pekerjaan.kodeprogram||'. '||pekerjaan.uraiprogram AS uraiprogram"),
                    'pekerjaan.kodekegiatan',
                    DB::raw("pekerjaan.kodekegiatan||'. '||pekerjaan.uraikegiatan AS uraikegiatan"),
                    'pekerjaan.kodesubkegiatan',
                    DB::raw("pekerjaan.kodesubkegiatan||'. '||pekerjaan.uraisubkegiatan AS uraisubkegiatan"),
                    'pekerjaan.kodepekerjaan',
                    DB::raw("pekerjaan.kodepekerjaan||' - '||pekerjaan.uraipekerjaan AS uraipekerjaan"),
                    'pekerjaan.kode_rup',
                    's.id_rup',
                    'pekerjaan.pagu',
                    'pekerjaan.pagu_p',
                    'pekerjaan.kodejenispengadaan',
                    'pekerjaan.uraijenispengadaan',
                    DB::raw("
                        CASE metodepengadaan
                            WHEN 'PENYEDIA' THEN 'Penyedia'
                            WHEN 'SWA' THEN 'Swakelola'
                            ELSE 'Lainnya'
                        END AS metodepengadaan
                    "),
                    'pekerjaan.kodemetodepengadaan',
                    'pekerjaan.uraimetodepengadaan',
                    'pekerjaan.kodesumberdana',
                    'pekerjaan.uraisumberdana',
                    'pekerjaan.uraiprov',
                    'pekerjaan.uraikabkot',
                    'pekerjaan.detail_lokasi',
                    'pekerjaan.status_pdn',
                    'pekerjaan.nilai_pdn',
                    'pekerjaan.status_ukm',
                    'pekerjaan.status_proyekstrategis',
                    'pekerjaan.lokasi_b',
                    DB::raw("pr.realfisik_{$bulan} AS realfisik"),
                    DB::raw("COALESCE(pr.targetfisik_{$bulan}, 0) AS target_fisik"),
                    DB::raw("CASE WHEN pekerjaan.pagu > 0 THEN ROUND((({$targetKeuKumulatif}) / pekerjaan.pagu * 100)::numeric, 2) ELSE 0 END AS target_keuangan_pr"),
                    DB::raw("({$targetKeuKumulatif}) AS target_keuangan"),
                    DB::raw('coalesce(jr.jumlah,0) as realisasi_keuangan'),
                    DB::raw("subkeg.pagu AS sk_pagu"),
                    DB::raw("subkeg.pagupaket AS sk_pagu_digunakan"),
                    DB::raw("subkeg.sisa AS sk_pagu_sisa"),
                    DB::raw("subkeg.jumlahpaket AS sk_jumlahpaket"),
                    DB::raw("subkeg.targetfisik AS sk_targetfisik"),
                    DB::raw("subkeg.targetkeu AS sk_targetkeu"),
                    DB::raw("subkeg.targetkeu_pr AS sk_targetkeu_pr"),
                    DB::raw("subkeg.realfisik AS sk_realfisik"),
                    DB::raw("subkeg.realkeu AS sk_realkeu"),
                    DB::raw("subkeg.realkeu_pr AS sk_realkeu_pr"),
                    'pekerjaan.taggings',
                    'pekerjaan.paket_selesai',
                    'pekerjaan.jenis_integrasi',
                    'pekerjaan.kode_spse',
                    'pekerjaan.kode_epurchasing',
                    'pekerjaan.kode_epurchasingv6',
                    'pekerjaan.kode_pencatatan_non_tender',
                    'pekerjaan.kode_pencatatan_swakelola',
                    'program_prioritas.id_program_prioritas',
                    'program_prioritas.urai_program_prioritas',
                    'ppk.nama as ppk',
                    'pptk.nama as pptk',
                    'created.nama as created',
                    'updated.nama as updated',
                    'pekerjaan.created_at',
                    'pekerjaan.updated_at',
                    'dp.total_terisi as dok_terisi',
                    DB::raw('CASE WHEN pl.kodepekerjaan IS NOT NULL THEN 1 ELSE 0 END AS status_pelaksanaan'),
                    DB::raw('CASE WHEN ps.nomor_bap IS NOT NULL THEN 1 ELSE 0 END AS status_penyelesaian'),
                    DB::raw('CASE WHEN ps.nomor_bast IS NOT NULL THEN 1 ELSE 0 END AS status_serah_terima'),
                    DB::raw('CASE
                        WHEN (rpr.pagu_belanja - rpr.pagu_rekening) < 0
                        THEN true
                        ELSE false
                    END AS pagu_perlu_penyesuaian')
                )
                ->leftJoin(DB::raw("public.status_pemaketan_kegiatan_realisasi({$tahun}) as subkeg"), function($join) {
                    $join->on('pekerjaan.kodeskpd', '=', 'subkeg.kodeskpd');
                    $join->on('pekerjaan.kodebidang', '=', 'subkeg.kodebidang');
                    $join->on('pekerjaan.kodeprogram', '=', 'subkeg.kodeprogram');
                    $join->on('pekerjaan.kodekegiatan', '=', 'subkeg.kodekegiatan');
                    $join->on('pekerjaan.kodesubkegiatan', '=', 'subkeg.kodesubkegiatan');
                })
                ->leftJoin('transaksi.pekerjaan_realisasi as pr', function($join){
                    $join->on('pekerjaan.tahun', 'pr.tahun');
                    $join->on('pekerjaan.kodeskpd', 'pr.kodeskpd');
                    $join->on('pekerjaan.kodebidang', 'pr.kodebidang');
                    $join->on('pekerjaan.kodeprogram', 'pr.kodeprogram');
                    $join->on('pekerjaan.kodekegiatan', 'pr.kodekegiatan');
                    $join->on('pekerjaan.kodesubkegiatan', 'pr.kodesubkegiatan');
                    $join->on('pekerjaan.kodepekerjaan', 'pr.kodepekerjaan');
                })
                ->leftJoin('transaksi.view_ringkasan_pekerjaan_rekening as rpr', function($join){
                    $join->on('pekerjaan.tahun', 'rpr.tahun');
                    $join->on('pekerjaan.kodeskpd', 'rpr.kodeskpd');
                    $join->on('pekerjaan.kodebidang', 'rpr.kodebidang');
                    $join->on('pekerjaan.kodeprogram', 'rpr.kodeprogram');
                    $join->on('pekerjaan.kodekegiatan', 'rpr.kodekegiatan');
                    $join->on('pekerjaan.kodesubkegiatan', 'rpr.kodesubkegiatan');
                    $join->on('pekerjaan.kodepekerjaan', 'rpr.kodepekerjaan');
                })
                ->leftJoin(DB::raw("transaksi.jurnalrincian_pekerjaan_rekap({$tahun}, '{$tanggal}'::date, {$bulan}) as jr"), function($join) {
                    $join->on('pekerjaan.tahun', 'jr.tahun');
                    $join->on('pekerjaan.kodeskpd', 'jr.kodeskpd');
                    $join->on('pekerjaan.kodebidang', 'jr.kodebidang');
                    $join->on('pekerjaan.kodeprogram', 'jr.kodeprogram');
                    $join->on('pekerjaan.kodekegiatan', 'jr.kodekegiatan');
                    $join->on('pekerjaan.kodesubkegiatan', 'jr.kodesubkegiatan');
                    $join->on('pekerjaan.kodepekerjaan', 'jr.kodepekerjaan');
                })
                ->leftJoin(DB::raw("({$subProgramPrioritas->toSql()}) as program_prioritas"), function($join) use ($tahun) {
                    $join->on('pekerjaan.tahun', '=', 'program_prioritas.tahun')
                        ->on('pekerjaan.kodeskpd', '=', 'program_prioritas.kodeskpd')
                        ->on('pekerjaan.kodebidang', '=', 'program_prioritas.kodebidang')
                        ->on('pekerjaan.kodeprogram', '=', 'program_prioritas.kodeprogram');
                })
                ->leftJoin('tarik.sirup as s', function($join){
                    $join->on(DB::raw('s.id_rup::varchar'), DB::raw('pekerjaan.kode_rup::varchar'));
                    $join->on('s.tahun_anggaran', 'pekerjaan.tahun');
                })
                ->leftJoin('public.users as ppk', function($join){
                    $join->on('pekerjaan.kodeppk', 'ppk.id');
                })
                ->leftJoin('public.users as pptk', function($join){
                    $join->on('pekerjaan.kodepptk', 'pptk.id');
                })
                ->leftJoin('public.users as created', function($join){
                    $join->on('pekerjaan.created_by', 'created.id');
                })
                ->leftJoin('public.users as updated', function($join){
                    $join->on('pekerjaan.updated_by', 'updated.id');
                })
                ->leftJoin('transaksi.v_dokumen_pendukung_summary as dp', function($join){
                    $join->on('pekerjaan.tahun', 'dp.tahun');
                    $join->on('pekerjaan.kodeskpd', 'dp.kodeskpd');
                    $join->on('pekerjaan.kodebidang', 'dp.kodebidang');
                    $join->on('pekerjaan.kodeprogram', 'dp.kodeprogram');
                    $join->on('pekerjaan.kodekegiatan', 'dp.kodekegiatan');
                    $join->on('pekerjaan.kodesubkegiatan', 'dp.kodesubkegiatan');
                    $join->on('pekerjaan.kodepekerjaan', 'dp.kodepekerjaan');
                })
                ->leftJoin('transaksi.pekerjaan_pelaksanaan as pl', function($join){
                    $join->on('pekerjaan.tahun', 'pl.tahun');
                    $join->on('pekerjaan.kodeskpd', 'pl.kodeskpd');
                    $join->on('pekerjaan.kodebidang', 'pl.kodebidang');
                    $join->on('pekerjaan.kodeprogram', 'pl.kodeprogram');
                    $join->on('pekerjaan.kodekegiatan', 'pl.kodekegiatan');
                    $join->on('pekerjaan.kodesubkegiatan', 'pl.kodesubkegiatan');
                    $join->on('pekerjaan.kodepekerjaan', 'pl.kodepekerjaan');
                })
                ->leftJoin('transaksi.pekerjaan_penyelesaian as ps', function($join){
                    $join->on('pekerjaan.tahun', 'ps.tahun');
                    $join->on('pekerjaan.kodeskpd', 'ps.kodeskpd');
                    $join->on('pekerjaan.kodebidang', 'ps.kodebidang');
                    $join->on('pekerjaan.kodeprogram', 'ps.kodeprogram');
                    $join->on('pekerjaan.kodekegiatan', 'ps.kodekegiatan');
                    $join->on('pekerjaan.kodesubkegiatan', 'ps.kodesubkegiatan');
                    $join->on('pekerjaan.kodepekerjaan', 'ps.kodepekerjaan');
                })
                ->mergeBindings($subProgramPrioritas)
                ->where('pekerjaan.tahun', $tahun)
                ->where($where);

        $user = Auth::user();
        $roleData = $user->roles()->first();
        $userRole = $roleData ? $roleData->kegiatan : '';

        if ($userRole !== 'all') {
            $data = $data->whereIn('pekerjaan.kodeskpd', $this->aksesKegiatan('skpd'))
                         ->whereIn('pekerjaan.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'));
        }

        if ($request->filled('range_pagu')) {
            $range = explode(';', $request->range_pagu); // Pecah nilai "from;to"

            if (count($range) === 2) {
                $from = (int) $range[0];
                $to   = (int) $range[1];

                $data = $data->whereBetween('pekerjaan.pagu_p', [$from, $to]);
            }
        }
        
        if ($request->filled('kodesumberdana')) {
            $data = $data->whereRaw("
                EXISTS (
                    SELECT 1
                    FROM jsonb_array_elements_text(to_jsonb(string_to_array(pekerjaan.kodesumberdana, ';'))) AS kodesumberdana_json
                    WHERE kodesumberdana_json = '{$request->kodesumberdana}'
                )
            ");
        }

        if ($request->filled('indikator')) {
            $indikator = collect($request->indikator)->map(fn($v) => (int) $v)->toArray();

            $placeholders = implode(',', array_fill(0, count($indikator), '?'));

            $data->whereRaw("
                ARRAY[{$placeholders}]::int[] &&
                COALESCE(ARRAY(SELECT jsonb_array_elements_text(id_program_prioritas::jsonb)::int), ARRAY[]::int[])
            ", $indikator);
        }

        if ($request->filled('ppk')) {
            $data = $data->whereIn('pekerjaan.kodeppk', $request->ppk);
        }

        if ($request->filled('integrasi') && $request->integrasi != 'semua') {
            $data = $data->where('pekerjaan.jenis_integrasi', $request->integrasi);
        }

        if ($request->filled('status_paket') && $request->status_paket != 'semua') {
            $data = $data->where('pekerjaan.paket_selesai', $request->status_paket);
        }

        if ($tagsJson) {
            $tagsConditions = collect($request->tags)->map(function ($id) {
                return "pekerjaan.taggings @> " . DB::getPdo()->quote(json_encode([['id' => (int)$id]]));
            })->join(' OR ');

            $data = $data->whereRaw("($tagsConditions)");
        }

        $temuan = request()->input('temuan_data', []); // default: []

        if (in_array('pagu_subkegiatan', $temuan)) {
            $data = $data->where('subkeg.sisa', '<', 0);
        }

        if (in_array('pagu_paket', $temuan)) {
            $data = $data->whereRaw('(rpr.pagu_belanja - rpr.pagu_rekening) < 0');
        }

        if (in_array('kode_rup', $temuan)) {
            $data = $data->where("s.id_rup", null);
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($query) use ($request) {
                        if ($search = $request->get('search')['value']) {
                            $query->where(function ($q) use ($search) {
                                $q->where('pekerjaan.uraiskpd', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraibidang', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraiprogram', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraikegiatan', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraisubkegiatan', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraipekerjaan', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.kodepekerjaan', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.kode_rup', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.pagu_p', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraijenispengadaan', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraimetodepengadaan', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraisumberdana', 'ilike', "%{$search}%")
                                ->orWhere('pekerjaan.uraiskpd', 'ilike', "%{$search}%");
                            });
                        }
                    })
                    ->order(function ($query) use ($request) {
                        $order = $request->get('order');
                        $column = [
                            3 => ['pekerjaan.kodeskpd', 'pekerjaan.kodebidang', 'pekerjaan.kodeprogram', 'pekerjaan.kodekegiatan', 'pekerjaan.kodesubkegiatan', 'pekerjaan.kodepekerjaan', 'pekerjaan.uraipekerjaan'],
                            4 => 'pekerjaan.pagu_p'
                        ];

                        // Proses hanya jika ada permintaan pengurutan
                        if (!empty($order)) {
                            $columnIndex = $order[0]['column'];
                            $direction = $order[0]['dir'];

                            // Abaikan pengurutan untuk kolom indeks 0
                            if ($columnIndex == 0) {
                                // Jangan tambahkan pengurutan untuk indeks ini
                            } elseif (isset($column[$columnIndex])) {
                                $orderColumn = $column[$columnIndex];

                                // Jika kolom adalah array, gunakan urutan multi-kolom
                                if (is_array($orderColumn)) {
                                    foreach ($orderColumn as $col) {
                                        $query->orderBy($col, $direction);
                                    }
                                } else {
                                    $query->orderBy($orderColumn, $direction);
                                }
                            }
                        }
                    })
                    ->addColumn('realisasi_keuangan_pr', function ($item) {
                        return pembagian($item->realisasi_keuangan, $item->pagu_p) * 100;
                    })
                    ->addColumn('action', function ($item) {
                        return $this->_actionPaket($item);
                    }) 
                    ->addColumn('timeline', function ($item) {
                        return $this->_timelinePaket($item);
                    })
                    ->addColumn('lokasi_b', function ($item) {
                        return json_decode($item->lokasi_b, true);
                    })
                    ->addColumn('nilai_pdn_rp', function ($item) {
                        return ($item->nilai_pdn * $item->pagu_p) / 100;
                    })
                    ->addColumn('urai_program_prioritas', function ($item) {
                        return json_decode($item->urai_program_prioritas, true);
                    })
                    ->addColumn('taggings', function ($item) {
                        return collect(json_decode($item->taggings, true))
                            ->pluck('uraian')
                            ->map(fn($uraian) => '#' . $uraian)
                            ->implode(' ');
                    })
                    ->editColumn('kode_epurchasing_str', function ($row) {
                        $values = explode(';', $row->kode_epurchasing);
                        $list = collect($values)->take(3)->implode(', ');
                        $total = count($values);

                        return $total > 3 ? "$list, dan " . ($total - 3) . " lainnya" : $list;
                    })
                    ->editColumn('kode_epurchasingv6_str', function ($row) {
                        $values = explode(';', $row->kode_epurchasingv6);
                        $list = collect($values)->take(1)->implode(', ');
                        $total = count($values);

                        return $total > 1 ? "$list, dan " . ($total - 1) . " lainnya" : $list;
                    })
                    ->rawColumns(['timeline', 'action'])
                    ->make(true);
        }
    }

    // Validasi Action
    private function _actionPaket($data)
    {
        $kode = implode('|', [
            $data->tahun,
            $data->kodeskpd,
            $data->kodebidang,
            $data->kodeprogram,
            $data->kodekegiatan,
            $data->kodesubkegiatan,
            $data->kodepekerjaan,
        ]);

        $kode = encrypt($kode);

        $menuItems = [
            [
                'icon'          => 'fas fa-search-plus',
                'label'         => 'Detail',
                'id_elemen'     => 'detail_paket_trigger',
                'permission'    => 'pekerjaan.paket.detail',
                'url'           => route('pekerjaan.paket.detail', $kode),
                'url_2'         => ''
            ],
            [
                'icon'          => 'fas fa-qrcode',
                'label'         => 'QRCode',
                'id_elemen'     => 'qr_paket_trigger',
                'permission'    => 'pekerjaan.paket.qrcode-paket',
                'url'           => route('pekerjaan.paket.qrcode-paket', $kode),
                'url_2'         => ''
            ],
            [
                'icon'          => 'fas fa-chart-line',
                'label'         => 'Progres Fisik dan Keuangan',
                'id_elemen'     => 'progres_fis_keu_trigger',
                'permission'    => 'pekerjaan.paket.progres-fisik-keuangan',
                'url'           => route('pekerjaan.paket.progres-fisik-keuangan', $kode),
                'url_2'         => ''
            ],
            [
                'icon'          => 'fas fa-folder-open',
                'label'         => 'SP2D',
                'id_elemen'     => 'sp2d_trigger',
                'permission'    => 'pekerjaan.paket.link-sp2d',
                'url'           => '',
                'url_2'         => ''
            ],
            [
                'icon'          => 'fas fa-file-upload',
                'label'         => 'Dokumen Pendukung',
                'id_elemen'     => 'dokumen_pendukung_trigger',
                'permission'    => 'pekerjaan.paket.list-dokumen-pendukung',
                'url'           => '',
                'url_2'         => ''
            ],
            [
                'icon'          => 'fas fa-camera',
                'label'         => 'Laporan Lapangan',
                'id_elemen'     => 'laporan_lapangan_trigger',
                'permission'    => 'pekerjaan.paket.list-dokumen-pendukung',
                'url'           => '',
                'url_2'         => ''
            ],
            [
                'icon'          => 'fas fa-map-marker-alt',
                'label'         => 'Titik Koordinat',
                'id_elemen'     => 'titik_koordinat_trigger',
                'permission'    => 'pekerjaan.paket.update-koordinat',
                'url'           => route('pekerjaan.paket.detail-koordinat', $kode),
                'url_2'         => route('pekerjaan.paket.update-koordinat', $kode)
            ],
            [
                'icon'          => 'far fa-calendar',
                'label'         => 'Pelaksanaan (ekontrak)',
                'id_elemen'     => 'pelaksanaan_trigger',
                'permission'    => 'pekerjaan.paket.update-pelaksanaan',
                'url'           => route('pekerjaan.paket.detail-pelaksanaan', $kode),
                'url_2'         => route('pekerjaan.paket.update-pelaksanaan', $kode)
            ],
            [
                'icon'          => 'far fa-check-square',
                'label'         => 'Serah Terima (BAST)',
                'id_elemen'     => 'bast_trigger',
                'permission'    => 'pekerjaan.paket.update-penyelesaian',
                'url'           => route('pekerjaan.paket.detail-penyelesaian', $kode),
                'url_2'         => route('pekerjaan.paket.update-penyelesaian', $kode)
            ],
            [
                'icon'          => 'far fa-check-square',
                'label'         => 'Penyelesaian (BAP)',
                'id_elemen'     => 'bap_trigger',
                'permission'    => 'pekerjaan.paket.update-penyelesaian',
                'url'           => route('pekerjaan.paket.detail-penyelesaian', $kode),
                'url_2'         => route('pekerjaan.paket.update-penyelesaian', $kode)
            ],
            [
                'icon'          => 'far fa-edit',
                'label'         => 'Ubah',
                'id_elemen'     => 'edit_paket_trigger',
                'permission'    => 'pekerjaan.paket.update',
                'url'           => route('pekerjaan.paket.detail', $kode),
                'url_2'         => route('pekerjaan.paket.update', $kode)
            ],
            [
                'icon'          => 'fas fa-trash-alt',
                'label'         => 'Hapus',
                'id_elemen'     => 'delete_paket_trigger',
                'permission'    => 'pekerjaan.paket.delete',
                'url'           => route('pekerjaan.paket.delete', $kode),
                'url_2'         => ''
            ],
        ];

        $menuHtml = '<div class="badge-icon">
            <div class="dropdown d-inline-block">
                <a class="nav-link dropdown-toggle arrow-none" id="dLabel3"
                    data-bs-toggle="dropdown" href="javascript:void(0)" role="button" aria-haspopup="false"
                    aria-expanded="false">
                    <i class="fa fa-ellipsis-h text-dark"></i>
                </a>
                <div class="dropdown-menu" aria-labelledby="dLabel3">';

        $hasItems = false;

        foreach ($menuItems as $item) {
            if (auth()->user()->can($item['permission'])) {
                $hasItems = true;
                $menuHtml .= '<a class="dropdown-item" href="javascript:void(0)" id="'.$item['id_elemen'].'" data-url="'.$item['url'].'" data-url_2="'.$item['url_2'].'" data-kode="'.$kode.'">
                    <b class="' . $item['icon'] . '"></b> ' . $item['label'] . '</a>';
            }
        }

        $menuHtml .= '</div>
            </div>
        </div>';

        return $hasItems ? $menuHtml : '';
    }

    private function _timelinePaket($data)
    {
        // 1. Bangun kode & enkripsi
        $kode = implode('|', [
            $data->tahun,
            $data->kodeskpd,
            $data->kodebidang,
            $data->kodeprogram,
            $data->kodekegiatan,
            $data->kodesubkegiatan,
            $data->kodepekerjaan,
        ]);
        $kode = encrypt($kode);

        // 2. Siapkan URL untuk tiap aksi
        $urlFisik       = route('pekerjaan.paket.progres-fisik-keuangan', $kode);
        $urlKeuangan    = route('pekerjaan.paket.progres-fisik-keuangan', $kode);
        $urlDokumen     = route('pekerjaan.paket.list-dokumen-pendukung', $kode);
        $urlPelaksanaan = route('pekerjaan.paket.detail-pelaksanaan', $kode);
        $urlPelaksanaanUpdate = route('pekerjaan.paket.update-pelaksanaan', $kode);
        $urlSerahSelesai       = route('pekerjaan.paket.detail-penyelesaian', $kode);
        $urlSerahSelesaiUpdate       = route('pekerjaan.paket.update-penyelesaian', $kode);

        // 3. Kembalikan markup timeline
        $badge_realfis = (int) $data->realfisik > 0 ? 'badge-filled' : 'badge-outline';
        $badge_realkeu = (int) $data->realisasi_keuangan > 0 ? 'badge-filled' : 'badge-outline';
        $badge_dok = (int) $data->dok_terisi > 0 ? 'badge-filled' : 'badge-outline';
        $badge_pel = (int) $data->status_pelaksanaan == 1 ? 'badge-filled' : 'badge-outline';
        $badge_penyelesaian = (int) $data->status_penyelesaian == 1 ? 'badge-filled' : 'badge-outline';
        $badge_serah_terima = (int) $data->status_serah_terima == 1 ? 'badge-filled' : 'badge-outline';

        $can_fisik = auth()->user()->can('pekerjaan.paket.progres-fisik-keuangan') ? 1 : 0;
        $can_keu = auth()->user()->can('pekerjaan.paket.link-sp2d') ? 1 : 0;
        $can_dokumen = auth()->user()->can('pekerjaan.paket.list-dokumen-pendukung') ? 1 : 0;
        $can_pelaksanaan = auth()->user()->can('pekerjaan.paket.update-pelaksanaan') ? 1 : 0;
        $can_penyelesaian = auth()->user()->can('pekerjaan.paket.update-penyelesaian') ? 1 : 0;

        return <<<HTML
            <div class="container timeline-container">
            <div class="timeline-line"></div>

            <div class="timeline-row row-top mb-4">
                <div class="timeline-item text-primary">
                    <a href="javascript:void(0)" class="{$badge_realfis} timeline_real_fisik" data-url="{$urlFisik}" data-kode="{$kode}" data-has_access="{$can_fisik}">
                        <i class="fas fa-chart-line"></i> Real Fisik
                    </a>
                </div>
                <div class="timeline-item text-secondary">
                    <a href="javascript:void(0)" class="{$badge_realkeu} timeline_real_keu" data-url="{$urlKeuangan}" data-kode="{$kode}" data-has_access="{$can_keu}">
                        <i class="fas fa-folder-open"></i> Real Keuangan
                    </a>
                </div>
                <div class="timeline-item text-success">
                    <a href="javascript:void(0)" class="{$badge_dok} timeline_dokumen" data-url="{$urlDokumen}" data-kode="{$kode}" data-has_access="{$can_dokumen}">
                        <i class="fas fa-file-upload"></i> Dokumen
                    </a>
                </div>
            </div>

            <div class="timeline-row row-bot mt-4">
                <div class="timeline-item text-danger">
                    <a href="javascript:void(0)" class="{$badge_pel} timeline_pelaksanaan" data-url="{$urlPelaksanaan}" data-url_2="{$urlPelaksanaanUpdate}" data-kode="{$kode}" data-has_access="{$can_pelaksanaan}">
                        <i class="far fa-calendar"></i> Pelaksanaan
                    </a>
                </div>
                <div class="timeline-item text-warning">
                    <a href="javascript:void(0)" class="{$badge_serah_terima} timeline_serah_terima" data-url="{$urlSerahSelesai}" data-url_2="{$urlSerahSelesaiUpdate}" data-kode="{$kode}" data-has_access="{$can_penyelesaian}">
                        <i class="far fa-check-square"></i> Serah Terima
                    </a>
                </div>
                <div class="timeline-item text-info">
                    <a href="javascript:void(0)" class="{$badge_penyelesaian} timeline_penyelesaian" data-url="{$urlSerahSelesai}" data-url_2="{$urlSerahSelesaiUpdate}" data-kode="{$kode}" data-has_access="{$can_penyelesaian}">
                        <i class="far fa-check-square"></i> Penyelesaian
                    </a>
                </div>
            </div>
            </div>
            HTML;
    }

    // Tambah Paket
    public function store(Request $request)
    {
        $request->validate([
            'nama_paket'            => 'required',
			'volume'                => 'required',
			'spesifikasi'           => 'required',
			'provinsi'              => 'required',
			'kabupaten'             => 'required',
			'detaillokasi'          => 'required',
			'jenispengadaan'        => 'required',
			'metodepengadaan'       => 'required',
			'sumberdana'            => 'required',
			'tanggalkebutuhan'      => 'required',
			'tanggalpekerjaan'      => 'required',
			'tanggalpemilihan'      => 'required',
			'skpd'                  => 'required',
			'program'               => 'required',
			'kegiatan'              => 'required',
			'subkegiatan'           => 'required',
			'pagu'                  => 'required'
        ]);

        DB::beginTransaction();
        try {
            list($kodeskpd, $uraiskpd) = explode('-', $request->skpd);
            list($kodeprogram, $uraiprogram) = explode('-', $request->program);
            $bidang = DB::table('master.bidang')->where('tahun', Session::get('tahun'))->where('kodebidang', Str::substr($kodeprogram, 0, 4))->first();
            list($kodekegiatan, $uraikegiatan) = explode('-', $request->kegiatan);
            list($kodesubkegiatan, $uraisubkegiatan) = explode('-', $request->subkegiatan);
            list($kodejenispengadaan, $uraijenispengadaan) = explode('|', $request->jenispengadaan);
            list($jenismetodepengadaan, $kodemetodepengadaan, $uraimetodepengadaan) = explode('|', $request->metodepengadaan);
            // list($kodesumberdana, $uraisumberdana) = explode('|', $request->sumberdana);
            list($tanggal_kebutuhan_awal, $tanggal_kebutuhan_akhir) = explode('-', $request->tanggalkebutuhan);
            list($tanggal_pekerjaan_awal, $tanggal_pekerjaan_akhir) = explode('-', $request->tanggalpekerjaan);
            list($tanggal_pemilihan_awal, $tanggal_pemilihan_akhir) = explode('-', $request->tanggalpemilihan);
            list($kodeprov, $uraiprov) = explode('-', $request->provinsi);
            list($kodekabkot, $uraikabkot) = explode('-', $request->kabupaten);

            $kodesumberdana = '';
            $uraisumberdana = '';
            $sumberdana = $request->input('sumberdana', []);
            if (!empty($sumberdana)) {
                // Initialize the arrays for storing codes and descriptions
                $kodesumberdana = [];
                $uraisumberdana = [];

                // Split and store the values
                foreach ($sumberdana as $item) {
                    list($kode, $uraian) = explode('|', $item);
                    $kodesumberdana[] = $kode;
                    $uraisumberdana[] = $uraian;
                }

                // Sort both arrays by the values of $kodesumberdana
                array_multisort($kodesumberdana, SORT_ASC, $uraisumberdana);

                // Convert the arrays back to semicolon-separated strings
                $kodesumberdana = implode(';', $kodesumberdana);
                $uraisumberdana = implode(';', $uraisumberdana);
            }

            $tags = $request->input('tag', []);
            if (!is_array($tags)) {
                $tags = [];
            }

            $formattedTags = array_map(function ($tag) {
                list($id, $uraian) = explode('|', $tag);
                return [
                    'id' => intval($id),
                    'uraian' => $uraian
                ];
            }, $tags);

            $data = [
                'tahun'                             => Session::get('tahun'),
                'kodeskpd'                          => $kodeskpd,
                'uraiskpd'                          => $uraiskpd,
                'kodebidang'                        => $bidang->kodebidang,
                'uraibidang'                        => $bidang->uraibidang,
                'kodeprogram'                       => $kodeprogram,
                'uraiprogram'                       => $uraiprogram,
                'kodekegiatan'                      => $kodekegiatan,
                'uraikegiatan'                      => $uraikegiatan,
                'kodesubkegiatan'                   => $kodesubkegiatan,
                'uraisubkegiatan'                   => $uraisubkegiatan,
                'uraipekerjaan'                     => anti_injeksi($request->nama_paket),
                'pagu'                              => decimalFormat($request->pagu),
                'pagu_p'                            => decimalFormat($request->pagu),
                'spesifikasi'                       => anti_injeksi($request->spesifikasi),
                'volume'                            => anti_injeksi($request->volume),
                'kodejenispengadaan'                => $kodejenispengadaan,
                'uraijenispengadaan'                => $uraijenispengadaan,
                'metodepengadaan'                   => $jenismetodepengadaan,
                'kodemetodepengadaan'               => $kodemetodepengadaan,
                'uraimetodepengadaan'               => $uraimetodepengadaan,
                'kodesumberdana'                    => $kodesumberdana,
                'uraisumberdana'                    => $uraisumberdana,
                'tanggal_kebutuhan_awal'            => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_kebutuhan_awal)))),
                'tanggal_kebutuhan_akhir'           => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_kebutuhan_akhir)))),
                'tanggal_pemilihan_awal'            => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_pemilihan_awal)))),
                'tanggal_pemilihan_akhir'           => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_pemilihan_akhir)))),
                'tanggal_pekerjaan_awal'            => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_pekerjaan_awal)))),
                'tanggal_pekerjaan_akhir'           => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_pekerjaan_akhir)))),
                'status_dak'                        => $request->dak == 'on' ?? true,
                'status_pdn'                        => $request->pdn == 'on' ?? true,
                'nilai_pdn'                         => $request->nilai_pdn,
                'status_pradipa'                    => $request->pradipa == 'on' ?? true,
                'status_ukm'                        => $request->ukm == 'on' ?? true,
                'status_proyekstrategis'            => $request->proyekstrategis == 'on' ?? true,
                'kodeprov'                          => $kodeprov,
                'uraiprov'                          => $uraiprov,
                'kodekabkot'                        => $kodekabkot,
                'uraikabkot'                        => $uraikabkot,
                'detail_lokasi'                     => $request->detaillokasi,
                'taggings'                          => json_encode($formattedTags),
                'created_at'                        => now(),
                'created_by'                        => Auth::user()->id
            ];

            $kodepekerjaan = DB::table('transaksi.pekerjaan')->insertGetId($data, 'kodepekerjaan');
            $this->_saveRekening($kodeskpd, $bidang->kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan, $request->rekening);

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Paket Pekerjaan Berhasil Ditambahkann',
                'resets'        => 'all',
                'kodepekerjaan' => $kodepekerjaan
            ]);
        } catch (\Exception $e) {
            dd($e);
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Paket Pekerjaan Gagal Disimpan'
            ]);
        }
    }

    public function getRekening(Request $request)
	{
		$rekening = $this->rekening($request->kodeskpd, $request->kodebidang, $request->kodeprogram, $request->kodekegiatan, $request->kodesubkegiatan, $request->kodepekerjaan);

        return response()->json([
            'status'        => 'success',
            'data'          => $rekening,
            'message'       => 'Data retrieved successfully',
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_paket'            => 'required',
            'volume'                => 'required',
            'spesifikasi'           => 'required',
            'provinsi'              => 'required',
            'kabupaten'             => 'required',
            'kecamatan'             => 'required',
            'detaillokasi'          => 'required',
            'jenispengadaan'        => 'required',
            'metodepengadaan'       => 'required',
            'sumberdana'            => 'required',
            'tanggalkebutuhan'      => 'required',
            'tanggalpekerjaan'      => 'required',
            'tanggalpemilihan'      => 'required',
            'pagu'                  => 'required',
            'ppk'                   => 'nullable',
            'pptk'                  => 'nullable'
        ]);

        DB::beginTransaction();
        try {
            $kode = decrypt($id);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            list($kodejenispengadaan, $uraijenispengadaan) = explode('|', $request->jenispengadaan);
            list($jenismetodepengadaan, $kodemetodepengadaan, $uraimetodepengadaan) = explode('|', $request->metodepengadaan);
            list($tanggal_kebutuhan_awal, $tanggal_kebutuhan_akhir) = explode('-', $request->tanggalkebutuhan);
            list($tanggal_pekerjaan_awal, $tanggal_pekerjaan_akhir) = explode('-', $request->tanggalpekerjaan);
            list($tanggal_pemilihan_awal, $tanggal_pemilihan_akhir) = explode('-', $request->tanggalpemilihan);
            list($kodeprov, $uraiprov) = explode('-', $request->provinsi);
            list($kodekabkot, $uraikabkot) = explode('-', $request->kabupaten);
            list($kodekec, $uraikec) = explode('-', $request->kecamatan);

            // ========== PENGOLAHAN SUMBERDANA (CEGAH DUPLIKAT) ==========
            $kodesumberdana = '';
            $uraisumberdana = '';
            $sumberdana = $request->input('sumberdana', []);
            
            if (!empty($sumberdana) && is_array($sumberdana)) {
                // Hapus nilai kosong dan duplikat dari array
                $sumberdana = array_filter($sumberdana);
                $sumberdana = array_values(array_unique($sumberdana)); // array_values() untuk reindex
                
                $kodeArray = [];
                $uraiArray = [];

                foreach ($sumberdana as $item) {
                    if (strpos($item, '|') !== false) {
                        list($kode, $uraian) = explode('|', $item);
                        // Cegah duplikat kode yang sama
                        if (!in_array(trim($kode), $kodeArray)) {
                            $kodeArray[] = trim($kode);
                            $uraiArray[] = trim($uraian);
                        }
                    }
                }

                // Urutkan berdasarkan kode
                array_multisort($kodeArray, SORT_ASC, $uraiArray);

                // Gabungkan dengan separator
                $kodesumberdana = implode(';', $kodeArray);
                $uraisumberdana = implode(';', $uraiArray);
            }
            // ========== END PENGOLAHAN SUMBERDANA ==========

            $tags = $request->input('tag', []);
            if (!is_array($tags)) {
                $tags = [];
            }

            $formattedTags = array_map(function ($tag) {
                if (strpos($tag, '|') !== false) {
                    list($id, $uraian) = explode('|', $tag);
                    return [
                        'id' => intval($id),
                        'uraian' => $uraian
                    ];
                }
                return null;
            }, $tags);
            
            $formattedTags = array_filter($formattedTags);

            $data = [
                'tahun'                             => Session::get('tahun'),
                'uraipekerjaan'                     => anti_injeksi($request->nama_paket),
                'pagu'                              => decimalFormat($request->pagu),
                'pagu_p'                            => decimalFormat($request->pagu),
                'spesifikasi'                       => anti_injeksi($request->spesifikasi),
                'volume'                            => anti_injeksi($request->volume),
                'kodejenispengadaan'                => $kodejenispengadaan,
                'uraijenispengadaan'                => $uraijenispengadaan,
                'metodepengadaan'                   => $jenismetodepengadaan,
                'kodemetodepengadaan'               => $kodemetodepengadaan,
                'uraimetodepengadaan'               => $uraimetodepengadaan,
                'kodesumberdana'                    => $kodesumberdana,
                'uraisumberdana'                    => $uraisumberdana,
                'tanggal_kebutuhan_awal'            => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_kebutuhan_awal)))),
                'tanggal_kebutuhan_akhir'           => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_kebutuhan_akhir)))),
                'tanggal_pemilihan_awal'            => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_pemilihan_awal)))),
                'tanggal_pemilihan_akhir'           => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_pemilihan_akhir)))),
                'tanggal_pekerjaan_awal'            => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_pekerjaan_awal)))),
                'tanggal_pekerjaan_akhir'           => date("Y-m-d", strtotime(str_replace('/', '-', trim($tanggal_pekerjaan_akhir)))),
                'status_dak'                        => $request->has('dak') && $request->dak == 'on',
                'status_pdn'                        => $request->has('pdn') && $request->pdn == 'on',
                'nilai_pdn'                         => $request->nilai_pdn ?? 0,
                'status_pradipa'                    => $request->has('pradipa') && $request->pradipa == 'on',
                'status_ukm'                        => $request->has('ukm') && $request->ukm == 'on',
                'status_proyekstrategis'            => $request->has('proyekstrategis') && $request->proyekstrategis == 'on',
                'kodeprov'                          => $kodeprov,
                'uraiprov'                          => $uraiprov,
                'kodekabkot'                        => $kodekabkot,
                'uraikabkot'                        => $uraikabkot,
                'kodekec'                           => $kodekec,
                'uraikec'                           => $uraikec,
                'detail_lokasi'                     => $request->detaillokasi,
                'taggings'                          => $formattedTags,
                'kodeppk'                           => $request->ppk,
                'kodepptk'                          => $request->pptk,
                'updated_at'                        => now(),
                'updated_by'                        => Auth::user()->id
            ];

            DB::table('transaksi.pekerjaan')->where([
                'tahun'             => $tahun,
                'kodeskpd'          => $kodeskpd,
                'kodebidang'        => $kodebidang,
                'kodeprogram'       => $kodeprogram,
                'kodekegiatan'      => $kodekegiatan,
                'kodesubkegiatan'   => $kodesubkegiatan,
                'kodepekerjaan'     => $kodepekerjaan
            ])->update($data);

            $this->_saveRekening($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan, $request->rekening);

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Paket Pekerjaan Berhasil Diupdate',
                'resets'        => 'all',
                'kodepekerjaan' => $kodepekerjaan
            ]);
            
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error update pekerjaan: ' . $e->getMessage());
            return response()->json([
                'status'    => 'error',
                'message'   => 'Paket Pekerjaan Gagal Disimpan: ' . $e->getMessage()
            ]);
        }
    }

    public function update_koordinat(Request $request, $id)
    {
        $request->validate([
            'lokasi_b'            => 'required'
        ]);

        DB::beginTransaction();
        try {
            $id = decrypt($id);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $id);

            // lokasi manual
            $lokasi_manual = $request->manual ?? [];
            $features = [];
            foreach ($lokasi_manual as $item) {

                if (!isset($item['koordinat'])) {
                    continue;
                }

                // pisahkan "lat, lng"
                $koordinat = explode(',', $item['koordinat']);

                if (count($koordinat) !== 2) {
                    continue;
                }

                $latitude  = trim($koordinat[0]);
                $longitude = trim($koordinat[1]);

                $features[] = [
                    'type' => 'Feature',
                    'properties' => (object)[],
                    'geometry' => [
                        'type' => 'Point',
                        // GeoJSON: longitude dulu
                        'coordinates' => [
                            (float) $longitude,
                            (float) $latitude,
                        ]
                    ]
                ];
            }

            $data_lokasi_manual = [
                'type' => 'FeatureCollection',
                'features' => $features
            ];

            $data_lokasi = json_decode($request->lokasi_b, true);

            if($lokasi_manual) {
                $dataFeatures = $data_lokasi['features'] ?? [];
                $manualFeatures = $data_lokasi_manual['features'] ?? [];
                $mergedFeatures = array_merge($dataFeatures, $manualFeatures);
                $data_lokasi['features'] = $mergedFeatures;
                $data_lokasi['type'] = 'FeatureCollection';
            }

            // dd($data_lokasi);
            $data = [
                'lokasi_b'  => json_encode($data_lokasi)
            ];

            DB::table('transaksi.pekerjaan')->where([
                'tahun'                 => $tahun,
                'kodeskpd'              => $kodeskpd,
                'kodebidang'            => $kodebidang,
                'kodeprogram'           => $kodeprogram,
                'kodekegiatan'          => $kodekegiatan,
                'kodesubkegiatan'       => $kodesubkegiatan,
                'kodepekerjaan'         => $kodepekerjaan
            ])->update($data);

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Koordinat Paket Berhasil Ditambahkann',
                'resets'        => 'all'
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Koordinat Paket Pekerjaan Gagal Disimpan'
            ]);
        }
    }

    // Hapus Paket
    public function delete(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');
            $kode = decrypt($id);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            DB::table('transaksi.pekerjaan')->where([
                'tahun'             => $tahun,
                'kodeskpd'          => $kodeskpd,
                'kodebidang'        => $kodebidang,
                'kodeprogram'       => $kodeprogram,
                'kodekegiatan'      => $kodekegiatan,
                'kodesubkegiatan'   => $kodesubkegiatan,
                'kodepekerjaan'     => $kodepekerjaan
            ])->delete();

            DB::table('transaksi.jurnalrincian_pekerjaan')
                ->where([
                    'tahun'             => $tahun,
                    'kodeskpd'          => $kodeskpd,
                    'kodebidang'        => $kodebidang,
                    'kodeprogram'       => $kodeprogram,
                    'kodekegiatan'      => $kodekegiatan,
                    'kodesubkegiatan'   => $kodesubkegiatan,
                    'kodepekerjaan'     => $kodepekerjaan
                ])->delete();

            DB::table('transaksi.jurnalrincian')
                ->where([
                    'tahun'             => $tahun,
                    'kodeskpd'          => $kodeskpd,
                    'kodebidang'        => $kodebidang,
                    'kodeprogram'       => $kodeprogram,
                    'kodekegiatan'      => $kodekegiatan,
                    'kodesubkegiatan'   => $kodesubkegiatan,
                    'kodepekerjaan'     => $kodepekerjaan
                ])
                ->update([
                    'kodepekerjaan'     => 0
                ]);

            DB::commit();
            Cache::flush();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal dihapus'
            ]);
        }
    }

    // Detail Paket
    public function detail(Request $request, $kode)
    {
        try {
            $kode = decrypt($kode);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            $data = PaketPekerjaan::select(
                        "pekerjaan.*",
                        "ppk.nip as nip_ppk",
                        "ppk.nama as nama_ppk",
                        "pptk.nip as nip_pptk",
                        "pptk.nama as nama_pptk"
                    )
                    ->leftJoin('public.users as ppk', 'pekerjaan.kodeppk', '=', 'ppk.id')
                    ->leftJoin('public.users as pptk', 'pekerjaan.kodepptk', '=', 'pptk.id')
                    ->where('pekerjaan.tahun', $tahun)
                    ->where('pekerjaan.kodeskpd', $kodeskpd)
                    ->where('pekerjaan.kodebidang', $kodebidang)
                    ->where('pekerjaan.kodeprogram', $kodeprogram)
                    ->where('pekerjaan.kodekegiatan', $kodekegiatan)
                    ->where('pekerjaan.kodesubkegiatan', $kodesubkegiatan)
                    ->where('pekerjaan.kodepekerjaan', $kodepekerjaan)
                    ->first();

            if (!$data) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $paket = [
                "tahun"                     => $data->tahun,
                "skpd"                      => [
                    "kodeskpd"              => $data->kodeskpd,
                    "uraiskpd"              => $data->kodeskpd . ' - ' . $data->uraiskpd
                ],
                "bidang"                    => [
                    "kodebidang"            => $data->kodebidang,
                    "uraibidang"            => $data->kodebidang . ' - ' . $data->uraibidang
                ],
                "program"                   => [
                    "kodeprogram"           => $data->kodeprogram,
                    "uraiprogram"           => $data->kodeprogram . ' - ' . $data->uraiprogram,
                ],
                "kegiatan"                  => [
                    "kodekegiatan"          => $data->kodekegiatan,
                    "uraikegiatan"          => $data->kodekegiatan . ' - ' . $data->uraikegiatan
                ],
                "subkegiatan"               => [
                    "kodesubkegiatan"       => $data->kodesubkegiatan,
                    "uraisubkegiatan"       => $data->kodesubkegiatan . ' - ' . $data->uraisubkegiatan
                ],
                "jenispengadaan"            => [
                    "kodejenispengadaan"    => $data->kodejenispengadaan,
                    "uraijenispengadaan"    => $data->uraijenispengadaan,
                    "jenispengadaan_code"   => $data->kodejenispengadaan . '|' .$data->uraijenispengadaan
                ],
                "metodepengadaan"            => [
                    "metodepengadaan_code"   => $data->metodepengadaan . '|' . $data->kodemetodepengadaan . '|' . $data->uraimetodepengadaan, // PENYEDIA-7-Penunjukan Langsung
                    "metodepengadaan"        => $data->metodepengadaan == 'SWA' ? 'Swakelola' : 'Penyedia',
                    "kodemetodepengadaan"    => $data->kodemetodepengadaan,
                    "uraimetodepengadaan"    => $data->uraimetodepengadaan
                ],
                "sumberdana"                 => [
                    'kodesumberdana'         => $data->kodesumberdana,
                    'uraisumberdana'         => $data->uraisumberdana,
                    'sumberdana_code' => implode(';', array_map(function($kode, $uraian) {
                        return $kode . '|' . $uraian; // Combine code and description with '|'
                    }, explode(';', $data->kodesumberdana), explode(';', $data->uraisumberdana))),
                ],
                "pekerjaan"                  => [
                    'ppk_id'                 => $data->kodeppk,
                    'ppk_text'               => $data->nama_ppk ? $data->nama_ppk : null,
                    'pptk_id'                => $data->kodepptk,
                    'pptk_text'              => $data->nama_pptk ? $data->nama_pptk : null,
                    'kodepekerjaan'          => $data->kodepekerjaan,
                    'uraipekerjaan'          => $data->uraipekerjaan,
                    'uraipekerjaan_str'      => $data->kodepekerjaan . ' - ' .$data->uraipekerjaan,
                    'spesifikasi'            => $data->spesifikasi,
                    'volume'                 => $data->volume,
                    'pagu'                   => (float)$data->pagu,
                    'status_dak'             => $data->status_dak,
                    'status_pdn'             => $data->status_pdn,
                    'status_pdn'             => $data->status_pdn,
                    'nilai_pdn'              => $data->nilai_pdn,
                    'status_pradipa'         => $data->status_pradipa,
                    'status_ukm'             => $data->status_ukm,
                    'status_proyekstrategis' => $data->status_proyekstrategis,
                    'taggings'               => json_decode($data->taggings, true),
                    'taggings_str'           => collect(json_decode($data->taggings, true))->pluck('uraian')->map(fn($uraian) => '#' . $uraian)->implode(' ')
                ],
                "tanggalkebutuhan"           => [
                    'tanggal_kebutuhan_awal' => $data->tanggal_kebutuhan_awal,
                    'tanggal_kebutuhan_akhir'=> $data->tanggal_kebutuhan_akhir,
                    'tanggalkebutuhan_str'   => implode(' - ', array_map('dateFormat', [$data->tanggal_kebutuhan_awal, $data->tanggal_kebutuhan_akhir]))
                ],
                "tanggalpekerjaan"           => [
                    'tanggal_pekerjaan_awal' => $data->tanggal_pekerjaan_awal,
                    'tanggal_pekerjaan_akhir'=> $data->tanggal_pekerjaan_akhir,
                    'tanggalpekerjaan_str'   => implode(' - ', array_map('dateFormat', [$data->tanggal_pekerjaan_awal, $data->tanggal_pekerjaan_akhir]))
                ],
                "tanggalpemilihan"           => [
                    'tanggal_pemilihan_awal' => $data->tanggal_pemilihan_awal,
                    'tanggal_pemilihan_akhir'=> $data->tanggal_pemilihan_akhir,
                    'tanggalpemilihan_str'   => implode(' - ', array_map('dateFormat', [$data->tanggal_pemilihan_awal, $data->tanggal_pemilihan_akhir]))
                ],
                'lokasi' => [
                    'kodeprov'       => $data->kodeprov ?? env('KODE_PROV'),
                    'uraiprov'       => $data->uraiprov ?? env('URAI_PROV'),
                    'uraiprov_str'   => ($data->kodeprov ?? env('KODE_PROV')) . ' - ' . ($data->uraiprov ?? env('URAI_PROV')),
                    'prov_code'      => ($data->kodeprov ?? env('KODE_PROV')) . '-' . ($data->uraiprov ?? env('URAI_PROV')),

                    'kodekabkot'     => $data->kodekabkot ?? env('KODE_KABKOT'),
                    'uraikabkot'     => $data->uraikabkot ?? env('URAI_KABKOT'),
                    'uraikabkot_str' => ($data->kodekabkot ?? env('KODE_KABKOT')) . ' - ' . ($data->uraikabkot ?? env('URAI_KABKOT')),
                    'kabkot_code'    => ($data->kodekabkot ?? env('KODE_KABKOT')) . '-' . ($data->uraikabkot ?? env('URAI_KABKOT')),

                    'kodekec'        => $data->kodekec ?? null,
                    'uraikec'        => $data->uraikec,
                    'uraikec_str'    => ($data->kodekec) . ' - ' . ($data->uraikec),
                    'kecamatan_code' => ($data->kodekec) . '-' . ($data->uraikec),

                    'detail_lokasi'  => $data->detail_lokasi,
                    'lokasi_b'       => $data->lokasi_b
                ]

            ];

            return response()->json([
                'status'                    => 'success',
                'message'                   => 'Data retrieved successfully',
                'data'                      => [
                    'paket'                 => $paket,
                    'rekening'              => $this->rekening($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan),
                    'batas_administrasi'    => Storage::disk('minio_utility')->get('shp/batas_administrasi_kec_kab_garut.json')
                ],
            ]);

        } catch (\Exception $e) {
            // Penanganan error umum
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan dalam pencarian data',
            ], 500);
        }
    }

    public function detail_koordinat(Request $request, $kode)
    {
        try {
            $kode = decrypt($kode);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            $data = PaketPekerjaan::where('tahun', $tahun)
                ->select(
                    "lokasi_b"
                )
                ->where('kodeskpd', $kodeskpd)
                ->where('kodebidang', $kodebidang)
                ->where('kodeprogram', $kodeprogram)
                ->where('kodekegiatan', $kodekegiatan)
                ->where('kodesubkegiatan', $kodesubkegiatan)
                ->where('kodepekerjaan', $kodepekerjaan)
                ->first();

            if (!$data) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'status'                => 'success',
                'message'               => 'Data retrieved successfully',
                'data'                  => json_decode($data->lokasi_b, true),
                'batas_administrasi'    => Storage::disk('minio_utility')->get('shp/batas_kecamatan.json')
            ]);

        } catch (\Exception $e) {
            // Penanganan error umum
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan dalam pencarian data',
            ], 500);
        }
    }

    // QRcode Paket
    public function qrcode_paket(Request $request, $kode)
    {
        try {
            $kode = decrypt($kode);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            $data = PaketPekerjaan::where('tahun', $tahun)
                ->select(
                    'pekerjaan.tahun',
                    'pekerjaan.kodeskpd',
                    DB::raw("pekerjaan.kodeskpd||'. '||pekerjaan.uraiskpd AS uraiskpd"),
                    'pekerjaan.kodebidang',
                    DB::raw("pekerjaan.kodebidang||'. '||pekerjaan.uraibidang AS uraibidang"),
                    'pekerjaan.kodeprogram',
                    DB::raw("pekerjaan.kodeprogram||'. '||pekerjaan.uraiprogram AS uraiprogram"),
                    'pekerjaan.kodekegiatan',
                    DB::raw("pekerjaan.kodekegiatan||'. '||pekerjaan.uraikegiatan AS uraikegiatan"),
                    'pekerjaan.kodesubkegiatan',
                    DB::raw("pekerjaan.kodesubkegiatan||'. '||pekerjaan.uraisubkegiatan AS uraisubkegiatan"),
                    'pekerjaan.kodepekerjaan',
                    DB::raw("pekerjaan.kodepekerjaan||' - '||pekerjaan.uraipekerjaan AS uraipekerjaan"),
                    'pekerjaan.pagu_p as pagu',
                )
                ->where('kodeskpd', $kodeskpd)
                ->where('kodebidang', $kodebidang)
                ->where('kodeprogram', $kodeprogram)
                ->where('kodekegiatan', $kodekegiatan)
                ->where('kodesubkegiatan', $kodesubkegiatan)
                ->where('kodepekerjaan', $kodepekerjaan)
                ->first();

            if (!$data) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $logoPath = 'images/logo/login_logo.png';
            $defaultLogo = 'images/default_login_logo.png';
            $disk = Storage::disk('minio_utility');
            $publicDisk = Storage::disk('public');

            $provider_share_logo = Cache::remember('provider_share_logo', 15, function () use ($disk, $publicDisk, $logoPath, $defaultLogo) {
                return 'data:image/jpeg;base64,' . base64_encode($disk->exists($logoPath) ? $disk->get($logoPath) : $publicDisk->get($defaultLogo));
            });

            $qrcode = QrCode::format('png')
                        ->size(400)
                        ->merge($provider_share_logo, 0.3, true)
                        ->generate(QrisHelper::encryptQris($kode));

                        // Ambil data realisasi pekerjaan
            $pekerjaan_realisasi = DB::table('transaksi.pekerjaan_realisasi')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $kodeskpd)
                ->where('kodebidang', $kodebidang)
                ->where('kodeprogram', $kodeprogram)
                ->where('kodekegiatan', $kodekegiatan)
                ->where('kodesubkegiatan', $kodesubkegiatan)
                ->where('kodepekerjaan', $kodepekerjaan);

            // Jika belum ada data realisasi, tambahkan
            if ($pekerjaan_realisasi->doesntExist()) {
                DB::table('transaksi.pekerjaan_realisasi')->insert([
                    'tahun'           => $tahun,
                    'kodeskpd'        => $kodeskpd,
                    'kodebidang'      => $kodebidang,
                    'kodeprogram'     => $kodeprogram,
                    'kodekegiatan'    => $kodekegiatan,
                    'kodesubkegiatan' => $kodesubkegiatan,
                    'kodepekerjaan'   => $kodepekerjaan,
                    'pagu'            => $data->pagu_p,
                    'pagu_p'          => $data->pagu_p
                ]);
            }

            $realisasi_keuangan = collect(
                DB::select("select * from transaksi.jurnalrincian_perbulan_perkodepekerjaan(:tahun, :kodepekerjaan)",
                    [
                        'tahun'         => $tahun,
                        'kodepekerjaan' => $kodepekerjaan
                    ]
                )
            );

            // Inisialisasi target dan realisasi
            $data_realisasi = $pekerjaan_realisasi->first();
            $targetkeu = $targetfisik = $realfisik = [];

            foreach ($data_realisasi as $key => $value) {
                if (strpos($key, '_') !== false) {
                    list($jenis, $bulan) = explode('_', $key);
                    ${$jenis}[$bulan] = $value;
                }
            }

            // Gabungkan realisasi keuangan per bulan ke dalam hasil
            $realisasi_keu = array_fill(1, 12, 0); // Inisialisasi nilai default untuk semua bulan
            $realisasi_keu_pr = array_fill(1, 12, 0); // Inisialisasi persen realisasi keuangan
            foreach ($realisasi_keuangan as $item) {
                $bulan = $item->bulan;
                $realisasi_keu[$bulan] = $item->total_jumlah;
            }

            // Hitung realisasi keuangan persen secara menaik
            $total_realisasi_keu = 0;

            foreach (range(1, 12) as $bulan) {
                $total_realisasi_keu += $realisasi_keu[$bulan];
                $realisasi_keu_pr[$bulan] = $data->pagu > 0 ? number_format(($total_realisasi_keu / $data->pagu) * 100,2) : number_format(0,2);
            }

            // Validasi jumlah target keuangan tidak melebihi pagu
            $this->_validateTargetKeu($targetkeu, $data->pagu);

            // Hitung persentase target keuangan kumulatif
            $targetkeupr = $this->_calculateTargetKeuPercentage($targetkeu, $data->pagu);
            $bulan = $this->loadBulan();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data retrieved successfully',
                'data'    => [
                    'paket'             => $data,
                    'qrcode_data'       => base64_encode($qrcode),
                    'bulan'             => $bulan,
                    'targetkeu'         => $targetkeu,
                    'targetkeupr'       => $targetkeupr,
                    'targetfisik'       => $targetfisik,
                    'realfisik'         => $realfisik,
                    'realisasi_keu'     => $realisasi_keu,
                    'realisasi_keu_pr'  => $realisasi_keu_pr
                ],
            ]);

        } catch (\Exception $e) {
            // Penanganan error umum
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan dalam pencarian data',
            ], 500);
        }
    }

    // Progres Fisik dan Keuangan
    public function progres_fisik_keuangan(Request $request, $kode)
    {
        try {
            $tahun = Session::get('tahun');
            $kode = decrypt($kode);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            // Ambil data pekerjaan
            $pekerjaan = PaketPekerjaan::where('tahun', $tahun)
                ->where('kodeskpd', $kodeskpd)
                ->where('kodebidang', $kodebidang)
                ->where('kodeprogram', $kodeprogram)
                ->where('kodekegiatan', $kodekegiatan)
                ->where('kodesubkegiatan', $kodesubkegiatan)
                ->where('kodepekerjaan', $kodepekerjaan)
                ->select(
                    'pekerjaan.tahun',
                    DB::raw("pekerjaan.kodeskpd||'. '||pekerjaan.uraiskpd AS uraiskpd"),
                    DB::raw("pekerjaan.kodebidang||'. '||pekerjaan.uraibidang AS uraibidang"),
                    DB::raw("pekerjaan.kodeprogram||'. '||pekerjaan.uraiprogram AS uraiprogram"),
                    DB::raw("pekerjaan.kodekegiatan||'. '||pekerjaan.uraikegiatan AS uraikegiatan"),
                    DB::raw("pekerjaan.kodesubkegiatan||'. '||pekerjaan.uraisubkegiatan AS uraisubkegiatan"),
                    DB::raw("pekerjaan.kodepekerjaan||' - '||pekerjaan.uraipekerjaan AS uraipekerjaan"),
                    'pekerjaan.pagu_p as pagu',
                )
                ->firstOrFail();

            // Ambil data realisasi pekerjaan
            $pekerjaan_realisasi = DB::table('transaksi.pekerjaan_realisasi')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $kodeskpd)
                ->where('kodebidang', $kodebidang)
                ->where('kodeprogram', $kodeprogram)
                ->where('kodekegiatan', $kodekegiatan)
                ->where('kodesubkegiatan', $kodesubkegiatan)
                ->where('kodepekerjaan', $kodepekerjaan);

            // Jika belum ada data realisasi, tambahkan
            if ($pekerjaan_realisasi->doesntExist()) {
                DB::table('transaksi.pekerjaan_realisasi')->insert([
                    'tahun'           => $tahun,
                    'kodeskpd'        => $kodeskpd,
                    'kodebidang'      => $kodebidang,
                    'kodeprogram'     => $kodeprogram,
                    'kodekegiatan'    => $kodekegiatan,
                    'kodesubkegiatan' => $kodesubkegiatan,
                    'kodepekerjaan'   => $kodepekerjaan,
                    'pagu'            => $pekerjaan->pagu_p,
                    'pagu_p'          => $pekerjaan->pagu_p
                ]);
            }

            $realisasi_keuangan = collect(
                DB::select("select * from transaksi.jurnalrincian_perbulan_perkodepekerjaan(:tahun, :kodepekerjaan)",
                    [
                        'tahun'         => $tahun,
                        'kodepekerjaan' => $kodepekerjaan
                    ]
                )
            );

            // Inisialisasi target dan realisasi
            $data_realisasi = $pekerjaan_realisasi->first();
            $targetkeu = $targetfisik = $realfisik = [];

            foreach ($data_realisasi as $key => $value) {
                if (strpos($key, '_') !== false) {
                    list($jenis, $bulan) = explode('_', $key);
                    ${$jenis}[$bulan] = $value;
                }
            }

            // Gabungkan realisasi keuangan per bulan ke dalam hasil
            $realisasi_keu = array_fill(1, 12, 0); // Inisialisasi nilai default untuk semua bulan
            $realisasi_keu_pr = array_fill(1, 12, 0); // Inisialisasi persen realisasi keuangan
            foreach ($realisasi_keuangan as $item) {
                $bulan = $item->bulan;
                $realisasi_keu[$bulan] = $item->total_jumlah;
            }

            // Hitung realisasi keuangan persen secara menaik
            $total_realisasi_keu = 0;

            foreach (range(1, 12) as $bulan) {
                $total_realisasi_keu += $realisasi_keu[$bulan];
                $realisasi_keu_pr[$bulan] = $pekerjaan->pagu > 0 ? number_format(($total_realisasi_keu / $pekerjaan->pagu) * 100,2) : number_format(0,2);
            }

            // Validasi jumlah target keuangan tidak melebihi pagu
            $this->_validateTargetKeu($targetkeu, $pekerjaan->pagu);

            // Hitung persentase target keuangan kumulatif
            $targetkeupr = $this->_calculateTargetKeuPercentage($targetkeu, $pekerjaan->pagu);
            $bulan = $this->loadBulan();
            $rules = $this->loadRulesSetting();
            $url_update = route('pekerjaan.paket.update-progres-fisik-keuangan', encrypt($kode));

            return response()->json([
                'status'  => 'success',
                'message' => 'Data retrieved successfully',
                'data'    => compact('targetkeupr', 'targetkeu', 'targetfisik', 'realfisik', 'realisasi_keu', 'realisasi_keu_pr', 'rules', 'pekerjaan', 'bulan', 'url_update')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan dalam pencarian data',
            ], 500);
        }
    }

    public function update_progres_fisik_keuangan(Request $request, $kode)
    {
        DB::beginTransaction();
        try {
            $kode = decrypt($kode);
            [
                $tahun, $kodeskpd, $kodebidang, $kodeprogram,
                $kodekegiatan, $kodesubkegiatan, $kodepekerjaan
            ] = explode('|', $kode);

            $totalinputpagu = array_sum(array_map('decimalFormat', $request->targetkeu));

            $pekerjaan = DB::table('transaksi.pekerjaan')
                ->select('pagu', 'pagu_p')
                ->where([
                    'tahun' => $tahun,
                    'kodeskpd' => $kodeskpd,
                    'kodebidang' => $kodebidang,
                    'kodeprogram' => $kodeprogram,
                    'kodekegiatan' => $kodekegiatan,
                    'kodesubkegiatan' => $kodesubkegiatan,
                    'kodepekerjaan' => $kodepekerjaan
                ])->first();

            if ($totalinputpagu > $pekerjaan->pagu_p) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Target Keuangan Melebihi Pagu Paket'
                ]);
            }

            $update_data = [
                'lastupdate' => now(),
                'pagu'       => $pekerjaan->pagu,
                'pagu_p'     => $pekerjaan->pagu_p
            ];

            foreach (range(1, 12) as $i) {
                $update_data["targetkeu_$i"] = decimalFormat($request->targetkeu[$i]);
                $update_data["targetfisik_$i"] = decimalFormat($request->targetfisik[$i]);
                $update_data["realfisik_$i"] = decimalFormat($request->realfisik[$i]);
            }

            DB::table('transaksi.pekerjaan_realisasi')
                ->where([
                    'tahun' => $tahun,
                    'kodeskpd' => $kodeskpd,
                    'kodebidang' => $kodebidang,
                    'kodeprogram' => $kodeprogram,
                    'kodekegiatan' => $kodekegiatan,
                    'kodesubkegiatan' => $kodesubkegiatan,
                    'kodepekerjaan' => $kodepekerjaan
                ])
                ->update($update_data);

            DB::commit();

            // Clear cache and optimize

            Cache::flush();

            return response()->json([
                'status' => 'success',
                'message' => 'Progres Pekerjaan Berhasil Diupdate'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => 'error',
                'message' => 'Progres Pekerjaan Gagal Diupdate'
            ]);
        }
    }

    // SP2D
    public function sp2d_belum_terhubung(Request $request)
    {
        $kode = decrypt($request->kode);
            [
                $tahun, $kodeskpd, $kodebidang, $kodeprogram,
                $kodekegiatan, $kodesubkegiatan, $kodepekerjaan
            ] = explode('|', $kode);

        $data = DB::table('transaksi.view_jurnalrincian_belum_terhubung_v2 as jbt')
            ->select('*')
            ->where('jbt.tahun', $tahun)
            ->where('jbt.kodeskpd', $kodeskpd)
            ->where('jbt.kodebidang', $kodebidang)
            ->where('jbt.kodeprogram', $kodeprogram)
            ->where('jbt.kodekegiatan', $kodekegiatan)
            ->where('jbt.kodesubkegiatan', $kodesubkegiatan);

        if ($request->has('sumber')) {
            if (strtolower($request->sumber) === 'manual') {
                $data->where('jbt.manual', '=', 1);
            } elseif (strtolower($request->sumber) === 'DTH/RTH SIPD RI') {
                $data->where(function ($q) {
                    $q->whereNull('jbt.manual')->orWhere('jbt.manual', 0);
                });
            }
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('kodepekerjaan', function ($item) use ($kodepekerjaan) {
                    return $kodepekerjaan;
                })
                ->addColumn('tanggal_sp2d', function ($item) {
                    return tgl_indo(date('Y-m-d', strtotime($item->tanggal_sp2d)));
                })
                ->addColumn('uraiskpd', function ($item) {
                    return $item->kodeskpd . '. ' . $item->uraiskpd;
                })
                ->addColumn('uraiprogram', function ($item) {
                    return $item->kodeprogram . '. ' . $item->uraiprogram;
                })
                ->addColumn('uraikegiatan', function ($item) {
                    return $item->kodekegiatan . '. ' . $item->uraikegiatan;
                })
                ->addColumn('uraisubkegiatan', function ($item) {
                    return $item->kodesubkegiatan . '. ' . $item->uraisubkegiatan;
                })
                ->addColumn('urairekening', function ($item) {
                    return $item->koderekening . '. ' . $item->urairekening;
                })
                ->addColumn('jumlah', function ($item) {
                    // Use jumlah_belum_diplot from view
                    return $item->jumlah_belum_diplot ?? 0;
                })
                ->addColumn('action', function ($item) {
                    return "<div class='badge-icon'>
                                <div class='dropdown d-inline-block'>
                                    <a class='nav-link dropdown-toggle arrow-none' id='dLabel3'
                                        data-bs-toggle='dropdown' href='javascript:void(0)' role='button' aria-haspopup='false'
                                        aria-expanded='false'>
                                        <i class='fa fa-ellipsis-h text-dark'></i>
                                    </a>
                                    <div class='dropdown-menu' aria-labelledby='dLabel3'>
                                        <a class='dropdown-item' href='javascript:void(0)' id='detail_sp2d_belum_terhubung'><b class='fas fa-search-plus'></b> Detail</a>
                                        <a class='dropdown-item' href='javascript:void(0)' id='link_sp2d'><b class='fas fa-link'></b> link</a>
                                    </div>
                                </div>
                            </div>";
                })
                ->rawColumns([])
                ->make(true);
        }
    }

    public function sp2d_telah_terhubung(Request $request)
    {
        $kode = decrypt($request->kode);
            [
                $tahun, $kodeskpd, $kodebidang, $kodeprogram,
                $kodekegiatan, $kodesubkegiatan, $kodepekerjaan
            ] = explode('|', $kode);

        $data = DB::table('transaksi.view_jurnalrincian_pekerjaan_v3 as jst')
            ->select('*')
            ->where('jst.tahun', $tahun)
            ->where('jst.kodeskpd', $kodeskpd)
            ->where('jst.kodebidang', $kodebidang)
            ->where('jst.kodeprogram', $kodeprogram)
            ->where('jst.kodekegiatan', $kodekegiatan)
            ->where('jst.kodesubkegiatan', $kodesubkegiatan)
            ->where('jst.kodepekerjaan', $kodepekerjaan);

        if ($request->has('sumber')) {
            if (strtolower($request->sumber) === 'manual') {
                $data->where('jst.manual', '=', 1);
            } elseif (strtolower($request->sumber) === 'sipd') {
                $data->where(function ($q) {
                    $q->whereNull('jst.manual')->orWhere('jst.manual', 0);
                });
            }
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('tanggal_sp2d', function ($item) {
                    return tgl_indo(date('Y-m-d', strtotime($item->tanggal_sp2d)));
                })
                ->addColumn('uraiskpd', function ($item) {
                    return $item->kodeskpd . '. ' . $item->uraiskpd;
                })
                ->addColumn('uraiprogram', function ($item) {
                    return $item->kodeprogram . '. ' . $item->uraiprogram;
                })
                ->addColumn('uraikegiatan', function ($item) {
                    return $item->kodekegiatan . '. ' . $item->uraikegiatan;
                })
                ->addColumn('uraisubkegiatan', function ($item) {
                    return $item->kodesubkegiatan . '. ' . $item->uraisubkegiatan;
                })
                ->addColumn('urairekening', function ($item) {
                    return $item->koderekening . '. ' . $item->urairekening;
                })
                ->addColumn('jumlah', function ($item) {
                    // Use jumlah_plot from view for 'telah terhubung'
                    return $item->jumlah_plot ?? 0;
                })
                ->addColumn('action', function ($item) {
                    return "<div class='badge-icon'>
                                <div class='dropdown d-inline-block'>
                                    <a class='nav-link dropdown-toggle arrow-none' id='dLabel3'
                                        data-bs-toggle='dropdown' href='javascript:void(0)' role='button' aria-haspopup='false'
                                        aria-expanded='false'>
                                        <i class='fa fa-ellipsis-h text-dark'></i>
                                    </a>
                                    <div class='dropdown-menu' aria-labelledby='dLabel3'>
                                        <a class='dropdown-item' href='javascript:void(0)' id='detail_sp2d_telah_terhubung'><b class='fas fa-search-plus'></b> Detail</a>
                                        <a class='dropdown-item' href='javascript:void(0)' id='unlink_sp2d'><b class='fas fa-unlink'></b> Unlink</a>
                                    </div>
                                </div>
                            </div>";
                })
                ->rawColumns([])
                ->make(true);
        }
    }

    public function detail_sp2d_belum_terhubung(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;
        $kodekegiatan = $request->kodekegiatan;
        $kodesubkegiatan = $request->kodesubkegiatan;
        $koderekening = $request->koderekening;
        $nomor_sp2d = $request->nomor_sp2d;

        $data = DB::table('transaksi.view_jurnalrincian_belum_terhubung_v2 as jbt')
            ->select('*')
            ->where('jbt.tahun', $tahun)
            ->where('jbt.kodeskpd', $kodeskpd)
            ->where('jbt.kodebidang', $kodebidang)
            ->where('jbt.kodeprogram', $kodeprogram)
            ->where('jbt.kodekegiatan', $kodekegiatan)
            ->where('jbt.kodesubkegiatan', $kodesubkegiatan)
            ->where('jbt.nomor_sp2d', $nomor_sp2d)
            ->where('jbt.koderekening', $koderekening);

        if ($request->has('sumber')) {
            if (strtolower($request->sumber) === 'manual') {
                $data->where('jbt.manual', '=', 1);
            } elseif (strtolower($request->sumber) === 'sipd') {
                $data->where(function ($q) {
                    $q->whereNull('jbt.manual')->orWhere('jbt.manual', 0);
                });
            }
        }

        $data = $data->first();

        if ($data) {
            // Formatting fields for frontend modal view
            $data->uraiskpd = $data->kodeskpd . '. ' . $data->uraiskpd;
            $data->uraiprogram = $data->kodeprogram . '. ' . $data->uraiprogram;
            $data->uraikegiatan = $data->kodekegiatan . '. ' . $data->uraikegiatan;
            $data->uraisubkegiatan = $data->kodesubkegiatan . '. ' . $data->uraisubkegiatan;
            $data->urairekening = $data->koderekening . '. ' . $data->urairekening;
            
            if ($data->tanggal_sp2d) {
                $data->tanggal_sp2d = tgl_indo(date('Y-m-d', strtotime($data->tanggal_sp2d)));
            }
            $data->jumlah = moneyFormat($data->jumlah_belum_diplot ?? 0);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data
        ]);
    }

    public function detail_sp2d_telah_terhubung(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;
        $kodekegiatan = $request->kodekegiatan;
        $kodesubkegiatan = $request->kodesubkegiatan;
        $koderekening = $request->koderekening;
        $nomor_sp2d = $request->nomor_sp2d;
        $kodepekerjaan = $request->kodepekerjaan;

        $data = DB::table('transaksi.view_jurnalrincian_pekerjaan_v3 as jst')
            ->select('*')
            ->where('jst.tahun', $tahun)
            ->where('jst.kodeskpd', $kodeskpd)
            ->where('jst.kodebidang', $kodebidang)
            ->where('jst.kodeprogram', $kodeprogram)
            ->where('jst.kodekegiatan', $kodekegiatan)
            ->where('jst.kodesubkegiatan', $kodesubkegiatan)
            ->where('jst.koderekening', $koderekening)
            ->where('jst.nomor_sp2d', $nomor_sp2d)
            ->where('jst.kodepekerjaan', $kodepekerjaan);

        if ($request->has('sumber')) {
            if (strtolower($request->sumber) === 'manual') {
                $data->where('jst.manual', '=', 1);
            } elseif (strtolower($request->sumber) === 'sipd') {
                $data->where(function ($q) {
                    $q->whereNull('jst.manual')->orWhere('jst.manual', 0);
                });
            }
        }

        $data = $data->first();

        if ($data) {
            // Formatting fields for frontend modal view
            $data->uraiskpd = $data->kodeskpd . '. ' . $data->uraiskpd;
            $data->uraiprogram = $data->kodeprogram . '. ' . $data->uraiprogram;
            $data->uraikegiatan = $data->kodekegiatan . '. ' . $data->uraikegiatan;
            $data->uraisubkegiatan = $data->kodesubkegiatan . '. ' . $data->uraisubkegiatan;
            $data->urairekening = $data->koderekening . '. ' . $data->urairekening;

            if ($data->tanggal_sp2d) {
                $data->tanggal_sp2d = tgl_indo(date('Y-m-d', strtotime($data->tanggal_sp2d)));
            }
            $data->jumlah = moneyFormat($data->jumlah_plot ?? 0);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data
        ]);
    }

    public function link_sp2d(Request $request)
    {
        $request->validate([
            'nomor_sp2d'            => 'required',
			'kodeskpd'              => 'required',
			'kodebidang'            => 'required',
			'kodeprogram'           => 'required',
			'kodekegiatan'          => 'required',
			'kodesubkegiatan'       => 'required',
			'koderekening'          => 'required',
			'kodepekerjaan'         => 'required',
			'jumlah'                => 'required'
        ]);

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');
            list($kodeakun, $kodekelompok, $kodejenis, $kodeobjek, $koderincianobjek, $kodesubrincianobjek) = explode('.', $request->koderekening);

            $getJumlahSp2d = DB::table('transaksi.view_jurnalrincian_belum_terhubung_v2')
                ->select('jumlah_jurnal', 'jumlah_belum_diplot')
                ->where([
                    'tahun'                 => $tahun,
                    'nomor_sp2d'            => $request->nomor_sp2d,
                    'kodeskpd'              => $request->kodeskpd,
                    'kodebidang'            => $request->kodebidang,
                    'kodeprogram'           => $request->kodeprogram,
                    'kodekegiatan'          => $request->kodekegiatan,
                    'kodesubkegiatan'       => $request->kodesubkegiatan,
                    'koderekening'          => $request->koderekening
                ])
                ->first();

            $jumlah_belum_diplot = $getJumlahSp2d ? $getJumlahSp2d->jumlah_belum_diplot : 0;
            $jumlah_jurnal = $getJumlahSp2d ? $getJumlahSp2d->jumlah_jurnal : 0;

            if (decimalFormat($request->jumlah) > $jumlah_belum_diplot) {
                return [
                    'message' => 'Jumlah nilai alokasi melebihi sisa nilai sp2d',
                    'errors' => [
                        'jumlah' => [
                            'Tidak boleh lebih dari ' . moneyFormat($jumlah_belum_diplot)
                        ]
                    ]
                ];
            }

            // Reset header jurnalrincian ke 0 agar konsisten dengan mode multi-paket
            DB::table('transaksi.jurnalrincian')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $request->kodeskpd)
                ->where('nobukti', $request->nomor_sp2d)
                ->where('kodebidang', $request->kodebidang)
                ->where('kodeprogram', $request->kodeprogram)
                ->where('kodekegiatan', $request->kodekegiatan)
                ->where('kodesubkegiatan', $request->kodesubkegiatan)
                ->where('kodeakun', (int) $kodeakun)
                ->where('kodekelompok', (int) $kodekelompok)
                ->where('kodejenis', (int) $kodejenis)
                ->where('kodeobjek', (int) $kodeobjek)
                ->where('koderincianobjek', (int) $koderincianobjek)
                ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                ->where('jumlah', (int) $jumlah_jurnal)
                ->update([
                    'kodepekerjaan' => 0
                ]);

            DB::table('transaksi.jurnalrincian_pekerjaan')->insert([
                'nobukti'               => $request->nomor_sp2d,
                'tahun'                 => $tahun,
                'kodeskpd'              => $request->kodeskpd,
                'kodebidang'            => $request->kodebidang,
                'kodeprogram'           => $request->kodeprogram,
                'kodekegiatan'          => $request->kodekegiatan,
                'kodesubkegiatan'       => $request->kodesubkegiatan,
                'kodepekerjaan'         => $request->kodepekerjaan,
                'kodeakun'              => (int) $kodeakun,
                'kodekelompok'          => (int) $kodekelompok,
                'kodejenis'             => (int) $kodejenis,
                'kodeobjek'             => (int) $kodeobjek,
                'koderincianobjek'      => (int) $koderincianobjek,
                'kodesubrincianobjek'   => (int) $kodesubrincianobjek,
                'jumlah'                => decimalFormat($request->jumlah),
                'jumlah_jurnal'         => $jumlah_jurnal
            ]);

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Link SP2D dengan Paket Pekerjaan Berhasil.',
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Link SP2D dengan Paket Pekerjaan Gagal.'
            ]);
        }
    }

    public function unlink_sp2d(Request $request)
    {
        $request->validate([
            'nomor_sp2d'            => 'required',
			'kodeskpd'              => 'required',
			'kodebidang'            => 'required',
			'kodeprogram'           => 'required',
			'kodekegiatan'          => 'required',
			'kodesubkegiatan'       => 'required',
			'koderekening'          => 'required',
			'kodepekerjaan'         => 'required'
        ]);

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');
            list($kodeakun, $kodekelompok, $kodejenis, $kodeobjek, $koderincianobjek, $kodesubrincianobjek) = explode('.', $request->koderekening);

            $deleted = DB::table('transaksi.jurnalrincian_pekerjaan')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $request->kodeskpd)
                ->where('nobukti', $request->nomor_sp2d)
                ->where('kodebidang', $request->kodebidang)
                ->where('kodeprogram', $request->kodeprogram)
                ->where('kodekegiatan', $request->kodekegiatan)
                ->where('kodesubkegiatan', $request->kodesubkegiatan)
                ->where('kodeakun', (int) $kodeakun)
                ->where('kodekelompok', (int) $kodekelompok)
                ->where('kodejenis', (int) $kodejenis)
                ->where('kodeobjek', (int) $kodeobjek)
                ->where('koderincianobjek', (int) $koderincianobjek)
                ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                ->where('kodepekerjaan', (int) $request->kodepekerjaan)
                ->delete();

            if ($deleted === 0) {
                // Fallback untuk data lama (1-to-1) yang kodepekerjaan-nya tersimpan di jurnalrincian
                $updatedLegacy = DB::table('transaksi.jurnalrincian')
                    ->where('tahun', $tahun)
                    ->where('kodeskpd', $request->kodeskpd)
                    ->where('nobukti', $request->nomor_sp2d)
                    ->where('kodebidang', $request->kodebidang)
                    ->where('kodeprogram', $request->kodeprogram)
                    ->where('kodekegiatan', $request->kodekegiatan)
                    ->where('kodesubkegiatan', $request->kodesubkegiatan)
                    ->where('kodeakun', (int) $kodeakun)
                    ->where('kodekelompok', (int) $kodekelompok)
                    ->where('kodejenis', (int) $kodejenis)
                    ->where('kodeobjek', (int) $kodeobjek)
                    ->where('koderincianobjek', (int) $koderincianobjek)
                    ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                    ->where('kodepekerjaan', (int) $request->kodepekerjaan)
                    ->update([
                        'kodepekerjaan' => 0
                    ]);

                if ($updatedLegacy === 0) {
                    DB::rollBack();
                    return response()->json([
                        'status'  => 'warning',
                        'message' => 'Data tautan paket tidak ditemukan.'
                    ]);
                }
            }

            $sisaTautan = DB::table('transaksi.jurnalrincian_pekerjaan')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $request->kodeskpd)
                ->where('nobukti', $request->nomor_sp2d)
                ->where('kodebidang', $request->kodebidang)
                ->where('kodeprogram', $request->kodeprogram)
                ->where('kodekegiatan', $request->kodekegiatan)
                ->where('kodesubkegiatan', $request->kodesubkegiatan)
                ->where('kodeakun', (int) $kodeakun)
                ->where('kodekelompok', (int) $kodekelompok)
                ->where('kodejenis', (int) $kodejenis)
                ->where('kodeobjek', (int) $kodeobjek)
                ->where('koderincianobjek', (int) $koderincianobjek)
                ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                ->exists();

            if (!$sisaTautan) {
                DB::table('transaksi.jurnalrincian')
                    ->where('tahun', $tahun)
                    ->where('kodeskpd', $request->kodeskpd)
                    ->where('nobukti', $request->nomor_sp2d)
                    ->where('kodebidang', $request->kodebidang)
                    ->where('kodeprogram', $request->kodeprogram)
                    ->where('kodekegiatan', $request->kodekegiatan)
                    ->where('kodesubkegiatan', $request->kodesubkegiatan)
                    ->where('kodeakun', (int) $kodeakun)
                    ->where('kodekelompok', (int) $kodekelompok)
                    ->where('kodejenis', (int) $kodejenis)
                    ->where('kodeobjek', (int) $kodeobjek)
                    ->where('koderincianobjek', (int) $koderincianobjek)
                    ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                    ->update([
                        'kodepekerjaan' => 0
                    ]);
            }

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Unlink SP2D dengan Paket Pekerjaan Berhasil.',
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Unlink SP2D dengan Paket Pekerjaan Gagal.'
            ]);
        }
    }

    // Penyelesaian
    public function updatePenyelesaian(Request $request, $kode)
    {
        if ($request->tanggal_bap === 'null') {
            $request->merge(['tanggal_bap' => null]);
        } elseif ($request->tanggal_bap) {
            try {
                $request->merge(['tanggal_bap' => \Carbon\Carbon::createFromFormat('d/m/Y', $request->tanggal_bap)->format('Y-m-d')]);
            } catch (\Exception $e) {}
        }

        if ($request->tanggal_bast === 'null') {
            $request->merge(['tanggal_bast' => null]);
        } elseif ($request->tanggal_bast) {
            try {
                $request->merge(['tanggal_bast' => \Carbon\Carbon::createFromFormat('d/m/Y', $request->tanggal_bast)->format('Y-m-d')]);
            } catch (\Exception $e) {}
        }

        if ($request->nomor_bap === 'null') {
            $request->merge(['nomor_bap' => null]);
        }
        if ($request->nomor_bast === 'null') {
            $request->merge(['nomor_bast' => null]);
        }

        $request->validate([
            'tanggal_bast'   => 'nullable|date',
            'nomor_bast'     => 'nullable|string',
            'tanggal_bap'    => 'nullable|date',
            'nomor_bap'      => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');
            $kode = decrypt($kode);
            [
                $tahun, $kodeskpd, $kodebidang, $kodeprogram,
                $kodekegiatan, $kodesubkegiatan, $kodepekerjaan
            ] = explode('|', $kode);

            // Get existing data
            $existing = DB::table('transaksi.pekerjaan_penyelesaian')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $kodeskpd)
                ->where('kodebidang', $kodebidang)
                ->where('kodeprogram', $kodeprogram)
                ->where('kodekegiatan', $kodekegiatan)
                ->where('kodesubkegiatan', $kodesubkegiatan)
                ->where('kodepekerjaan', $kodepekerjaan)
                ->first();

            $updateData = [
                'updated_at' => now()
            ];

            if ($request->has('tanggal_bast')) $updateData['tanggal_bast'] = $request->tanggal_bast;
            if ($request->has('nomor_bast')) $updateData['nomor_bast'] = $request->nomor_bast;
            if ($request->has('tanggal_bap')) $updateData['tanggal_bap'] = $request->tanggal_bap;
            if ($request->has('nomor_bap')) $updateData['nomor_bap'] = $request->nomor_bap;

            // Handle file uploads
            $basePath = "penyelesaian_pekerjaan/{$tahun}/{$kodeskpd}/{$kodeprogram}/{$kodekegiatan}/{$kodesubkegiatan}/{$kodepekerjaan}";
            
            if ($request->hasFile('file_bast')) {
                $file = $request->file('file_bast');
                $fileName = uniqid() . '-bast-' . $file->getClientOriginalName();
                $filePath = "{$basePath}/{$fileName}";
                Storage::disk('minio_dokumen')->put($filePath, file_get_contents($file));
                $updateData['file_bast'] = $filePath;
            }

            if ($request->hasFile('file_bap')) {
                $file = $request->file('file_bap');
                $fileName = uniqid() . '-bap-' . $file->getClientOriginalName();
                $filePath = "{$basePath}/{$fileName}";
                Storage::disk('minio_dokumen')->put($filePath, file_get_contents($file));
                $updateData['file_bap'] = $filePath;
            }

            if ($existing) {
                DB::table('transaksi.pekerjaan_penyelesaian')
                    ->where('tahun', $tahun)
                    ->where('kodeskpd', $kodeskpd)
                    ->where('kodebidang', $kodebidang)
                    ->where('kodeprogram', $kodeprogram)
                    ->where('kodekegiatan', $kodekegiatan)
                    ->where('kodesubkegiatan', $kodesubkegiatan)
                    ->where('kodepekerjaan', $kodepekerjaan)
                    ->update($updateData);
            } else {
                $insertData = array_merge([
                    'tahun'             => $tahun,
                    'kodeskpd'          => $kodeskpd,
                    'kodebidang'        => $kodebidang,
                    'kodeprogram'       => $kodeprogram,
                    'kodekegiatan'      => $kodekegiatan,
                    'kodesubkegiatan'   => $kodesubkegiatan,
                    'kodepekerjaan'     => $kodepekerjaan,
                    'created_at'        => now()
                ], $updateData);

                DB::table('transaksi.pekerjaan_penyelesaian')->insert($insertData);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data pelaksanaan berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui data pelaksanaan.',
                'error'   => $e->getMessage() // Tambahkan detail error untuk debugging
            ], 500);
        }
    }

    public function detailPenyelesaian(Request $request, $kode)
    {
        try {
            $kode = decrypt($kode);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            $data = PaketPenyelesaian::select(
                        "tahun",
                        "kodeskpd",
                        "kodebidang",
                        "kodeprogram",
                        "kodekegiatan",
                        "kodesubkegiatan",
                        "kodepekerjaan",
                        "tanggal_bast",
                        "nomor_bast",
                        "tanggal_bap",
                        "nomor_bap",
                        "file_bast",
                        "file_bap",
                        "created_at",
                        "updated_at",
                    )
                    ->where('tahun', $tahun)
                    ->where('kodeskpd', $kodeskpd)
                    ->where('kodebidang', $kodebidang)
                    ->where('kodeprogram', $kodeprogram)
                    ->where('kodekegiatan', $kodekegiatan)
                    ->where('kodesubkegiatan', $kodesubkegiatan)
                    ->where('kodepekerjaan', $kodepekerjaan)
                    ->first();

            return response()->json([
                'status'            => 'success',
                'message'           => 'Data retrieved successfully',
                'data'              => $data,
            ]);

        } catch (\Exception $e) {
            // Penanganan error umum

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan dalam pencarian data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // Pelaksanaan
    public function updatePelaksanaan(Request $request, $kode)
    {
        $request->validate([
            'tanggalpelaksanaan'        => 'nullable',
            'tanggal_sppbj'             => 'nullable',
            'nomor_sppbj'               => 'nullable',
            'tanggal_spmk'              => 'nullable',
            'nomor_spmk'                => 'nullable',
            'tanggal_kontrak'           => 'nullable',
            'nomor_kontrak'             => 'nullable',
            'jeniskontrak'              => 'nullable',
            'pelaksana_nilaikontrak'    => 'nullable',
            'hps'                       => 'nullable',
            'pelaksana_nama'            => 'nullable',
            'pelaksana_alamat'          => 'nullable',
            'pelaksana_telepon'         => 'nullable'
        ]);

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');
            $kode = decrypt($kode);
            [
                $tahun, $kodeskpd, $kodebidang, $kodeprogram,
                $kodekegiatan, $kodesubkegiatan, $kodepekerjaan
            ] = explode('|', $kode);

            $tanggalpelaksanaan = $request->tanggalpelaksanaan;

            $tanggal_pelaksanaan_mulai = null;
            $tanggal_pelaksanaan_akhir = null;

            if (!empty($tanggalpelaksanaan) && str_contains($tanggalpelaksanaan, '-')) {
                $parts = explode('-', $tanggalpelaksanaan);

                if (count($parts) == 2) {
                    $tanggal_pelaksanaan_mulai = date("Y-m-d", strtotime(str_replace('/', '-', trim($parts[0]))));
                    $tanggal_pelaksanaan_akhir = date("Y-m-d", strtotime(str_replace('/', '-', trim($parts[1]))));
                }
            }

            // Data untuk di-upsert
            $data = [
                'tahun'                     => $tahun,
                'kodeskpd'                  => $kodeskpd,
                'kodebidang'                => $kodebidang,
                'kodeprogram'               => $kodeprogram,
                'kodekegiatan'              => $kodekegiatan,
                'kodesubkegiatan'           => $kodesubkegiatan,
                'kodepekerjaan'             => $kodepekerjaan,
                'tanggal_pelaksanaan_mulai' => $tanggal_pelaksanaan_mulai,
                'tanggal_pelaksanaan_akhir' => $tanggal_pelaksanaan_akhir,
                'tanggal_sppbj'             => toPgDate($request->tanggal_sppbj),
                'nomor_sppbj'               => $request->nomor_sppbj,
                'tanggal_spmk'              => toPgDate($request->tanggal_spmk),
                'nomor_spmk'                => $request->nomor_spmk,
                'tanggal_kontrak'           => toPgDate($request->tanggal_kontrak),
                'nomor_kontrak'             => $request->nomor_kontrak,
                'jenis_kontrak'             => $request->jenis_kontrak,
                'nilai_kontrak'             => decimalFormat($request->nilai_kontrak ?? 0),
                'hps'                       => decimalFormat($request->hps ?? 0),
                'pelaksana_nama'            => $request->pelaksana_nama,
                'pelaksana_alamat'          => $request->pelaksana_alamat,
                'pelaksana_telepon'         => $request->pelaksana_telepon,
                'created_at'                => date('Y-m-d H:i:s'),
                'updated_at'                => date('Y-m-d H:i:s')
            ];

            $uniqueColumns = ['tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan', 'kodesubkegiatan', 'kodepekerjaan'];

            $updateColumns = [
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
                'updated_at'
            ];

            DB::table('transaksi.pekerjaan_pelaksanaan')->upsert([$data], $uniqueColumns, $updateColumns);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data pelaksanaan berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui data pelaksanaan.',
                'error'   => $e->getMessage() // Tambahkan detail error untuk debugging
            ], 500);
        }
    }

    public function detailPelaksanaan(Request $request, $kode)
    {
        try {
            $kode = decrypt($kode);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            $data = PaketPelaksanaan::select(
                        "pekerjaan_pelaksanaan.*",
                        "jenis_kontrak.urai as jenis_kontrak_urai"
                    )
                    ->leftJoin('master.jenis_kontrak', 'jenis_kontrak.id','pekerjaan_pelaksanaan.jenis_kontrak')
                    ->where('tahun', $tahun)
                    ->where('kodeskpd', $kodeskpd)
                    ->where('kodebidang', $kodebidang)
                    ->where('kodeprogram', $kodeprogram)
                    ->where('kodekegiatan', $kodekegiatan)
                    ->where('kodesubkegiatan', $kodesubkegiatan)
                    ->where('kodepekerjaan', $kodepekerjaan)
                    ->first();

            if ($data) {
                if ($data->tanggal_pelaksanaan_mulai !== null && $data->tanggal_pelaksanaan_akhir !== null) {
                    $data->tanggal_pelaksanaan = dateFormat($data->tanggal_pelaksanaan_mulai)
                        . ' - '
                        . dateFormat($data->tanggal_pelaksanaan_akhir);
                } else {
                    $data->tanggal_pelaksanaan = null;
                }

                $data->nilai_kontrak = number_format($data->nilai_kontrak, 0,',', '.');
                $data->hps = number_format($data->hps, 0,',', '.');
                $data->tanggal_sppbj = $data->tanggal_sppbj ? date('d/m/Y', strtotime($data->tanggal_sppbj)) : null;
                $data->tanggal_spmk = $data->tanggal_spmk ? date('d/m/Y', strtotime($data->tanggal_spmk)) : null;
                $data->tanggal_kontrak = $data->tanggal_kontrak ? date('d/m/Y', strtotime($data->tanggal_kontrak)) : null;
            }

            return response()->json([
                'status'            => 'success',
                'message'           => 'Data retrieved successfully',
                'data'              => $data,
            ]);

        } catch (\Exception $e) {
            // Penanganan error umum

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan dalam pencarian data',
            ], 500);
        }
    }

    public function getJenisKontrak(Request $request)
	{
		$jenispengadaan = $request->jenispengadaan;
        $data = DB::table('master.jenis_kontrak as jk')
                ->select(
                    'jk.id AS jenis_kontrak_id',
                    'jk.urai AS jenis_kontrak_urai'
                )
                ->leftJoin('master.map_jenis_kontak_pengadaan as mjkp', function($join){
                    $join->on('mjkp.id_jenis_kontrak', 'jk.id');
                })
                ->where('mjkp.id_jenispengadaan', $jenispengadaan)
                ->orderBy('mjkp.id_jenispengadaan')
                ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data
        ]);
	}

    // Dokumen Pendukung
    public function ListDokumenPendukung(Request $request)
    {
        $tahun = Session::get('tahun');
        $kode = decrypt($request->kode);
        list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

        $data = DB::table('transaksi.dokumen_pendukung as dp')
                ->select(
                    "dp.*",
                    "u.nama as uploaded_by"
                )
                ->leftJoin('transaksi.pekerjaan as p', function($join){
                    $join->on('p.tahun', 'dp.tahun');
                    $join->on('p.kodeskpd', 'dp.kodeskpd');
                    $join->on('p.kodebidang', 'dp.kodebidang');
                    $join->on('p.kodeprogram', 'dp.kodeprogram');
                    $join->on('p.kodekegiatan', 'dp.kodekegiatan');
                    $join->on('p.kodesubkegiatan', 'dp.kodesubkegiatan');
                    $join->on('p.kodepekerjaan', 'dp.kodepekerjaan');
                })
                ->leftJoin('public.users as u', 'u.id', 'dp.uploaded_by')
			    ->where('dp.tahun', $tahun)
			    ->where('dp.kodeskpd', $kodeskpd)
			    ->where('dp.kodebidang', $kodebidang)
			    ->where('dp.kodeprogram', $kodeprogram)
			    ->where('dp.kodekegiatan', $kodekegiatan)
			    ->where('dp.kodesubkegiatan', $kodesubkegiatan)
                ->where('dp.kodepekerjaan', $kodepekerjaan)
                ->orderBy('dp.id');

        if ($request->ajax()) {
            return Datatables::of($data)->addIndexColumn()
                    ->addColumn('id', function ($row) {
                        return encrypt($row->id);
                    })
                    ->addColumn('tgl_upload', function ($row) {
                        return $row->tgl_upload ? tgl_indo(date('Y-m-d-H-i-s', strtotime($row->tgl_upload))) : null;
                    })
                    ->addColumn('download', function ($row) {
                        if (!empty($row->path) && Storage::disk('minio_dokumen')->exists($row->path)) {
                            $url_download = route('pekerjaan.paket.download-dokumen-pendukung', encrypt($row->id));
                            return "<button type='button' class='btn btn-success btn-sm' id='download_dokumen' data-url='{$url_download}'>
                                        <i class='fa fa-download'></i> Download
                                    </button>";
                        } else {
                            return "";
                        }

                    })
                    ->rawColumns(['download'])
                    ->make(true);
        }
    }

    public function UploadDokumenPendukung(Request $request)
    {
        $request->validate([
            'id'                => 'required',
            'berkas'            => 'required|mimes:pdf|max:2048',
            'kodeskpd'          => 'required',
            'kodebidang'        => 'required',
            'kodeprogram'       => 'required',
            'kodekegiatan'      => 'required',
            'kodesubkegiatan'   => 'required',
            'kodepekerjaan'     => 'required',
        ]);

        $tahun = session('tahun');
        $id = decrypt($request->id);
        $file = $request->file('berkas');

        $path = "dokumen_pendukung/{$request->kodeskpd}/{$request->kodeprogram}/{$request->kodekegiatan}/{$request->kodesubkegiatan}/{$request->kodepekerjaan}/{$id}";
        $fileName = uniqid() . '-' . $file->getClientOriginalName();
        $filePath = "$path/$fileName";

        DB::beginTransaction();
        try {
            Storage::disk('minio_dokumen')->put($filePath, file_get_contents($file));

            DB::table('transaksi.dokumen_pendukung')
                ->where('id', $id)
                ->where('kodepekerjaan', $request->kodepekerjaan)
                ->where('tahun', $tahun)
                ->update([
                    'original_filename' => $file->getClientOriginalName(),
                    'filename'          => $fileName,
                    'tgl_upload'        => now(),
                    'uploaded_by'       => Auth::id(),
                    'path'              => $filePath
                ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Supporting file uploaded successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat mengupload file. Silakan coba lagi.'
            ]);
        }
    }

    public function DownloadDokumenPendukung(Request $request, $id)
	{
        $tahun = session('tahun');
		$id = decrypt($id);

		try {
			$dokumen = DB::table('transaksi.dokumen_pendukung')
                ->select('*')
                ->where('id', $id)
                ->where('tahun', $tahun)
                ->first($id);

            if (!$dokumen) {
                abort(404, "Dokumen tidak ditemukan di database.");
            }

            if (!Storage::disk('minio_dokumen')->exists($dokumen->path)) {
                abort(404, "File tidak ditemukan di penyimpanan.");
            }

            $file = Storage::disk('minio_dokumen')->get($dokumen->path);
            $mimeType = Storage::disk('minio_dokumen')->mimeType($dokumen->path);

            return response()->make($file, 200, array(
                'Content-Type'              => $mimeType,
                'Content-Disposition'       => 'inline; filename="' . $dokumen->original_filename . '"'
            ));
		} catch (Exception $e) {
			// Tangani kesalahan jika ada
            abort(500, $e->getMessage());
		}
	}

    public function SinkronisasiDokumenPendukung(Request $request)
    {
        try {
            $tahun = session('tahun');
            $kode = decrypt($request->kode);
            list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

            if (!$kodepekerjaan || !$tahun) {
                return response()->json([
                    'status' => 'error',
                    'toast' => 'Kode pekerjaan atau tahun tidak ditemukan!'
                ]);
            }

            $dokumen_pendukung = DB::table('master.dokumen_pendukung')->where('tahun', $tahun)->where('is_aktif', true)->where('deleted_at', null)->get();
            $existingIds = DB::table('transaksi.dokumen_pendukung')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $kodeskpd)
			    ->where('kodebidang', $kodebidang)
			    ->where('kodeprogram', $kodeprogram)
			    ->where('kodekegiatan', $kodekegiatan)
			    ->where('kodesubkegiatan', $kodesubkegiatan)
                ->where('kodepekerjaan', $kodepekerjaan)
                ->pluck('dokumen_pendukung_id')
                ->toArray();

            $insertData = [];
            foreach ($dokumen_pendukung as $value) {
                if (!in_array($value->id, $existingIds)) {
                    $insertData[] = [
                        'tahun'                => $tahun,
                        'kodeskpd'             => $kodeskpd,
                        'kodebidang'           => $kodebidang,
                        'kodeprogram'          => $kodeprogram,
                        'kodekegiatan'         => $kodekegiatan,
                        'kodesubkegiatan'      => $kodesubkegiatan,
                        'kodepekerjaan'        => $kodepekerjaan,
                        'dokumen_pendukung_id' => $value->id,
                        'nama_dokumen'         => $value->nama_dokumen,
                    ];
                }
            }

            if (!empty($insertData)) {
                DB::table('transaksi.dokumen_pendukung')->insert($insertData);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Sinkronisasi Format Dokumen Berhasil!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    // Laporan Lapangan
    public function listLaporanLapangan(Request $request)
    {
        $tahun = Session::get('tahun');
        $kode = decrypt($request->kode);
        list($tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan) = explode('|', $kode);

        $data = DB::table('transaksi.report_lapangan as rl')
                ->select(
                    "rl.*",
                    "u.nama as created_by",
                    "u2.nama as updated_by",
                )
                ->leftJoin('public.users as u', 'u.id', 'rl.created_by')
                ->leftJoin('public.users as u2', 'u2.id', 'rl.updated_by')
                ->where('rl.tahun', $tahun)
			    ->where('rl.kodeskpd', $kodeskpd)
			    ->where('rl.kodebidang', $kodebidang)
			    ->where('rl.kodeprogram', $kodeprogram)
			    ->where('rl.kodekegiatan', $kodekegiatan)
			    ->where('rl.kodesubkegiatan', $kodesubkegiatan)
                ->where('rl.kodepekerjaan', $kodepekerjaan)
                ->orderBy('rl.tanggal', 'asc')
                ->orderBy('rl.realfisik', 'asc');

        if ($request->ajax()) {
            return Datatables::of($data)->addIndexColumn()
                    ->addColumn('id', function ($row) {
                        return encrypt($row->id);
                    })
                    ->addColumn('foto', function ($row) {
                        $fotoList = json_decode($row->foto, true);
                        $result = [];

                        foreach ($fotoList as $foto) {
                            try {
                                $filePath = $foto['path'];
                                $fileContents = Storage::disk('minio_dokumen')->get($filePath);
                                $mime = Storage::disk('minio_dokumen')->mimeType($filePath);
                                $base64 = 'data:' . $mime . ';base64,' . base64_encode($fileContents);

                                $result[] = [
                                    'filename' => $foto['filename'],
                                    'original' => $foto['original'],
                                    'uploaded_at' => $foto['uploaded_at'],
                                    'uploaded_by' => $foto['uploaded_by'],
                                    'base64' => $base64
                                ];
                            } catch (\Exception $e) {
                                // Optional: log jika gagal baca file
                                $result[] = [
                                    'filename' => $foto['filename'],
                                    'error' => 'Gagal membaca file'
                                ];
                            }
                        }

                        return $result;
                    })
                    ->addColumn('created_at', function ($row) {
                        return $row->created_at ? tgl_indo(date('Y-m-d-H-i-s', strtotime($row->created_at))) : null;
                    })
                    ->addColumn('updated_at', function ($row) {
                        return $row->updated_at ? tgl_indo(date('Y-m-d-H-i-s', strtotime($row->updated_at))) : null;
                    })
                    ->addColumn('lokasi', function ($row) {
                        return json_decode($row->lokasi);
                    })
                    ->addColumn('bulan', function ($row) {
                        return \Carbon\Carbon::parse($row->tanggal)->translatedFormat('F Y');
                    })
                    ->rawColumns([])
                    ->make(true);
        }
    }

    // Pengaturan
    public function rules_list(Request $request)
    {
        $bulan = $this->loadBulan();
        $rules = $this->loadRulesSetting();

        $data = [];
        foreach ($bulan as $key => $value) {
            $data[] = [
                'id'                    => $key,
                'bulan'                 => $value,
                'target_keuangan'       => $rules['rules_target_keuangan'][$key] ?? false, // Pastikan key ada untuk menghindari error
                'target_fisik'          => $rules['rules_target_fisik'][$key] ?? false, // Pastikan key ada untuk menghindari error
                'realisasi_keuangan'    => $rules['rules_realisasi_fisik'][$key] ?? false, // Pastikan key ada untuk menghindari error
            ];
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->rawColumns([])
                ->make(true);
        }
    }

    public function rules_update(Request $request)
    {
        DB::beginTransaction();
		try {
            $target_keu = array_fill(1, 12, false);
            $target_fis = array_fill(1, 12, false);
            $real_fis = array_fill(1, 12, false);

            foreach ($request->target_keu ?? [] as $value) {
                $target_keu[$value] = true;
            }

            foreach ($request->target_fis ?? [] as $value) {
                $target_fis[$value] = true;
            }

            foreach ($request->real_fis ?? [] as $value) {
                $real_fis[$value] = true;
            }

            $data = [
                'rules_target_fisik'    => $target_fis,
                'rules_realisasi_fisik' => $real_fis,
                'rules_target_keuangan' => $target_keu
            ];

            DB::table('master.settingtahun')->where('tahun', Session::get('tahun'))->update($data);

			DB::commit();
            Cache::flush();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data Berhasil Diupdate'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong

            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal diupdate'
            ]);
		}
    }

    // Paket selesai
    public function paketSelesai(Request $request)
    {
        // Aturan validasi untuk setiap item pada array rowsData
        $rules = [
            'rowsData'                        => 'required|array',
            'rowsData.*.kodeskpd'             => 'required|string',
            'rowsData.*.kodebidang'           => 'required|string',
            'rowsData.*.kodeprogram'          => 'required|string',
            'rowsData.*.kodekegiatan'         => 'required|string',
            'rowsData.*.kodesubkegiatan'      => 'required|string',
            'rowsData.*.kodepekerjaan'        => 'required|string',
        ];

        // Pesan error kustom (opsional)
        $messages = [
            'rowsData.required'                     => 'Data paket harus diisi.',
            'rowsData.array'                        => 'Format data paket tidak valid.',
            'rowsData.*.kodeskpd.required'          => 'Kode SKPD tidak boleh kosong.',
            'rowsData.*.kodebidang.required'        => 'Kode bidang tidak boleh kosong.',
            'rowsData.*.kodeprogram.required'       => 'Kode program tidak boleh kosong.',
            'rowsData.*.kodekegiatan.required'      => 'Kode kegiatan tidak boleh kosong.',
            'rowsData.*.kodesubkegiatan.required'   => 'Kode subkegiatan tidak boleh kosong.',
            'rowsData.*.kodepekerjaan.required'     => 'Kode pekerjaan tidak boleh kosong.',
        ];

        // Validasi menggunakan $this->validate()
        $this->validate($request, $rules, $messages);

        // Pastikan untuk mengambil data array rowsData
        $validatedData = $request->only('rowsData');

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');

            // Iterasi setiap item pada rowsData
            foreach ($validatedData['rowsData'] as $item) {
                // Data untuk di-upsert
                $data = [
                    'paket_selesai' => true,
                    'updated_at'    => now(),
                    'updated_by'    => Auth::user()->id
                ];

                DB::table('transaksi.pekerjaan')
                    ->where([
                        'tahun'           => $tahun,
                        'kodeskpd'        => $item['kodeskpd'],
                        'kodebidang'      => $item['kodebidang'],
                        'kodeprogram'     => $item['kodeprogram'],
                        'kodekegiatan'    => $item['kodekegiatan'],
                        'kodesubkegiatan' => $item['kodesubkegiatan'],
                        'kodepekerjaan'   => $item['kodepekerjaan'],
                    ])
                    ->update($data);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil diperbarui.',
                'redirect' => url()->previous()
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui data.',
                'error'   => $e->getMessage() // Detail error untuk debugging
            ], 500);
        }
    }

    // Set PPK dan PPTK
    public function setPpkPptk(Request $request)
    {
        $rules = [
            'rowsData'      => 'required'
        ];

        $messages = [
            'rowsData.required'   => 'Data paket harus diisi.'
        ];

        $this->validate($request, $rules, $messages);

        $validatedData = $request->only('rowsData');

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');

            foreach (json_decode($validatedData['rowsData'], true) as $item) {
                $data = [
                    'kodeppk'       => $request->ppk,
                    'kodepptk'      => $request->pptk,
                    'updated_at'    => now(),
                    'updated_by'    => Auth::user()->id
                ];

                DB::table('transaksi.pekerjaan')
                    ->where([
                        'tahun'           => $tahun,
                        'kodeskpd'        => $item['kodeskpd'],
                        'kodebidang'      => $item['kodebidang'],
                        'kodeprogram'     => $item['kodeprogram'],
                        'kodekegiatan'    => $item['kodekegiatan'],
                        'kodesubkegiatan' => $item['kodesubkegiatan'],
                        'kodepekerjaan'   => $item['kodepekerjaan'],
                    ])
                    ->update($data);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui data.',
                'error'   => $e->getMessage() // Detail error untuk debugging
            ], 500);
        }
    }

    public function getPpk(Request $request)
    {
        $tahun     = session('tahun');
        $rolePpkId = 4;
        $aksesSkpd = $this->aksesKegiatan('skpd');

        $query = DB::table('public.users as u')
            ->join('public.model_has_roles as mhr', 'u.id', '=', 'mhr.model_id')
            ->join('public.roles         as r',  'r.id', '=', 'mhr.role_id')
            ->join('public.userskpd      as us', function($join) use ($tahun) {
                $join->on('u.id',      '=', 'us.iduser')
                    ->where('us.tahun', '=', $tahun);
            })
            ->join('master.skpd         as s',  function($join) use ($tahun) {
                $join->on('s.kodeskpd', '=', 'us.kodeskpd')
                    ->where('s.tahun',    '=', $tahun);
            })
            ->where('r.id', $rolePpkId)
            ->whereNull('u.deleted_at')
            ->where('u.status', 'aktif')
            ->whereIn('us.kodeskpd', $aksesSkpd)
            ->when($request->filled('q'), function($q) use ($request) {
                $search = '%'.$request->q.'%';
                $q->where(function($q2) use ($search) {
                    $q2->where('u.nama',     'ilike', $search)
                    ->orWhere('s.uraiskpd','ilike', $search);
                });
            })
            ->orderBy('us.kodeskpd')
            ->select([
                'u.id',
                'u.nama',
                'u.nip',
                'us.kodeskpd',
                's.uraiskpd'
            ]);

        $data = $query->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ]);
    }

    public function getPptk(Request $request)
    {
        $tahun      = session('tahun');
        $rolePptkId = 5;
        $aksesSkpd  = $this->aksesKegiatan('skpd'); // array kode SKPD yang diizinkan

        $data = DB::table('public.users as u')
            ->join('public.model_has_roles as mhr', 'u.id', '=', 'mhr.model_id')
            ->join('public.roles         as r',  'r.id', '=', 'mhr.role_id')
            ->join('public.userskpd      as us', function($join) use ($tahun) {
                $join->on('u.id',      '=', 'us.iduser')
                    ->where('us.tahun', '=', $tahun);
            })
            ->join('master.skpd         as s',  function($join) use ($tahun) {
                $join->on('s.kodeskpd', '=', 'us.kodeskpd')
                    ->where('s.tahun',    '=', $tahun);
            })
            ->where('r.id', $rolePptkId)
            ->whereNull('u.deleted_at')
            ->where('u.status', 'aktif')
            ->whereIn('us.kodeskpd', $aksesSkpd)
            ->orderBy('us.kodeskpd')
            ->select([
                'u.id',
                'u.nama',
                'u.nip',
                'us.kodeskpd',
                's.uraiskpd',
            ])
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ]);
    }

    public function integrasiDetailSpse(Request $request)
    {
        $tahun = Session::get('tahun');
        $kode_spse = anti_injeksi($request->kode_spse);

        $data = DB::table('tarik.spse')
            ->select([
                'spse.tipe',
                'spse.tahun_anggaran',
                'spse.kd_klpd',
                'spse.kd_satker',
                'satker.uraiskpd as urai_satker',
                'spse.kd_spse',
                'spse.kd_rup',
                'spse.nama_paket',
                DB::raw('COALESCE(spse.pagu, 0) as pagu'),
                DB::raw('COALESCE(spse.hps, 0) as hps'),
                DB::raw('COALESCE(spse.nilai_penawaran, 0) as nilai_penawaran'),
                DB::raw('COALESCE(spse.nilai_terkoreksi, 0) as nilai_terkoreksi'),
                DB::raw('COALESCE(spse.nilai_negosiasi, 0) as nilai_negosiasi'),
                DB::raw('COALESCE(spse.nilai_kontrak, 0) as nilai_kontrak'),
                DB::raw('COALESCE(spse.nilai_pdn_kontrak, 0) as nilai_pdn_kontrak'),
                DB::raw('COALESCE(spse.nilai_umk_kontrak, 0) as nilai_umk_kontrak'),
                'spse.sumber_dana',
                'spse.kualifikasi_paket',
                'spse.jenis_pengadaan',
                'spse.mtd_pemilihan',
                'spse.mtd_evaluasi',
                'spse.mtd_kualifikasi',
                'spse.kontrak_pembayaran',
                'spse.status_paket',
                'spse.tgl_buat_paket',
                'spse.nip_nama_ppk',
                'spse.nip_ppk',
                'spse.nama_ppk',
                'spse.nip_nama_pp',
                'spse.lokasi_pekerjaan',
                'spse.npwp_penyedia',
                'spse.nama_penyedia',
                'ses2.alamat_penyedia',
                'sek.bentuk_usaha_penyedia',
                'sek.tipe_penyedia',
                'sek.wakil_sah_penyedia',
                'sek.jabatan_wakil_penyedia',
                'sek.jenis_kontrak',
                'sek.nama_rek_bank',
                'sek.no_rek_bank',
                'sek.nama_pemilik_rek_bank',
                'ses.no_sppbj',
                'ses.tgl_sppbj',
                'ses.kota_sppbj',
                'sek.no_kontrak',
                'sek.tgl_kontrak',
                'sek.kota_kontrak',
                'sek.tgl_kontrak_awal',
                'sek.tgl_kontrak_akhir',
                DB::raw('COALESCE(sek.nilai_pdn_kontrak, 0) as nilai_pdn_ekontrak'),
                DB::raw('COALESCE(sek.nilai_umk_kontrak, 0) as nilai_umk_ekontrak'),
                'sek.jenis_kontrak',
                'ses2.no_spmk_spp',
                'ses2.tgl_spmk_spp',
                'ses2.kota_spmk_spp',
                'ses2.tgl_mulai_pekerjaan',
                'ses2.tgl_selesai_pekerjaan',
                'ses2.waktu_penyelesaian',
                'seb.no_bast',
                'seb.tgl_bast',
                'seb.no_bap',
                'seb.tgl_bap',
                'seb.besar_pembayaran',
                'seb.progres_pekerjaan',
                'seb.cara_pembayaran_kontrak',
                'seb.status_kontrak',
                'seb.tgl_penetapan_status_kontrak',
                'seb.alasan_penetapan_status_kontrak'
            ])
            ->leftJoin('master.skpd as satker', function ($join) {
                $join->on('spse.kd_satker', '=', 'satker.kodeskpd');
                $join->on('satker.tahun', '=', 'spse.tahun_anggaran');
            })
            ->leftJoin('tarik.spse_ekontrak_sppbj as ses', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), '=', DB::raw('ses.kd_spse::text'));
                $join->on('ses.tahun_anggaran', '=', 'spse.tahun_anggaran');
            })
            ->leftJoin('tarik.spse_ekontrak_kontrak as sek', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), '=', DB::raw('sek.kd_spse::text'));
                $join->on('sek.tahun_anggaran', '=', 'spse.tahun_anggaran');
            })
            ->leftJoin('tarik.spse_ekontrak_spmkspp as ses2', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), '=', DB::raw('ses2.kd_spse::text'));
                $join->on('ses2.tahun_anggaran', '=', 'spse.tahun_anggaran');
            })
            ->leftJoin('tarik.spse_ekontrak_bapbast as seb', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), '=', DB::raw('seb.kd_spse::text'));
                $join->on('seb.tahun_anggaran', '=', 'spse.tahun_anggaran');
            })
            ->where('spse.tahun_anggaran', $tahun)
            ->where('spse.kd_spse', $kode_spse)
            ->first();

        if ($data) {
            $data = (array) $data;

            $tanggalFields = [
                'tgl_buat_paket',
                'tgl_sppbj',
                'tgl_kontrak',
                'tgl_kontrak_awal',
                'tgl_kontrak_akhir',
                'tgl_spmk_spp',
                'tgl_mulai_pekerjaan',
                'tgl_selesai_pekerjaan',
                'tgl_bast',
                'tgl_bap',
            ];

            foreach ($tanggalFields as $field) {
                $data[$field] = $data[$field]
                    ? tgl_indo(date('Y-m-d', strtotime($data[$field])))
                    : null;
            }

            $uangFields = [
                'pagu',
                'hps',
                'nilai_kontrak',
                'nilai_negosiasi',
                'nilai_pdn_kontrak',
                'nilai_penawaran',
                'nilai_terkoreksi',
                'nilai_umk_kontrak',
                'nilai_pdn_ekontrak',
                'nilai_umk_ekontrak',
                'besar_pembayaran',
            ];

            foreach ($uangFields as $field) {
                $data[$field] = moneyFormat((float) $data[$field]);
            }
        }

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function integrasiDetailPencatatanNonTender(Request $request)
    {
        $tahun = Session::get('tahun');
        $klpd = settings('idkldi');
        $kd_paket = $request->kd_paket;

        $data = DB::table('tarik.pencatatan_non_tender as pnt')
                ->where('pnt.tahun_anggaran', $tahun)
                ->where('pnt.kd_klpd', $klpd)
                ->where('kd_pct', $kd_paket)
                ->first();

        if ($data) {
            $realisasi = json_decode($data->realisasi, true);
            $data_realisasi = [];

            if (is_array($realisasi)) {
                foreach($realisasi as $value) {
                    if ($value !== null) {
                        $data_realisasi[] = [
                            'no_realisasi'      => $value['no_realisasi'] ?? '',
                            'tgl_realisasi'     => isset($value['tgl_realisasi'])
                                                    ? tgl_indo(date('Y-m-d', strtotime($value['tgl_realisasi'])))
                                                    : '',
                            'jenis_realisasi'   => $value['jenis_realisasi'] ?? '',
                            'nilai_realisasi'   => $value['nilai_realisasi'] ?? 0,
                            'ket_realisasi'     => $value['ket_realisasi'] ?? '',
                            'npwp_penyedia'     => $value['npwp_penyedia'] ?? '',
                            'nama_penyedia'     => $value['nama_penyedia'] ?? '',
                        ];
                    }
                }
            }

            $data->realisasi = $data_realisasi;

            $data_rup = [];
            $kdrup = explode(';', $data->kd_rup);

            foreach($kdrup as $key => $value)
            {
                $sirup = DB::table("tarik.sirup")
                            ->select(
                                "id_rup as kd_rup",
                                "nama_paket",
                                "jumlah_pagu as pagu"
                            )
                            ->where('id_rup', $value)
                            ->first();

                if($sirup){
                    array_push($data_rup, $sirup);
                }
            }

            $data->sirup = $data_rup;
            $data->klpd = $data->nama_klpd;
            $data->tgl_buat_paket = tgl_indo(date('Y-m-d-h-i-s', strtotime($data->tgl_buat_paket)));;
            $data->tgl_selesai_paket = tgl_indo(date('Y-m-d-h-i-s', strtotime($data->tgl_selesai_paket)));;
            unset($data->kd_rup);
        }

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function integrasiDetailPencatatanSwakelola(Request $request)
    {
        $tahun = Session::get('tahun');
        $klpd = settings('idkldi');
        $kd_paket = $request->kd_paket;

        $data = DB::table('tarik.pencatatan_swakelola as ps')
                ->where('ps.tahun_anggaran', $tahun)
                ->where('ps.kd_klpd', $klpd)
                ->where('ps.kd_pct', $kd_paket)
                ->first();

        if ($data) {
            $realisasi = json_decode($data->realisasi, true);
            $data_realisasi = [];

            if (is_array($realisasi)) {
                foreach($realisasi as $value) {
                    if ($value !== null) {
                        $data_realisasi[] = [
                            'no_realisasi'      => $value['no_realisasi'] ?? '',
                            'tgl_realisasi'     => isset($value['tgl_realisasi'])
                                                    ? tgl_indo(date('Y-m-d', strtotime($value['tgl_realisasi'])))
                                                    : '',
                            'jenis_realisasi'   => $value['jenis_realisasi'] ?? '',
                            'nilai_realisasi'   => $value['nilai_realisasi'] ?? 0,
                            'ket_realisasi'     => $value['ket_realisasi'] ?? '',
                            'npwp_penyedia'     => $value['npwp_penyedia'] ?? '',
                            'nama_penyedia'     => $value['nama_penyedia'] ?? '',
                        ];
                    }
                }
            }

            $data->realisasi = $data_realisasi;

            $data_rup = [];
            $kdrup = explode(';', $data->kd_rup);

            foreach($kdrup as $key => $value)
            {
                $sirup = DB::table("tarik.sirup")
                            ->select(
                                "id_rup as kd_rup",
                                "nama_paket",
                                "jumlah_pagu as pagu"
                            )
                            ->where('id_rup', $value)
                            ->first();

                if($sirup){
                    array_push($data_rup, $sirup);
                }
            }

            $data->sirup = $data_rup;
            $data->klpd = $data->nama_klpd;
            $data->tgl_buat_paket = tgl_indo(date('Y-m-d-h-i-s', strtotime($data->tgl_buat_paket)));;
            $data->tgl_selesai_paket = tgl_indo(date('Y-m-d-h-i-s', strtotime($data->tgl_selesai_paket)));;
            unset($data->kd_rup);
        }

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }


    // Utilitas Private Function
    private function _saveRekening($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan, $rekening_baru){

        $rekening_tersimpan = collect(
            DB::select("
                select
                    public.kode_rekening(
                        kodeakun,
                        kodekelompok,
                        kodejenis,
                        kodeobjek,
                        koderincianobjek,
                        kodesubrincianobjek
                    ) koderekening
                from transaksi.pekerjaan_rekening
                where
                    tahun = :tahun
                    and kodeskpd = :kodeskpd
                    and kodebidang = :kodebidang
                    and kodeprogram = :kodeprogram
                    and kodekegiatan = :kodekegiatan
                    and kodesubkegiatan = :kodesubkegiatan
                    and kodepekerjaan = :kodepekerjaan",
                [
                    'tahun'             => Session::get('tahun'),
                    'kodeskpd'          => $kodeskpd,
                    'kodebidang'        => $kodebidang,
                    'kodeprogram'       => $kodeprogram,
                    'kodekegiatan'      => $kodekegiatan,
                    'kodesubkegiatan'   => $kodesubkegiatan,
                    'kodepekerjaan'     => $kodepekerjaan
                ]
            )
        );

        $rekening_tersimpan = collect(
            json_decode(json_encode($rekening_tersimpan), true)
        );

        $rekening_tersimpan = $rekening_tersimpan->map(function($item) use (&$kodeskpd, &$kodebidang, &$kodeprogram, &$kodekegiatan, &$kodesubkegiatan, &$kodepekerjaan, &$rekening_baru){

            // jika ada rekening tersimpan sebelumnya, maka ini akan menjadi closure yg dijalankan pada setiap list rekening
			if (!in_array($item['koderekening'], array_keys($rekening_baru))) {
				// jika kode rekening tersimpan tidak termasuk dalam post kode rekening baru, maka rekening tidak lagi digunakan, dan akan dihapus

				// tapi pas hapus error, error dari fungsinya
				list($kodeakun, $kodekelompok, $kodejenis, $kodeobjek, $koderincianobjek, $kodesubrincianobjek) = explode('.', $item['koderekening']);

				// ini proses hapusnya
				DB::table('transaksi.pekerjaan_rekening')->where([
					'tahun'                 => Session::get('tahun'),
					'kodeskpd'              => $kodeskpd,
					'kodebidang'            => $kodebidang,
					'kodeprogram'           => $kodeprogram,
					'kodekegiatan'          => $kodekegiatan,
					'kodesubkegiatan'       => $kodesubkegiatan,
					'kodepekerjaan'         => $kodepekerjaan,
					'kodeakun'              => $kodeakun,
					'kodekelompok'          => $kodekelompok,
					'kodejenis'             => $kodejenis,
					'kodeobjek'             => $kodeobjek,
					'koderincianobjek'      => $koderincianobjek,
					'kodesubrincianobjek'   => $kodesubrincianobjek
				])->delete();
			}

			return $item['koderekening'];
        })->toArray();

        $jumlah_pagu = $jumlah_pagu_p = 0;
		foreach ($rekening_baru as $koderekening_baru => $jumlah) {
			// me nge loop post rekening baru
			list($kodeakun, $kodekelompok, $kodejenis, $kodeobjek, $koderincianobjek, $kodesubrincianobjek) = explode('.', $koderekening_baru);

			$pagu = decimalFormat($jumlah);
			$pagu_p = decimalFormat($jumlah);

			if (in_array($koderekening_baru, $rekening_tersimpan)) {
				// jika kode rekening baru ada dalam list kode rekening tersimpan. maka menjalankan perintah update

				DB::table('transaksi.pekerjaan_rekening')->where([
					'tahun'                 => Session::get('tahun'),
					'kodeskpd'              => $kodeskpd,
					'kodebidang'            => $kodebidang,
					'kodeprogram'           => $kodeprogram,
					'kodekegiatan'          => $kodekegiatan,
					'kodesubkegiatan'       => $kodesubkegiatan,
					'kodepekerjaan'         => $kodepekerjaan,
					'kodeakun'              => $kodeakun,
					'kodekelompok'          => $kodekelompok,
					'kodejenis'             => $kodejenis,
					'kodeobjek'             => $kodeobjek,
					'koderincianobjek'      => $koderincianobjek,
					'kodesubrincianobjek'   => $kodesubrincianobjek
				])->update([
					'pagu'                  => $pagu,
					'pagu_p'                => $pagu_p
				]);
			} else {

				// jika tidak ya insert lah
				DB::table('transaksi.pekerjaan_rekening')->insert([
					'tahun'                 => session('tahun'),
					'kodeskpd'              => $kodeskpd,
					'kodebidang'            => $kodebidang,
					'kodeprogram'           => $kodeprogram,
					'kodekegiatan'          => $kodekegiatan,
					'kodesubkegiatan'       => $kodesubkegiatan,
					'kodepekerjaan'         => $kodepekerjaan,
					'kodeakun'              => $kodeakun,
					'kodekelompok'          => $kodekelompok,
					'kodejenis'             => $kodejenis,
					'kodeobjek'             => $kodeobjek,
					'koderincianobjek'      => $koderincianobjek,
					'kodesubrincianobjek'   => $kodesubrincianobjek,
					'pagu'                  => $pagu,
					'pagu_p'                => $pagu_p
				]);
			}

			$jumlah_pagu += $pagu;
			$jumlah_pagu_p += $pagu_p;
		}

		// ok tinggal update pagu pekerjaan
		DB::table('transaksi.pekerjaan')->where([
			'tahun'                     => Session::get('tahun'),
			'kodeskpd'                  => $kodeskpd,
			'kodebidang'                => $kodebidang,
			'kodeprogram'               => $kodeprogram,
			'kodekegiatan'              => $kodekegiatan,
			'kodesubkegiatan'           => $kodesubkegiatan,
			'kodepekerjaan'             => $kodepekerjaan
		])->update([
			'pagu'                      => $jumlah_pagu,
			'pagu_p'                    => $jumlah_pagu_p
		]);
    }

    private function _validateTargetKeu(&$targetkeu, $pagu_p)
    {
        $total = array_sum($targetkeu);
        if ($total > $pagu_p) {
            foreach ($targetkeu as $bulan => $value) {
                if ($bulan != 12) {
                    $targetkeu[$bulan] = 0;
                } else {
                    $targetkeu[12] = $pagu_p;
                }
            }
        }
    }

    private function _calculateTargetKeuPercentage($targetkeu, $pagu_p)
    {
        $targetkeupr = [];
        $sum = 0;

        foreach ($targetkeu as $bulan => $value) {
            $sum += $value;
            $targetkeupr[$bulan] = $pagu_p > 0 ? number_format(($sum / $pagu_p) * 100, 2) : number_format(0,2);
        }

        return $targetkeupr;
    }

}
