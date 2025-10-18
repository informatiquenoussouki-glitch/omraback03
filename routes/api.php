<?php

<<<<<<< HEAD
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;



// 🔐 Authentification
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// 🔑 Récupération utilisateur connecté
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 👑 Routes Admin
Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/clients', [UserController::class, 'clients']);
        Route::delete('/clients/{id}', [UserController::class, 'destroy']);
        Route::put('/clients/{id}', [UserController::class, 'update']); // ✅ maintenant sous /api/admin/clients/{id}
    });

// 🧾 Autres routes publiques
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store']);
Route::post('/reset-password', [NewPasswordController::class, 'store']);
Route::get('/admin/stats', [DashboardController::class, 'getStats']);
Route::post('/contact', [ContactController::class, 'send']);
=======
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
>>>>>>> colleague/main
