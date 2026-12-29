<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // User permissions
            ['name' => 'create-user', 'display_name' => 'Create User', 'group' => 'user', 'description' => 'Allow creating new users'],
            ['name' => 'read-user', 'display_name' => 'View Users', 'group' => 'user', 'description' => 'Allow viewing user list'],
            ['name' => 'update-user', 'display_name' => 'Edit User', 'group' => 'user', 'description' => 'Allow editing user details'],
            ['name' => 'delete-user', 'display_name' => 'Delete User', 'group' => 'user', 'description' => 'Allow deleting users'],

            // Role permissions
            ['name' => 'create-role', 'display_name' => 'Create Role', 'group' => 'role', 'description' => 'Allow creating new roles'],
            ['name' => 'read-role', 'display_name' => 'View Roles', 'group' => 'role', 'description' => 'Allow viewing role list'],
            ['name' => 'update-role', 'display_name' => 'Edit Role', 'group' => 'role', 'description' => 'Allow editing role details'],
            ['name' => 'delete-role', 'display_name' => 'Delete Role', 'group' => 'role', 'description' => 'Allow deleting roles'],

            // Permission permissions
            ['name' => 'create-permission', 'display_name' => 'Create Permission', 'group' => 'permission', 'description' => 'Allow creating new permissions'],
            ['name' => 'read-permission', 'display_name' => 'View Permissions', 'group' => 'permission', 'description' => 'Allow viewing permission list'],
            ['name' => 'update-permission', 'display_name' => 'Edit Permission', 'group' => 'permission', 'description' => 'Allow editing permission details'],
            ['name' => 'delete-permission', 'display_name' => 'Delete Permission', 'group' => 'permission', 'description' => 'Allow deleting permissions'],
            ['name' => 'assign-permission', 'display_name' => 'Assign Permissions', 'group' => 'permission', 'description' => 'Allow assigning permissions to roles'],

            // Course permissions
            ['name' => 'create-course', 'display_name' => 'Create Course', 'group' => 'course', 'description' => 'Allow creating courses'],
            ['name' => 'read-course', 'display_name' => 'View Courses', 'group' => 'course', 'description' => 'Allow viewing courses'],
            ['name' => 'update-course', 'display_name' => 'Edit Course', 'group' => 'course', 'description' => 'Allow editing courses'],
            ['name' => 'delete-course', 'display_name' => 'Delete Course', 'group' => 'course', 'description' => 'Allow deleting courses'],

            // Assignment permissions
            ['name' => 'create-assignment', 'display_name' => 'Create Assignment', 'group' => 'assignment', 'description' => 'Allow creating assignments'],
            ['name' => 'read-assignment', 'display_name' => 'View Assignments', 'group' => 'assignment', 'description' => 'Allow viewing assignments'],
            ['name' => 'update-assignment', 'display_name' => 'Edit Assignment', 'group' => 'assignment', 'description' => 'Allow editing assignments'],
            ['name' => 'delete-assignment', 'display_name' => 'Delete Assignment', 'group' => 'assignment', 'description' => 'Allow deleting assignments'],
            ['name' => 'grade-assignment', 'display_name' => 'Grade Assignment', 'group' => 'assignment', 'description' => 'Allow grading assignments'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p['name']], $p);
        }

        // Assign permissions to roles
        $superadmin = Role::where('name', 'superadmin')->first();
        $admin = Role::where('name', 'admin')->first();
        $teacher = Role::where('name', 'teacher')->first();
        $student = Role::where('name', 'student')->first();

        // Superadmin gets all permissions
        if ($superadmin) {
            $allPermissions = Permission::pluck('id')->toArray();
            $superadmin->permissions()->sync($allPermissions);
        }

        // Admin gets all admin permissions (user, role, permission, course, assignment management)
        if ($admin) {
            $adminPermissions = Permission::whereIn('group', ['user', 'role', 'permission', 'course', 'assignment'])->pluck('id')->toArray();
            $admin->permissions()->sync($adminPermissions);
        }

        // Teacher gets course and assignment management permissions
        if ($teacher) {
            $teacherPermissions = Permission::whereIn('name', [
                'read-course', 'update-course',
                'create-assignment', 'read-assignment', 'update-assignment', 'grade-assignment'
            ])->pluck('id')->toArray();
            $teacher->permissions()->sync($teacherPermissions);
        }

        // Student gets course and assignment viewing permissions
        if ($student) {
            $studentPermissions = Permission::whereIn('name', [
                'read-course', 'read-assignment'
            ])->pluck('id')->toArray();
            $student->permissions()->sync($studentPermissions);
        }
    }
}
