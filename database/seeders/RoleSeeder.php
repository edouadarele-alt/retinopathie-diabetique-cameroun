<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $defaultRoles = Role::getDefaultRoles();

        foreach ($defaultRoles as $name => $data) {
            Role::updateOrCreate(
                ['name' => $name],
                [
                    'display_name' => $data['display_name'],
                    'description' => $data['description'],
                    'permissions' => $data['permissions']
                ]
            );
        }
    }
}