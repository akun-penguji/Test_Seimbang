<?php

namespace App\Http\Controllers\Master\RolePermission;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Artisan;

class RolePermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('Lockscreen'); 

        $this->middleware('permission:master.role-permission');
    }

    public function index()
    {
        $breadcrumb = $this->breadcrumb([
            'Role dan Permissions'         => null
        ]);

        return view('master.role_permission.index', compact('breadcrumb'));
    }

    public function data(Request $request)
    {
        $data = Role::select(
            "id",
            "name",
            "uraian",
            DB::raw("(SELECT COUNT(*) FROM model_has_roles mhr where mhr.role_id = roles.id) as jumlah_user")
        )
            ->orderBy('id', 'asc')
            ->get();

        if ($request->ajax()) {
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('id', function ($row) {
                    return encrypt($row->id);
                })
                ->addColumn('aksi', function ($row) {
                    $route_update = route('master.role-permission.update', encrypt($row->id));
                    $route_permissions_list = route('master.role-permission.permissions-list', encrypt($row->id));

                    $btn = '';

                    $btn .= '<a href="' . $route_permissions_list . '" class="btn btn-success btn-sm mt-1" id="permissions_role" title="Permissions" data-toggle="tooltip" data-placement="top"><i class="fa fa-edit"></i> Permissions</a> ';

                    $btn .= '<a href="javascript:void(0)" class="btn btn-warning btn-sm mt-1" id="ubah_role" title="Ubah" data-toggle="tooltip" data-placement="top" data-url="' . $route_update . '"><i class="fa fa-edit"></i></a> ';

                    return $btn;
                })
                ->rawColumns(['aksi'])
                ->make(true);
        }
    }

    public function update(Request $request, $id)
    {
        $id = decrypt($id);

        $request->validate([
            'uraian'                => 'required'
        ]);

        $role = Role::findOrFail($id);

        DB::beginTransaction();
		try {

            $data = [
                'uraian'            => $request->uraian,
                'updated_by'        => Auth::user()->id
            ];

            $role->update($data);
            $role->save();

			DB::commit();
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil diubah'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal diubah'
            ]);
		}
    }

    public function detail(Request $request)
    {
        $id = Crypt::decrypt($request->id);

        $data = Role::select('id', 'name', 'uraian')
                ->where('id', $id)
                ->first();

        if ($data) {
            $data->kode = Crypt::encrypt($data->id);
            unset($data->id);
        }

        return response()->json([
            'status'    => 'success',
            'message'   => 'Detail role berhasil diambil',
            'data'      => $data,
        ]);
    }

    public function permissions_list(Request $request, $id) 
    {
        $role = Role::findOrFail(decrypt($id));
        $roles = Role::select('id', 'name','uraian')->orderBy('id', 'asc')->get();

        $breadcrumb = $this->breadcrumb([
            'Role dan Permissions'                   => route('master.role-permission'),
            'Permission ( ' . $role->uraian . ' )'   => null
        ]);

        $permissions = Permission::with([
			'children' => function ($query){
                $query->where('is_aktif', true);
			}])->where('parent_id',0)
            ->where('is_delete', 0)
            ->whereNotIn('id', [3, 26, 27, 28, 29, 30])
            ->orderBy('label', 'asc')
            ->orderBy('urut','asc')
            ->get();

        $labels = Permission::select(
                    'label.id',
                    'label.urai'
                )
                ->join('public.role_has_permissions as rhp', 'permissions.id', 'rhp.permission_id')
                ->join('public.label', 'label.id', 'permissions.label')
                ->where('label.status', 1)
                ->where('parent_id',0)
                ->whereNotIn('permissions.id', [3, 26, 27, 28, 29, 30])
                ->orderBy('label.urut', 'asc')
                ->groupBy('label.id', 'label.urai')
                ->get();

        return view('master.role_permission.permission.index', compact('breadcrumb', 'roles', 'role', 'permissions', 'labels'));
    }

    public function permissions_update(Request $request) 
    {
        $role = $request->role;
        $allPermissions = $request->lbid;

        $roleId = DB::table('public.roles')->select('*')->where('name', $role)->first();

        DB::beginTransaction();
		try {
            DB::table('public.role_has_permissions')->where('role_id', $roleId->id)
            ->whereNotIn('permission_id', [3, 26, 27, 28, 29, 30])
            ->delete();
            
            if($request->lbid){
                foreach($allPermissions as $key => $value){
                    $arr_perm = [
                        'permission_id'         => $key,
                        'role_id'               => $roleId->id
                    ];
                    DB::table('public.role_has_permissions')->insert($arr_perm);
                }
            }

			DB::commit();
            Artisan::call('cache:clear');
            return response()->json([
                'status'    => 'success',
                'toast'     => 'Data berhasil diubah'
            ]);

		} catch (\Exception $e) {
			DB::rollback(); // something went wrong
            return response()->json([
                'status'    => 'error',
                'toast'     => 'Data gagal diubah'
            ]);
		}
    }

    public function get_role_permissions(Request $request) 
    {
        $roleName = $request->role;

        $permissions = Role::where('name', $roleName)
            ->with('permissions:id') 
            ->first()
            ->permissions
            ->pluck('id');

        return response()->json([
            'status'    => 'success',
            'message'   => 'mapp permission berhasil diambil',
            'data'      => $permissions,
        ]);
    }
}
