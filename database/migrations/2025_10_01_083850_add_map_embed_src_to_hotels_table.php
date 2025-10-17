<?php

// database/migrations/xxxx_add_map_embed_src_to_hotels_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('hotels', function (Blueprint $table) {
            $table->text('map_embed_src')->nullable()->after('lng');
        });
    }

    public function down(): void {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('map_embed_src');
        });
    }
};

