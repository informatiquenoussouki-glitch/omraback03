<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\HotelImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HotelImageController extends Controller
{
    public function store(Request $request, Hotel $hotel)
    {
        $request->validate([
            'images'   => ['required','array','min:1'],
            'images.*' => ['file','mimes:jpeg,png,webp','max:4096'],
        ]);

        // Limite 5 images
        $existingCount = $hotel->images()->count();
        $incoming      = $request->file('images', []);
        if ($existingCount + count($incoming) > 5) {
            return response()->json(['message' => 'Maximum 5 images par hôtel.'], 422);
        }

        // Assigne une position unique (si tu as la colonne 'position')
        $next = (int) ($hotel->images()->max('position') ?? -1);
        foreach ($incoming as $file) {
            $path = $file->store('hotels/'.$hotel->id, 'public');
            $next++;
            $hotel->images()->create([
                'path'     => $path,
                'position' => $next,
            ]);
        }

        // ⬇️ ICI ton bloc pour renvoyer la liste à jour
        $images = $hotel->images()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn($img) => [
                'id'   => $img->id,
                'path' => $img->path,
                'url'  => Storage::disk('public')->url($img->path),
            ]);

        return response()->json($images, 201);
    }

    public function destroy(Hotel $hotel, HotelImage $image)
    {
        if ((int)$image->hotel_id !== (int)$hotel->id) {
            return response()->json(['message' => 'Image mismatch'], 404);
        }

        if ($image->path && Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }
        $image->delete();

        // (Optionnel) re-séquencer si tu utilises 'position'
        $this->resequence($hotel);

        // ⬇️ ICI le même bloc pour renvoyer la liste à jour
        $images = $hotel->images()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn($img) => [
                'id'   => $img->id,
                'path' => $img->path,
                'url'  => Storage::disk('public')->url($img->path),
            ]);

        return response()->json($images, 200);
    }

    // (facultatif) re-séquencer les positions 0..n
    private function resequence(Hotel $hotel): void
    {
        $i = 0;
        foreach ($hotel->images()->orderBy('position')->orderBy('id')->get() as $img) {
            if ((int)$img->position !== $i) {
                $img->update(['position' => $i]);
            }
            $i++;
        }
    }
}
