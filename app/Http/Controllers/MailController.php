<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Omra;

class MailController extends Controller
{
    public function sendDevisMail(Request $request)
    {
        $email = $request->email;
        $nom   = $request->nom;
        $omraId = $request->omra_id;
        $lien  = $request->lien;

        // 🔍 Récupérer le vrai nom de l’Omra
        $omra = Omra::find($omraId);
        $omraNom = $omra ? $omra->title : "Omra";

        // 🕋 Sujet et message personnalisé
        $subject = "Votre devis Omra – $omraNom";

        $message = "
            <p>Salamou alaykom <strong>$nom</strong>,</p>
            <p>Nous avons bien reçu votre demande de devis pour le séjour <strong>Omra « $omraNom »</strong>.</p>
            <p>Vous pouvez consulter votre devis en cliquant sur le lien ci-dessous :</p>
            <p><a href='$lien' target='_blank' style='color:#967a50;font-weight:bold;'>🕋 Consulter mon devis</a></p>
            <br>
            <p>Cordialement,<br>
            <strong>L’équipe Noussouki Travel</strong><br>
            <em>Agence CLICK AND TRAVEL</em></p>
        ";

        try {
            Mail::send([], [], function ($mail) use ($email, $subject, $message) {
                $mail->to($email)
                     ->subject($subject)
                     ->html($message);
            });

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }




public function sendAcompteMail(Request $request)
{
    $reservationId = $request->reservation_id;

    $reservation = \App\Models\Reservation::find($reservationId);
    $devis = \App\Models\Devis::where('reservation_id', $reservationId)->first();

    if (!$reservation || !$devis) {
        return response()->json(['error' => 'Réservation ou devis introuvable'], 404);
    }

    // ✅ Récupération du PDF
    $pdfPath = public_path($devis->pdf_path);

    if (!file_exists($pdfPath)) {
        return response()->json(['error' => 'PDF introuvable'], 500);
    }

    // ✅ Sujet du mail
    $subject = "Votre devis mis à jour après paiement - Réf : " . $devis->reference;

    // ✅ Message HTML personnalisé (on garde ton style)
    $message = "
        <p>Salamou alaykom <strong>{$reservation->nom}</strong>,</p>
        <p>Merci pour votre paiement d’acompte.</p>
        <p>Veuillez trouver ci-joint votre devis mis à jour.</p>
        <br>
        <p>Cordialement,<br>
        <strong>L’équipe Noussouki Travel</strong></p>
    ";

    // ✅ Envoi email + PDF attaché
    try {
        \Mail::send([], [], function ($mail) use ($reservation, $subject, $message, $pdfPath) {
            $mail->to($reservation->email)
                 ->subject($subject)
                 ->html($message)
                 ->attach($pdfPath, [
                     'as' => 'Votre_Devis.pdf',
                     'mime' => 'application/pdf',
                 ]);
        });

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        \Log::error("❌ Erreur email acompte : " . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



}
