<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        Staff::create([
            'name' => 'Alice Mendoza',
            'email' => 'alice@blossom.com',
            'password' => Hash::make('password123'),
        ]);
        Staff::create([
            'name' => 'Beth Santos',
            'email' => 'beth@blossom.com',
            'password' => Hash::make('password123'),
        ]);
        Staff::create([
            'name' => 'Clara Reyes',
            'email' => 'clara@blossom.com',
            'password' => Hash::make('password123'),
        ]);
        Staff::create([
            'name' => 'Diana Lim',
            'email' => 'diana@blossom.com',
            'password' => Hash::make('password123'),
        ]);
    }
}