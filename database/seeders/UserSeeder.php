<?php

namespace Database\Seeders;

use App\Models\User\User;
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
            [
                'first_name' => 'Super Admin',
                'last_name' => 'Super Admin',
                'middle_name' => 'Super Admin',
                'phone' => '123456789',
                'password' => bcrypt('password')
            ]
        );
        $superadmin->syncRoles('superadmin');

        // Создание супер-админа DEV
        $superadmin = User::firstOrCreate(
            ['email' => 'edem010100@gmail.com'],
            [
                'first_name' => 'Edem',
                'last_name' => 'Veliev',
                'middle_name' => null,
                'phone' => '998974558791',
                'password' => bcrypt('password')
            ]
        );
        $superadmin->syncRoles('superadmin');

        // Создание админа
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'Admin',
                'middle_name' => 'Admin',
                'phone' => '123456789',
                'password' => bcrypt('password')
            ]
        );
        $admin->syncRoles('admin');

        // Создание оператора
        $operator = User::firstOrCreate(
            ['email' => 'operator@gmail.com'],
            [
                'first_name' => 'Operator',
                'last_name' => 'Operator',
                'middle_name' => 'Operator',
                'password' => bcrypt('password')
            ]
        );
        $operator->syncRoles('operator');
    }
}
