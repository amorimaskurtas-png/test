<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\GradingBatch;
use App\Services\GradingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GradingApiController extends Controller
{
    public function __construct(
        private GradingService $gradingService
    ) {}

    /**
     * Batch baholashni boshlash
     */
    public function startBatch(Request $request, Exam $exam): JsonResponse
    {
        $validated = $request->validate([
            'submission_ids' => 'nullable|array',
            'submission_ids.*' => 'exists:submissions,id',
        ]);

        $batch = $this->gradingService->startBatchGrading(
            $exam, 
            $validated['submission_ids'] ?? []
        );

        return response()->json([
            'success' => true,
            'batch_id' => $batch->batch_id,
            'total_submissions' => $batch->total_submissions,
            'message' => "Baholash boshlandi: {$batch->total_submissions} ta javob",
        ]);
    }

    /**
     * Batch holatini tekshirish
     */
    public function batchStatus(string $batchId): JsonResponse
    {
        $batch = GradingBatch::where('batch_id', $batchId)->firstOrFail();
        $result = $this->gradingService->checkBatchStatus($batch);

        return response()->json([
            'success' => true,
            'batch_id' => $batch->batch_id,
            'status' => $batch->status,
            'progress' => $result['progress'],
            'total' => $batch->total_submissions,
            'processed' => $batch->processed_count,
            'success_count' => $batch->success_count,
            'failed_count' => $batch->failed_count,
            'statistics' => $result['statistics'],
        ]);
    }

    /**
     * Submission holatini tekshirish
     */
    public function submissionStatus(Submission $submission): JsonResponse
    {
        $submission->load('grade');

        return response()->json([
            'success' => true,
            'submission_id' => $submission->id,
            'status' => $submission->status,
            'has_grade' => $submission->grade !== null,
            'grade' => $submission->grade ? [
                'total_score' => $submission->grade->total_score,
                'percentage' => $submission->grade->percentage,
                'letter_grade' => $submission->grade->letter_grade,
            ] : null,
            'error' => $submission->error_message,
        ]);
    }

    /**
     * Imtihon statistikasi
     */
    public function examStatistics(Exam $exam): JsonResponse
    {
        $statistics = $this->gradingService->getExamStatistics($exam);

        return response()->json([
            'success' => true,
            'exam_id' => $exam->id,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Real-time progress uchun
     */
    public function liveProgress(Exam $exam): JsonResponse
    {
        $submissions = $exam->submissions()
            ->select('id', 'status', 'updated_at')
            ->get();

        $statusCounts = [
            'pending' => $submissions->where('status', 'pending')->count(),
            'processing' => $submissions->where('status', 'processing')->count(),
            'grading' => $submissions->where('status', 'grading')->count(),
            'completed' => $submissions->where('status', 'completed')->count(),
            'failed' => $submissions->where('status', 'failed')->count(),
        ];

        return response()->json([
            'success' => true,
            'total' => $submissions->count(),
            'status_counts' => $statusCounts,
            'progress_percentage' => $submissions->count() > 0 
                ? round(($statusCounts['completed'] / $submissions->count()) * 100) 
                : 0,
        ]);
    }
}
