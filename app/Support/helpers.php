<?php

use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\Master\BobotAngkaKredit\BobotAngkaKredit;

function settings($key = null, $default = null)
{
    if (is_null($key)) {
        return app('anlutro\LaravelSettings\SettingStore');
    }

    return app('anlutro\LaravelSettings\SettingStore')->get($key, $default);
}

function pengaturan($key = null, $default = null)
{
    $tahun = Session::get('tahun');
    $setting = DB::table('master.settingtahun')->where('tahun', $tahun)->first();

    if (is_null($key)) {
        return $setting;
    }

    return $setting->{$key} ?? $default;
}

if (!function_exists('getAksesSkpd')) {
    function getAksesSkpd()
    {
        $tahun = Session::get('tahun');
        $user = Auth::user();

        // Ambil role user
        $userRole = $user->roles()->first();

        // Jika user memiliki akses semua SKPD
        if ($userRole && $userRole->skpd === 'all') {
            $akses_skpd = 'Semua Akses Perangkat Daerah';
        } else {
            // Ambil daftar SKPD yang diakses user
            $skpd = DB::table('master.skpd')
                ->leftJoin('userskpd', 'userskpd.kodeskpd', '=', 'skpd.kodeskpd')
                ->where('userskpd.tahun', $tahun)
                ->where('skpd.tahun', $tahun)
                ->where('userskpd.iduser', $user->id)
                ->orderBy('skpd.tahun')
                ->orderBy('skpd.kodeskpd')
                ->pluck('skpd.uraiskpd')
                ->toArray();

            $total_skpd = count($skpd);

            if ($total_skpd === 1) {
                $akses_skpd = $skpd[0];
            } elseif ($total_skpd > 1) {
                $akses_skpd = $skpd[0] . ' dan ' . ($total_skpd - 1) . ' lainnya';
            } else {
                $akses_skpd = 'Tidak Memiliki Akses Perangkat Daerah';
            }
        }

        return $akses_skpd;
    }
}

if (!function_exists('getMenus')) {
    function getMenus()
    {
        $menu = Permission::select('permissions.*', 'l.urai as urai_label')
            ->with([
                'children' => function ($query) {
                    $query->select('permissions.*', 'l.urai as urai_label')
                        ->leftJoin('public.label as l', 'l.id', 'permissions.label')
                        ->where('is_aktif', true)
                        ->where(function ($q) {
                            $q->where('is_menu', true)
                              ->orWhere('is_link', true)
                              ->orWhere('action', false);
                        });
                }
            ])
            ->where('parent_id', 0)
            ->leftJoin('public.label as l', 'l.id', 'permissions.label')
            ->where('is_delete', false)
            ->where('is_menu', true)
            ->where('is_aktif', true)
            ->orderBy('l.urut', 'asc')
            ->orderBy('permissions.urut', 'asc')
            ->get();

        return $menu;
    }
}

if (!function_exists('getLabels')) {
    function getLabels()
    {
        $label = Permission::select(
                'label.id',
                'label.urai'
            )
            ->join('public.role_has_permissions as rhp', 'permissions.id', 'rhp.permission_id')
            ->join('public.label', 'label.id', 'permissions.label')
            ->whereIn('rhp.role_id', Auth::user()->roles->pluck('id'))
            ->where('label.status', 1)
            ->where('permissions.is_aktif', 1)
            ->orderBy('label.urut', 'asc')
            ->groupBy('label.id', 'label.urai')
            ->get();

        return $label;
    }
}

function uuidv4()
{
    return collect(DB::select("SELECT uuid_generate_v4() uuid"))->first()->uuid;
}

function anti_injeksi($data = null){
    $filter = stripslashes(strip_tags(htmlspecialchars($data,ENT_QUOTES)));
    $filter = preg_replace('/&(amp;)?#?[a-z0-9]+;/i', '', $filter);

    return $filter;
}

function uang($money, $titik = '.')
{
    $hasil = number_format($money, 0, "", $titik);
    return $hasil;
}

function moneyFormat($money){

	return number_format($money, '2', ',', '.');
}

function persenFormat($int){

	return moneyFormat($int);
}

// from idr to decimal
function decimalFormat($money){

	return str_replace(['.', ','], [null, '.'], $money);
}

function pembagian($pembilang, $penyebut, $def = 0) {
    if ($penyebut == 0) {
        return $def;
    } else {
        return $pembilang / $penyebut;
    }
}

// from dd/mm/yyyy to yyyy-mm-dd
function dbDateFormat($date){

	list($dd, $mm, $yyyy) = explode('/', $date);

	return "$yyyy-$mm-$dd";
}

// from yyyy-mm-dd to dd/mm/yyyy
function dateFormat($date){

	if(is_null($date)) $date = date('Y-m-d');

	list($yyyy, $mm, $dd) = explode('-', $date);

	return "$dd/$mm/$yyyy";
}

function tgl_indo($tanggal){
    $bulan = array (
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $hari = array (
        1 => 'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu'
    );
    $pecahkan = explode('-', $tanggal);

    if(count($pecahkan) == 6){
        return  $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0] .' '. $pecahkan[3] . ':' . $pecahkan[4] . ':' . $pecahkan[5];
    }else if(count($pecahkan) == 3){            
        return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
    }else if(count($pecahkan) == 7){
        return  $hari[ (int)$pecahkan[6] ] . ', ' . $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0] .' '. $pecahkan[3] . ':' . $pecahkan[4] . ':' . $pecahkan[5];
    }else if(count($pecahkan) == 2){
        return $pecahkan[1].' '.$bulan[(int)$pecahkan[0]];
    }else{
        return $bulan[(int)$pecahkan[0]];
    }
    // return count($pecahkan);
}

function labelBulan(){
    return DB::table('master.mdtbulan')->get()->pluck('urai', 'id');
}

if (! function_exists('get_visitor_IP'))
{
    /**
     * Get the real IP address from visitors proxy. e.g. Cloudflare
     *
     * @return string IP
     */
    function get_visitor_IP()
    {
        // Get real visitor IP behind CloudFlare network
        if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
            $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        }

        // Sometimes the `HTTP_CLIENT_IP` can be used by proxy servers
        $ip = @$_SERVER['HTTP_CLIENT_IP'];
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
           return $ip;
        }

        // Sometimes the `HTTP_X_FORWARDED_FOR` can contain more than IPs 
        $forward_ips = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        if ($forward_ips) {
            $all_ips = explode(',', $forward_ips);

            foreach ($all_ips as $ip) {
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)){
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'];
    }
}

if (! function_exists('foto_profile')) {
    function foto_profile() {
        $user = Auth::user();
        
        if ($user && $user->foto) {
            $fotoPath = 'profile/' . $user->id . '/' . $user->foto;

            if (Storage::disk('minio_utility')->exists($fotoPath)) {
                $file = Storage::disk('minio_utility')->get($fotoPath);
                $mimeType = Storage::disk('minio_utility')->mimeType($fotoPath);
                return 'data:' . $mimeType . ';base64,' . base64_encode($file);
            }
        }

        return Avatar::create($user->nama ?? $user->username)->toBase64();
    }
}


if (! function_exists('foto_profile_id')) {
    function foto_profile_id($id) {
        // Ambil data pengguna
        $user = DB::table('public.users')->where('id', $id)->first();

        // Jika tidak ditemukan, kembalikan avatar default
        if (!$user) {
            return Avatar::create('User')->toBase64();
        }

        $fotoPath = 'profile/' . $user->id . '/' . $user->foto;

        // Jika foto ada di penyimpanan, konversi ke Base64
        if ($user->foto && Storage::disk('minio_utility')->exists($fotoPath)) {
            $file = Storage::disk('minio_utility')->get($fotoPath);
            $mimeType = Storage::disk('minio_utility')->mimeType($fotoPath);
            return 'data:' . $mimeType . ';base64,' . base64_encode($file);
        }

        // Jika tidak ada foto, kembalikan avatar default
        return Avatar::create($user->nama ?? 'User')->toBase64();
    }
}


if (! function_exists('ambilDuaKataPertama'))
{
    function ambilDuaKataPertama($string) {
        $kata = explode(" ", $string);
        return implode(" ", array_slice($kata, 0, 2));
    }
}

if (!function_exists('pembagian')) {
    /**
     * Fungsi untuk melakukan pembagian dengan pengamanan jika penyebut adalah nol.
     *
     * @param float|int $pembilang Nilai pembilang.
     * @param float|int $penyebut Nilai penyebut.
     * @param float|int $default Nilai default jika penyebut adalah nol. Default adalah 0.
     * @return float|int Hasil pembagian atau nilai default jika penyebut nol.
     */
    function pembagian($pembilang, $penyebut, $default = 0)
    {
        if ($penyebut == 0) {
            return $default;
        }

        return $pembilang / $penyebut;
    }
}

if (!function_exists('calculate_sisa')) {
    /**
     * Calculate the remaining (sisa) value, avoiding division by zero.
     *
     * @param float $pagu_sub_kegiatan
     * @param float $pagu_p
     * @return float
     */
    function calculate_sisa($pagu_sub_kegiatan, $pagu_p)
    {
        // Avoid division by zero by checking if $pagu_sub_kegiatan is not zero
        return $pagu_sub_kegiatan - ($pagu_p ?? 0);
    }
}

if (!function_exists('format_whatsapp')) {
    function format_whatsapp($phone)
    {
        // Hapus spasi dan karakter selain angka dan tanda "+"
        $phone = preg_replace('/\D/', '', $phone);

        // Periksa format awal nomor
        if (strpos($phone, '08') === 0) {
            $phone = "62" . substr($phone, 1);
        } elseif (strpos($phone, '+62') === 0) {
            $phone = str_replace("+62", "62", $phone);
        }

        return Str::of($phone)->trim();
    }
}

if (!function_exists('formatKodeAkun')) {
    function formatKodeAkun($kode)
    {
        $parts = explode('.', $kode);
        $formatted = [];

        foreach ($parts as $index => $part) {
            if ($index <= 1) {
                $formatted[] = $part;
            } elseif ($index <= 4) {
                $formatted[] = str_pad($part, 2, '0', STR_PAD_LEFT);
            } else {
                $formatted[] = str_pad($part, 4, '0', STR_PAD_LEFT);
            }
        }

        return implode('.', $formatted);
    }
}

if (!function_exists('getAksesInputSp2d')) {
    function getAksesInputSp2d()
    {
        $tahun = Session::get('tahun');
        $user = Auth::user(); 
        
        switch ($user->roles()->get()->toArray()[0]['skpd']) {
			case 'one':
            case 'arranged':
                $skpd = DB::table('master.skpd')
                        ->select('*')
                        ->join('public.userskpd as u', 'u.kodeskpd', 'skpd.kodeskpd')
                        ->where('skpd.tahun', $tahun)
                        ->where('u.iduser', Auth::user()->id)
                        ->where('sp2d_manual', true)
                        ->orderBy('skpd.kodeskpd', 'asc')
                        ->get();

				break;

			case 'all':

                $skpd = DB::table('master.skpd')
                        ->select('*')
                        ->where('skpd.tahun', $tahun)
                        ->orderBy('skpd.kodeskpd', 'asc')
                        ->get();

				break;

			default:

				$skpd = collect([]);
				break;
		}

		return $skpd;
    }
}

if (!function_exists('toPgDate')) {
    /**
     * Convert DD/MM/YYYY to YYYY-MM-DD for PostgreSQL
     *
     * @param string|null $date
     * @return string|null
     */
    function toPgDate($date)
    {
        if (empty($date)) {
            return null;
        }

        return date('Y-m-d', strtotime(str_replace('/', '-', trim($date))));
    }
}
