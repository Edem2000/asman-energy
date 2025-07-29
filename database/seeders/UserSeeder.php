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
            ['email' => 'superadmin@gmail.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('password')]
        );
        $superadmin->syncRoles('superadmin');

        // Создание админа
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin', 'password' => bcrypt('password')]
        );
        $admin->syncRoles('admin');

        // Создание оператора
        $operator = User::firstOrCreate(
            ['email' => 'operator@gmail.com'],
            ['name' => 'Operator', 'password' => bcrypt('password')]
        );
        $operator->syncRoles('operator');
    }
}
