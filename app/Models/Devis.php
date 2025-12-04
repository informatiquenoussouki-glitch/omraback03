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
    'adultes', 'enfants', 'bebes', 'statut', 'date_emission', 'date_expiration','pdf_path', 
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
        'single'    => $omra->price_single  ?? 0,
        'double'    => $omra->price_double  ?? 0,
        'triple'    => $omra->price_triple  ?? 0,
        'quadruple' => $omra->price_quadruple ?? 0,
        default     => $omra->price_from    ?? 0,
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

    // ✅ Étape 1 — Créer un devis brouillon
    $tempNumero = 'TEMP-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

    $devis = self::create([
        'reservation_id' => $reservation->id,
        'user_id'        => $user->id  ?? null,
        'omra_id'        => $omra->id  ?? null,
        'numero_devis'   => $tempNumero,
        'reference'      => 'TEMP-' . strtoupper(Str::random(6)),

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
        'adultes'        => $adultes,   // ✅ plus les champs bruts
        'enfants'        => $enfants,   // ✅ jamais NULL
        'bebes'          => $bebes,     // ✅ jamais NULL

        'date_expiration'=> $dateExpiration,
        'date_emission'  => now(),
        'statut'         => 'en_attente',
    ]);

    // ✅ Étape 2 — Générer le vrai numéro
    $userId = $user->id ?? 0;
    $today = now()->format('Ymd');
    $countToday = self::whereDate('created_at', now()->toDateString())->count();

    $numero = sprintf('%d%s%02d', $userId, $today, $countToday + 1);

    // ✅ Étape 3 — Référence uniquement lettres
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $ref = '';
    for ($i = 0; $i < 8; $i++) {
        $ref .= $letters[random_int(0, 25)];
    }
    $reference = 'DV-' . $ref;

    // ✅ Étape 4 — Mise à jour
    $devis->update([
        'numero_devis' => $numero,
        'reference'    => $reference,
    ]);

    return $devis;
}



public function getPdfUrlAttribute()
{
    return url($this->pdf_path);
}




 


}
