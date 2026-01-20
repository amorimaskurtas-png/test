<?php

namespace App\Jobs;

use App\Models\Submission;
use App\Models\GradingBatch;
use App\Services\GradingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GradeSubmissionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300; // 5 daqiqa
    public int $backoff = 60;

    public function __construct(
        public Submission $submission,
        public ?GradingBatch $batch = null
    ) {}

    public function handle(GradingService $gradingService): void
    {
        Log::info('Starting AI grading', ['submission_id' => $this->submission->id]);

        // Agar fayl hali parse qilinmagan bo'lsa
        if (empty($this->submission->parsed_answers)) {
            $processResult = $gradingService->processSubmissionFile($this->submission);
            if (!$processResult['success']) {
                $this->handleFailure($processResult['error']);
                return;
            }
            $this->submission->refresh();
        }

        // AI baholash
        $result = $gradingService->gradeSubmission($this->submission);

        if ($result['success']) {
            Log::info('AI grading completed', [
                'submission_id' => $this->submission->id,
                'score' => $result['grade']->total_score,
                'time_ms' => $result['grading_time_ms'],
            ]);

            $this->updateBatchProgress(true);
        } else {
            $this->handleFailure($result['error']);
        }
    }

    private function handleFailure(string $error): void
    {
        Log::error('Grading failed', [
            'submission_id' => $this->submission->id,
            'error' => $error,
        ]);

        $this->submission->markAsFailed($error);
        $this->updateBatchProgress(false);
    }

    private function updateBatchProgress(bool $success): void
    {
        if ($this->batch) {
            $this->batch->incrementProcessed();
            
            if ($success) {
                $this->batch->incrementSuccess();
            } else {
                $this->batch->incrementFailed();
            }

            // Batch tugaganligini tekshirish
            if ($this->batch->processed_count >= $this->batch->total_submissions) {
                $this->batch->markAsCompleted();
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('GradeSubmissionJob failed permanently', [
            'submission_id' => $this->submission->id,
            'error' => $exception->getMessage(),
        ]);

        $this->submission->markAsFailed('Baholashda kritik xatolik: ' . $exception->getMessage());
        
        if ($this->batch) {
            $this->batch->incrementProcessed();
            $this->batch->incrementFailed();
        }
    }
}
