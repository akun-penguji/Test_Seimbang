<?php

namespace App\Http\Controllers\Pekerjaan\DaftarSirup;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Jobs\PaketSirup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use App\Models\Pekerjaan\PaketPekerjaan\PaketPekerjaan;
use App\Models\User;

class DaftarSirupController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:pekerjaan.sirup', ['only' => ['index', 'data', 'getskpd', 'getprogram', 'getkegiatan', 'getsubkegiatan']]);
        $this->middleware('permission:pekerjaan.sirup.pilih-paket', ['only' => ['pilihPaket', 'selectPaketExec']]);
        $this->middleware('permission:pekerjaan.sirup.insert-to-simpok', ['only' => ['insertToSimpok']]);
        $this->middleware('permission:pekerjaan.sirup.pilih-sub-pd', ['only' => ['pilih_sub_pd']]);
        $this->middleware('permission:pekerjaan.sirup.unlink', ['only' => ['unlink']]);
        $this->middleware('permission:pekerjaan.sirup.hapus', ['only' => ['hapus']]);
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Daftar Paket Sirup'         => null
        ]);

        return view('pekerjaan.daftar_sirup.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodeskpd = $request->kodeskpd; 

        $where = collect([
            'kodebidang'      => $request->kodeprogram ? Str::substr($request->kodeprogram, 0, 4) : null,
            'kodeprogram'     => $request->kodeprogram,
            'kodekegiatan'    => $request->kodekegiatan,
            'kodesubkegiatan' => $request->kodesubkegiatan,
        ])->filter()->all();

        $data = collect(
            DB::select("SELECT * FROM tarik.status_paket_sirup(:tahun, :kodeskpd)", 
                [
                    'tahun'     => $tahun,
                    'kodeskpd'  => $kodeskpd
                ]
            )
        )
        ->whereIn('kodeskpd', $this->aksesKegiatan('skpd'))
        ->filter(function ($item) use ($where) {
            foreach ($where as $key => $value) {
                if ($item->$key != $value) {
                    return false;
                }
            }
            return true;
        })
        ->map(function ($item) {
            $item->uraiskpd_str = "{$item->kodeskpd}. {$item->uraiskpd}";
            $item->uraibidang_str = "{$item->kodebidang}. {$item->uraibidang}";
            $item->uraiprogram_str = "{$item->kodeprogram}. {$item->uraiprogram}";
            $item->uraikegiatan_str = "{$item->kodekegiatan}. {$item->uraikegiatan}";
            $item->uraisubkegiatan_str = "{$item->kodesubkegiatan}. {$item->uraisubkegiatan}";
            
            $status_messages = [
                1 => "Data sirup dan seimbang telah terhubung.",
                2 => "Data sirup belum terhubung ke seimbang.",
                3 => "Data sirup dan seimbang telah terhubung.",
                4 => "Terdapat perbedaan pagu sirup dan seimbang.",
                5 => "Data seimbang (input manual) belum terhubung dengan sirup. Silahkan pilih paket sirup pada formulir yang tersedia untuk menghubungkan paket!",
                6 => "Kode MAK sirup tidak valid dan sub kegiatan belum tervalidasi dengan perangkat daerah. Silahkan pilih perangkat daerah yang dituju!",
                7 => "Kode MAK sirup tidak valid. Data referensi tidak ditemukan di aplikasi seimbang."
            ];

            $icon = '<i class="fas fa-info-circle text-info"></i>';
            $msg = isset($status_messages[$item->status_data]) ? $status_messages[$item->status_data] : "Status tidak diketahui.";
            $item->keterangan = "<span class='fst-italic'>{$icon} {$msg}</span>";

            return $item;
        })
        ->sortBy([
            ['kodeskpd', 'asc'],
            ['kodebidang', 'asc'],
            ['kodeprogram', 'asc'],
            ['kodekegiatan', 'asc'],
            ['kodesubkegiatan', 'asc']
        ]);        

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->filter(function ($instance) use ($request) {
                        if ($request->filled('search.value')) {
                            $searchValue = strtolower(trim($request->input('search.value')));
                            $searchTerms = array_filter(explode(' ', $searchValue));

                            $instance->collection = $instance->collection->filter(function ($row) use ($searchTerms) {
                                $searchString = strtolower(json_encode($row, JSON_UNESCAPED_UNICODE));
                                foreach ($searchTerms as $term) {
                                    if (!\Illuminate\Support\Str::contains($searchString, $term)) {
                                        return false;
                                    }
                                }
                                return true;
                            });
                        }
                    })
                    ->addColumn('action', function ($item) {
                        if($item->uraisubkegiatan != null){
                            if($item->status_data == 1 || $item->status_data == 3){
                                if(auth()->user()->can('pekerjaan.sirup.unlink')){
                                    return "
                                        <button type='button' class='btn btn-dribbble btn-sm btn-rounded ms-1' id='unlink' data-toggle='tooltip' data-placement='top' title='Lepaskan Paket'><i class='fas fa-unlink'></i></button>
                                    ";
                                }
                            }else{
                                if($item->status_data == 2){
                                    if(auth()->user()->can('pekerjaan.sirup.insert-to-simpok')){
                                        return "'
                                            <button type='button' class='btn btn-success btn-sm btn-rounded ms-1' id='tambahkan' data-toggle='tooltip' data-placement='top' title='Tambakan Ke Paket seimbang'><i class='fa fa-plus'></i></button>
                                        ";
                                    }
                                }else if($item->status_data == 4){
                                    if(auth()->user()->can('pekerjaan.sirup.insert-to-simpok')){
                                        return "
                                            <button type='button' class='btn btn-googleplus btn-sm btn-rounded ms-1' id='seleraskan' data-toggle='tooltip' data-placement='top' title='Selaraskan Pagu'><i class='ti-pencil'></i></button>
                                        ";
                                    }
                                }else{
                                    $route_hapus = route('pekerjaan.sirup.hapus', encrypt($item->kodepekerjaan));
                                    $result = "";

                                    if(auth()->user()->can('pekerjaan.sirup.unlink')){
                                        $result .= "<button type='button' class='btn btn-skype btn-sm btn-rounded ms-1' id='tautkan' data-toggle='tooltip' data-placement='top' title='Tautkan'><i class='fas fa-link'></i></button>";
                                    }
                                    
                                    if(auth()->user()->can('pekerjaan.sirup.unlink')){
                                        $result .= "<button type='button' class='btn btn-youtube btn-sm btn-rounded ms-1' id='hapus' data-url='{$route_hapus}' data-toggle='tooltip' data-placement='top' title='Hapus'><i class='fa fa-trash'></i></button>";
                                    }

                                    return $result;
                                }
                            }
                        }else{
                            if($item->status_data == 6){
                                if(auth()->user()->can('pekerjaan.sirup.pilih-sub-pd')){
                                    return "
                                        <button type='button' class='btn btn-secondary btn-sm btn-rounded ms-1' id='tautkan_pd' data-toggle='tooltip' data-placement='top' title='Tautkan ke Perangkat Daerah Terkait'><i class='fas fa-external-link-alt'></i></button>
                                    ";
                                }
                            }
                        }
                    })
                    ->rawColumns(['keterangan', 'action'])
                    ->make(true);
        }
    }

    public function insertToSimpok(Request $request)
    {
        $request->validate([
            'kode_rup' => 'required|string'
        ]);

        $tahun = Session::get('tahun');
        $kodeRup = $request->input('kode_rup');
        $kodeSkpd = $request->input('kodeskpd');

        DB::beginTransaction();
        try {
            $queryParams = ['tahun' => $tahun, 'kode_rup' => $kodeRup];

            if ($kodeSkpd) {
                $queryParams['kodeskpd'] = $kodeSkpd;
                $sql = "SELECT * FROM tarik.sirup_to_edalevbang(:tahun, :kode_rup, :kodeskpd)";
            } else {
                $sql = "SELECT * FROM tarik.sirup_to_edalevbang(:tahun, :kode_rup)";
            }
            
            $result = DB::select($sql, $queryParams);
            
            $paket = PaketPekerjaan::where('tahun', $tahun)->where('kodepekerjaan', $result[0]->sirup_to_edalevbang)->first();
            DB::table('transaksi.pekerjaan')
                ->where('tahun', $tahun)
                ->where('kodepekerjaan', $paket->kodepekerjaan)
                ->update([
                    'created_at'        => now(),
                    'created_by'        => Auth::user()->id
                ]);

            if (Auth::user()->hasRole('ppk')) {
                DB::table('transaksi.pekerjaan')
                    ->where('tahun', $tahun)
                    ->where('kodepekerjaan', $paket->kodepekerjaan)
                    ->update([
                        'kodeppk' => Auth::id()
                    ]);
            }

            if (Auth::user()->hasRole('root') || Auth::user()->hasRole('admin')) {
                $sirup = DB::table('tarik.sirup as s')
                        ->select(
                            's.nip_ppk',
                            's.ppk',
                            's.username',
                            's.kode_satker'
                        )
                        ->where('tahun_anggaran', $tahun)
                        ->where('id_rup', $kodeRup)
                        ->first();

                if($sirup){
                    $user = User::select(
                        'users.id',
                        'users.username',
                        'users.nama'
                    )
                    ->join('public.model_has_roles as mhr', 'users.id', 'mhr.model_id')
                    ->join('public.userskpd as u2', 'users.id', 'u2.iduser')
                    ->where('users.nip', $sirup->nip_ppk)
                    ->where('mhr.role_id', 4)
                    ->where('u2.kodeskpd', $sirup->kode_satker)
                    ->first();

                    if ($user) {
                        DB::table('transaksi.pekerjaan')
                            ->where('tahun', $tahun)
                            ->where('kodepekerjaan', $paket->kodepekerjaan)
                            ->update([
                                'kodeppk' => $user->id
                            ]);
                    } else {
                        // Buat user baru jika belum ada
                        // $username = !empty($sirup->username) ? $sirup->username : $sirup->nip_ppk;
                        // $newUserId = DB::table('public.users')->insertGetId([
                        //     'username'   => $username,
                        //     'nama'       => $sirup->ppk ?? 'PPK Baru',
                        //     'password'   => bcrypt($sirup->nip_ppk),
                        //     'pns'        => true,
                        //     'nip'        => $sirup->nip_ppk,
                        //     'status'     => 'aktif',
                        //     'created_at' => now(),
                        //     'created_by' => Auth::id(),
                        // ]);

                        // Tambahkan role (contoh: role_id = 4 untuk PPK)
                        // DB::table('model_has_roles')->insert([
                        //     'role_id'    => 4,
                        //     'model_type' => 'App\Models\User',
                        //     'model_id'   => $newUserId,
                        // ]);

                        // Tambahkan ke userskpd
                        // DB::table('userskpd')->updateOrInsert([
                        //     'iduser'   => $newUserId,
                        //     'tahun'    => $tahun,
                        //     'kodeskpd' => $sirup->kode_satker,
                        // ]);

                        // Update pekerjaan dengan user baru
                        // DB::table('transaksi.pekerjaan')
                        //     ->where('tahun', $tahun)
                        //     ->where('kodepekerjaan', $paket->kodepekerjaan)
                        //     ->update([
                        //         'kodeppk' => $newUserId
                        //     ]);
                    }

                }
            }

            $kode = implode('|', [
                $paket->tahun,
                $paket->kodeskpd,
                $paket->kodebidang,
                $paket->kodeprogram,
                $paket->kodekegiatan,
                $paket->kodesubkegiatan,
                $paket->kodepekerjaan,
            ]);

            $kode = encrypt($kode);

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Data Berhasil Ditambahkann',
                'url_detail'    =>  route('pekerjaan.paket.detail', $kode),
                'url_update'    =>  route('pekerjaan.paket.update', $kode)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data Gagal Disimpan'
            ], 500);
        }
    }

    public function unlink(Request $request)
    {
        $request->validate([
            'kodeskpd'                => 'required',
            'kodepekerjaan'           => 'required'
        ]);

        DB::beginTransaction();
		try {
            $tahun = Session::get('tahun');
            $kodeskpd = $request->kodeskpd;
            $kodepekerjaan = $request->kodepekerjaan;

            DB::table('transaksi.pekerjaan')
            ->where('tahun', $tahun)
            ->where('kodeskpd', $kodeskpd)
            ->where('kodepekerjaan', $kodepekerjaan)
            ->update(['kode_rup' => null]);

			DB::commit();
            Artisan::call('cache:clear');
            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil dilepas'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal dilepas'
            ]);
		}
    }

    public function pilihPaket(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodepekerjaan = $request->kodepekerjaan;

        $data = collect(
            DB::select("SELECT * from public.pindah_paket_sirup_list(:tahun, :kodepekerjaan);", 
                [
                    'tahun'             => $tahun,
                    'kodepekerjaan'     => $kodepekerjaan
                ]
            )
        );

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('uraiskpd_str', fn($item) => "{$item->kodeskpd}. {$item->uraiskpd}")
                    ->addColumn('uraisubkegiatan_str', fn($item) => "{$item->kodesubkegiatan}. {$item->uraisubkegiatan}")
                    ->addColumn('kodepekerjaan', function($item) use (&$kodepekerjaan){
                        return (int)$kodepekerjaan;
                    })
                    ->addColumn('action', function ($item) {
                        return "
                            <button type='button' class='btn btn-success btn-sm btn-rounded ms-1' id='select_paket' data-toggle='tooltip' data-placement='top' title='Pilih Paket'><i class='fas fa-check'></i></button>
                        ";
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
    }

    public function selectPaketExec(Request $request)
    {
        $request->validate([
            'kode_rup'      => 'required',
            'kodepekerjaan' => 'required',
        ]);

        $tahun = Session::get('tahun');
        $kodeRup = $request->input('kode_rup');
        $kodepekerjaan = $request->input('kodepekerjaan');

        DB::beginTransaction();
        try {
            $queryParams = [
                'tahun'             => $tahun, 
                'kodepekerjaan'     => $kodepekerjaan,
                'kode_rup'          => $kodeRup
            ];

            DB::select("SELECT * FROM public.pindah_paket_sirup_eksekusi(:tahun, :kodepekerjaan, :kode_rup)", $queryParams);

            DB::table('transaksi.pekerjaan')
                ->where('tahun', $tahun)
                ->where('kodepekerjaan', $kodepekerjaan)
                ->update([
                    'updated_at'        => now(),
                    'updated_by'        => Auth::user()->id
                ]);

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => 'Data berhasil dihubungkan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal dihubungkan'
            ], 500);
        }
    }

    public function hapus(Request $request, $kode)
    {
        DB::beginTransaction();
        try {
            $tahun = Session::get('tahun');
            $kode = decrypt($kode);

            DB::table('transaksi.pekerjaan')->where('tahun', $tahun)->where('kodepekerjaan', $kode)->delete();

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

    public function pilih_sub_pd(Request $request)
    {
        $tahun = Session::get('tahun');
        $kodeskpd = $request->kodeskpd;
        $kodesubkegiatan = $request->kodesubkegiatan;

        $data = collect(
            DB::select("SELECT * from public.pilihan_subskpd_subkegiatan(:tahun, :kodeskpd, :kodesubkegiatan);", 
                [
                    'tahun'             => $tahun,
                    'kodeskpd'          => $kodeskpd,
                    'kodesubkegiatan'   => $kodesubkegiatan
                ]
            )
        );

        if ($request->ajax()) {
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function ($item) {
                        return "
                            <button type='button' class='btn btn-success btn-sm btn-rounded ms-1' id='select_sub_pd' data-toggle='tooltip' data-placement='top' title='Pilih Paket'><i class='fas fa-check'></i></button>
                        ";
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
    }

}
