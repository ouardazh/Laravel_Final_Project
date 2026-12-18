<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            NeighborhoodSeeder::class,
            AmenitySeeder::class,
            RoleSeeder::class,
            FlatSeeder::class,
            PhotoSeeder::class,
        ]);
    }
}