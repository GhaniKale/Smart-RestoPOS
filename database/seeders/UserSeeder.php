<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin123!'),
            ]
        );

        $cashier = User::updateOrCreate(
            ['email' => 'cashier@gmail.com'],
            [
                'name' => 'Cashier',
                'password' => Hash::make('Cashier123!'),
            ]
        );

        $kitchen = User::updateOrCreate(
            ['email' => 'kitchen@gmail.com'],
            [
                'name' => 'Kitchen',
                'password' => Hash::make('Kitchen123!'),
            ]
        );

        UserRole::updateOrCreate(
            ['user_id' => $admin->id, 'role' => 'admin'],
            []
        );
        UserRole::updateOrCreate(
            ['user_id' => $cashier->id, 'role' => 'cashier'],
            []
        );
        UserRole::updateOrCreate(
            ['user_id' => $kitchen->id, 'role' => 'kitchen'],
            []
        );
    }
}
