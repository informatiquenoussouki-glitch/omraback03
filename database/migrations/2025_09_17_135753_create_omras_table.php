<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('omras', function (Blueprint $table) {
            $table->id();
            $table->string('title');                 // ex: "Omra Confort Octobre 2025"
            $table->string('month', 20)->nullable(); // ex: "Octobre"
            $table->unsignedSmallInteger('year')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('places')->nullable();
            $table->date('date_start')->nullable();
            $table->date('date_end')->nullable();
            $table->unsignedTinyInteger('makkah_nights')->default(0);
            $table->unsignedTinyInteger('medina_nights')->default(0);
            $table->string('image_path')->nullable();
            $table->text('description')->nullable();

            // relations vers hotels
            $table->foreignId('makkah_hotel_id')->nullable()
                  ->constrained('hotels')->nullOnDelete();
            $table->foreignId('medina_hotel_id')->nullable()
                  ->constrained('hotels')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('omras');
    }
};
