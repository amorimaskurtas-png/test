<?php

namespace App\Providers;

use App\Services\AIService;
use App\Services\OpenAIService;
use App\Services\GeminiService;
use App\Services\DocumentParserService;
use App\Services\GradingService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // AI Service (Gemini yoki OpenAI)
        $this->app->singleton(AIService::class, function ($app) {
            return new AIService();
        });

        // OpenAI Service
        $this->app->singleton(OpenAIService::class, function ($app) {
            return new OpenAIService();
        });

        // Gemini Service
        $this->app->singleton(GeminiService::class, function ($app) {
            return new GeminiService();
        });

        // Document Parser Service
        $this->app->singleton(DocumentParserService::class, function ($app) {
            return new DocumentParserService();
        });

        // Grading Service
        $this->app->singleton(GradingService::class, function ($app) {
            return new GradingService(
                $app->make(AIService::class),
                $app->make(DocumentParserService::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('pagination.default');
    }
}
