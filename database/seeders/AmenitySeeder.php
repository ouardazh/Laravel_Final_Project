<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        Amenity::insertOrIgnore([
            ['name' => 'Wi-Fi'],
            ['name' => 'Air Conditioning'],
            ['name' => 'Parking'],
            ['name' => 'Swimming Pool'],
            ['name' => 'Kitchen'],
            ['name' => 'Washing Machine'],
            ['name' => 'TV'],
            ['name' => 'Balcony'],
            ['name' => 'Sea View'],
            ['name' => 'Elevator'],
        ]);
    }
}