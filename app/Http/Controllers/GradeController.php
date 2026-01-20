<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Exam;
use App\Models\GradingBatch;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Grade::with(['student', 'exam'])
            ->latest()
            ->paginate(20);

        return view('grades.index', compact('grades'));
    }

    public function show(Grade $grade)
    {
        $grade->load(['student', 'exam', 'submission']);
        return view('grades.show', compact('grade'));
    }

    /**
     * Batch holatini tekshirish (AJAX)
     */
    public function batchStatus(GradingBatch $batch)
    {
        $batch->refresh();

        return response()->json([
            'batch_id' => $batch->batch_id,
            'status' => $batch->status,
            'total' => $batch->total_submissions,
            'processed' => $batch->processed_count,
            'success' => $batch->success_count,
            'failed' => $batch->failed_count,
            'progress' => $batch->getProgressPercentage(),
            'statistics' => $batch->statistics,
        ]);
    }

    /**
     * Baholar statistikasi
     */
    public function statistics(Request $request)
    {
        $examId = $request->input('exam_id');

        $query = Grade::query();
        
        if ($examId) {
            $query->where('exam_id', $examId);
        }

        $grades = $query->get();

        $stats = [
            'total' => $grades->count(),
            'average' => round($grades->avg('total_score'), 2),
            'highest' => $grades->max('total_score'),
            'lowest' => $grades->min('total_score'),
            'pass_rate' => $grades->count() > 0 
                ? round(($grades->where('percentage', '>=', 60)->count() / $grades->count()) * 100, 1) 
                : 0,
            'distribution' => [
                'A' => $grades->where('letter_grade', 'A')->count(),
                'B' => $grades->where('letter_grade', 'B')->count(),
                'C' => $grades->where('letter_grade', 'C')->count(),
                'D' => $grades->where('letter_grade', 'D')->count(),
                'F' => $grades->where('letter_grade', 'F')->count(),
            ],
        ];

        if ($request->wantsJson()) {
            return response()->json($stats);
        }

        $exams = Exam::all();
        return view('grades.statistics', compact('stats', 'exams', 'examId'));
    }
}
