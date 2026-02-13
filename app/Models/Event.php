<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'date_start',
        'date_end',
        'location',
        'cover_image',
        'is_public',
        'max_participants',
        'max_guests_per_registration',
    ];


public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }

    public function availableSpots()
    {
        if (!$this->max_participants) {
            return 999; // Illimité si pas de max défini
        }
        
        $totalRegistered = $this->registrations()
            ->where('status', 'confirmed')
            ->sum('guests_count') + $this->registrations()->where('status', 'confirmed')->count();
        
        return $this->max_participants - $totalRegistered;
    }

    public function isFull()
    {
        return $this->availableSpots() <= 0;
    }   
    

}



