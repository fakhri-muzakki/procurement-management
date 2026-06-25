<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $admin->assignRole('admin');

        $employee = User::create([
            'name' => 'Employee',
            'email' => 'employee@example.com',
            'password' => bcrypt('password'),
        ]);

        $employee->assignRole('employee');

        $manager = User::create([
            'name' => 'Manager',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
        ]);

        $manager->assignRole('manager');

        $finance = User::create([
            'name' => 'Finance',
            'email' => 'finance@example.com',
            'password' => bcrypt('password'),
        ]);

        $finance->assignRole('finance');

        $purchasing = User::create([
            'name' => 'Purchasing',
            'email' => 'purchasing@example.com',
            'password' => bcrypt('password'),
        ]);

        $purchasing->assignRole('purchasing');
    }
}
