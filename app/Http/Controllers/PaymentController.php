<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Reservation;
use App\Models\Devis;
use Illuminate\Support\Facades\Mail;
use App\Services\DevisGenerator;
use Illuminate\Support\Facades\Log;
class PaymentController extends Controller
{
    public function checkout(Request $request)
    {
        \Log::info("✅ Stripe Checkout reçu", $request->all());

        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        try {
            $session = Session::create([
                "payment_method_types" => ["card"],

                "line_items" => [[
                    "price_data" => [
                        "currency" => "eur",
                        "product_data" => [
                            "name" => $request->name,
                        ],
                        "unit_amount" => $request->amount,
                    ],
                    "quantity" => 1,
                ]],

                "metadata" => [
                    "reservation_id" => $request->reservation_id,
                ],

                "mode" => "payment",

                // ✅ Correct : PAS encodé
                "success_url" => env("CHECKOUT_SUCCESS_URL") . "?session_id={CHECKOUT_SESSION_ID}",
                "cancel_url" => env("CHECKOUT_CANCEL_URL"),
            ]);

            return response()->json(["url" => $session->url]);

        } catch (\Exception $e) {
            \Log::error("❌ Stripe error: " . $e->getMessage());
            return response()->json(["error" => $e->getMessage()], 500);
        }
    }






public function confirmPayment(Request $request)
{
    \Log::info("✅ confirmPayment() appelée", $request->all());

    $sessionId = $request->session_id;
    if (!$sessionId) {
        return response()->json(['error' => 'session_id manquant'], 400);
    }

    Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

    try {
        // 🔹 Récupérer la session Stripe
        $session = Session::retrieve($sessionId);

        // 🔹 Récupérer la réservation
        $reservationId = $session->metadata->reservation_id ?? null;
        $reservation = Reservation::find($reservationId);

        if (!$reservation) {
            return response()->json(['error' => 'Réservation introuvable'], 404);
        }

        // 🔹 Mise à jour de la réservation
        $reservation->etat_reservation = "acompte_paye";
        $reservation->payment_status = "paid";
        $reservation->acompte_amount = $session->amount_total / 100;
        $reservation->stripe_session_id = $sessionId;
        $reservation->save();


// 🔹 Regénérer le devis avec mention "Acompte payé"
$devis = \App\Models\Devis::where('reservation_id', $reservation->id)->first();
if ($devis) {
    // Met à jour le statut pour la condition PDF
    $devis->statut = 'acompte_paye';
    $devis->save();

    // 🔁 Regénérer le PDF avec la mention "Acompte payé"
    \App\Services\DevisGenerator::generer($devis);

    \Log::info("🔁 Nouveau devis généré avec mention acompte payé", [
        "devis_id" => $devis->id,
        "pdf_path" => $devis->pdf_path
    ]);
}



        // 🔹 Mise à jour du devis lié
        $devis = Devis::where('reservation_id', $reservation->id)->first();

        if (!$devis || !$devis->pdf_path) {
            \Log::warning("⚠️ Aucun devis trouvé pour la réservation #{$reservation->id}");
            return response()->json(['error' => 'Aucun devis trouvé'], 404);
        }

        // 🔹 Chemin absolu du PDF
        $absolutePdfPath = public_path($devis->pdf_path);

        if (!file_exists($absolutePdfPath)) {
            \Log::warning("⚠️ PDF introuvable : $absolutePdfPath");
            return response()->json(['error' => 'Fichier PDF introuvable'], 404);
        }

        // 🔹 Envoi de l'e-mail avec le PDF joint
        $lienPdf = url($devis->pdf_path);
        $message = "
            <p>Salam <strong>{$reservation->prenom}</strong>,</p>
            <p>Votre paiement d’acompte a bien été reçu ✅</p>
            <p>Veuillez trouver ci-joint votre devis mis à jour.</p>
            <p><a href='{$lienPdf}' target='_blank' style='color:#967a50;font-weight:bold;'>📄 Télécharger mon devis</a></p>
            <br>
            <p>Cordialement,<br>L'équipe Noussouki Travel</p>
        ";

        \Mail::send([], [], function ($mail) use ($reservation, $devis, $absolutePdfPath, $message) {
            $mail->to($reservation->email, $reservation->nom)
                ->subject("Votre devis mis à jour – Réf : " . $devis->reference)
                ->html($message)
                ->attach($absolutePdfPath, [
                    'as' => 'devis-' . $devis->reference . '.pdf',
                    'mime' => 'application/pdf'
                ]);
        });

        \Log::info("✅ Email envoyé avec devis joint", [
            "email" => $reservation->email,
            "pdf" => $absolutePdfPath
        ]);

        return response()->json([
            "success" => true,
            "message" => "✅ Paiement confirmé + devis envoyé par e-mail avec pièce jointe"
        ]);

    } catch (\Exception $e) {
        \Log::error("❌ Erreur confirmPayment : " . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

}
