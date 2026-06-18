<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Role;
use Illuminate\Support\Str;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'description' => 'System Developer / Agency internal team',
            ],
            [
                'name' => 'Admin',
                'description' => 'Store administrator',
            ],
            [
                'name' => 'Merchant',
                'description' => 'Store owner',
            ],
            [
                'name' => 'Customer',
                'description' => 'End user / Buyer',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => Str::slug($role['name'])],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                ]
            );
        }
    }
}
