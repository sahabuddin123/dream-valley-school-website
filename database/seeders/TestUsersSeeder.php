<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'role' => 'admin',
            ],
            [
                'name' => 'John Teacher',
                'email' => 'teacher@example.com',
                'role' => 'teacher',
            ],
            [
                'name' => 'Alice Student',
                'email' => 'student@example.com',
                'role' => 'student',
            ],
            [
                'name' => 'Parent User',
                'email' => 'parent@example.com',
                'role' => 'parent',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                ]
            );

            $roleModel = Role::firstOrCreate(['name' => $role]);
            $user->assignRole($roleModel);
        }
    }
}
