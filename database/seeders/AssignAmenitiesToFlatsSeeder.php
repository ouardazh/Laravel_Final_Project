<?php

namespace Database\Seeders;

use App\Models\Flat;
use Illuminate\Database\Seeder;

class AssignAmenitiesToFlatsSeeder extends Seeder
{
    public function run(): void
    {
        $flats = Flat::orderBy('id')->get();

        $amenitiesByCount = [
            [1],             // 1 Amenity
            [1, 5],          // 2 Amenities
            [1, 2, 5],       // 3 Amenities
            [1, 2, 3, 5],    // 4 Amenities
        ];

        foreach ($flats as $index => $flat) {
            $selectedAmenities = $amenitiesByCount[$index % 4];

            $flat->amenities()->sync($selectedAmenities);
        }
    }
}
