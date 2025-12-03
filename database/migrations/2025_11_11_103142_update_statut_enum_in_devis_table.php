<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    DB::statement("ALTER TABLE devis MODIFY statut ENUM(
        'en_attente',
        'envoyé',
        'validé',
        'expiré',
        'acompte_paye'
    ) DEFAULT 'en_attente'");
}       

public function down()
{
    DB::statement("ALTER TABLE devis MODIFY statut ENUM(
        'en_attente',
        'envoyé',
        'validé',
        'expiré'
    ) DEFAULT 'en_attente'");
}

};
