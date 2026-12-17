<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedDate extends Model
{
    protected $fillable = [
        'flat_id',
        'start_date',
        'end_date',
        'reason',
    ];

    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }
}
