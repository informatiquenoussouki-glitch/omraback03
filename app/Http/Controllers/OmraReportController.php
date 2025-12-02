<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Omra;
use App\Models\Reservation;

class OmraReportController extends Controller
{
    public function monthlyReport(Request $request)
{
    $year  = $request->get('year');
    $month = $request->get('month');

    if (!$year || !$month) {
        return response()->json([
            "success" => false,
            "message" => "year & month requis. Exemple : ?year=2025&month=12"
        ], 400);
    }

    // 1️⃣ Récupère les Omras du mois
    $omras = Omra::with(['makkahHotel', 'medinaHotel'])
        ->whereYear('date_start', $year)
        ->whereMonth('date_start', $month)
        ->get();

    // 2️⃣ Statistiques PAR OMRA
   $omrasFormatted = $omras->map(function ($omra) {

    $reservations = Reservation::where('omra_id', $omra->id)->get();

    // Statuts
    $countPayes    = $reservations->where('etat_reservation', 'paye')->count();
    $countAcompte  = $reservations->where('etat_reservation', 'acompte_paye')->count();
    $countAttente  = $reservations->where('etat_reservation', 'en_attente')->count();

    // Annulés = annule + expire
    $countAnnules  =
        $reservations->where('etat_reservation', 'annule')->count() +
        $reservations->where('etat_reservation', 'expire')->count();

    // 🚫 Exclure les réservations annulées complètement
    $reservationsNonAnnulees = $reservations->filter(function ($r) {
        return !in_array($r->etat_reservation, ['annule', 'expire']);
    });

    // ✔️ Réservations totales excluant annulées
    $reservationsTotal = $reservationsNonAnnulees->count();

    // ✔️ Pèlerins — SANS les annulés
    $totalAdultes = $reservationsNonAnnulees->sum('adultes');
    $totalEnfants = $reservationsNonAnnulees->sum('enfants');
    $totalBebes   = $reservationsNonAnnulees->sum('bebes');

    return [
        "id" => $omra->id,
        "title" => $omra->title,
        "type" => $omra->type,
        "date_start" => $omra->date_start,
        "date_end" => $omra->date_end,
        "duration_days" => $omra->duration_days,

        // Hôtels & nuits
        "medina_nights" => $omra->medina_nights,
        "makkah_nights" => $omra->makkah_nights,
        "medina_hotel" => [
            "name" => optional($omra->medinaHotel)->name,
            "stars" => optional($omra->medinaHotel)->stars,
            "distance" => optional($omra->medinaHotel)->distance_to_haram,
        ],
        "makkah_hotel" => [
            "name" => optional($omra->makkahHotel)->name,
            "stars" => optional($omra->makkahHotel)->stars,
            "distance" => optional($omra->makkahHotel)->distance_to_haram,
        ],

        // Prix
        "price_single"     => $omra->price_single,
        "price_double"     => $omra->price_double,
        "price_triple"     => $omra->price_triple,
        "price_quadruple"  => $omra->price_quadruple,

        // 📊 Statistiques internes
        "reservations_total"   => $reservationsTotal,   // sans annulés
        "reservations_payes"   => $countPayes,
        "reservations_acompte" => $countAcompte,
        "reservations_attente" => $countAttente,
        "reservations_annule"  => $countAnnules,        // uniquement annulés

        // 👤 Pèlerins — exclure annulés
        "total_adultes"  => $totalAdultes,
        "total_enfants"  => $totalEnfants,
        "total_bebes"    => $totalBebes,
        "total_pelerins" => $totalAdultes + $totalEnfants + $totalBebes,
    ];
});



   // -----------------------------------------
    // 3️⃣ CONDITIONS GLOBAL STATS
    // -----------------------------------------

    // Date aujourd’hui
    $currentYear  = date('Y');
    $currentMonth = date('m');

    // ⚠️ Si le mois demandé est dans le futur → pas de stats
    if ($year > $currentYear || ($year == $currentYear && $month > $currentMonth)) {
        return response()->json([
            "success" => true,
            "year" => $year,
            "month" => $month,
            "omras" => $omrasFormatted,
            "global_stats" => null // 🚫 ne pas afficher
        ]);
    }

    // ✔️ Sinon → calcul stats globales
    $reservationsMonth = Reservation::whereYear('created_at', $year)
        ->whereMonth('created_at', $month)
        ->get();

    $global = [
        "total_reservations" => $reservationsMonth->count(),
        "total_adultes"      => $reservationsMonth->sum('adultes'),
        "total_enfants"      => $reservationsMonth->sum('enfants'),
        "total_bebes"        => $reservationsMonth->sum('bebes'),
        "total_pelerins"     =>
            $reservationsMonth->sum('adultes') +
            $reservationsMonth->sum('enfants') +
            $reservationsMonth->sum('bebes'),
    ];

    return response()->json([
        "success" => true,
        "year" => $year,
        "month" => $month,
        "omras" => $omrasFormatted,
        "global_stats" => $global // ✔️ visible uniquement si mois <= actuel
    ]);
}

     
}
