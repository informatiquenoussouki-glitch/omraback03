<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // === Ajout des nouveaux champs pour ton formulaire ===
            if (!Schema::hasColumn('users', 'civilite')) {
                $table->string('civilite', 20)->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'adresse')) {
                $table->string('adresse', 255)->nullable()->after('civilite');
            }
            if (!Schema::hasColumn('users', 'code_postal')) {
                $table->string('code_postal', 20)->nullable()->after('adresse');
            }
            if (!Schema::hasColumn('users', 'ville')) {
                $table->string('ville', 100)->nullable()->after('code_postal');
            }
            if (!Schema::hasColumn('users', 'pays')) {
                $table->string('pays', 100)->default('France métropolitaine')->after('ville');
            }
            if (!Schema::hasColumn('users', 'etat_region')) {
                $table->string('etat_region', 100)->nullable()->after('pays');
            }
            if (!Schema::hasColumn('users', 'newsletter')) {
                $table->boolean('newsletter')->default(false)->after('etat_region');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 🔹 Supprime les colonnes uniquement si elles existent
            if (Schema::hasColumn('users', 'civilite')) $table->dropColumn('civilite');
            if (Schema::hasColumn('users', 'adresse')) $table->dropColumn('adresse');
            if (Schema::hasColumn('users', 'code_postal')) $table->dropColumn('code_postal');
            if (Schema::hasColumn('users', 'ville')) $table->dropColumn('ville');
            if (Schema::hasColumn('users', 'pays')) $table->dropColumn('pays');
            if (Schema::hasColumn('users', 'etat_region')) $table->dropColumn('etat_region');
            if (Schema::hasColumn('users', 'newsletter')) $table->dropColumn('newsletter');
        });
    }
};
