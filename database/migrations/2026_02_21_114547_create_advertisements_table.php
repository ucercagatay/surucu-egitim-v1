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
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable(); // HTML içerik
            $table->string('image_path')->nullable(); // Reklam görseli
            $table->string('link')->nullable(); // Tıklanınca gidilecek link
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable(); // Başlangıç tarihi
            $table->timestamp('ends_at')->nullable(); // Bitiş tarihi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
