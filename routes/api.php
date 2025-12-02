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
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;
 use App\Http\Controllers\DevisController;

use App\Http\Controllers\PaymentController;

use App\Http\Controllers\OmraReportController;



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

Route::get('/admin/report/monthly', [DashboardController::class, 'downloadMonthlyReport']);
  





    //hotels images
    Route::post('admin/hotels/{hotel}/images', [HotelImageController::class, 'store']);
    Route::delete('admin/hotels/{hotel}/images/{image}', [HotelImageController::class, 'destroy']);

    //omras
    Route::post('admin/omras', [OmraController::class, 'store']);
    Route::put('admin/omras/{omra}', [OmraController::class, 'update']);
    Route::delete('admin/omras/{omra}', [OmraController::class, 'destroy']);



Route::get('/admin/omras/filter', [OmraController::class, 'filterByDate']);



    Route::post('/uploads', [UploadController::class, 'store']);
    Route::get('admin/omras', [OmraController::class, 'index']);

    Route::get('admin/omras/{omra}', [OmraController::class, 'show']); // ✅ ajout



    Route::get('/admin/stats', [DashboardController::class, 'getStats']);

    Route::get('admin/devis', [DevisController::class, 'index']);


Route::get('admin/devis/{id}/pdf', [DevisController::class, 'showPdf']);

 
Route::put('/admin/devis/{id}/update-etat', [DevisController::class, 'updateEtat']);
Route::delete('admin/devis/{id}', [DevisController::class, 'destroy'])->name('admin.devis.destroy');







Route::get('/admin/stats-omra-chart', [DashboardController::class, 'getOmraChart']);



Route::get('/admin/omras-report', [OmraReportController::class, 'monthlyReport']);




});



 




    Route::get('omras', [OmraController::class, 'index']);
    Route::get('omras/{omra}', [OmraController::class, 'show']);
    Route::get('hotels/{id}', [HotelController::class, 'show']);


    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::get('/reservations/{id}', [ReservationController::class, 'show']);





    //Vérifie si un utilisateur (client) existe déjà en fonction de son e-mail 
// → utilisé dans le formulaire de réservation pour auto-remplir les champs si le compte existe
   Route::get('/user-by-email/{email}', [UserController::class, 'findByEmail']);



Route::get('/devis/{id}', [DevisController::class, 'show'])->name('devis.show');
Route::get('/devis/{id}', [DevisController::class, 'apiGenerate'])->name('api.devis.generate');





Route::post('/send-devis-mail', [App\Http\Controllers\MailController::class, 'sendDevisMail']);



Route::post('/send-acompte-mail', [App\Http\Controllers\MailController::class, 'sendAcompteMail']);



// ✅ Route réelle d'inscription
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store']);
Route::post('/reset-password', [NewPasswordController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
 ->middleware('auth:sanctum');
 


Route::post('/checkout', [PaymentController::class, 'checkout']);
Route::post('/stripe/confirm-payment', [PaymentController::class, 'confirmPayment']);



