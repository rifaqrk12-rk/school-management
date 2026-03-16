<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Userseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    DB::table('users')->insert([

        'name'=>'admin',
        'email'=>'admin@gmail.com',
        'password'=>'admin123',
        'role'=>'admin',
        'created_at'=>now(),
        'updated_at'=>now(),
    ]);



    }
}
