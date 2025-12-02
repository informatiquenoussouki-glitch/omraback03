<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\DashboardController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/reservation/{omra_id}/devis/pdf/{reference}', [DevisController::class, 'showByOmraReference']);


Route::get('/login', function () {
    return response()->json(['error' => 'Unauthenticated'], 401);
})->name('login');




Route::get('/admin/report/monthly', [DashboardController::class, 'downloadMonthlyReport'])
    ->middleware('auth');


