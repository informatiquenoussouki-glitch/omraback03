<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();

            // Relation vers l'utilisateur connecté
            $table->unsignedBigInteger('user_id')->nullable();

            // Infos affichées publiquement
            $table->string('name');
            $table->string('location')->nullable(); // Ville / Pays
            $table->string('avatar_url')->nullable(); // photo de profil

            // Note sur 5
            $table->unsignedTinyInteger('rating')->default(5);

            // Titre court de l'avis
            $table->string('title')->nullable();

            // Témoignage long
            $table->text('content');

            // Photos du voyage (optionnel, url(s) ou JSON)
            $table->json('photos')->nullable();

            // Statut de modération
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            $table->timestamps();

            // FK vers users
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};

