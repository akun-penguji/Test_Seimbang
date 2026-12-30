<?php

namespace App\Http\Controllers\Tools\ServiceAnggaran;

use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Jobs\ServiceAnggaranBelanja;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ServiceAnggaranController extends Controller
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
            'Service Anggaran SIPD'         => null
        ]);

        $anggaran = $data = collect(DB::select("SELECT * FROM bappeda_0(:tahun)", [
			'tahun'    => $tahun
		]));

        $belanja = $anggaran->where('kode', 5)->first();
        $pendapatan = $anggaran->where('kode', 4)->first();

        return view('tools.tarik_data_sipd.index', compact('breadcrumb', 'belanja', 'pendapatan'));
    }

    public function data(Request $request) 
    {
        $tahun = Session::get('tahun');

        // Ambil hanya kolom yang diperlukan
        $data = DB::table('tools.task_anggaran')
            ->select( "*")
            ->where('tahun', $tahun)
            ->orderBy('jenis_akun')
            ->orderBy('id_history', 'desc');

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
                ->addColumn('last_data_sync', function ($row) {
                    return $row->last_data_sync ? tgl_indo(date('Y-m-d-H-i-s', strtotime($row->last_data_sync))) : null;
                })
                ->addColumn('last_sync_human', function ($row) {
                    return Carbon::parse($row->last_data_sync)->diffForHumans();
                })
                ->addColumn('jenis_akun', function ($row) {
                    return Str::upper($row->jenis_akun);
                })
                ->addColumn('action', function($row){
                    $btn = '';

                    if($row->jenis_akun == 'belanja'){
                        $route_sync = route('tools.service-anggaran.sync-belanja');
                        $btn .= '<button type="button" class="btn btn-success btn-sm mt-1" id="sinkronisasi" title="Sinkronisasi" data-toggle="tooltip" data-placement="top" data-url="'.$route_sync.'"><i class="fas fa-sync-alt"></i> Sinkronisasi</button> ';
                    }

                    // if($row->jenis_akun == 'pendapatan'){
                    //     $route_sync = route('tools.service-anggaran.sync-pendapatan');
                    //     $btn .= '<button type="button" class="btn btn-success btn-sm mt-1" id="sinkronisasi" title="Sinkronisasi" data-toggle="tooltip" data-placement="top" data-url="'.$route_sync.'"><i class="fas fa-sync-alt"></i> Sinkronisasi</button> ';
                    // }

                    return $btn;
                })
                ->removeColumn([])
                ->rawColumns(['action', 'sync_status'])
                ->make(true);
        }
    }

    public function perbarui_tahapan(Request $request)
    {
        try {
            $tahun = Session::get('tahun');
            $kodepemda = env('KODE_PEMDA');

            // Dispatch job ke background agar HTTP tidak lemot memblokir Octane worker
            \App\Jobs\SyncTahapanAnggaranJob::dispatch($tahun, $kodepemda);

            return response()->json([
                'status'    => 'success',
                'message'   => "Data sedang diperbarui di background (Queue)"
            ], 200);
        } catch (Exception $e) {
            Log::error("Terjadi kesalahan saat memicu antrean tahapan anggaran", [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status'    => 'error',
                'message'   => "Terjadi kesalahan saat memicu pembaruan tahapan"
            ], 500);
        }
    }

    public function sync_belanja(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');

        DB::beginTransaction();
		try {        
            DB::table('tools.task_anggaran')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);

            ServiceAnggaranBelanja::dispatch($id);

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

    public function sync_pendapatan(Request $request)
    {
        
    }
}
