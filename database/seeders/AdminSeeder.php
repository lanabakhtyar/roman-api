<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //this seeder created the superadmin and admins because they cannot be created through public api endpoints 
        User::createOrFirst([
            'name' => 'Hawar',
            'email' => "HawarXan@gmail.com",
            'password' => Hash::make('quick brown fox'),
            'role' => 'superadmin'
        ]);

        User::createOrFirst([
            'name' => 'Payam',
            'email' => "PayamHussein@gmail.com",
            'password' => Hash::make('quick brown fox'),
            'role' => 'admin'
        ]);


        User::createOrFirst([
            'name' => 'Mirko',
            'email' => "Mirko@gmail.com",
            'password' => Hash::make('quick brown fox'),
            'role' => 'admin'
        ]);
        User::createOrFirst([
            'name' => 'Shama',
            'email' => "ShamaFaraidoon@gmail.com",
            'password' => Hash::make('quick brown fox'),
            'role' => 'admin'
        ]);

        User::createOrFirst([
            'name' => 'Prusha',
            'email' => "PushaHussein@gmail.com",
            'password' => Hash::make('quick brown fox'),
            'role' => 'admin'
        ]);




    }
}
