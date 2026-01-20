<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class GeminiService
{
    private string $apiKey;
    
    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY', '');
    }

    /**
     * Talaba javoblarini baholash
     */
    public function gradeStudentAnswers(array $data): array
    {
        $startTime = microtime(true);

        try {
            if (empty($this->apiKey)) {
                throw new Exception('Gemini API kaliti topilmadi. .env faylda GEMINI_API_KEY ni sozlang.');
            }

            $prompt = $this->buildGradingPrompt($data);

            // 2025 yildagi yangi model nomlari
            // gemini-2.0-flash yoki gemini-1.5-flash-002 ishlatamiz
            $models = [
                'gemini-2.0-flash',
                'gemini-1.5-flash-002', 
                'gemini-1.5-flash-001',
                'gemini-1.5-pro-002',
                'gemini-1.5-pro',
            ];

            $lastError = '';
            
            foreach ($models as $model) {
                $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent?key=' . $this->apiKey;

                Log::info('Gemini API so\'rov yuborilmoqda', ['model' => $model]);

                $response = Http::timeout(120)->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $this->getSystemPrompt() . "\n\n" . $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 4000,
                    ]
                ]);

                if ($response->successful()) {
                    $result = $response->json();
                    
                    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                        $content = $result['candidates'][0]['content']['parts'][0]['text'];

                        Log::info('Gemini javob olindi', ['model' => $model, 'content_length' => strlen($content)]);

                        // JSON ni ajratib olish
                        $jsonContent = $this->extractJson($content);
                        $gradeData = json_decode($jsonContent, true);

                        if (json_last_error() === JSON_ERROR_NONE) {
                            $gradingTime = (int)((microtime(true) - $startTime) * 1000);

                            return [
                                'success' => true,
                                'data' => $gradeData,
                                'grading_time_ms' => $gradingTime,
                            ];
                        } else {
                            $lastError = 'JSON parse xatosi: ' . json_last_error_msg();
                            Log::error('JSON parse error', ['content' => $jsonContent, 'error' => $lastError]);
                        }
                    }
                } else {
                    $errorBody = $response->json();
                    $lastError = $errorBody['error']['message'] ?? $response->body();
                    Log::warning('Gemini model ishlamadi', ['model' => $model, 'error' => $lastError]);
                    // Keyingi modelni sinab ko'ramiz
                    continue;
                }
            }

            throw new Exception('Gemini API xatosi: ' . $lastError);

        } catch (Exception $e) {
            Log::error('Gemini Grading Error', [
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
        // ```json ... ``` ichida
        if (preg_match('/```json\s*([\s\S]*?)\s*```/', $content, $matches)) {
            return trim($matches[1]);
        }

        // ``` ... ``` ichida
        if (preg_match('/```\s*([\s\S]*?)\s*```/', $content, $matches)) {
            return trim($matches[1]);
        }

        // { ... } topish
        if (preg_match('/\{[\s\S]*\}/s', $content, $matches)) {
            return trim($matches[0]);
        }

        return $content;
    }

    /**
     * System prompt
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
8. FAQAT JSON formatida javob qaytaring, boshqa hech qanday matn yo'q
SYSTEM;
    }

    /**
     * Baholash uchun prompt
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
Yuqoridagi talaba javoblarini baholang. Quyidagi JSON formatida javob bering (FAQAT JSON, boshqa matn yo'q):

{
    "question_scores": [
        {
            "question_number": 1,
            "max_points": 10,
            "earned_points": 8,
            "is_correct": true,
            "feedback": "Javob to'g'ri. Yaxshi tushuntirilgan."
        },
        {
            "question_number": 2,
            "max_points": 10,
            "earned_points": 6,
            "is_correct": false,
            "feedback": "Qisman to'g'ri. Ba'zi ma'lumotlar yetishmayapti."
        }
    ],
    "total_score": 75,
    "percentage": 75.0,
    "letter_grade": "C",
    "overall_feedback": "Talaba asosiy tushunchalarni biladi, lekin chuqurroq o'rganishi kerak.",
    "strengths": ["Anatomiyani yaxshi biladi", "Terminologiyadan to'g'ri foydalanadi"],
    "weaknesses": ["Fiziologik jarayonlarni to'liq tushuntirmagan"],
    "recommendations": "Fiziologiya bo'yicha qo'shimcha o'qish tavsiya etiladi."
}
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
}
