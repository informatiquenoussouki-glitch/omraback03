<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('hotel_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->string('path');               // chemin dans storage
            $table->unsignedTinyInteger('position')->default(0); // ordre d’affichage
            $table->timestamps();

            $table->unique(['hotel_id','position']); // ordre unique par hôtel (facultatif)
        });
    }
    public function down(): void {
        Schema::dropIfExists('hotel_images');
    }
};