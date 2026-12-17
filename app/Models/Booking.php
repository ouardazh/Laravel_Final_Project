<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'flat_id',
        'user_id',
        'start_date',
        'end_date',
        'guests',
        'nights',
        'subtotal',
        'cleaning_fee',
        'discount',
        'total',
        'deposit',
        'message',
        'status',
    ];


    public function flat()
    {
        return $this->belongsTo(Flat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
