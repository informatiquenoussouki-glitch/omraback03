<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    /**
     * Store a newly created testimonial from an authenticated user.
     */
    public function store(Request $request)
    {
        // ✅ utilisateur connecté via Sanctum
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'error' => 'Utilisateur non authentifié.'
            ], 401);
        }

        // ✅ Validation des données envoyées par le front
        $validated = $request->validate([
            'name'       => ['nullable', 'string', 'max:255'],
            'location'   => ['nullable', 'string', 'max:255'],
            'avatarUrl'  => ['nullable', 'string', 'max:500'],

            'rating'     => ['required', 'integer', 'min:1', 'max:5'],
            'title'      => ['nullable', 'string', 'max:255'],
            'content'    => ['required', 'string', 'min:10'],
            
        ]);

        // 🧠 On privilégie les infos du user connecté
        $finalName = trim($user->prenom . ' ' . $user->nom);
        if ($finalName === '') {
            $finalName = $validated['name'] ?? 'Client anonyme';
        }

        $finalLocation = $validated['location']
            ?? $this->buildLocationFromUser($user); // ex: "Paris, France"

        $finalAvatar = $validated['avatarUrl']
            ?? ($user->photo ? url('storage/' . $user->photo) : null);

        // ✅ Enregistrement en base 
        $testimonial = Testimonial::create([
            'user_id'    => $user->id,
            'name'       => $finalName,
            'location'   => $finalLocation,
            'avatar_url' => $finalAvatar,
            'rating'     => $validated['rating'],
            'title'      => $validated['title'] ?? null,
            'content'    => $validated['content'],
            'status'     => 'pending',
        ]);

        return response()->json([
            'message'     => 'Votre avis a bien été envoyé, merci beaucoup !',
            'testimonial' => $testimonial,
        ], 201);
    }


    /**
     * Helper pour construire une localisation claire "ville, pays"
     */
    private function buildLocationFromUser($user)
    {
        // On prend les champs de TA table users
        // ville / pays sont déjà dans ton modèle User 👍
        $parts = [];
        if (!empty($user->ville)) {
            $parts[] = $user->ville;
        }
        if (!empty($user->pays)) {
            $parts[] = $user->pays;
        }

        if (count($parts) === 0) {
            return null;
        }

        return implode(', ', $parts);
    }


    public function publicIndex()
    {
        // On ne renvoie que les avis approuvés
        $testimonials = Testimonial::where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($t) {
                return [
                    'id'         => $t->id,
                    'name'       => $t->name,
                    'avatar_url' => $t->avatar_url ? url($t->avatar_url) : null,
                    'rating'     => (int) $t->rating,
                    'content'    => $t->content,
                    'date'       => $t->created_at?->toISOString(), // important pour formatDateFR()
                ];
            });

        return response()->json($testimonials);
    }





    public function adminIndex(Request $request)
    {
        // Filtres : ?status=approved|pending|rejected & ?q=texte & ?per_page=...
        $status   = $request->query('status');      // nullable
        $q        = $request->query('q');           // recherche name/title/content
        $perPage  = (int)($request->query('per_page', 10));

        $query = Testimonial::query()->orderByDesc('created_at');

        if ($status) {
            $query->where('status', $status);
        }

        if ($q) {
        $query->where(function ($sub) use ($q) {
            $sub->where('name', 'like', "%$q%")
                ->orWhere('title', 'like', "%$q%")
                ->orWhere('content', 'like', "%$q%")
                // 🔎 status (approved/pending/rejected)
                ->orWhere('status', 'like', "%$q%")
                // 🔎 rating (converti en texte)
                ->orWhereRaw('CAST(rating AS CHAR) LIKE ?', ["%$q%"])
                // 🔎 date affichée (31/10/2025)
                ->orWhereRaw("DATE_FORMAT(created_at, '%d/%m/%Y') LIKE ?", ["%$q%"]);
        });
    }

        $page = $query->paginate($perPage);

        // Normalisation simple pour le front
        $page->getCollection()->transform(function ($t) {
            $status =
            ($t->status && $t->status !== '')
                ? $t->status
                : ((isset($t->approved) && (int)$t->approved === 1) ? 'approved' : 'pending');

            return [
                'id'         => $t->id,
                'name'       => $t->name,
                'location'   => $t->location,
                'avatar_url' => $t->avatar_url ? url($t->avatar_url) : null,
                'rating'     => (int)$t->rating,
                'title'      => $t->title,
                'content'    => $t->content,
                'status'     => $t->status,
                'created_at' => $t->created_at?->toISOString(),
            ];
        });

        return response()->json($page);
    }

    public function adminUpdate(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        // On autorise l’admin à modifier le statut (+ champs basiques si besoin)
        $data = $request->validate([
            'status'   => ['nullable','in:pending,approved,rejected'],
            'name'     => ['nullable','string','max:255'],
            'location' => ['nullable','string','max:255'],
            'title'    => ['nullable','string','max:255'],
            'content'  => ['nullable','string'],
            'rating'   => ['nullable','integer','min:1','max:5'],
        ]);

        $testimonial->fill(array_filter($data, fn($v) => !is_null($v)));
        $testimonial->save();

        return response()->json(['message' => 'Mise à jour effectuée.']);
    }

    public function destroy($id)
    {
        Testimonial::findOrFail($id)->delete();
        return response()->json(['message' => 'Témoignage supprimé.']);
    }


    // app/Http/Controllers/Api/TestimonialController.php
    public function adminShow(\App\Models\Testimonial $testimonial)
    {
        $testimonial->load(['user:id,prenom,nom,email,tel,ville,pays,photo']);

        $u = $testimonial->user;

        return response()->json([
            'id'         => $testimonial->id,
            'status'     => $testimonial->status,
            'rating'     => (int) $testimonial->rating,
            'title'      => $testimonial->title,
            'content'    => $testimonial->content,
            'photos'     => $testimonial->photos ?? [],
            'created_at' => optional($testimonial->created_at)->toISOString(),

            // infos sauvegardées dans testimonials (affichage public)
            'name'       => $testimonial->name,
            'location'   => $testimonial->location,
            'avatar_url' => $testimonial->avatar_url ? url($testimonial->avatar_url) : null,

            // ✅ infos provenant de la table users (PAS MeController)
            'user' => $u ? [
                'prenom' => $u->prenom,
                'nom'    => $u->nom,
                'email'  => $u->email,
                'tel'    => $u->tel,               // ⬅️ ton champ s’appelle tel
                'ville'  => $u->ville,
                'pays'   => $u->pays,
                'photo'  => $u->photo ? url('storage/'.$u->photo) : null,
            ] : null,
        ]);
    }



}
