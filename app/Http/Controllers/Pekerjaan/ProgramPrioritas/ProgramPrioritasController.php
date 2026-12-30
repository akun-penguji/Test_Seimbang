<?php

namespace App\Http\Controllers\Pekerjaan\ProgramPrioritas;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use App\Models\Pekerjaan\ProgramPrioritas\ProgramPrioritas;

class ProgramPrioritasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:pekerjaan.program-prioritas');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Indikator Prioritas Dearah'         => null
        ]);

        return view('pekerjaan.program_prioritas.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');

        $data = DB::table('master.program_prioritas_daerah as ppd')
                ->select([
                    'ppd.id',
                    'ppd.uraian',
                    DB::raw("COALESCE(
                        jsonb_agg(
                            jsonb_build_object(
                                'kodeskpd', skpd_data.kodeskpd,
                                'uraiskpd', skpd_data.uraiskpd,
                                'program', skpd_data.programs
                            )
                        ) FILTER (
                            WHERE skpd_data.kodeskpd IS NOT NULL AND skpd_data.programs IS NOT NULL
                        ), '[]'::jsonb
                    ) AS skpd_program")
                ])
                ->leftJoin(DB::raw("(
                    SELECT 
                        mppd.id_prioritas,
                        mppd.tahun,
                        s.kodeskpd,
                        s.uraiskpd,
                        jsonb_agg(
                            DISTINCT jsonb_build_object(
                                'kodeprogram', p.kodeprogram,
                                'uraiprogram', p.uraiprogram
                            )
                        ) AS programs
                    FROM master.map_program_prioritas_daerah mppd
                    LEFT JOIN master.skpd s 
                        ON s.tahun = mppd.tahun AND s.kodeskpd = mppd.kodeskpd
                    LEFT JOIN master.program p 
                        ON p.tahun = mppd.tahun
                        AND p.kodeskpd = mppd.kodeskpd
                        AND p.kodebidang = mppd.kodebidang
                        AND p.kodeprogram = mppd.kodeprogram
                    WHERE s.kodeskpd IS NOT NULL AND p.kodeprogram IS NOT NULL
                    GROUP BY mppd.id_prioritas, mppd.tahun, s.kodeskpd, s.uraiskpd
                ) AS skpd_data"), function($join) {
                    $join->on('skpd_data.id_prioritas', '=', 'ppd.id')
                        ->on('skpd_data.tahun', '=', 'ppd.tahun');
                })
                ->where('ppd.tahun', $tahun)
                ->whereNull('ppd.deleted_at')
                ->groupBy('ppd.id', 'ppd.uraian')
                ->orderBy('ppd.id');

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function ($row) {
                        return encrypt($row->id);
                    })
                    ->addColumn('skpd_program', function ($item) {
                        return json_decode($item->skpd_program, true);
                    })
                    ->addColumn('action', function ($item) {                
                        $kode = encrypt($item->id);
    
                        return "
                            <button type='button' class='btn btn-info btn-sm btn-rounded ms-1' id='prioritas_trigger' data-url='".route('pekerjaan.nrb-pengecualian.update-prioritas', $kode)."' data-kode='{$kode}' data-toggle='tooltip' data-placement='top' title='Daftar Program'>
                                <i class='ti-pin'></i>
                            </button>
                            <button type='button' class='btn btn-warning btn-sm btn-rounded ms-1' id='ubah_trigger' data-url='".route('pekerjaan.program-prioritas.update', $kode)."' data-url_2='".route('pekerjaan.program-prioritas.detail', $kode)."' data-kode='{$kode}' data-toggle='tooltip' data-placement='top' title='Ubah'>
                                <i class='ti-pencil'></i>
                            </button>
                            <button type='button' class='btn btn-danger btn-sm btn-rounded ms-1' id='hapus_trigger' data-url='".route('pekerjaan.program-prioritas.destroy', $kode)."' data-kode='{$kode}' data-toggle='tooltip' data-placement='top' title='Hapus'>
                                <i class='ti-trash'></i>
                            </button>
                        ";
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
    }

    public function listProgram(Request $request)
    {
        $tahun = Session::get('tahun');
        $id = decrypt($request->id);

        $data = DB::table(DB::raw("(
                WITH skpd_nodes AS (
                    SELECT
                        s.tahun,
                        s.kodeskpd,
                        s.kodeskpd AS id,
                        '#' AS parent,
                        s.kodeskpd || ' - ' || s.uraiskpd AS text,
                        s.uraiskpd AS urai,
                        'icon-folder' AS icon,
                        0::int AS selected
                    FROM master.skpd s
                    WHERE s.tahun = {$tahun}
                ),
                program_nodes AS (
                    SELECT
                        p.tahun,
                        p.kodeskpd,
                        p.kodeskpd || '|' || p.kodeprogram AS id,
                        p.kodeskpd AS parent,
                        p.kodeprogram || ' - ' || p.uraiprogram AS text,
                        p.uraiprogram AS urai,
                        'icon-tag' AS icon,
                        CASE 
                            WHEN mp.id_prioritas IS NOT NULL THEN 1
                            ELSE 0
                        END AS selected
                    FROM master.program p
                    LEFT JOIN master.map_program_prioritas_daerah mp
                        ON mp.tahun = p.tahun
                        AND mp.kodeskpd = p.kodeskpd
                        AND mp.kodebidang = p.kodebidang
                        AND mp.kodeprogram = p.kodeprogram
                        AND mp.id_prioritas = {$id}
                    WHERE p.tahun = {$tahun}
                )
                SELECT * FROM skpd_nodes
                UNION ALL
                SELECT * FROM program_nodes
            ) AS tree"))
            ->orderBy('tahun')
            ->orderBy('kodeskpd')
            ->orderByRaw("CASE WHEN parent = '#' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get()
            ->map(function ($item) {
                    if (1 == $item->selected) {

                        $item->state = [
                            'selected' => true
                        ];
                    }

                    $item->text = Str::upper($item->text);

                    unset($item->selected);

                    return $item;
                });

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data
        ]);
    }

    public function updatePrioritas(Request $request, $kode)
    {
        try {
            $tahun = Session::get('tahun');
            $kode = decrypt($kode);

            // Validasi: pastikan program_prioritas adalah array
            $request->validate([
                'program_prioritas' => 'required|array'
            ]);

            DB::beginTransaction();

            // Hapus mapping lama
            DB::table('master.map_program_prioritas_daerah')
                ->where('id_prioritas', $kode)
                ->where('tahun', $tahun)
                ->delete();

            // Masukkan data mapping baru
            foreach ($request->program_prioritas as $value) {
                // Pecah jadi [kodeskpd, kodeprogram]
                list($kodeskpd, $kodeprogram) = explode('|', $value);

                // Ambil 4 digit pertama sebagai kodebidang
                $kodebidang = substr($kodeprogram, 0, 4);

                DB::table('master.map_program_prioritas_daerah')->insert([
                    'id_prioritas' => $kode,
                    'tahun'        => $tahun,
                    'kodeskpd'     => $kodeskpd,
                    'kodebidang'   => $kodebidang,
                    'kodeprogram'  => $kodeprogram
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Data gagal disimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // ProgramPrioritas
        $request->validate([
            'uraian'    => 'required'
        ]);

        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');

            $data = [
                "uraian"            => $request->uraian,
                "tahun"             => $tahun,
                "created_at"        => now(),
                "created_by"        => Auth::user()->id       
            ];

            ProgramPrioritas::create($data);

            DB::commit();
            Artisan::call('cache:clear');

            return response()->json(['status' => 'success', 'message' => 'Data berhasil ditambahkan']);
        } catch (\Exception $e) {
            DB::rollback();
            dd($e);
            return response()->json(['status' => 'error', 'message' => 'Data gagal disimpan']);
        }
    }

    public function update(Request $request, $id) 
    {
        $id = decrypt($id);

        $request->validate([
            'uraian'    => 'required'
        ]);

        DB::beginTransaction();
        try {
            $ProgramPrioritas = ProgramPrioritas::findOrFail($id);

            $data = [
                "uraian"            => $request->uraian,
                "updated_at"        => now(),
                "updated_by"        => Auth::user()->id       
            ];

            $ProgramPrioritas->update($data);

            DB::commit();
            Artisan::call('cache:clear');

            return response()->json(['status' => 'success', 'message' => 'Data berhasil diubah']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => 'Data gagal diubah']);
        }
    }

    public function destroy(Request $request, $id) 
    {
        $id = decrypt($id);
        DB::beginTransaction();
		try {
            $ProgramPrioritas = ProgramPrioritas::findOrFail($id);
            $ProgramPrioritas->update([
                "deleted_by"  => Auth::user()->id       
            ]);
            $ProgramPrioritas->delete();

			DB::commit();
            Artisan::call('cache:clear');

            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil dihapus'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal dihapus'
            ]);
		}
    }

    public function detail(Request $request, $id) 
    {
        $id = decrypt($id);

        try {
            $data = ProgramPrioritas::select("id", "uraian")->findOrFail($id);
            $data->kode = encrypt($data->id);
            unset($data->id);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data retrieved successfully',
                'data'    => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan pada server.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

}
