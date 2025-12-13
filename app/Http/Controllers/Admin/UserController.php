<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;


class UserController extends Controller
{
    /**
     * Récupérer la liste des clients
     */
public function clients()
{
    $search = request()->query('search'); // 🔍 récupère le paramètre ?search= depuis l'URL

    $clients = User::where('role', 'client')
        ->when($search, function ($query, $search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('adresse', 'like', "%{$search}%")
                   ->orWhere('ville', 'like', "%{$search}%")
                    ->orWhere('tel', 'like', "%{$search}%");
                    
            });
        })
        ->select(
            'id',
            'civilite',
            'nom',
            'prenom',
            'email',
            'tel',
            'adresse',
            'code_postal',
            'ville',
            'pays',
            'etat_region',
            'photo',
            'created_at',
            'updated_at'
        )
        ->orderBy('created_at', 'desc')
        ->get();

    // ➕ Ajouter l'URL complète pour la photo
    $clients->transform(function ($client) {
        $client->photo_url = $client->photo
            ? asset('storage/' . $client->photo)
            : null;
        return $client;
    });

    return response()->json($clients);
}







public function update(Request $request, $id)
{
    // 1️⃣ Vérifier si le client existe
    $client = User::findOrFail($id);

    // 2️⃣ Valider les champs autorisés
    $validated = $request->validate([
        'nom' => 'nullable|string|max:100',
        'prenom' => 'nullable|string|max:100',
       'email' => 'nullable|email|max:255',
        'tel' => 'nullable|string|max:20',
        'adresse' => 'nullable|string|max:255',
        'code_postal' => 'nullable|string|max:10',
        'ville' => 'nullable|string|max:100',
        'pays' => 'nullable|string|max:100',
        'etat_region' => 'nullable|string|max:100',
    ]);

    // 3️⃣ Mise à jour directe
    $client->fill($validated);
    $client->save();

    // 4️⃣ Générer l’URL complète de la photo
    $client->photo_url = $client->photo
        ? asset('storage/' . $client->photo)
        : null;

    // 5️⃣ Retourner la réponse JSON
    return response()->json([
        'message' => 'Client mis à jour avec succès',
        'client' => $client
    ]);
}






    
public function destroy($id)
{
    $client = User::where('role', 'client')->findOrFail($id);

    // Supprimer la photo si elle existe
    if ($client->photo && Storage::disk('public')->exists($client->photo)) {
        Storage::disk('public')->delete($client->photo);
    }

    // Supprimer le client
    $client->delete();

    return response()->json(['message' => 'Client supprimé avec succès']);
}

    

// c la fonction filter by date pour filtrer dans la dashboard leur api dans la ligne 41

public function filterClientsByDate(Request $request)
{
    $year  = $request->get('year');
    $month = $request->get('month');

 
    $query = \App\Models\User::query()
        ->where('role', 'client');  //  filtre obligatoire uniquement clients

    if (!empty($year) && !empty($month)) {
        // Début du mois
        $start = sprintf('%04d-%02d-01', $year, $month);
        // Fin du mois (t = dernier jour)
        $end = date('Y-m-t', strtotime($start));

 
        $query->whereBetween('created_at', [$start, $end]);
    }

    $clients = $query->orderBy('created_at', 'desc')->get();

 
    return response()->json($clients);
}


}


