<?php

namespace App\Http\Controllers;
 
use App\Services\DevisGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;
use App\Models\Devis; 
class DevisController extends Controller
{
    /**
     * 📄 Génère et affiche un devis existant sous forme de PDF.
     * - Si "preview=true" → ouvre dans le navigateur
     * - Sinon → télécharge le PDF
     */
    public function show(Request $request, $id)
    {
        // 🔎 Récupération du devis
        $devis = Devis::findOrFail($id);

        // 🧾 Génération (ou régénération) du PDF
    $pdfPath = \App\Services\DevisGenerator::generer($devis);

        // ✅ Vérifie que le fichier existe bien
  return response()->file($pdfPath, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . basename($pdfPath) . '"',
    ]);

        // 🟢 Option 1 : affichage direct dans le navigateur
        if ($request->query('preview') == 'true') {
            return response()->file($pdfPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . basename($pdfPath) . '"',
            ]);
        }

        // 🟣 Option 2 : téléchargement du fichier
        return response()->download($pdfPath);
    }

    /**
     * 🌐 API : Génère le devis et renvoie l’URL publique du PDF.
     * Utilisée par le front (ReservationForm.vue)
     */
    public function apiGenerate($id)
    {
        $devis = Devis::findOrFail($id);

        // 🧾 Génère le fichier PDF via ton service DevisGenerator
        $pdfPath = DevisGenerator::generer($devis);

        // 🗂️ Chemin accessible publiquement
$publicUrl = url($devis->pdf_path);

        return response()->json([
            'status' => 'success',
            'message' => 'Devis généré avec succès.',
            'devis_url' => $publicUrl,
        ]);
    }

public function showPdf($id)
{
    $devis = Devis::findOrFail($id);
    $filePath = public_path($devis->pdf_path);

    if (!file_exists($filePath)) {
        abort(404, 'PDF non trouvé.');
    }

    return response()->file($filePath);
}





public function showByOmraReference($omra_id, $reference)
{
    // 🔍 Recherche du devis en fonction de l’Omra et de la référence
    $devis = \App\Models\Devis::where('omra_id', $omra_id)
                              ->where('reference', $reference)
                              ->first();

    if (!$devis) {
        return response()->view('errors.devis_not_found', [
            'omra_id' => $omra_id,
            'reference' => $reference
        ], 404);
    }

    // 🧾 Génération du PDF s’il existe
    $pdfPath = \App\Services\DevisGenerator::generer($devis);

    // ✅ Affiche le PDF dans le navigateur
    return response()->file($pdfPath, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . basename($pdfPath) . '"',
    ]);
}







/**
 * 🧾 Liste complète de tous les devis (réservée à l'admin)
 */
public function index(Request $request)
{
 
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403, 'Accès refusé : réservé à l’administrateur.');
    }

    $query = \App\Models\Devis::with('reservation');
    $year = $request->get('year');
    $month = $request->get('month');
    $type = $request->get('type');
 

    \Log::info('📩 Paramètres reçus', compact('year', 'month', 'type'));

    if ($year && $month) {
        if ($type === 'reservations') {
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
        } else {
            $query->whereYear('date_depart', $year)
                  ->whereMonth('date_depart', $month);
        }
    }
 
        // 🔥 Mise à jour automatique des devis expirés AVANT d'afficher la liste
    $this->updateExpiredDevisByOmraStatus();

    return response()->json($query->orderBy('created_at', 'desc')->get());
}













public function updateEtat(Request $request, $id)
{
    try {
        $request->validate([
            'etat' => 'required|string'
        ]);

        $etat = $request->etat;

        // 🔹 Récupération du devis
        $devis = Devis::with('reservation')->findOrFail($id);

        // 🔹 Mise à jour du devis
        $devis->statut = (string) $etat;   // 🔥 FORÇAGE STRING → évite erreur SQL
        $devis->save();

        // 🔹 Mise à jour de la réservation
        if ($devis->reservation) {

            $devis->reservation->etat_reservation = $etat;

            // gestion automatique de l’acompte si besoin  
            if ($etat === 'acompte_paye') {
                $devis->reservation->acompte_amount = 200;
            }

            if ($etat === 'paye') {
                $devis->reservation->acompte_amount = $devis->montant_total;
            }

            // 🔥 AJOUT : si ANNULÉ → montant = 0
            if ($etat === 'annule') {
                $devis->reservation->acompte_amount = 0;
            }

            $devis->reservation->save();
        }

        // 🔥 Régénération automatique du PDF
        \App\Services\DevisGenerator::generer($devis);

        return response()->json([
            "success" => true,
            "etat" => $etat
        ]);

    } catch (\Exception $e) {

        return response()->json([
            "success" => false,
            "message" => "Erreur : " . $e->getMessage()
        ]);
    }
}










public function destroy($id)
{
    try {
        $devis = Devis::with('reservation')->findOrFail($id);

        // 🔥 Supprimer la réservation associée si elle existe
        if ($devis->reservation) {
            
            $devis->reservation->delete();
        }

        // 🔥 Supprimer le devis
        $devis->delete();

        return response()->json([
            'success' => true,
            'message' => 'Devis supprimé avec succès'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur : ' . $e->getMessage()
        ]);
    }
}




/**
 * 🔥 Met à jour automatiquement les devis expirés
 * - Si l’Omra est archivée → les devis en attente / annulés deviennent expirés
 */
private function updateExpiredDevisByOmraStatus()
{
    // 1) Récupérer les Omras archivées
    $archivedOmras = \DB::table('omras')
        ->where('status', 'Archiver')
        ->pluck('id');

    if ($archivedOmras->isEmpty()) {
        return;
    }

    // 2) Récupérer les devis concernés
    $devisList = \App\Models\Devis::whereIn('omra_id', $archivedOmras)
        ->with('reservation')
        ->get();

    foreach ($devisList as $devis) {
        if (!$devis->reservation) {
            continue;
        }

        // ⚠️ Conditions : si devis EN ATTENTE ou ANNULÉ = le passer à EXPIRÉ
        if (in_array($devis->reservation->etat_reservation, ['en_attente', 'annule'])) {

            // 🔥 mise à jour du statut dans reservations
            $devis->reservation->etat_reservation = 'expire';
            $devis->reservation->save();

            // 🔥 synchroniser aussi le champ statut du devis
            $devis->statut = 'expire';
            $devis->save();
        }
    }
}






}

