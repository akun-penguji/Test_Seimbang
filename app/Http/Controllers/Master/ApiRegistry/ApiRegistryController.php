<?php

namespace App\Http\Controllers\Master\ApiRegistry;

use Illuminate\Http\Request;
use App\Models\Master\ApiRegistry\ApiRegistry;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ApiRegistryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:master.api-registry', ['only' => ['index', 'data']]);
        $this->middleware('permission:master.api-registry.store', ['only' => ['store']]);
        $this->middleware('permission:master.api-registry.update', ['only' => ['update']]);
        $this->middleware('permission:master.api-registry.destroy', ['only' => ['destroy']]);
        $this->middleware('permission:master.api-registry.detail', ['only' => ['detail']]);
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Master API Registry' => null
        ]);

        return view('master.api_registry.index', compact('breadcrumb'));
    }

    public function data(Request $request) 
    {
        $data = ApiRegistry::orderBy('id', 'desc')->get();

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row->id);
                })
                ->addColumn('action', function ($row) {
                    $route_update = route('master.api-registry.update', encrypt($row->id));
                    $route_delete = route('master.api-registry.destroy', encrypt($row->id));
                    $btn = '';

                    if(Auth::user()->can('master.api-registry.detail')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-primary btn-sm mt-1" id="detail_data" title="Detail" data-toggle="tooltip" data-placement="top" data-id="'.encrypt($row->id).'"><i class="fa fa-search-plus"></i></a> ';
                    }

                    if(Auth::user()->can('master.api-registry.update')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-warning btn-sm mt-1" id="ubah_data" title="Ubah" data-toggle="tooltip" data-placement="top" data-url="'.$route_update.'"><i class="fa fa-edit"></i></a> ';
                    }

                    if(Auth::user()->can('master.api-registry.destroy')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-danger btn-sm mt-1" id="hapus_data" title="Hapus" data-toggle="tooltip" data-placement="top" data-url="'.$route_delete.'" data-name="'.$row->module_name.'"><i class="fa fa-trash"></i></a>';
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
            'module_name'        => 'required|string|max:255',
            'module_description' => 'nullable|string',
            'module_initial'     => 'required|string|max:255|unique:public.api_registry,module_initial',
            'validations'        => 'nullable|json',
            'disk'               => 'nullable|string|max:255',
            'path'               => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $data = new ApiRegistry();
            $data->module_name = $request->module_name;
            $data->module_description = $request->module_description;
            $data->module_initial = $request->module_initial;
            $data->validations = $request->validations;
            $data->disk = $request->disk;
            $data->path = $request->path;
            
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
            'module_name'        => 'required|string|max:255',
            'module_description' => 'nullable|string',
            'module_initial'     => 'required|string|max:255|unique:public.api_registry,module_initial,'.$id,
            'validations'        => 'nullable|json',
            'disk'               => 'nullable|string|max:255',
            'path'               => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
		try {
            $data = ApiRegistry::findOrFail($id);
            $data->timestamps = false;
            
            $data->module_name = $request->module_name;
            $data->module_description = $request->module_description;
            $data->module_initial = $request->module_initial;
            $data->validations = $request->validations;
            $data->disk = $request->disk;
            $data->path = $request->path;
            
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
        $data = ApiRegistry::find($id);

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
            $data = ApiRegistry::findOrFail($id);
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
