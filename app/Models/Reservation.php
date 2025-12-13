<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'omra_id',
        'nom',
        'prenom',
        'entreprise',
        'email',
        'tel',
        'adresse',
        'naissance',
        'type_chambre',
        'adultes',
        'enfants',
        'bebes',
        'option',
        'pdf_path',

        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function omra()
    {
        return $this->belongsTo(Omra::class);
    }


    public function devis()
    {
        return $this->hasOne(Devis::class);
    }

    public function testimonialInvitation()
    {
        return $this->hasOne(\App\Models\TestimonialInvitation::class);
    }


}
