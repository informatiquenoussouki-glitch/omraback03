<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use App\Models\Reservation;

class Omra extends Model
{
    protected $fillable = [
    'title','description','image_path','month','year',
    'date_start','date_end','duration_days',
    'makkah_hotel_id','medina_hotel_id','makkah_nights','medina_nights',
    'price_from','price_single','price_double','price_triple','price_quadruple',
    'transfer_included','flight_included','pension',   // <—
    'includes','excludes',
    'program_days',
    'type',
    'status',
    'departure_city', 
    'trip',
    'places',
    ];

    protected $casts = [
        'date_start' => 'date:Y-m-d',     // ou 'datetime' si ta colonne est DATETIME
        'date_end'   => 'date:Y-m-d',
        'transfer_included' => 'boolean',
        'flight_included'   => 'boolean',
        'includes' => 'array',
        'excludes' => 'array',
        'program_days' => 'array',   // ← renvoie un tableau PHP automatiquement
        'places' => 'integer',
    ];

    protected $appends = [
        'remaining_places',
    ];

    // Optionnel: constantes utiles
    public const STATUS_BROUILLON   = 'Brouillon';
    public const STATUS_PUBLIER     = 'Publier';
    public const STATUS_ARCHIVER    = 'Archiver';

    // Alias pour compat: évite "Undefined constant …STATUS_PUBLIE"
    public const STATUS_PUBLIE  = self::STATUS_PUBLIER;   // alias
    public const STATUS_ARCHIVE = self::STATUS_ARCHIVER;   // alias

    // Archivage auto si la date de départ est passée
    public function autoArchiveIfPast(): void
    {
        if ($this->date_start && now()->startOfDay()->gt($this->date_start)) {
            if ($this->status !== self::STATUS_ARCHIVER) {
                $this->forceFill(['status' => self::STATUS_ARCHIVER])->save();
            }
        }
    }

    
    public function scopeFuture($q){
        return $q->whereDate('date_start', '>=', Carbon::today())
                ->where('status', '!=', self::STATUS_ARCHIVER);
    }

    public function scopePublished($q){
        return $q->where('status', self::STATUS_PUBLIE);
    }

    public function makkahHotel() { 
        return $this->belongsTo(Hotel::class, 'makkah_hotel_id'); 
    }

    public function medinaHotel() { 
        return $this->belongsTo(Hotel::class, 'medina_hotel_id'); 
    }


    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }


    /** ✅ Accessor : calcule automatiquement les places restantes */
    public function getRemainingPlacesAttribute(): int
    {
        if ($this->places === null) {
            return 0;
        }

        $used = $this->reservations()
            // ->where('status', 'CONFIRMEE') // si tu ajoutes un statut après
            ->selectRaw('COALESCE(SUM(adultes + enfants + bebes), 0) as total')
            ->value('total');

        $remaining = (int) $this->places - (int) $used;

        return max(0, $remaining);
    }
    
}
