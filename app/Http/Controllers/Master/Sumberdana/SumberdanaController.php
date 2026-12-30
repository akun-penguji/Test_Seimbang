<?php

namespace App\Http\Controllers\Master\Sumberdana;

use Exception;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use App\Models\Master\Sumberdana\Sumberdana;


class SumberdanaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:master.sumberdana', ['only' => ['index', 'data']]);
        $this->middleware('permission:master.sumberdana.store', ['only' => ['store']]);
        $this->middleware('permission:master.sumberdana.update', ['only' => ['update']]);
        $this->middleware('permission:master.sumberdana.destroy', ['only' => ['destroy']]);
        $this->middleware('permission:master.sumberdana.detail', ['only' => ['detail']]);
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Master Sumber Dana'         => null
        ]);

        return view('master.sumberdana.index', compact('breadcrumb'));
    }
    
    public function data(Request $request)
    {
        $data = Sumberdana::select("*")->orderBy('kodedana', 'asc');

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row->kodesumberdana);
                })
                ->addColumn('set_input', function ($row) {
                    if (Auth::user()->can('master.sumberdana.update')) {
                        $checked = $row->set_input == true ? 'checked' : '';
                        return '<div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input" ' . $checked . ' type="checkbox" value="' . $row->set_input . '" id="cb_setinput">
                                </div>';
                    } else {
                        // Menampilkan ikon: centang untuk true, silang untuk false
                        return '<div class="text-center">
                                    ' . ($row->set_input ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-times text-danger"></i>') . '
                                </div>';
                    }
                })                
                ->addColumn('action', function ($row) {
                    $route_detail = route('master.sumberdana.detail', encrypt($row->kodesumberdana));
                    $route_update = route('master.sumberdana.update', encrypt($row->kodesumberdana));
                    $route_delete = route('master.sumberdana.destroy', encrypt($row->kodesumberdana));
                    $btn = '';

                    if (Auth::user()->can('master.sumberdana.update')) {
                        $btn .= '<a href="javascript:void(0)" class="btn btn-warning btn-sm" id="edit_dokumen" title="Ubah" data-toggle="tooltip" data-placement="top" data-url_1="' . $route_update . '" data-url_2="' . $route_detail . '"><i class="fa fa-edit"></i></a>';
                    }

                    if (Auth::user()->can('master.sumberdana.destroy')) {
                        $btn .= ' <a href="javascript:void(0)" class="btn btn-danger btn-sm" id="delete_dokumen" title="Hapus" data-toggle="tooltip" data-placement="top" data-url_1="' . $route_delete . '"><i class="fa fa-trash"></i></a> ';
                    }

                    return $btn;
                })
                ->rawColumns(['action', 'set_input'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'kodedana'          => 'required',
            'uraisumberdana'    => 'required'
        ]);

        DB::beginTransaction();
        try {
            $data = [
                "kodedana"          => $request->kodedana,
                "uraisumberdana"    => $request->uraisumberdana,
                "set_input"         => true,
                "created_at"        => now(),
                "created_by"        => Auth::user()->id       
            ];

            Sumberdana::create($data);

            DB::commit();
            Artisan::call('cache:clear');

            return response()->json(['status' => 'success', 'message' => 'Data berhasil ditambahkan']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => 'Data gagal disimpan']);
        }
    }

    public function update(Request $request, $id) 
    {
        $id = decrypt($id);

        $request->validate([
            'kodedana'          => 'required',
            'uraisumberdana'    => 'required'
        ]);

        DB::beginTransaction();
        try {
            $sumberdana = Sumberdana::findOrFail($id);

            $data = [
                "kodedana"          => $request->kodedana,
                "uraisumberdana"    => $request->uraisumberdana,
                "updated_at"        => now(),
                "updated_by"        => Auth::user()->id       
            ];

            $sumberdana->update($data);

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
            $sumberdana = Sumberdana::findOrFail($id);
            $sumberdana->update([
                "deleted_by"  => Auth::user()->id       
            ]);
            $sumberdana->delete();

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
            $data = Sumberdana::select("kodesumberdana", "kodedana", "uraisumberdana", "set_input")->findOrFail($id);
            $data->kode = encrypt($data->id);
            unset($data->id);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data retrieved successfully',
                'data'    => $data
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan pada server.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function status(Request $request)
    {
        $id = decrypt($request->id);
        $field = $request->field;
        $value = (bool) $request->value;

        $data = [
            $field        => $value
        ];

        Sumberdana::where('kodesumberdana', $id)->update($data);
        Artisan::call('cache:clear');
        return response()->json([
            'status'    => 'success',
            'toast'     => 'Data berhasil disimpan'
        ]);
    }
}
