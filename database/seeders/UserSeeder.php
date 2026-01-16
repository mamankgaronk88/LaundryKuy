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
            'name' => 'Owner Laundry',
            'email' => 'owner@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'owner'
        ]);

        User::create([
            'name' => 'Staf Kasir',
            'email' => 'staf@laundry.com',
            'password' => Hash::make('password'),
            'role' => 'staf'
        ]);
    }
}
