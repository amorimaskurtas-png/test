<?php

namespace App\Jobs;

use App\Models\Submission;
use App\Services\GradingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessSubmissionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;
    public int $backoff = 30;

    public function __construct(
        public Submission $submission
    ) {}

    public function handle(GradingService $gradingService): void
    {
        Log::info('Processing submission file', ['submission_id' => $this->submission->id]);

        $result = $gradingService->processSubmissionFile($this->submission);

        if ($result['success']) {
            Log::info('Submission file processed successfully', [
                'submission_id' => $this->submission->id,
                'answers_count' => count($result['parsed_answers']),
            ]);
        } else {
            Log::error('Submission file processing failed', [
                'submission_id' => $this->submission->id,
                'error' => $result['error'],
            ]);
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessSubmissionJob failed', [
            'submission_id' => $this->submission->id,
            'error' => $exception->getMessage(),
        ]);

        $this->submission->markAsFailed('Faylni qayta ishlashda xatolik: ' . $exception->getMessage());
    }
}
