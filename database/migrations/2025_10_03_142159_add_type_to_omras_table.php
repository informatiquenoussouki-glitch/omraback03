<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_type_to_omras_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('omras', function (Blueprint $table) {
            // Choix 1 (souple) :
            $table->string('type', 20)->default('confort')->after('title');
            // Choix 2 (strict) : ENUM
            // $table->enum('type', ['economique','confort','ramadan'])->default('confort')->after('title');

            $table->index('type');
        });

        // sécurité si des lignes existent déjà
        \DB::table('omras')
          ->whereNull('type')
          ->orWhere('type', '')
          ->update(['type' => 'confort']);
    }

    public function down(): void
    {
        Schema::table('omras', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn('type');
        });
    }
};

