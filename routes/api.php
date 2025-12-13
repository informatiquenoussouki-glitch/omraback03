<?php

use Illuminate\Support\Facades\Route;

// Auth
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

// Admin + App
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HotelImageController;
use App\Http\Controllers\OmraController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\OmraReportController;

// Blog & Testimonials
use App\Http\Controllers\Api\MeController;
use App\Http\Controllers\Api\TestimonialController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\PostAdminController;

use App\Http\Controllers\Api\TestimonialInvitationController;
 
// ----------------------------------------------------
// 🔹 ROUTE DE TEST
// ----------------------------------------------------
Route::get('/test', fn() => response()->json(['message' => 'API OK 🔥']));


// ----------------------------------------------------
// 🔹 ROUTES ADMIN (PROTÉGÉES)
// ----------------------------------------------------
Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    /* ---------------- CLIENTS ---------------- */
    Route::get('/admin/users/filter', [UserController::class, 'filterClientsByDate']);

    Route::get('admin/clients', [UserController::class, 'clients']);
    Route::put('admin/clients/{id}', [UserController::class, 'update']);
    Route::delete('admin/clients/{id}', [UserController::class, 'destroy']);




    /* ---------------- HOTELS ---------------- */
Route::get('/admin/hotels/filter', [HotelController::class, 'filterByDate']);

    Route::get('admin/hotels', [HotelController::class, 'index']);
    Route::post('admin/hotels', [HotelController::class, 'store']);
    Route::get('admin/hotels/{id}', [HotelController::class, 'show']);
    Route::put('admin/hotels/{hotel}', [HotelController::class, 'update']);
    Route::delete('admin/hotels/{id}', [HotelController::class, 'destroy']);

    // Images
    Route::post('admin/hotels/{hotel}/images', [HotelImageController::class, 'store']);
    Route::delete('admin/hotels/{hotel}/images/{image}', [HotelImageController::class, 'destroy']);


    /* ---------------- OMRA ---------------- */
Route::get('admin/omras', [OmraController::class, 'index']);
    
    // ⚠️ Route STATIC avant route dynamique
    //c le api de la fonction filterBydate 
    Route::get('admin/omras/filter', [OmraController::class, 'filterByDate']);

    // Route dynamique show par ID
    Route::get('admin/omras/{omra}', [OmraController::class, 'show']);

    Route::post('admin/omras', [OmraController::class, 'store']);
    Route::put('admin/omras/{omra}', [OmraController::class, 'update']);
    Route::delete('admin/omras/{omra}', [OmraController::class, 'destroy']);

    // Upload
    Route::post('/uploads', [UploadController::class, 'store']);


    /* ---------------- DEVIS ---------------- */
    Route::get('admin/devis', [DevisController::class, 'index']);
    Route::put('admin/devis/{devis}/update-etat', [DevisController::class, 'updateEtat']);
    Route::delete('admin/devis/{id}', [DevisController::class, 'destroy']);
    Route::get('admin/devis/{id}/pdf', [DevisController::class, 'showPdf']);

    /* ---------------- DASHBOARD ---------------- */
    Route::get('/admin/stats', [DashboardController::class, 'getStats']);
    Route::get('/admin/report/monthly', [DashboardController::class, 'downloadMonthlyReport']);
    Route::get('/admin/stats-omra-chart', [DashboardController::class, 'getOmraChart']);
    Route::get('/admin/omras-report', [OmraReportController::class, 'monthlyReport']);
});


// ----------------------------------------------------
// 🔹 ROUTES PUBLIQUES / OMRA / HOTELS
// ----------------------------------------------------
Route::get('omras', [OmraController::class, 'index']);
Route::get('omras/{omra}', [OmraController::class, 'show']);

Route::get('hotels/{id}', [HotelController::class, 'show']);


// ----------------------------------------------------
// 🔹 AUTH
// ----------------------------------------------------
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store']);
Route::post('/reset-password', [NewPasswordController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth:sanctum');


// ----------------------------------------------------
// 🔹 TESTIMONIALS
// ----------------------------------------------------
Route::get('/testimonials/public', [TestimonialController::class, 'publicIndex']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/me', [MeController::class, 'show']);
    Route::post('/testimonials', [TestimonialController::class, 'store']);
});

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/admin/testimonials', [TestimonialController::class, 'adminIndex']);
    Route::put('/admin/testimonials/{id}', [TestimonialController::class, 'adminUpdate']);
    Route::delete('/admin/testimonials/{id}', [TestimonialController::class, 'destroy']);
    Route::get('/admin/testimonials/{testimonial}', [TestimonialController::class, 'adminShow']);
});


// ----------------------------------------------------
// 🔹 BLOG PUBLIC
// ----------------------------------------------------
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/categorie/{category}', [BlogController::class, 'byCategory']);
Route::get('/blog/{slug}', [BlogController::class, 'show']);


// ----------------------------------------------------
// 🔹 BLOG ADMIN
// ----------------------------------------------------
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/admin/posts', [PostAdminController::class, 'index']);
    Route::post('/admin/posts', [PostAdminController::class, 'store']);
    Route::get('/admin/posts/{id}', [PostAdminController::class, 'show']);
    Route::put('/admin/posts/{id}', [PostAdminController::class, 'update']);
    Route::delete('/admin/posts/{id}', [PostAdminController::class, 'destroy']);
    Route::put('/admin/posts/{id}/publish', [PostAdminController::class, 'publish']);
});


// ----------------------------------------------------
// 🔹 RÉSERVATIONS & PAYMENTS
// ----------------------------------------------------
Route::post('/reservations', [ReservationController::class, 'store']);

Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy']);

Route::post('/checkout', [PaymentController::class, 'checkout']);
Route::post('/stripe/confirm-payment', [PaymentController::class, 'confirmPayment']);


// ----------------------------------------------------
// 🔹 GENERATE PDF PUBLIC
// ----------------------------------------------------
Route::get('/devis/{id}', [DevisController::class, 'show']);
Route::get('/devis/{id}/generate', [DevisController::class, 'apiGenerate']);




//témoignage 
Route::get('/testimonials/invite/{token}', [TestimonialInvitationController::class, 'show']);
Route::post('/testimonials/invite/{token}', [TestimonialInvitationController::class, 'submit']);