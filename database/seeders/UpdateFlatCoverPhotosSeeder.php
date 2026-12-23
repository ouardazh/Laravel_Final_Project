<?php

namespace Database\Seeders;

use App\Models\Flat;
use Illuminate\Database\Seeder;

class UpdateFlatCoverPhotosSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'flats/alhoceima-apartment-1.jpg',
            'flats/alhoceima-apartment-2.jpg',
            'flats/alhoceima-apartment-3.jpg',
            'flats/alhoceima-apartment-4.jpg',
            'flats/alhoceima-apartment-5.jpg',
            'flats/alhoceima-apartment-6.jpg',
        ];

        $flats = Flat::with([
            'photos' => function ($query) {
                $query->orderBy('position')->orderBy('id');
            }
        ])->orderBy('id')->get();

        foreach ($flats as $index => $flat) {

            $image = $images[$index % count($images)];

            $coverPhoto = $flat->photos->first();

            if ($coverPhoto) {

                $coverPhoto->update([
                    'path' => $image,
                    'position' => 1,
                ]);

            } else {

                $flat->photos()->create([
                    'path' => $image,
                    'position' => 1,
                ]);

            }
        }
    }
}
