<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Student;
use App\Models\Submission;
use App\Models\Grade;
use Illuminate\Support\Facades\DB;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $totalExams = Exam::count();
        $totalStudents = Student::count();
        $totalSubmissions = Submission::count();
        $averageScore = Grade::avg('total_score');

        $recentSubmissions = Submission::with(['student', 'exam', 'grade'])
            ->latest()
            ->take(10)
            ->get();

        return view('teacher.dashboard', compact(
            'totalExams',
            'totalStudents',
            'totalSubmissions',
            'averageScore',
            'recentSubmissions'
        ));
    }

    public function allResults()
    {
        $results = Grade::with(['student', 'exam', 'submission'])
            ->latest()
            ->paginate(50);

        return view('teacher.all-results', compact('results'));
    }

    public function examResults($examId)
    {
        $exam = Exam::findOrFail($examId);

        $results = Grade::where('exam_id', $examId)
            ->with(['student', 'submission'])
            ->get();

        $statistics = [
            'total_students' => $results->count(),
            'average_score' => $results->avg('total_score'),
            'highest_score' => $results->max('total_score'),
            'lowest_score' => $results->min('total_score'),
            'passing_rate' => $results->where('total_score', '>=', 60)->count() / max($results->count(), 1) * 100,
        ];

        return view('teacher.exam-results', compact('exam', 'results', 'statistics'));
    }

    public function studentResults($studentId)
    {
        $student = Student::findOrFail($studentId);

        $results = Grade::where('student_id', $studentId)
            ->with(['exam', 'submission'])
            ->latest()
            ->get();

        $statistics = [
            'total_exams' => $results->count(),
            'average_score' => $results->avg('total_score'),
            'highest_score' => $results->max('total_score'),
            'lowest_score' => $results->min('total_score'),
        ];

        return view('teacher.student-results', compact('student', 'results', 'statistics'));
    }

    public function statistics()
    {
        // Overall statistics
        $totalStudents = Student::count();
        $totalExams = Exam::count();
        $totalSubmissions = Submission::count();

        // Score distribution
        $scoreDistribution = Grade::select(
            DB::raw('CASE
                WHEN total_score >= 90 THEN "A (90-100)"
                WHEN total_score >= 80 THEN "B (80-89)"
                WHEN total_score >= 70 THEN "C (70-79)"
                WHEN total_score >= 60 THEN "D (60-69)"
                ELSE "F (0-59)"
            END as grade_category'),
            DB::raw('COUNT(*) as count')
        )
        ->groupBy('grade_category')
        ->get();

        // Top performers
        $topStudents = Grade::select('student_id', DB::raw('AVG(total_score) as avg_score'))
            ->groupBy('student_id')
            ->orderByDesc('avg_score')
            ->take(10)
            ->with('student')
            ->get();

        return view('teacher.statistics', compact(
            'totalStudents',
            'totalExams',
            'totalSubmissions',
            'scoreDistribution',
            'topStudents'
        ));
    }
}
