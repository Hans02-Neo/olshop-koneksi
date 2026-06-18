<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use \Illuminate\Database\Console\Seeds\WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            SettingsSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}

