<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecommendationLog extends Model
{
    protected $fillable = [
        'booking_id',
        'old_destination_id',
        'new_destination_id',
        'reason',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function oldDestination(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'old_destination_id');
    }

    public function newDestination(): BelongsTo
    {
        return $this->belongsTo(Destination::class, 'new_destination_id');
    }
}