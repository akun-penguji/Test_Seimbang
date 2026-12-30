<?php

namespace App\Http\Controllers\Master\Taggings;

use Exception;
use Illuminate\Http\Request;
use App\Models\Master\Tag\Tag;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class TaggingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Master Tagging'         => null
        ]);

        return view('master.tagging.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $data = Tag::select('id', 'group', 'uraian')
                ->orderBy('group')
                ->orderBy('id', 'desc');
                
        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row->id);
                })
                ->addColumn('action', function ($row) {
                    $route_update = route('master.tagging.update', encrypt($row->id));
                    $route_delete = route('master.tagging.delete', encrypt($row->id));
                    $btn = '';

                    // if(Auth::user()->can('master.tagging.update')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-warning btn-sm mt-1" id="ubah_tag" title="Ubah" data-toggle="tooltip" data-placement="top" data-url="'.$route_update.'"><i class="fa fa-edit"></i></a>';
                    // }

                    $btn .= ' <a href="javascript:void(0)" class="btn btn-danger btn-sm mt-1" id="hapus_tag" title="Hapus" data-toggle="tooltip" data-placement="top" data-url="'.$route_delete.'"><i class="fa fa-trash"></i></a> ';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'group'          => 'required',
            'tagging'        => 'required'
        ]);

        DB::beginTransaction();
        try {
            $data = [
                'group'          => $request->group,
                'uraian'         => $request->tagging
            ];

            Tag::create($data);

            DB::commit();
            Artisan::call('cache:clear');
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data Berhasil Ditambahkann'
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal disimpan'
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'group'          => 'required',
            'tagging'        => 'required'
        ]);

        DB::beginTransaction();
        try {
            $id = decrypt($id);
            $permission = Tag::findOrFail($id);
            $data = [
                'group'          => $request->group,
                'uraian'         => $request->tagging
            ];

            $permission->update($data);
            $permission->save();

            DB::commit();
            Artisan::call('cache:clear');
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data Berhasil Diupdate'
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal diupdate'
            ]);
        }
    }

    public function delete(Request $request, $id)
    {   
        DB::beginTransaction();
        try {
            $id = decrypt($id);
            $tag = Tag::findOrFail($id);
            $tag->delete();

            DB::commit();
            Cache::flush();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal dihapus'
            ]);
        }
    }

    public function detail(Request $request)
    {
        $id = decrypt($request->id);

        try {
            $data = Tag::select('*')
                ->where('id', $id)
                ->first();

            if ($data) {
                $data->kode = encrypt($data->id);
                    
                unset($data->id);
            }
                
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

    // utility
    public function group(Request $request)
    {
        $data = Tag::select('group')
                ->groupBy('group')
                ->get()
                ->map(function ($label) {
                    return [
                        'id'   => $label->group,
                        'text' => $label->group,
                    ];
                });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }
}
