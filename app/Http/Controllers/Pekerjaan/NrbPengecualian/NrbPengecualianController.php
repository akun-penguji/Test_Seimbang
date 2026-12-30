<?php

namespace App\Http\Controllers\Pekerjaan\NrbPengecualian;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class NrbPengecualianController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'NRB Pengecualian'         => null
        ]);

        return view('pekerjaan.nrb_pengecualian.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');

        $data = DB::table('master.view_skpd_dikecualikan as vkd')
                ->leftJoin(DB::raw("public.status_pemaketan_kegiatan_0({$tahun}) as s"), function($join){
                    $join->on('vkd.kodeskpd', 's.kodeskpd');
                })
                ->select('vkd.*', 's.jumlahsubkegiatan')
                ->where('vkd.tahun', $tahun)
                ->whereIn('vkd.kodeskpd', $this->aksesKegiatan('skpd'));

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($query) use ($request) {
                        if ($search = $request->get('search')['value']) {
                            $query->where(function ($q) use ($search) {
                                $q->where('vkd.kodeskpd', 'ilike', "%{$search}%")
                                ->orWhere('vkd.singkat', 'ilike', "%{$search}%")
                                ->orWhere('vkd.tahun', 'ilike', "%{$search}%")
                                ->orWhere('vkd.total_dikecualikan', 'ilike', "%{$search}%")
                                ->orWhere('vkd.uraiskpd', 'ilike', "%{$search}%");
                            });
                        }
                    })
                    ->addColumn('action', function ($item) {
                        $kode = implode('|', [
                            $item->tahun,
                            $item->kodeskpd
                        ]);
                
                        $kode = encrypt($kode);
    
                        return "<button type='button' class='btn btn-googleplus btn-sm btn-rounded ms-1' id='kecualikan_trigger' data-url='".route('pekerjaan.nrb-pengecualian.kecualikan-subkegiatan', $kode)."' data-kode='{$kode}' data-toggle='tooltip' data-placement='top' title='Kecualikan Sub Kegiatan'>
                                    <i class='ti-pencil'></i>
                                </button>";
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
    }

    public function kecualikan_subkegiatan(Request $request, $kode)
    {
        try {
            // Decrypt and extract tahun and kodeskpd
            list($tahun, $kodeskpd) = explode('|', decrypt($kode));
    
            DB::beginTransaction();

            DB::table('master.kegiatan_dikecualikan')
                ->where(compact('tahun', 'kodeskpd'))
                ->delete();
    
            foreach ($request->subkegiatan_dikecualikan as $value) {
                list($kdskpd, $kodeprogram, $kodekegiatan, $kodesubkegiatan) = explode('|', $value);
                list($kodebidang, $kodeprogram) = explode('-', $kodeprogram);
    
                // Fetch the urai data
                $urai = DB::selectOne("
                    SELECT * 
                    FROM public.urai_kegiatan(:tahun, :kodeskpd, :kodebidang, :kodeprogram, :kodekegiatan, :kodesubkegiatan) lrp", 
                    [
                        'tahun'             => $tahun,
                        'kodeskpd'          => $kodeskpd,
                        'kodebidang'        => $kodebidang,
                        'kodeprogram'       => $kodeprogram,
                        'kodekegiatan'      => $kodekegiatan,
                        'kodesubkegiatan'   => $kodesubkegiatan
                    ]
                );
    
                // Prepare the data for insertion
                $data = [
                    'tahun'             => $tahun,
                    'kodeskpd'          => $kodeskpd,
                    'kodebidang'        => $kodebidang,
                    'kodeprogram'       => $kodeprogram,
                    'kodekegiatan'      => $kodekegiatan,
                    'kodesubkegiatan'   => $kodesubkegiatan,
                    'urai'              => $urai->lrp
                ];
    
                // Insert the new record
                DB::table('master.kegiatan_dikecualikan')->insert($data);
            }
    
            DB::commit();
    
            return response()->json([
                'status'        => 'success',
                'message'       => 'Data berhasil disimpan'
            ]);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'        => 'error',
                'message'       => 'Data gagal disimpan'
            ]);
        }
    }
    

    public function list_pengecualian(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodeskpd = $request->kodeskpd;

        $data = DB::table('master.view_tree_kegiatan_dikecualikan')
                ->select('*')
                ->where('tahun', $tahun)
                ->where('kodeskpd', $kodeskpd)
                ->get()
                ->map(function ($item) {
                    if (1 == $item->selected) {

                        $item->state = [
                            'selected' => true
                        ];
                    }

                    unset($item->selected);

                    return $item;
                });


        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data
        ]);
    }

}
