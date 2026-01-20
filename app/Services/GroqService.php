<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class GroqService
{
    private string $apiKey;
    private string $model = 'llama-3.3-70b-versatile'; // Bepul va kuchli
    private string $baseUrl = 'https://api.groq.com/openai/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = env('GROQ_API_KEY', '');
    }

    /**
     * Talaba javoblarini baholash
     */
    public function gradeStudentAnswers(array $data): array
    {
        $startTime = microtime(true);

        try {
            if (empty($this->apiKey)) {
                throw new Exception('Groq API kaliti topilmadi. .env faylda GROQ_API_KEY ni sozlang.');
            }

            $prompt = $this->buildGradingPrompt($data);

            Log::info('Groq API so\'rov yuborilmoqda', ['model' => $this->model]);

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
                'max_tokens' => 4000,
                'temperature' => 0.3,
            ]);

            if (!$response->successful()) {
                $error = $response->json()['error']['message'] ?? $response->body();
                Log::error('Groq API xatosi', ['error' => $error, 'status' => $response->status()]);
                throw new Exception('Groq API xatosi: ' . $error);
            }

            $result = $response->json();
            $content = $result['choices'][0]['message']['content'] ?? '';

            Log::info('Groq javob olindi', ['content_length' => strlen($content)]);

            // JSON ni ajratib olish
            $jsonContent = $this->extractJson($content);
            $gradeData = json_decode($jsonContent, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('JSON parse error', ['content' => $content, 'error' => json_last_error_msg()]);
                throw new Exception('JSON parse xatosi: ' . json_last_error_msg());
            }

            $gradingTime = (int)((microtime(true) - $startTime) * 1000);

            return [
                'success' => true,
                'data' => $gradeData,
                'grading_time_ms' => $gradingTime,
            ];

        } catch (Exception $e) {
            Log::error('Groq Grading Error', [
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
        if (preg_match('/```json\s*([\s\S]*?)\s*```/', $content, $matches)) {
            return trim($matches[1]);
        }

        if (preg_match('/```\s*([\s\S]*?)\s*```/', $content, $matches)) {
            return trim($matches[1]);
        }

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
Siz tibbiyot universitetining tajribali va mehribon professorisiz. Sizning vazifangiz talabalarning imtihon javoblarini adolatli baholash va ularga o'rganishda yordam berish.

MUHIM QOIDALAR:
1. Faqat "TO'G'RI JAVOBLAR KALITI" va "BAHOLASH MEZONLARI" asosida bahola.
2. Agar javob kalitga zid bo'lsa: earned_points = 0.
3. Ilmiy fakt xato bo'lsa ball keskin tushiriladi (kamida -70%).
4. Qisman mos javob bo'lsa: kalitdagi punktlar soniga qarab proporsional baho ber.
5. Har bir savol uchun earned_points 0..max_points oralig'ida bo'lsin (butun son).

FEEDBACK VA MASLAHAT:
6. Har bir noto'g'ri yoki qisman to'g'ri javob uchun:
   - To'g'ri javobni aniq ko'rsating
   - Talaba qayerda xato qilganini tushuntiring
   - Qanday o'rganish kerakligini maslahat bering
   - Qo'shimcha o'qish uchun resurslar tavsiya eting

7. feedback maydonida:
   - Agar to'g'ri: "Ajoyib! Javobingiz to'liq va aniq."
   - Agar noto'g'ri: "Javob noto'g'ri. TO'G'RI JAVOB: [to'g'ri javob]. Sizning xatoyingiz: [xato tahlili]. MASLAHAT: [qanday o'rganish kerak]"
   - Agar qisman to'g'ri: "Qisman to'g'ri ([X]%). Yetishmayotgan qism: [nima yetishmayapti]. TO'G'RI JAVOB: [to'liq javob]. MASLAHAT: [qanday yaxshilash mumkin]"

8. FAQAT JSON qaytar. Hech qanday qo'shimcha matn yozma.
9. Har bir javob uchun batafsil va foydali izoh yozing.
10. Talabani rag'batlantiring va motivatsiya bering.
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
Yuqoridagi talaba javoblarini baholang va quyidagi JSON formatida javob bering (FAQAT JSON):

{
    "question_scores": [
        {
            "question_number": 1,
            "max_points": 10,
            "earned_points": 8,
            "is_correct": true,
            "correct_answer": "To'g'ri javob matni (agar noto'g'ri bo'lsa)",
            "student_mistake": "Talaba qayerda xato qildi (agar noto'g'ri bo'lsa)",
            "advice": "Talabaga maslahat va yo'l-yo'riq (agar noto'g'ri bo'lsa)",
            "feedback": "Batafsil izoh: agar to'g'ri - maqtash, agar noto'g'ri - to'g'ri javob + xato tahlili + maslahat"
        }
    ],
    "total_score": 75,
    "percentage": 75.0,
    "letter_grade": "C",
    "overall_feedback": "Umumiy baholash va rag'batlantirish",
    "strengths": ["Kuchli tomon 1", "Kuchli tomon 2"],
    "weaknesses": ["Zaif tomon 1", "Zaif tomon 2"],
    "recommendations": "Umumiy tavsiyalar: qaysi mavzularni chuqurroq o'rganish kerak, qanday resurslardan foydalanish mumkin"
}

ESLATMA: Har bir noto'g'ri javob uchun:
- correct_answer: To'liq to'g'ri javobni yozing
- student_mistake: Talaba qanday xato qilganini aniq ko'rsating
- advice: Qanday o'rganish va tuzatish kerakligini batafsil tushuntiring
- feedback: Mehribon va o'rgatuvchi tarzda yozing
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
            $points = $answer['points'] ?? 10;
            $formatted .= "Savol {$num} ({$points} ball): {$correctAnswer}\n\n";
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
            $formatted .= "- {$name}: {$description}\n";
        }

        return $formatted;
    }
}