<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // === Champs existants ===
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('tel')->nullable();
            $table->string('password');
            $table->string('photo')->nullable();
            $table->string('role')->default('client');

            // === 🆕 Champs ajoutés pour ton formulaire Vue.js ===
            $table->string('civilite', 20)->nullable();          // Monsieur / Madame / Mademoiselle
            $table->string('adresse', 255)->nullable();          // Adresse complète
            $table->string('code_postal', 20)->nullable();       // Code postal
            $table->string('ville', 100)->nullable();            // Ville
            $table->string('pays', 100)->default('France métropolitaine');
            $table->string('etat_region', 100)->nullable();      // Région / État
          //  $table->boolean('newsletter')->default(false);       // Inscription newsletter

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
