<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Language Routes
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Student Routes
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/exam/{exam}/upload', [StudentDashboardController::class, 'uploadForm'])->name('upload.form');
    Route::post('/exam/{exam}/upload', [StudentDashboardController::class, 'upload'])->name('upload');
    Route::get('/results/{submission}', [StudentDashboardController::class, 'results'])->name('results');
    Route::get('/all-results', [StudentDashboardController::class, 'allResults'])->name('all-results');
});

// Teacher Routes (Admin Panel)
Route::middleware(['auth', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::get('/all-results', [TeacherDashboardController::class, 'allResults'])->name('all-results');
    Route::get('/exam/{exam}/results', [TeacherDashboardController::class, 'examResults'])->name('exam-results');
    Route::get('/student/{student}/results', [TeacherDashboardController::class, 'studentResults'])->name('student-results');
    Route::get('/statistics', [TeacherDashboardController::class, 'statistics'])->name('statistics');

    // Imtihonlar (faqat teacher uchun)
    Route::resource('exams', ExamController::class);
    Route::prefix('exams/{exam}')->name('exams.')->group(function () {
        // Status o'zgartirish
        Route::post('update-status', [ExamController::class, 'updateStatus'])->name('update-status');

        // Javoblar kaliti
        Route::get('answer-key', [ExamController::class, 'answerKey'])->name('answer-key');
        Route::post('answer-key', [ExamController::class, 'saveAnswerKey'])->name('answer-key.save');

        // Rubrik
        Route::get('rubric', [ExamController::class, 'rubric'])->name('rubric');
        Route::post('rubric', [ExamController::class, 'saveRubric'])->name('rubric.save');

        // Baholash
        Route::post('start-grading', [ExamController::class, 'startGrading'])->name('start-grading');
        Route::get('export', [ExamController::class, 'exportResults'])->name('export');

        // Submissionlar
        Route::resource('submissions', SubmissionController::class);
        Route::post('submissions/bulk-upload', [SubmissionController::class, 'bulkUpload'])->name('submissions.bulk-upload');
        Route::post('submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');
        Route::post('submissions/{submission}/regrade', [SubmissionController::class, 'regrade'])->name('submissions.regrade');
        Route::get('submissions/{submission}/status', [SubmissionController::class, 'checkStatus'])->name('submissions.status');
    });

    // Talabalar (faqat teacher uchun)
    Route::resource('students', StudentController::class);
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');

    // Baholar (faqat teacher uchun)
    Route::get('grades', [GradeController::class, 'index'])->name('grades.index');
    Route::get('grades/statistics', [GradeController::class, 'statistics'])->name('grades.statistics');
    Route::get('grades/{grade}', [GradeController::class, 'show'])->name('grades.show');
    Route::get('batches/{batch}/status', [GradeController::class, 'batchStatus'])->name('batches.status');
});

// Dashboard (redirects based on role)
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        }
        return redirect()->route('student.dashboard');
    }
    return redirect()->route('login');
})->name('dashboard');
