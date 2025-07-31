<?php

namespace Database\Seeders;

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
        Role::firstOrCreate([
            'name' => 'superadmin',
            'guard_name' => 'web',
        ]);
        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);
        Role::firstOrCreate([
            'name' => 'operator',
            'guard_name' => 'web',
        ]);

        $this->call(UserSeeder::class);
    }
}
