<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\HotelImage;
use App\Models\Omra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class HotelController extends Controller
{
    public function index()
    {
         return \App\Models\Hotel::select('id','name','city','stars')
        ->orderBy('name')
        ->get();
    }

    /*public function show(Hotel $hotel)
    {
        return $hotel->load('images');
    }*/
       
        public function show($id)
    {
        // → renvoie l’hôtel + images (avec chaque image.url)
        $hotel = Hotel::with('images')->findOrFail($id);
        return response()->json($hotel);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required','string','max:255', Rule::unique('hotels', 'name')], // unique sur création
            'stars' => 'nullable|integer|min:1|max:5',
            'city'  => 'nullable|string|max:255',
            'description' => ['nullable','string'],
            'distance_to_haram' => ['required','string'], // mètres > 0
            'address' => ['nullable','string','max:255'],
            'lat' => ['required','numeric','between:-90,90'],
            'lng' => ['required','numeric','between:-180,180'],

            'place_id'       => ['nullable','string','max:255'],
    // on accepte seulement les embeds Google Maps
    'map_embed_src'  => ['nullable','string','max:2000',
        'regex:/^https:\/\/www\.google\.com\/maps\/embed(\/v1\/place)?\?/'
    ],
        ]);

        return response()->json(Hotel::create($data), 201);
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Hotel $hotel)
{
    $data = $request->validate([
            'name'  => ['required','string','max:255', Rule::unique('hotels', 'name')->ignore($hotel->id)],
            'stars' => 'nullable|integer|min:1|max:5',
            'city'  => 'nullable|string|max:255',
            'description' => ['nullable','string'],
            'distance_to_haram' => ['required','string'],
            'address' => ['nullable','string','max:255'],
            'lat' => ['required','numeric','between:-90,90'],
            'lng' => ['required','numeric','between:-180,180'],

            'place_id'       => ['nullable','string','max:255'],
    // on accepte seulement les embeds Google Maps
    'map_embed_src'  => ['nullable','string','max:2000',
        'regex:/^https:\/\/www\.google\.com\/maps\/embed(\/v1\/place)?\?/'
    ],
    
    ]);
    $hotel->update($data);
    //return response()->json($hotel);
    return response()->json($hotel->fresh(['images']));
}

public function destroy($id)
{
    $hotel = \App\Models\Hotel::find($id);

    if (!$hotel) {
        return response()->json([
            'message' => "Aucun hôtel trouvé avec l'ID $id."
        ], 404);
    }

    // Vérifie s’il est utilisé par une Omra publiée
    $usedByPublishedOmra = \App\Models\Omra::query()
        ->where(function ($q) use ($hotel) {
            $q->where('makkah_hotel_id', $hotel->id)
              ->orWhere('medina_hotel_id', $hotel->id);
        })
        ->where('status', \App\Models\Omra::STATUS_PUBLIE)
        ->exists();

    if ($usedByPublishedOmra) {
        return response()->json([
            'message' => "Impossible de supprimer cet hôtel : il est utilisé par au moins une Omra publiée."
        ], 409);
    }

    $hotel->delete();

    return response()->json([
        'message' => "Hôtel supprimé avec succès."
    ], 200);
}


public function uploadImages(Request $request, Hotel $hotel)
{
    $request->validate([
        'images'   => ['required','array','min:1'],
        'images.*' => ['image','mimes:jpg,jpeg,png,webp','max:4096'], // 4 Mo
    ]);

    $current = $hotel->images()->count();
    $incoming = count($request->file('images', []));
    if ($current + $incoming > 5) {
        return response()->json([
            'message' => 'Maximum 5 images par hôtel.'
        ], 422);
    }

    $nextPos = $current; // on continue l’ordre
    $saved = [];

    foreach ($request->file('images') as $file) {
        $path = $file->store('hotels', 'public'); // storage/app/public/hotels/...
        $img = $hotel->images()->create([
            'hotel_id' => $hotel->id,
            'path'     => $path,
           // 'position' => $nextPos++,
           'position' => $hotel->images()->count(),
        ]);
        $saved[] = $img;
    }

    //return response()->json($hotel->images()->orderBy('position')->get(), 201);
     // renvoie la liste à jour (chacune a .url grâce au mutator)
        return response()->json($hotel->fresh('images')->images);
}


public function destroyImage(Hotel $hotel, HotelImage $image)
{
    // sécurité : l’image doit appartenir à l’hôtel
    if ($image->hotel_id !== $hotel->id) {
        abort(404);
    }

    Storage::disk('public')->delete($image->path);
    $image->delete();

    // renvoie la liste restante
    return $hotel->images()->orderBy('position')->get();
}

    // création en 1 requête, images OBLIGATOIRES
    // POST /api/hotels-with-images  (multipart: name, city, stars, images[])
    // =========================
    public function storeWithImages(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required','string','max:255', Rule::unique('hotels','name')],
            'city'      => ['required','in:Makkah,Medina'],
            'stars'     => ['required','integer','between:1,5'],
            'images'    => ['required','array','min:1'],
            'images.*'  => ['image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        $hotel = DB::transaction(function () use ($request, $validated) {
            $hotel = Hotel::create([
                'name'  => $validated['name'],
                'city'  => $validated['city'],
                'stars' => $validated['stars'],
            ]);

            $pos = 0;
            foreach ($request->file('images') as $file) {
                if ($pos >= 5) break; // limite à 5
                $path = $file->store('hotels', 'public');
                $hotel->images()->create([
                    'path'     => $path,
                    'position' => $pos++,
                ]);
            }

            return $hotel->load('images');
        });

        return response()->json($hotel, 201);
    }

     

    
    // c la fonction filterBydate que affiches le shotels filtrer dans la dashboard leur api c dans la ligne 51 
    public function filterByDate(Request $request)
    {
        $year  = $request->query('year');
        $month = $request->query('month');

        \Log::info("📌 Filtre hôtels :", compact('year', 'month'));

        $query = \App\Models\Hotel::query();

        if (!empty($year) && !empty($month)) {

            $start = sprintf('%04d-%02d-01', $year, $month);
            $end   = date('Y-m-t', strtotime($start));

            $query->whereBetween('created_at', [$start, $end]);
        }

        $hotels = $query->orderBy('created_at', 'desc')->get();

        \Log::info("🏨 Hôtels trouvés : " . $hotels->count());

        return response()->json($hotels);
    }

}
