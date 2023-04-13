<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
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
            DB::table('users')->insert([
                'role'=>Arr::random(['user', 'admin', 'super admin']),
                'name'=>Str::random(10),
                'email'=>Str::random(10).'@gmail.com',
                'password'=>Hash::make('testing'), //To easier for testing, passwords are set as 'testing'
                'remember_token'=>NULL,
            ]);
        }        
    }
}
