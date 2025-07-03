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
        $user = User::firstOrCreate(
            ['email' => 'edem010100@gmail.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('edem_password')]
        );
        $user->assignRole('superadmin');

        // Создание админа
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin', 'password' => bcrypt('edem_password')]
        );
        $user->assignRole('admin');

        // Создание оператора
        $user = User::firstOrCreate(
            ['email' => 'operator@gmail.com'],
            ['name' => 'Operator', 'password' => bcrypt('edem_password')]
        );
        $user->assignRole('operator');
    }
}
