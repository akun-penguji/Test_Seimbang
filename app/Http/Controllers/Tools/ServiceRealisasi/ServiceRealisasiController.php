<?php

namespace App\Http\Controllers\Tools\ServiceRealisasi;

use Carbon\Carbon;
use App\Jobs\ServiceSp2d;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Jobs\ServiceRealisasi;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class ServiceRealisasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $tahun = Session::get('tahun');
        $breadcrumb = $this->breadcrumb([
            'Service Realisasi'         => null
        ]);

        $anggaran = $data = collect(DB::select("SELECT * FROM bappeda_0(:tahun)", [
			'tahun'    => $tahun
		]));

        $belanja = $anggaran->where('kode', 5)->first();
        $pendapatan = $anggaran->where('kode', 4)->first();

        return view('tools.service_realisasi.index', compact('breadcrumb', 'belanja', 'pendapatan'));
    }

    public function data(Request $request) 
    {
        $tahun = Session::get('tahun');

        // Ambil hanya kolom yang diperlukan
        $data = DB::table('tools.task_sti')
            ->select( 
                'id', 
                'tahun', 
                'name', 
                'connection', 
                'last_data_pull', 
                'run', 
                'initial', 
                'last_data_sync', 
                'table_exist', 
                'route_sync', 
                'sync_status', 
                'is_sync', 
                'path',
                'tipe'
            )
            ->where('tahun', $tahun)
            ->orderBy('tipe')
            ->orderBy('id');

        if ($request->ajax()) {
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row->id);
                })
                ->addColumn('tipe', function ($row) {
                    return Str::upper($row->tipe);
                })
                ->addColumn('sync_status', function ($row) {
                    $statusClasses = [
                        'selesai' => 'text-success',
                        'proses'  => 'text-warning',
                        'gagal'   => 'text-danger',
                    ];
                
                    $status = $row->sync_status;
                
                    return isset($statusClasses[$status]) ? "<span class='{$statusClasses[$status]} fw-bold'>" . ucfirst($status) . "</span>" : "-";
                })
                ->addColumn('last_data_pull', function ($row) {
                    return $row->last_data_pull ? tgl_indo(date('Y-m-d-H-i-s', strtotime($row->last_data_pull))) : null;
                })
                ->addColumn('last_data_pull_human', function ($row) {
                    return Carbon::parse($row->last_data_pull)->diffForHumans();
                })
                ->addColumn('last_data_sync', function ($row) {
                    return $row->last_data_sync ? tgl_indo(date('Y-m-d-H-i-s', strtotime($row->last_data_sync))) : null;
                })
                ->addColumn('last_sync_human', function ($row) {
                    return Carbon::parse($row->last_data_sync)->diffForHumans();
                })
                ->addColumn('total_data_tarik', function ($row) {
                    $filePath = Str::replace(['{tahun}', '{initial}'], [$row->tahun, $row->initial], $row->path);
                    return Cache::remember("total_data_tarik_{$filePath}", now()->addMinutes(10), function () use ($filePath) {
                        if (Storage::disk('integrasi')->exists($filePath)) {
                            $fileContent = Storage::disk('integrasi')->get($filePath);
                            $jsonData = json_decode($fileContent, true);
                            return is_array($jsonData) ? count($jsonData) : 0;
                        }
                        return 0;
                    });
                })
                ->addColumn('total_data_sync', function ($row) {
                    $date = Carbon::createFromFormat('m-Y', $row->initial);
                    $kodeskun = $row->tipe == 'sp2d' ? 5 : ($row->tipe == 'pendapatan' ? 4 : 0);

                    $count = DB::table($row->table_exist)
                            ->where('tahun', $row->tahun)
                            ->where('kodeakun', $kodeskun)
                            ->whereBetween('tanggal', [
                                $date->startOfMonth()->format('Y-m-d'), 
                                $date->endOfMonth()->format('Y-m-d')  
                            ])
                            ->count();

                    return $count;
                })
                ->addColumn('aksi', function($row){
                    $btn = '';

                    if($row->route_sync && $row->is_sync){
                        $route_sync = route($row->route_sync);
                        $btn .= '<button type="button" class="btn btn-success btn-sm mt-1" id="sinkronisasi" title="Sinkronisasi '.$row->name.'" data-toggle="tooltip" data-placement="top" data-url="'.$route_sync.'"><i class="fas fa-sync-alt"></i> Sinkronisasi</button> ';
                    }

                    return $btn;
                })
                ->removeColumn(['table_exist', 'where', 'path'])
                ->rawColumns(['aksi', 'sync_status'])
                ->make(true);
        }
    }

    public function sync_realisasi(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');

        DB::beginTransaction();
		try {        
            DB::table('tools.task_sti')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            ServiceRealisasi::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi SP2D sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi SP2D gagal!'
            ]);
		}
    }
}
