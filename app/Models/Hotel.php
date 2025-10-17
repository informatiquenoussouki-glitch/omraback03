<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $fillable = [
        'name',
        'stars',
        'city',
        'description',         
        'distance_to_haram' ,
        'address','lat','lng', // 'google_embed_url'

        'map_embed_src',
    ];  
        
    protected $casts = [
        'stars' => 'integer',
        'distance_to_haram' => 'string', 
    ];

    public function images()
    {
        return $this->hasMany(\App\Models\HotelImage::class);
    }

     public function omrasMakkah()
    {
        return $this->hasMany(Omra::class, 'makkah_hotel_id');
    }

    public function omrasMedina()
    {
        return $this->hasMany(Omra::class, 'medina_hotel_id');
    }

    // Toutes les omras (Makkah OU Médine) en une seule relation via union
    public function omras()
    {
        // Eloquent ne merge pas 2 FK en 1 relation « officielle »,
        // donc on utilisera deux whereHas dans le contrôleur (ci-dessous).
        return $this->omrasMakkah(); // placeholder si besoin
    }
}
