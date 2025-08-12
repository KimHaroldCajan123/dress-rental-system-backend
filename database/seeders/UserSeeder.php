<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'daren',
            'type'=>'admin',
            'email' => 'occ.cajan.kimharold@gmail.com',
            'number'=> '912312311',
            'address'=>'sinai,Laguindingan',
            'password'=>Hash::make('password'),
            'image'=>'uploads/7309681.jpg',
        ]);

        User::create([
            'name' => 'kim harold L. Cajan',
            'type'=>'staff',
            'email' => 'mememirth01@gmail.com',
            'number'=> '912312311',
            'address'=>'sinai,Laguindingan',
            'password'=>Hash::make('password'),
            'image'=>'uploads/7309681.jpg',
        ]);
    }
}