<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('omras', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_days')->nullable()->after('date_end');
            $table->decimal('price_from', 10, 2)->nullable()->after('price');
            $table->decimal('price_single', 10, 2)->nullable()->after('price_from');
            $table->decimal('price_double', 10, 2)->nullable();
            $table->decimal('price_triple', 10, 2)->nullable();
            $table->decimal('price_quadruple', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('omras', function (Blueprint $table) {
            $table->dropColumn([
                'duration_days',
                'price_from','price_single','price_double','price_triple','price_quadruple'
            ]);
        });
    }
};
