<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'full_name',
        'group',
        'faculty',
        'course',
        'email',
        'phone',
    ];

    // Relationships
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    // Helpers
    public function getAverageScore(): ?float
    {
        return $this->grades()->avg('total_score');
    }

    public function getTotalExams(): int
    {
        return $this->grades()->count();
    }

    public function getLatestGrade(): ?Grade
    {
        return $this->grades()->latest()->first();
    }

    public function getGradeForExam(int $examId): ?Grade
    {
        return $this->grades()->where('exam_id', $examId)->first();
    }
}
