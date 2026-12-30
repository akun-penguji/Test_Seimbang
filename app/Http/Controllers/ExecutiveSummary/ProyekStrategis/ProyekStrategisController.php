<?php

namespace App\Http\Controllers\ExecutiveSummary\ProyekStrategis;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Master\Tag\Tag;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Models\Master\Sumberdana\Sumberdana;
use App\Models\Master\Jenispengadaan\Jenispengadaan;
use App\Models\Master\Metodepengadaan\Metodepengadaan;
use App\Models\Pekerjaan\PaketPekerjaan\PaketPekerjaan;
use Yajra\Datatables\Datatables;

class ProyekStrategisController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Proyek Strategis'         => null
        ]);

        return view('executive_summary.proyek_strategis.index', compact('breadcrumb'));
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

        $data = $data->map(function ($item) {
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
                return stripos($item->uraiskpd, $search) !== false ||
                    stripos($item->kodeskpd, $search) !== false;
            });
        }

        $data = $data->map(function ($item) {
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
                return stripos($item->uraiskpd, $search) !== false ||
                    stripos($item->kodeskpd, $search) !== false;
            });
        }

        $data = $data->map(function ($item) {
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
                return stripos($item->uraiskpd, $search) !== false ||
                    stripos($item->kodeskpd, $search) !== false;
            });
        }

        $data = $data->map(function ($item) {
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

        $data = $data->map(function ($item) use (&$metodepengadaan) {
            if (!isset($metodepengadaan[$item->metodepengadaan])) {

                $metodepengadaan[$item->metodepengadaan] = [];
            }

            if ($item->keterangan) {

                $metodepengadaan[$item->metodepengadaan][$item->kodemetodepengadaan] =
                    "$item->uraimetodepengadaan ($item->keterangan)";
            } else {

                $metodepengadaan[$item->metodepengadaan][$item->kodemetodepengadaan] =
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

        $data = $query->orderBy('kodesumberdana', 'asc')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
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

    // Load Data Pekerjaan
    public function data(Request $request)
    {
        $tahun = Session::get('tahun');
        $bulan = $tahun < date('Y') ? 12 : (int)date('m');
        $tanggal = $tahun < date('Y') ? '2024-12-31' : date('Y-m-d');

        $where = collect([
            'pekerjaan.kodeskpd'                => $request->kodeskpd,
            'pekerjaan.kodebidang'              => $request->kodeprogram ? Str::substr($request->kodeprogram, 0, 4) : null,
            'pekerjaan.kodeprogram'             => $request->kodeprogram,
            'pekerjaan.kodekegiatan'            => $request->kodekegiatan,
            'pekerjaan.kodesubkegiatan'         => $request->kodesubkegiatan,
            'pekerjaan.kodejenispengadaan'      => $request->jenispengadaan,
            'pekerjaan.kodemetodepengadaan'     => $request->metodepengadaan,
            'pekerjaan.kodesumberdana'          => $request->kodesumberdana,
            'pekerjaan.status_proyekstrategis'  => true
        ])->filter()->all();

        $tagsJson = $request->tags
            ? json_encode(array_map(fn($id) => ['id' => (int)$id], $request->tags))
            : null;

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
                DB::raw('coalesce(jr.jumlah,0) as realisasi_keuangan'),
                'pekerjaan.taggings'
            )
            ->leftJoin('transaksi.pekerjaan_realisasi as pr', function ($join) {
                $join->on('pekerjaan.tahun', 'pr.tahun');
                $join->on('pekerjaan.kodeskpd', 'pr.kodeskpd');
                $join->on('pekerjaan.kodebidang', 'pr.kodebidang');
                $join->on('pekerjaan.kodeprogram', 'pr.kodeprogram');
                $join->on('pekerjaan.kodekegiatan', 'pr.kodekegiatan');
                $join->on('pekerjaan.kodesubkegiatan', 'pr.kodesubkegiatan');
                $join->on('pekerjaan.kodepekerjaan', 'pr.kodepekerjaan');
            })
            ->leftJoin(DB::raw("transaksi.jurnalrincian_pekerjaan_rekap({$tahun}, '{$tanggal}'::date, {$bulan}) as jr"), function ($join) {
                $join->on('pekerjaan.tahun', 'jr.tahun');
                $join->on('pekerjaan.kodeskpd', 'jr.kodeskpd');
                $join->on('pekerjaan.kodebidang', 'jr.kodebidang');
                $join->on('pekerjaan.kodeprogram', 'jr.kodeprogram');
                $join->on('pekerjaan.kodekegiatan', 'jr.kodekegiatan');
                $join->on('pekerjaan.kodesubkegiatan', 'jr.kodesubkegiatan');
                $join->on('pekerjaan.kodepekerjaan', 'jr.kodepekerjaan');
            })
            ->where('pekerjaan.tahun', $tahun)
            ->whereIn('pekerjaan.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
            ->where($where);

        if ($tagsJson) {
            $tagsConditions = collect($request->tags)->map(function ($id) {
                return "pekerjaan.taggings @> " . DB::getPdo()->quote(json_encode([['id' => (int)$id]]));
            })->join(' OR ');

            $data = $data->whereRaw("($tagsConditions)");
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
                        2 => ['pekerjaan.kodeskpd', 'pekerjaan.kodebidang', 'pekerjaan.kodeprogram', 'pekerjaan.kodekegiatan', 'pekerjaan.kodesubkegiatan', 'pekerjaan.kodepekerjaan', 'pekerjaan.uraipekerjaan'],
                        3 => 'pekerjaan.kodejenispengadaan',
                        4 => ['pekerjaan.metodepengadaan', 'pekerjaan.kodemetodepengadaan'],
                        5 => 'pekerjaan.kodesumberdana',
                        6 => 'pekerjaan.pagu_p'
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
                    $kode = implode('|', [
                        $item->tahun,
                        $item->kodeskpd,
                        $item->kodebidang,
                        $item->kodeprogram,
                        $item->kodekegiatan,
                        $item->kodesubkegiatan,
                        $item->kodepekerjaan,
                    ]);
            
                    $kode = encrypt($kode);

                    return "<button type='button' class='btn btn-light btn-rounded ms-1' id='detail_paket_trigger' data-url='".route('pekerjaan.paket.detail', $kode)."' data-kode='{$kode}'>
                                <i class='fas fa-search-plus'></i>
                            </button>";
                })
                ->addColumn('lokasi_b', function ($item) {
                    return json_decode($item->lokasi_b, true);
                })
                ->addColumn('nilai_pdn_rp', function ($item) {
                    return ($item->nilai_pdn * $item->pagu_p) / 100;
                })
                ->addColumn('taggings', function ($item) {
                    return collect(json_decode($item->taggings, true))
                        ->pluck('uraian')
                        ->map(fn($uraian) => '#' . $uraian)
                        ->implode(' ');
                })
                ->make(true);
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
            )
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
                    "jenispengadaan_code"   => $data->kodejenispengadaan . '-' . $data->uraijenispengadaan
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
                    'sumberdana_code'        => $data->kodesumberdana . '-' . $data->uraisumberdana,
                ],
                "pekerjaan"                  => [
                    'kodepekerjaan'          => $data->kodepekerjaan,
                    'uraipekerjaan'          => $data->uraipekerjaan,
                    'uraipekerjaan_str'      => $data->kodepekerjaan . ' - ' . $data->uraipekerjaan,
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
                    'tanggal_kebutuhan_akhir' => $data->tanggal_kebutuhan_akhir,
                    'tanggalkebutuhan_str'   => implode(' - ', array_map('dateFormat', [$data->tanggal_kebutuhan_awal, $data->tanggal_kebutuhan_akhir]))
                ],
                "tanggalpekerjaan"           => [
                    'tanggal_pekerjaan_awal' => $data->tanggal_pekerjaan_awal,
                    'tanggal_pekerjaan_akhir' => $data->tanggal_pekerjaan_akhir,
                    'tanggalpekerjaan_str'   => implode(' - ', array_map('dateFormat', [$data->tanggal_pekerjaan_awal, $data->tanggal_pekerjaan_akhir]))
                ],
                "tanggalpemilihan"           => [
                    'tanggal_pemilihan_awal' => $data->tanggal_pemilihan_awal,
                    'tanggal_pemilihan_akhir' => $data->tanggal_pemilihan_akhir,
                    'tanggalpemilihan_str'   => implode(' - ', array_map('dateFormat', [$data->tanggal_pemilihan_awal, $data->tanggal_pemilihan_akhir]))
                ],
                'lokasi'                     => [
                    'kodeprov'               => $data->kodeprov,
                    'uraiprov'               => $data->uraiprov,
                    'uraiprov_str'           => $data->kodeprov . ' - ' . $data->uraiprov,
                    'prov_code'              => $data->kodeprov . '-' . $data->uraiprov,
                    'kodekabkot'             => $data->kodekabkot,
                    'uraikabkot'             => $data->uraikabkot,
                    'uraikabkot_str'         => $data->kodekabkot . ' - ' . $data->uraikabkot,
                    'kabkot_code'            => $data->kodekabkot . '-' . $data->uraikabkot,
                    'detail_lokasi'          => $data->detail_lokasi,
                    'lokasi_b'               => $data->lokasi_b
                ]
            ];

            return response()->json([
                'status'            => 'success',
                'message'           => 'Data retrieved successfully',
                'data'              => [
                    'paket'         => $paket,
                    'rekening'      => $this->rekening($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan)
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
}
