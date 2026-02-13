<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'email',
        'dietary_restrictions',
        'guests_count',
        'guests_details',
        'status',
        'cancel_token',
        'cancelled_at',
    ];

    protected $casts = [
        'guests_details' => 'array',
        'cancelled_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
