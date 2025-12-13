<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use App\Models\TestimonialInvitation;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestimonialInvitationMail;

class SendTestimonialInvitations extends Command
{
    // Commande appelée par: php artisan testimonials:send-invitations
    protected $signature = 'testimonials:send-invitations';

    protected $description = 'Envoie les invitations de témoignage 2 jours après la date de retour des pèlerins';

    public function handle(): int
    {
        // Date ciblée : date_retour = aujourd'hui - 2 jours
        $dateCible = Carbon::today()->subDays(2);

        $this->info("Date cible = " . $dateCible->toDateString());

        $omrasCount = \App\Models\Omra::whereDate('date_end', $dateCible)->count();
        $this->info("Omras avec date_end = date cible : " . $omrasCount);

        // Charger les réservations concernées + leurs relations
        $reservations = Reservation::whereHas('omra', function ($q) use ($dateCible) {
            $q->whereDate('date_end', $dateCible);   // ✅ champ dans table omras
        })
        ->whereNotNull('email')
        // ✅ adapte ton champ de statut ici (voir étape 2)
        //->where('etat_reservation', 'paye')
        ->whereDoesntHave('testimonialInvitation')
        ->with(['user', 'omra'])
        ->get();

        $this->info("Réservations trouvées: ".$reservations->count());

        foreach ($reservations as $reservation) {

            if (!$reservation->email) {
                $this->warn("Reservation {$reservation->id} : pas d'email → ignorée.");
                continue;
            }

            /** Nom */
            $name = trim(($reservation->prenom ?? '') . ' ' . ($reservation->nom ?? ''));
            if ($name === '' && $reservation->user) {
                $name = trim(($reservation->user->prenom ?? '') . ' ' . ($reservation->user->nom ?? ''));
            }

            /** Location (ville + pays) */
            $location = null;
            if ($reservation->user) {
                $parts = [];
                if (!empty($reservation->user->ville)) $parts[] = $reservation->user->ville;
                if (!empty($reservation->user->pays))  $parts[] = $reservation->user->pays;
                if ($parts) $location = implode(', ', $parts);
            }

            /** Nom Omra */
            $omra = $reservation->omra;
            $omraTitle = $omra?->title
                ?? $omra?->name
                ?? $omra?->libelle
                ?? null;

            /** Avatar */
            $avatarUrl = $reservation->user && $reservation->user->photo
                ? url('storage/' . $reservation->user->photo)
                : null;

            /** Création de l'invitation */
            $invitation = TestimonialInvitation::create([
                'reservation_id' => $reservation->id,
                'email'          => $reservation->email,
                'name'           => $name,
                'location'       => $location,
                'omra_title'     => $omraTitle,
                'avatar_url'     => $avatarUrl,
                'token'          => Str::uuid()->toString(),
                'sent_at'        => now(),
                'expires_at'     => now()->addMonths(3),
            ]);

            /** Envoi email */
            Mail::to($invitation->email)->queue(
                new TestimonialInvitationMail($invitation)
            );


            $this->info("Invitation envoyée à ".$invitation->email);

            // ✅ Anti-limite Mailtrap : 1 email par seconde
            sleep(5);

        }

        return Command::SUCCESS;
    }
}
