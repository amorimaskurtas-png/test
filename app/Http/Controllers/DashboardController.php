<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Student;
use App\Models\Submission;
use App\Models\Grade;
use App\Models\GradingBatch;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_exams' => Exam::count(),
            'active_exams' => Exam::where('status', 'active')->count(),
            'total_students' => Student::count(),
            'total_submissions' => Submission::count(),
            'graded_submissions' => Submission::where('status', 'completed')->count(),
            'pending_submissions' => Submission::where('status', 'pending')->count(),
            'average_score' => Grade::avg('total_score') ?? 0,
            'pass_rate' => $this->calculateOverallPassRate(),
        ];

        $recentExams = Exam::latest()->take(5)->get();
        $recentGrades = Grade::with(['student', 'exam'])->latest()->take(10)->get();
        $activeBatches = GradingBatch::where('status', 'processing')->with('exam')->get();

        // Baholar taqsimoti
        $gradeDistribution = [
            'A' => Grade::where('letter_grade', 'A')->count(),
            'B' => Grade::where('letter_grade', 'B')->count(),
            'C' => Grade::where('letter_grade', 'C')->count(),
            'D' => Grade::where('letter_grade', 'D')->count(),
            'F' => Grade::where('letter_grade', 'F')->count(),
        ];

        return view('dashboard', compact(
            'stats',
            'recentExams',
            'recentGrades',
            'activeBatches',
            'gradeDistribution'
        ));
    }

    private function calculateOverallPassRate(): float
    {
        $total = Grade::count();
        if ($total === 0) return 0;
        
        $passed = Grade::where('percentage', '>=', 60)->count();
        return round(($passed / $total) * 100, 1);
    }
}
