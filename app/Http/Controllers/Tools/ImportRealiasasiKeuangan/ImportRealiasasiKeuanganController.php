<?php

namespace App\Http\Controllers\Tools\ImportRealiasasiKeuangan;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Jobs\ServiceRealisasiDthrth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;

class ImportRealiasasiKeuanganController extends Controller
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
            'Import Realisasi Keuangan'         => null
        ]);

        $anggaran = $data = collect(DB::select("SELECT * FROM bappeda_0(:tahun)", [
			'tahun'    => $tahun
		]));

        $belanja = $anggaran->where('kode', 5)->first() ?? (object) [
            'real_keu' => 0,
            'real_keu_pr' => 0
        ];

        return view('tools.import_realisasi_keuangan.index', compact('breadcrumb',  'belanja'));
    }

    public function data(Request $request) 
    {
        $tahun = Session::get('tahun');

        // Ambil hanya kolom yang diperlukan
        $data = DB::table('tools.task_dthrth')
            ->select( "*")
            ->where('tahun', $tahun)
            ->whereNull('deleted_at')
            ->orderBy('order', 'asc')
            ->orderBy('jenis_kode')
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
                ->addColumn('action', function($row){
                    $btn = '';

                    // $route_sync = route('tools.import-realisasi-keuangan.sync-dthrth');
                    // $btn .= '<button type="button" class="btn btn-success btn-sm mt-1" id="sinkronisasi" title="Sinkronisasi" data-toggle="tooltip" data-placement="top" data-url="'.$route_sync.'"><i class="fas fa-sync-alt"></i> Sinkronisasi</button> ';
                    
                    $btn .= '<button type="button" class="btn btn-warning btn-sm mt-1 ml-1" id="edit_order" title="Edit Order" data-id="'.encrypt($row->id).'" data-order="'.($row->order ?? '').'"><i class="fas fa-edit"></i> Edit Order</button> ';
                    $btn .= '<button type="button" class="btn btn-danger btn-sm mt-1 ml-1" id="hapus_data" title="Hapus Data" data-id="'.encrypt($row->id).'"><i class="fas fa-trash"></i> Hapus</button> ';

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
            $response = Http::withHeaders([
                'X-API-KEY'         => env('SERVICES_SEDOT_API_KEY'),
                'Content-Type'      => 'application/json'
            ])->withoutVerifying()->post(env('SERVICES_SEDOT_URL') . "/api/v1/realkeu_history", [
                'tahun'             => Session::get('tahun'),
                'kodepemda'         => env('KODE_PEMDA')
            ]);

            if (!$response->successful()) {
                Log::error("Gagal mengambil data dari API Simda", [
                    'status' => $response->status(),
                    'body'   => $response->body()
                ]);

                return response()->json([
                    'status'    => 'error',
                    'message'   => "Gagal mengambil data dari API"
                ], 500);
            }

            $data = $response->json();

            if (!isset($data['data']) || !is_array($data['data'])) {
                Log::warning("Format data tidak sesuai", ['response' => $data]);

                return response()->json([
                    'status'    => 'error',
                    'message'   => "Format data API tidak sesuai"
                ], 422);
            }

            DB::beginTransaction();
            foreach ($data['data'] as $value) {
                if($value['status'] == 'success'){
                    $insert = [
                        "tahun"             => $value['tahun'] ?? null,
                        "id_history"        => $value['id_history'] ?? null,
                        "versi"             => $value['versi'] ?? null,
                        "kodepemda"         => $value['kodepemda'] ?? null,
                        "uraipemda"         => $value['uraipemda'] ?? null,
                        "jenis_kode"        => $value['jenis_kode'] ?? null,
                        "total_realisasi"   => $value['total_realisasi'] ?? null
                    ];

                    DB::table('tools.task_dthrth')->upsert(
                        $insert,
                        ['tahun', 'id_history'], // Kolom unik
                        ['versi', 'tahapan', 'jenis_kode', 'total_realisasi']
                    );
                }
            }
            DB::commit();

            // === Tambahan: panggil dthrth:pull di background setelah commit ===
            try {
                Artisan::queue('dthrth:pull');

                Log::info('Berhasil menambahkan dthrth:pull ke antrean background setelah perbarui_tahapan');

                return response()->json([
                    'status'  => 'success',
                    'message' => "Data berhasil diperbarui & dthrth:pull sedang berjalan di background",
                ], 200);

            } catch (\Throwable $t) {
                Log::error('Gagal menambahkan dthrth:pull ke background setelah perbarui_tahapan', [
                    'error'  => $t->getMessage(),
                    'trace'  => $t->getTraceAsString(),
                ]);

                // Data sudah commit; tetap kembalikan sukses namun info pull gagal
                return response()->json([
                    'status'  => 'partial',
                    'message' => 'Data berhasil diperbarui, tetapi eksekusi dthrth:pull gagal. Cek log.',
                ], 200);
            }

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Terjadi kesalahan saat memperbarui tahapan", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status'    => 'error',
                'message'   => "Terjadi kesalahan saat memperbarui tahapan"
            ], 500);
        }
    }

    public function sync_realisasi(Request $request)
    {
        $id = decrypt($request->id);
        $tahun = Session::get('tahun');

        DB::beginTransaction();
		try {        
            DB::table('tools.task_dthrth')->where('id', $id)->where('tahun', $tahun)->update(['sync_status' => 'proses']);
                    
            ServiceRealisasiDthrth::dispatch($id);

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

    public function importDthrth(Request $request)
    {
        $tahun = Session::get('tahun');

        if (!$request->has('rowsData') || !is_array($request->rowsData)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak valid atau kosong.',
            ], 400);
        }

        $ids = [];

        foreach ($request->rowsData as $item) {
            if (isset($item['id'])) {
                try {
                    $ids[] = decrypt($item['id']);
                } catch (\Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Gagal mendekripsi salah satu ID.',
                        'detail' => $e->getMessage()
                    ], 400);
                }
            }
        }

        DB::beginTransaction();

        try {
            DB::table("transaksi.jurnalrincian")
                ->where('tahun', $tahun)
                ->where('kodeakun', 5)
                ->where('manual', 0)
                ->delete();

            foreach ($ids as $id) {
                DB::table('tools.task_dthrth')
                    ->where('id', $id)
                    ->where('tahun', $tahun)
                    ->update(['sync_status' => 'proses']);

                ServiceRealisasiDthrth::dispatch($id);
            }

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Import DTH/RTH sedang berjalan...',
                'redirect'  => url()->previous()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Import DTH/RTH gagal!',
                'detail' => $e->getMessage()
            ], 500);
        }
    }

    public function update_order(Request $request)
    {
        $id = decrypt($request->id);
        $order = $request->order;

        DB::beginTransaction();
        try {
            DB::table('tools.task_dthrth')
                ->where('id', $id)
                ->update(['order' => $order]);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Order berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui order',
                'detail' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        $id = decrypt($request->id);

        DB::beginTransaction();
        try {
            DB::table('tools.task_dthrth')
                ->where('id', $id)
                ->update(['deleted_at' => Carbon::now()]);

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus data',
                'detail' => $e->getMessage()
            ], 500);
        }
    }
}

