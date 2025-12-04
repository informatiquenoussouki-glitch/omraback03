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

use App\Http\Controllers\Api\MeController;
use App\Http\Controllers\Api\TestimonialController;


use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\PostAdminController;


use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaymentController;

use App\Http\Controllers\DevisController;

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

 Route::get('/testimonials/public', [TestimonialController::class, 'publicIndex']);

 // ================================
// ✅ Routes utilisateur connecté
// ================================

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/me', [MeController::class, 'show']);
    Route::post('/testimonials', [TestimonialController::class, 'store']);
});


// ✅ Admin (protégé)
Route::middleware(['auth:sanctum','admin'])->group(function () {
    Route::get('/admin/testimonials', [TestimonialController::class, 'adminIndex']);       // liste + filtres
    Route::put('/admin/testimonials/{id}', [TestimonialController::class, 'adminUpdate']); // changer le statut, éditer
    Route::delete('/admin/testimonials/{id}', [TestimonialController::class, 'destroy']);  // supprimer
    Route::get('/admin/testimonials/{testimonial}', [TestimonialController::class, 'adminShow']);
});


/* ===== Public Blog ===== */
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/categorie/{category}', [BlogController::class, 'byCategory']);
Route::get('/blog/{slug}', [BlogController::class, 'show']);

/* ===== Admin Blog (protégé) ===== */
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get   ('/admin/posts',              [PostAdminController::class, 'index']);
    Route::post  ('/admin/posts',              [PostAdminController::class, 'store']);
    Route::get   ('/admin/posts/{id}',         [PostAdminController::class, 'show']);
    Route::put   ('/admin/posts/{id}',         [PostAdminController::class, 'update']);
    Route::delete('/admin/posts/{id}',         [PostAdminController::class, 'destroy']);
    Route::put   ('/admin/posts/{id}/publish', [PostAdminController::class, 'publish']);
});


Route::post('/reservations', [ReservationController::class, 'store']);

Route::post('/checkout', [PaymentController::class, 'checkout']);
Route::post('/stripe/confirm-payment', [PaymentController::class, 'confirmPayment']);


Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    // 🔹 Liste des devis (avec filtres éventuels year/month/type)
    Route::get('admin/devis', [DevisController::class, 'index']);

    // 🔹 Mise à jour de l'état d'un devis
    Route::put('admin/devis/{devis}/update-etat', [DevisController::class, 'updateEtat']);

    // 🔹 Suppression d'un devis
    Route::delete('admin/devis/{id}', [DevisController::class, 'destroy'])->name('admin.devis.destroy');

    Route::get('admin/devis/{id}/pdf', [DevisController::class, 'showPdf']);

});