<?php

namespace App\Http\Controllers\ExecutiveSummary\Anggaran;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class AnggaranController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

	public function convertShpToGeoJson(Request $request)
	{
		// Ambil file ZIP dari MinIO dan simpan sementara
		$zipContents = Storage::disk('minio_utility')->get('shp_batas_admin_garut_v2.zip');
		$zipTempPath = storage_path('app/temp_shp_' . uniqid() . '.zip');
		file_put_contents($zipTempPath, $zipContents);

		// Ekstrak isi ZIP
		$extractPath = storage_path('app/converted/' . uniqid('shp_'));
		mkdir($extractPath, 0777, true);

		$zip = new \ZipArchive;
		if ($zip->open($zipTempPath) === TRUE) {
			$zip->extractTo($extractPath);
			$zip->close();
			unlink($zipTempPath);
		} else {
			return response()->json(['error' => 'Gagal ekstrak shapefile'], 500);
		}

		// Cari file SHP
		$shpFile = collect(scandir($extractPath))
			->first(fn($f) => str_ends_with($f, '.shp'));

		if (!$shpFile) {
			return response()->json(['error' => 'File .shp tidak ditemukan'], 500);
		}

		$inputShp = "$extractPath/$shpFile";
		$outputGeojson = "$extractPath/output.geojson";

		// Konversi SHP ke GeoJSON
		$process = new Process([
			'ogr2ogr', '-f', 'GeoJSON', $outputGeojson, $inputShp
		]);
		$process->run();

		if (!$process->isSuccessful()) {
			return response()->json([
				'error' => 'Gagal konversi dengan ogr2ogr',
				'detail' => $process->getErrorOutput()
			], 500);
		}

		// Hanya ambil properti tertentu
		$allowedProps = [
			"OBJECT_ID", "KODE_DESA", "DESA", "KODE",
			"PROVINSI", "KAB_KOTA", "KECAMATAN", "DESA_KELUR"
		];

		$geojsonData = json_decode(file_get_contents($outputGeojson), true);
		foreach ($geojsonData['features'] as &$feature) {
			$filtered = [];
			foreach ($allowedProps as $key) {
				if (isset($feature['properties'][$key])) {
					$filtered[$key] = $feature['properties'][$key];
				}
			}
			$feature['properties'] = $filtered;
		}

		// Simpan ulang
		$geojsonFiltered = json_encode($geojsonData, JSON_UNESCAPED_UNICODE);
		$filename = 'converted/batas_admin_' . now()->format('Ymd_His') . '.json';

		Storage::disk('minio_utility')->put($filename, $geojsonFiltered);

		return response()->json([
			'status' => 'success',
			'filename' => $filename,
			'url' => Storage::disk('minio_utility')->url($filename),
		]);
	}

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Anggaran'         => null
        ]);
		
		$tahun = Session::get('tahun');
        $bappeda_0 = $this->_bappeda_0($tahun);

		$roleSkpd = optional(Auth::user()->roles()->first())->skpd;
        $jumlahSkpd = $this->skpd()->count();

        return view('executive_summary.anggaran.index', compact('breadcrumb', 'bappeda_0', 'roleSkpd', 'jumlahSkpd'));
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

	private function _bappeda_0($tahun)
    {   
		$role = Auth::user()->roles()->first();

		if ($role && in_array($role->skpd, ['one', 'arranged'])) {
			$kodeskpd = $this->skpd()->pluck('kodeskpd')->implode(',');
		} else {
			$kodeskpd = '';
		}

		$tanggal = ($tahun < date('Y')) ? "$tahun-12-31" : date('Y-m-d');
		$data = collect(DB::select("SELECT * FROM bappeda_0(:tahun, :kodeskpd, :tanggal)", [
			'tahun'    => $tahun,
			'kodeskpd' => $kodeskpd,
			'tanggal'  => $tanggal,
		]));

        $data = $data->map(function ($item) use ($data) {
            $sub = $data->filter(function ($subItem) use ($item) {
                // Cek apakah subItem adalah sub dari item dan hanya satu tingkat
                return preg_match('/^' . preg_quote($item->kode, '/') . '\.\d+$/', $subItem->kode);
            })->values();

            return [
                'kode'              => $item->kode,
                'urai'              => $item->urai,
                'pagu'              => $item->pagu,
                'pagu_p'            => $item->pagu_p,
                'real_keu'          => $item->real_keu,
                'real_keu_pr'       => $item->real_keu_pr,
                'bobot'             => $item->bobot,
                'real_fis'          => $item->real_fis,
                'real_fis_ttb'      => $item->real_fis_ttb,
                'xstyle'            => $item->xstyle,
                'sub' => $sub->map(function ($subItem) {
                    return [
                        'kode'          => $subItem->kode,
                        'urai'          => $subItem->urai,
                        'pagu'          => $subItem->pagu,
                        'pagu_p'        => $subItem->pagu_p,
                        'real_keu'      => $subItem->real_keu,
                        'real_keu_pr'   => $subItem->real_keu_pr,
                        'bobot'         => $subItem->bobot,
                        'real_fis'      => $subItem->real_fis,
                        'real_fis_ttb'  => $subItem->real_fis_ttb,
                        'xstyle'        => $subItem->xstyle,
                    ];
                }),
            ];
        })->filter(function ($item) {
            return strpos($item['kode'], '.') === false;
        })->values();

        return $data;
    }

    public function belanja(Request $request)
    {   
        $tahun = Session::get('tahun');

		$role = optional(Auth::user()->roles()->first())->skpd;

		// Tentukan nilai $kodeskpd berdasarkan request atau role user
		if ($request->filled('kodeskpd')) {
			$kodeskpd = $request->kodeskpd;
		} else {
			$kodeskpd = in_array($role, ['one', 'arranged']) ? $this->skpd()->pluck('kodeskpd')->implode(',') : '';
		}

		$tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');

		$data = collect(
			DB::select("
				SELECT kode, urai, pagu, pagu_p, real_keu, real_keu_pr, bobot, real_fis, real_fis_ttb, xstyle, is_click FROM bappeda_0_v2(:tahun, :kodeskpd, :tanggal)
				WHERE LEFT(kode::text, 1) = '4'
		
				UNION ALL
		
				SELECT kode, urai, pagu, pagu_p, real_keu, real_keu_pr, bobot, real_fis, real_fis_ttb, xstyle, is_click FROM bappeda_0(:tahun, :kodeskpd, :tanggal)
				WHERE LEFT(kode::text, 1) = '5'
			", [
				'tahun'     => $tahun,
				'kodeskpd'  => $kodeskpd,
				'tanggal'   => $tanggal
			])
		);

		if ($request->filled('rekening')) {
			$data = $data->filter(function ($item) use ($request) {
				return str_starts_with($item->kode, $request->rekening);
			});
		}

        $i_1 = 0;
		$i_2 = $i_3 = $i_4 = $i_5 = $i_6 = 0;
		$ganti_i2 = $ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = false;
        $data = $data->map(function ($item) use (&$i_1, &$i_2, &$i_3, &$i_4, &$i_5, &$i_6, &$ganti_i2, &$ganti_i3, &$ganti_i4, &$ganti_i5, &$ganti_i6) {

            switch ($item->xstyle) {
				case 1:
					$ganti_i2 = $ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_1;
					break;

				case 2:
					if ($ganti_i2) {
						$ganti_i2 = false;
						$i_2 = 0;
					}

					$ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_2;
					break;

				case 3:
					if ($ganti_i3) {
						$ganti_i3 = false;
						$i_3 = 0;
					}

					$ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_3;
					break;

				case 4:
					if ($ganti_i4) {
						$ganti_i4 = false;
						$i_4 = 0;
					}

					$ganti_i5 = $ganti_i6 = true;
					$no = ++$i_4;
					break;

				case 5:
					if ($ganti_i5) {
						$ganti_i5 = false;
						$i_5 = 0;
					}

					$ganti_i6 = true;
					$no = ++$i_5;
					break;

				case 6:
					if ($ganti_i6) {
						$ganti_i6 = false;
						$i_6 = 0;
					}

					$no = ++$i_6;
					break;

				default:
					$no = null;
					break;
			}

            return [
				'xstyle'            => $item->xstyle,
                'nomor'             => $no,
				'kode'              => $item->kode,
                'urai'              => formatKodeAkun($item->kode) . ' - ' . $item->urai,
				'pagu'              => moneyFormat($item->pagu),
				'pagu_p'            => moneyFormat($item->pagu_p),
				'real_keu'          => moneyFormat($item->real_keu),
				'real_keu_pr'       => persenFormat($item->real_keu_pr),
				'bobot'             => persenFormat($item->bobot),
				'real_fis'          => persenFormat($item->real_fis),
				'real_fis_ttb'      => persenFormat($item->real_fis_ttb),
				'is_click'          => $item->is_click
			];
        });
        
        if ($request->ajax()) {
            return Datatables::of($data)
                ->rawColumns([])
                ->make(true);
        }
    }

	public function pendapatan(Request $request)
    {   
        $tahun = Session::get('tahun');

		$role = optional(Auth::user()->roles()->first())->skpd;

		// Tentukan nilai $kodeskpd berdasarkan request atau role user
		if ($request->filled('kodeskpd')) {
			$kodeskpd = $request->kodeskpd;
		} else {
			$kodeskpd = in_array($role, ['one', 'arranged']) ? $this->skpd()->pluck('kodeskpd')->implode(',') : '';
		}

		$tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');

		$data = collect(
			DB::select("SELECT * FROM bappeda_0_v2(:tahun, :kodeskpd, :tanggal)", 
				[
					'tahun'     => $tahun,
					'kodeskpd'  => $kodeskpd,
					'tanggal'	=> $tanggal
				]
			)
		);

        $i_1 = 0;
		$i_2 = $i_3 = $i_4 = $i_5 = $i_6 = 0;
		$ganti_i2 = $ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = false;
        $data = $data->map(function ($item) use (&$i_1, &$i_2, &$i_3, &$i_4, &$i_5, &$i_6, &$ganti_i2, &$ganti_i3, &$ganti_i4, &$ganti_i5, &$ganti_i6) {

            switch ($item->xstyle) {
				case 1:
					$ganti_i2 = $ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_1;
					break;

				case 2:
					if ($ganti_i2) {
						$ganti_i2 = false;
						$i_2 = 0;
					}

					$ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_2;
					break;

				case 3:
					if ($ganti_i3) {
						$ganti_i3 = false;
						$i_3 = 0;
					}

					$ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_3;
					break;

				case 4:
					if ($ganti_i4) {
						$ganti_i4 = false;
						$i_4 = 0;
					}

					$ganti_i5 = $ganti_i6 = true;
					$no = ++$i_4;
					break;

				case 5:
					if ($ganti_i5) {
						$ganti_i5 = false;
						$i_5 = 0;
					}

					$ganti_i6 = true;
					$no = ++$i_5;
					break;

				case 6:
					if ($ganti_i6) {
						$ganti_i6 = false;
						$i_6 = 0;
					}

					$no = ++$i_6;
					break;

				default:
					$no = null;
					break;
			}

            return [
				'xstyle'            => $item->xstyle,
                'nomor'             => $no,
				'kode'              => $item->kode,
                'urai'              => formatKodeAkun($item->kode) . ' - ' . $item->urai,
				'pagu'              => moneyFormat($item->pagu),
				'pagu_p'            => moneyFormat($item->pagu_p),
				'real_keu'          => moneyFormat($item->real_keu),
				'real_keu_pr'       => persenFormat($item->real_keu_pr),
				'bobot'             => persenFormat($item->bobot),
				'real_fis'          => persenFormat($item->real_fis),
				'real_fis_ttb'      => persenFormat($item->real_fis_ttb),
				'is_click'          => $item->is_click
			];
        });
        
        // if ($request->ajax()) {
            return Datatables::of($data)
                ->rawColumns([])
                ->make(true);
        // }
    }

	public function data_kegiatan_per_skpd(Request $request)
	{
		$tahun = Session::get('tahun');
		$kode = $request->kode;
		$tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');

        $data = collect(
			DB::select("SELECT * FROM skpd_1(:tahun, :kodeskpd, :tanggal)", 
				[
					'tahun'     => $tahun,
					'kodeskpd'  => $kode,
					'tanggal'	=> $tanggal
				]
			)
		);

        $i_1 = 0;
		$i_2 = $i_3 = $i_4 = $i_5 = $i_6 = 0;
		$ganti_i2 = $ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = false;
        $data = $data->map(function ($item) use (&$kode, &$i_1, &$i_2, &$i_3, &$i_4, &$i_5, &$i_6, &$ganti_i2, &$ganti_i3, &$ganti_i4, &$ganti_i5, &$ganti_i6) {

            switch ($item->xstyle) {
				case 1:
					$ganti_i2 = $ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_1;
					break;

				case 2:
					if ($ganti_i2) {
						$ganti_i2 = false;
						$i_2 = 0;
					}

					$ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_2;
					break;

				case 3:
					if ($ganti_i3) {
						$ganti_i3 = false;
						$i_3 = 0;
					}

					$ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_3;
					break;

				case 4:
					if ($ganti_i4) {
						$ganti_i4 = false;
						$i_4 = 0;
					}

					$ganti_i5 = $ganti_i6 = true;
					$no = ++$i_4;
					break;

				case 5:
					if ($ganti_i5) {
						$ganti_i5 = false;
						$i_5 = 0;
					}

					$ganti_i6 = true;
					$no = ++$i_5;
					break;

				case 6:
					if ($ganti_i6) {
						$ganti_i6 = false;
						$i_6 = 0;
					}

					$no = ++$i_6;
					break;

				default:
					$no = null;
					break;
			}

            return [
				'xstyle'            => $item->xstyle,
                'nomor'             => $no,
				'kodeskpd'			=> $kode,
				'kodebidang'		=> $item->kodebidang,
				'kodeprogram'		=> $item->kodeprogram,
				'kodekegiatan'		=> $item->kodekegiatan,
				'kodesubkegiatan'	=> $item->kodesubkegiatan,
				'kode'				=> $item->kode,
				'urai'				=> $item->urai,
				'pagu'              => moneyFormat($item->pagu),
				'pagu_p'            => moneyFormat($item->pagu_p),
				'real_keu'          => moneyFormat($item->real_keu),
				'real_keu_pr'       => persenFormat($item->real_keu_pr),
				'bobot'             => persenFormat($item->bobot),
				'real_fis'          => persenFormat($item->real_fis),
				'real_fis_ttb'      => persenFormat($item->real_fis_ttb),
				'is_click'          => $item->is_click
			];
        });
        
        if ($request->ajax()) {
            return Datatables::of($data)
                ->rawColumns([])
                ->make(true);
        }
	}

	public function data_rekening_per_kegiatan(Request $request)
	{
		$tahun = Session::get('tahun');
		$kodeskpd = $request->kodeskpd;
		$kodebidang = $request->kodebidang;
		$kodeprogram = $request->kodeprogram;
		$kodekegiatan = $request->kodekegiatan;
		$kodesubkegiatan = $request->kodesubkegiatan;
		$tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');

        $data = collect(
			DB::select("SELECT * FROM skpd_2(:tahun, :kodeskpd, :kodebidang, :kodeprogram, :kodekegiatan, :kodesubkegiatan, :tanggal)", 
				[
					'tahun'     		=> $tahun,
					'kodeskpd'  		=> $kodeskpd,
					'kodebidang'  		=> $kodebidang,
					'kodeprogram'  		=> $kodeprogram,
					'kodekegiatan'  	=> $kodekegiatan,
					'kodesubkegiatan'  	=> $kodesubkegiatan,
					'tanggal'			=> $tanggal
				]
			)
		);

        $i_1 = 0;
		$i_2 = $i_3 = $i_4 = $i_5 = $i_6 = 0;
		$ganti_i2 = $ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = false;
        $data = $data->map(function ($item) use (&$i_1, &$i_2, &$i_3, &$i_4, &$i_5, &$i_6, &$ganti_i2, &$ganti_i3, &$ganti_i4, &$ganti_i5, &$ganti_i6) {

            switch ($item->xstyle) {
				case 1:
					$ganti_i2 = $ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_1;
					break;

				case 2:
					if ($ganti_i2) {
						$ganti_i2 = false;
						$i_2 = 0;
					}

					$ganti_i3 = $ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_2;
					break;

				case 3:
					if ($ganti_i3) {
						$ganti_i3 = false;
						$i_3 = 0;
					}

					$ganti_i4 = $ganti_i5 = $ganti_i6 = true;
					$no = ++$i_3;
					break;

				case 4:
					if ($ganti_i4) {
						$ganti_i4 = false;
						$i_4 = 0;
					}

					$ganti_i5 = $ganti_i6 = true;
					$no = ++$i_4;
					break;

				case 5:
					if ($ganti_i5) {
						$ganti_i5 = false;
						$i_5 = 0;
					}

					$ganti_i6 = true;
					$no = ++$i_5;
					break;

				case 6:
					if ($ganti_i6) {
						$ganti_i6 = false;
						$i_6 = 0;
					}

					$no = ++$i_6;
					break;

				default:
					$no = null;
					break;
			}

            return [
				'xstyle'            => $item->xstyle,
                'nomor'             => $no,
				'kode'				=> $item->kode,
				'urai'				=> $item->urai,
				'pagu'              => moneyFormat($item->pagu),
				'pagu_p'            => moneyFormat($item->pagu_p),
				'real_keu'          => moneyFormat($item->real_keu),
				'real_keu_pr'       => persenFormat($item->real_keu_pr),
				'bobot'             => persenFormat($item->bobot),
				'real_fis'          => persenFormat($item->real_fis),
				'real_fis_ttb'      => persenFormat($item->real_fis_ttb)
			];
        });
        
        if ($request->ajax()) {
            return Datatables::of($data)
                ->rawColumns([])
                ->make(true);
        }
	}

    public function pagu_anggaran_per_rekening(Request $request)
    {
        $tahun = Session::get('tahun');
        $rekening = $request->koderekening;
		$tanggal = $tahun < date('Y') ? $tahun . '-12-31' : date('Y-m-d');

        $data = collect(
                    DB::select("SELECT * FROM bappeda_1(:tahun, :rekening, :tanggal)", 
                        [
                            'tahun'     => $tahun,
                            'rekening'  => $rekening,
							'tanggal'	=> $tanggal
                        ]
                    )
                )->whereIn('kodeskpd', $this->aksesKegiatan('skpd'));;
    
        $data = $data->map(function ($item) use (&$rekening) {
            return [
				'kode'              => $item->kodeskpd,
                'urai'              => $item->kodeskpd . ' - ' . $item->uraiskpd,
				'pagu'            	=> moneyFormat($item->pagu),
				'pagu_p'            => moneyFormat($item->pagu_p),
				'real_keu'          => moneyFormat($item->real_keu),
				'real_keu_pr'       => persenFormat($item->real_keu_pr),
				'bobot'             => persenFormat($item->bobot),
				'real_fis'          => persenFormat($item->real_fis),
				'real_fis_ttb'      => persenFormat($item->real_fis_ttb),
				'is_click'          => $is_click = ((int)substr($rekening, 0, 1) == 4) ? false : $item->is_click
			];
        });
        
        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->rawColumns([])
                ->make(true);
        }
    }

	public function kurva_s(Request $request)
	{
		$tahun = Session::get('tahun') ?? date('Y');
		$kodeskpd = $request->kodeskpd;
	
		$daftar_bulan = [
			1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
			5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
			9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
		];
	
		$bulan_ini = $tahun < date('Y') ? 12 : ($tahun > date('Y') ? 1 : (int)date('m'));
	
		// Hanya ambil bulan hingga bulan_ini
		$result = [
			'bulan' 			=> array_slice($daftar_bulan, 0, $bulan_ini),
			'targetkeu_pr' 		=> [],
			'realkeu_pr' 		=> [],
			'targetfisik' 		=> [],
			'realfisik' 		=> []
		];
	
		// Query data APBD
		$data = collect(
			DB::select("SELECT * FROM public.kondisi_apbd(:tahun)", ['tahun' => $tahun])
		)->where('kodeskpd', $kodeskpd)->first();
	
		if ($data) {
			$data = (array)$data; // Konversi data ke array
	
			foreach (range(1, $bulan_ini) as $i) {
				$result['targetkeu_pr'][] = $data["targetkeu_pr_$i"] ?? null;
				$result['realkeu_pr'][] = $data["realkeu_pr_$i"] ?? null;
				$result['targetfisik'][] = $data["targetfisik_$i"] ?? null;
				$result['realfisik'][] = $data["realfisik_$i"] ?? null;
			}
		}
	
		return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $result,
        ]);
	}
	
	public function chart_bidang(Request $request)
    {   
        $tahun = Session::get('tahun');

		$data = collect(
			DB::select("SELECT * FROM kondisi_bidang_urusan(:tahun)", 
				[
					'tahun'     => $tahun
				]
			)
		);

        $data = $data->map(function ($item) {
            return [
				'full_bidang'       => $item->kodebidang . ' - ' . $item->uraibidang,
				'bidang'            => Str::limit($item->kodebidang . ' - ' . $item->uraibidang, 30),
				'pagu'              => $item->pagu,
                'proporsi'          => $item->proporsi
			];
        });
        
        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }
}
