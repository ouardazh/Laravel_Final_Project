<?php

namespace Database\Seeders;

use App\Models\Flat;
use App\Models\Photo;
use Illuminate\Database\Seeder;

class PhotoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Flat::all() as $flat) {

            if ($flat->photos()->exists()) {
                continue;
            }

            $numberOfPhotos = fake()->numberBetween(3, 6);

            for ($i = 1; $i <= $numberOfPhotos; $i++) {
                Photo::create([
                    'flat_id' => $flat->id,
                    'path' => 'flats/' . fake()->uuid() . '.jpg',
                    'position' => $i,
                ]);
            }
        }
    }
}