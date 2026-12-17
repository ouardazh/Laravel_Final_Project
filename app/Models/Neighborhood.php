<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Neighborhood extends Model
{
     protected $fillable = [
        'name',
        'description',
        'beach_distance_km',
        'photo',
    ];
    public function flats()
    {
       return $this->hasMany(Flat::class);
    }
}
