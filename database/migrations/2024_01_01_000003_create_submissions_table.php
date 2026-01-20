<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('file_path'); // Yuklangan fayl yo'li
            $table->string('file_type'); // pdf, docx
            $table->text('extracted_text')->nullable(); // Fayldan olingan matn
            $table->json('parsed_answers')->nullable(); // JSON formatda javoblar
            $table->enum('status', [
                'pending',      // Kutilmoqda
                'processing',   // Qayta ishlanmoqda
                'grading',      // Baholanmoqda
                'completed',    // Tugallandi
                'failed'        // Xatolik
            ])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            $table->unique(['exam_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
