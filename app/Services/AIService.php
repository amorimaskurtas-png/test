<?php

namespace App\Services;

use Exception;

class AIService
{
    private ?OpenAIService $openAIService = null;
    private ?GeminiService $geminiService = null;
    private ?GroqService $groqService = null;
    private string $provider;

    public function __construct()
    {
        // .env dan qaysi AI ishlatilishini aniqlash
        // Default: groq (bepul va tez)
        $this->provider = strtolower(env('AI_PROVIDER', 'groq'));
    }

    /**
     * Tanlangan AI service ni olish
     */
    private function getService(): OpenAIService|GeminiService|GroqService
    {
        return match ($this->provider) {
            'openai' => $this->openAIService ??= new OpenAIService(),
            'gemini' => $this->geminiService ??= new GeminiService(),
            default => $this->groqService ??= new GroqService(), // groq - default
        };
    }

    /**
     * Talaba javoblarini baholash
     */
    public function gradeStudentAnswers(array $data): array
    {
        return $this->getService()->gradeStudentAnswers($data);
    }

    /**
     * Javoblar kalitini formatlash
     */
    public function formatAnswerKey(?array $answerKey): string
    {
        return $this->getService()->formatAnswerKey($answerKey);
    }

    /**
     * Rubrikni formatlash
     */
    public function formatRubric(?array $rubric): string
    {
        return $this->getService()->formatRubric($rubric);
    }

    /**
     * Qaysi provider ishlatilayotganini ko'rsatish
     */
    public function getProvider(): string
    {
        return $this->provider;
    }
}
