<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Student;
use App\Models\Submission;
use App\Services\DocumentParserService;
use App\Services\GradingService;
use App\Jobs\ProcessSubmissionJob;
use App\Jobs\GradeSubmissionJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class SubmissionController extends Controller
{
    public function __construct(
        private DocumentParserService $documentParser,
        private GradingService $gradingService
    ) {}

    public function index(Exam $exam)
    {
        $submissions = $exam->submissions()
            ->with(['student', 'grade'])
            ->latest()
            ->paginate(20);

        return view('submissions.index', compact('exam', 'submissions'));
    }

    public function create(Exam $exam)
    {
        $students = Student::orderBy('full_name')->get();
        return view('submissions.create', compact('exam', 'students'));
    }

    /**
     * Bitta talaba javobini yuklash
     */
    public function store(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'file' => 'required|file|mimes:pdf,doc,docx,txt|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('submissions/' . $exam->id, 'public');

        $submission = Submission::create([
            'exam_id' => $exam->id,
            'student_id' => $validated['student_id'],
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'status' => 'pending',
        ]);

        // Faylni qayta ishlash uchun job yuborish
        ProcessSubmissionJob::dispatch($submission)->onQueue('high');

        return redirect()->route('teacher.exams.submissions.index', $exam)
            ->with('success', 'Javob muvaffaqiyatli yuklandi!');
    }

    /**
     * Ko'plab fayllarni bir vaqtda yuklash
     */
    public function bulkUpload(Request $request, Exam $exam)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|mimes:pdf,doc,docx,txt|max:10240',
            'auto_detect' => 'boolean',
        ]);

        $results = [
            'success' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        DB::beginTransaction();

        try {
            foreach ($request->file('files') as $file) {
                try {
                    $path = $file->store('submissions/' . $exam->id, 'public');
                    $fullPath = Storage::disk('public')->path($path);

                    // Fayldan talaba ma'lumotlarini olish
                    $parsed = $this->documentParser->parse($path);
                    $studentInfo = $this->documentParser->extractStudentInfo($parsed['text'] ?? '');

                    // Talabani topish yoki yaratish
                    $student = null;
                    
                    if ($studentInfo['student_id']) {
                        $student = Student::where('student_id', $studentInfo['student_id'])->first();
                    }

                    if (!$student && $request->input('auto_detect')) {
                        // Fayl nomidan ID olishga urinish
                        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        $student = Student::where('student_id', $filename)
                            ->orWhere('full_name', 'LIKE', "%{$filename}%")
                            ->first();
                    }

                    if (!$student) {
                        // Yangi talaba yaratish (agar avtomatik aniqlash yoqilgan bo'lsa)
                        if ($request->input('auto_detect') && $studentInfo['student_id']) {
                            $student = Student::create([
                                'student_id' => $studentInfo['student_id'],
                                'full_name' => $studentInfo['full_name'] ?? 'Noma\'lum',
                                'group' => $studentInfo['group'],
                            ]);
                        } else {
                            throw new \Exception("Talaba topilmadi: {$file->getClientOriginalName()}");
                        }
                    }

                    // Submission yaratish
                    $submission = Submission::create([
                        'exam_id' => $exam->id,
                        'student_id' => $student->id,
                        'file_path' => $path,
                        'file_type' => $file->getClientOriginalExtension(),
                        'extracted_text' => $parsed['text'] ?? null,
                        'parsed_answers' => $parsed['parsed_answers'] ?? null,
                        'status' => 'pending',
                    ]);

                    $results['success']++;

                } catch (\Exception $e) {
                    $results['failed']++;
                    $results['errors'][] = $file->getClientOriginalName() . ': ' . $e->getMessage();
                    
                    // Yuklangan faylni o'chirish
                    if (isset($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage());
        }

        $message = "{$results['success']} ta fayl muvaffaqiyatli yuklandi.";
        if ($results['failed'] > 0) {
            $message .= " {$results['failed']} ta fayl yuklanmadi.";
        }

        return back()
            ->with('success', $message)
            ->with('upload_errors', $results['errors']);
    }

    public function show(Exam $exam, Submission $submission)
    {
        $submission->load(['student', 'grade']);
        return view('submissions.show', compact('exam', 'submission'));
    }

    /**
     * Bitta submission'ni baholash
     */
    public function grade(Exam $exam, Submission $submission)
    {
        if ($submission->status === 'completed') {
            return back()->with('error', 'Bu javob allaqachon baholangan!');
        }

        GradeSubmissionJob::dispatch($submission)->onQueue('grading');

        return back()->with('success', 'Baholash boshlandi!');
    }

    /**
     * Qayta baholash
     */
    public function regrade(Exam $exam, Submission $submission)
    {
        // Eski bahoni o'chirish
        $submission->grade?->delete();
        
        // Statusni qaytarish
        $submission->update([
            'status' => 'pending',
            'error_message' => null,
        ]);

        GradeSubmissionJob::dispatch($submission)->onQueue('grading');

        return back()->with('success', 'Qayta baholash boshlandi!');
    }

    public function destroy(Exam $exam, Submission $submission)
    {
        // Faylni o'chirish
        Storage::disk('public')->delete($submission->file_path);
        
        $submission->delete();

        return back()->with('success', 'Javob o\'chirildi!');
    }

    /**
     * Submission holatini tekshirish (AJAX)
     */
    public function checkStatus(Exam $exam, Submission $submission)
    {
        $submission->load('grade');

        return response()->json([
            'status' => $submission->status,
            'grade' => $submission->grade ? [
                'total_score' => $submission->grade->total_score,
                'percentage' => $submission->grade->percentage,
                'letter_grade' => $submission->grade->letter_grade,
            ] : null,
            'error' => $submission->error_message,
        ]);
    }
}
