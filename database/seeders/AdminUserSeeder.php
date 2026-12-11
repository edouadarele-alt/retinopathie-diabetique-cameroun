<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole) {
            User::updateOrCreate(
                ['email' => 'admin@lumieyes.com'],
                [
                    'name' => 'Administrateur',
                    'email' => 'admin@lumieyes.com',
                    'password' => Hash::make('password123'),
                    'role_id' => $adminRole->id,
                    'is_active' => true,
                ]
            );
        }
    }
}