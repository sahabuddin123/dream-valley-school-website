<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles and a default superadmin user
        $this->call([
            \Database\Seeders\RolesSeeder::class,
            \Database\Seeders\PermissionsSeeder::class,
            \Database\Seeders\AdminUserSeeder::class,
            \Database\Seeders\TestUsersSeeder::class,
            \Database\Seeders\NoticesSeeder::class,
            \Database\Seeders\SettingSeeder::class,
        ]);
    }
}
