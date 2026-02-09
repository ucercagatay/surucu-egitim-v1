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
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->integer('score'); // Alınan puan (yüzde)
            $table->integer('correct_count'); // Doğru sayısı
            $table->integer('incorrect_count'); // Yanlış sayısı
            $table->enum('status', ['passed', 'failed']); // Geçti/Kaldı
            $table->timestamp('completed_at'); // Sınavın bitiş anı
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_results');
    }
};
