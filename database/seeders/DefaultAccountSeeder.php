<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin user
        User::firstOrCreate(
            ['email' => 'momonga@gmail.com'],
            [
                'name' => 'Momonga',
                'password' => Hash::make('overlord'),
                'role' => 'admin',
                'gender' => 'male',
                'phone' => '09123456789',
                'address' => '123 Admin St, City',
            ]
        );

        // Create default regular users
        User::firstOrCreate(
            ['email' => 'shalltear@gmail.com'],
            [
                'name' => 'Shalltear Bloodfallen',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'gender' => 'female',
                'phone' => '09123456790',
                'address' => '456 User Ave, Town',
            ]
        );

        User::firstOrCreate(
            ['email' => 'albedo@gmail.com'],
            [
                'name' => 'Albedo',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'gender' => 'female',
                'phone' => '09123456791',
                'address' => '789 Guardian Lane, City',
            ]
        );

        User::firstOrCreate(
            ['email' => 'demiurge@gmail.com'],
            [
                'name' => 'Demiurge',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'gender' => 'male',
                'phone' => '09123456792',
                'address' => '321 Demon St, Underground',
            ]
        );

        // Create default staff members
        Staff::firstOrCreate(
            ['email' => 'ainz-ooal-gown@nazarick.com'],
            [
                'name' => 'Ainz Ooal Gown',
                'phone' => '09987654321',
                'gender' => 'male',
                'address' => 'Nazarick, 6th Floor',
            ]
        );

        Staff::firstOrCreate(
            ['email' => 'cocytus@nazarick.com'],
            [
                'name' => 'Cocytus',
                'phone' => '09987654322',
                'gender' => 'male',
                'address' => 'Nazarick, Frozen Throne',
            ]
        );

        Staff::firstOrCreate(
            ['email' => 'victim@nazarick.com'],
            [
                'name' => 'Victim',
                'phone' => '09987654323',
                'gender' => 'other',
                'address' => 'Nazarick, Guardian Chamber',
            ]
        );

        Staff::firstOrCreate(
            ['email' => 'solution@nazarick.com'],
            [
                'name' => 'Solution Epsilon',
                'phone' => '09987654324',
                'gender' => 'female',
                'address' => 'Nazarick, Tomb Area',
            ]
        );

        Staff::firstOrCreate(
            ['email' => 'lupusregina@nazarick.com'],
            [
                'name' => 'Lupus Regina Beta',
                'phone' => '09987654325',
                'gender' => 'female',
                'address' => 'Nazarick, E-Rantel Base',
            ]
        );

        echo "✅ Default accounts created successfully!\n";
        echo "📋 Admin: momonga@gmail.com / overlord\n";
        echo "👥 Users:\n";
        echo "   - shalltear@gmail.com / 123\n";
        echo "   - albedo@gmail.com / 123\n";
        echo "   - demiurge@gmail.com / 123\n";
        echo "👔 Staff members also created!\n";
    }
}