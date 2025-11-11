<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class EmployeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Nonaktifkan Cek Foreign Key
        Schema::disableForeignKeyConstraints();

        // 2. Kosongkan tabel anak (schedule) DULU
        // Pastikan nama tabel 'employee_schedule' ini benar
        if (Schema::hasTable('employees_schedule')) {
            DB::table('employees_schedule')->truncate();
        }

        // 3. Kosongkan tabel induk (employees)
        DB::table('employees')->truncate();

        // 4. Aktifkan lagi Cek Foreign Key
        Schema::enableForeignKeyConstraints();


        // Ambil waktu sekarang
        $now = Carbon::now();

        // 5. Masukkan data baru ke tabel 'employees'
        DB::table('employees')->insert([
            
            // id: 1 (super-admin) -> DILEWATI SENGAJA

            // id: 2 (Aliya Az Zahidah - role: admin)
            ['user_id' => 2, 'date_of_birth' => '1990-01-15', 'phone_number' => '081200000002', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 3 (Myrza Pandu - role: myrza)
            ['user_id' => 3, 'date_of_birth' => '1995-02-20', 'phone_number' => '081200000003', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 4 (Johnnie Howell)
            ['user_id' => 4, 'date_of_birth' => '1992-03-10', 'phone_number' => '081200000004', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 5 (Deondre Schmidt)
            ['user_id' => 5, 'date_of_birth' => '1988-04-05', 'phone_number' => '081200000005', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 6 (Ryann Brown)
            ['user_id' => 6, 'date_of_birth' => '1991-05-25', 'phone_number' => '081200000006', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 7 (Lester Murphy V)
            ['user_id' => 7, 'date_of_birth' => '1993-06-30', 'phone_number' => '081200000007', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 8 (O'Keefe MD)
            ['user_id' => 8, 'date_of_birth' => '1985-07-14', 'phone_number' => '081200000008', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 9 (Katrine Daniel)
            ['user_id' => 9, 'date_of_birth' => '1998-08-19', 'phone_number' => '081200000009', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 10 (Faye Marquardt)
            ['user_id' => 10, 'date_of_birth' => '1997-09-09', 'phone_number' => '081200000010', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 11 (Maude Muller)
            ['user_id' => 11, 'date_of_birth' => '1996-10-10', 'phone_number' => '081200000011', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 12 (Mr. Jimmie Wehner)
            ['user_id' => 12, 'date_of_birth' => '1994-11-11', 'phone_number' => '081200000012', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 13 (Roosevelt Rosenbaum IV)
            ['user_id' => 13, 'date_of_birth' => '1999-12-12', 'phone_number' => '081200000013', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
            
            // id: 14 (biha - role: employee)
            ['user_id' => 14, 'date_of_birth' => '2000-01-01', 'phone_number' => '081200000014', 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now],
        
        ]);
    }
}