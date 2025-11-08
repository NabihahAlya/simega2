<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'ggmu',
            'email' => 'superadmin@galangpramudya0101.com',
            'password' => bcrypt('admin123'),
            'role' => 'employee'
        ]);

        
    }
}
