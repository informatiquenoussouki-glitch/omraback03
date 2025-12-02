<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_trip_and_departure_city_to_omras_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('omras', function (Blueprint $table) {
            $table->string('departure_city', 120)->nullable()->after('pension');
            $table->text('trip')->nullable()->after('departure_city'); // description du séjour
        });
    }
    public function down(): void {
        Schema::table('omras', function (Blueprint $table) {
            $table->dropColumn(['departure_city','trip']);
        });
    }
};

