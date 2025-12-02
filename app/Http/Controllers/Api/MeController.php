<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user(); // récupéré via Sanctum

        if (!$user) {
            return response()->json([
                'error' => 'Utilisateur non authentifié'
            ], 401);
        }

        return response()->json([
            'id'          => $user->id,
            'civilite'    => $user->civilite,
            'full_name'   => trim($user->prenom . ' ' . $user->nom),
            'email'       => $user->email,
            'tel'         => $user->tel,
            'adresse'     => $user->adresse,
            'code_postal' => $user->code_postal,
            'ville'       => $user->ville,
            'pays'        => $user->pays,
            // 👇 très important pour l’auto-remplissage du champ "Ville / Pays"
            'location'    => trim(
                ($user->ville ?? '') .
                (isset($user->ville) && isset($user->pays) ? ', ' : '') .
                ($user->pays ?? '')
            ),
            'etat_region' => $user->etat_region,
            'avatar_url'  => $user->photo
                ? url('storage/' . $user->photo)
                : null,
            'role'        => $user->role,
        ]);
    }
}
