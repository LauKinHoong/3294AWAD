<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

class ItemsSeeder extends Seeder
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
            DB::table('items')->insert([
                'name'=>Str::random(10),
                'category'=>Arr::random(['keyboards-mice', 'storage-devices', 'audio-video-acc','cables','laptop-acc']),
                'description'=>Str::random(30),
                'price'=>mt_rand(10,100),
                'image'=>NULL
            ]);
        }
    }
}
