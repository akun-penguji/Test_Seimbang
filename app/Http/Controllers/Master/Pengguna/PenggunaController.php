<?php

namespace App\Http\Controllers\Master\Pengguna;

use Exception;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\AktivasiWhatsapp;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PenggunaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['whatsapp_aktivasi']);
        $this->middleware('Lockscreen')->except(['whatsapp_aktivasi']);

        $this->middleware('permission:master.pengguna', ['only' => ['index', 'data', 'getskpd', 'getprogram', 'getkegiatan', 'getsubkegiatan', 'level']]);
        $this->middleware('permission:master.pengguna.store', ['only' => ['store', 'add_tree_program_kegiatan']]);
        $this->middleware('permission:master.pengguna.update', ['only' => ['update', 'edit_tree_program_kegiatan']]);
        $this->middleware('permission:master.pengguna.destroy', ['only' => ['destroy']]);
        $this->middleware('permission:master.pengguna.detail', ['only' => ['detail']]);
    }

    // Load Filter atau Select option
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

    public function getprogram(Request $request)
    {
        $search = $request->get('q');
        $kodeskpd = $request->kodeskpd;

        $data = $this->program($kodeskpd);

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraiskpd, $search) !== false ||
                    stripos($item->kodeskpd, $search) !== false;
            });
        }

        $data = $data->map(function ($item) {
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

        $data = $this->kegiatan($kodeskpd, $kodebidang, $kodeprogram);

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraiskpd, $search) !== false ||
                    stripos($item->kodeskpd, $search) !== false;
            });
        }

        $data = $data->map(function ($item) {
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

        $data = $this->subkegiatan($kodeskpd, $kodebidang, $kodeprogram, $kodekegiatan);

        if ($search) {
            $data = $data->filter(function ($item) use ($search) {
                return stripos($item->uraiskpd, $search) !== false ||
                    stripos($item->kodeskpd, $search) !== false;
            });
        }

        $data = $data->map(function ($item) {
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

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Master Pengguna'         => null
        ]);

        return view('master.pengguna.index', compact('breadcrumb'));
    }

    // Validasi Action
    private function _actionPengguna($data)
    {
        $kode = encrypt($data->id);
    
        $menuItems = [
            [
                'icon'          => 'far fa-edit',
                'label'         => 'Ubah',
                'id_elemen'     => 'edit_pengguna_trigger',
                'permission'    => 'master.pengguna.update',
                'url_1'         => route('master.pengguna.update', $kode),
                'url_2'         => route('master.pengguna.detail', $kode)
            ],
            [
                'icon'          => 'fas fa-trash-alt',
                'label'         => 'Hapus',
                'id_elemen'     => 'delete_pengguna_trigger',
                'permission'    => 'master.pengguna.destroy',
                'url_1'         => route('master.pengguna.destroy', $kode),
                'url_2'         => ''
            ],
        ];
    
        $menuHtml = '<div class="badge-icon">
                <div class="dropdown d-inline-block">
                    <a class="nav-link dropdown-toggle arrow-none" id="dLabel3"
                        data-bs-toggle="dropdown" href="javascript:void(0)" role="button" aria-haspopup="false"
                        aria-expanded="false">
                        <i class="fa fa-ellipsis-h text-dark"></i>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="dLabel3">';
    
        $hasItems = false; // Menandai apakah ada item yang lolos izin
    
        foreach ($menuItems as $item) {
            if (auth()->user()->can($item['permission'])) {
                $hasItems = true;
                $menuHtml .= '<a class="dropdown-item" href="javascript:void(0)" id="' . $item['id_elemen'] . '" 
                    data-url_1="' . $item['url_1'] . '" data-url_2="' . $item['url_2'] . '" data-kode="' . $kode . '">
                    <b class="' . $item['icon'] . '"></b> ' . $item['label'] . '</a>';
            }
        }
    
        $menuHtml .= '</div>
                </div>
            </div>';
    
        // Jika tidak ada item yang lolos izin, dropdown tidak ditampilkan
        return $hasItems ? $menuHtml : '';
    }
    

    public function data(Request $request)
    {
        $akses_skema = Auth::user()->roles->pluck('akses_skema')[0];
        $tahun = Session::get('tahun');

        $where = collect([
            'role.id'               => $request->level,
            'us.kodeskpd'           => $request->kodeskpd,
            'uk.kodeprogram'        => $request->kodeprogram,
            'uk.kodekegiatan'       => $request->kodekegiatan,
            'uk.kodesubkegiatan'    => $request->kodesubkegiatan, 
        ])->filter()->all();

        $data = User::select(
                    'users.id',
                    'users.nama',
                    'users.username',
                    'users.email',
                    'users.whatsapp',
                    'users.whatsapp_verify_at',
                    'users.id',
                    'users.status',
                    'role.uraian as role',
                    'role.skpd as a_skpd',
                    'role.kegiatan as a_kegiatan',
                    DB::raw('JSONB_AGG(DISTINCT skpd.uraiskpd) AS skpd'),
                    DB::raw('count(uk.*) AS akses_kegiatan'),
                    'users.last_login'
                )
                ->leftJoin('public.model_has_roles as mhr', 'users.id', 'mhr.model_id')
                ->leftJoin('public.roles as role', 'role.id', 'mhr.role_id')
                ->leftJoin('public.userskpd as us', function ($join) use (&$tahun) {
                    $join->on('users.id', 'us.iduser');
                    $join->where('us.tahun', $tahun);
                })
                ->leftJoin('public.userkegiatan as uk', function ($join) use (&$tahun) {
                    $join->on('users.id', 'uk.iduser');
                    $join->where('uk.tahun', $tahun);
                })
                ->leftJoin('master.skpd', function ($join) {
                    $join->on('skpd.kodeskpd', 'us.kodeskpd');
                    $join->on('skpd.tahun', 'us.tahun');
                })
                ->whereNot('users.username', 'root')
                ->where('users.id', '!=', Auth::user()->id)
                ->whereIn('role.name', json_decode($akses_skema))
                ->whereIn('us.kodeskpd', $this->aksesKegiatan('skpd'))
                ->where($where)
                ->groupBy(
                    'users.id',
                    'users.nama',
                    'users.username',
                    'users.email',
                    'users.whatsapp',
                    'users.id',
                    'users.status',
                    'role.uraian',
                    'role.skpd',
                    'role.kegiatan'
                )
                ->orderByDesc('users.id');

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->get('search')['value']) {
                        $query->where(function ($q) use ($search) {
                            $q->where('users.nama', 'ilike', "%{$search}%")
                            ->orWhere('users.username', 'ilike', "%{$search}%")
                            ->orWhere('users.email', 'ilike', "%{$search}%")
                            ->orWhere('users.whatsapp', 'ilike', "%{$search}%")
                            ->orWhere('users.status', 'ilike', "%{$search}%")
                            ->orWhere('role.uraian', 'ilike', "%{$search}%");
                        });
                    }
                })
                ->addColumn('id', function ($row) {
                    return encrypt($row->id);
                })
                ->addColumn('foto', function ($row) {
                    return foto_profile_id($row->id);
                })
                ->addColumn('last_login', function ($row) {
                    return $row->last_login ? tgl_indo(date('Y-m-d-H-i-s', strtotime($row->last_login))) : null;
                })
                ->addColumn('last_login_human', function ($row) {
                    return Carbon::parse($row->last_login)->diffForHumans();
                })
                ->addColumn('akses_kegiatan', function ($row) {
                    if($row->a_kegiatan == 'all'){
                        return true;
                    }

                    return $row->akses_kegiatan > 0 ? true :false;
                })
                ->addColumn('skpd', function ($row) {
                    if($row->a_skpd == 'all'){
                        return 'Akses semua perangkat daerah';
                    }

                    return implode(", ", json_decode($row->skpd, true));
                })
                ->addColumn('status', function ($row) {
                    if ($row->status == 'aktif') {
                        return '<span class="text-success fw-bold font-monospace">AKTIF</span>';
                    } else if ($row->status == 'non_aktif') {
                        return '<span class="text-secondary fw-bold font-monospace">NON AKTIF</span>';
                    } else if ($row->status == 'blokir') {
                        return '<span class="text-danger fw-bold font-monospace">BLOCKIR</span>';
                    } else {
                        return '-';
                    }
                }) 
                ->addColumn('action', function ($row) {
                    return $this->_actionPengguna($row);
                })
                ->addColumn('tombol_aktivasi', function ($row) {
                    if($row->whatsapp && $row->whatsapp_verify_at == null){
                        return "<br><button type='button' id='kirim_aktivasi_whatsapp' class='btn btn-sm btn-success w-100'><i class='fas fa-paper-plane'></i> Kirim Kode Aktivasi</button>";
                    }else{
                        return "";
                    }
                })
                ->rawColumns(['action', 'status', 'tombol_aktivasi'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $tahun = Session::get('tahun');
        $levels = DB::table('public.roles')->get()->keyBy('id')->toArray();

        $validate = [
            'level'             => 'required|exists:roles,id',
            'email'             => 'nullable|email:dns|unique:users,email',
            'username'          => 'required|alpha_dash|unique:users',
            'password'          => 'required|min:6|same:confirmpassword',
            'confirmpassword'   => 'required|min:6',
            'nama'              => 'required',
            'phone'             => 'nullable',
            'whatsapp'          => 'nullable|unique:users,whatsapp',
        ];

        if (isset($levels[$request->level])) {
            $level = $levels[$request->level];

            if ($level->detailinfo) {
                $validate = array_merge($validate, [
                    'jabatan' => 'nullable',
                    'golongan' => 'nullable',
                    'alamat' => 'nullable',
                    $request->statuspns ? 'nip' : 'nik' => 'nullable|integer|digits:' . ($request->statuspns ? 18 : 16)
                ]);
            }

            if ($level->skpd !== 'all') {
                $validate['skpd'] = 'required';
            }
        }

        $request->validate($validate);

        DB::beginTransaction();
        try {
            $data = Arr::only($request->all(), ['email', 'nama', 'phone', 'alamat', 'jabatan', 'golongan']);
            $data['username'] = Str::of($request->username)->trim();
            $data['password'] = password_hash($request->password, PASSWORD_DEFAULT, ['cost' => 11]);
            $data['pns'] = $request->statuspns === 'on';
            $data['nip'] = $request->nip ?? null;
            $data['nik'] = $request->nik ?? null;
            $data['whatsapp'] = format_whatsapp($request->whatsapp) ?? null;
            $data['status'] = 'aktif';
            $data['created_at'] = now();
            $data['created_by'] = Auth::id();

            $user = User::create($data);

            DB::table('public.model_has_roles')->insert(['role_id' => $request->level, 'model_type' => 'App\Models\User', 'model_id' => $user->id]);

            if ($user) {
                DB::table('public.userskpd')->where('tahun', $tahun)->where('iduser', $user->id)->delete();
                DB::table('public.userkegiatan')->where('tahun', $tahun)->where('iduser', $user->id)->delete();

                if ($request->skpd && in_array($level->skpd, ['arranged', 'one'])) {
                    $skpdData = is_array($request->skpd) ? $request->skpd : [$request->skpd];
                    $skpdInsert = array_map(fn($skpd) => [
                        'tahun' => $tahun,
                        'iduser' => $user->id,
                        'kodeskpd' => $skpd
                    ], $skpdData);

                    DB::table('public.userskpd')->insert($skpdInsert);
                }

                if ($request->programkegiatan && $level->kegiatan === 'arranged') {
                    $kegiatanInsert = array_map(function ($kodeprogramkegiatan) use ($tahun, $user) {
                        [$kodeskpd, $kodebidangprogram, $kodekegiatan, $kodesubkegiatan] = explode('_', $kodeprogramkegiatan);
                        [$kodebidang, $kodeprogram] = explode('-', $kodebidangprogram);

                        return [
                            'tahun' => $tahun,
                            'iduser' => $user->id,
                            'kodeskpd' => $kodeskpd,
                            'kodebidang' => $kodebidang,
                            'kodeprogram' => $kodeprogram,
                            'kodekegiatan' => $kodekegiatan,
                            'kodesubkegiatan' => $kodesubkegiatan
                        ];
                    }, $request->programkegiatan);

                    DB::table('public.userkegiatan')->insert($kegiatanInsert);
                }
            }

            DB::commit();
            Artisan::call('cache:clear');

            return response()->json(['status' => 'success', 'message' => 'User berhasil ditambahkan']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => 'Data gagal disimpan']);
        }
    }

    public function update(Request $request, $id) 
    {
        $tahun = Session::get('tahun');
        $id = decrypt($id);

        $levels = DB::table('public.roles')->get()->keyBy('id')->toArray();

        $validate = [
            'level'             => 'required|exists:roles,id',
            'email'             => 'required|email:dns',
            'username'          => 'required|alpha_dash|unique:users,username,' . $id,
            'nama'              => 'required',
            'phone'             => 'nullable',
            'whatsapp'          => 'nullable|unique:users,whatsapp,' . $id,
            'status'            => 'required',
        ];

        if($request->password){
            $validate['password'] = 'required|min:6|same:confirmpassword';
            $validate['confirmpassword'] = 'min:6';
        }

        if (isset($levels[$request->level])) {
            $level = $levels[$request->level];

            if ($level->detailinfo) {
                $validate = array_merge($validate, [
                    'jabatan'       => 'nullable',
                    'golongan'      => 'nullable',
                    'alamat'        => 'nullable',
                    'nik_nip'       => 'nullable|integer|digits:' . ($request->statuspns ? 18 : 16)
                ]);
            }

            if ($level->skpd !== 'all') {
                $validate['skpd'] = 'required';
            }
        }

        $request->validate($validate);

        DB::beginTransaction();
        try {
            $pengguna = User::findOrFail($id);

            $data = Arr::only($request->all(), ['email', 'nama', 'phone', 'alamat', 'jabatan', 'golongan']);
            $data['username'] = Str::of($request->username)->trim();
            if($request->password){
                $data['password'] = password_hash($request->password, PASSWORD_DEFAULT, ['cost' => 11]);
            }
            $data['pns'] = $request->statuspns === 'on';
            if($request->statuspns){
                $data['nip'] = $request->nik_nip ?? null;
            }else{
                $data['nik'] = $request->nik_nip ?? null;
            }
            $data['whatsapp'] = format_whatsapp($request->whatsapp) ?? null;
            $data['status'] = $request->status;
            $data['updated_at'] = now();
            $data['updated_by'] = Auth::id();

            $pengguna->update($data);
            $pengguna->save();

            DB::table('public.model_has_roles')->where('model_id', $id)->delete();
            DB::table('public.model_has_roles')->insert(['role_id' => $request->level, 'model_type' => 'App\Models\User', 'model_id' => $id]);

            DB::table('public.userskpd')->where('tahun', $tahun)->where('iduser', $id)->delete();
            DB::table('public.userkegiatan')->where('tahun', $tahun)->where('iduser', $id)->delete();

            if ($request->skpd && in_array($level->skpd, ['arranged', 'one'])) {
                $skpdData = is_array($request->skpd) ? $request->skpd : [$request->skpd];
                $skpdInsert = array_map(fn($skpd) => [
                    'tahun' => $tahun,
                    'iduser' => $id,
                    'kodeskpd' => $skpd
                ], $skpdData);

                DB::table('public.userskpd')->insert($skpdInsert);
            }

            if ($request->programkegiatan && $level->kegiatan === 'arranged') {
                $kegiatanInsert = array_map(function ($kodeprogramkegiatan) use ($tahun, $id) {
                    [$kodeskpd, $kodebidangprogram, $kodekegiatan, $kodesubkegiatan] = explode('_', $kodeprogramkegiatan);
                    [$kodebidang, $kodeprogram] = explode('-', $kodebidangprogram);

                    return [
                        'tahun' => $tahun,
                        'iduser' => $id,
                        'kodeskpd' => $kodeskpd,
                        'kodebidang' => $kodebidang,
                        'kodeprogram' => $kodeprogram,
                        'kodekegiatan' => $kodekegiatan,
                        'kodesubkegiatan' => $kodesubkegiatan
                    ];
                }, $request->programkegiatan);

                DB::table('public.userkegiatan')->insert($kegiatanInsert);
            }

            DB::commit();
            Artisan::call('cache:clear');

            return response()->json(['status' => 'success', 'message' => 'User berhasil diubah']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => 'Data gagal diubah']);
        }
    }

    public function destroy(Request $request, $id) 
    {
        $id = decrypt($id);
        DB::beginTransaction();
		try {
            $user = User::findOrFail($id);
            $user->update(['deleted_by' => Auth::user()->id]);
            $user->delete();

			DB::commit();
            Artisan::call('cache:clear');

            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil dihapus'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal dihapus'
            ]);
		}
    }

    public function detail(Request $request, $id) 
    {
        $tahun = Session::get('tahun');
        $id = decrypt($id);

        try {
            $data = User::select(
                    'users.id',
                    'users.nama',
                    'users.username',
                    'users.email',
                    'users.phone',
                    'users.whatsapp',
                    'users.alamat',
                    'users.nik',
                    'users.nip',
                    'users.jabatan',
                    'users.golongan',
                    'users.pns',
                    'users.status',
                    'role.id as role_id',
                    'role.uraian as role',
                    'role.skpd as status_akses_skpd',
                    'role.kegiatan as status_akses_kegiatan',
                    'role.detailinfo',
                )
                ->selectRaw('JSONB_AGG(DISTINCT JSONB_BUILD_OBJECT(\'kodeskpd\', skpd.kodeskpd, \'uraiskpd\', skpd.uraiskpd)) AS skpd')
                ->leftJoin('public.model_has_roles as mhr', 'users.id', 'mhr.model_id')
                ->leftJoin('public.roles as role', 'role.id', 'mhr.role_id')
                ->leftJoin('public.userskpd as us', function ($join) use (&$tahun) {
                    $join->on('users.id', 'us.iduser');
                    $join->where('us.tahun', $tahun);
                })
                ->leftJoin('master.skpd', function ($join) {
                    $join->on('skpd.kodeskpd', 'us.kodeskpd');
                    $join->on('skpd.tahun', 'us.tahun');
                })
                ->whereNot('users.username', 'root')
                ->where('users.id', $id)
                ->groupBy(
                    'users.id',
                    'users.nama',
                    'users.username',
                    'users.email',
                    'users.whatsapp',
                    'users.id',
                    'users.status',
                    'role.id',
                    'role.uraian'
                )
                ->first();

            if ($data) {
                $data->kode = encrypt($data->id);
                    
                // Decode JSON dan filter elemen yang memiliki kodeskpd atau uraiskpd tidak null atau kosong
                $data->skpd = !empty($data->skpd) ? array_filter(json_decode($data->skpd, true), function ($item) {
                    return !empty($item['kodeskpd']) || !empty($item['uraiskpd']);
                }) : [];
                    
                unset($data->id);
            }
                

            return response()->json([
                'status'  => 'success',
                'message' => 'Data retrieved successfully',
                'data'    => $data
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan pada server.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function level()
    {
        try {
            $akses_skema = Auth::user()->roles->pluck('akses_skema')[0];
            $roles = Role::select('id', 'name', 'uraian', 'detailinfo', 'skpd')
                ->whereIn('name', json_decode($akses_skema))
                ->orderBy('id', 'asc')
                ->get();

            if ($roles->isEmpty()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data tidak ditemukan.',
                    'data'    => []
                ], 404);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Roles retrieved successfully',
                'data'    => $roles
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan pada server.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function add_tree_program_kegiatan(Request $request)
    {
        try {
            $kodeskpd = (array) $request->skpd;
            $tahun = session('tahun');

            if (empty($tahun)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Tahun tidak ditemukan dalam sesi.',
                    'data'    => []
                ], 400);
            }

            if (empty($kodeskpd)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'SKPD tidak boleh kosong.',
                    'data'    => []
                ], 400);
            }

            $data = DB::table(function ($query) use ($tahun, $kodeskpd) {
                $query->select(
                    DB::raw("s.kodeskpd as id"),
                    DB::raw("'#' as parent"),
                    DB::raw("concat(s.kodeskpd, ' - ', s.uraiskpd) as text"),
                    DB::raw("'icon-folder' as icon")
                )
                    ->from('master.skpd as s')
                    ->where('s.tahun', $tahun)
                    ->whereIn('s.kodeskpd', $kodeskpd)
                    ->unionAll(
                        DB::table('transaksi.kegiatan as k')
                            ->select(
                                DB::raw("case 
                                when k.kodesubkegiatan != '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram, '_', k.kodekegiatan, '_', k.kodesubkegiatan) 
                                when k.kodekegiatan != '' and k.kodesubkegiatan = '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram, '_', k.kodekegiatan) 
                                when k.kodeprogram != '' and k.kodekegiatan = '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram) 
                            end as id"),
                                DB::raw("case 
                                when k.kodesubkegiatan != '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram, '_', k.kodekegiatan) 
                                when k.kodekegiatan != '' and k.kodesubkegiatan = '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram) 
                                when k.kodeprogram != '' and k.kodekegiatan = '' then k.kodeskpd 
                            end as parent"),
                                DB::raw("case 
                                when k.kodesubkegiatan != '' then concat(k.kodesubkegiatan, ' - ', k.urai) 
                                when k.kodekegiatan != '' and k.kodesubkegiatan = '' then concat(k.kodekegiatan, ' - ', k.urai) 
                                when k.kodeprogram != '' and k.kodekegiatan = '' then concat(k.kodebidang, '-', k.kodeprogram, ' - ', k.urai) 
                            end as text"),
                                DB::raw("case 
                                when k.kodesubkegiatan != '' then 'icon-tag' 
                                when k.kodekegiatan != '' and k.kodesubkegiatan = '' then 'icon-folder' 
                                when k.kodeprogram != '' and k.kodekegiatan = '' then 'icon-folder' 
                            end as icon")
                            )
                            ->where('k.tahun', $tahun)
                            ->whereIn('k.kodeskpd', $kodeskpd)
                    );
            }, 'x')
                ->orderBy('x.id')
                ->orderBy('x.parent')
                ->get()
                ->map(function ($item) {
                    return [
                        'id'                => $item->id,
                        'parent'            => $item->parent,
                        'text'              => $item->text,
                        'icon'              => $item->icon,
                        'a_attr'            => [
                            'data-toggle'   => 'tooltip',
                            'title'         => $item->text
                        ]
                    ];
                });

            if ($data->isEmpty()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data tidak ditemukan.',
                    'data'    => []
                ], 404);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil diambil.',
                'data'    => $data
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan pada server.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function edit_tree_program_kegiatan(Request $request)
    {
        try {
            $kodeskpd = (array) $request->skpd;
            $tahun = session('tahun');
            $iduser = decrypt($request->iduser);

            if (empty($tahun)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Tahun tidak ditemukan dalam sesi.',
                    'data'    => []
                ], 400);
            }

            if (empty($kodeskpd)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'SKPD tidak boleh kosong.',
                    'data'    => []
                ], 400);
            }

            $data = DB::table(function ($query) use ($tahun, $kodeskpd, $iduser) {
                $query->select(
                    DB::raw("s.kodeskpd as id"),
                    DB::raw("'#' as parent"),
                    DB::raw("concat(s.kodeskpd, ' - ', s.uraiskpd) as text"),
                    DB::raw("'icon-folder' as icon"),
                    DB::raw("0 as selected")
                )
                    ->from('master.skpd as s')
                    ->where('s.tahun', $tahun)
                    ->whereIn('s.kodeskpd', $kodeskpd)
                    ->unionAll(
                        DB::table('transaksi.kegiatan as k')
                            ->select(
                                DB::raw("case 
                                    when k.kodesubkegiatan != '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram, '_', k.kodekegiatan, '_', k.kodesubkegiatan) 
                                    when k.kodekegiatan != '' and k.kodesubkegiatan = '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram, '_', k.kodekegiatan) 
                                    when k.kodeprogram != '' and k.kodekegiatan = '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram) 
                                end as id"),
                                DB::raw("case 
                                    when k.kodesubkegiatan != '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram, '_', k.kodekegiatan) 
                                    when k.kodekegiatan != '' and k.kodesubkegiatan = '' then concat(k.kodeskpd, '_', k.kodebidang, '-', k.kodeprogram) 
                                    when k.kodeprogram != '' and k.kodekegiatan = '' then k.kodeskpd 
                                end as parent"),
                                DB::raw("case 
                                    when k.kodesubkegiatan != '' then concat(k.kodesubkegiatan, ' - ', k.urai) 
                                    when k.kodekegiatan != '' and k.kodesubkegiatan = '' then concat(k.kodekegiatan, ' - ', k.urai) 
                                    when k.kodeprogram != '' and k.kodekegiatan = '' then concat(k.kodebidang, '-', k.kodeprogram, ' - ', k.urai) 
                                end as text"),
                                DB::raw("case 
                                    when k.kodesubkegiatan != '' then 'icon-tag' 
                                    when k.kodekegiatan != '' and k.kodesubkegiatan = '' then 'icon-folder' 
                                    when k.kodeprogram != '' and k.kodekegiatan = '' then 'icon-folder' 
                                end as icon"),
                                DB::raw("0 as selected")
                            )
                            ->where('k.tahun', $tahun)
                            ->whereIn('k.kodeskpd', $kodeskpd)
                    )
                    ->unionAll(
                        DB::table('public.userkegiatan as u')
                            ->join('transaksi.kegiatan as k2', function ($join) {
                                $join->on('k2.tahun', '=', 'u.tahun')
                                    ->on('k2.kodeskpd', '=', 'u.kodeskpd')
                                    ->on('k2.kodebidang', '=', 'u.kodebidang')
                                    ->on('k2.kodeprogram', '=', 'u.kodeprogram')
                                    ->on('k2.kodekegiatan', '=', 'u.kodekegiatan')
                                    ->on('k2.kodesubkegiatan', '=', 'u.kodesubkegiatan');
                            })
                            ->select(
                                DB::raw("concat(k2.kodeskpd, '_', k2.kodebidang, '-', k2.kodeprogram, '_', k2.kodekegiatan, '_', k2.kodesubkegiatan) as id"),
                                DB::raw("concat(k2.kodeskpd, '_', k2.kodebidang, '-', k2.kodeprogram, '_', k2.kodekegiatan) as parent"),
                                DB::raw("concat(k2.kodesubkegiatan, ' - ', k2.urai) as text"),
                                DB::raw("'icon-tag' as icon"),
                                DB::raw("1 as selected")
                            )
                            ->where('u.tahun', $tahun)
                            ->where('u.iduser', $iduser)
                    );
            }, 'x')
                ->orderBy('x.id')
                ->orderBy('x.parent')
                ->get()
                ->groupBy('id') // Grupkan berdasarkan ID
                ->map(function ($items) {
                    // Pilih item dengan selected = 1 jika ada, jika tidak ambil yang pertama
                    $selectedItem = $items->where('selected', 1)->first() ?? $items->first();
                
                    // Menentukan state
                    $state = ['selected' => $selectedItem->selected == 1];
                
                    return [
                        'id'     => $selectedItem->id,
                        'parent' => $selectedItem->parent,
                        'text'   => $selectedItem->text,
                        'icon'   => $selectedItem->icon,
                        'state'  => $state, // Menambahkan state
                        'a_attr' => [
                            'data-toggle' => 'tooltip',
                            'title'       => $selectedItem->text
                        ]
                    ];
                })
                ->values(); // Menghapus indeks array yang tidak diperlukan
            
            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil diambil.',
                'data'    => $data
            ], 200);
            

            if ($data->isEmpty()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data tidak ditemukan.',
                    'data'    => []
                ], 404);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil diambil.',
                'data'    => $data
            ], 200);
        } catch (Exception $e) {

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan pada server.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function kirimAktivasiWhatsapp(Request $request)
    {
        try {
            $userId = decrypt($request->kode);
            $user = User::findOrFail($userId);

            $validityPeriod = env('VALIDITY_ACTIVATION_WHATSAPP'); // dalam menit
            $expiredAt = now()->addMinutes((int)$validityPeriod);

            DB::beginTransaction();

            $aktivasi = AktivasiWhatsapp::create([
                'user_id'   => $user->id,
                'valid'     => true,
                'validity'  => $validityPeriod,
                'created_at'=> now(),
                'expired_at'=> $expiredAt,
            ]);

            $url = route('whatsapp.aktivasi', $aktivasi->id);
            $konten = "*Aktivasi Akun — " . config('app.name') . "*\n"
                        . "Halo {$user->nama},\n\n"
                        . "Silakan aktifkan akun Anda melalui tautan berikut:\n"
                        . "{$url}\n\n"
                        . "_Jika tautan tidak bisa diklik, salin & tempel ke browser._\n"
                        . "_Jangan bagikan tautan ini ke siapa pun._";

            $this->sendWhatsappMessage($user->whatsapp, $konten);

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Aktivasi WhatsApp berhasil dikirim.'], 200);
        } catch (DecryptException $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Kode aktivasi tidak valid.'], 400);
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Pengguna tidak ditemukan.'], 404);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan saat mengirim aktivasi.'], 500);
        }
    } 
    
    public function whatsapp_aktivasi(Request $request, $payload)
    {
        $aktivasi = AktivasiWhatsapp::findOrFail($payload);
        $user = User::findOrFail($aktivasi->user_id);

        if (!$aktivasi->valid) {
            abort(419, 'Link aktivasi telah kadaluarsa.');
        }

        if (now()->greaterThan($aktivasi->expired_at)) {
            $aktivasi->update(['valid' => false]);
            abort(419, 'Link aktivasi telah kadaluarsa.');
        }

        $aktivasi->update(['valid' => false]);
        $user->update(['whatsapp_verify_at' => now()]);

        return view('master.pengguna.aktivasi.index', compact('user'));
    }
}
