<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
<<<<<<< HEAD
=======
    /**
     * Run the migrations.
     */
>>>>>>> colleague/main
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
<<<<<<< HEAD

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
            $table->boolean('newsletter')->default(false);       // Inscription newsletter

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
=======
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
>>>>>>> colleague/main
    }
};
