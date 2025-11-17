<?php

namespace App\Http\Controllers\Controller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request){
        $user = $request->user();
        $views = [];
        $permissions = [];
        $roles = $user->roles;
        $all_permissions = $user->all_permissions;
        $all_permissions = $all_permissions->toArray();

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
            'user' => [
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
    }
}
