<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //20 Random rows
        for ($i=1;$i<20;$i++){
            //Insert dummy data
            DB::table('history')->insert([
                'item_id'=>mt_rand(1,10),
                'item_name'=>Str::random(10),
                'item_image'=>"N/A",
                'item_price'=>mt_rand(10,100),
                'user_id'=>mt_rand(1,4),
                'quantity'=>mt_rand(1,4),
                'date'=>date('Y-m-d'),
                'phone'=>Str::random(10),
                'address'=>Str::random(20),
            ]);
        }
    }
}
