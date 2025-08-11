<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users=[
            ['name'=>"najmul",'email'=>'najmul@gmail.com','password'=>'111111111'],
            ['name'=>"najmul1",'email'=>'najmul1@gmail.com','password'=>'111111111'],
            ['name'=>"najmul2",'email'=>'najmul2@gmail.com','password'=>'111111111'],
        ];
        User::insert(($users));
    }
}
