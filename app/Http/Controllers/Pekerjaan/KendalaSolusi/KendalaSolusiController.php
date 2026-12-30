<?php

namespace App\Http\Controllers\Pekerjaan\KendalaSolusi;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi\KendalaSolusi;

class KendalaSolusiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Kendala dan Solusi SKPD' => null
        ]);

        return view('pekerjaan.kendala_solusi.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');
        
        $data = KendalaSolusi::with('skpd')
            ->select('transaksi.kendala_solusi_skpd.*')
            ->where('transaksi.kendala_solusi_skpd.tahun', $tahun);

        if ($request->kodeskpd) {
            $data = $data->where('transaksi.kendala_solusi_skpd.kodeskpd', $request->kodeskpd);
        } else {
            // Jika role nya membatasi SKPD (seperti PPK/Admin SKPD), filter berdasarkan akses
            $akses_skpd = $this->aksesKegiatan('skpd');
            if (!empty($akses_skpd)) {
                $data = $data->whereIn('transaksi.kendala_solusi_skpd.kodeskpd', $akses_skpd);
            }
        }

        if ($request->ajax()) {
            return Datatables::of($data->get())
                ->addIndexColumn()
                ->addColumn('uraiskpd', function ($item) {
                    return $item->skpd ? $item->kodeskpd . ' - ' . $item->skpd->uraiskpd : $item->kodeskpd;
                })
                ->addColumn('action', function ($item) {
                    return '<button type="button" class="btn btn-sm btn-primary edit_trigger me-1 mb-1" data-id="'.encrypt($item->id).'"><i class="fas fa-edit"></i> Edit</button>
                            <button type="button" class="btn btn-sm btn-danger delete_trigger mb-1" data-id="'.encrypt($item->id).'"><i class="fas fa-trash"></i> Hapus</button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'kodeskpd' => 'required',
            'tanggal_kendala' => 'required|date',
            'kendala' => 'required',
            'tanggal_solusi' => 'nullable|date',
        ]);

        try {
            DB::beginTransaction();

            KendalaSolusi::create([
                'tahun' => Session::get('tahun'),
                'kodeskpd' => $request->kodeskpd,
                'tanggal_kendala' => date('Y-m-d', strtotime(str_replace('/', '-', $request->tanggal_kendala))),
                'kendala' => $request->kendala,
                'tanggal_solusi' => $request->tanggal_solusi ? date('Y-m-d', strtotime(str_replace('/', '-', $request->tanggal_solusi))) : null,
                'solusi' => $request->solusi,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ]);
        }
    }

    public function edit(Request $request, $id)
    {
        try {
            $id_decrypted = decrypt($id);
            $data = KendalaSolusi::with('skpd')->find($id_decrypted);

            if (!$data) {
                return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id' => encrypt($data->id),
                    'kodeskpd' => $data->kodeskpd,
                    'uraiskpd' => $data->skpd ? $data->kodeskpd . ' - ' . $data->skpd->uraiskpd : $data->kodeskpd,
                    'tanggal_kendala' => $data->tanggal_kendala,
                    'kendala' => $data->kendala,
                    'tanggal_solusi' => $data->tanggal_solusi,
                    'solusi' => $data->solusi
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kodeskpd' => 'required',
            'tanggal_kendala' => 'required|date',
            'kendala' => 'required',
            'tanggal_solusi' => 'nullable|date',
        ]);

        try {
            DB::beginTransaction();

            $id_decrypted = decrypt($id);
            $data = KendalaSolusi::find($id_decrypted);
            
            if (!$data) {
                return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
            }

            $data->update([
                'kodeskpd' => $request->kodeskpd,
                'tanggal_kendala' => date('Y-m-d', strtotime(str_replace('/', '-', $request->tanggal_kendala))),
                'kendala' => $request->kendala,
                'tanggal_solusi' => $request->tanggal_solusi ? date('Y-m-d', strtotime(str_replace('/', '-', $request->tanggal_solusi))) : null,
                'solusi' => $request->solusi,
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diubah'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengubah data: ' . $e->getMessage()
            ]);
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $id_decrypted = decrypt($id);
            $data = KendalaSolusi::find($id_decrypted);
            
            if (!$data) {
                return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
            }

            $data->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ]);
        }
    }

    public function getskpd(Request $request)
    {
        $search = $request->get('q');
        
        $tahun = Session::get('tahun');
        $data = DB::table('master.skpd')
                ->where('tahun', $tahun)
                ->whereIn('kodeskpd', $this->aksesKegiatan('skpd'))
                ->orderBy('kodeskpd', 'asc')
                ->get();

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraiskpd, $search) !== false || 
                       stripos($item->kodeskpd, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'kodeskpd'          => $item->kodeskpd,
                'uraiskpd'          => $item->uraiskpd,
                'singkat'           => $item->singkat
            ];
        })->values();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }
}
