<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'exam_id',
        'student_id',
        'total_score',
        'percentage',
        'letter_grade',
        'question_scores',
        'ai_feedback',
        'overall_feedback',
        'strengths',
        'weaknesses',
        'recommendations',
        'grading_time_ms',
    ];

    protected $casts = [
        'question_scores' => 'array',
        'ai_feedback' => 'array',
        'strengths' => 'array',
        'weaknesses' => 'array',
        'total_score' => 'decimal:2',
        'percentage' => 'decimal:2',
    ];

    // Relationships
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    // Helpers
    public static function calculateLetterGrade(float $percentage): string
    {
        return match (true) {
            $percentage >= 90 => 'A',
            $percentage >= 80 => 'B',
            $percentage >= 70 => 'C',
            $percentage >= 60 => 'D',
            default => 'F',
        };
    }

    public function isPassing(): bool
    {
        return $this->percentage >= 60;
    }

    public function getGradeColor(): string
    {
        return match ($this->letter_grade) {
            'A' => 'success',
            'B' => 'info',
            'C' => 'warning',
            'D' => 'secondary',
            default => 'danger',
        };
    }

    /**
     * Accessor for detailed_scores (alias for question_scores)
     */
    public function getDetailedScoresAttribute()
    {
        return $this->question_scores;
    }

    /**
     * Get correct answers count from question_scores
     */
    public function getCorrectAnswersAttribute()
    {
        if (!$this->question_scores) {
            return 0;
        }

        return collect($this->question_scores)->where('is_correct', true)->count();
    }

    /**
     * Get total questions count from question_scores
     */
    public function getTotalQuestionsAttribute()
    {
        if (!$this->question_scores) {
            return 0;
        }

        return count($this->question_scores);
    }
}
