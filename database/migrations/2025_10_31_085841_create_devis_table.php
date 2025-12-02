<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devis', function (Blueprint $table) {
            $table->id();

            // 🔗 Relations principales
            $table->foreignId('reservation_id')
                  ->nullable()
                  ->constrained('reservations')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreignId('omra_id')
                  ->nullable()
                  ->constrained('omras')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            // 🧾 Identifiants uniques du devis
            $table->string('numero_devis')->unique();   // ex: DV-20251031-0001
            $table->string('reference')->nullable();    // code crypté ou hash

            // 💰 Montants globaux
            $table->decimal('prix_unitaire_adulte', 10, 2)->nullable();
            $table->decimal('prix_unitaire_enfant', 10, 2)->nullable();
            $table->decimal('prix_unitaire_bebe', 10, 2)->nullable();
            $table->decimal('montant_total', 10, 2)->nullable();

            // 🧍‍♂️ Détails du client
            $table->string('nom_client');
            $table->string('prenom_client');
            $table->string('email_client')->nullable();
            $table->string('tel_client')->nullable();
            $table->string('adresse_client')->nullable();

            // 🏨 Informations de l'Omra au moment du devis
            $table->string('omra_titre')->nullable();
            $table->string('ville_depart')->nullable();
            $table->string('hotel_makkah')->nullable();
            $table->string('hotel_medina')->nullable();
            $table->integer('nuit_makkah')->nullable();
            $table->integer('nuit_medina')->nullable();
            $table->integer('duree_jours')->nullable();
            $table->date('date_depart')->nullable();
            $table->date('date_retour')->nullable();
            $table->string('pension')->nullable();

            // 🛏️ Détails du séjour
            $table->string('type_chambre')->nullable();
            $table->integer('adultes')->default(1);
            $table->integer('enfants')->default(0);
            $table->integer('bebes')->default(0);

            // 📊 Statut et PDF
            $table->enum('statut', ['en_attente', 'envoyé', 'validé', 'expiré'])->default('en_attente');
            $table->string('pdf_path')->nullable();

            // 🧠 Champs libres (pour JSON : tarifs détaillés, formules, notes, etc.)
            $table->json('details')->nullable();

            // 📅 Suivi du devis
            $table->timestamp('date_emission')->useCurrent();
            $table->timestamp('date_expiration')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devis');
    }
};
