<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    protected $fillable = [
        'examination_id',
        'student_id',
        'started_at',
        'finished_at',
        'score',
        'is_passed',
        'is_force_finished',
        'attempt_number',
        'status',
        'violations',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'is_passed' => 'boolean',
            'is_force_finished' => 'boolean',
            'violations' => 'integer',
        ];
    }

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }

    public function isFinished(): bool
    {
        return in_array($this->status, ['completed', 'needs_grading']);
    }

    public function needsGrading(): bool
    {
        return $this->status === 'needs_grading';
    }

    public function recalculateScore(): int
    {
        $exam = $this->examination;
        if (!$exam) {
            return 0;
        }

        $totalPoints = $exam->questions()->sum('points') ?: 1;
        $earnedPoints = $this->answers()->sum('points_earned') ?: 0;
        $score = (int) round(($earnedPoints / $totalPoints) * 100);

        $hasUnscoredEssay = $exam->questions()
            ->where('question_type', 'essay')
            ->whereDoesntHave('answers', function ($q) {
                $q->where('exam_attempt_id', $this->id)
                  ->whereNotNull('points_earned');
            })->exists();

        $status = $hasUnscoredEssay ? 'needs_grading' : 'completed';

        $this->update([
            'score' => $score,
            'is_passed' => $score >= $exam->passing_score,
            'status' => $status,
        ]);

        return $score;
    }
}
