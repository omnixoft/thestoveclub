<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminPermissionSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1️⃣ Permissions
        |--------------------------------------------------------------------------
        */
        $permissions = [

            // Restaurant
            'restaurant.view',
            'restaurant.create',
            'restaurant.edit',
            'restaurant.delete',

            // Branch
            'branch.view',
            'branch.create',
            'branch.edit',
            'branch.delete',

            // Orders
            'order.view',
            'order.create',
            'order.edit',
            'order.delete',
            'order.assign.rider',

            // Tables
            'table.view',
            'table.manage',

            // Delivery
            'delivery.view',
            'delivery.status.update',

            // Chatbot
            'chatbot.order.create',
            'chatbot.order.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ Roles
        |--------------------------------------------------------------------------
        */

        // Super Admin
        $superAdmin = Role::firstOrCreate(
            ['name' => 'super-admin'],
            ['guard_name' => 'web', 'condition_dashboards' => 1]
        );

        // Restaurant Admin
        $restaurantAdmin = Role::firstOrCreate(
            ['name' => 'Restaurant'],
            ['guard_name' => 'web', 'condition_dashboards' => 2]
        );

        // Branch Manager
        $branchManager = Role::firstOrCreate(
            ['name' => 'branch'],
            ['guard_name' => 'web', 'condition_dashboards' => 3]
        );
        $cashier = Role::firstOrCreate(
            ['name' => 'branch-casher'],
            ['guard_name' => 'web', 'condition_dashboards' => 6]
        );

        // Waiter
        $waiter = Role::firstOrCreate(
            ['name' => 'waiter'],
            ['guard_name' => 'web', 'condition_dashboards' => 4]
        );

        // Rider
        $rider = Role::firstOrCreate(
            ['name' => 'rider'],
            ['guard_name' => 'web', 'condition_dashboards' => 5]
        );
      

        /*
        |--------------------------------------------------------------------------
        | 3️⃣ Assign Permissions
        |--------------------------------------------------------------------------
        */

        // Super Admin → ALL
        $superAdmin->syncPermissions(Permission::all());

        // Restaurant Admin
        $restaurantAdmin->syncPermissions([
            'branch.view',
            'branch.create',
            'branch.edit',
            'branch.delete',
            'order.view',
            'order.edit',
        ]);

        // Branch Manager
        $branchManager->syncPermissions([
            'order.view',
            'order.create',
            'order.edit',
            'order.assign.rider',
            'table.view',
            'table.manage',
            'chatbot.order.view',
        ]);

        // Waiter
        $waiter->syncPermissions([
            'order.view',
            'order.create',
            'table.view',
        ]);

        // Rider
        $rider->syncPermissions([
            'delivery.view',
            'delivery.status.update',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 4️⃣ Create Super Admin User
        |--------------------------------------------------------------------------
        */
        $user = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );

        if (!$user->hasRole('super-admin')) {
            $user->assignRole($superAdmin);
        }
    }
}
