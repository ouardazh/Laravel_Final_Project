<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BlockedDate;
use App\Models\PricePeriod;



class Flat extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'neighborhood_id',
        'title',
        'description',
        'address',
        'rooms',
        'beds',
        'bathrooms',
        'max_guests',
        'price_per_night',
        'cleaning_fee',
        'min_nights',
        'is_published',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
    public function amenities()
    {
        return $this->belongsToMany(Amenity::class);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
    public function pricePeriods()
    {
        return $this->hasMany(PricePeriod::class);
    }
    public function blockedDates()
    {
        return $this->hasMany(BlockedDate::class);
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
