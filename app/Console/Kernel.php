<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Planifie l’archivage chaque nuit (ou everyMinute pour test)
        $schedule->command('omras:archive-past')
            ->hourly()                  // ou ->dailyAt('00:05')
            ->timezone(config('app.timezone'))
            ->withoutOverlapping()
            ->onOneServer();            // utile si multi-serveurs
        // $schedule->command('omras:archive-past')->everyMinute(); // pour tester
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
