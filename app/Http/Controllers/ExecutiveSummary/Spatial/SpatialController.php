<?php

namespace App\Http\Controllers\ExecutiveSummary\Spatial;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Master\Tag\Tag;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\Master\Sumberdana\Sumberdana;
use App\Models\Master\Jenispengadaan\Jenispengadaan;
use App\Models\Master\Metodepengadaan\Metodepengadaan;
use App\Models\Pekerjaan\PaketPekerjaan\PaketPekerjaan;


class SpatialController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Informasi Spatial'         => null
        ]);

        $jenispengadaan = Jenispengadaan::orderBy('kodejenispengadaan')->get();
        return view('executive_summary.spatial.index', compact('breadcrumb', 'jenispengadaan'));
    }

    // update filter
    public function changeFilter(Request $request)
    {
        $jenis_pengadaan = $request->input('jenis_pengadaan', []);

        try {
            DB::beginTransaction();

            DB::table('master.jenispengadaan')
                ->update([
                    'is_active' => false
                ]);

            if (!empty($jenis_pengadaan)) {
                DB::table('master.jenispengadaan')
                    ->whereIn('kodejenispengadaan', $jenis_pengadaan)
                    ->update(['is_active' => true]);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Filter updated successfully',
                'data_active' => Jenispengadaan::where('is_active', true)->get()
            ]);


        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to update filter',
                'error'   => $e->getMessage()
            ]);
        }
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

    public function data(Request $request)
    {
        try {
            $tahun = Session::get('tahun');

            $cacheKey = 'spatial_';

            $result = Cache::remember($cacheKey, now()->addHours(24), function () use ($request, $tahun) {

                $qb = PaketPekerjaan::select(
                            'pekerjaan.tahun',
                            'pekerjaan.kodeskpd',
                            'pekerjaan.kodebidang',
                            'pekerjaan.kodeprogram',
                            'pekerjaan.kodekegiatan',
                            'pekerjaan.kodesubkegiatan',
                            'pekerjaan.kodepekerjaan',
                            'pekerjaan.uraipekerjaan',
                            'pekerjaan.kodeprov',
                            'pekerjaan.uraiprov',
                            'pekerjaan.kodekabkot',
                            'pekerjaan.uraikabkot',
                            'pekerjaan.kodekec',
                            'pekerjaan.uraikec',
                            'pekerjaan.lokasi_b',
                            'pekerjaan.paket_selesai',
                            'pekerjaan.kodejenispengadaan',
                            'pekerjaan.kodemetodepengadaan',
                            'pekerjaan.kodesumberdana',
                            'j.color as point_color'
                        )
                        ->leftJoin('master.skpd as s', function($join){
                            $join->on('pekerjaan.tahun','s.tahun')
                                ->on('pekerjaan.kodeskpd','s.kodeskpd');
                        })
                        ->leftJoin('master.jenispengadaan as j', function($join){
                            $join->on('pekerjaan.kodejenispengadaan','j.kodejenispengadaan');
                        })
                        ->where('pekerjaan.tahun', $tahun)
                        ->whereIn('pekerjaan.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
                        ->whereRaw("
                            pekerjaan.lokasi_b IS NOT NULL
                            AND lokasi_b::text != '[]'
                            AND lokasi_b::jsonb != '{\"type\":\"FeatureCollection\",\"features\":[]}'::jsonb
                        ");

            if ($request->filled('kodekegiatan')) {
                $qb->where('pekerjaan.kodekegiatan', $request->kodekegiatan);
            }

            if ($request->filled('kodesubkegiatan')) {
                $qb->where('pekerjaan.kodesubkegiatan', $request->kodesubkegiatan);
            }

            if ($request->filled('kodemetodepengadaan')) {
                $qb->where('pekerjaan.kodemetodepengadaan', $request->kodemetodepengadaan);
            }

            if ($request->filled('kodesumberdana')) {
                $qb = $qb->whereRaw("
                    EXISTS (
                        SELECT 1
                        FROM jsonb_array_elements_text(to_jsonb(string_to_array(pekerjaan.kodesumberdana, ';'))) AS kodesumberdana_json
                        WHERE kodesumberdana_json = '{$request->kodesumberdana}'
                    )
                ");
            }

            // Handle jenis pengadaan filter (support multi-select)
            if ($request->filled('kodejenispengadaan')) {
                $jenisPengadaan = $request->kodejenispengadaan;
                if (is_array($jenisPengadaan) && count($jenisPengadaan) > 0) {
                    $qb->whereIn('pekerjaan.kodejenispengadaan', $jenisPengadaan);
                } elseif (!is_array($jenisPengadaan) && $jenisPengadaan !== '') {
                    $qb->where('pekerjaan.kodejenispengadaan', $jenisPengadaan);
                }

                if ($request->filled('kodeprogram')) {
                    $qb->where('pekerjaan.kodeprogram', $request->kodeprogram);
                    $qb->where('pekerjaan.kodebidang', Str::substr($request->kodeprogram, 0, 4));
                }

                if ($request->filled('kodekegiatan')) {
                    $qb->where('pekerjaan.kodekegiatan', $request->kodekegiatan);
                }

                if ($request->filled('kodesubkegiatan')) {
                    $qb->where('pekerjaan.kodesubkegiatan', $request->kodesubkegiatan);
                }

                if ($request->filled('kodemetodepengadaan')) {
                    $qb->where('pekerjaan.kodemetodepengadaan', $request->kodemetodepengadaan);
                }

                if ($request->filled('kodesumberdana')) {
                    $qb->where('pekerjaan.kodesumberdana', $request->kodesumberdana);
                }

                if ($request->filled('kodejenispengadaan')) {
                    $jenisPengadaan = $request->kodejenispengadaan;
                    if (is_array($jenisPengadaan) && count($jenisPengadaan) > 0) {
                        $qb->whereIn('pekerjaan.kodejenispengadaan', $jenisPengadaan);
                    } elseif (!is_array($jenisPengadaan) && $jenisPengadaan !== '') {
                        $qb->where('pekerjaan.kodejenispengadaan', $jenisPengadaan);
                    }
                }

                if ($request->filled('nama_paket')) {
                    $qb->where('pekerjaan.uraipekerjaan', 'ILIKE', "%{$request->nama_paket}%");
                }

                if ($request->filled('status_paket') && $request->status_paket != 'semua') {
                    $qb->where('pekerjaan.paket_selesai', (bool) $request->status_paket);
                }

                if ($request->filled('tags')) {
                    $tagsConditions = collect($request->tags)->map(function($id){
                        return "pekerjaan.taggings @> " . DB::getPdo()->quote(json_encode([['id'=> (int)$id]]));
                    })->join(' OR ');
                    $qb->whereRaw("($tagsConditions)");
                }

                $data = $qb->get()->map(function($item){
                    $kode = implode('|', [
                        $item->tahun,
                        $item->kodeskpd,
                        $item->kodebidang,
                        $item->kodeprogram,
                        $item->kodekegiatan,
                        $item->kodesubkegiatan,
                        $item->kodepekerjaan,
                    ]);
                    $item->detail = route('eis.spatial.detail', encrypt($kode));
                    return $item;
                });

                $batas = Storage::disk('minio_utility')
                            ->get('shp/batas_kecamatan.json');

                return [
                    'data' => $data,
                    'batas' => $batas
                ];
            }
        });

            return response()->json([
                'status'             => 'success',
                'message'            => 'Data retrieved successfully',
                'data'               => $result['data'],
                'batas_administrasi' => $result['batas'],
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to retrieve data: ' . $e->getMessage(),
                'error'   => $e->getMessage(),
            ], 500);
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
                'status'                    => 'success',
                'message'                   => 'Data retrieved successfully',
                'data'                      => [
                    'paket'                 => $paket,
                    'rekening'              => $this->rekening($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepekerjaan),
                    'batas_administrasi'    => Storage::disk('minio_utility')->get('shp/batas_administrasi_desa_kab_garut.json')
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
