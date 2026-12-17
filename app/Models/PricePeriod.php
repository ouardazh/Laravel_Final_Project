<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricePeriod extends Model
{
    protected $fillable = [
        'flat_id',
        'start_date',
        'end_date',
        'price_per_night',
    ];

    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }
}
