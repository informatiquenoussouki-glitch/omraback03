<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        return response()->json($this->formatUser($user));
    }

    // 🔧 Mise à jour des infos du profil
    public function update(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'error' => 'Utilisateur non authentifié'
            ], 401);
        }

        $data = $request->validate([
            'civilite'    => 'nullable|string|max:10',
            'prenom'      => 'required|string|max:100',
            'nom'         => 'required|string|max:100',
            'tel'         => 'nullable|string|max:30',
            'adresse'     => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:20',
            'ville'       => 'nullable|string|max:100',
            'pays'        => 'nullable|string|max:100',
            'etat_region' => 'nullable|string|max:100',
        ]);

        $user->fill($data);
        $user->save();

        return response()->json($this->formatUser($user));
    }

    // 📸 Upload / changement d’avatar
    public function updateAvatar(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'error' => 'Utilisateur non authentifié'
            ], 401);
        }

        $request->validate([
            'avatar' => 'required|image|max:2048', // 2 Mo max
        ]);

        // supprimer l’ancienne photo si existe
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->photo = $path;
        $user->save();

        return response()->json($this->formatUser($user));
    }

    // 🗑 Suppression de l’avatar
    public function deleteAvatar(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'error' => 'Utilisateur non authentifié'
            ], 401);
        }

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
            $user->photo = null;
            $user->save();
        }

        return response()->json($this->formatUser($user));
    }

    // 🧩 Formattage de la réponse JSON
    private function formatUser($user): array
    {
        return [
            'id'          => $user->id,
            'civilite'    => $user->civilite,
            'prenom'      => $user->prenom, // 👈 ajouté
            'nom'         => $user->nom,    // 👈 ajouté
            'full_name'   => trim($user->prenom . ' ' . $user->nom),
            'email'       => $user->email,
            'tel'         => $user->tel,
            'adresse'     => $user->adresse,
            'code_postal' => $user->code_postal,
            'ville'       => $user->ville,
            'pays'        => $user->pays,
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
        ];
    }
}
