<?php

namespace App\Http\Controllers\Tools\Epurchasingv6;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class Epurchasingv6Controller extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:tools.integrasi.epurchasingv6');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Inaproc Service Bus (E-Purchasing v6)'    => null
        ]);

        return view('tools.epurchasingv6.index', compact('breadcrumb'));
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

        $data = DB::table('tarik.epurchasingv6 as e')
            ->select([
                'e.kd_paket',
                'e.tahun_anggaran',
                'e.kd_klpd',
                'e.kd_satker_str',
                DB::raw('COALESCE(s.kode_satker, e.kd_satker_str) as kode_satker'),
                DB::raw('COALESCE(s.nama_satker, e.nama_satker) as nama_satker'),
                'e.kd_rup',
                'e.kd_rup_baru',
                's.id_rup',
                'p.kodepekerjaan',
                'e.rup_nama_pkt',
                'e.sumber_dana',
                'e.mak',
                'e.kd_penyedia_ppn',
                'e.jml_jenis_produk',
                'e.jml_produk',
                'e.ongkir',
                'e.total_harga',
                'e.tgl_order',
                'e.status_pkt',
                'e.status_pengiriman',
            ])
            ->leftJoin('tarik.sirup as s', function($join){
                $join->on(DB::raw('s.id_rup::varchar'), DB::raw('e.kd_rup::varchar'));
                $join->on('s.tahun_anggaran', 'e.tahun_anggaran');
            })
            ->leftJoin('transaksi.pekerjaan as p', function($join){
                $join->on('s.id_rup', 'p.kode_rup');
                $join->on('s.tahun_anggaran', 'p.tahun');
            })
            ->where('e.tahun_anggaran', $tahun)
            ->whereIn('e.kd_satker_str', $this->aksesKegiatan('skpd'))
            ->when($request->filled('kodeskpd'), function ($q) use ($request) {
                $q->where('e.kd_satker_str', $request->kodeskpd);
            })
            ->when($request->filled('status_paket'), function ($q) use ($request) {
                $q->where('e.status_pkt', $request->status_paket);
            })
            ->when($request->filled('status_pengiriman'), function ($q) use ($request) {
                $q->where('e.status_pengiriman', $request->status_pengiriman);
            })
            ->orderby('e.kd_satker_str', 'asc')
            ->orderby('e.tgl_order', 'desc');

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->editColumn('sumber_dana', function ($row) {
                        $values = explode(';', $row->sumber_dana); // atau ambil dari array langsung jika itu array
                        $list = collect($values)->take(3)->implode(', ');
                        $total = count($values);

                        return $total > 3 ? "$list, dan " . ($total - 3) . " lainnya" : $list;
                    })
                    ->editColumn('tgl_order', function ($row) {
                        if (empty($row->tgl_order)) return '-';
                        $ts = strtotime($row->tgl_order);
                        if ($ts === false || $ts <= 0) return '-';
                        $formatted = date('Y-m-d', $ts);
                        if ($formatted === '1970-01-01') return '-';
                        return tgl_indo($formatted);
                    })
                    ->removeColumn([])
                    ->rawColumns([])
                    ->make(true);
        }

    }

    public function detail(Request $request)
    {
        $tahun = Session::get('tahun');
        $kd_paket = explode(';', anti_injeksi($request->kd_paket));
        
                $data = DB::table('tarik.epurchasingv6 as e')
            ->select([
                'e.kd_paket',
                'e.tahun_anggaran',
                'e.kd_klpd',
                'e.kd_satker_str',
                DB::raw('COALESCE(s.kode_satker, e.kd_satker_str) as kode_satker'),
                DB::raw('COALESCE(s.nama_satker, e.nama_satker) as nama_satker'),
                'e.kd_rup',
                'e.kd_rup_baru',
                'p.kodepekerjaan',
                'e.rup_nama_pkt',
                'e.sumber_dana',
                'e.mak',
                'e.kd_penyedia_ppn',
                'e.jml_jenis_produk',
                'e.jml_produk',
                'e.ongkir',
                'e.total_harga',
                'e.tgl_order',
                'e.status_pkt',
                'e.status_pengiriman',
            ])
            ->leftJoin('tarik.sirup as s', function($join){
                $join->on(DB::raw('s.id_rup::varchar'), DB::raw('e.kd_rup::varchar'));
                $join->on('s.tahun_anggaran', 'e.tahun_anggaran');
            })
            ->leftJoin('transaksi.pekerjaan as p', function($join){
                $join->on('s.id_rup', 'p.kode_rup');
                $join->on('s.tahun_anggaran', 'p.tahun');
            })
            ->where('e.tahun_anggaran', $tahun)
            ->whereIn('e.kd_paket', $kd_paket)
            ->get();

        $data = $data->map(function ($row) {
            $values = explode(';', $row->sumber_dana);
            $list = collect($values)->take(3)->implode(', ');
            $total = count($values);
            $row->sumber_dana = $total > 3 ? "$list, dan " . ($total - 3) . " lainnya" : $list;
            
            $tgl = $row->tgl_order;
            if (empty($tgl)) {
                $row->tgl_order = '-';
            } else {
                $ts = strtotime($tgl);
                if ($ts === false || $ts <= 0 || date('Y-m-d', $ts) === '1970-01-01') {
                    $row->tgl_order = '-';
                } else {
                    $row->tgl_order = tgl_indo(date('Y-m-d', $ts));
                }
            }
            return $row;
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }
}
