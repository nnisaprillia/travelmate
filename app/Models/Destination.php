<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'city',
        'category',
        'description',
        'price',
        'rating',
        'latitude',
        'longitude',
        'image',
        'is_open',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}