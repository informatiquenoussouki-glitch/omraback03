<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('omras', function (Blueprint $table) {
            $table->enum('status', ['Brouillon','Publier','Archiver'])
                  ->default('Brouillon')
                  ->index();   // pour les filtres rapides
        });
    }

    public function down(): void
    {
        Schema::table('omras', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
