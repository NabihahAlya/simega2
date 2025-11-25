    <?php

    namespace App\Http\Controllers\Api;

    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use Spatie\Permission\Models\Role;
    use Spatie\Permission\Models\Permission;
    use Spatie\Permission\Exceptions\PermissionDoesNotExist;
    use App\Models\User;

    class RoleController extends Controller
    {
        public function index()
        {
            return response()->json([
                'message' => 'Berhasil',
                'data' => Role::all()
            ], 200);
        }

        public function store(Request $request)
        {
            $request->validate([
                'role_name' => 'required|string|unique:roles,name',
                'permissions' => 'required|string'
            ]);

            $permissionsArray = [];
            $permissions = explode(",", $request->permissions);
            foreach($permissions as $p){
                try{
                    $permission = Permission::findByName($p);
                    $permissionsArray[] = $permission;
                } catch (PermissionDoesNotExist $e) {
                    $p;
                    return response()->json([
                        'message'    => 'Permission ' . $p . ' tidak ditemukan'
                    ], 404);
                }catch(\Exception  $e){
                    return response()->json([
                        'message' => 'Terjadi kesalahan saat memproses permission'
                    ], 400);
                }
            }
            $role = Role::create(['name' => $request->role_name,'guard_name' => 'sanctum']);

            foreach($permissionsArray as $permission){
                $this->assignPermission($role, $permission);
            }
            return response()->json(['massage' => 'Berhasil', 'role' => $role], 201);
        }

        public function show($id)
        {
            $role = Role::with('permissions')->find($id);
            if ($role == null){
                return response()->json([
                    'massage' => 'Role tidak ditemukan',
                    'data' => $role,
                ], 404);
            }

            return response()->json([
                'message' => 'Berhasil',
                'data' => $role,
            ], 200);
        }

        public function update(Request $request, $id)
        {
            $role = Role::findOrFail($id);

            $request->validate([
                'role_name' => 'required|string|unique:roles,name,' . $role->id,
                'permissions' =>  'required|string'
            ]);
            $permissionsName1 = [];

            foreach($role->permissions as $permission){
                $permissionsName1[] = $permission->name;
            }
            $permissionsName2 = explode(",", $request->permissions);

            $permissionsDrop = array_diff($permissionsName1, $permissionsName2);
            $permissionsAdd = array_diff($permissionsName2, $permissionsName1);

            foreach($permissionsDrop as $p){
                $permission = Permission::findByName($p);
                $this->revokePermission($role,$permission);
            }

            foreach($permissionsAdd as $p){
                try{
                    $permission = Permission::findByName($p);
                    $this->assignPermission($role,$permission);
                } catch(PermissionDoesNotExist $e){
                    $p;
                    return response()->json([
                        'message'    => 'Permission ' . $p . ' tidak ditemukan'
                    ], 404);
                }catch(\Exception  $e){
                    return response()->json([
                        'message' => 'Terjadi kesalahan saat memproses permission'
                    ], 400);
                }
            }

            if ($request->name != $role->name){
                $role->update(['name' => $request->role_name]);
            }

            $role->load('permissions');
            return response()->json([
                'massage' => 'Berhasil', 'data' => $role
            ], 201);
        }

        public function destroy($id)
        {
            $role = Role::findOrFail($id);
            $role->delete();

            return response()->json(['message' => 'Role deleted successfully'], 200);
        }

        public function assignPermission(Role $role,Permission $permission)
        {
            $role->givePermissionTo($permission);
        }

        public function revokePermission(Role $role, Permission $permission)
        {
            $role->revokePermissionTo($permission);
        }

        public function assignRoleToUser(Request $request)
        {
            $request->validate([
                'role_name' => 'required|string|exists:roles,name',
                'id_user' => 'required'
            ]);

            $user = User::find($request->id_user);
            if ($user) {
                $role = Role::findByName($request->role_name);
                $user->assignRole($role);
                return response()->json(['message' => 'Role assigned to user successfully']);
            }

            return response()->json(['message' => 'Failed assign role to user'], 400);
        }
    }
