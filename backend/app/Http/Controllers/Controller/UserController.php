<?php

namespace App\Http\Controllers\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    public function index(Request $request){
        try{
            $user = $request->user();
            $views = [];
            $permissions = [];
            $roles = $user->roles;
            $all_permissions = $user->getAllPermissions()->pluck('name')->toArray();

            ## GET ROLE NAME
            $rolesName = [];
            foreach($roles as $role){
                $rolesName[] = $role->name;
            }

            ## GET VIEW FROM ALL PERMISSION
            $views = array_values(array_filter($all_permissions, function ($p) {
                return str_starts_with($p, 'view-');
            }));

            ## GET PERMISSION FROM ALL PERMISSION
            $permissions = array_diff($all_permissions, $views);

            return response()->json([
                'message' => 'Haiii',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'email_verified_at' => $user->email_verified_at,
                    'roles' => $rolesName,
                    'views' => $views,
                    'permissions' => $permissions,
                    'all_permissions' => $all_permissions
                ],
            ]);
        } catch (\Exception $e){
            return response()->json($e, 500);
        }

    }
    public function checkDatabaseConnection(Request $request)
    {
        try {
            // Cek koneksi ke database
            DB::connection()->getPdo();

            // Jika berhasil terkoneksi, lanjutkan
            return response()->json([
                'message' => 'Koneksi ke database berhasil!'
            ]);
        } catch (\Exception $e) {
            // Jika gagal terkoneksi, lempar error
            return response()->json([
                'error' => 'Gagal terkoneksi ke database',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
