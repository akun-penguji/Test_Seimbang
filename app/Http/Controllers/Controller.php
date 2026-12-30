<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Spatie\Activitylog\Models\Activity;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    private $breadcrumb = [];

    protected function breadcrumb($name = null, $value = null)
    {
        $this->breadcrumb['Halaman awal'] = route('dashboard');
		if($name != ''){
            if (is_array($name)) {
                foreach ($name as $key => $value) {
    
                    if (0 === $key) {
                        $key = $value;
                        $value = null;
                    }
    
                    $this->breadcrumb[$key] = $value;
                }
    
            } else {
    
                $this->breadcrumb[$name] = $value;
            }
        }

        return $this->breadcrumb;
	}

    protected function loadRulesSetting()
    {
        $tahun = Session::get('tahun');

        $rules = DB::table('master.settingtahun')
                ->select(
                    'rules_target_fisik',
                    'rules_realisasi_fisik',
                    'rules_target_keuangan',
                    'rules_realisasi_keuangan'
                )
                ->where('tahun', $tahun)
                ->first();

        $rules_target_keuangan = $rules_realisasi_keuangan = $rules_target_fisik = $rules_realisasi_fisik = [];

        for ($i=1; $i <= 12; $i++) {
            $rules_target_keuangan[$i] = $rules_realisasi_keuangan[$i] = $rules_target_fisik[$i] = $rules_realisasi_fisik[$i] = false;
        }

        if ($rules->rules_target_fisik) {
			$rules_target_fisik = json_decode($rules->rules_target_fisik, true);
		}

		if ($rules->rules_realisasi_fisik) {
			$rules_realisasi_fisik = json_decode($rules->rules_realisasi_fisik, true);
		}

		if ($rules->rules_target_keuangan) {
			$rules_target_keuangan = json_decode($rules->rules_target_keuangan, true);
		}

		return compact('rules_target_keuangan', 'rules_target_fisik', 'rules_realisasi_fisik');
    }

    protected function loadBulan()
    {
        return DB::table('master.mdtbulan')->get()->pluck('urai', 'id');
    }

    protected function userkegitan($state)
    {
        $tahun = Session::get('tahun');
        $user = Auth::user();

        if($state == 'skpd'){
            $group = ['iduser', 'tahun', 'kodeskpd'];
        }else if($state == 'bidang'){
            $group = ['iduser', 'tahun', 'kodeskpd', 'kodebidang'];
        }else if($state == 'program'){
            $group = ['iduser', 'tahun', 'kodeskpd', 'kodebidang', 'kodeprogram'];
        }else if($state == 'kegiatan'){
            $group = ['iduser', 'tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan'];
        }else if($state == 'subkegiatan'){
            $group = ['iduser', 'tahun', 'kodeskpd', 'kodebidang', 'kodeprogram', 'kodekegiatan', 'kodesubkegiatan'];
        }else{
            $group = [];
        }

        return DB::table('public.userkegiatan')
                ->select($group)
                ->where('tahun', $tahun)
                ->where('iduser', $user->id)
                ->groupBy($group)
                ->get();

    }

        protected function skpd()
    {
        $tahun = Session::get('tahun');
        $user = Auth::user(); 
        
        switch ($user->roles()->get()->toArray()[0]['skpd']) {
			case 'one':
            case 'arranged':
                $skpd = collect(
                    DB::select("
                            select
                                *
                            from
                                public.status_pemaketan_kegiatan_0(:tahun) s
                            join
                                public.userskpd u
                            on
                                u.kodeskpd = s.kodeskpd
                            join
                                master.skpd ms
                            on
                                u.tahun = ms.tahun
                                and u.kodeskpd = ms.kodeskpd
                            where
                                u.tahun = :tahun
                                and u.iduser = :iduser", 
                            [
                                'tahun'     => $tahun,
                                'iduser'    => Auth::user()->id
                            ]
                        )
                    );

				break;

			case 'all':

                $skpd = collect(
                    DB::select("
                            select
                                *
                            from
                                public.status_pemaketan_kegiatan_0(:tahun) s
                            join
                                master.skpd ms
                            on
                                s.kodeskpd = ms.kodeskpd
                            where
                                ms.tahun = :tahun", 
                            [
                                'tahun'     => $tahun
                            ]
                        )
                    );

				break;

			default:

				$skpd = collect([]);
				break;
		}

		return $skpd;
    }

    protected function program($kodeskpd = '')
    {
        $tahun = Session::get('tahun');
        $user = Auth::user(); 

        switch ($user->roles()->get()->toArray()[0]['kegiatan']) {
			case 'one':
            case 'arranged':

                $program = collect(
                    DB::select("
                            select
                                *
                            from
                                public.status_pemaketan_kegiatan_1(:tahun, :kodeskpd)", 
                            [
                                'tahun'     => $tahun,
                                'kodeskpd'  => $kodeskpd
                            ]
                        )
                )->whereIn('kodeprogram', $this->userkegitan('program')->pluck('kodeprogram'));

				break;

			case 'all':

                $program = collect(
                    DB::select("
                            select
                                *
                            from
                                public.status_pemaketan_kegiatan_1(:tahun, :kodeskpd)", 
                            [
                                'tahun'     => $tahun,
                                'kodeskpd'  => $kodeskpd
                            ]
                        )
                    );

				break;

			default:

				$program = collect([]);
				break;
		}

        return $program;
    }

    protected function kegiatan($kodeskpd = '', $kodebidang = '', $kodeprogram = '')
    {
        $tahun = Session::get('tahun');
        $user = Auth::user(); 

        switch ($user->roles()->get()->toArray()[0]['kegiatan']) {
			case 'one':
            case 'arranged':
                
                $kegiatan = collect(
                    DB::select("
                            select
                                *
                            from
                                public.status_pemaketan_kegiatan_2(:tahun, :kodeskpd, :kodebidang, :kodeprogram)", 
                            [
                                'tahun'         => $tahun,
                                'kodeskpd'      => $kodeskpd,
                                'kodebidang'    => $kodebidang,
                                'kodeprogram'   => $kodeprogram
                            ]
                        )
                    )
                    ->whereIn('kodekegiatan', $this->userkegitan('kegiatan')->pluck('kodekegiatan'));

				break;

			case 'all':

                $kegiatan = collect(
                    DB::select("
                            select
                                *
                            from
                                public.status_pemaketan_kegiatan_2(:tahun, :kodeskpd, :kodebidang, :kodeprogram)", 
                            [
                                'tahun'         => $tahun,
                                'kodeskpd'      => $kodeskpd,
                                'kodebidang'    => $kodebidang,
                                'kodeprogram'   => $kodeprogram
                            ]
                        )
                    );

				break;

			default:

				$kegiatan = collect([]);
				break;
		}

        return $kegiatan;
    }

    protected function subkegiatan($kodeskpd = '', $kodebidang = '', $kodeprogram = '', $kodekegiatan = '')
    {
        $tahun = Session::get('tahun');
        $user = Auth::user(); 

        switch ($user->roles()->get()->toArray()[0]['kegiatan']) {
			case 'one':
            case 'arranged':
                $subkegiatan = collect(
                    DB::select("
                            select
                                *
                            from
                                public.status_pemaketan_kegiatan_3(:tahun, :kodeskpd, :kodebidang, :kodeprogram, :kodekegiatan)", 
                            [
                                'tahun'         => $tahun,
                                'kodeskpd'      => $kodeskpd,
                                'kodebidang'    => $kodebidang,
                                'kodeprogram'   => $kodeprogram,
                                'kodekegiatan'  => $kodekegiatan
                            ]
                        )
                    )
                    ->whereIn('kodesubkegiatan', $this->userkegitan('subkegiatan')->pluck('kodesubkegiatan'));

				break;

			case 'all':

                $subkegiatan = collect(
                    DB::select("
                            select
                                *
                            from
                                public.status_pemaketan_kegiatan_3(:tahun, :kodeskpd, :kodebidang, :kodeprogram, :kodekegiatan)", 
                            [
                                'tahun'         => $tahun,
                                'kodeskpd'      => $kodeskpd,
                                'kodebidang'    => $kodebidang,
                                'kodeprogram'   => $kodeprogram,
                                'kodekegiatan'  => $kodekegiatan
                            ]
                        )
                    );

				break;

			default:

				$subkegiatan = collect([]);
				break;
		}

        return $subkegiatan;
    }

    protected function status_pemaketan_kegiatan_3()
    {
        $tahun = Session::get('tahun');
        
        return DB::table(DB::raw('(
            SELECT 
                subkeg.tahun,
                subkeg.kodeskpd, 
                subkeg.kodebidang, 
                subkeg.kodeprogram, 
                subkeg.kodekegiatan, 
                subkeg.kodesubkegiatan,
                SUM(subkeg.pagu_p) AS pagu_p, 
                SUM(subkeg.jumlahpaket) AS jumlahpaket, 
                SUM(subkeg.pagu_p_paket) AS pagu_p_paket
            FROM (
                SELECT 
                    tb.tahun,
                    tb.kodeskpd, 
                    tb.kodebidang, 
                    tb.kodeprogram, 
                    tb.kodekegiatan, 
                    tb.kodesubkegiatan, 
                    SUM(tb.pagu_p) AS pagu_p , 0 AS jumlahpaket, 0 AS pagu_p_paket
                FROM transaksi.belanja tb
                WHERE tb.tahun = '.$tahun.'
                GROUP BY tb.tahun, tb.kodeskpd, tb.kodebidang, tb.kodeprogram, tb.kodekegiatan, tb.kodesubkegiatan
                    
                UNION ALL
                    
                SELECT 
                    pkt.tahun,
                    pkt.kodeskpd, 
                    pkt.kodebidang, 
                    pkt.kodeprogram, 
                    pkt.kodekegiatan, 
                    pkt.kodesubkegiatan, 
                    0,
                    COUNT(1) AS jumlahpaket,
                    COALESCE(SUM(COALESCE(pkt.pagu_p_paket, 0)), 0) AS pagu_p_paket
                FROM (    
                    SELECT 
                        tp.tahun,
                        tp.kodeskpd, 
                        tp.kodebidang, 
                        tp.kodeprogram, 
                        tp.kodekegiatan, 
                        tp.kodesubkegiatan, 
                        tp.kodepekerjaan,
                        SUM(tpr.pagu_p) AS pagu_p_paket 
                    FROM transaksi.pekerjaan tp
                    LEFT JOIN transaksi.pekerjaan_rekening tpr  
                        ON (tpr.tahun = tp.tahun 
                            AND tpr.kodeskpd = tp.kodeskpd 
                            AND tpr.kodebidang = tp.kodebidang 
                            AND tpr.kodeprogram = tp.kodeprogram 
                            AND tpr.kodekegiatan = tp.kodekegiatan 
                            AND tpr.kodesubkegiatan = tp.kodesubkegiatan
                            AND tpr.kodepekerjaan = tp.kodepekerjaan)  
                    WHERE tp.tahun = '.$tahun.'
                    GROUP BY tp.tahun, tp.kodeskpd, tp.kodebidang, tp.kodeprogram, tp.kodekegiatan, tp.kodesubkegiatan, tp.kodepekerjaan
                ) pkt 
                GROUP BY pkt.tahun, pkt.kodeskpd, pkt.kodebidang, pkt.kodeprogram, pkt.kodekegiatan, pkt.kodesubkegiatan
            ) subkeg
            GROUP BY subkeg.tahun, subkeg.kodeskpd, subkeg.kodebidang, subkeg.kodeprogram, subkeg.kodekegiatan, subkeg.kodesubkegiatan
            HAVING (SUM(subkeg.pagu_p) <> 0 ) OR (SUM(subkeg.jumlahpaket) <> 0)
        ) AS rec'))
        ->leftJoin('transaksi.kegiatan as tk', function ($join) {
            $join->on('tk.tahun', '=', 'rec.tahun')
                ->on('tk.kodeskpd', '=', 'rec.kodeskpd')
                ->on('tk.kodebidang', '=', 'rec.kodebidang')
                ->on('tk.kodeprogram', '=', 'rec.kodeprogram')
                ->on('tk.kodekegiatan', '=', 'rec.kodekegiatan')
                ->on('tk.kodesubkegiatan', '=', 'rec.kodesubkegiatan');
        });
    }

    protected function aksesKegiatan($state)
    {
        if($state == 'skpd'){
            return $this->skpd()->pluck('kodeskpd');
        }else if($state == 'program'){
            return $this->program()->pluck('kodeprogram')->unique()->values();
        }else if($state == 'kegiatan'){
            return $this->kegiatan()->pluck('kodekegiatan')->unique()->values();
        }else if($state == 'subkegiatan'){
            return $this->subkegiatan()->pluck('kodesubkegiatan')->unique()->values();
        }else{
            return [];
        }
    }

    protected function rekening($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan, $kodesubkegiatan, $kodepaket = null)
    {
		$tahun = Session::get('tahun');

		if (!is_null($kodepaket)) {
            return collect(
                DB::select("
                        select
                            kode, 
                            urai, 
                            pagu_p as pagu,
                            dipakai,
                            pagu_paket,
                            pagu_paket_lain,
                            sisa_p as sisa
                        from public.list_rekening_paket(:tahun, :kodeskpd, :kodebidang, :kodeprogram, :kodekegiatan, :kodesubkegiatan, :kodepaket) lrp", 
                        [
                            'tahun'             => $tahun,
                            'kodeskpd'          => $kodeskpd,
                            'kodebidang'        => $kodebidang,
                            'kodeprogram'       => $kodeprogram,
                            'kodekegiatan'      => $kodekegiatan,
                            'kodesubkegiatan'   => $kodesubkegiatan,
                            'kodepaket'         => $kodepaket
                        ]
                    )
                )->toArray();
		}

        return collect(
            DB::select("
                    select
                        kode, 
                        urai, 
                        pagu_p as pagu,
                        pagu_paket as pagu_paket_lain,
                        sisa_p as sisa
                    from public.list_rekening_kegiatan(:tahun, :kodeskpd, :kodebidang, :kodeprogram, :kodekegiatan, :kodesubkegiatan) lrp", 
                    [
                        'tahun'             => $tahun,
                        'kodeskpd'          => $kodeskpd,
                        'kodebidang'        => $kodebidang,
                        'kodeprogram'       => $kodeprogram,
                        'kodekegiatan'      => $kodekegiatan,
                        'kodesubkegiatan'   => $kodesubkegiatan,
                    ]
                )
            )->toArray();
	}

    protected function Activitylog($log_name, $subject = null, $properties = [],$log = null )
    {
        $caused = Auth::user();

        activity()
            ->inLog($log_name)
            ->causedBy($caused)
            ->performedOn($subject)
            ->withProperties($properties)    
            ->tap(function(Activity $activity) {
                $activity->ip = get_visitor_IP();
                $activity->user_agent = request()->userAgent();;
            })            
            ->log($log);
    }

    protected function sendWhatsappMessage($nomorWhatsapp, $konten)
    {
        $waUrl = env('WA_URL');

        if (empty($waUrl)) {
            throw new \Exception('Konfigurasi WA_URL belum diatur di dalam file .env');
        }

        $client = new Client();
    
        $headers = [
            'Content-Type' => 'application/json',
        ];
    
        $body = json_encode([
            'app_token_id'          => env('WA_TOKEN'),
            'service'               => env('WA_SERVICE'),
            'watzap_number_key'     => env('WA_NUMBER_KEY'),
            'penerima'              => $nomorWhatsapp,
            'konten'                => $konten,
            'optional_data'         => [],
        ]);
    
        try {
            $response = $client->post($waUrl, [
                'headers' => $headers,
                'body'    => $body,
            ]);
    
            return $response->getBody();
        } catch (RequestException $e) {
            throw new RequestException('Failed to send WhatsApp message.', $e->getRequest(), $e->getResponse(), $e);
        }
    }
}
