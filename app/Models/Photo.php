<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = [
        'flat_id',
        'path',
        'position',
    ];

    public function flat()
    {
       return $this->belongsTo(Flat::class);
    }
}
