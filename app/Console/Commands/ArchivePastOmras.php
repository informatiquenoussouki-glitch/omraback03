<?php

// app/Console/Commands/ArchivePastOmras.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Omra;
use Carbon\Carbon;

class ArchivePastOmras extends Command
{
    protected $signature = 'omras:archive-past';
    protected $description = 'Archive toutes les Omras dont la date de départ est passée';

    public function handle(): int
    {
        $today = Carbon::today(); // tient compte du timezone de config/app.php
        $count = Omra::query()
            ->whereDate('date_start', '<', $today)
            ->where('status', '!=', Omra::STATUS_ARCHIVER) // ou 'Archiver'
            ->update([
                'status' => Omra::STATUS_ARCHIVER,
                // 'archived_at' => now(), // si tu as cette colonne
            ]);

        $this->info("Omras archivées: {$count}");
        return self::SUCCESS;
    }
}