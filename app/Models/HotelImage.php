<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class HotelImage extends Model
{
    protected $fillable = ['hotel_id','path' , 'position'];
    protected $appends = ['url'];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    // url absolue prête pour le front
    public function getUrlAttribute(): ?string
    {
        // transforme "/storage/xxx" en "http://127.0.0.1:8001/storage/xxx"
        return $this->path ? URL::to(Storage::url($this->path)) : null;
        // équivalent possible :
        // return $this->path ? asset('storage/'.$this->path) : null;    
        }
}