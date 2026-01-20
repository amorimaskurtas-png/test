<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Submission;
use App\Models\Grade;
use App\Models\GradingBatch;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class GradingService
{
    private OpenAIService $openAIService;
    private DocumentParserService $documentParser;

    public function __construct(OpenAIService $openAIService, DocumentParserService $documentParser)
    {
        $this->openAIService = $openAIService;
        $this->documentParser = $documentParser;
    }

    /**
     * ASOSIY FUNKSIYA - Bitta submission'ni baholash
     */
    public function gradeSubmission(Submission $submission): array
    {
        try {
            // Status yangilash
            $submission->update(['status' => 'grading']);

            $exam = $submission->exam;
            $student = $submission->student;

            // Agar javoblar parse qilinmagan bo'lsa
            if (empty($submission->extracted_text)) {
                $parseResult = $this->processSubmissionFile($submission);
                if (!$parseResult['success']) {
                    throw new Exception($parseResult['error']);
                }
                $submission->refresh();
            }

            // Talaba javoblarini tayyorlash
            $studentAnswers = $this->formatStudentAnswers($submission);

            // Baholash uchun ma'lumotlarni tayyorlash
            $gradingData = [
                'subject' => $exam->subject,
                'exam_name' => $exam->name,
                'max_score' => $exam->max_score,
                'total_questions' => $exam->total_questions,
                'rubric' => $this->openAIService->formatRubric($exam->rubric),
                'answer_key' => $this->openAIService->formatAnswerKey($exam->answer_key),
                'student_name' => $student->full_name,
                'student_id' => $student->student_id,
                'student_answers' => $studentAnswers,
            ];

            Log::info('Baholash boshlanmoqda', [
                'submission_id' => $submission->id,
                'student' => $student->full_name,
            ]);

            // OpenAI orqali baholash - TO'G'RI METOD NOMI
            $result = $this->openAIService->gradeStudentAnswers($gradingData);

            if (!$result['success']) {
                throw new Exception($result['error']);
            }

            // Natijalarni saqlash
            $grade = $this->saveGrade($submission, $result);

            // Status yangilash
            $submission->update(['status' => 'completed', 'error_message' => null]);

            Log::info('Baholash tugadi', [
                'submission_id' => $submission->id,
                'grade_id' => $grade->id,
                'score' => $grade->total_score,
            ]);

            return [
                'success' => true,
                'grade' => $grade,
                'grading_time_ms' => $result['grading_time_ms'],
            ];

        } catch (Exception $e) {
            Log::error('Grading error', [
                'submission_id' => $submission->id,
                'error' => $e->getMessage(),
            ]);

            $submission->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Talaba javoblarini formatlash
     */
    private function formatStudentAnswers(Submission $submission): string
    {
        // extracted_text dan foydalanish (to'liq matn)
        if (!empty($submission->extracted_text)) {
            // HTML entities ni decode qilish
            $text = html_entity_decode($submission->extracted_text, ENT_QUOTES, 'UTF-8');
            return $text;
        }

        // Agar parsed_answers mavjud bo'lsa
        if (!empty($submission->parsed_answers)) {
            $formatted = "";
            foreach ($submission->parsed_answers as $answer) {
                $qNum = $answer['question_number'] ?? '?';
                $text = html_entity_decode($answer['answer_text'] ?? '', ENT_QUOTES, 'UTF-8');
                $formatted .= "Savol {$qNum}: {$text}\n\n";
            }
            return $formatted;
        }

        return "Javoblar topilmadi";
    }

    /**
     * Bahoni saqlash
     */
    private function saveGrade(Submission $submission, array $result): Grade
    {
        $data = $result['data'];

        // Eski bahoni o'chirish (agar mavjud bo'lsa)
        if ($submission->grade) {
            $submission->grade->delete();
        }

        return Grade::create([
            'submission_id' => $submission->id,
            'exam_id' => $submission->exam_id,
            'student_id' => $submission->student_id,
            'total_score' => $data['total_score'] ?? 0,
            'percentage' => $data['percentage'] ?? 0,
            'letter_grade' => $data['letter_grade'] ?? $this->calculateLetterGrade($data['percentage'] ?? 0),
            'question_scores' => $data['question_scores'] ?? [],
            'ai_feedback' => $data['detailed_analysis'] ?? [],
            'overall_feedback' => $data['overall_feedback'] ?? '',
            'strengths' => $data['strengths'] ?? [],
            'weaknesses' => $data['weaknesses'] ?? [],
            'recommendations' => $data['recommendations'] ?? '',
            'grading_time_ms' => $result['grading_time_ms'] ?? 0,
        ]);
    }

    /**
     * Harf baho hisoblash
     */
    private function calculateLetterGrade(float $percentage): string
    {
        return match (true) {
            $percentage >= 90 => 'A',
            $percentage >= 80 => 'B',
            $percentage >= 70 => 'C',
            $percentage >= 60 => 'D',
            default => 'F',
        };
    }

    /**
     * Faylni qayta ishlash va javoblarni olish
     */
    public function processSubmissionFile(Submission $submission): array
    {
        try {
            $submission->update(['status' => 'processing']);

            // Faylni parse qilish
            $parsed = $this->documentParser->parse($submission->file_path);

            if (!$parsed['success']) {
                throw new Exception($parsed['error'] ?? 'Faylni o\'qishda xatolik');
            }

            // Submission'ni yangilash
            $submission->update([
                'extracted_text' => $parsed['text'] ?? null,
                'parsed_answers' => $parsed['parsed_answers'] ?? null,
                'status' => 'pending',
            ]);

            return [
                'success' => true,
                'parsed_answers' => $parsed['parsed_answers'] ?? [],
                'text_length' => strlen($parsed['text'] ?? ''),
            ];

        } catch (Exception $e) {
            Log::error('File processing error', [
                'submission_id' => $submission->id,
                'error' => $e->getMessage(),
            ]);

            $submission->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Batch grading - ko'p sonli talabalarni baholash
     */
    public function startBatchGrading(Exam $exam, array $submissionIds = []): GradingBatch
    {
        // Submission'larni olish
        $query = $exam->submissions()->whereIn('status', ['pending', 'failed']);
        
        if (!empty($submissionIds)) {
            $query->whereIn('id', $submissionIds);
        }

        $submissions = $query->get();

        // Batch yaratish
        $batch = GradingBatch::create([
            'batch_id' => Str::uuid(),
            'exam_id' => $exam->id,
            'total_submissions' => $submissions->count(),
            'status' => 'processing',
            'started_at' => now(),
        ]);

        // Har bir submission uchun job
        foreach ($submissions as $submission) {
            \App\Jobs\GradeSubmissionJob::dispatch($submission, $batch)->onQueue('grading');
        }

        return $batch;
    }

    /**
     * Imtihon statistikasini olish
     */
    public function getExamStatistics(Exam $exam): array
    {
        $grades = $exam->grades;

        if ($grades->isEmpty()) {
            return [
                'total_students' => $exam->submissions()->count(),
                'graded_count' => 0,
                'pending_count' => $exam->submissions()->where('status', 'pending')->count(),
                'failed_count' => $exam->submissions()->where('status', 'failed')->count(),
                'average_score' => 0,
                'highest_score' => 0,
                'lowest_score' => 0,
                'pass_rate' => 0,
                'grade_distribution' => ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0],
            ];
        }

        return [
            'total_students' => $exam->submissions()->count(),
            'graded_count' => $grades->count(),
            'pending_count' => $exam->submissions()->where('status', 'pending')->count(),
            'failed_count' => $exam->submissions()->where('status', 'failed')->count(),
            'average_score' => round($grades->avg('total_score'), 2),
            'highest_score' => $grades->max('total_score'),
            'lowest_score' => $grades->min('total_score'),
            'pass_rate' => $grades->count() > 0 
                ? round(($grades->where('percentage', '>=', 60)->count() / $grades->count()) * 100, 1) 
                : 0,
            'grade_distribution' => [
                'A' => $grades->where('letter_grade', 'A')->count(),
                'B' => $grades->where('letter_grade', 'B')->count(),
                'C' => $grades->where('letter_grade', 'C')->count(),
                'D' => $grades->where('letter_grade', 'D')->count(),
                'F' => $grades->where('letter_grade', 'F')->count(),
            ],
        ];
    }

    /**
     * Batch status tekshirish
     */
    public function checkBatchStatus(GradingBatch $batch): array
    {
        $batch->refresh();

        return [
            'batch' => $batch,
            'progress' => $batch->getProgressPercentage(),
            'statistics' => $batch->statistics ?? [],
        ];
    }
}