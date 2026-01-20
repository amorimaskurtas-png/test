<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grading_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_id')->unique(); // UUID
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->integer('total_submissions')->default(0);
            $table->integer('processed_count')->default(0);
            $table->integer('success_count')->default(0);
            $table->integer('failed_count')->default(0);
            $table->enum('status', [
                'pending',
                'processing',
                'completed',
                'failed',
                'cancelled'
            ])->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('total_time_seconds')->nullable();
            $table->json('statistics')->nullable(); // Umumiy statistika
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_batches');
    }
};
