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

        // Создание супер-админа
        $superadmin = User::firstOrCreate(
            ['email' => 'edem010100@gmail.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('edem_password')]
        );
        $superadmin->assignRole('superadmin');

        // Создание админа
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin', 'password' => bcrypt('edem_password')]
        );
        $admin->assignRole('admin');

        // Создание оператора
        $operator = User::firstOrCreate(
            ['email' => 'operator@gmail.com'],
            ['name' => 'Operator', 'password' => bcrypt('edem_password')]
        );
        $operator->assignRole('operator');
    }
}
