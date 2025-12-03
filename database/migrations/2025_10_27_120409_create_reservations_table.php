<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // 🧍 Informations personnelles
            $table->string('nom');
            $table->string('prenom');
            $table->string('entreprise')->nullable();
            $table->string('email');
            $table->string('tel');
            $table->string('adresse');
            $table->date('naissance');

            // 🏨 Informations de réservation
            $table->string('type_chambre');
            $table->integer('voyageurs')->default(1);
            $table->integer('enfants')->default(0);
            $table->integer('bebes')->default(0);
            $table->enum('option', ['devis', 'acompte'])->default('devis');

            // ⚙️ Métadonnées
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
