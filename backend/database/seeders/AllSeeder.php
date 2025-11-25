<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Http\Controllers\Api\RoleController;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use App\Models\Stall;
use App\Models\Shift;
use Illuminate\Support\Facades\DB;

class AllSeeder extends Seeder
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
        $permissions_admin = ['view-stall', 'add-stall', 'update-stall', 'remove-stall', 'view-employee', 'add-employee', 'edit-employee', 'remove-employee'];
        $permissions_super_admin = ['view-stall', 'add-stall', 'update-stall', 'remove-stall', 'view-employee', 'add-employee', 'edit-employee', 'remove-employee'];

        foreach($permissions_admin as $p){
            $admin->givePermissionTo($p);
        }

        $superAdmin->givePermissionTo($p);
        foreach($permissions_super_admin as $p){
            $admin->givePermissionTo($p);
        }
        $user = User::create([
            'name' => 'Nabihah Alya Putriningtiyas',
            'email' => 'nabihahalya24@gmail.com',
            'password' => bcrypt('admin123')
        ]);

        $user1 = User::create([
            'name' => 'ggmu',
            'email' => 'superadmin@galangpramudya0101.com',
            'password' => bcrypt('admin123')
        ]);

        $user2 = User::create([
            'name' => 'superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('superadmin123')
        ]);


        $user3 = User::create([
            'name' => 'Myrza Pandu Pamungkas',
            'email' => 'myrzapandu03@gmail.com',
            'password' => bcrypt('admin123')
        ]);

        $user->assignRole($admin);
        $user1->assignRole($superAdmin);
        $user2->assignRole($superAdmin);
        $user3->assignRole($admin);

        $stall_1 = new Stall();
        $stall_1->name = 'Sebastien';
        $stall_1->address = 'Jl. Jenderal Basuki Rahmat Gg. 8 No.92,
                           Oro-oro Dowo, Kec. Klojen, Kota Malang, Jawa Timur 65119';
        $stall_1->status = 'Open';
        $stall_1->location = DB::raw("POINT(112.6260995,-7.9748998)");
        $stall_1->image = Crypt::encrypt('/storage/uploads/sebastien.png');
        $stall_1->save();

        $stall_2 = new Stall();
        $stall_2->name = 'EngIngEng';
        $stall_2->address = 'Jl. Cokroaminoto, Klojen, Kec. Klojen, Kota Malang, Jawa Timur 65111';
        $stall_2->status = 'Open';
        $stall_2->location = DB::raw("POINT(112.6344765,-7.9725976)");
        $stall_2->image = Crypt::encrypt('/storage/uploads/engingeng.png');
        $stall_2->save();

        $stall_3 = new Stall();
        $stall_3->name = 'Klodjen Djaja 1956';
        $stall_3->address = 'Jl. Cokroaminoto No.2, Klojen, Kec. Klojen, Kota Malang, Jawa Timur 65111';
        $stall_3->status = 'Open';
        $stall_3->location = DB::raw("POINT(112.6323316,-7.9732172)");
        $stall_3->image = Crypt::encrypt('/storage/uploads/klodjendjaja.png');
        $stall_3->save();

        $shift1 = Shift::create([
            'start_time' => '07:00:00',
            'finish_time' => '12:00:00',
        ]);

        $shift2 = Shift::create([
            'start_time' => '12:00:00',
            'finish_time' => '17:00:00',
        ]);

        $shift3 = Shift::create([
            'start_time' => '17:00:00',
            'finish_time' => '22:00:00',
        ]);


        $shift1->stalls()->attach($stall_1->id, ['number_of_workers' => 2]);
        $shift2->stalls()->attach($stall_1->id, ['number_of_workers' => 2]);
        $shift3->stalls()->attach($stall_1->id, ['number_of_workers' => 2]);

        $shift1->stalls()->attach($stall_2->id, ['number_of_workers' => 1]);
        $shift2->stalls()->attach($stall_2->id, ['number_of_workers' => 2]);
        $shift3->stalls()->attach($stall_2->id, ['number_of_workers' => 2]);

        $shift1->stalls()->attach($stall_3->id, ['number_of_workers' => 1]);
        $shift2->stalls()->attach($stall_3->id, ['number_of_workers' => 2]);
        $shift3->stalls()->attach($stall_3->id, ['number_of_workers' => 3]);
    }
}
