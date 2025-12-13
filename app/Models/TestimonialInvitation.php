<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimonialInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'email',
        'name',
        'location',
        'omra_title',   
        'avatar_url',
        'token',
        'sent_at',
        'submitted_at',
        'expires_at',
    ];

    protected $dates = ['sent_at', 'submitted_at', 'expires_at'];

    protected $casts = [
    'sent_at' => 'datetime',
    'expires_at' => 'datetime',
    'submitted_at' => 'datetime',
    ];


    public function reservation()
    {
        return $this->belongsTo(\App\Models\Reservation::class);
    }
}
