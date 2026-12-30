<?php

namespace App\Http\Controllers\Master\ApiAccess;

use Illuminate\Http\Request;
use App\Models\Master\ApiAccess\ApiAccess;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ApiAccessController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        // $this->middleware('permission:master.api_access', ['only' => ['index', 'data']]);
        // $this->middleware('permission:master.api_access.store', ['only' => ['store']]);
        // $this->middleware('permission:master.api_access.update', ['only' => ['update']]);
        // $this->middleware('permission:master.api_access.destroy', ['only' => ['destroy']]);
        // $this->middleware('permission:master.api_access.detail', ['only' => ['detail']]);
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Master API Access' => null
        ]);

        return view('master.api_access.index', compact('breadcrumb'));
    }

    public function data(Request $request) 
    {
        $data = ApiAccess::orderBy('id', 'desc')->get();

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $route_update = route('master.api-access.update', encrypt($row->id));
                    $route_delete = route('master.api-access.destroy', encrypt($row->id));
                    $btn = '';

                    if(Auth::user()->can('master.api_access.detail')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-primary btn-sm mt-1" id="detail_data" title="Detail" data-toggle="tooltip" data-placement="top" data-id="'.encrypt($row->id).'"><i class="fa fa-search-plus"></i></a> ';
                    }

                    if(Auth::user()->can('master.api_access.update')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-warning btn-sm mt-1" id="ubah_data" title="Ubah" data-toggle="tooltip" data-placement="top" data-url="'.$route_update.'"><i class="fa fa-edit"></i></a> ';
                    }

                    if(Auth::user()->can('master.api_access.destroy')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-danger btn-sm mt-1" id="hapus_data" title="Hapus" data-toggle="tooltip" data-placement="top" data-url="'.$route_delete.'" data-name="'.$row->name.'"><i class="fa fa-trash"></i></a>';
                    }

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $data = new ApiAccess();
            $data->name = $request->name;
            $data->access_key = $request->access_key ?: Str::random(32);
            $data->secret_key = $request->secret_key ?: Str::random(64);
            // Laravel doesn't have timestamps on this table based on DDL
            $data->timestamps = false;
            $data->save();

            DB::commit();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal ditambahkan: ' . $e->getMessage()
            ]);
        }
    }

    public function update(Request $request, $id) 
    {
        $id = decrypt($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
		try {
            $data = ApiAccess::findOrFail($id);
            $data->timestamps = false;
            $data->name = $request->name;
            if ($request->filled('access_key')) {
                $data->access_key = $request->access_key;
            }
            if ($request->filled('secret_key')) {
                $data->secret_key = $request->secret_key;
            }
            $data->save();

			DB::commit();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil diubah'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); 
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal diubah: ' . $e->getMessage()
            ]);
		}
    }

    public function detail(Request $request)
    {
        $id = decrypt($request->id);
        $data = ApiAccess::find($id);

        if($data) {
            return response()->json([
                'status'    => 'success',
                'message'   => 'Detail data berhasil diambil',
                'data'      => $data,
            ]);
        }

        return response()->json([
            'status'  => 'error',
            'message' => 'Data tidak ditemukan'
        ]);
    }

    public function destroy($id)
    {
        $id = decrypt($id);

        DB::beginTransaction();
        try {
            $data = ApiAccess::findOrFail($id);
            $data->delete();

            DB::commit();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal dihapus: ' . $e->getMessage()
            ]);
        }
    }
}
