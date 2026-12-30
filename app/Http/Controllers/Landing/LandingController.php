<?php

namespace App\Http\Controllers\Landing;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Pekerjaan\PaketPekerjaan\PaketPekerjaan;

class LandingController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsUseLanding');
    }

    public function index() 
    {
        $total_pengguna = User::where('status', 'aktif')->count();
        $tahun = DB::table('master.settingtahun')->orderBy('tahun', 'desc')->first();
        
        $total_paket = PaketPekerjaan::select(
                            DB::raw('COUNT(*) as total_paket'),
                            DB::raw("sum(case when paket_selesai = true then 1 else 0 end) as total_paket_selesai"),
                            DB::raw("sum(case when (paket_selesai or paket_selesai is null) = false then 1 else 0 end) as total_paket_proses")
                        )
                        ->where('tahun', $tahun->tahun)
                        ->first();

        return view('landing.home.index', compact('tahun', 'total_pengguna', 'total_paket'));
    } 
}
