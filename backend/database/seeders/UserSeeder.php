<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superUser = User::create([
            'name' => 'superadmin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('superadmin123'),]);
        $roleSuperAdmin = Role::where('name', 'superadmin')
                            ->where('guard_name', 'sanctum') 
                            ->first();
        if ($roleSuperAdmin) {
            $superUser->assignRole($roleSuperAdmin);}
    }
}
