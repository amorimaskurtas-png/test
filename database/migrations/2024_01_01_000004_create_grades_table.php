<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->decimal('total_score', 5, 2)->default(0); // Umumiy ball
            $table->decimal('percentage', 5, 2)->default(0); // Foiz
            $table->string('letter_grade')->nullable(); // A, B, C, D, F
            $table->json('question_scores')->nullable(); // Har bir savol uchun ball
            $table->json('ai_feedback')->nullable(); // AI tahlili
            $table->text('overall_feedback')->nullable(); // Umumiy izoh
            $table->json('strengths')->nullable(); // Kuchli tomonlar
            $table->json('weaknesses')->nullable(); // Zaif tomonlar
            $table->text('recommendations')->nullable(); // Tavsiyalar
            $table->integer('grading_time_ms')->nullable(); // Baholash vaqti (ms)
            $table->timestamps();
            
            $table->unique(['submission_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
