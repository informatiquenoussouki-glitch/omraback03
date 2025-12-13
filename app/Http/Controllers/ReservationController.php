<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Omra;
use App\Models\Devis;
use App\Services\DevisGenerator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{


    public function destroy(Reservation $reservation)
    {
        DB::transaction(function () use ($reservation) {

            // on récupère l’Omra liée
            $omra = $reservation->omra()
                ->lockForUpdate()   // 🔐 on verrouille l’Omra
                ->first();

            if ($omra && $omra->places !== null) {

                // 👉 nb de personnes à recréditer (adultes + enfants)
                $nbPlaces = (int) ($reservation->adultes ?? 0)
                          + (int) ($reservation->enfants ?? 0);
                // si tu veux compter les bébés aussi :
                // + (int) ($reservation->bebes ?? 0);

                if ($nbPlaces > 0) {
                    $omra->increment('places', $nbPlaces);
                }
            }

            // 🗑️ supprimer la réservation (ou marquer comme annulée si tu as un statut)
            //$reservation->delete();
        });

        return response()->noContent(); // 204
    }




    
    public function store(Request $request)
    {
        // ✅ Compatibilité "telephone" → "tel"
        if ($request->has('telephone') && !$request->has('tel')) {
            $request->merge(['tel' => $request->input('telephone')]);
        }

        return DB::transaction(function () use ($request) {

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

            $omra = null;

            // 🔹 Étape 1 : si la réservation est liée à une Omra → on gère les places
            if (!empty($validated['omra_id'])) {

                // 🔐 lockForUpdate pour éviter 2 réservations en même temps sur les mêmes places
                $omra = Omra::lockForUpdate()->findOrFail($validated['omra_id']);

                $adultes = (int) $validated['adultes'];
                $enfants = (int) ($validated['enfants'] ?? 0);
                $bebes   = (int) ($validated['bebes'] ?? 0);

                // 👉 si tu ne veux pas compter les bébés, enlève-les de ce calcul
                $nbVoyageurs = $adultes + $enfants + $bebes;

                // Si places null → on considère "pas de limite" (aucun contrôle automatique)
                if ($omra->places !== null) {
                    if ($nbVoyageurs > $omra->places) {
                        // ❌ Pas assez de places : on stoppe ici
                        return response()->json([
                            'message' => "Il ne reste plus assez de places pour cette Omra.",
                            'places_restantes' => $omra->places,
                        ], 422);
                    }

                    // ✅ On décrémente les places restantes
                    $omra->decrement('places', $nbVoyageurs);
                }
            }

            // 🔹 Étape 2 : Vérifier si l’utilisateur existe
            $user = User::where('email', $validated['email'])->first();
            $validated['user_id'] = $user->id ?? null;

            // 🔹 Étape 3 : Créer la réservation
            $reservation = Reservation::create($validated);

            // 🔹 Étape 4 : Créer le devis à partir de la réservation
            $devis = Devis::createFromReservation($reservation);

            // 🔹 Étape 5 : Générer le PDF du devis
            $pdfPath = \App\Services\DevisGenerator::generer($devis);

            // 🔹 Étape 6 : Enregistrer le chemin PDF dans la base
            if ($pdfPath) {
                $devis->update(['pdf_path' => $pdfPath]);
                Log::info('✅ Devis enregistré avec PDF : ' . $pdfPath);
            } else {
                Log::error('❌ Aucun chemin PDF généré pour le devis ' . $devis->id);
            }

            // 🔹 Étape 7 : Construire l’URL publique du PDF
            $pdfUrl = url($pdfPath);

            // 🔹 Étape 8 : Réponse JSON
            return response()->json([
                'message' => '✅ Réservation et devis enregistrés avec succès',
                'reservation' => $reservation,
                'devis' => [
                    'id' => $devis->id,
                    'reference' => $devis->reference,
                    'pdf_path' => $pdfPath,
                    'pdf_url' => $pdfUrl,
                ],
                // (optionnel) renvoyer l’omra mise à jour pour l’UI
                'omra' => $omra ? $omra->fresh(['makkahHotel:id,name,stars','medinaHotel:id,name,stars']) : null,
            ], 201);
        });
    }

   


     
    

}
