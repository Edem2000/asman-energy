<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Создание ролей
        Role::firstOrCreate(['name' => 'superadmin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'operator']);

        // Создание супер-админа
        $user = User::firstOrCreate(
            ['email' => 'edem010100@gmail.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('edem_password')]
        );
        $user->assignRole('superadmin');
    }
}
