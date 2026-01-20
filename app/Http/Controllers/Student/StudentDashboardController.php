<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\Grade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Jobs\ProcessSubmissionJob;
use App\Jobs\GradeSubmissionJob;

class StudentDashboardController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user()->student;

        // Separate pagination for exams and submissions
        $examPage = $request->get('exam_page', 1);
        $submissionPage = $request->get('submission_page', 1);

        $exams = Exam::where('status', 'active')->paginate(6, ['*'], 'exam_page');
        $submissions = Submission::where('student_id', $student->id)
            ->with(['exam', 'grade'])
            ->latest()
            ->paginate(6, ['*'], 'submission_page');

        // For statistics, we need all submissions
        $allSubmissions = Submission::where('student_id', $student->id)
            ->with(['exam', 'grade'])
            ->latest()
            ->get();

        return view('student.dashboard', compact('exams', 'submissions', 'allSubmissions'));
    }

    public function uploadForm($examId)
    {
        $exam = Exam::findOrFail($examId);
        $student = Auth::user()->student;

        // Check if already submitted
        $existingSubmission = Submission::where('exam_id', $examId)
            ->where('student_id', $student->id)
            ->first();

        return view('student.upload', compact('exam', 'existingSubmission'));
    }

    public function upload(Request $request, $examId)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $exam = Exam::findOrFail($examId);
        $student = Auth::user()->student;

        // Check if already submitted
        $existingSubmission = Submission::where('exam_id', $examId)
            ->where('student_id', $student->id)
            ->first();

        if ($existingSubmission) {
            // Delete old file
            if (Storage::exists($existingSubmission->file_path)) {
                Storage::delete($existingSubmission->file_path);
            }
            $existingSubmission->delete();
        }

        // Store file
        $file = $request->file('file');
        $filename = $student->student_id . '_' . $exam->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('submissions', $filename, 'public');

        // Create submission
        $submission = Submission::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'status' => 'pending',
        ]);

        // Dispatch jobs
        ProcessSubmissionJob::dispatch($submission);
        GradeSubmissionJob::dispatch($submission);

        return redirect()->route('student.results', $submission->id)
            ->with('success', 'Fayl muvaffaqiyatli yuklandi! Tekshirilmoqda...');
    }

    public function results($submissionId)
    {
        $submission = Submission::with(['exam', 'grade'])->findOrFail($submissionId);

        // Check if submission belongs to current student
        if ($submission->student_id !== Auth::user()->student->id) {
            abort(403, 'Ruxsat berilmagan.');
        }

        return view('student.results', compact('submission'));
    }

    public function allResults()
    {
        $student = Auth::user()->student;

        $submissions = Submission::where('student_id', $student->id)
            ->with(['exam', 'grade'])
            ->latest()
            ->paginate(5);

        return view('student.all-results', compact('submissions'));
    }
}
