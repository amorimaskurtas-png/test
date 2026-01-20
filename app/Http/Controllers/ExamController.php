<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Student;
use App\Models\Submission;
use App\Services\GradingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExamController extends Controller
{
    public function __construct(
        private GradingService $gradingService
    ) {}

    public function index()
    {
        $exams = Exam::withCount(['submissions', 'grades'])
            ->latest()
            ->paginate(10);

        return view('exams.index', compact('exams'));
    }

    public function create()
    {
        return view('exams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_questions' => 'required|integer|min:1',
            'max_score' => 'required|integer|min:1',
            'rubric' => 'nullable|array',
            'answer_key' => 'nullable|array',
        ]);

        $exam = Exam::create($validated);

        return redirect()->route('teacher.exams.show', $exam)
            ->with('success', 'Imtihon muvaffaqiyatli yaratildi!');
    }

    public function show(Exam $exam)
    {
        $exam->load(['submissions.student', 'submissions.grade']);
        $statistics = $this->gradingService->getExamStatistics($exam);

        return view('exams.show', compact('exam', 'statistics'));
    }

    public function edit(Exam $exam)
    {
        return view('exams.edit', compact('exam'));
    }

    public function update(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_questions' => 'required|integer|min:1',
            'max_score' => 'required|integer|min:1',
            'status' => 'required|in:draft,active,completed',
            'rubric' => 'nullable|array',
            'answer_key' => 'nullable|array',
        ]);

        $exam->update($validated);

        return redirect()->route('teacher.exams.show', $exam)
            ->with('success', 'Imtihon muvaffaqiyatli yangilandi!');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Imtihon o\'chirildi!');
    }

    /**
     * Javoblar kalitini sozlash
     */
    public function answerKey(Exam $exam)
    {
        return view('exams.answer-key', compact('exam'));
    }

    public function saveAnswerKey(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*.correct_answer' => 'required|string',
            'answers.*.keywords' => 'nullable|array',
            'answers.*.points' => 'required|integer|min:0',
        ]);

        $exam->update(['answer_key' => $validated['answers']]);

        return redirect()->route('teacher.exams.show', $exam)
            ->with('success', 'Javoblar kaliti saqlandi!');
    }

    /**
     * Rubrikani sozlash
     */
    public function rubric(Exam $exam)
    {
        return view('exams.rubric', compact('exam'));
    }

    public function saveRubric(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'rubric' => 'required|array',
            'rubric.*.name' => 'required|string',
            'rubric.*.description' => 'required|string',
            'rubric.*.points' => 'required|integer|min:0',
        ]);

        $exam->update(['rubric' => $validated['rubric']]);

        return redirect()->route('teacher.exams.show', $exam)
            ->with('success', 'Baholash mezonlari saqlandi!');
    }

    /**
     * Batch baholashni boshlash
     */
    public function startGrading(Request $request, Exam $exam)
    {
        $submissionIds = $request->input('submission_ids', []);
        
        $batch = $this->gradingService->startBatchGrading($exam, $submissionIds);

        return response()->json([
            'success' => true,
            'batch_id' => $batch->batch_id,
            'message' => "{$batch->total_submissions} ta talaba baholash navbatiga qo'shildi",
        ]);
    }

    /**
     * Imtihon statusini o'zgartirish
     */
    public function updateStatus(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,active,completed',
        ]);

        $exam->update(['status' => $validated['status']]);

        $statusNames = [
            'draft' => 'Qoralama',
            'active' => 'Faol',
            'completed' => 'Yakunlangan',
        ];

        return redirect()->route('teacher.exams.show', $exam)
            ->with('success', "Imtihon statusi '{$statusNames[$validated['status']]}' ga o'zgartirildi!");
    }

    /**
     * Natijalarni eksport qilish
     */
    public function exportResults(Exam $exam)
    {
        $grades = $exam->grades()->with('student')->get();

        $csvData = "Talaba ID,F.I.O,Guruh,Ball,Foiz,Baho,Holat\n";
        
        foreach ($grades as $grade) {
            $csvData .= implode(',', [
                $grade->student->student_id,
                '"' . $grade->student->full_name . '"',
                $grade->student->group ?? '-',
                $grade->total_score,
                $grade->percentage . '%',
                $grade->letter_grade,
                $grade->isPassing() ? "O'tdi" : "O'tmadi",
            ]) . "\n";
        }

        $filename = "natijalar_{$exam->id}_" . date('Y-m-d') . ".csv";
        
        return response($csvData)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }
}
