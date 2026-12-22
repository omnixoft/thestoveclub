<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RestaurantSystemSeeder extends Seeder
{
    public function run()
    {
        // Branch Manager Role Create Karein
        $branchRole = Role::firstOrCreate(['name' => 'branch'], ['guard_name' => 'web']);

        // Branch Manager ko sirf zaroori permissions dein
        $branchRole->syncPermissions([
            'order.view',
            'order.create',
            'order.edit',
            'chatbot.order.view',
        ]);

        $user = User::create([
            'name' => 'Kashif Manager',
            'email' => 'kashif@branch.com',
            'password' => Hash::make('password123'),
            'restaurant_id' => 1, // Restaurant ID
            'branch_id' => 2,     // Branch ID (Jo branch manager ki hai)
        ]);

        $user->assignRole('branch');
    }
}
