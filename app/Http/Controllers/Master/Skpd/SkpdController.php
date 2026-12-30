<?php

namespace App\Http\Controllers\Master\Skpd;

use Illuminate\Http\Request;
use App\Models\Master\Skpd\Skpd;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Master\Satker\Satker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SkpdController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:master.skpd', ['only' => ['index', 'data', 'satker', 'k_asisten']]);
        $this->middleware('permission:master.skpd.update', ['only' => ['update', 'toggleSp2dManual']]);
        $this->middleware('permission:master.skpd.detail', ['only' => ['detail']]);
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Master SKPD'         => null
        ]);

        return view('master.skpd.index', compact('breadcrumb'));
    }

    public function data(Request $request) 
    {
        $tahun = Session::get('tahun');

        $data = Skpd::select(
                    'skpd.tahun',
                    'skpd.kodeskpd',
                    'skpd.uraiskpd',
                    'skpd.singkat',
                    'skpd.kepala_nama',
                    'skpd.kepala_nip',
                    'skpd.kepala_jabatan',
                    'skpd.kepala_pangkat',
                    'skpd.k_asisten',
                    'skpd.sp2d_manual',
                    'ka.urai as k_asisten_urai',
                    'mdtsatker.kode_satker',
                    'mdtsatker.nama_satker'
                )
                ->leftJoin('master.mdtsatker', function($join){
                    $join->on('skpd.kodesatker', 'mdtsatker.kode_satker');
                    $join->on('skpd.tahun', 'mdtsatker.tahun');
                })
                ->leftJoin('master.k_asisten as ka', 'skpd.k_asisten', '=', 'ka.id')
                ->where('skpd.tahun', $tahun)
                ->whereIn('skpd.kodeskpd', $this->aksesKegiatan('skpd'))
                ->orderBy('skpd.kodeskpd', 'asc')
                ->get()
                ->map(function ($item) {
                    $item->kepala = [
                        'nama'      => $item->kepala_nama,
                        'nip'       => $item->kepala_nip,
                        'jabatan'   => $item->kepala_jabatan,
                        'pangkat'   => $item->kepala_pangkat,
                    ];

                    $item->satker_sirup = [
                        'kode_satker'   => $item->kode_satker,
                        'nama_satker'   => $item->nama_satker
                    ];

                    unset($item->kepala_nama, $item->kepala_nip, $item->kepala_jabatan, $item->kepala_pangkat, $item->kode_satker, $item->nama_satker);

                    return $item;
                });

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $route_update = route('master.skpd.update', encrypt($row->kodeskpd));
                    $btn = '';

                    if(Auth::user()->can('master.skpd.detail')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-primary btn-sm mt-1" id="detail_skpd" title="Detail" data-toggle="tooltip" data-placement="top"><i class="fa fa-search-plus"></i></a> ';
                    }

                    if(Auth::user()->can('master.skpd.update')){
                        $btn .= '<a href="javascript:void(0)" class="btn btn-soft-warning btn-sm mt-1" id="ubah_skpd" title="Ubah" data-toggle="tooltip" data-placement="top" data-url="'.$route_update.'"><i class="fa fa-edit"></i></a>';
                    }

                    return $btn;
                })
                ->addColumn('sp2d_manual_toggle', function($row){
                    $route_toggle = route('master.skpd.toggle-sp2d-manual', encrypt($row->kodeskpd));
                    $isChecked = $row->sp2d_manual ? 'checked' : '';
                    $disabled = !Auth::user()->hasRole('root') ? 'disabled' : '';
                    return '<div class="form-check form-switch form-switch-md d-flex justify-content-center" dir="ltr">
                                <input type="checkbox" class="form-check-input sp2d-manual-toggle" data-url="'.$route_toggle.'" '.$isChecked.' '.$disabled.'>
                            </div>';
                })
                ->rawColumns(['action', 'sp2d_manual_toggle'])
                ->make(true);
        }
    }

    public function update(Request $request, $kodeskpd) 
    {
        $tahun = Session::get('tahun');
        $kodeskpd = decrypt($kodeskpd);
        
        $request->validate([
            'satker'                => 'nullable',
            'k_asisten'             => 'nullable',
            'uraiskpd'              => 'required',
            'singkatskpd'           => 'nullable',
            'kepala_nama'           => 'nullable',
            'kepala_nip'            => 'nullable|digits:18',
            'kepala_pangkat'        => 'nullable',
            'kepala_jabatan'        => 'nullable',
            'sp2d_manual'           => 'nullable'
        ]);

        DB::beginTransaction();
		try {

            $data = [
                'uraiskpd'              => $request->uraiskpd,
                'singkat'               => $request->singkatskpd,
                'kepala_nama'           => $request->kepala_nama,
                'kepala_nip'            => $request->kepala_nip,
                'kepala_pangkat'        => $request->kepala_pangkat,
                'kepala_jabatan'        => $request->kepala_jabatan,
            ];

            if (Auth::user()->hasRole('root')) {
                $data['kodesatker'] = $request->satker;
                $data['k_asisten']  = $request->k_asisten;
                $data['sp2d_manual']= $request->has('sp2d_manual') ? true : false;
            }

            DB::table('master.skpd')->where('tahun', $tahun)->where('kodeskpd', $kodeskpd)->update($data);

			DB::commit();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil diubah'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal diubah'
            ]);
		}
    }

    public function toggleSp2dManual(Request $request, $kodeskpd)
    {
        if (!Auth::user()->hasRole('root')) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'Hanya akun root yang dapat mengubah status SP2D Manual'
            ]);
        }

        $tahun = Session::get('tahun');
        $kodeskpd = decrypt($kodeskpd);

        $request->validate([
            'sp2d_manual' => 'required|boolean'
        ]);

        DB::beginTransaction();
        try {
            DB::table('master.skpd')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $kodeskpd)
                ->update(['sp2d_manual' => $request->sp2d_manual]);

            DB::commit();
            return response()->json([
                'status'    => 'success',
                'message'   => 'Status SP2D Manual berhasil diubah'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'status'    => 'error',
                'message'   => 'Status SP2D Manual gagal diubah'
            ]);
        }
    }

    public function detail(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodeskpd = anti_injeksi($request->kodeskpd);

        $data = Skpd::select(
                    'skpd.tahun',
                    'skpd.kodeskpd',
                    'skpd.uraiskpd',
                    'skpd.singkat',
                    'skpd.kepala_nama',
                    'skpd.kepala_nip',
                    'skpd.kepala_jabatan',
                    'skpd.kepala_pangkat',
                    'skpd.k_asisten',
                    'skpd.sp2d_manual',
                    'ka.urai as k_asisten_urai',
                    'mdtsatker.kode_satker',
                    'mdtsatker.nama_satker'
                )
                ->leftJoin('master.mdtsatker', function($join){
                    $join->on('skpd.kodesatker', 'mdtsatker.kode_satker');
                    $join->on('skpd.tahun', 'mdtsatker.tahun');
                })
                ->leftJoin('master.k_asisten as ka', 'skpd.k_asisten', '=', 'ka.id')
                ->where('skpd.tahun', $tahun)
                ->where('skpd.kodeskpd', $kodeskpd)
                ->first();

        if ($data) {
            $data->kepala = [
                'nama' => $data->kepala_nama,
                'nip' => $data->kepala_nip,
                'jabatan' => $data->kepala_jabatan,
                'pangkat' => $data->kepala_pangkat,
            ];

            $data->satker_sirup = [
                'kode_satker'   => $data->kode_satker,
                'nama_satker'   => $data->nama_satker
            ];

            unset($data->kepala_nama, $data->kepala_nip, $data->kepala_jabatan, $data->kepala_pangkat, $data->kode_satker, $data->nama_satker);
        }

        return response()->json([
            'status'    => 'success',
            'message'   => 'Detail SKPD berhasil diambil',
            'data'      => $data,
        ]);
    }

    public function satker()
    {
        $tahun = Session::get('tahun');
        $data = Satker::where('tahun', $tahun)
                ->whereIn('kode_satker', $this->aksesKegiatan('skpd'))
                ->orderBy('kode_satker', 'asc')
                ->get();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data Satker berhasil diambil',
            'data'      => $data,
        ]);
    }

    public function k_asisten()
    {
        $data = DB::table('master.k_asisten')
                ->orderBy('id', 'asc')
                ->get();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data K Asisten berhasil diambil',
            'data'      => $data,
        ]);
    }
}
