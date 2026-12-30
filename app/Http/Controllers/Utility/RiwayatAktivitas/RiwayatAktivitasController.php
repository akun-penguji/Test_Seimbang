<?php

namespace App\Http\Controllers\Utility\RiwayatAktivitas;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\Utility\ActivityLog;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RiwayatAktivitasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:utility.riwayat-aktifitas', ['only' => ['index', 'data', 'pengguna']]);
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Riwayat Aktivitas'         => null
        ]);

        return view('utility.riwayat_aktivitas.index', compact('breadcrumb'));
    } 

    public function data(Request $request)
    {
        $data = ActivityLog::select(
                'activity_log.id',
                'activity_log.log_name',
                'activity_log.description',
                'activity_log.properties',
                'activity_log.ip',
                'activity_log.user_agent',
                'u.nama as user',
                'u.username',
                'activity_log.created_at',
                'r.uraian as role',
            )
            ->join('public.users as u', 'u.id', 'activity_log.causer_id')
            ->join('public.model_has_roles as mhr', 'mhr.model_id', 'u.id')
            ->join('public.roles as r', 'mhr.role_id', 'r.id');

        if (Auth::user()->hasRole('root')) {
            if ($request->pengguna) {
                $id_user = User::select('id')->where('username', $request->pengguna)->first()->id;
                $data = $data->where('causer_id', $id_user);
            }
        } else {
            $data = $data->where('causer_id', Auth::user()->id);
        }

        if ($request->tanggal) {
            $dateRange = explode('-', $request->tanggal);

            $startDate = Carbon::parse(trim($dateRange[0]))->startOfDay();
            $endDate = Carbon::parse(trim($dateRange[1]))->endOfDay();

            $data = $data->whereBetween('activity_log.created_at', [$startDate, $endDate]);
        }else{
            $data = $data->whereDate('activity_log.created_at', Carbon::today());
        }

        $data = $data->orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return Datatables::of($data->toArray())
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row['id']);
                })
                ->addColumn('timestamp', function ($row) {
                    return tgl_indo(date('Y-m-d-H-i-s', strtotime($row['created_at'])));
                })
                ->addColumn('tanggal', function ($row) {
                    return tgl_indo(date('Y-m-d', strtotime($row['created_at'])));
                })
                ->addColumn('old', function ($row) {
                    if(Auth::user()->hasRole('root')){
                        return isset(json_decode($row['properties'], true)['old']) ? json_decode($row['properties'], true)['old'] : [];
                    }else{
                        return [];
                    }
                })
                ->addColumn('attributes', function ($row) {
                    if(Auth::user()->hasRole('root')){
                        return isset(json_decode($row['properties'], true)['attributes']) ? json_decode($row['properties'], true)['attributes'] : [];
                    }else{
                        return [];
                    }
                })
                ->addColumn('log_name', function ($row) {
                    return Str::title(preg_replace("/[^a-zA-Z]/", " ", $row['log_name']));
                })
                ->addColumn('user', function ($row) {
                    return Auth::user()->username == $row['username'] ? 'Anda' : $row['username'];
                })
                ->addColumn('aksi', function ($row) {

                    $btn = '';

                    return $btn;
                })
                ->rawColumns([])
                ->make(true);
        }
    }

    public function pengguna(Request $request)
    {
        $data = User::select('username', 'nama', 'r.uraian as role')
                ->join('public.model_has_roles as mhr', 'mhr.model_id', 'id')
                ->join('public.roles as r', 'mhr.role_id', 'r.id')
                ->orderBy('nama', 'asc')
                ->get()
                ->map(function ($item) {
                    $item->nama = Auth::user()->username == $item->username ? 'Anda' : $item->nama;
                    return $item;
                });

        return $data;
    }
}
