<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class GradingBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'exam_id',
        'total_submissions',
        'processed_count',
        'success_count',
        'failed_count',
        'status',
        'started_at',
        'completed_at',
        'total_time_seconds',
        'statistics',
    ];

    protected $casts = [
        'statistics' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($batch) {
            $batch->batch_id = $batch->batch_id ?? Str::uuid();
        });
    }

    // Relationships
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    // Helpers
    public function getProgressPercentage(): int
    {
        if ($this->total_submissions === 0) return 0;
        return (int) (($this->processed_count / $this->total_submissions) * 100);
    }

    public function incrementProcessed(): void
    {
        $this->increment('processed_count');
    }

    public function incrementSuccess(): void
    {
        $this->increment('success_count');
    }

    public function incrementFailed(): void
    {
        $this->increment('failed_count');
    }

    public function markAsProcessing(): void
    {
        $this->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);
    }

    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'total_time_seconds' => $this->started_at 
                ? now()->diffInSeconds($this->started_at) 
                : null,
        ]);
    }

    public function markAsFailed(): void
    {
        $this->update([
            'status' => 'failed',
            'completed_at' => now(),
        ]);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isProcessing(): bool
    {
        return $this->status === 'processing';
    }
}
