<?php

use App\Http\Controllers\Api\GradingApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Baholash
    Route::post('exams/{exam}/grade', [GradingApiController::class, 'startBatch']);
    Route::get('batches/{batchId}/status', [GradingApiController::class, 'batchStatus']);
    Route::get('submissions/{submission}/status', [GradingApiController::class, 'submissionStatus']);
    
    // Statistika
    Route::get('exams/{exam}/statistics', [GradingApiController::class, 'examStatistics']);
    Route::get('exams/{exam}/progress', [GradingApiController::class, 'liveProgress']);
});
