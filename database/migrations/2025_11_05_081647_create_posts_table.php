<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            $table->text('excerpt')->nullable();
            $table->longText('content');

            $table->string('cover_path')->nullable(); // image à la une (storage)

            $table->enum('category', ['omra','economique','confort','ramadan'])->index();
            $table->enum('status', ['draft','published'])->default('draft')->index();
            $table->timestamp('published_at')->nullable();

            $table->unsignedSmallInteger('reading_time')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('meta_description', 255)->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_image')->nullable();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('posts');
    }
};