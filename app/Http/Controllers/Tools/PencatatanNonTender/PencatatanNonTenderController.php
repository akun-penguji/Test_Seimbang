<?php

namespace App\Http\Controllers\Tools\PencatatanNonTender;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class PencatatanNonTenderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:tools.integrasi.pencatatan-non-tender');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Inaproc Service Bus (Pencatatan Non Tender)'    => null
        ]);
        
        return view('tools.pencatatan_non_tender.index', compact('breadcrumb'));
    }

    public function getskpd(Request $request)
    {
        $search = $request->get('q');
        $data = $this->skpd();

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
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');
        $klpd = settings('idkldi');

        $data = DB::table('tarik.pencatatan_non_tender as pnt')
                ->select(
                    'pnt.tahun_anggaran',
                    'pnt.kode_satker',
                    'pnt.nama_satker',
                    'pnt.kd_pct',
                    'pnt.kd_rup',
                    'pnt.nama_paket',
                    'pnt.pagu',
                    'pnt.kategori_pengadaan',
                    'pnt.mtd_pemilihan',
                    'pnt.status_pct_ket',
                    'pnt.sumber_dana',
                    'p.kodepekerjaan'
                )
                ->leftJoin('transaksi.pekerjaan as p', function ($join) {
                    $join->on(DB::raw('pnt.kd_pct::text'), DB::raw('p.kode_pencatatan_non_tender::text'));
                    $join->on('pnt.tahun_anggaran', 'p.tahun');
                })
                ->where('pnt.tahun_anggaran', $tahun)
                ->where('pnt.kd_klpd', $klpd)
                ->whereIn('pnt.kode_satker', $this->aksesKegiatan('skpd'))
                ->when($request->filled('kodeskpd'), function ($q) use ($request) {
                    $q->where(function ($query) use ($request) {
                        $query->where('pnt.kode_satker', $request->kodeskpd);
                    });
                })
                ->when($request->filled('status_paket'), function ($q) use ($request) {
                    $q->where('pnt.status_pct_ket', $request->status_paket);
                })
                ->orderBy('pnt.kode_satker', 'asc')
                ->orderBy('pnt.kd_pct', 'desc');

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nama_satker', function ($item) {
                        return strtoupper($item->nama_satker);
                    })
                    ->addColumn('status_paket', function ($item) {
                        $status = $item->status_pct_ket;
                        $class = 'text-secondary';
    
                        switch (strtolower($status)) {
                            case 'paket sedang berjalan':
                                $class = 'text-info';
                                break;
                            case 'paket selesai':
                            case 'paket sudah selesai':
                                $class = 'text-success';
                                break;
                            case 'paket dibatalkan':
                                $class = 'text-danger';
                                break;
                        }
    
                        return '<span class="' . $class . ' fw-bold">' . e($status) . '</span>';
                    })
                    ->addColumn('kd_rup_str', function ($item) {
                        $kodeRupList = explode(';', $item->kd_rup);
    
                        $count = count($kodeRupList);
    
                        if ($count > 2) {
                            $first = $kodeRupList[0];
                            $second = $kodeRupList[1];
                            $remaining = $count - 2;
                            return "{$first}, {$second} dan {$remaining} lainnya";
                        } else {
                            return implode(', ', $kodeRupList);
                        }
                    })
                    ->removeColumn([])
                    ->rawColumns(['status_paket', 'kd_rup_str'])
                    ->make(true);
        }
    }

    public function detail(Request $request)
    {
        $tahun = Session::get('tahun');
        $klpd = settings('idkldi');
        $kd_paket = $request->kd_paket;

        $data = DB::table('tarik.pencatatan_non_tender as pnt')
                ->where('pnt.tahun_anggaran', $tahun)
                ->where('pnt.kd_klpd', $klpd)
                ->where('kd_pct', $kd_paket)
                ->first();
        
        if ($data) {
            $realisasi = json_decode($data->realisasi, true);
            $data_realisasi = [];
            
            if (is_array($realisasi)) {
                foreach($realisasi as $value) {
                    if ($value !== null) {
                        $data_realisasi[] = [
                            'no_realisasi'      => $value['no_realisasi'] ?? '',
                            'tgl_realisasi'     => isset($value['tgl_realisasi']) 
                                                    ? tgl_indo(date('Y-m-d', strtotime($value['tgl_realisasi']))) 
                                                    : '',
                            'jenis_realisasi'   => $value['jenis_realisasi'] ?? '',
                            'nilai_realisasi'   => $value['nilai_realisasi'] ?? 0,
                            'ket_realisasi'     => $value['ket_realisasi'] ?? '',
                            'npwp_penyedia'     => $value['npwp_penyedia'] ?? '',
                            'nama_penyedia'     => $value['nama_penyedia'] ?? '',
                        ];
                    }
                }
            }
            
            $data->realisasi = $data_realisasi;

            $data_rup = [];
            $kdrup = explode(';', $data->kd_rup);

            foreach($kdrup as $key => $value)
            {
                $sirup = DB::table("tarik.sirup")
                            ->select(
                                "id_rup as kd_rup", 
                                "nama_paket", 
                                "jumlah_pagu as pagu"
                            )
                            ->where('id_rup', $value)
                            ->first();
                
                if($sirup){
                    array_push($data_rup, $sirup);
                }
            }

            $data->sirup = $data_rup;
            $data->klpd = $data->nama_klpd;
            $data->tgl_buat_paket = tgl_indo(date('Y-m-d-h-i-s', strtotime($data->tgl_buat_paket)));;
            $data->tgl_selesai_paket = tgl_indo(date('Y-m-d-h-i-s', strtotime($data->tgl_selesai_paket)));;
            unset($data->kd_rup);
        }
        
        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }
}
