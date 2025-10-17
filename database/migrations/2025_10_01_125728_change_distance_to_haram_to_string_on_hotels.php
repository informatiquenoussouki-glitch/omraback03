<?php

// database/migrations/xxxx_xx_xx_xxxxxx_change_distance_to_haram_to_string_on_hotels.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('hotels', function (Blueprint $table) {
            // si c'était un int/decimal → on passe en VARCHAR(255)
            $table->string('distance_to_haram', 255)->nullable()->change();
        });
    }

    public function down(): void {
        Schema::table('hotels', function (Blueprint $table) {
            // remets le type d'avant si tu veux (exemple: integer)
            // $table->integer('distance_to_haram')->nullable()->change();
        });
    }
};

