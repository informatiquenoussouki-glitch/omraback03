<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Omra;
use App\Models\Devis;
use App\Services\DevisGenerator;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        // ✅ Compatibilité "telephone" → "tel"
        if ($request->has('telephone') && !$request->has('tel')) {
            $request->merge(['tel' => $request->input('telephone')]);
        }

        // 🔍 Validation
        $validated = $request->validate([
            'omra_id' => 'nullable|integer|exists:omras,id',
            'user_id' => 'nullable|integer|exists:users,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'entreprise' => 'nullable|string|max:255',
            'email' => 'required|email',
            'tel' => 'required|string|max:30',
            'adresse' => 'required|string|max:255',
            'naissance' => 'required|date',
            'type_chambre' => 'required|string|max:100',
            'adultes' => 'required|integer|min:1',
            'enfants' => 'nullable|integer|min:0',
            'bebes' => 'nullable|integer|min:0',
            'option' => 'required|in:devis,acompte',
        ]);

        // 🔹 Étape 1 : Vérifier si l’utilisateur existe
        $user = User::where('email', $validated['email'])->first();
        $validated['user_id'] = $user->id ?? null;

        // 🔹 Étape 2 : Créer la réservation
        $reservation = Reservation::create($validated);

        // 🔹 Étape 3 : Créer le devis à partir de la réservation
        $devis = Devis::createFromReservation($reservation);

        // 🔹 Étape 4 : Générer le PDF du devis
        $pdfPath = \App\Services\DevisGenerator::generer($devis);

        // 🔹 Étape 5 : Enregistrer le chemin PDF dans la base
        if ($pdfPath) {
            $devis->update(['pdf_path' => $pdfPath]);
            Log::info('✅ Devis enregistré avec PDF : ' . $pdfPath);
        } else {
            Log::error('❌ Aucun chemin PDF généré pour le devis ' . $devis->id);
        }

        // 🔹 Étape 6 : Construire l’URL publique du PDF
        $pdfUrl = url($pdfPath);

        // 🔹 Étape 7 : Réponse JSON
        return response()->json([
            'message' => '✅ Réservation et devis enregistrés avec succès',
            'reservation' => $reservation,
            'devis' => [
                'id' => $devis->id,
                'reference' => $devis->reference,
                'pdf_path' => $pdfPath,
                'pdf_url' => $pdfUrl,
            ],
        ], 201);
    }
    
}
 