<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Http\JsonResponse;

class RegisteredUserController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // 1️⃣ Validation des champs envoyés
        $validated = $request->validate([
            'civilite' => 'nullable|string|max:20',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
         'naissance' => 'required|date', // ✅ le champ important

            'tel' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:20',
            'ville' => 'nullable|string|max:100',
            'pays' => 'nullable|string|max:100',
            'etat_region' => 'nullable|string|max:100',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'photo' => 'nullable|image|max:2048',
        ]);

        // 2️⃣ Upload de la photo (si envoyée)
        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('photos', 'public')
            : null;

        // 3️⃣ Création de l'utilisateur avec les nouveaux champs
        $user = User::create([
            'civilite' => $validated['civilite'] ?? null,
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'email' => $validated['email'],
           'naissance' => $validated['naissance'], 
            'tel' => $validated['tel'] ?? null, // ✅ ICI IMPORTANT
            'adresse' => $validated['adresse'] ?? null,
            'code_postal' => $validated['code_postal'] ?? null,
            'ville' => $validated['ville'] ?? null,
            'pays' => $validated['pays'] ?? 'France métropolitaine',
            'etat_region' => $validated['etat_region'] ?? null,
            'password' => Hash::make($validated['password']),
            'photo' => $photoPath,
            'role' => 'client',
        ]);

        // 4️⃣ Événement Laravel
        event(new Registered($user));

        // 5️⃣ Connexion auto + création du token Sanctum
        Auth::login($user);
        $token = $user->createToken('auth_token')->plainTextToken;

        // 6️⃣ Réponse JSON
        return response()->json([
            'message' => 'Compte client créé avec succès ✅',
            'user' => $user,
            'token' => $token,
        ], 201);
    }
}
