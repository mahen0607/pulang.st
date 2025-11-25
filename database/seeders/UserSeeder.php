<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Pulang.ST',
            'email' => 'admin@pulangst.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
        
        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@pulangst.com',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir'
        ]);
    }
}