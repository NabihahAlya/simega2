<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Http\Controllers\Api\RoleController;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;


class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create(['name' => 'view-stall', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'add-stall', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'update-stall', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'remove-stall', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'view-schedule', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'add-schedule', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'update-schedule', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'remove-schedule', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'view-admin', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'add-admin', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'update-admin', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'remove-admin', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'view-employee', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'add-employee', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'update-employee', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'remove-employee', 'guard_name' => 'sanctum']);

        $superAdmin = Role::create(['name' => 'superadmin', 'guard_name' => 'sanctum']);
        $admin      = Role::create(['name' => 'admin', 'guard_name' => 'sanctum']);
        $employee   = Role::create(['name' => 'employee', 'guard_name' => 'sanctum']);
        
        $superAdmin->givePermissionTo(Permission::all());
        $admin->givePermissionTo([
            'view-stall', 'add-stall', 'update-stall', 'remove-stall',
            'view-employee', 'add-employee', 'update-employee', 'remove-employee','view-admin', 
        ]);
        $employee->givePermissionTo([
            'view-stall',
            'view-schedule',
        ]);
    }
}
