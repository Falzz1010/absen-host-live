<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles first
        $adminRole = \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        $hostRole = \Spatie\Permission\Models\Role::create(['name' => 'host']);
        
        // Create Super Admin role
        $superAdminRole = \Spatie\Permission\Models\Role::create(['name' => 'Super Admin']);

        // Seed permissions
        $this->call(PermissionSeeder::class);

        // Create Admin User
        $admin = User::create([
            'name' => 'Admin Naufal',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $admin->assignRole(['admin', 'Super Admin']);

        // Create Host User
        $host = User::create([
            'name' => 'Host Naufal',
            'email' => 'host@host.com',
            'password' => Hash::make('password'),
            'role' => 'host',
            'shift' => 'malam',
            'join_date' => now()->subMonths(3),
        ]);
        $host->assignRole('host');
    }
}
