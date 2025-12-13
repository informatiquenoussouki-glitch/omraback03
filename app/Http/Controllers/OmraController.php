<?php

namespace App\Http\Controllers;

use App\Models\Omra;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class OmraController extends Controller
{
    public function index(Request $request)
    {
        // ✅ Auto-archivage "vraiment automatique" au moment où on liste
        // (Alternative pro : tâche planifiée via Scheduler)
        Omra::whereDate('date_start', '<', Carbon::today())
            ->where('status', '!=', Omra::STATUS_ARCHIVER)
            ->update(['status' => Omra::STATUS_ARCHIVER]);

        $q = Omra::query()->orderByDesc('date_start');

        if ($s = $request->query('status')) {
            $q->where('status', $s);
        }
        return $q->get();
    }

    public function store(Request $request)
    {
        // --- helper prix ---
        $money = function ($v) {
            if ($v === null || $v === '') return null;
            $v = preg_replace('/[^0-9,.\-]/', '', $v);
            if (str_contains($v, ',') && !str_contains($v, '.')) $v = str_replace(',', '.', $v);
            return is_numeric($v) ? (float) $v : null;
        };
        $request->merge([
            'price_from'       => $money($request->price_from),
            'price_single'     => $money($request->price_single),
            'price_double'     => $money($request->price_double),
            'price_triple'     => $money($request->price_triple),
            'price_quadruple'  => $money($request->price_quadruple),
        ]);

        $data = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'image_path'      => 'required|string|max:255',
            'month'           => 'required|string|max:20',
            'year'            => 'required|integer|min:'.date('Y'),
            'date_start'      => 'required|date|after:today',          // création: > aujourd’hui
            'date_end'        => 'required|date|after_or_equal:date_start',

            'makkah_hotel_id' => 'required|integer|min:1|exists:hotels,id',
            'medina_hotel_id' => 'required|integer|min:1|exists:hotels,id',
            'makkah_nights'   => 'required|integer|min:1',
            'medina_nights'   => 'required|integer|min:1',

            'transfer_included' => 'required|boolean',
            'flight_included'   => 'required|boolean',
            'pension'           => 'required|string',

            'price_from'      => 'nullable|numeric|min:0',
            'price_single'    => 'nullable|numeric|min:0',
            'price_double'    => 'nullable|numeric|min:0',
            'price_triple'    => 'nullable|numeric|min:0',
            'price_quadruple' => 'nullable|numeric|min:0',

            'includes'   => ['nullable','array'],
            'includes.*' => ['string','max:255'],
            'excludes'   => ['nullable','array'],
            'excludes.*' => ['string','max:255'],

            'program_days'          => ['nullable','array','max:60'],
            'program_days.*.day'    => ['nullable','integer','min:1'],
            'program_days.*.title'  => ['nullable','string','max:150'],
            'program_days.*.text'   => ['nullable','string','max:5000'],

            'type'   => ['required', Rule::in(['economique','confort','ramadan'])],
            'status' => ['sometimes', Rule::in(['Brouillon','Publier','Archiver'])],

            'departure_city' => 'nullable|string|max:120',
            'trip'           => 'nullable|string',

            'places'         => 'nullable|integer|min:0',
        ]);

        // Durée calculée (si deux dates)
        if (!empty($data['date_start']) && !empty($data['date_end'])) {
            $data['duration_days'] = Carbon::parse($data['date_start'])
                ->diffInDays(Carbon::parse($data['date_end'])) + 1;
        }

        // Nettoyer/numéroter programme 1..N
        $data['program_days'] = collect($request->input('program_days', []))
            ->filter(fn($d) => filled($d['title'] ?? null) || filled($d['text'] ?? null))
            ->values()
            ->map(fn($d,$i) => ['day'=>$i+1,'title'=>$d['title']??'','text'=>$d['text']??''])
            ->all();

        // Statut par défaut si non fourni
        $data['status'] = $data['status'] ?? Omra::STATUS_BROUILLON;

        $omra = Omra::create($data);

        // Archivage auto si déjà passée (peu probable en création, mais sûr)
        $omra->autoArchiveIfPast();

        return response()->json(
            $omra->load(['makkahHotel:id,name,stars','medinaHotel:id,name,stars']),
            201
        );
    }

    public function update(Request $request, Omra $omra)
    {
        // --- helper prix ---
        $money = function ($v) {
            if ($v === null || $v === '') return null;
            $v = preg_replace('/[^0-9,.\-]/', '', $v);
            if (str_contains($v, ',') && !str_contains($v, '.')) $v = str_replace(',', '.', $v);
            return is_numeric($v) ? (float) $v : null;
        };
        $request->merge([
            'price_from'       => $money($request->price_from),
            'price_single'     => $money($request->price_single),
            'price_double'     => $money($request->price_double),
            'price_triple'     => $money($request->price_triple),
            'price_quadruple'  => $money($request->price_quadruple),
        ]);

        $data = $request->validate([
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'image_path'      => 'required|string|max:255',
            'month'           => 'required|string|max:20',
            'year'            => 'required|integer|min:'.date('Y'),
            // ✅ en édition on autorise date passée (sinon impossible de corriger une omra expirée)
            'date_start'      => 'required|date',
            'date_end'        => 'required|date|after_or_equal:date_start',

            'makkah_hotel_id' => 'required|integer|min:1|exists:hotels,id',
            'medina_hotel_id' => 'required|integer|min:1|exists:hotels,id',
            'makkah_nights'   => 'required|integer|min:1',
            'medina_nights'   => 'required|integer|min:1',

            'transfer_included' => 'required|boolean',
            'flight_included'   => 'required|boolean',
            'pension'           => 'required|string',

            'price_from'      => 'nullable|numeric|min:0',
            'price_single'    => 'nullable|numeric|min:0',
            'price_double'    => 'nullable|numeric|min:0',
            'price_triple'    => 'nullable|numeric|min:0',
            'price_quadruple' => 'nullable|numeric|min:0',

            'includes'   => ['nullable','array'],
            'includes.*' => ['string','max:255'],
            'excludes'   => ['nullable','array'],
            'excludes.*' => ['string','max:255'],

            'program_days'          => ['nullable','array','max:60'],
            'program_days.*.day'    => ['nullable','integer','min:1'],
            'program_days.*.title'  => ['nullable','string','max:150'],
            'program_days.*.text'   => ['nullable','string','max:5000'],

            'type'   => ['required', Rule::in(['economique','confort','ramadan'])],
            'status' => ['sometimes', Rule::in(['Brouillon','Publier','Archiver'])],
            'departure_city' => 'nullable|string|max:120',
            'trip'           => 'nullable|string',

            'places'         => 'nullable|integer|min:0', 
        ]);

        // Durée calculée
        if (!empty($data['date_start']) && !empty($data['date_end'])) {
            $data['duration_days'] = Carbon::parse($data['date_start'])
                ->diffInDays(Carbon::parse($data['date_end'])) + 1;
        }

        // Programme propre 1..N
        $data['program_days'] = collect($request->input('program_days', []))
            ->filter(fn($d) => filled($d['title'] ?? null) || filled($d['text'] ?? null))
            ->values()
            ->map(fn($d,$i) => ['day'=>$i+1,'title'=>$d['title']??'','text'=>$d['text']??''])
            ->all();

        // ❗Empêche de forcer "Archiver" manuellement (laisser l’auto)
        if (($data['status'] ?? null) === Omra::STATUS_ARCHIVER) {
            unset($data['status']);
        }

        // ✅ NE PLUS FORCER Brouillon quand date future
        // (tu avais ce bloc : on le laisse supprimé)

        $omra->update($data);
        $omra->autoArchiveIfPast();

        return $omra->load(['makkahHotel:id,name,stars','medinaHotel:id,name,stars']);
    }

    public function show(Omra $omra)
    {
        // charge les relations nécessaires pour la page détail
        $omra->load([
            'makkahHotel:id,name,city,stars',
            'medinaHotel:id,name,city,stars',
        ]);

        // Archiver automatiquement si la date de départ est passée
        $omra->autoArchiveIfPast();

        return response()->json($omra);
    }




    //////places dispo

    public function destroy(Reservation $reservation)
{
    DB::transaction(function () use ($reservation) {

        $omra = $reservation->omra; // il faut que le modèle Reservation ait une relation omra()

        if ($omra && $omra->places !== null) {
            $nbVoyageurs =
                (int) ($reservation->adultes  ?? 0) +
                (int) ($reservation->enfants ?? 0) +
                (int) ($reservation->bebes   ?? 0);

            $omra->increment('places', $nbVoyageurs);
        }

        $reservation->delete();
    });

    return response()->noContent();
}






//c'est la fonction que filtrer les omras par dates pour la dashboard 

//api dans api.php ligne 69

public function filterByDate(Request $request)
{
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403, 'Accès refusé : réservé à l’administrateur.');
    }

    $year = $request->get('year');
    $month = $request->get('month');

    \Log::info('📅 Filtrage des Omras', compact('year', 'month'));

    $query = \App\Models\Omra::query();

    if (!empty($year) && !empty($month)) {
        // ✅ Début et fin du mois calculés dynamiquement
        $startOfMonth = sprintf('%04d-%02d-01', $year, $month);
        $endOfMonth = date('Y-m-t', strtotime($startOfMonth));

        \Log::info('📆 Filtrage entre', [
            'start' => $startOfMonth,
            'end' => $endOfMonth
        ]);

        // ✅ Fonctionne même si `date_start` est un VARCHAR
        $query->whereBetween('date_start', [$startOfMonth, $endOfMonth]);
    }

    $omras = $query->orderBy('date_start', 'asc')->get();


    return response()->json($omras);
}
    
}
