<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions for each resource
        $permissions = [
            // User Management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'restore_users',
            'force_delete_users',
            
            // Attendance Management
            'view_attendances',
            'create_attendances',
            'edit_attendances',
            'delete_attendances',
            'restore_attendances',
            'force_delete_attendances',
            
            // Leave Management
            'view_leaves',
            'create_leaves',
            'edit_leaves',
            'delete_leaves',
            'approve_leaves',
            'reject_leaves',
            'restore_leaves',
            'force_delete_leaves',
            
            // Schedule Management
            'view_schedules',
            'create_schedules',
            'edit_schedules',
            'delete_schedules',
            'restore_schedules',
            'force_delete_schedules',
            
            // Dashboard & Reports
            'view_dashboard',
            'view_reports',
            'export_reports',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Get roles
        $adminRole = Role::findByName('admin');
        $hostRole = Role::findByName('host');

        // Assign permissions to admin role (full access except force delete)
        $adminRole->givePermissionTo([
            'view_users', 'create_users', 'edit_users', 'delete_users', 'restore_users',
            'view_attendances', 'create_attendances', 'edit_attendances', 'delete_attendances', 'restore_attendances',
            'view_leaves', 'create_leaves', 'edit_leaves', 'delete_leaves', 'approve_leaves', 'reject_leaves', 'restore_leaves',
            'view_schedules', 'create_schedules', 'edit_schedules', 'delete_schedules', 'restore_schedules',
            'view_dashboard', 'view_reports', 'export_reports',
        ]);

        // Assign limited permissions to host role (view and create own records)
        $hostRole->givePermissionTo([
            'view_attendances', 'create_attendances',
            'view_leaves', 'create_leaves',
            'view_schedules',
            'view_dashboard',
        ]);

        echo "Permissions created and assigned successfully!\n";
    }
}
