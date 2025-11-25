<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use App\Models\Stall;
use App\Models\Shift;
use Illuminate\Support\Facades\DB;

class StallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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

        $shift1 = Shift::firstOrCreate([
            'start_time' => '07:00:00',
            'finish_time' => '12:00:00',
        ]);

        $shift2 = Shift::firstOrCreate([
            'start_time' => '12:00:00',
            'finish_time' => '17:00:00',
        ]);

        $shift3 = Shift::firstOrCreate([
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
