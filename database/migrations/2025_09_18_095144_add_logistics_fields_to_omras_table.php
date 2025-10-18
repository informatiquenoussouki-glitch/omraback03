<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('omras', function (Blueprint $table) {
        $table->boolean('transfer_included')->nullable()->after('price_quadruple');
        $table->boolean('flight_included')->nullable()->after('transfer_included');
        $table->text('pension')->nullable()->after('flight_included');
    });
}

public function down(): void
{
    Schema::table('omras', function (Blueprint $table) {
        $table->dropColumn(['transfer_included','flight_included','pension']);
    });
}

};
