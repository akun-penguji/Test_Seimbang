<?php

namespace App\Http\Controllers\Tools\Epurchasing;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class EpurchasingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:tools.integrasi.epurchasing');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Inaproc Service Bus (E-Purchasing)'    => null
        ]);

        return view('tools.epurchasing.index', compact('breadcrumb'));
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

        $data = DB::table('tarik.epurchasingv5 as e')
            ->select([
                'e.tahun_anggaran',
                'e.kd_klpd',
                DB::raw('es.kd_satker_str as kode_satker'),
                DB::raw("(es.kd_satker_str || ' - ' || es.nama_satker) as nama_satker"),
                'e.kd_paket',
                'e.no_paket',
                'e.nama_paket',
                'e.kd_rup',
                'e.nama_sumber_dana',
                DB::raw('SUM(e.total_harga) as total_harga'),
                DB::raw('COUNT(e.kd_produk) as total_produk'),
                DB::raw('SUM(e.kuantitas) as kuantitas'),
                DB::raw('SUM(e.ongkos_kirim) as ongkos_kirim'),
                DB::raw('MAX(p.kodepekerjaan) as kodepekerjaan')
            ])
            ->leftJoin('tarik.epurchasingv5_satker as es', 'es.kd_satker', '=', 'e.satker_id')
            ->leftJoin('transaksi.pekerjaan as p', function($join){
                $join->on(DB::raw('e.kd_rup::varchar'), DB::raw('p.kode_rup::varchar'));
                $join->on('e.tahun_anggaran', 'p.tahun');
            })
            ->where('e.tahun_anggaran', $tahun)
            ->whereIn('es.kd_satker_str', $this->aksesKegiatan('skpd'))
            ->when($request->filled('kodeskpd'), function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('e.kd_satker_str', $request->kodeskpd);
                });
            })
            ->groupBy(
                'e.tahun_anggaran',
                'es.kd_satker_str',
                'es.nama_satker',
                'e.kd_klpd',
                'e.no_paket',
                'e.nama_paket',
                'e.kd_paket',
                'e.kd_rup',
                'e.nama_sumber_dana'
            )
            ->orderby('es.kd_satker_str', 'asc')
            ->orderby('e.kd_paket', 'desc');

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->editColumn('nama_sumber_dana', function ($row) {
                        $values = explode(';', $row->nama_sumber_dana); // atau ambil dari array langsung jika itu array
                        $list = collect($values)->take(3)->implode(', ');
                        $total = count($values);

                        return $total > 3 ? "$list, dan " . ($total - 3) . " lainnya" : $list;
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
        
        $data = DB::table('tarik.epurchasingv5 as e')
                ->select([
                    'e.tahun_anggaran',
                    'e.kd_klpd',
                    DB::raw('es.kd_satker_str as kode_satker'),
                    DB::raw("(es.kd_satker_str || ' - ' || es.nama_satker) as nama_satker"),
                    'e.kd_paket',
                    'e.no_paket',
                    'e.nama_paket',
                    'e.kd_rup',
                    'e.nama_sumber_dana',
                    DB::raw("jsonb_build_object(
                        'kd_penyedia', ep.kd_penyedia,
                        'nama_penyedia', ep.nama_penyedia,
                        'npwp_penyedia', ep.npwp_penyedia,
                        'alamat_penyedia', ep.alamat_penyedia,
                        'npwp_16_penyedia', ep.npwp_16,
                        'email_penyedia', ep.email_penyedia,
                        'no_telp_penyedia', ep.no_telp_penyedia,
                        'penyedia_ukm', ep.penyedia_ukm
                    ) as data_penyedia"),
                    DB::raw("jsonb_build_object(
                        'kd_komoditas', ek.kd_komoditas,
                        'nama_komoditas', ek.nama_komoditas,
                        'jenis_katalog', ek.jenis_katalog,
                        'nama_instansi_katalog', ek.nama_instansi_katalog,
                        'kd_instansi_katalog', ek.kd_instansi_katalog
                    ) as data_komoditas"),
                    DB::raw("jsonb_build_object(
                        'kd_penyedia_distributor', ed.kd_penyedia_distributor,
                        'nama_distributor', ed.nama_distributor,
                        'alamat_distributor', ed.alamat_distributor,
                        'email_distributor', ed.email_distributor,
                        'no_telp_distributor', ed.no_telp_distributor,
                        'npwp_distributor', ed.npwp_distributor
                    ) as data_distributor"),
                    DB::raw("jsonb_agg(
                        jsonb_build_object(
                            'data_produk', jsonb_build_object(
                                'kd_produk', ep2.kd_produk,
                                'no_produk', ep2.no_produk,
                                'unit_pengukuran', ep2.unit_pengukuran,
                                'no_produk_penyedia', ep2.no_produk_penyedia,
                                'nama_produk', ep2.nama_produk
                            ),
                            'kuantitas', e.kuantitas,
                            'harga_satuan', e.harga_satuan,
                            'ongkos_kirim', e.ongkos_kirim,
                            'total_harga', e.total_harga
                        )
                    ) as detail_produk"),
                    DB::raw('SUM(e.total_harga) as total_harga'),
                    DB::raw('COUNT(e.kd_produk) as total_produk'),
                    DB::raw('SUM(e.kuantitas) as kuantitas'),
                    DB::raw('SUM(e.ongkos_kirim) as ongkos_kirim'),
                    'e.paket_status_str',
                    'e.tanggal_buat_paket'
                ])
                ->leftJoin('tarik.epurchasingv5_satker as es', 'es.kd_satker', '=', 'e.satker_id')
                ->leftJoin('tarik.epurchasingv5_penyedia as ep', 'ep.kd_penyedia', '=', 'e.kd_penyedia')
                ->leftJoin('tarik.epurchasingv5_komoditas as ek', 'ek.kd_komoditas', '=', 'e.kd_komoditas')
                ->leftJoin('tarik.epurchasingv5_distributor as ed', 'ed.kd_penyedia_distributor', '=', 'e.kd_penyedia_distributor')
                ->leftJoin('tarik.epurchasingv5_produk as ep2', 'ep2.kd_produk', '=', 'e.kd_produk')
                ->where('e.tahun_anggaran', $tahun)
                ->whereIn('e.kd_paket', $kd_paket)
                ->groupBy([
                    'e.tahun_anggaran', 'es.kd_satker_str', 'es.nama_satker', 'e.kd_klpd',
                    'e.no_paket', 'e.nama_paket', 'e.kd_paket', 'e.kd_rup', 'e.nama_sumber_dana',
                    'ep.kd_penyedia', 'ep.nama_penyedia', 'ep.npwp_penyedia', 'ep.alamat_penyedia',
                    'ep.npwp_16', 'ep.email_penyedia', 'ep.no_telp_penyedia', 'ep.penyedia_ukm',
                    'ek.kd_komoditas', 'ek.nama_komoditas', 'ek.jenis_katalog',
                    'ek.nama_instansi_katalog', 'ek.kd_instansi_katalog',
                    'ed.kd_penyedia_distributor', 'ed.nama_distributor', 'ed.alamat_distributor',
                    'ed.email_distributor', 'ed.no_telp_distributor', 'ed.npwp_distributor',
                    'e.paket_status_str', 'e.tanggal_buat_paket'
                ])
                ->orderBy('e.tahun_anggaran', 'asc')
                ->orderBy('es.kd_satker_str', 'asc')
                ->get();

        $data = $data->map(function ($row) {
            $values = explode(';', $row->nama_sumber_dana);
            $list = collect($values)->take(3)->implode(', ');
            $total = count($values);
            $row->nama_sumber_dana = $total > 3 ? "$list, dan " . ($total - 3) . " lainnya" : $list;

            return $row;
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }
}
