<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class OpenAIService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://api.openai.com/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key') ?? env('OPENAI_API_KEY');
        // GPT-3.5 default qilib qo'yildi (bepul akkauntlar uchun)
        $this->model = env('OPENAI_MODEL', 'gpt-3.5-turbo');
    }

    /**
     * Talaba javoblarini baholash - ASOSIY FUNKSIYA
     */
    public function gradeStudentAnswers(array $data): array
    {
        $startTime = microtime(true);

        try {
            // API key tekshirish
            if (empty($this->apiKey)) {
                throw new Exception('OpenAI API kaliti topilmadi. .env faylda OPENAI_API_KEY ni sozlang.');
            }

            // Prompt yaratish
            $prompt = $this->buildGradingPrompt($data);

            Log::info('OpenAI so\'rov yuborilmoqda', ['model' => $this->model]);

            // OpenAI API ga so'rov yuborish
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(120)->post($this->baseUrl, [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $this->getSystemPrompt()
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 3000,
                'temperature' => 0.3,
            ]);

            if (!$response->successful()) {
                $error = $response->json()['error']['message'] ?? $response->body();
                Log::error('OpenAI API xatosi', ['error' => $error, 'status' => $response->status()]);
                throw new Exception('OpenAI API xatosi: ' . $error);
            }

            $result = $response->json();
            $content = $result['choices'][0]['message']['content'] ?? '';
            
            Log::info('OpenAI javob olindi', ['content_length' => strlen($content)]);
            
            // JSON ni ajratib olish (agar markdown ichida bo'lsa)
            $content = $this->extractJson($content);
            
            // JSON parse qilish
            $gradeData = json_decode($content, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('JSON parse error', ['content' => $content, 'error' => json_last_error_msg()]);
                throw new Exception('JSON parse xatosi: ' . json_last_error_msg());
            }

            $gradingTime = (int)((microtime(true) - $startTime) * 1000);

            return [
                'success' => true,
                'data' => $gradeData,
                'grading_time_ms' => $gradingTime,
                'tokens_used' => $result['usage']['total_tokens'] ?? 0,
            ];

        } catch (Exception $e) {
            Log::error('OpenAI Grading Error', [
                'error' => $e->getMessage(),
                'student_id' => $data['student_id'] ?? null,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'grading_time_ms' => (int)((microtime(true) - $startTime) * 1000),
            ];
        }
    }

    /**
     * JSON ni matndan ajratib olish
     */
    private function extractJson(string $content): string
    {
        // Agar ```json ... ``` ichida bo'lsa
        if (preg_match('/```json\s*([\s\S]*?)\s*```/', $content, $matches)) {
            return trim($matches[1]);
        }
        
        // Agar ``` ... ``` ichida bo'lsa
        if (preg_match('/```\s*([\s\S]*?)\s*```/', $content, $matches)) {
            return trim($matches[1]);
        }
        
        // Agar { bilan boshlansa
        if (preg_match('/\{[\s\S]*\}/', $content, $matches)) {
            return trim($matches[0]);
        }
        
        return $content;
    }

    /**
     * System prompt - AI ning roli
     */
    private function getSystemPrompt(): string
    {
        return <<<SYSTEM
Siz tibbiyot universitetining tajribali professorisiz. Sizning vazifangiz talabalarning imtihon javoblarini adolatli va professional tarzda baholash.

MUHIM QOIDALAR:
1. Har bir javobni diqqat bilan o'qing va tahlil qiling
2. To'g'ri javoblar kalitiga asoslanib baholang
3. Qisman to'g'ri javoblarga qisman ball bering
4. Tibbiy terminologiyadan foydalanishni baholang
5. Javobning to'liqligi va aniqligini hisobga oling
6. Har bir javob uchun konstruktiv izoh yozing
7. O'zbek tilida javob bering
8. FAQAT JSON formatida javob qaytaring
SYSTEM;
    }

    /**
     * Baholash uchun prompt yaratish
     */
    private function buildGradingPrompt(array $data): string
    {
        $subject = $data['subject'] ?? 'Tibbiyot';
        $examName = $data['exam_name'] ?? 'Imtihon';
        $maxScore = $data['max_score'] ?? 100;
        $totalQuestions = $data['total_questions'] ?? 10;
        $studentName = $data['student_name'] ?? 'Talaba';
        $studentId = $data['student_id'] ?? '';
        $studentAnswers = $data['student_answers'] ?? '';
        $answerKey = $data['answer_key'] ?? 'Javoblar kaliti berilmagan';
        $rubric = $data['rubric'] ?? 'Standart baholash';

        return <<<PROMPT
## IMTIHON MA'LUMOTLARI
- Fan: {$subject}
- Imtihon: {$examName}
- Maksimal ball: {$maxScore}
- Savollar soni: {$totalQuestions}

## TO'G'RI JAVOBLAR KALITI
{$answerKey}

## BAHOLASH MEZONLARI
{$rubric}

## TALABA MA'LUMOTLARI
- Ism: {$studentName}
- ID: {$studentId}

## TALABA JAVOBLARI
{$studentAnswers}

## VAZIFA
Yuqoridagi talaba javoblarini baholang va quyidagi JSON formatida javob bering:

{
    "question_scores": [
        {
            "question_number": 1,
            "max_points": 10,
            "earned_points": 8,
            "is_correct": true,
            "feedback": "Javob to'g'ri"
        }
    ],
    "total_score": 75,
    "percentage": 75.0,
    "letter_grade": "C",
    "overall_feedback": "Umumiy izoh",
    "strengths": ["Kuchli tomon 1"],
    "weaknesses": ["Zaif tomon 1"],
    "recommendations": "Tavsiyalar"
}

FAQAT JSON qaytaring!
PROMPT;
    }

    /**
     * Javoblar kalitini formatlash
     */
    public function formatAnswerKey(?array $answerKey): string
    {
        if (empty($answerKey)) {
            return "Javoblar kaliti berilmagan. Javoblarni umumiy tibbiy bilim asosida baholang.";
        }

        $formatted = "";
        foreach ($answerKey as $index => $answer) {
            $num = $index + 1;
            $correctAnswer = $answer['correct_answer'] ?? '';
            $keywords = $answer['keywords'] ?? [];
            $points = $answer['points'] ?? 10;

            $formatted .= "Savol {$num} ({$points} ball): {$correctAnswer}\n";
            
            if (!empty($keywords)) {
                $keywordStr = is_array($keywords) ? implode(', ', $keywords) : $keywords;
                $formatted .= "Kalit so'zlar: {$keywordStr}\n";
            }
            $formatted .= "\n";
        }
        
        return $formatted;
    }

    /**
     * Rubrikni formatlash
     */
    public function formatRubric(?array $rubric): string
    {
        if (empty($rubric)) {
            return "To'liq to'g'ri: 100%, Asosan to'g'ri: 80%, Qisman to'g'ri: 50%, Noto'g'ri: 0%";
        }

        $formatted = "";
        foreach ($rubric as $criterion) {
            $name = $criterion['name'] ?? '';
            $description = $criterion['description'] ?? '';
            $points = $criterion['points'] ?? 0;
            $formatted .= "- {$name} ({$points} ball): {$description}\n";
        }
        
        return $formatted;
    }

    /**
     * Model o'zgartirish
     */
    public function setModel(string $model): self
    {
        $this->model = $model;
        return $this;
    }
}
