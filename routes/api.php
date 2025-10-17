<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\OmraController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\HotelImageController;
Route::get('/hotels', [HotelController::class, 'index']);

Route::get('/ping', fn () => response()->json(['pong' => true]));

// Upload générique (ex: pour form Omra image unique, etc.)
Route::post('/uploads', [UploadController::class, 'store']);

// ===== HÔTELS =====
// CRUD principal (avec show)
Route::apiResource('hotels', HotelController::class)
    ->only(['index','show','store','update','destroy']);

// Images d'hôtel (upload + suppression) — avec bindings scopés
Route::post('/hotels/{hotel}/images', [HotelImageController::class, 'store'])
    ->scopeBindings();
Route::delete('/hotels/{hotel}/images/{image}', [HotelImageController::class, 'destroy'])
    ->scopeBindings();

// (Optionnel) création d’un hôtel + images en une seule requête si tu l’utilises
// Route::post('/hotels-with-images', [HotelController::class, 'storeWithImages']);


// ===== OMRAS =====
Route::apiResource('omras', OmraController::class)
    ->only(['index','show','store','update','destroy']);
