<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            "nama"=> "admin",
            "password"=> Hash::make("121204"),
            "username" => "prizca",
        ]);

        $user = User::create([
            "nama"=> "siswa",
            "password"=> Hash::make("120405"),
            "username" => "caca",
        ]);
    }
}
