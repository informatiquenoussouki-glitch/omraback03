<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HotelImageController;
use App\Http\Controllers\OmraController;
use App\Http\Controllers\UploadController;


// ✅ Route de test (tu peux la laisser)
Route::get('/test', function () {
    return response()->json(['message' => '✅ api.php fonctionne parfaitement']);
});



Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    //clients
    Route::get('admin/clients', [UserController::class, 'clients']);
    Route::put('admin/clients/{id}', [UserController::class, 'update']);
    Route::delete('admin/clients/{id}', [UserController::class, 'destroy']);

    //hotels
    Route::get('admin/hotels', [HotelController::class, 'index']);
    Route::post('admin/hotels', [HotelController::class, 'store']);
    
    Route::get('admin/hotels/{id}', [HotelController::class, 'show']);


    Route::put('admin/hotels/{hotel}', [HotelController::class, 'update']);
    Route::delete('admin/hotels/{id}', [HotelController::class, 'destroy']);

        





    //hotels images
    Route::post('admin/hotels/{hotel}/images', [HotelImageController::class, 'store']);
    Route::delete('admin/hotels/{hotel}/images/{image}', [HotelImageController::class, 'destroy']);

    //omras
    Route::post('admin/omras', [OmraController::class, 'store']);
    Route::put('admin/omras/{omra}', [OmraController::class, 'update']);
    Route::delete('admin/omras/{omra}', [OmraController::class, 'destroy']);

    Route::post('/uploads', [UploadController::class, 'store']);
    Route::get('admin/omras', [OmraController::class, 'index']);

    Route::get('admin/omras/{omra}', [OmraController::class, 'show']); // ✅ ajout


});

    Route::get('omras', [OmraController::class, 'index']);

    Route::get('omras/{omra}', [OmraController::class, 'show']);

    Route::get('hotels/{id}', [HotelController::class, 'show']);


// ✅ Route réelle d'inscription
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store']);
Route::post('/reset-password', [NewPasswordController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
 ->middleware('auth:sanctum');
