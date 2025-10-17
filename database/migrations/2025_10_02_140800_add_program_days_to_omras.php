<?php

// database/migrations/2025_10_XX_XXXX_add_program_days_to_omras.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('omras', function (Blueprint $table) {
            // Si ta version MySQL ne supporte pas JSON, remplace par longText()
            $table->json('program_days')->nullable()->after('pension');
        });
    }

    public function down(): void
    {
        Schema::table('omras', function (Blueprint $table) {
            $table->dropColumn('program_days');
        });
    }
};

