<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            // 🔥 WAJIB TAMBAH INI
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Relasi ke category
            $table->foreignId('category_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Konten utama
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body');

            // Gambar
            $table->string('featured_image')->nullable();

            // Statistik & fitur
            $table->integer('views')->default(0);
            $table->boolean('is_featured')->default(false);

            // Status post
            $table->enum('status', ['draft', 'published', 'archived'])
                  ->default('draft');

            // Waktu publish
            $table->timestamp('published_at')->nullable();

            // Soft delete
            $table->softDeletes();

            // Timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};