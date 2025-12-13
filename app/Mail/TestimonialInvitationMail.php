<?php

namespace App\Mail;

use App\Models\TestimonialInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestimonialInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public TestimonialInvitation $invitation) {}

    public function build()
    {
        $url = config('app.front_url') . '/temoignage/' . $this->invitation->token;

        return $this->subject('Donnez votre avis sur votre Omra')
            ->markdown('emails.testimonials.invitation', [
                'invitation' => $this->invitation,
                'url'        => $url,
            ]);
    }
}
