<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Les commandes Artisan fournies par ton application.
     */
    protected $commands = [
        // Ajoute ici tes commandes si nécessaire
    ];

    /**
     * Définir la planification (CRON) des commandes.
     */
    protected function schedule(Schedule $schedule): void
    {
        // 👉 Ici tu peux activer ta commande d'invitation automatique
        // $schedule->command('testimonials:send-invitations')->dailyAt('09:00');
    }

    /**
     * Enregistrer les commandes Artisan.
     */
    protected function commands(): void
    {
        // Charge toutes les commandes dans app/Console/Commands
        $this->load(__DIR__.'/Commands');

        // Charge les commandes dans routes/console.php
        require base_path('routes/console.php');
    }
}
