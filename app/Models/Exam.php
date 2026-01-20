<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subject',
        'description',
        'total_questions',
        'max_score',
        'status',
        'rubric',
        'answer_key',
    ];

    protected $casts = [
        'rubric' => 'array',
        'answer_key' => 'array',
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

    public function gradingBatches(): HasMany
    {
        return $this->hasMany(GradingBatch::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Helpers
    public function getCompletedSubmissionsCount(): int
    {
        return $this->submissions()->where('status', 'completed')->count();
    }

    public function getPendingSubmissionsCount(): int
    {
        return $this->submissions()->where('status', 'pending')->count();
    }

    public function getAverageScore(): ?float
    {
        return $this->grades()->avg('total_score');
    }

    public function getPassRate(): float
    {
        $total = $this->grades()->count();
        if ($total === 0) return 0;
        
        $passed = $this->grades()->where('percentage', '>=', 60)->count();
        return round(($passed / $total) * 100, 2);
    }
}
