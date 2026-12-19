<?php

namespace Database\Seeders;

use App\Models\Neighborhood;
use Illuminate\Database\Seeder;

class NeighborhoodSeeder extends Seeder
{
    public function run(): void
    {
        $neighborhoods = [
            [
                'name' => 'Cala Bonita',
                'description' => 'Beautiful coastal area near the beach.',
                'beach_distance_km' => 0.2,
                'photo' => 'neighborhoods/cala-bonita.jpg',
            ],
            [
                'name' => 'Sfiha',
                'description' => 'Popular seaside area with beautiful views.',
                'beach_distance_km' => 0.5,
                'photo' => 'neighborhoods/sfiha.jpg',
            ],
            [
                'name' => 'Mirador',
                'description' => 'Quiet residential area with sea views.',
                'beach_distance_km' => 1.0,
                'photo' => 'neighborhoods/mirador.jpg',
            ],
            [
                'name' => 'Centre Ville',
                'description' => 'Central area close to shops and services.',
                'beach_distance_km' => 0.8,
                'photo' => 'neighborhoods/centre-ville.jpg',
            ],
            [
                'name' => 'Quemado',
                'description' => 'Famous beach area in Al Hoceima.',
                'beach_distance_km' => 0.3,
                'photo' => 'neighborhoods/quemado.jpg',
            ],
            [
                'name' => 'Bades',
                'description' => 'Residential area near the coast.',
                'beach_distance_km' => 1.5,
                'photo' => 'neighborhoods/bades.jpg',
            ],
            [
                'name' => 'Boujibar',
                'description' => 'Residential neighborhood in Al Hoceima.',
                'beach_distance_km' => 2.0,
                'photo' => 'neighborhoods/boujibar.jpg',
            ],
        ];

        foreach ($neighborhoods as $neighborhood) {
            Neighborhood::updateOrCreate(
                ['name' => $neighborhood['name']],
                $neighborhood
            );
        }
    }
}