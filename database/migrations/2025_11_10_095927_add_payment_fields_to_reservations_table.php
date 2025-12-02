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
    Schema::table('reservations', function (Blueprint $table) {
        $table->string('payment_status')->default('pending'); // pending|paid|canceled
        $table->integer('acompte_amount')->nullable();        // en centimes (ex: 20000)
        $table->string('stripe_session_id')->nullable();
    });
}

public function down(): void
{
    Schema::table('reservations', function (Blueprint $table) {
        $table->dropColumn(['payment_status', 'acompte_amount', 'stripe_session_id']);
    });
}

};
