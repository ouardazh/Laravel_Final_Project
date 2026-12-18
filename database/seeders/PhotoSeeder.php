<?php

namespace Database\Seeders;

use App\Models\Flat;
use App\Models\Photo;
use Illuminate\Database\Seeder;

class PhotoSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'flats/apartment-1.jpg',
            'flats/apartment-2.jpg',
            'flats/apartment-3.jpg',
        ];

        foreach (Flat::all() as $flat) {
            $photos = $flat->photos()->orderBy('position')->get();

            if ($photos->isEmpty()) {
                foreach ($images as $index => $image) {
                    Photo::create([
                        'flat_id' => $flat->id,
                        'path' => $image,
                        'position' => $index + 1,
                    ]);
                }

                continue;
            }

            foreach ($photos as $index => $photo) {
                $photo->update([
                    'path' => $images[$index % count($images)],
                ]);
            }
        }
    }
}