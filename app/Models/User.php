<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

  protected $fillable = [
    'civilite',
    'nom',
    'prenom',
    'email',
    'tel',
    'adresse',
    'code_postal',
    'ville',
    'pays',
    'etat_region',
  'password', // ✅ AJOUT ICI

    'photo',
    'role',
];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Laravel 10+ hash automatique (OK)
    ];
}
