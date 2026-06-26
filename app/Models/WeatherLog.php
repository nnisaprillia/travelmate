<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherLog extends Model
{
    protected $fillable = [
        'city',
        'weather',
        'temperature',
        'humidity',
        'checked_at',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
    ];
}