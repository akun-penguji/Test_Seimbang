<?php

namespace App\Http\Controllers\Tools\TarikDataIsb;

use Carbon\Carbon;
use App\Jobs\PaketSirup;
use App\Jobs\EpurchasingV5;
use App\Jobs\EpurchasingV6;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Jobs\PaketSpseTender;
use App\Jobs\PaketSirupAnggaran;
use App\Jobs\PaketSpseNonTender;
use Yajra\Datatables\Datatables;
use App\Jobs\PencatatanNonTender;
use App\Jobs\PencatatanSwakelola;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class TarikDataIsbController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Inaproc Service Bus'    => null
        ]);

        return view('tools.tarik_data_isb.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');

        // Ambil hanya kolom yang diperlukan
        $data = DB::table('tools.task_isb')
            ->select( 'id', 'tahun', 'name', 'connection', 'last_data_pull', 'tahun', 'last_data_sync', 'sync_status', 'run', 'table_exist', 'where', 'route_sync', 'route_download')
            ->where('tahun', $tahun)
            ->where('is_sync', true)
            ->orderBy('id');

        if ($request->ajax()) {
            return Datatables::of($data)->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row->id);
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
                    $filePath = "isb/{$row->tahun}/{$row->name}.json";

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
                    $count = DB::table($row->table_exist)->where(json_decode($row->where, true))->count();

                    return $count;
                })
                ->addColumn('download', function($row){
                    return '<button type="button" class="btn btn-primary btn-sm mt-1 btn-download-list" data-name="'.$row->name.'" data-tahun="'.$row->tahun.'" title="Download '.$row->name.'" data-toggle="tooltip" data-placement="top"><i class="fas fa-download"></i> Download</button>';
                })
                ->addColumn('aksi', function($row){
                    $btn = '';

                    if($row->route_sync){
                        $route_sync = route($row->route_sync);
                        $btn .= '<button type="button" class="btn btn-success btn-sm mt-1" id="sinkronisasi" title="Sinkronisasi '.$row->name.'" data-toggle="tooltip" data-placement="top" data-url="'.$route_sync.'"><i class="fas fa-sync-alt"></i> Sinkronisasi</button> ';
                    }

                    return $btn;
                })
                ->removeColumn(['table_exist', 'where', 'route_download'])
                ->rawColumns(['aksi', 'sync_status', 'download'])
                ->make(true);
        }
    }

    public function sync_paket(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');

        DB::beginTransaction();
		try {        
            DB::table('tools.task_isb')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            PaketSirup::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi data sirup sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi data sirup gagal!'
            ]);
		}
    }

    public function sync_paket_anggaran(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');

        DB::beginTransaction();
		try {        
            DB::table('tools.task_isb')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            PaketSirupAnggaran::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi data sirup sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi data sirup gagal!'
            ]);
		}
    }

    public function sync_spse_non_tender(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');

        DB::beginTransaction();
		try {        
            DB::table('tools.task_isb')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            PaketSpseNonTender::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi data spse non tender sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi data spse non tender gagal!'
            ]);
		}
    }

    public function sync_spse_tender(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');
        
        DB::beginTransaction();
		try {        
            DB::table('tools.task_isb')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            PaketSpseTender::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi data spse tender sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi data spse tender gagal!'
            ]);
		}
    }

    public function sync_pencatatan_non_tender(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');
        
        DB::beginTransaction();
		try {        
            DB::table('tools.task_isb')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            PencatatanNonTender::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi PencatatanNonTender sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi PencatatanNonTender gagal!'
            ]);
		}
    }

    public function sync_pencatatan_swakelola(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');
        
        DB::beginTransaction();
		try {        
            DB::table('tools.task_isb')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            PencatatanSwakelola::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi PencatatanSwakelola sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi PencatatanSwakelola gagal!'
            ]);
		}
    }

    public function sync_epurchasingv5(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');
        
        DB::beginTransaction();
		try {        
            DB::table('tools.task_isb')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            EpurchasingV5::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi EpurchasingV5 sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi EpurchasingV5 gagal!'
            ]);
		}
    }

    public function sync_epurchasingv6(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');
        
        DB::beginTransaction();
		try {        
            DB::table('tools.task_isb')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            EpurchasingV6::dispatch($id);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => "Sinkronisasi EpurchasingV6 sedang berjalan..."
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Sinkronisasi EpurchasingV6 gagal!'
            ]);
		}
    }

    public function download($id)
    {
        try {
            $id = decrypt($id);
            $task = DB::table('tools.task_isb')->where('id', $id)->first();

            if (!$task) {
                return back()->with('error', 'Task tidak ditemukan.');
            }

            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                return back()->with('error', 'File tidak ditemukan.');
            }

            return Storage::disk('integrasi')->download($filePath, $task->name . '.json');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengunduh file: ' . $e->getMessage());
        }
    }

    public function downloadList(Request $request)
    {
        $name = $request->name;
        $tahun = $request->tahun;

        // Ambil task utama dan child-nya (yang parent-nya = name task ini)
        $tasks = DB::table('tools.task_isb')
            ->where('tahun', $tahun)
            ->where(function ($query) use ($name) {
                $query->where('name', $name)
                      ->orWhere('parent', $name);
            })
            ->orderByRaw("CASE WHEN name = ? THEN 0 ELSE 1 END", [$name])
            ->orderBy('name')
            ->get();

        $result = [];

        foreach ($tasks as $task) {
            $filePath = "isb/{$task->tahun}/{$task->name}.json";
            $fileExists = Storage::disk('integrasi')->exists($filePath);
            $totalData = 0;

            if ($fileExists) {
                $totalData = Cache::remember("total_data_tarik_{$filePath}", now()->addMinutes(10), function () use ($filePath) {
                    $fileContent = Storage::disk('integrasi')->get($filePath);
                    $jsonData = json_decode($fileContent, true);
                    return is_array($jsonData) ? count($jsonData) : 0;
                });
            }
            
            $apiUrl = null;
            if ($fileExists) {
                $token = env('ISB2_TOKEN');
                $apiUrl = route('api.v1.isb.data', ['tahun' => $task->tahun, 'name' => $task->name, 'token' => $token]);
            }

            $result[] = [
                'id' => encrypt($task->id),
                'name' => $task->name,
                'is_parent' => $task->name === $name,
                'file_exists' => $fileExists,
                'total_data' => $totalData,
                'download_url' => $fileExists ? route('tools.tarik-data-isb.download', encrypt($task->id)) : null,
                'excel_url' => $fileExists ? route('tools.tarik-data-isb.download-excel', encrypt($task->id)) : null,
                'api_url' => $apiUrl,
            ];
        }

        return response()->json($result);
    }
    
    public function downloadExcel($id)
    {
        try {
            $id = decrypt($id);
            $task = DB::table('tools.task_isb')->where('id', $id)->first();

            if (!$task) {
                return back()->with('error', 'Task tidak ditemukan.');
            }

            $filePath = "isb/{$task->tahun}/{$task->name}.json";

            if (!Storage::disk('integrasi')->exists($filePath)) {
                return back()->with('error', 'File tidak ditemukan.');
            }

            $fileContent = Storage::disk('integrasi')->get($filePath);
            $jsonData = json_decode($fileContent, true);

            if (!is_array($jsonData)) {
                return back()->with('error', 'Format data tidak valid.');
            }

            return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\IsbDataExport($jsonData), $task->name . '.xlsx');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengunduh file Excel: ' . $e->getMessage());
        }
    }
}
