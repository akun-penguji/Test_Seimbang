<?php

namespace App\Http\Controllers\Dashboard;

use Carbon\Carbon;
use App\Models\User;
use Carbon\CarbonPeriod;
use App\Helpers\QrisHelper;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Utility\ActivityLog;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Pekerjaan\PaketPekerjaan\PaketPekerjaan;
use anlutro\LaravelSettings\Facades\Setting;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index() 
    {
        $breadcrumb = $this->breadcrumb([
            'Dashboard'        
        ]);

        $userId = auth()->id();

        $total_paket = PaketPekerjaan::select(
            DB::raw('COUNT(*) as total_paket'),
            DB::raw("sum(case when paket_selesai = true then 1 else 0 end) as total_paket_selesai"),
            DB::raw("sum(case when (paket_selesai or paket_selesai is null) = false then 1 else 0 end) as total_paket_proses")
        )
        ->where('tahun', session('tahun'))
        ->first();

        $total_pengguna = User::select(
            DB::raw('COUNT(*) as total'),
            DB::raw("sum(case when status = 'aktif' then 1 else 0 end) as aktif"),
            DB::raw("sum(case when status = 'non_aktif' then 1 else 0 end) as non_aktif"),
            DB::raw("sum(case when status = 'blokir' then 1 else 0 end) as blokir"),
        )->first();

        $login_today = $this->_last_login();
        $aktivitas_today = $this->_last_aktivitas();

        // Cek apakah ada token aktif untuk user ini
        $existing = DB::table('qr_logins')
            ->where('user_id', $userId)
            ->where('expires_at', '>', now())
            ->latest('expires_at')
            ->first();

        if ($existing) {
            // Token masih berlaku, gunakan yang lama
            $token = $existing->token;
        } else {
            // Token baru
            $token = Str::uuid()->toString();

            DB::table('qr_logins')->insert([
                'token' => $token,
                'user_id' => $userId,
                'expires_at' => Carbon::now()->addMinutes(120),
                'created_at' => now()
            ]);
        }

        $logoPath = 'images/logo/login_logo.png';
        $defaultLogo = 'images/default_login_logo.png';
        $disk = Storage::disk('minio_utility');
        $publicDisk = Storage::disk('public');

        $provider_share_logo = Cache::remember('provider_share_logo', 15, function () use ($disk, $publicDisk, $logoPath, $defaultLogo) {
            return 'data:image/jpeg;base64,' . base64_encode($disk->exists($logoPath) ? $disk->get($logoPath) : $publicDisk->get($defaultLogo));
        });
        
        $qrCode = QrCode::format('png')
                    ->size(300)
                    ->merge($provider_share_logo, 0.3, true)
                    ->generate(QrisHelper::encryptQris($token));

        $expiresAt = Carbon::parse($existing?->expires_at ?? now()->addMinutes(120));
        $remainingSeconds = max(intval(now()->diffInSeconds($expiresAt, false)), 0);

        return view('dashboard.index', compact('breadcrumb', 'total_paket', 'total_pengguna', 'login_today', 'aktivitas_today', 'qrCode', 'remainingSeconds'));
    }

    private function _last_login()
    {
        return User::whereDate('last_login', Carbon::today())
            ->orderBy('last_login', 'desc')
            ->get();
    }

    private function _last_aktivitas()
    {
        return ActivityLog::select(
                    'activity_log.*',
                    'users.nama as nama_pengguna',
                    'users.username',
                )
                ->whereDate('activity_log.created_at', Carbon::today())
                ->leftJoin('public.users', 'users.id', 'activity_log.causer_id')
                ->where('activity_log.causer_id', '!=', NULL)
                ->orderBy('activity_log.created_at', 'desc')
                ->limit(25)
                ->get();
    }

    public function visualisasiAktivitas()
    {
        $tanggalHariIni = Carbon::today();
        $tanggalMulai = $tanggalHariIni->copy()->subDays(3);
        $tanggalAkhir = $tanggalHariIni->copy()->addDays(3);

        $period = CarbonPeriod::create($tanggalMulai, $tanggalAkhir);

        $logsPerDay = DB::table('activity_log')
            ->select(DB::raw("DATE(created_at) as tanggal"), DB::raw("COUNT(*) as total_log"))
            ->whereBetween('created_at', [$tanggalMulai, $tanggalAkhir])
            ->groupBy(DB::raw("DATE(created_at)"))
            ->orderBy(DB::raw("DATE(created_at)"))
            ->get();

        $logsPerDayByDate = $logsPerDay->keyBy('tanggal');
        $data = [];

        foreach ($period as $date) {
            $dateFormatted = $date->format('Y-m-d');
            $data[] = [
                'tanggal'   => tgl_indo(date('Y-m-d', strtotime($dateFormatted))),
                'total_log' => $logsPerDayByDate->has($dateFormatted) 
                                ? $logsPerDayByDate->get($dateFormatted)->total_log 
                                : 0,
            ];
        }

        $x = [];
        $y = [];

        foreach ($data as $value) {
            $x[] = $value['tanggal'];      // Label sumbu X (misalnya tanggal)
            $y[] = $value['total_log'];      // Nilai sumbu Y (total log)
        }

        return [
            'x' => $x,
            'y' => $y,
        ];
    }

    private function _bappeda_0($tahun)
    {   
		$role = Auth::user()->roles()->first();

		if ($role && in_array($role->skpd, ['one', 'arranged'])) {
			$kodeskpd = $this->skpd()->pluck('kodeskpd')->implode(',');
		} else {
			$kodeskpd = '';
		}

		$tanggal = ($tahun < date('Y')) ? "$tahun-12-31" : date('Y-m-d');
		$data = collect(DB::select("SELECT * FROM bappeda_0(:tahun, :kodeskpd, :tanggal)", [
			'tahun'    => $tahun,
			'kodeskpd' => $kodeskpd,
			'tanggal'  => $tanggal,
		]));

        $data = $data->map(function ($item) use ($data) {
            $sub = $data->filter(function ($subItem) use ($item) {
                // Cek apakah subItem adalah sub dari item dan hanya satu tingkat
                return preg_match('/^' . preg_quote($item->kode, '/') . '\.\d+$/', $subItem->kode);
            })->values();

            return [
                'kode'              => $item->kode,
                'urai'              => $item->urai,
                'pagu'              => $item->pagu,
                'pagu_p'            => $item->pagu_p,
                'real_keu'          => $item->real_keu,
                'real_keu_pr'       => $item->real_keu_pr,
                'bobot'             => $item->bobot,
                'real_fis'          => $item->real_fis,
                'real_fis_ttb'      => $item->real_fis_ttb,
                'xstyle'            => $item->xstyle,
                'sub' => $sub->map(function ($subItem) {
                    return [
                        'kode'          => $subItem->kode,
                        'urai'          => $subItem->urai,
                        'pagu'          => $subItem->pagu,
                        'pagu_p'        => $subItem->pagu_p,
                        'real_keu'      => $subItem->real_keu,
                        'real_keu_pr'   => $subItem->real_keu_pr,
                        'bobot'         => $subItem->bobot,
                        'real_fis'      => $subItem->real_fis,
                        'real_fis_ttb'  => $subItem->real_fis_ttb,
                        'xstyle'        => $subItem->xstyle,
                    ];
                }),
            ];
        })->filter(function ($item) {
            return strpos($item['kode'], '.') === false;
        })->values();

        return $data;
    }

    public function chartBelanjaPendapatanByKelompok(Request $request)
    {
        $tahun = Session::get('tahun');

        $data = collect($this->_bappeda_0($tahun))
            ->where('kode', $request->kodeakun)
            ->first();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ], 200);
    } 

    public function chartPekerjaanBySumberDana(Request $request)
    {
        $tahun = Session::get('tahun');
        Session::save();

        $cacheKey = "chart_sumberdana_{$tahun}_" . Auth::id();
        $data = Cache::remember($cacheKey, 300, function () use ($tahun) {
            return DB::table('transaksi.pekerjaan as p')
                ->crossJoin(DB::raw("
                    LATERAL jsonb_array_elements_text(
                        to_jsonb(string_to_array(p.kodesumberdana, ';'))
                    ) AS sd(kodesumberdana)
                "))
                ->leftJoin('master.sumberdana as s', function ($join) {
                    $join->on('s.kodesumberdana', '=', DB::raw('sd.kodesumberdana::integer'));
                })
                ->select(
                    DB::raw('sd.kodesumberdana::integer AS kodesumberdana'),
                    's.uraisumberdana',
                    DB::raw('SUM(p.pagu_p) AS pagu'),
                    DB::raw('COUNT(*) AS total')
                )
                ->where('p.tahun', $tahun)
                ->whereIn('p.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('p.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
                ->whereNotNull('p.kodesumberdana')
                ->where('p.kodesumberdana', '!=', '')
                ->groupBy(DB::raw('sd.kodesumberdana::integer'), 's.uraisumberdana')
                ->orderBy(DB::raw('sd.kodesumberdana::integer'))
                ->orderBy('s.uraisumberdana')
                ->get();
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ], 200);
    }

    public function chartPekerjaanByMetodePengadaan(Request $request)
    {
        $tahun = Session::get('tahun');

        $data = DB::table('transaksi.pekerjaan as p')
                ->leftJoin('master.metodepengadaan as m', function ($join) {
                    $join->on('m.metodepengadaan', '=', 'p.metodepengadaan')
                        ->on('m.kodemetodepengadaan', '=', 'p.kodemetodepengadaan');
                })
                ->select(
                    'p.metodepengadaan',
                    'p.kodemetodepengadaan',
                    'p.uraimetodepengadaan',
                    DB::raw('SUM(p.pagu_p) as pagu'),
                    DB::raw('COUNT(*) as total')
                )
                ->where('p.tahun', $tahun)
                ->whereIn('p.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('p.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
                ->groupBy('p.metodepengadaan', 'p.kodemetodepengadaan', 'p.uraimetodepengadaan')
                ->orderBy('p.kodemetodepengadaan')
                ->orderBy('p.uraimetodepengadaan')
                ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ], 200);
    }

    public function chartPenyediaByJenisPengadaan(Request $request)
    {
        $tahun = Session::get('tahun');

        $data = DB::table('transaksi.pekerjaan as p')
                    ->select(
                        'p.kodejenispengadaan',
                        'p.uraijenispengadaan',
                        DB::raw('SUM(p.pagu_p) as pagu'),
                        DB::raw('COUNT(*) as total')
                    )
                    ->where('p.tahun', $tahun)
                    ->where('p.metodepengadaan', 'PENYEDIA')
                    ->whereIn('p.kodeskpd', $this->aksesKegiatan('skpd'))
                    ->whereIn('p.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
                    ->groupBy('p.kodejenispengadaan', 'p.uraijenispengadaan')
                    ->orderBy('p.kodejenispengadaan')
                    ->orderBy('p.uraijenispengadaan')
                    ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ], 200);
    } 

    public function chartAlokasiPdnByJenisPengadaan(Request $request)
    {
        $tahun = Session::get('tahun');

        $data = DB::table('transaksi.pekerjaan as p')
                ->select(
                    'p.kodejenispengadaan',
                    'p.uraijenispengadaan',
                    DB::raw('SUM(p.pagu_p) as pagu'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw("SUM(CASE WHEN p.status_pdn = true THEN p.pagu_p ELSE 0 END) as pagu_pdn"),
                    DB::raw("SUM(CASE WHEN p.status_pdn = false THEN p.pagu_p ELSE 0 END) as pagu_non_pdn"),
                    DB::raw("SUM(CASE WHEN p.status_pdn = true THEN 1 ELSE 0 END) as total_pdn"),
                    DB::raw("SUM(CASE WHEN p.status_pdn = false THEN 1 ELSE 0 END) as total_non_pdn")
                )
                ->where('p.tahun', $tahun)
                ->where('p.metodepengadaan', 'PENYEDIA')
                ->whereIn('p.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('p.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
                ->groupBy('p.kodejenispengadaan', 'p.uraijenispengadaan')
                ->orderBy('p.kodejenispengadaan')
                ->orderBy('p.uraijenispengadaan')
                ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ], 200);
    } 

    public function chartAlokasiUkmByJenisPengadaan(Request $request)
    {
        $tahun = Session::get('tahun');

        $data = DB::table('transaksi.pekerjaan as p')
                ->select(
                    'p.kodejenispengadaan',
                    'p.uraijenispengadaan',
                    DB::raw('SUM(p.pagu_p) as pagu'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw("SUM(CASE WHEN p.status_ukm = true THEN p.pagu_p ELSE 0 END) as pagu_ukm"),
                    DB::raw("SUM(CASE WHEN p.status_ukm = false THEN p.pagu_p ELSE 0 END) as pagu_non_ukm"),
                    DB::raw("SUM(CASE WHEN p.status_ukm = true THEN 1 ELSE 0 END) as total_ukm"),
                    DB::raw("SUM(CASE WHEN p.status_ukm = false THEN 1 ELSE 0 END) as total_non_ukm")
                )
                ->where('p.tahun', $tahun)
                ->where('p.metodepengadaan', 'PENYEDIA')
                ->whereIn('p.kodeskpd', $this->aksesKegiatan('skpd'))
                ->whereIn('p.kodesubkegiatan', $this->aksesKegiatan('subkegiatan'))
                ->groupBy('p.kodejenispengadaan', 'p.uraijenispengadaan')
                ->orderBy('p.kodejenispengadaan')
                ->orderBy('p.uraijenispengadaan')
                ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $data,
        ], 200);
    } 

    public function updateUrlPanduan(Request $request)
    {
        // Hanya root yang boleh
        if (!Auth::user()->hasRole('root')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda tidak memiliki akses untuk melakukan ini.',
            ], 403);
        }

        $request->validate([
            'panduan_url_android' => 'nullable|url',
            'panduan_url_video'   => 'nullable|url',
            'panduan_url_buku'    => 'nullable|url',
        ]);

        try {
            Setting::set('panduan_url_android', $request->panduan_url_android ?? '');
            Setting::set('panduan_url_video',   $request->panduan_url_video   ?? '');
            Setting::set('panduan_url_buku',    $request->panduan_url_buku    ?? '');
            Setting::save();

            return response()->json([
                'status'  => 'success',
                'message' => 'URL Panduan berhasil disimpan.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}