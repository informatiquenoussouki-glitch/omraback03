<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('testimonial_invitations', function (Blueprint $table) {
            $table->string('omra_title')->nullable()->after('location');
            $table->string('avatar_url', 500)->nullable()->after('omra_title');
        });
    }

    public function down(): void
    {
        Schema::table('testimonial_invitations', function (Blueprint $table) {
            $table->dropColumn(['omra_title', 'avatar_url']);
        });
    }
};
