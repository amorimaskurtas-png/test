<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique(); // Talaba ID raqami
            $table->string('full_name');
            $table->string('group')->nullable(); // Guruh (101-A, 202-B, ...)
            $table->string('faculty')->nullable(); // Fakultet
            $table->integer('course')->nullable(); // Kurs (1-6)
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
