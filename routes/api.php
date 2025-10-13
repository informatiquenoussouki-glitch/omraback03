<?php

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
