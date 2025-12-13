<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TestimonialInvitation;
use App\Models\Testimonial;

class TestimonialInvitationController extends Controller
{
    // ✅ GET /api/testimonials/invite/{token}
    public function show($token)
    {
        $inv = TestimonialInvitation::where('token', $token)->first();

        if (!$inv) {
            return response()->json(['message' => 'Lien invalide.'], 404);
        }

        if ($inv->expires_at && $inv->expires_at->isPast()) {
            return response()->json(['message' => 'Ce lien a expiré.'], 410);
        }

        if ($inv->submitted_at) {
            return response()->json(['message' => 'Un témoignage a déjà été envoyé.'], 409);
        }

        return response()->json([
            'name'       => $inv->name,
            'location'   => $inv->location,
            'email'      => $inv->email,
            'omra_title' => $inv->omra_title,
            'avatar_url' => $inv->avatar_url,
        ]);
    }

    // ✅ POST /api/testimonials/invite/{token}
    public function submit(Request $request, $token)
    {
        $inv = TestimonialInvitation::where('token', $token)->first();

        if (!$inv) {
            return response()->json(['message' => 'Lien invalide.'], 404);
        }

        if ($inv->expires_at && $inv->expires_at->isPast()) {
            return response()->json(['message' => 'Ce lien a expiré.'], 410);
        }

        if ($inv->submitted_at) {
            return response()->json(['message' => 'Un témoignage a déjà été envoyé.'], 409);
        }

        $data = $request->validate([
            'rating'  => ['required','integer','min:1','max:5'],
            'title'   => ['nullable','string','max:255'],
            'content' => ['required','string','min:10'],
        ]);

        // ✅ Créer le témoignage sans user_id (invité)
        $testimonial = Testimonial::create([
            'user_id'    => null,
            'name'       => $inv->name ?? 'Client',
            'location'   => $inv->location,
            'avatar_url' => $inv->avatar_url,
            'rating'     => $data['rating'],
            'title'      => $data['title'] ?? $inv->omra_title, // option : titre par défaut = omra_title
            'content'    => $data['content'],
            'status'     => 'pending',
        ]);

        // ✅ Marquer l'invitation comme utilisée
        $inv->submitted_at = now();
        $inv->save();

        return response()->json([
            'message' => 'Merci ! Votre témoignage a bien été envoyé.',
            'testimonial' => $testimonial,
        ], 201);
    }
}
