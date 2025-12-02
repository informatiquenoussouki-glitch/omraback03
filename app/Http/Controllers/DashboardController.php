<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function getStats()
    {
        $totalClients = User::where('role', 'client')->count();
   //     $totalAdmins = User::where('role', 'admin')->count();
      //  $totalReservations = Reservation::count();

        return response()->json([
            'totalClients' => $totalClients,
         //   'totalAdmins' => $totalAdmins,
          //  'totalReservations' => $totalReservations,
        ]);
    }
}
