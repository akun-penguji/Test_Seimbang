<?php

namespace App\Http\Controllers\Tools\Spse;

use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class SpseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:tools.integrasi.spse');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Inaproc Service Bus (SPSE)'    => null
        ]);

        return view('tools.spse.index', compact('breadcrumb'));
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

        // Ambil hanya kolom yang diperlukan
        $data = DB::table('tarik.spse')
            ->select(
                'spse.tipe',
                'spse.tahun_anggaran',
                'spse.kd_spse',
                'spse.kd_rup',
                DB::raw('coalesce(satker.kodeskpd, spse.kd_satker) as kd_satker'),
                DB::raw('coalesce(satker.uraiskpd, spse.nama_satker) as urai_satker'),
                'spse.nama_paket',
                'spse.pagu',
                'spse.hps',
                'spse.jenis_pengadaan',
                'spse.mtd_pemilihan',
                'spse.mtd_evaluasi',
                'spse.mtd_kualifikasi',
                'spse.nilai_kontrak',
                'p.kodepekerjaan',
                'spse.status_paket'
            )
            ->leftJoin('master.skpd as satker', function ($join) {
                $join->on('spse.kd_satker', 'satker.kodeskpd');
                $join->on('spse.tahun_anggaran', 'satker.tahun');
            })
            ->leftJoin('transaksi.pekerjaan as p', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), DB::raw('p.kode_spse::text'));
                $join->on('spse.tahun_anggaran', 'p.tahun');
            })
            ->where('spse.tahun_anggaran', $tahun)
            ->where('kd_klpd', settings('idkldi'))
            ->whereIn(DB::raw('coalesce(satker.kodeskpd, spse.kd_satker)'), $this->aksesKegiatan('skpd'))
            ->when($request->filled('kodeskpd'), function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('satker.kodeskpd', $request->kodeskpd)
                          ->orWhere('spse.kd_satker', $request->kodeskpd);
                });
            })
            ->when($request->filled('status_paket'), function ($q) use ($request) {
                $q->where('spse.status_paket', 'ilike', '%' . $request->status_paket . '%');
            })
            ->orderBy(DB::raw('coalesce(satker.kodeskpd, spse.kd_satker)'), 'asc')
            ->orderBy('spse.tipe', 'asc')
            ->orderBy('spse.kd_spse', 'desc');

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->get('search')['value']) {
                        $query->where(function ($q) use ($search) {

                            $q->where('spse.tipe', 'ilike', "%{$search}%")
                                ->orWhere('spse.tahun_anggaran', 'ilike', "%{$search}%")
                                ->orWhere('spse.kd_spse', 'ilike', "%{$search}%")
                                ->orWhere('spse.kd_rup', 'ilike', "%{$search}%")
                                ->orWhere('spse.nama_paket', 'ilike', "%{$search}%")
                                ->orWhere('spse.pagu', 'ilike', "%{$search}%")
                                ->orWhere('spse.hps', 'ilike', "%{$search}%")
                                ->orWhere('spse.jenis_pengadaan', 'ilike', "%{$search}%")
                                ->orWhere('spse.mtd_pemilihan', 'ilike', "%{$search}%")
                                ->orWhere('spse.mtd_evaluasi', 'ilike', "%{$search}%")
                                ->orWhere('spse.mtd_kualifikasi', 'ilike', "%{$search}%")
                                ->orWhere('spse.nilai_kontrak', 'ilike', "%{$search}%")
                                ->orWhere('p.kodepekerjaan', 'ilike', "%{$search}%")
                                ->orWhere('spse.status_paket', 'ilike', "%{$search}%");
                        });
                    }
                })
                ->addColumn('jenis_lelang_str', function ($item) {
                    return str_replace("_", " ", strtoupper($item->tipe));
                })
                ->addColumn('urai_satker', function ($item) {
                    return strtoupper($item->urai_satker);
                })
                ->addColumn('status_paket', function ($item) {
                    $status = $item->status_paket;
                    $class = 'text-secondary';

                    switch (strtolower($status)) {
                        case 'berlangsung':
                            $class = 'text-info';
                            break;
                        case 'selesai':
                            $class = 'text-success';
                            break;
                        case 'gagal':
                        case 'batal':
                        case 'gagal/batal':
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
                ->rawColumns(['status_paket'])
                ->make(true);
        }
    }

    public function detailSpse(Request $request)
    {
        $tahun = Session::get('tahun');
        $kode_spse = anti_injeksi($request->kode_spse);
        $tipe = anti_injeksi($request->tipe);

        $data = DB::table('tarik.spse')
            ->select([
                'spse.tipe',
                'spse.tahun_anggaran',
                'spse.kd_klpd',
                'spse.kd_satker',
                'satker.uraiskpd as urai_satker',
                'spse.kd_spse',
                'spse.kd_rup',
                'spse.nama_paket',
                DB::raw('COALESCE(spse.pagu, 0) as pagu'),
                DB::raw('COALESCE(spse.hps, 0) as hps'),
                DB::raw('COALESCE(spse.nilai_penawaran, 0) as nilai_penawaran'),
                DB::raw('COALESCE(spse.nilai_terkoreksi, 0) as nilai_terkoreksi'),
                DB::raw('COALESCE(spse.nilai_negosiasi, 0) as nilai_negosiasi'),
                DB::raw('COALESCE(spse.nilai_kontrak, 0) as nilai_kontrak'),
                DB::raw('COALESCE(spse.nilai_pdn_kontrak, 0) as nilai_pdn_kontrak'),
                DB::raw('COALESCE(spse.nilai_umk_kontrak, 0) as nilai_umk_kontrak'),
                'spse.sumber_dana',
                'spse.kualifikasi_paket',
                'spse.jenis_pengadaan',
                'spse.mtd_pemilihan',
                'spse.mtd_evaluasi',
                'spse.mtd_kualifikasi',
                'spse.kontrak_pembayaran',
                'spse.status_paket',
                'spse.tgl_buat_paket',
                'spse.nip_nama_ppk',
                'spse.nip_ppk',
                'spse.nama_ppk',
                'spse.nip_nama_pp',
                'spse.lokasi_pekerjaan',
                'spse.npwp_penyedia',
                'spse.nama_penyedia',
                'ses2.alamat_penyedia',
                'sek.bentuk_usaha_penyedia',
                'sek.tipe_penyedia',
                'sek.wakil_sah_penyedia',
                'sek.jabatan_wakil_penyedia',
                'sek.jenis_kontrak',
                'sek.nama_rek_bank',
                'sek.no_rek_bank',
                'sek.nama_pemilik_rek_bank',
                'ses.no_sppbj',
                'ses.tgl_sppbj',
                'ses.kota_sppbj',
                'sek.no_kontrak',
                'sek.tgl_kontrak',
                'sek.kota_kontrak',
                'sek.tgl_kontrak_awal',
                'sek.tgl_kontrak_akhir',
                DB::raw('COALESCE(sek.nilai_pdn_kontrak, 0) as nilai_pdn_ekontrak'),
                DB::raw('COALESCE(sek.nilai_umk_kontrak, 0) as nilai_umk_ekontrak'),
                'sek.jenis_kontrak',
                'ses2.no_spmk_spp',
                'ses2.tgl_spmk_spp',
                'ses2.kota_spmk_spp',
                'ses2.tgl_mulai_pekerjaan',
                'ses2.tgl_selesai_pekerjaan',
                'ses2.waktu_penyelesaian',
                'seb.no_bast',
                'seb.tgl_bast',
                'seb.no_bap',
                'seb.tgl_bap',
                'seb.besar_pembayaran',
                'seb.progres_pekerjaan',
                'seb.cara_pembayaran_kontrak',
                'seb.status_kontrak',
                'seb.tgl_penetapan_status_kontrak',
                'seb.alasan_penetapan_status_kontrak'
            ])
            ->leftJoin('master.skpd as satker', function ($join) {
                $join->on('spse.kd_satker', '=', 'satker.kodeskpd');
                $join->on('satker.tahun', '=', 'spse.tahun_anggaran');
            })
            ->leftJoin('tarik.spse_ekontrak_sppbj as ses', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), '=', DB::raw('ses.kd_spse::text'));
                $join->on('ses.tahun_anggaran', '=', 'spse.tahun_anggaran');
            })
            ->leftJoin('tarik.spse_ekontrak_kontrak as sek', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), '=', DB::raw('sek.kd_spse::text'));
                $join->on('sek.tahun_anggaran', '=', 'spse.tahun_anggaran');
            })
            ->leftJoin('tarik.spse_ekontrak_spmkspp as ses2', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), '=', DB::raw('ses2.kd_spse::text'));
                $join->on('ses2.tahun_anggaran', '=', 'spse.tahun_anggaran');
            })
            ->leftJoin('tarik.spse_ekontrak_bapbast as seb', function ($join) {
                $join->on(DB::raw('spse.kd_spse::text'), '=', DB::raw('seb.kd_spse::text'));
                $join->on('seb.tahun_anggaran', '=', 'spse.tahun_anggaran');
            })
            ->where('spse.tahun_anggaran', $tahun)
            ->where('spse.tipe', $tipe)
            ->where('spse.kd_spse', $kode_spse)
            ->first();

        if ($data) {
            $data = (array) $data;

            $tanggalFields = [
                'tgl_buat_paket',
                'tgl_sppbj',
                'tgl_kontrak',
                'tgl_kontrak_awal',
                'tgl_kontrak_akhir',
                'tgl_spmk_spp',
                'tgl_mulai_pekerjaan',
                'tgl_selesai_pekerjaan',
                'tgl_bast',
                'tgl_bap',
            ];

            foreach ($tanggalFields as $field) {
                $data[$field] = $data[$field]
                    ? tgl_indo(date('Y-m-d', strtotime($data[$field])))
                    : null;
            }

            $uangFields = [
                'pagu',
                'hps',
                'nilai_kontrak',
                'nilai_negosiasi',
                'nilai_pdn_kontrak',
                'nilai_penawaran',
                'nilai_terkoreksi',
                'nilai_umk_kontrak',
                'nilai_pdn_ekontrak',
                'nilai_umk_ekontrak',
                'besar_pembayaran',
            ];

            foreach ($uangFields as $field) {
                $data[$field] = moneyFormat((float) $data[$field]);
            }
        }

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }
}
