<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Imtihon nomi
            $table->string('subject'); // Fan nomi (Anatomiya, Fiziologiya, ...)
            $table->text('description')->nullable();
            $table->integer('total_questions')->default(0);
            $table->integer('max_score')->default(100);
            $table->enum('status', ['draft', 'active', 'completed'])->default('draft');
            $table->json('rubric')->nullable(); // Baholash mezonlari
            $table->json('answer_key')->nullable(); // To'g'ri javoblar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
