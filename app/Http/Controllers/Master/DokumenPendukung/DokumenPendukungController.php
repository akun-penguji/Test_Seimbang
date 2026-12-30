<?php

namespace App\Http\Controllers\Master\DokumenPendukung;

use Exception;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use App\Models\Master\DokumenPendukung\DokumenPendukung;

class DokumenPendukungController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:master.dokumen-pendukung', ['only' => ['index', 'data']]);
        $this->middleware('permission:master.dokumen-pendukung.store', ['only' => ['store']]);
        $this->middleware('permission:master.dokumen-pendukung.update', ['only' => ['update']]);
        $this->middleware('permission:master.dokumen-pendukung.destroy', ['only' => ['destroy']]);
        $this->middleware('permission:master.dokumen-pendukung.detail', ['only' => ['detail']]);
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Dokumen Pendukung'         => null
        ]);

        return view('master.dokumen_pendukung.index', compact('breadcrumb'));
    }
    
    public function data(Request $request)
    {
        $tahun = session('tahun');
        $data = DokumenPendukung::select("*")->where('tahun', $tahun)->orderBy('id');

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row->id);
                })
                ->addColumn('is_aktif', function ($row) {
                    if ($row->is_aktif == 'aktif') {
                        return '<span class="text-success fw-bold font-monospace">AKTIF</span>';
                    } else {
                        return '<span class="text-danger fw-bold font-monospace">NON AKTIF</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $route_detail = route('master.dokumen-pendukung.detail', encrypt($row->id));
                    $route_update = route('master.dokumen-pendukung.update', encrypt($row->id));
                    $route_delete = route('master.dokumen-pendukung.destroy', encrypt($row->id));
                    $btn = '';

                    if (Auth::user()->can('master.dokumen-pendukung.update')) {
                        $btn .= '<a href="javascript:void(0)" class="btn btn-warning btn-sm" id="edit_dokumen" title="Ubah" data-toggle="tooltip" data-placement="top" data-url_1="' . $route_update . '" data-url_2="' . $route_detail . '"><i class="fa fa-edit"></i></a>';
                    }

                    if (Auth::user()->can('master.dokumen-pendukung.destroy')) {
                        $btn .= ' <a href="javascript:void(0)" class="btn btn-danger btn-sm" id="delete_dokumen" title="Hapus" data-toggle="tooltip" data-placement="top" data-url_1="' . $route_delete . '"><i class="fa fa-trash"></i></a> ';
                    }

                    return $btn;
                })
                ->rawColumns(['action', 'is_aktif'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dokumen'    => 'required'
        ]);

        DB::beginTransaction();
        try {
            $data = [
                "tahun"             => session('tahun'),
                "nama_dokumen"      => $request->nama_dokumen,
                "is_aktif"          => true,
                "created_at"        => now(),
                "created_by"        => Auth::user()->id       
            ];

            DokumenPendukung::create($data);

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
            'nama_dokumen'    => 'required',
            'status'          => 'required',
        ]);

        DB::beginTransaction();
        try {
            $dokumen = DokumenPendukung::findOrFail($id);

            $data = [
                "nama_dokumen"      => $request->nama_dokumen,
                "is_aktif"          => $request->status == 'aktif' ? true : false,
                "updated_at"        => now(),
                "updated_by"        => Auth::user()->id       
            ];

            $dokumen->update($data);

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
            $dokumen = DokumenPendukung::findOrFail($id);
            $dokumen->delete();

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
            $data = DokumenPendukung::select("id", "nama_dokumen", "is_aktif")->findOrFail($id);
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
}
