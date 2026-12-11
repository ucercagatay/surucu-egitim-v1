<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Per-school overrides for the global exams. Null columns fall back to the exam's own value.
        Schema::create('school_exam_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('time_limit')->nullable();
            $table->unsignedInteger('question_limit')->nullable();
            $table->unsignedTinyInteger('passing_score')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'exam_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_exam_settings');
    }
};
