<?php

namespace App\Http\Controllers\Laporan;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Laporan\ReportService;
use Illuminate\Support\Facades\Session;

class LaporanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Laporan'         => null
        ]);

        $rpt = DB::table('rpt.report_service')
                ->orderBy('id', 'asc')
                ->get()
                ->map(function ($item) {
                    if (Auth::user()->can($item->permission)) {
                        $item->kode = encrypt($item->id);
                        return $item;
                    }

                    // Jika tidak memiliki izin, bisa dikembalikan null agar dihapus dari koleksi
                    return null;
                })
                ->filter();

        return view('laporan.index', compact('breadcrumb', 'rpt'));
    }

    public function bulan()
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
    }

    public function jenisPengadaan()
    {
        $data = DB::table('master.jenispengadaan')->get();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function pengguna()
    {
        $tahun = Session::get('tahun');
        $user = Auth::user();
        $roleSkpd = $user->roles()->first()?->skpd;

        switch ($roleSkpd) {
            case 'all':
                $data = User::select('users.id', 'users.nama', 'users.username')
                    ->join('public.model_has_roles as mhr', 'users.id', 'mhr.model_id')
                    ->join('public.roles as role', 'role.id', 'mhr.role_id')
                    ->where('role.name', 'admin')
                    ->orderBy('users.id', 'desc')
                    ->get();
                break;

            case 'arranged':
                $data = User::select('users.id', 'users.nama', 'users.username')
                    ->join('public.model_has_roles as mhr', 'users.id', 'mhr.model_id')
                    ->join('public.roles as role', 'role.id', 'mhr.role_id')
                    ->leftJoin('public.userskpd as us', function ($join) use (&$tahun) {
                        $join->on('users.id', 'us.iduser');
                        $join->where('us.tahun', $tahun);
                    })
                    ->where('users.id', $user->id)
                    ->orderBy('users.id', 'desc')
                    ->get();
                break;

            default:
                $data = User::select('users.id', 'users.nama', 'users.username')
                    ->where('users.id', $user->id)
                    ->orderBy('users.id', 'desc')
                    ->get();
                break;
        }

        // Enkripsi ID
        return $data->map(function ($item) {
            $item->kode = encrypt($item->id);
            unset($item->id);
            return $item;
        });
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

        $data = $data->map(function ($item) {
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

    public function formCetak(Request $request)
    {
        $data = ReportService::findOrFail(decrypt($request->kode));

        return view('laporan.form.' . $data->init, compact('data'));
    }

    public function reportCetak(Request $request)
    {
        // Tambahkan batas waktu eksekusi maksimal karena cetak laporan bisa memakan waktu
        set_time_limit(300);

        $params = $request->except(['_token']);

        if(isset($params['iduser'])){
            $params['iduser'] = decrypt($params['iduser']);
        }
        
        $response = Http::timeout(300)->get('https://reportx.simda.net/edalevbang/', $params);

        if ($response->successful()) {
            $filename = $request->report_name . '_' . now()->format('Ymd_His');
            if ($request->input('report_type') === 'xml') {

                return response($response->body(), 200)
                    ->header('Content-Type', 'application/vnd.ms-excel')
                    ->header('Content-Disposition', 'attachment; filename="' . $filename . '.xls' . '"');
            }

            return response($response->body(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="' . $filename . '.pdf' . '"');
        }

        // Jika gagal
        abort(500, 'Gagal mengambil laporan dari server (' . $response->status() . ').');
    }

}
