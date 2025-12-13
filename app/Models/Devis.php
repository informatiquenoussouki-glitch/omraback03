<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Devis extends Model
{
    protected $table = 'devis';
    protected $appends = ['pdf_url'];

    protected $fillable = [
        'reservation_id', 'user_id', 'omra_id', 'numero_devis', 'reference',
        'prix_unitaire_adulte', 'prix_unitaire_enfant', 'prix_unitaire_bebe',
        'montant_total', 'nom_client', 'prenom_client', 'email_client',
        'tel_client', 'adresse_client', 'omra_titre', 'ville_depart',
        'hotel_makkah', 'hotel_medina', 'nuit_makkah', 'nuit_medina',
        'pension', 'date_depart', 'date_retour', 'duree_jours', 'type_chambre',
        'adultes', 'enfants', 'bebes', 'statut', 'date_emission',
        'date_expiration','pdf_path',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function omra()
    {
        return $this->belongsTo(Omra::class);
    }

    /**
     * Génère un numero_devis vraiment unique.
     */
    protected static function generateUniqueNumeroDevis(int $userId = 0): string
    {
        do {
            // userId + date + heure + 3 chiffres aléatoires
            $numero = sprintf(
                '%d%s%03d',
                $userId,
                now()->format('YmdHis'),
                random_int(0, 999)
            );
        } while (self::where('numero_devis', $numero)->exists());

        return $numero;
    }

    /**
     * Génère une référence unique du type DV-XXXXXXXX
     */
    protected static function generateUniqueReference(): string
    {
        do {
            $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $ref = '';
            for ($i = 0; $i < 8; $i++) {
                $ref .= $letters[random_int(0, 25)];
            }
            $reference = 'DV-' . $ref;
        } while (self::where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * ✅ Crée un devis complet à partir d'une réservation existante.
     */
    public static function createFromReservation(\App\Models\Reservation $reservation)
    {
        $user = $reservation->user;
        $omra = $reservation->omra;

        // ✅ On force des valeurs numériques (jamais null)
        $adultes = (int) ($reservation->adultes ?? 0);
        $enfants = (int) ($reservation->enfants ?? 0);
        $bebes   = (int) ($reservation->bebes   ?? 0);

        // ✅ Calcul du prix selon le type de chambre
        $prixAdulte = match ($reservation->type_chambre) {
            'single'    => $omra->price_single   ?? 0,
            'double'    => $omra->price_double   ?? 0,
            'triple'    => $omra->price_triple   ?? 0,
            'quadruple' => $omra->price_quadruple ?? 0,
            default     => $omra->price_from     ?? 0,
        };

        $prixEnfant = $prixAdulte - 70;
        $prixBebe   = 400;

        // ✅ Calcul total avec les variables castées
        $total = ($prixAdulte * $adultes)
               + ($prixEnfant * $enfants)
               + ($prixBebe   * $bebes);

        // ✅ Données de l’Omra
        $dateDepart  = $omra->date_start      ?? null;
        $dateRetour  = $omra->date_end        ?? null;
        $dureeJours  = $omra->duration_days   ?? null;
        $villeDepart = $omra->departure_city  ?? 'Non spécifiée';
        $pension     = $omra->pension         ?? 'Non spécifiée';
        $dateExpiration = now()->addDays(1);

        // 🔐 Génération des identifiants uniques AVANT le create()
        $userIdForNumber = $user->id ?? 0;
        $numero          = self::generateUniqueNumeroDevis($userIdForNumber);
        $reference       = self::generateUniqueReference();

        // ✅ Création directe du devis (pas de TEMP + update)
        $devis = self::create([
            'reservation_id' => $reservation->id,
            'user_id'        => $user->id  ?? null,
            'omra_id'        => $omra->id  ?? null,
            'numero_devis'   => $numero,
            'reference'      => $reference,

            'prix_unitaire_adulte' => $prixAdulte,
            'prix_unitaire_enfant' => $prixEnfant,
            'prix_unitaire_bebe'   => $prixBebe,
            'montant_total'        => $total,

            'nom_client'     => $reservation->nom,
            'prenom_client'  => $reservation->prenom,
            'email_client'   => $reservation->email,
            'tel_client'     => $reservation->tel,
            'adresse_client' => $reservation->adresse,

            'omra_titre'     => $omra->title ?? 'Omra sans titre',
            'ville_depart'   => $villeDepart,
            'hotel_makkah'   => $omra->makkahHotel->name  ?? 'N/A',
            'hotel_medina'   => $omra->medinaHotel->name  ?? 'N/A',
            'nuit_makkah'    => $omra->makkah_nights      ?? 0,
            'nuit_medina'    => $omra->medina_nights      ?? 0,
            'pension'        => $pension,
            'date_depart'    => $dateDepart,
            'date_retour'    => $dateRetour,
            'duree_jours'    => $dureeJours,

            'type_chambre'   => $reservation->type_chambre,
            'adultes'        => $adultes,
            'enfants'        => $enfants,
            'bebes'          => $bebes,

            'date_expiration'=> $dateExpiration,
            'date_emission'  => now(),
            'statut'         => 'en_attente',
        ]);

        return $devis;
    }

    public function getPdfUrlAttribute()
    {
        return url($this->pdf_path);
    }
}
