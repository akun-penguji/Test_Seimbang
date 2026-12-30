<?php

namespace App\Http\Controllers\Pekerjaan\KontrolPagu;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class KontrolPaguController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Kontrol Penggunaan Pagu'         => null
        ]);
        
        $tahun = Session::get('tahun') ?? date('Y');
        $path = "kontrol_pagu/{$tahun}/subkegiatan_paket_summary.json";
        $last_update = null;
        if (Storage::disk('micro-data')->exists($path)) {
            $json = Storage::disk('micro-data')->get($path);
            $decoded = json_decode($json, true);
            $last_update = $decoded['last_update'] ?? \Carbon\Carbon::createFromTimestamp(Storage::disk('micro-data')->lastModified($path))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i:s') . ' WIB';
        }

        return view('pekerjaan.kontrol_pagu.index', compact('breadcrumb', 'last_update'));
    }

    // Load Filter atau Select option
    public function getskpd(Request $request)
    {
        $search = $request->get('q');
        $data = $this->skpd();

        $induk_skpds = $data->filter(function($item) {
            return substr($item->kodeskpd, -4) === '0000';
        })->pluck('kodeskpd')->toArray();

        if (count($induk_skpds) > 0) {
            $tahun = Session::get('tahun');
            $all_skpd = collect(DB::select("select * from public.status_pemaketan_kegiatan_0(?) s join master.skpd ms on s.kodeskpd = ms.kodeskpd where ms.tahun = ?", [$tahun, $tahun]));
            
            foreach ($induk_skpds as $induk) {
                $prefix = substr($induk, 0, -4);
                $subs = $all_skpd->filter(function($item) use ($prefix, $induk) {
                    return substr($item->kodeskpd, 0, -4) === $prefix && $item->kodeskpd !== $induk;
                });
                $data = $data->merge($subs);
            }
            $data = $data->unique('kodeskpd');
        }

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

    public function getprogram(Request $request)
    {
        $search = $request->get('q');
        $kodeskpd = $request->kodeskpd;

        $induk = $kodeskpd ? substr($kodeskpd, 0, -4) . '0000' : '';
        $aksesSKPD = $this->aksesKegiatan('skpd')->toArray();

        if ($kodeskpd && substr($kodeskpd, -4) !== '0000' && in_array($induk, $aksesSKPD)) {
            $tahun = Session::get('tahun');
            $data = collect(DB::select("select * from public.status_pemaketan_kegiatan_1(?, ?)", [$tahun, $kodeskpd]));
        } else {
            $data = $this->program($kodeskpd);
        }

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraiprogram, $search) !== false || 
                       stripos($item->kodeprogram, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'kodeskpd'          => $item->kodeskpd,
                'kodebidang'        => $item->kodebidang,
                'kodeprogram'       => $item->kodeprogram,
                'uraiprogram'       => $item->uraiprogram
            ];
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function getkegiatan(Request $request)
    {
        $search = $request->get('q');
        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;

        $induk = $kodeskpd ? substr($kodeskpd, 0, -4) . '0000' : '';
        $aksesSKPD = $this->aksesKegiatan('skpd')->toArray();

        if ($kodeskpd && substr($kodeskpd, -4) !== '0000' && in_array($induk, $aksesSKPD)) {
            $tahun = Session::get('tahun');
            $data = collect(DB::select("select * from public.status_pemaketan_kegiatan_2(?, ?, ?, ?)", [$tahun, $kodeskpd, $kodebidang, $kodeprogram]));
        } else {
            $data = $this->kegiatan($kodeskpd, $kodebidang, $kodeprogram);
        }

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraikegiatan, $search) !== false || 
                       stripos($item->kodekegiatan, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'kodeskpd'          => $item->kodeskpd,
                'kodebidang'        => $item->kodebidang,
                'kodeprogram'       => $item->kodeprogram,
                'kodekegiatan'      => $item->kodekegiatan,
                'uraikegiatan'      => $item->uraikegiatan
            ];
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function getsubkegiatan(Request $request)
    {
        $search = $request->get('q');
        $kodeskpd = $request->kodeskpd;
        $kodebidang = $request->kodebidang;
        $kodeprogram = $request->kodeprogram;
        $kodekegiatan = $request->kodekegiatan;

        $induk = $kodeskpd ? substr($kodeskpd, 0, -4) . '0000' : '';
        $aksesSKPD = $this->aksesKegiatan('skpd')->toArray();

        if ($kodeskpd && substr($kodeskpd, -4) !== '0000' && in_array($induk, $aksesSKPD)) {
            $tahun = Session::get('tahun');
            $data = collect(DB::select("select * from public.status_pemaketan_kegiatan_3(?, ?, ?, ?, ?)", [$tahun, $kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan]));
        } else {
            $data = $this->subkegiatan($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan);
        }

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraisubkegiatan, $search) !== false || 
                       stripos($item->kodesubkegiatan, $search) !== false;
            });
        }

        $data = $data->map(function($item){
            return [
                'kodeskpd'          => $item->kodeskpd,
                'kodebidang'        => $item->kodebidang,
                'kodeprogram'       => $item->kodeprogram,
                'kodekegiatan'      => $item->kodekegiatan,
                'kodesubkegiatan'   => $item->kodesubkegiatan,
                'uraisubkegiatan'   => $item->uraisubkegiatan
            ];
        });

        return response()->json([
            'status'    => 'success',
            'message'   => 'Data retrieved successfully',
            'data'      => $data,
        ]);
    }

    // public function subkegiatanPaketSummary(Request $request)
    // {
    //     $tahun = Session::get('tahun');

    //     $fil_skpd = $request->kodeskpd ?? null;
    //     $fil_program = $request->kodeprogram ?? null;
    //     $fil_kegiatan = $request->kodekegiatan ?? null;
    //     $fil_sub = $request->kodesubkegiatan ?? null;

    //     // FILTER akses berdasarkan user
    //     $aksesSKPD      = $this->aksesKegiatan('skpd');
    //     $aksesProgram   = $this->aksesKegiatan('program');
    //     $aksesKegiatan  = $this->aksesKegiatan('kegiatan');
    //     $aksesSub       = $this->aksesKegiatan('subkegiatan');

    //     $skpds = DB::select(
    //         "SELECT * FROM public.status_pemaketan_kegiatan_0(?)",
    //         [$tahun]
    //     );

    //     $skpds = collect($skpds)->whereIn('kodeskpd', $aksesSKPD);

    //     $result = [];
    //     $no1 = 1;

    //     foreach ($skpds as $skpd) {

    //         // FILTER SKPD
    //         if ($fil_skpd && $skpd->kodeskpd != $fil_skpd) continue;

    //         $programs = DB::select(
    //             "SELECT * FROM public.status_pemaketan_kegiatan_1(?, ?)",
    //             [$tahun, $skpd->kodeskpd]
    //         );

    //         $programs = collect($programs)->whereIn('kodeprogram', $aksesProgram);

    //         $programArr = [];
    //         $no2 = 1;

    //         foreach ($programs as $program) {

    //             // FILTER PROGRAM
    //             if ($fil_program && $program->kodeprogram != $fil_program) continue;

    //             $kegiatans = DB::select(
    //                 "SELECT * FROM public.status_pemaketan_kegiatan_2(?, ?, ?, ?)",
    //                 [
    //                     $tahun,
    //                     $program->kodeskpd,
    //                     $program->kodebidang,
    //                     $program->kodeprogram
    //                 ]
    //             );

    //             $kegiatans = collect($kegiatans)->whereIn('kodekegiatan', $aksesKegiatan);

    //             $kegiatanArr = [];
    //             $no3 = 1;

    //             foreach ($kegiatans as $kegiatan) {

    //                 // FILTER KEGIATAN
    //                 if ($fil_kegiatan && $kegiatan->kodekegiatan != $fil_kegiatan) continue;

    //                 $subkegiatans = DB::select(
    //                     "SELECT * FROM public.status_pemaketan_kegiatan_3(?, ?, ?, ?, ?)",
    //                     [
    //                         $tahun,
    //                         $kegiatan->kodeskpd,
    //                         $kegiatan->kodebidang,
    //                         $kegiatan->kodeprogram,
    //                         $kegiatan->kodekegiatan
    //                     ]
    //                 );

    //                 $subkegiatans = collect($subkegiatans)->whereIn('kodesubkegiatan', $aksesSub);

    //                 $subArr = [];
    //                 $no4 = 1;

    //                 foreach ($subkegiatans as $sub) {

    //                     // FILTER SUB
    //                     if ($fil_sub && $sub->kodesubkegiatan != $fil_sub) continue;

    //                     $subArr[] = [
    //                         'level'       => 4,
    //                         'nomor'       => $no4++,
    //                         'tahun'       => $tahun,
    //                         'kode'        => $sub->kodesubkegiatan,
    //                         'uraian'      => $sub->uraisubkegiatan,
    //                         'pagu'        => (float) $sub->pagu,
    //                         'jumlahpaket' => (int) $sub->jumlahpaket,
    //                         'pagupaket'   => (float) $sub->pagupaket,
    //                         'sisa'        => (float) $sub->sisa,
    //                     ];
    //                 }

    //                 // Skip KEGIATAN kalau tidak ada anak setelah filter
    //                 if (empty($subArr) && $fil_sub) continue;

    //                 $kegiatanArr[] = [
    //                     'level'       => 3,
    //                     'nomor'       => $no3++,
    //                     'tahun'       => $tahun,
    //                     'kode'        => $kegiatan->kodekegiatan,
    //                     'uraian'      => $kegiatan->uraikegiatan,
    //                     'pagu'        => (float) $kegiatan->pagu,
    //                     'jumlahpaket' => (int) $kegiatan->jumlahpaket,
    //                     'pagupaket'   => (float) $kegiatan->pagupaket,
    //                     'sisa'        => (float) $kegiatan->sisa,
    //                     'children'    => $subArr
    //                 ];
    //             }

    //             if (empty($kegiatanArr) && $fil_kegiatan) continue;

    //             $programArr[] = [
    //                 'level'       => 2,
    //                 'nomor'       => $no2++,
    //                 'tahun'       => $tahun,
    //                 'kode'        => $program->kodeprogram,
    //                 'uraian'      => $program->uraiprogram,
    //                 'pagu'        => (float) $program->pagu,
    //                 'jumlahpaket' => (int) $program->jumlahpaket,
    //                 'pagupaket'   => (float) $program->pagupaket,
    //                 'sisa'        => (float) $program->sisa,
    //                 'children'    => $kegiatanArr
    //             ];
    //         }

    //         if (empty($programArr) && $fil_program) continue;

    //         $result[] = [
    //             'level'       => 1,
    //             'nomor'       => $no1++,
    //             'tahun'       => $tahun,
    //             'kode'        => $skpd->kodeskpd,
    //             'uraian'      => $skpd->uraiskpd,
    //             'pagu'        => (float) $skpd->pagu,
    //             'jumlahpaket' => (int) $skpd->jumlahpaket,
    //             'pagupaket'   => (float) $skpd->pagupaket,
    //             'sisa'        => (float) $skpd->sisa,
    //             'children'    => $programArr
    //         ];
    //     }

    //     return Datatables::of($result)->make(true);
    // }

    public function subkegiatanPaketSummary(Request $request)
    {
        $tahun = Session::get('tahun');

        $fil_skpd       = $request->kodeskpd ?? null;
        $fil_program    = $request->kodeprogram ?? null;
        $fil_kegiatan   = $request->kodekegiatan ?? null;
        $fil_sub        = $request->kodesubkegiatan ?? null;

        $aksesSKPD     = $this->aksesKegiatan('skpd')->toArray();
        $aksesProgram  = $this->aksesKegiatan('program')->toArray();
        $aksesKegiatan = $this->aksesKegiatan('kegiatan')->toArray();
        $aksesSub      = $this->aksesKegiatan('subkegiatan')->toArray();

        $path = "kontrol_pagu/{$tahun}/subkegiatan_paket_summary.json";

        if (!Storage::disk('micro-data')->exists($path)) {
            return DataTables::of([])->make(true);
        }

        $json = Storage::disk('micro-data')->get($path);
        $decoded = json_decode($json, true);
        $data = collect($decoded['data'] ?? $decoded);

        $induk_skpds = array_filter($aksesSKPD, function($k) { return substr($k, -4) === '0000'; });
        $induk_prefixes = array_map(function($k) { return substr($k, 0, -4); }, $induk_skpds);

        if (!empty($induk_prefixes)) {
            foreach ($data as $skpd) {
                $is_child = false;
                foreach ($induk_prefixes as $prefix) {
                    if (substr($skpd['kode'], 0, -4) === $prefix) {
                        $is_child = true;
                        break;
                    }
                }
                
                if ($is_child) {
                    $aksesSKPD[] = $skpd['kode'];
                    foreach ($skpd['children'] ?? [] as $program) {
                        $aksesProgram[] = $program['kode'];
                        foreach ($program['children'] ?? [] as $kegiatan) {
                            $aksesKegiatan[] = $kegiatan['kode'];
                            foreach ($kegiatan['children'] ?? [] as $sub) {
                                $aksesSub[] = $sub['kode'];
                            }
                        }
                    }
                }
            }
        }

        $result = [];
        $no1 = 1;

        foreach ($data as $skpd) {

            if (!in_array($skpd['kode'], $aksesSKPD)) continue;
            if ($fil_skpd && $skpd['kode'] !== $fil_skpd) continue;

            $programArr = [];
            $no2 = 1;

            foreach ($skpd['children'] ?? [] as $program) {

                if (!in_array($program['kode'], $aksesProgram)) continue;
                if ($fil_program && $program['kode'] !== $fil_program) continue;

                $kegiatanArr = [];
                $no3 = 1;

                foreach ($program['children'] ?? [] as $kegiatan) {

                    if (!in_array($kegiatan['kode'], $aksesKegiatan)) continue;
                    if ($fil_kegiatan && $kegiatan['kode'] !== $fil_kegiatan) continue;

                    $subArr = [];
                    $no4 = 1;

                    foreach ($kegiatan['children'] ?? [] as $sub) {

                        if (!in_array($sub['kode'], $aksesSub)) continue;
                        if ($fil_sub && $sub['kode'] !== $fil_sub) continue;

                        $sub['nomor'] = $no4++;
                        $subArr[] = $sub;
                    }

                    if (empty($subArr) && $fil_sub) continue;

                    $kegiatan['nomor']    = $no3++;
                    $kegiatan['children'] = $subArr;
                    $kegiatanArr[] = $kegiatan;
                }

                if (empty($kegiatanArr) && $fil_kegiatan) continue;

                $program['nomor']    = $no2++;
                $program['children'] = $kegiatanArr;
                $programArr[] = $program;
            }

            if (empty($programArr) && $fil_program) continue;

            $skpd['nomor']    = $no1++;
            $skpd['children'] = $programArr;
            $result[] = $skpd;
        }

        return DataTables::of($result)->make(true);
    }

    public function cetakPdf(Request $request)
    {
        $tahun = Session::get('tahun');

        $fil_skpd       = $request->kodeskpd ?? null;
        $fil_program    = $request->kodeprogram ?? null;
        $fil_kegiatan   = $request->kodekegiatan ?? null;
        $fil_sub        = $request->kodesubkegiatan ?? null;

        $aksesSKPD     = $this->aksesKegiatan('skpd')->toArray();
        $aksesProgram  = $this->aksesKegiatan('program')->toArray();
        $aksesKegiatan = $this->aksesKegiatan('kegiatan')->toArray();
        $aksesSub      = $this->aksesKegiatan('subkegiatan')->toArray();

        $path = "kontrol_pagu/{$tahun}/subkegiatan_paket_summary.json";
        $last_update = null;

        if (!Storage::disk('micro-data')->exists($path)) {
            $result = [];
        } else {
            $json = Storage::disk('micro-data')->get($path);
            $decoded = json_decode($json, true);
            $last_update = $decoded['last_update'] ?? \Carbon\Carbon::createFromTimestamp(Storage::disk('micro-data')->lastModified($path))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i:s') . ' WIB';
            $data = collect($decoded['data'] ?? $decoded);

            $induk_skpds = array_filter($aksesSKPD, function($k) { return substr($k, -4) === '0000'; });
            $induk_prefixes = array_map(function($k) { return substr($k, 0, -4); }, $induk_skpds);

            if (!empty($induk_prefixes)) {
                foreach ($data as $skpd) {
                    $is_child = false;
                    foreach ($induk_prefixes as $prefix) {
                        if (substr($skpd['kode'], 0, -4) === $prefix) {
                            $is_child = true;
                            break;
                        }
                    }
                    
                    if ($is_child) {
                        $aksesSKPD[] = $skpd['kode'];
                        foreach ($skpd['children'] ?? [] as $program) {
                            $aksesProgram[] = $program['kode'];
                            foreach ($program['children'] ?? [] as $kegiatan) {
                                $aksesKegiatan[] = $kegiatan['kode'];
                                foreach ($kegiatan['children'] ?? [] as $sub) {
                                    $aksesSub[] = $sub['kode'];
                                }
                            }
                        }
                    }
                }
            }

            $nama_skpd        = 'Semua SKPD';
            $nama_program     = 'Semua Program';
            $nama_kegiatan    = 'Semua Kegiatan';
            $nama_subkegiatan = 'Semua Sub Kegiatan';

            $result = [];
            $no1 = 1;

            foreach ($data as $skpd) {

                if (!in_array($skpd['kode'], $aksesSKPD)) continue;
                if ($fil_skpd && $skpd['kode'] !== $fil_skpd) continue;
                if ($fil_skpd && $skpd['kode'] === $fil_skpd) $nama_skpd = $skpd['kode'] . ' - ' . $skpd['uraian'];

                $programArr = [];
                $no2 = 1;

                foreach ($skpd['children'] ?? [] as $program) {

                    if (!in_array($program['kode'], $aksesProgram)) continue;
                    if ($fil_program && $program['kode'] !== $fil_program) continue;
                    if ($fil_program && $program['kode'] === $fil_program) $nama_program = $program['kode'] . ' - ' . $program['uraian'];

                    $kegiatanArr = [];
                    $no3 = 1;

                    foreach ($program['children'] ?? [] as $kegiatan) {

                        if (!in_array($kegiatan['kode'], $aksesKegiatan)) continue;
                        if ($fil_kegiatan && $kegiatan['kode'] !== $fil_kegiatan) continue;
                        if ($fil_kegiatan && $kegiatan['kode'] === $fil_kegiatan) $nama_kegiatan = $kegiatan['kode'] . ' - ' . $kegiatan['uraian'];

                        $subArr = [];
                        $no4 = 1;

                        foreach ($kegiatan['children'] ?? [] as $sub) {

                            if (!in_array($sub['kode'], $aksesSub)) continue;
                            if ($fil_sub && $sub['kode'] !== $fil_sub) continue;
                            if ($fil_sub && $sub['kode'] === $fil_sub) $nama_subkegiatan = $sub['kode'] . ' - ' . $sub['uraian'];

                            $sub['nomor'] = $no4++;
                            $subArr[] = $sub;
                        }

                        if (empty($subArr) && $fil_sub) continue;

                        $kegiatan['nomor']    = $no3++;
                        $kegiatan['children'] = $subArr;
                        $kegiatanArr[] = $kegiatan;
                    }

                    if (empty($kegiatanArr) && $fil_kegiatan) continue;

                    $program['nomor']    = $no2++;
                    $program['children'] = $kegiatanArr;
                    $programArr[] = $program;
                }

                if (empty($programArr) && $fil_program) continue;

                $skpd['nomor']    = $no1++;
                $skpd['children'] = $programArr;
                $result[] = $skpd;
            }
        }

        return view('pekerjaan.kontrol_pagu.cetak_pdf', compact('result', 'last_update', 'tahun', 'nama_skpd', 'nama_program', 'nama_kegiatan', 'nama_subkegiatan'));
    }
}
