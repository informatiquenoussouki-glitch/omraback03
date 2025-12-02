<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservation;
use App\Models\Omra;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\MonthlyReportGenerator;
 
class DashboardController extends Controller
{
public function getStats(Request $request)
{
    $year = $request->query('year');
    $month = $request->query('month');

    if ($year && $month) {

        // 👥 Clients inscrits pendant ce mois
        $totalClients = User::where('role', 'client')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count();

        // 🕋 Omras correspondant au mois choisi
        $omrasDuMois = Omra::where('status', Omra::STATUS_PUBLIE)
            ->where(function ($query) use ($year, $month) {
                $query->whereYear('date_start', $year)
                    ->whereMonth('date_start', $month)
                    ->orWhere(function ($q) use ($year, $month) {
                        $q->whereYear('date_end', $year)
                            ->whereMonth('date_end', $month);
                    });
            })
            ->pluck('id');

        $totalOmras = $omrasDuMois->count();

        // 📅 Réservations créées pendant ce mois (annulées inclus OU pas ?)
        $totalReservations = Reservation::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count();

        // 📌 Récupération des réservations NON ANNULÉES
        $reservationsNonAnnulees = Reservation::whereIn('omra_id', $omrasDuMois)
            ->whereNotIn('etat_reservation', ['annule', 'expire'])
            ->get();

        // 👤 Pèlerins EXCLUANT les annulés
        $totalPelerins = $reservationsNonAnnulees->sum(function ($r) {
            return ($r->adultes ?? 0) + ($r->enfants ?? 0) + ($r->bebes ?? 0);
        });

        // 🎯 Ciblage d’âge EXCLUANT les annulés
        $totalAdults   = $reservationsNonAnnulees->sum('adultes');
        $totalChildren = $reservationsNonAnnulees->sum('enfants');
        $totalBabies   = $reservationsNonAnnulees->sum('bebes');

        // 🏨 Hôtels utilisés
        $hotelIds = Omra::whereIn('id', $omrasDuMois)
            ->select('makkah_hotel_id', 'medina_hotel_id')
            ->get()
            ->flatMap(fn($omra) => [$omra->makkah_hotel_id, $omra->medina_hotel_id])
            ->filter()
            ->unique();

        $totalHotels = Hotel::whereIn('id', $hotelIds)->count();

    } else {
        // 🌍 Données globales
        $totalClients = User::where('role', 'client')->count();
        $totalOmras = Omra::where('status', Omra::STATUS_PUBLIE)->count();
        $totalReservations = Reservation::count();
        $totalHotels = Hotel::count();

        // Réservations non annulées globales
        $reservationsNonAnnulees = Reservation::whereNotIn('etat_reservation', ['annule', 'expire'])->get();

        $totalPelerins = $reservationsNonAnnulees->sum(function ($r) {
            return ($r->adultes ?? 0) + ($r->enfants ?? 0) + ($r->bebes ?? 0);
        });

        $totalAdults   = $reservationsNonAnnulees->sum('adultes');
        $totalChildren = $reservationsNonAnnulees->sum('enfants');
        $totalBabies   = $reservationsNonAnnulees->sum('bebes');
    }

    return response()->json([
        'totalClients'      => $totalClients,
        'totalOmras'        => $totalOmras,
        'totalHotels'       => $totalHotels,
        'totalReservations' => $totalReservations,
        'totalPelerins'     => $totalPelerins,

        // 👶 Nouveaux champs ciblage d'âge
        'totalAdults'       => $totalAdults,
        'totalChildren'     => $totalChildren,
        'totalBabies'       => $totalBabies,
    ]);
}




public function getOmraChart()
{
    $currentYear = date('Y');

    $months = [
        "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
        "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"
    ];

    $confortData = array_fill(0, 12, 0);
    $ecoData = array_fill(0, 12, 0);

    $rows = \DB::table('omras')
        ->join('reservations', 'reservations.omra_id', '=', 'omras.id')
        ->join('devis', 'devis.reservation_id', '=', 'reservations.id')
        ->whereYear('omras.date_start', $currentYear)
        ->selectRaw("
            MONTH(omras.date_start) AS month,
            omras.type AS type,
            SUM(devis.montant_total) AS total
        ")
        ->groupByRaw("MONTH(omras.date_start), omras.type")
        ->orderBy('month')
        ->get();

    foreach ($rows as $row) {
        $index = $row->month - 1;

        if ($row->type === 'confort') {
            $confortData[$index] = (float) $row->total;
        }

        if ($row->type === 'economique') {
            $ecoData[$index] = (float) $row->total;
        }
    }

    return response()->json([
        'chartLabels'  => $months,
        'chartConfort' => $confortData,
        'chartEco'     => $ecoData,
    ]);
}












public function downloadMonthlyReport(Request $request)
{
    try {
        $year  = $request->get('year');
        $month = $request->get('month');

        if (!$year || !$month) {
            return response()->json([
                'success' => false,
                'message' => 'year & month requis. Exemple : ?year=2025&month=12'
            ], 400);
        }

        // 1️⃣ On récupère les mêmes données que l’API /api/admin/omras-report
        /** @var OmraReportController $reportCtrl */
        $reportCtrl = app(OmraReportController::class);
        $jsonResponse = $reportCtrl->monthlyReport($request);   // Response JSON
        $data = $jsonResponse->getData();                       // stdClass

        // 2️⃣ Génération du PDF
        $pdfPath = MonthlyReportGenerator::generate($data);

        // 3️⃣ Téléchargement
        return response()->download($pdfPath, basename($pdfPath), [
            'Content-Type' => 'application/pdf',
        ]);

    } catch (\Exception $e) {
        \Log::error('Erreur génération rapport mensuel : '.$e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur serveur : '.$e->getMessage()
        ], 500);
    }
}
}