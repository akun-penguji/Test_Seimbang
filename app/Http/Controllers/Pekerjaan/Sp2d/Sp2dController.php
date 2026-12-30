<?php

namespace App\Http\Controllers\Pekerjaan\Sp2d;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Yajra\Datatables\Datatables;

class Sp2dController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Daftar SP2D'         => null
        ]);
        
        return view('pekerjaan.sp2d.index', compact('breadcrumb'));
    }

    // Load Filter atau Select option
    public function getskpd(Request $request) 
    {
        $search = $request->get('q');
        $data = $this->skpd()->whereIn('kodeskpd', $this->skpd()->pluck('kodeskpd'));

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
                return stripos($item->uraiskpd, $search) !== false || 
                       stripos($item->kodeskpd, $search) !== false;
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
                return stripos($item->uraiskpd, $search) !== false || 
                       stripos($item->kodeskpd, $search) !== false;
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
                return stripos($item->uraiskpd, $search) !== false || 
                       stripos($item->kodeskpd, $search) !== false;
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

    public function getrekening(Request $request)
    {
        // rekening
        $search = $request->get('q');
        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;
        $kodekegiatan = $request->kodekegiatan;
        $kodesubkegiatan = $request->kodesubkegiatan;

        $data = collect($this->rekening($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan));

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->urai, $search) !== false || 
                       stripos($item->kode, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'koderekening'   => $item->kode,
                'urairekening'   => $item->urai
            ];
        })->values();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    // Show
    public function sp2d(Request $request)
    {
        $tahun = Session::get('tahun');

        $where = [];

        if ($request->kodeskpd) $where['jst.kodeskpd'] = $request->kodeskpd;
		if ($request->kodeprogram) $where['jst.kodebidang'] = Str::substr($request->kodeprogram, 0, 4);
		if ($request->kodeprogram) $where['jst.kodeprogram'] = $request->kodeprogram;
		if ($request->kodekegiatan) $where['jst.kodekegiatan'] = $request->kodekegiatan;
		if ($request->kodesubkegiatan) $where['jst.kodesubkegiatan'] = $request->kodesubkegiatan;

        $data = DB::table('transaksi.view_jurnalrincian as jst')
                ->select("*")
                ->where('jst.tahun', '=', $tahun)
                ->where($where)
                ->whereIn('jst.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('jst.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'));

        if ($request->has('sumber')) {
            if ($request->sumber === 'manual') {
                $data->where('jst.manual', '=', 1);
            } elseif ($request->sumber === 'sipd') {
                $data->where(function ($q) {
                    $q->whereNull('jst.manual')->orWhere('jst.manual', 0);
                });
            }
        }
        if ($request->has('tanggal_sp2d') && $request->tanggal_sp2d != '') {
            $dates = explode(' - ', $request->tanggal_sp2d);
            if (count($dates) == 2) {
                $start = \Carbon\Carbon::createFromFormat('d/m/Y', $dates[0])->format('Y-m-d');
                $end = \Carbon\Carbon::createFromFormat('d/m/Y', $dates[1])->format('Y-m-d');
                $data->whereBetween('jst.tanggal_sp2d', [$start, $end]);
            }
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->get('search')['value']) {
                        $query->where(function ($q) use ($search) {
                            $q->where('jst.nomor_sp2d', 'ilike', "%{$search}%")
                            ->orWhere('jst.deskripsisp2d', 'ilike', "%{$search}%")
                            ->orWhere('jst.jenissp2d', 'ilike', "%{$search}%")
                            ->orWhere('jst.jumlah', 'ilike', "%{$search}%");
                        });
                    }
                })
                ->order(function ($query) use ($request) {
                    $order = $request->get('order');
                    $column = [
                        1 => ['jst.kodeskpd', 'jst.kodebidang', 'jst.kodeprogram', 'jst.kodekegiatan', 'jst.kodesubkegiatan', 'koderekening', 'jst.tanggal_sp2d'],
                        2 => 'jst.deskripsisp2d',
                        3 => 'jst.jenissp2d',
                        4 => 'jst.jumlah'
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
                ->addColumn('tanggal_sp2d', function ($item) {
                    return tgl_indo(date('Y-m-d', strtotime($item->tanggal_sp2d)));
                })
                ->addColumn('uraiskpd', function ($item) {
                    return '[PERANGKAT DAERAH] ' . $item->kodeskpd . '. ' . $item->uraiskpd;
                })
                ->addColumn('uraiprogram', function ($item) {
                    return '[PROGRAM] ' . $item->kodeprogram . '. ' . $item->uraiprogram;
                })
                ->addColumn('uraikegiatan', function ($item) {
                    return '[KEGIATAN] ' . $item->kodekegiatan . '. ' . $item->uraikegiatan;
                })
                ->addColumn('uraisubkegiatan', function ($item) {
                    return '[SUB KEGIATAN] ' . $item->kodesubkegiatan . '. ' . $item->uraisubkegiatan;
                })
                ->addColumn('urairekening', function ($item) {
                    return '[REKENING] ' . $item->koderekening . '. ' . $item->urairekening;
                })
                ->addColumn('uraipekerjaan', function ($item) {
                    return $item->kodepekerjaan . '. ' . $item->uraipekerjaan;
                })
                ->addColumn('action', function ($item) {
                    $kode = implode('|', [$item->kodeskpd, $item->kodebidang, $item->kodeprogram, $item->kodekegiatan, $item->kodesubkegiatan, $item->koderekening, $item->nomor_sp2d, $item->tanggal_sp2d]);

                    $route_delete = route('pekerjaan.sp2d.destroy', encrypt($kode));

                    $action = "";
                    $action .= "<div class='badge-icon'>
                                <div class='dropdown d-inline-block'>
                                    <a class='nav-link dropdown-toggle arrow-none' id='dLabel3'
                                        data-bs-toggle='dropdown' href='javascript:void(0)' role='button' aria-haspopup='false'
                                        aria-expanded='false'>
                                        <i class='fa fa-ellipsis-h text-dark'></i>
                                    </a>
                                    <div class='dropdown-menu' aria-labelledby='dLabel3'>";
                    $action .= "        <a class='dropdown-item' href='javascript:void(0)' id='detail_sp2d'><b class='fas fa-search-plus'></b> Detail</a>";

                    if(Auth::user()->can('pekerjaan.sp2d.destroy') && $item->manual == 1 && getAksesInputSp2d()->count() > 0){
                        $action .= "        <a class='dropdown-item' href='javascript:void(0)' id='hapus_sp2d' data-url='{$route_delete}'><b class='fas fa-trash'></b> Hapus</a>";
                    }

                    $action .= "     </div>
                                </div>
                            </div>";

                    return $action;
                })
                ->rawColumns([])
                ->make(true);
        }
    }

    public function sp2d_belum_terhubung(Request $request)
    {
        $tahun = Session::get('tahun');

        $where = [];

        if ($request->kodeskpd) $where['jst.kodeskpd'] = $request->kodeskpd;
		if ($request->kodeprogram) $where['jst.kodebidang'] = Str::substr($request->kodeprogram, 0, 4);
		if ($request->kodeprogram) $where['jst.kodeprogram'] = $request->kodeprogram;
		if ($request->kodekegiatan) $where['jst.kodekegiatan'] = $request->kodekegiatan;
		if ($request->kodesubkegiatan) $where['jst.kodesubkegiatan'] = $request->kodesubkegiatan;

        $data = DB::table('transaksi.view_jurnalrincian_belum_terhubung_v2 as jst')
                ->select("*")
                ->where('jst.tahun', '=', $tahun)
                ->where($where)
                ->whereIn('jst.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('jst.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'));   
        
        if ($request->has('sumber')) {
            if ($request->sumber === 'manual') {
                $data->where('jst.manual', '=', 1);
            } elseif ($request->sumber === 'sipd') {
                $data->where(function ($q) {
                    $q->whereNull('jst.manual')->orWhere('jst.manual', 0);
                });
            }
        }
        if ($request->has('tanggal_sp2d') && $request->tanggal_sp2d != '') {
            $dates = explode(' - ', $request->tanggal_sp2d);
            if (count($dates) == 2) {
                $start = \Carbon\Carbon::createFromFormat('d/m/Y', $dates[0])->format('Y-m-d');
                $end = \Carbon\Carbon::createFromFormat('d/m/Y', $dates[1])->format('Y-m-d');
                $data->whereBetween('jst.tanggal_sp2d', [$start, $end]);
            }
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->get('search')['value']) {
                        $query->where(function ($q) use ($search) {
                            $q->where('jst.nobukti', 'ilike', "%{$search}%")
                            ->orWhere('jst.deskripsisp2d', 'ilike', "%{$search}%")
                            ->orWhere('jst.jenissp2d', 'ilike', "%{$search}%")
                            ->orWhere('jst.jumlah_plot', 'ilike', "%{$search}%");
                        });
                    }
                })
                ->order(function ($query) use ($request) {
                    $order = $request->get('order');
                    $column = [
                        1 => ['jst.kodeskpd', 'jst.kodebidang', 'jst.kodeprogram', 'jst.kodekegiatan', 'jst.kodesubkegiatan', 'koderekening', 'jst.tanggal_sp2d'],
                        2 => 'jst.deskripsisp2d',
                        3 => 'jst.jenissp2d',
                        4 => 'jst.jumlah_plot'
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
                ->addColumn('tanggal_sp2d', function ($item) {
                    return tgl_indo(date('Y-m-d', strtotime($item->tanggal_sp2d)));
                })
                ->addColumn('uraiskpd', function ($item) {
                    return '[PERANGKAT DAERAH] ' . $item->kodeskpd . '. ' . $item->uraiskpd;
                })
                ->addColumn('uraiprogram', function ($item) {
                    return '[PROGRAM] ' . $item->kodeprogram . '. ' . $item->uraiprogram;
                })
                ->addColumn('uraikegiatan', function ($item) {
                    return '[KEGIATAN] ' . $item->kodekegiatan . '. ' . $item->uraikegiatan;
                })
                ->addColumn('uraisubkegiatan', function ($item) {
                    return '[SUB KEGIATAN] ' . $item->kodesubkegiatan . '. ' . $item->uraisubkegiatan;
                })
                ->addColumn('urairekening', function ($item) {
                    return '[REKENING] ' . $item->koderekening . '. ' . $item->urairekening;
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
                                        <a class='dropdown-item' href='javascript:void(0)' id='tautan_paket'><b class='fas fa-link'></b> Tautan ke Paket</a>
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
        $tahun = Session::get('tahun');

        $where = [];

        if ($request->kodeskpd) $where['jst.kodeskpd'] = $request->kodeskpd;
        if ($request->kodeprogram) $where['jst.kodeprogram'] = $request->kodeprogram;
        if ($request->kodekegiatan) $where['jst.kodekegiatan'] = $request->kodekegiatan;
        if ($request->kodesubkegiatan) $where['jst.kodesubkegiatan'] = $request->kodesubkegiatan;

        $data = DB::table('transaksi.view_jurnalrincian_pekerjaan_v3 as jst')
            ->select('*')
            ->where('jst.tahun', '=', $tahun)
            ->where($where)
            ->whereIn('jst.kodeskpd', $this->aksesKegiatan('skpd'))
            ->whereIn('jst.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'));

        if ($request->has('sumber')) {
            if ($request->sumber === 'manual') {
                $data->where('jst.manual', '=', 1);
            } elseif ($request->sumber === 'sipd') {
                $data->where(function ($q) {
                    $q->whereNull('jst.manual')->orWhere('jst.manual', 0);
                });
            }
        }
        if ($request->has('tanggal_sp2d') && $request->tanggal_sp2d != '') {
            $dates = explode(' - ', $request->tanggal_sp2d);
            if (count($dates) == 2) {
                $start = \Carbon\Carbon::createFromFormat('d/m/Y', $dates[0])->format('Y-m-d');
                $end = \Carbon\Carbon::createFromFormat('d/m/Y', $dates[1])->format('Y-m-d');
                $data->whereBetween('jst.tanggal_sp2d', [$start, $end]);
            }
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->get('search')['value']) {
                        $query->where(function ($q) use ($search) {
                            $q->where('jst.nomor_sp2d', 'ilike', "%{$search}%")
                                ->orWhere('jst.deskripsisp2d', 'ilike', "%{$search}%")
                                ->orWhere('jst.jenissp2d', 'ilike', "%{$search}%")
                                ->orWhere('jst.kodepekerjaan', 'ilike', "%{$search}%")
                                ->orWhere('jst.uraipekerjaan', 'ilike', "%{$search}%")
                                ->orWhere('jst.jumlah_plot', 'ilike', "%{$search}%")
                                ->orWhere('jst.jumlah_total_sp2d', 'ilike', "%{$search}%");
                        });
                    }
                })
                ->order(function ($query) use ($request) {
                    $order = $request->get('order');
                    $column = [
                        1 => ['jst.nomor_sp2d', 'jst.tanggal_sp2d'],
                        2 => 'jst.deskripsisp2d',
                        3 => 'jst.jenissp2d',
                        4 => 'jst.jumlah_total_sp2d',
                        5 => 'jst.jumlah_plot',
                        6 => ['jst.kodepekerjaan', 'jst.uraipekerjaan']
                    ];

                    if (!empty($order)) {
                        $columnIndex = $order[0]['column'];
                        $direction = $order[0]['dir'];

                        if ($columnIndex == 0) {
                            // Jangan tambahkan pengurutan untuk indeks ini
                        } elseif (isset($column[$columnIndex])) {
                            $orderColumn = $column[$columnIndex];
                            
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
                ->addColumn('tanggal_sp2d_formatted', function ($item) {
                    return tgl_indo(date('Y-m-d', strtotime($item->tanggal_sp2d)));
                })
                ->addColumn('uraiskpd_display', function ($item) {
                    return '[PERANGKAT DAERAH] ' . $item->kodeskpd . '. ' . $item->uraiskpd;
                })
                ->addColumn('uraiprogram_display', function ($item) {
                    return '[PROGRAM] ' . $item->kodeprogram . '. ' . $item->uraiprogram;
                })
                ->addColumn('uraikegiatan_display', function ($item) {
                    return '[KEGIATAN] ' . $item->kodekegiatan . '. ' . $item->uraikegiatan;
                })
                ->addColumn('uraisubkegiatan_display', function ($item) {
                    return '[SUB KEGIATAN] ' . $item->kodesubkegiatan . '. ' . $item->uraisubkegiatan;
                })
                ->addColumn('urairekening_display', function ($item) {
                    return '[REKENING] ' . $item->urairekening;
                })
                ->addColumn('uraipekerjaan_display', function ($item) {
                    return $item->kodepekerjaan . '. ' . $item->uraipekerjaan;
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
                                        <a class='dropdown-item' href='javascript:void(0)' id='unlink_sp2d'><b class='fas fa-unlink'></b> Lepaskan tautan</a>
                                    </div>
                                </div>
                            </div>";
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }    

    public function sp2d_rekap(Request $request)
    {
        $tahun = Session::get('tahun');

        $where = [];

        if ($request->kodeskpd) $where['vj.kodeskpd'] = $request->kodeskpd;
		if ($request->kodeprogram) $where['vj.kodebidang'] = Str::substr($request->kodeprogram, 0, 4);
		if ($request->kodeprogram) $where['vj.kodeprogram'] = $request->kodeprogram;
		if ($request->kodekegiatan) $where['vj.kodekegiatan'] = $request->kodekegiatan;
		if ($request->kodesubkegiatan) $where['vj.kodesubkegiatan'] = $request->kodesubkegiatan;

        $data = DB::table('transaksi.view_jurnalrincian as vj')
                ->select(
                    'vj.tahun',
                    'vj.kodeskpd',
                    'vj.uraiskpd',
                    'vj.nomor_sp2d',
                    'vj.tanggal_sp2d',
                    'vj.jenissp2d',
                    'vj.deskripsisp2d',
                    // DB::raw('MAX(vj.jenissp2d) as jenissp2d'),
                    // DB::raw('MAX(vj.deskripsisp2d) as deskripsisp2d'),
                    DB::raw('SUM(vj.jumlah) as jumlah'),
                    DB::raw('MAX(vj.sumber) as sumber')
                )
                ->where('vj.tahun', $tahun)
                ->where($where)
                ->whereIn('vj.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('vj.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'));
        
        if ($request->has('sumber') && $request->sumber != '') {
            if (strtolower($request->sumber) === 'manual') {
                $data->where('vj.manual', '=', 1);
            } elseif (strtolower($request->sumber) === 'sipd') {
                $data->where(function ($q) {
                    $q->whereNull('vj.manual')->orWhere('vj.manual', 0);
                });
            }
        }

        $data->groupBy('vj.tahun', 'vj.kodeskpd', 'vj.uraiskpd', 'vj.nomor_sp2d', 'vj.tanggal_sp2d', 'jenissp2d', 'deskripsisp2d')
                ->orderBy('vj.tahun', 'asc')
                ->orderBy('vj.kodeskpd', 'asc')
                ->orderBy('vj.tanggal_sp2d', 'desc')
                ->orderBy('vj.nomor_sp2d', 'desc');
        if ($request->has('tanggal_sp2d') && $request->tanggal_sp2d != '') {
            $dates = explode(' - ', $request->tanggal_sp2d);
            if (count($dates) == 2) {
                $start = \Carbon\Carbon::createFromFormat('d/m/Y', $dates[0])->format('Y-m-d');
                $end = \Carbon\Carbon::createFromFormat('d/m/Y', $dates[1])->format('Y-m-d');
                $data->whereBetween('vj.tanggal_sp2d', [$start, $end]);
            }
        }

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->get('search')['value']) {
                        $query->where(function ($q) use ($search) {
                            $q->where('vj.nomor_sp2d', 'ilike', "%{$search}%")
                            ->orWhere('vj.deskripsisp2d', 'ilike', "%{$search}%")
                            ->orWhere('vj.jenissp2d', 'ilike', "%{$search}%")
                            ->orWhere('vj.jumlah', 'ilike', "%{$search}%");
                        });
                    }
                })
                ->order(function ($query) use ($request) {
                    $order = $request->get('order');
                    $column = [
                        1 => ['vj.kodeskpd'],
                        2 => 'vj.deskripsisp2d',
                        3 => 'vj.jenissp2d',
                        4 => 'vj.jumlah'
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
                ->addColumn('tanggal_sp2d_str', function ($item) {
                    return tgl_indo(date('Y-m-d', strtotime($item->tanggal_sp2d)));
                })
                ->addColumn('uraiskpd', function ($item) {
                    return '[PERANGKAT DAERAH] ' . $item->kodeskpd . '. ' . $item->uraiskpd;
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
                                        <a class='dropdown-item' href='javascript:void(0)' id='detail_sp2d_rekap'><b class='fas fa-search-plus'></b> Detail</a>
                                    </div>
                                </div>
                            </div>";
                })
                ->rawColumns([])
                ->make(true);
        }
    }

    // Store
    public function store(Request $request)
    {
        if(getAksesInputSp2d()->count() == 0){
            abort(401);
        }

        $request->validate([
            'kodeskpd'         => 'required',
            'kodeprogram'      => 'required',
            'kodekegiatan'     => 'required',
            'kodesubkegiatan'  => 'required',
            'koderekening'     => 'required',
            'nomor_sp2d'       => 'required',
            'tanggal_sp2d'     => 'required',
            'jenis_sp2d'       => 'required',
            'tipe_sp2d'        => 'required',
            'deskripsi'        => 'required',
            'jumlah'           => 'required'
        ]);

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');
            list($kodeskpd, $uraiskpd) = explode('-', $request->kodeskpd);

            if (!in_array($kodeskpd, $this->skpd()->pluck('kodeskpd')->toArray())) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Anda tidak memiliki akses untuk menambah data pada SKPD ini.'
                ]);
            }
            list($kodeprogram, $uraiprogram) = explode('-', $request->kodeprogram);
            $bidang = DB::table('master.bidang')->where('tahun', Session::get('tahun'))->where('kodebidang', Str::substr($kodeprogram, 0, 4))->first();
            list($kodekegiatan, $uraikegiatan) = explode('-', $request->kodekegiatan);
            list($kodesubkegiatan, $uraisubkegiatan) = explode('-', $request->kodesubkegiatan);
            list($koderekening, $urairekening) = explode('-', $request->koderekening);
            $rekening = explode('.', $koderekening);

            $data = [
                'tahun'                 => $tahun, 
                'kodeskpd'              => $kodeskpd, 
                'nobukti'               => $request->nomor_sp2d, 
                'tanggal'               => Carbon::createFromFormat('d/m/Y', $request->tanggal_sp2d)->format('Y-m-d'),
                'kodebidang'            => $bidang->kodebidang, 
                'kodeprogram'           => $kodeprogram, 
                'kodekegiatan'          => $kodekegiatan, 
                'kodesubkegiatan'       => $kodesubkegiatan, 
                'kodeakun'              => (int) $rekening[0], 
                'kodekelompok'          => (int) $rekening[1], 
                'kodejenis'             => (int) $rekening[2], 
                'kodeobjek'             => (int) $rekening[3], 
                'koderincianobjek'      => (int) $rekening[4], 
                'kodesubrincianobjek'   => (int) $rekening[5], 
                'jumlah'                => decimalFormat($request->jumlah),  
                'jenissp2d_text'        => $request->jenis_sp2d,
                'deskripsisp2d'         => $request->deskripsi, 
                'kodepekerjaan'         => 0, 
                'manual'                => 1, 
                'sumber'                => "MANUAL", 
                'tipe'                  => $request->tipe_sp2d
            ];

            DB::table('transaksi.jurnalrincian')->insert($data);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Data Berhasil Ditambahkann'
            ]);
        } catch (\Exception $e) {
            dd($e);
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal disimpan'
            ]);
        }
    }

    // Hapus
    public function destroy(Request $request, $kode)
    {
        if(getAksesInputSp2d()->count() == 0){
            abort(401);
        }

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');
            $kode = decrypt($kode);
            $kode = explode('|', $kode);

            if (!in_array($kode[0], $this->skpd()->pluck('kodeskpd')->toArray())) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Anda tidak memiliki akses untuk menghapus data pada SKPD ini.'
                ]);
            }

            list($kodeakun, $kodekelompok, $kodejenis, $kodeobjek, $koderincianobjek, $kodesubrincianobjek) = explode('.', $kode[5]);

            DB::table('transaksi.jurnalrincian_pekerjaan')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $kode[0])
                ->where('nobukti', $kode[6])
                ->where('kodebidang', $kode[1])
                ->where('kodeprogram', $kode[2])
                ->where('kodekegiatan', $kode[3])
                ->where('kodesubkegiatan', $kode[4])
                ->where('kodeakun', (int) $kodeakun)
                ->where('kodekelompok', (int) $kodekelompok)
                ->where('kodejenis', (int) $kodejenis)
                ->where('kodeobjek', (int) $kodeobjek)
                ->where('koderincianobjek', (int) $koderincianobjek)
                ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                ->delete();

            DB::table('transaksi.jurnalrincian')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $kode[0])
                ->where('tanggal', $kode[7])
                ->where('nobukti', $kode[6])
                ->where('kodebidang', $kode[1])
                ->where('kodeprogram', $kode[2])
                ->where('kodekegiatan', $kode[3])
                ->where('kodesubkegiatan', $kode[4])
                ->where('kodeakun', (int) $kodeakun)
                ->where('kodekelompok', (int) $kodekelompok)
                ->where('kodejenis', (int) $kodejenis)
                ->where('kodeobjek', (int) $kodeobjek)
                ->where('koderincianobjek', (int) $koderincianobjek)
                ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                ->delete();

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Data berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            dd($e);
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal dihapus'
            ]);
        }
    }

    // Detail
    public function detail_sp2d(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;
        $kodekegiatan = $request->kodekegiatan;
        $kodesubkegiatan = $request->kodesubkegiatan;
        $koderekening = $request->koderekening;
        $nomor_sp2d = $request->nomor_sp2d;

        $data = DB::table('transaksi.view_jurnalrincian as jst')
                ->select("*")
                ->where('jst.tahun', $tahun)
                ->where('jst.kodeskpd', $kodeskpd)
                ->where('jst.kodebidang', $kodebidang)
                ->where('jst.kodeprogram', $kodeprogram)
                ->where('jst.kodekegiatan', $kodekegiatan)
                ->where('jst.kodesubkegiatan', $kodesubkegiatan)
                ->where('jst.koderekening', $koderekening)
                ->where('jst.nomor_sp2d', $nomor_sp2d);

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
        
        if ($data && $data->tanggal_sp2d) {
            $data->tanggal_sp2d = tgl_indo(date('Y-m-d', strtotime($data->tanggal_sp2d)));
            $data->jumlah = isset($data->jumlah) ? moneyFormat($data->jumlah) : moneyFormat(0);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data
        ]);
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

        $data = DB::table('transaksi.view_jurnalrincian_belum_terhubung_v2 as jst')
                ->select("*")
                ->where('jst.tahun', $tahun)
                ->where('jst.kodeskpd', $kodeskpd)
                ->where('jst.kodebidang', $kodebidang)
                ->where('jst.kodeprogram', $kodeprogram)
                ->where('jst.kodekegiatan', $kodekegiatan)
                ->where('jst.kodesubkegiatan', $kodesubkegiatan)
                ->where('jst.koderekening', $koderekening)
                ->where('jst.nomor_sp2d', $nomor_sp2d);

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
        
        if ($data && $data->tanggal_sp2d) {
            $data->tanggal_sp2d = tgl_indo(date('Y-m-d', strtotime($data->tanggal_sp2d)));
            $data->jumlah_plot = isset($data->jumlah_plot) ? moneyFormat($data->jumlah_plot) : moneyFormat(0);
            $data->jumlah_total_sp2d = isset($data->jumlah_total_sp2d) ? moneyFormat($data->jumlah_total_sp2d) : moneyFormat(0);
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
            ->first();

        if ($data && $data->tanggal_sp2d) {
            $data->tanggal_sp2d = tgl_indo(date('Y-m-d', strtotime($data->tanggal_sp2d)));
            $data->jumlah_plot = isset($data->jumlah_plot) ? moneyFormat($data->jumlah_plot) : moneyFormat(0);
            $data->jumlah_total_sp2d = isset($data->jumlah_total_sp2d) ? moneyFormat($data->jumlah_total_sp2d) : moneyFormat(0);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data
        ]);
    }

    public function detail_sp2d_rekap(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodeskpd = $request->kodeskpd;
        $nomor_sp2d = $request->nomor_sp2d;
        $tanggal_sp2d = $request->tanggal_sp2d;
        $deskripsisp2d = $request->deskripsisp2d;
        $jenissp2d = $request->jenissp2d;

        $data = DB::table('transaksi.view_jurnalrincian as vj')
                ->select(
                    'vj.tahun',
                    'vj.kodeskpd',
                    'vj.uraiskpd',
                    'vj.nomor_sp2d',
                    'vj.tanggal_sp2d',
                    'vj.jenissp2d',
                    'vj.deskripsisp2d',
                    // DB::raw('MAX(vj.jenissp2d) as jenissp2d'),
                    // DB::raw('MAX(vj.deskripsisp2d) as deskripsisp2d'),
                    DB::raw('SUM(vj.jumlah) as jumlah'),
                    DB::raw('MAX(vj.sumber) as sumber')
                )
                ->where('vj.tahun', $tahun)
                ->where('vj.kodeskpd', $kodeskpd)
                ->where('vj.nomor_sp2d', $nomor_sp2d)
                ->where('vj.tanggal_sp2d', $tanggal_sp2d)
                ->whereIn('vj.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('vj.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
                ->groupBy('vj.tahun', 'vj.kodeskpd', 'vj.uraiskpd', 'vj.nomor_sp2d', 'vj.tanggal_sp2d', 'vj.jenissp2d', 'vj.deskripsisp2d')
                ->first();

        if ($data && $data->tanggal_sp2d) {
            $rekening = DB::table('transaksi.view_jurnalrincian as jst')
                ->select(
                    'jst.tahun',
                    'jst.kodeprogram',
                    'jst.uraiprogram',
                    'jst.kodekegiatan',
                    'jst.uraikegiatan',
                    'jst.kodesubkegiatan',
                    'jst.uraisubkegiatan',
                    'jst.koderekening',
                    'jst.urairekening',
                    'jst.jumlah',
                    DB::raw("CONCAT(jst.kodepekerjaan, '. ', jst.uraipekerjaan) AS uraipekerjaan")
                )
                ->where('jst.tahun', '=', $tahun)
                ->where('jst.kodeskpd', $kodeskpd)
                ->where('jst.nomor_sp2d', $nomor_sp2d)
                ->where('jst.tanggal_sp2d', $tanggal_sp2d)
                ->where('jst.jenissp2d', $jenissp2d)
                ->where('jst.deskripsisp2d', $deskripsisp2d)
                ->whereIn('jst.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('jst.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
                ->orderBy('jst.tahun', 'asc')
                ->orderBy('jst.kodeprogram', 'asc')
                ->orderBy('jst.kodekegiatan', 'asc')
                ->orderBy('jst.kodesubkegiatan', 'asc')
                ->orderBy('jst.koderekening', 'asc')
                ->get();

            $data->tanggal_sp2d = tgl_indo(date('Y-m-d', strtotime($data->tanggal_sp2d)));
            $data->rekening =  $rekening;
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data
        ]);
    }

    public function pre_tautan_paket(Request $request)
    {
        $tahun = Session::get('tahun');
        $bulan = $tahun < date('Y') ? 12 : (int)date('m');
        $tanggal = ($tahun < date('Y')) ? $tahun . '-12-31' : date('Y-m-d');

        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;
        $kodekegiatan = $request->kodekegiatan;
        $kodesubkegiatan = $request->kodesubkegiatan;
        $koderekening = $request->koderekening;
        $nomor_sp2d = $request->nomor_sp2d;

        // Menggunakan view_jurnalrincian_belum_terhubung_v2
        $sp2d = DB::table('transaksi.view_jurnalrincian_belum_terhubung_v2 as jst')
                ->select(
                    'jst.tahun',
                    'jst.kodeskpd',
                    'jst.uraiskpd',
                    'jst.kodebidang',
                    'jst.kodeprogram',
                    'jst.uraiprogram',
                    'jst.kodekegiatan',
                    'jst.uraikegiatan',
                    'jst.kodesubkegiatan',
                    'jst.uraisubkegiatan',
                    'jst.koderekening',
                    'jst.urairekening',
                    'jst.nomor_sp2d',
                    'jst.tanggal_sp2d',
                    'jst.jumlah_jurnal',
                    'jst.jumlah_sudah_diplot',
                    'jst.jumlah_belum_diplot',
                    'jst.jenissp2d',
                    'jst.deskripsisp2d',
                    'jst.manual',
                    'jst.sumber',
                    'jst.alert'
                )
                ->where('jst.tahun', $tahun)
                ->where('jst.kodeskpd', $kodeskpd)
                ->where('jst.kodebidang', $kodebidang)
                ->where('jst.kodeprogram', $kodeprogram)
                ->where('jst.kodekegiatan', $kodekegiatan)
                ->where('jst.kodesubkegiatan', $kodesubkegiatan)
                ->where('jst.koderekening', $koderekening)
                ->where('jst.nomor_sp2d', $nomor_sp2d);

        if ($request->has('sumber')) {
            if (strtolower($request->sumber) === 'manual') {
                $sp2d->where('jst.manual', '=', 1);
            } elseif (strtolower($request->sumber) === 'sipd') {
                $sp2d->where(function ($q) {
                    $q->whereNull('jst.manual')->orWhere('jst.manual', 0);
                });
            }
        }

        $sp2d = $sp2d->first();
        
        if ($sp2d && $sp2d->tanggal_sp2d) {
            $sp2d->tanggal_sp2d = tgl_indo(date('Y-m-d', strtotime($sp2d->tanggal_sp2d)));
        }

        // Parse kode rekening
        $kodeParts = explode('.', $koderekening);
        $kodeakun = $kodeParts[0] ?? null;
        $kodekelompok = $kodeParts[1] ?? null;
        $kodejenis = $kodeParts[2] ?? null;
        $kodeobjek = $kodeParts[3] ?? null;
        $koderincianobjek = $kodeParts[4] ?? null;
        $kodesubrincianobjek = $kodeParts[5] ?? null;

        // Ambil data paket pekerjaan yang sesuai dengan rekening
        $paket = DB::table('transaksi.pekerjaan as p')
                ->select(
                    'p.kodepekerjaan',
                    'p.uraipekerjaan',
                    'p.pagu_p',
                    'p.metodepengadaan',
                    DB::raw('jp.uraijenispengadaan as jenispengadaan'),
                    DB::raw('mp.uraimetodepengadaan as jenismetodepengadaan'),
                    DB::raw('COALESCE(jr.jumlah, 0) as realisasi_keuangan')
                )
                ->join('transaksi.pekerjaan_rekening as pr', function($join) {
                    $join->on('p.tahun', '=', 'pr.tahun')
                        ->on('p.kodepekerjaan', '=', 'pr.kodepekerjaan');
                })
                ->leftJoin('master.jenispengadaan as jp', 'jp.kodejenispengadaan', '=', 'p.kodejenispengadaan')
                ->leftJoin('master.metodepengadaan as mp', function($join) {
                    $join->on('mp.metodepengadaan', '=', 'p.metodepengadaan')
                        ->on('mp.kodemetodepengadaan', '=', 'p.kodemetodepengadaan');
                })
                ->leftJoin(DB::raw("transaksi.jurnalrincian_pekerjaan_rekap({$tahun}, '{$tanggal}'::date, {$bulan}) as jr"), function($join) {
                    $join->on('p.tahun', 'jr.tahun');
                    $join->on('p.kodeskpd', 'jr.kodeskpd');
                    $join->on('p.kodebidang', 'jr.kodebidang');
                    $join->on('p.kodeprogram', 'jr.kodeprogram');
                    $join->on('p.kodekegiatan', 'jr.kodekegiatan');
                    $join->on('p.kodesubkegiatan', 'jr.kodesubkegiatan');
                    $join->on('p.kodepekerjaan', 'jr.kodepekerjaan');
                })
                ->where('p.tahun', '=', $tahun)
                ->where('p.kodeskpd', '=', $kodeskpd)
                ->where('p.kodebidang', '=', $kodebidang)
                ->where('p.kodeprogram', '=', $kodeprogram)
                ->where('p.kodekegiatan', '=', $kodekegiatan)
                ->where('p.kodesubkegiatan', '=', $kodesubkegiatan)
                ->where('pr.kodeakun', '=', (int)$kodeakun)
                ->where('pr.kodekelompok', '=', (int)$kodekelompok)
                ->where('pr.kodejenis', '=', (int)$kodejenis)
                ->where('pr.kodeobjek', '=', (int)$kodeobjek)
                ->where('pr.koderincianobjek', '=', (int)$koderincianobjek)
                ->where('pr.kodesubrincianobjek', '=', (int)$kodesubrincianobjek)
                ->get();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => [
                'sp2d'  => $sp2d,
                'paket' => $paket
            ]
        ]);
    }

    public function tautan_paket(Request $request)
    {
        $rules = [
            'kodeskpd'        => 'required',
            'nosp2d'          => 'required',
            'kodebidang'      => 'required',
            'kodeprogram'     => 'required',
            'kodekegiatan'    => 'required',
            'kodesubkegiatan' => 'required',
            'koderekening'    => 'required',
            'jumlah_jurnal'   => 'required',
            'paket'           => 'nullable|array',
            'paket.*'         => 'nullable'
        ];

        $validatedData = $request->validate($rules);

        if (!in_array($request->kodeskpd, $this->skpd()->pluck('kodeskpd')->toArray())) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda tidak memiliki akses untuk menautkan paket pada SKPD ini.'
            ]);
        }

        $paketFiltered = collect($request->input('paket', []))
            ->map(function ($jumlah) {
                return decimalFormat($jumlah);
            })
            ->filter(function ($jumlah) {
                return (float) $jumlah > 0;
            })
            ->toArray();

        if (empty($paketFiltered)) {
            return response()->json([
                'status'  => 'warning',
                'message' => 'Silahkan pilih paket'
            ]);
        }

        $totalJumlahPaket = array_sum(array_map('floatval', $paketFiltered));
        $tahun = session('tahun');

        try {
            [
                $kodeakun,
                $kodekelompok,
                $kodejenis,
                $kodeobjek,
                $koderincianobjek,
                $kodesubrincianobjek
            ] = explode('.', $validatedData['koderekening']);

            $getJumlahSp2d = DB::table('transaksi.view_jurnalrincian_belum_terhubung_v2')
                ->select('jumlah_jurnal')
                ->where([
                    'tahun'           => $tahun,
                    'kodeskpd'        => $validatedData['kodeskpd'],
                    'nomor_sp2d'      => $validatedData['nosp2d'],
                    'kodebidang'      => $validatedData['kodebidang'],
                    'kodeprogram'     => $validatedData['kodeprogram'],
                    'kodekegiatan'    => $validatedData['kodekegiatan'],
                    'kodesubkegiatan' => $validatedData['kodesubkegiatan'],
                    'koderekening'    => $validatedData['koderekening'],
                    'jumlah_jurnal'   => $validatedData['jumlah_jurnal']
                ])
                ->first();

            if (!$getJumlahSp2d || $totalJumlahPaket > $getJumlahSp2d->jumlah_jurnal) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Jumlah nilai paket melebihi jumlah nilai sp2d'
                ]);
            }

            DB::beginTransaction();

            // Reset header jurnalrincian ke 0 agar konsisten dengan mode multi-paket
            DB::table('transaksi.jurnalrincian')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $validatedData['kodeskpd'])
                ->where('nobukti', $validatedData['nosp2d'])
                ->where('kodebidang', $validatedData['kodebidang'])
                ->where('kodeprogram', $validatedData['kodeprogram'])
                ->where('kodekegiatan', $validatedData['kodekegiatan'])
                ->where('kodesubkegiatan', $validatedData['kodesubkegiatan'])
                ->where('kodeakun', (int) $kodeakun)
                ->where('kodekelompok', (int) $kodekelompok)
                ->where('kodejenis', (int) $kodejenis)
                ->where('kodeobjek', (int) $kodeobjek)
                ->where('koderincianobjek', (int) $koderincianobjek)
                ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                ->where('jumlah', (int) $validatedData['jumlah_jurnal'])
                ->update([
                    'kodepekerjaan' => 0
                ]);

            foreach ($paketFiltered as $kodePekerjaan => $jumlah) {
                DB::table('transaksi.jurnalrincian_pekerjaan')->insert([
                    'tahun'               => $tahun,
                    'kodeskpd'            => $validatedData['kodeskpd'],
                    'nobukti'             => $validatedData['nosp2d'],
                    'kodebidang'          => $validatedData['kodebidang'],
                    'kodeprogram'         => $validatedData['kodeprogram'],
                    'kodekegiatan'        => $validatedData['kodekegiatan'],
                    'kodesubkegiatan'     => $validatedData['kodesubkegiatan'],
                    'kodeakun'            => (int) $kodeakun,
                    'kodekelompok'        => (int) $kodekelompok,
                    'kodejenis'           => (int) $kodejenis,
                    'kodeobjek'           => (int) $kodeobjek,
                    'koderincianobjek'    => (int) $koderincianobjek,
                    'kodesubrincianobjek' => (int) $kodesubrincianobjek,
                    'kodepekerjaan'       => (int) $kodePekerjaan,
                    'jumlah'              => $jumlah,
                    'jumlah_jurnal'       => $validatedData['jumlah_jurnal'],
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'SP2D & Paket berhasil dihubungkan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'SP2D & Paket gagal dihubungkan'
            ]);
        }
    }

    public function lepaskan_paket(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_sp2d'      => 'required',
            'kodeskpd'        => 'required',
            'kodebidang'      => 'required',
            'kodeprogram'     => 'required',
            'kodekegiatan'    => 'required',
            'kodesubkegiatan' => 'required',
            'koderekening'    => 'required',
            'kodepekerjaan'   => 'required',
            'jumlah'          => 'required'
        ]);

        if (!in_array($request->kodeskpd, $this->skpd()->pluck('kodeskpd')->toArray())) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda tidak memiliki akses untuk melepaskan paket pada SKPD ini.'
            ]);
        }

        DB::beginTransaction();

        try {
            $tahun = session('tahun');

            [
                $kodeakun,
                $kodekelompok,
                $kodejenis,
                $kodeobjek,
                $koderincianobjek,
                $kodesubrincianobjek
            ] = explode('.', $validatedData['koderekening']);

            $deleted = DB::table('transaksi.jurnalrincian_pekerjaan')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $validatedData['kodeskpd'])
                ->where('nobukti', $validatedData['nomor_sp2d'])
                ->where('kodebidang', $validatedData['kodebidang'])
                ->where('kodeprogram', $validatedData['kodeprogram'])
                ->where('kodekegiatan', $validatedData['kodekegiatan'])
                ->where('kodesubkegiatan', $validatedData['kodesubkegiatan'])
                ->where('kodeakun', (int) $kodeakun)
                ->where('kodekelompok', (int) $kodekelompok)
                ->where('kodejenis', (int) $kodejenis)
                ->where('kodeobjek', (int) $kodeobjek)
                ->where('koderincianobjek', (int) $koderincianobjek)
                ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                ->where('kodepekerjaan', (int) $validatedData['kodepekerjaan'])
                ->where('jumlah', $validatedData['jumlah'])
                ->delete();

            if ($deleted === 0) {
                // Fallback untuk data lama (1-to-1) yang kodepekerjaan-nya tersimpan di jurnalrincian
                $updatedLegacy = DB::table('transaksi.jurnalrincian')
                    ->where('tahun', $tahun)
                    ->where('kodeskpd', $validatedData['kodeskpd'])
                    ->where('nobukti', $validatedData['nomor_sp2d'])
                    ->where('kodebidang', $validatedData['kodebidang'])
                    ->where('kodeprogram', $validatedData['kodeprogram'])
                    ->where('kodekegiatan', $validatedData['kodekegiatan'])
                    ->where('kodesubkegiatan', $validatedData['kodesubkegiatan'])
                    ->where('kodeakun', (int) $kodeakun)
                    ->where('kodekelompok', (int) $kodekelompok)
                    ->where('kodejenis', (int) $kodejenis)
                    ->where('kodeobjek', (int) $kodeobjek)
                    ->where('koderincianobjek', (int) $koderincianobjek)
                    ->where('kodesubrincianobjek', (int) $kodesubrincianobjek)
                    ->where('kodepekerjaan', (int) $validatedData['kodepekerjaan'])
                    ->where('jumlah', $validatedData['jumlah'])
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
                ->where('kodeskpd', $validatedData['kodeskpd'])
                ->where('nobukti', $validatedData['nomor_sp2d'])
                ->where('kodebidang', $validatedData['kodebidang'])
                ->where('kodeprogram', $validatedData['kodeprogram'])
                ->where('kodekegiatan', $validatedData['kodekegiatan'])
                ->where('kodesubkegiatan', $validatedData['kodesubkegiatan'])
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
                    ->where('kodeskpd', $validatedData['kodeskpd'])
                    ->where('nobukti', $validatedData['nomor_sp2d'])
                    ->where('kodebidang', $validatedData['kodebidang'])
                    ->where('kodeprogram', $validatedData['kodeprogram'])
                    ->where('kodekegiatan', $validatedData['kodekegiatan'])
                    ->where('kodesubkegiatan', $validatedData['kodesubkegiatan'])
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
                'status'  => 'success',
                'message' => 'Unlink Paket dengan SP2D Pekerjaan Berhasil.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Unlink Paket dengan SP2D Pekerjaan Gagal.'
            ]);
        }
    }

}
