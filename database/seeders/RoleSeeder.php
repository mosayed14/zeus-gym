<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Users Management
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'approve-users',
            
            // Subscription Plans
            'view-subscription-plans',
            'create-subscription-plans',
            'edit-subscription-plans',
            'delete-subscription-plans',
            
            // User Subscriptions
            'view-user-subscriptions',
            'create-user-subscriptions',
            'edit-user-subscriptions',
            'delete-user-subscriptions',
            'approve-subscriptions',
            
            // Payments
            'view-payments',
            'approve-payments',
            'reject-payments',
            
            // Attendance
            'view-attendance',
            'scan-attendance',
            'view-staff-attendance',
            
            // Classes
            'view-classes',
            'create-classes',
            'edit-classes',
            'delete-classes',
            'book-classes',
            
            // Trainers
            'view-trainers',
            'create-trainers',
            'edit-trainers',
            'delete-trainers',
            
            // Videos
            'view-videos',
            'create-videos',
            'edit-videos',
            'delete-videos',
            
            // Reports
            'view-reports',
            'export-reports',
            
            // Dashboard
            'view-dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->givePermissionTo([
            'view-users', 'create-users', 'edit-users', 'approve-users',
            'view-subscription-plans', 'create-subscription-plans', 'edit-subscription-plans',
            'view-user-subscriptions', 'create-user-subscriptions', 'edit-user-subscriptions', 'approve-subscriptions',
            'view-payments', 'approve-payments', 'reject-payments',
            'view-attendance', 'scan-attendance', 'view-staff-attendance',
            'view-classes', 'create-classes', 'edit-classes',
            'view-trainers', 'create-trainers', 'edit-trainers',
            'view-videos', 'create-videos', 'edit-videos',
            'view-reports', 'export-reports',
            'view-dashboard',
        ]);

        $trainer = Role::firstOrCreate(['name' => 'Trainer']);
        $trainer->givePermissionTo([
            'view-users',
            'view-subscription-plans',
            'view-user-subscriptions',
            'view-payments',
            'view-attendance', 'scan-attendance',
            'view-classes', 'create-classes', 'edit-classes',
            'view-trainers',
            'view-videos',
            'view-dashboard',
        ]);

        $staff = Role::firstOrCreate(['name' => 'Staff']);
        $staff->givePermissionTo([
            'view-users',
            'view-subscription-plans',
            'view-user-subscriptions',
            'view-payments',
            'view-attendance', 'scan-attendance',
            'view-classes',
            'view-trainers',
            'view-videos',
            'view-dashboard',
        ]);

        $reception = Role::firstOrCreate(['name' => 'Reception']);
        $reception->givePermissionTo([
            'view-users', 'create-users', 'edit-users', 'approve-users',
            'view-subscription-plans',
            'view-user-subscriptions', 'create-user-subscriptions', 'edit-user-subscriptions',
            'view-payments', 'approve-payments', 'reject-payments',
            'view-attendance', 'scan-attendance', 'view-staff-attendance',
            'view-classes',
            'view-trainers',
            'view-videos',
            'view-dashboard',
        ]);

        $member = Role::firstOrCreate(['name' => 'Member']);
        $member->givePermissionTo([
            'view-classes',
            'book-classes',
            'view-trainers',
            'view-videos',
        ]);
    }
}
