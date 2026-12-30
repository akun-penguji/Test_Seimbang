<?php

namespace App\Http\Controllers\Master\Menu;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen');

        $this->middleware('permission:master.menu', ['only' => ['index', 'data', 'level', 'parent', 'label', 'icon']]);
        $this->middleware('permission:master.menu.store', ['only' => ['store']]);
        $this->middleware('permission:master.menu.update', ['only' => ['update', 'status']]);
        $this->middleware('permission:master.menu.destroy', ['only' => ['destroy']]);
        $this->middleware('permission:master.menu.one', ['only' => ['menuOne']]);
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb('Managemen Menu');
        return view('master.menu.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $menus = Permission::select('permissions.*', 'l.urai as urai_label')->with([
            'children' => function ($query) {
                $query->select('permissions.*', 'l.urai as urai_label');
                $query->leftJoin('public.label as l', 'l.id', 'permissions.label');
            },
            'children.children' => function ($query) {
                $query->select('permissions.*', 'l.urai as urai_label');
                $query->leftJoin('public.label as l', 'l.id', 'permissions.label');
            }
        ])->where('parent_id', 0)
            ->leftJoin('public.label as l', 'l.id', 'permissions.label')
            ->where('is_delete', false)
            ->whereNotIn('permissions.id', [3, 26, 27, 28, 29, 30])
            ->orderBy('l.urut', 'asc')
            ->orderBy('urut', 'asc')
            ->get();

        $result = [];
        $no_parent = 0;

        foreach ($menus as $parent) {
            $role = $this->_permissionRole($parent->id);
            $no_parent++;
            $no_child = 0;
            $data = [
                'no_p'              => $no_parent,
                'no_c'              => '',
                'no_sc'             => '',
                'id'                => $parent->id,
                'parent_id'         => $parent->parent_id,
                'name'              => $parent->name,
                'display_name'      => $parent->display_name,
                'description'       => $parent->description,
                'is_menu'           => $parent->is_menu,
                'is_link'           => $parent->is_link,
                'action_status'     => $parent->action,
                'urut'              => $parent->urut,
                'is_delete'         => $parent->is_delete,
                'is_aktif'          => $parent->is_aktif,
                'icon'              => $parent->icon,
                'role'              => $role,
                'label'             => Str::upper($parent->urai_label)
            ];
            array_push($result, $data);
            foreach ($parent->children as $child) {
                $role = $this->_permissionRole($child->id);
                $no_child++;
                $no_subchild = 0;
                $data = [
                    'no_p'              => '',
                    'no_c'              => $no_child,
                    'no_sc'             => '',
                    'id'                => $child->id,
                    'parent_id'         => $child->parent_id,
                    'name'              => $child->name,
                    'display_name'      => $child->display_name,
                    'description'       => $child->description,
                    'is_menu'           => $child->is_menu,
                    'is_link'           => $child->is_link,
                    'action_status'     => $child->action,
                    'urut'              => $child->urut,
                    'is_delete'         => $child->is_delete,
                    'is_aktif'          => $child->is_aktif,
                    'icon'              => $parent->icon,
                    'role'              => $role,
                    'label'             => Str::upper($parent->urai_label)
                ];
                array_push($result, $data);

                foreach ($child->children as $subchild) {
                    $role = $this->_permissionRole($subchild->id);
                    $no_subchild++;
                    $data = [
                        'no_p'              => '',
                        'no_c'              => '',
                        'no_sc'             => $no_subchild,
                        'id'                => $subchild->id,
                        'parent_id'         => $subchild->parent_id,
                        'name'              => $subchild->name,
                        'display_name'      => $subchild->display_name,
                        'description'       => $subchild->description,
                        'is_menu'           => $subchild->is_menu,
                        'is_link'           => $subchild->is_link,
                        'action_status'     => $subchild->action,
                        'urut'              => $subchild->urut,
                        'is_delete'         => $subchild->is_delete,
                        'is_aktif'          => $subchild->is_aktif,
                        'icon'              => $child->icon,
                        'role'              => $role,
                        'label'             => Str::upper($parent->urai_label)
                    ];
                    array_push($result, $data);
                }
            }
        }

        if ($request->ajax()) {
            return Datatables::of($result)->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row['id']);
                })
                ->addColumn('action', function ($row) {
                    $route_update = route('master.menu.update', encrypt($row['id']));
                    $route_delete = route('master.menu.destroy', encrypt($row['id']));
                    $btn = '';

                    if (Auth::user()->can('master.menu.update')) {
                        $btn .= '<a href="javascript:void(0)" class="btn btn-warning btn-sm" id="ubah_menu" title="Ubah" data-toggle="tooltip" data-placement="top" data-url="' . $route_update . '"><i class="fa fa-edit"></i></a>';
                    }

                    if (Auth::user()->can('master.menu.destroy')) {
                        $btn .= ' <a href="javascript:void(0)" class="btn btn-danger btn-sm" id="hapus_menu" title="Hapus" data-toggle="tooltip" data-placement="top" data-url="' . $route_delete . '"><i class="fa fa-trash"></i></a> ';
                    }

                    return $btn;
                })
                ->addColumn('url', function ($row) {
                    if (isset($row['action_status']) && $row['action_status'] == 1) {
                        return ''; // Jangan tampilkan link untuk aksi
                    }

                    if (Route::has($row['name'])) {
                        try {
                            return '<a class="badge bg-soft-success" href="' . route($row['name']) . '"><i class="fa fa-link"></i> Link</a>';
                        } catch (\Exception $e) {
                            $routeObj = Route::getRoutes()->getByName($row['name']);
                            $uri = $routeObj ? '/' . $routeObj->uri() : $row['name'];
                            return '<span class="badge bg-soft-secondary"><i class="fa fa-code"></i> ' . $uri . '</span>';
                        }
                    } else {
                        return '<span class="text-danger">Route tidak valid</span>';
                    }
                })
                ->addColumn('is_menu', function ($row) {
                    $checked = $row['is_menu'] == true ? 'checked' : '';
                    return '<div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" ' . $checked . ' type="checkbox" value="' . $row['is_menu'] . '" id="cb_ismenu">
                            </div>';
                })
                ->addColumn('is_link', function ($row) {
                    $checked = $row['is_link'] == true ? 'checked' : '';
                    return '<div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" ' . $checked . ' type="checkbox" value="' . $row['is_link'] . '" id="cb_islink">
                            </div>';
                })
                ->addColumn('is_aktif', function ($row) {
                    $checked = $row['is_aktif'] == true ? 'checked' : '';
                    return '<div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" ' . $checked . ' type="checkbox" value="' . $row['is_aktif'] . '" id="cb_isactive">
                            </div>';
                })
                ->addColumn('action_status', function ($row) {
                    $checked = $row['action_status'] == true ? 'checked' : '';
                    return '<div class="form-check d-flex justify-content-center">
                                <input class="form-check-input" ' . $checked . ' type="checkbox" value="' . $row['action_status'] . '" id="cb_isaction">
                            </div>';
                })
                ->rawColumns(['url', 'action', 'is_menu', 'is_link', 'is_aktif', 'action_status'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'label'                => 'required',
            'nama'                 => 'required'
        ]);

        DB::beginTransaction();
        try {
            $label_id = $request->label;
            if (!is_numeric($label_id)) {
                // Cek apakah label dengan nama tersebut sudah ada
                $existing_label = DB::table('public.label')
                    ->where(DB::raw('lower(urai)'), strtolower($label_id))
                    ->first();

                if ($existing_label) {
                    $label_id = $existing_label->id;
                } else {
                    $maxUrut = DB::table('public.label')->max('urut');
                    $label_id = DB::table('public.label')->insertGetId([
                        'urai' => $label_id,
                        'status' => 1,
                        'urut' => $maxUrut ? $maxUrut + 1 : 1,
                    ]);
                }
            }

            $data = [
                'urut'          => $request->no_urut,
                'guard_name'    => 'web',
                'parent_id'     => $request->parent ? $request->parent : 0,
                'display_name'  => $request->nama,
                'description'   => $request->deskripsi,
                'is_aktif'      => $request->isactive == 'on' ? 1 : 0,
                'name'          => $request->route,
                'is_delete'     => 0,
                'icon'          => $request->icon,
                'is_menu'       => $request->is_menu == 'on' ? 1 : 0,
                'is_link'       => $request->is_link == 'on' ? 1 : 0,
                'action'        => $request->is_action == 'on' ? 1 : 0,
                'created_at'    => date('Y-m-d H:i:s'),
                'created_by'    => Auth::user()->fullname,
                'label'         => $label_id
            ];

            if ($request->parent) {
                if (Route::has($request->route)) {
                    $id = DB::table('permissions')->insertGetId($data);

                    foreach ($request->role as $key => $value) {
                        DB::table('role_has_permissions')->insert(
                            [
                                'permission_id'         => $id,
                                'role_id'               => $value
                            ]
                        );
                    }
                } else {
                    return response()->json([
                        'status'    => 'error',
                        'toast'     => 'Route tidak valid Ditambahkan'
                    ]);
                }
            } else {
                $id = Permission::create($data)->id;
                foreach ($request->role as $key => $value) {
                    DB::table('role_has_permissions')->insert(
                        [
                            'permission_id'         => $id,
                            'role_id'               => $value
                        ]
                    );
                }
            }


            DB::commit();
            Artisan::call('cache:clear');
            return response()->json([
                'status'    => 'success',
                'message'   => 'Menu ' . $request->nama . ' Berhasil Ditambahkann'
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'message'   => 'Data gagal disimpan'
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'label'                => 'required',
            'nama'                 => 'required'
        ]);

        DB::beginTransaction();
        try {
            $label_id = $request->label;
            if (!is_numeric($label_id)) {
                // Cek apakah label dengan nama tersebut sudah ada
                $existing_label = DB::table('public.label')
                    ->where(DB::raw('lower(urai)'), strtolower($label_id))
                    ->first();

                if ($existing_label) {
                    $label_id = $existing_label->id;
                } else {
                    $maxUrut = DB::table('public.label')->max('urut');
                    $label_id = DB::table('public.label')->insertGetId([
                        'urai' => $label_id,
                        'status' => 1,
                        'urut' => $maxUrut ? $maxUrut + 1 : 1,
                    ]);
                }
            }

            $id = decrypt($id);
            $permission = Permission::findOrFail($id);
            $data = [
                'urut'          => $request->no_urut,
                'parent_id'     => $request->parent ? $request->parent : 0,
                'display_name'  => $request->nama,
                'description'   => $request->deskripsi,
                'is_aktif'      => $request->isactive == 'on' ? 1 : 0,
                'name'          => $request->route,
                'is_delete'     => 0,
                'icon'          => $request->icon,
                'is_menu'       => $request->is_menu == 'on' ? 1 : 0,
                'is_link'       => $request->is_link == 'on' ? 1 : 0,
                'action'        => $request->is_action == 'on' ? 1 : 0,
                'label'         => $label_id
            ];

            if ($request->parent) {
                if (Route::has($request->route)) {
                    $permission->update($data);
                    $permission->save();

                    DB::table('role_has_permissions')->where('permission_id', $id)->delete();
                    foreach ($request->role as $key => $value) {
                        DB::table('role_has_permissions')->insert(
                            [
                                'permission_id'         => $id,
                                'role_id'               => $value
                            ]
                        );
                    }
                } else {
                    return response()->json([
                        'status'    => 'error',
                        'toast'     => 'Route tidak valid Ditambahkan'
                    ]);
                }
            } else {
                $permission->update($data);
                $permission->save();

                DB::table('role_has_permissions')->where('permission_id', $id)->delete();
                foreach ($request->role as $key => $value) {
                    DB::table('role_has_permissions')->insert(
                        [
                            'permission_id'         => $id,
                            'role_id'               => $value
                        ]
                    );
                }
            }

            DB::commit();
            Artisan::call('cache:clear');
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Menu ' . $permission->display_name . ' Berhasil Diupdate'
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal diupdate'
            ]);
        }
    }

    public function status(Request $request)
    {
        $id = decrypt($request->id);
        $field = $request->field;
        $value = (bool) $request->value;

        $data = [
            $field        => $value
        ];

        Permission::where('id', $id)->update($data);
        Artisan::call('config:clear');
        Artisan::call('clear-compiled');
        return response()->json([
            'status'    => 'success',
            'toast'     => 'Data berhasil disimpan'
        ]);
    }

    public function destroy(Request $request, $id)
    {

        DB::beginTransaction();
        try {
            $id = decrypt($id);
            $permission = Permission::findOrFail($id);

            $permission->delete();
            DB::table('role_has_permissions')->where('permission_id', $id)->delete();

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

    public function menuOne(Request $request)
    {
        $id = decrypt($request->id);

        $data = DB::table('permissions')
            ->select(
                'permissions.*',
                'label.urai as urai_label',
                DB::raw('STRING_AGG(role_has_permissions.role_id::text, \',\') as roles'),
                'parent.id as parent_id',
                'parent.name as parent_name'
            )
            ->leftJoin('role_has_permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
            ->leftJoin('public.label', 'label.id', 'permissions.label')
            ->leftJoin('public.permissions as parent', function ($join) {
                $join->on('parent.id', '=', 'permissions.parent_id')
                    ->where('permissions.parent_id', '!=', 0);
            })
            ->where('permissions.id', $id)
            ->groupBy('permissions.id', 'label.urai', 'parent.id', 'parent.name')
            ->first();

        if ($data) {
            $data->id = encrypt($data->id);
            $data->roles = $data->roles ? explode(',', $data->roles) : [];
        }

        return response()->json([
            'success' => 'success',
            'message' => 'details Menu retrieved successfully',
            'data'    => $data,
        ]);
    }

    private function _permissionRole($id)
    {
        $data = DB::table('role_has_permissions')
            ->select('roles.uraian')
            ->leftJoin('roles', 'role_id', '=', 'id')
            ->where('permission_id', $id)
            ->get();

        return $data;
    }

    public function level()
    {
        $roles = Role::select('id', 'name', 'uraian')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'status'    => 'success',
            'message'   => 'Roles retrieved successfully',
            'data'      => $roles
        ]);
    }

    public function parent(Request $request)
    {
        $label_id = $request->label_id;

        if (!is_numeric($label_id)) {
            $existing_label = DB::table('public.label')
                ->where(DB::raw('lower(urai)'), strtolower($label_id))
                ->first();
                
            if ($existing_label) {
                $label_id = $existing_label->id;
            } else {
                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Parent retrieved successfully',
                    'data'      => [],
                ]);
            }
        }

        $data = Permission::select('id', 'display_name')
            ->where('parent_id', 0)
            // ->where('is_link', 0)
            ->where('label', $label_id)
            ->orderBy('urut', 'asc')
            ->get();

        // Mengembalikan respons JSON
        return response()->json([
            'status'    => 'success',
            'message'   => 'Parent retrieved successfully',
            'data'      => $data,
        ]);
    }

    public function label(Request $request)
    {
        // Mengambil data dari tabel 'public.label'
        $labels = DB::table('public.label')
            ->where('status', 1)
            ->orderBy('urut', 'asc')
            ->get()
            ->map(function ($label) {
                return [
                    'id'   => $label->id,
                    'text' => $label->urai,
                ];
            });

        // Mengembalikan data dalam format API
        return response()->json([
            'status'    => 'success',
            'message'   => 'Labels retrieved successfully',
            'data'      => $labels,
        ]);
    }

    public function icon(Request $request)
    {
        $filePath = public_path('assets/icon/mdi/icons.json');

        if (!file_exists($filePath)) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'File not found',
                'data'      => [],
            ], 404);
        }

        $jsonContent = file_get_contents($filePath);
        $icons = json_decode($jsonContent, true);

        $searchTerm = $request->get('q', '');

        $data = [];
        foreach ($icons as $key => $value) {
            if (empty($searchTerm) || stripos($value['name'], $searchTerm) !== false) {
                $data[] = [
                    "id"        => $value['id'],
                    "name"      => $value['name'],
                    "format"    => 'mdi-' . $value['name'],
                ];
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Icons retrieved successfully',
            'data'    => $data,
        ]);
    }
}
