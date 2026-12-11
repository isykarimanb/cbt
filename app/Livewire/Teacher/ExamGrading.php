<?php

namespace App\Livewire\Teacher;

use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\Examination;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ExamGrading extends Component
{
    public Examination $examination;
    public ExamAttempt $attempt;
    public array $grades = [];

    public function mount(Examination $examination, ExamAttempt $attempt): void
    {
        $teacherId = auth()->user()->teacher?->id;
        if (!$teacherId || $examination->teacher_id !== $teacherId) {
            abort(403, 'Akses ditolak: Anda bukan tutor pengampu ujian ini.');
        }

        if ($attempt->examination_id !== $examination->id) {
            abort(404, 'Data pengerjaan tidak sesuai dengan ujian yang dipilih.');
        }

        $this->examination = $examination;
        $this->attempt = $attempt;

        // Load existing grades for essay answers
        $essayAnswers = ExamAnswer::where('exam_attempt_id', $attempt->id)
            ->whereHas('question', fn($q) => $q->where('question_type', 'essay'))
            ->get();

        foreach ($essayAnswers as $answer) {
            $this->grades[$answer->question_id] = [
                'points' => $answer->points_earned ?? 0,
                'feedback' => $answer->feedback ?? '',
            ];
        }
    }

    public function saveGrades(): void
    {
        $teacherId = auth()->user()->teacher?->id;
        if (!$teacherId || $this->examination->teacher_id !== $teacherId) {
            abort(403);
        }

        DB::transaction(function () {
            $essayQuestions = $this->examination->questions()
                ->where('question_type', 'essay')
                ->get();

            foreach ($essayQuestions as $question) {
                $grade = $this->grades[$question->id] ?? null;
                if (!$grade) continue;

                $maxPoints = $question->points ?: 1;
                $points = max(0, min($maxPoints, (int)($grade['points'] ?? 0)));

                ExamAnswer::updateOrCreate(
                    ['exam_attempt_id' => $this->attempt->id, 'question_id' => $question->id],
                    [
                        'points_earned' => $points,
                        'feedback' => $grade['feedback'] ?? null,
                        'is_correct' => $points > 0,
                    ]
                );
            }

            // Recalculate total score
            $totalPoints = $this->examination->questions()->sum('points') ?: 1;
            $earnedPoints = ExamAnswer::where('exam_attempt_id', $this->attempt->id)
                ->sum('points_earned') ?: 0;

            $score = (int) round(($earnedPoints / $totalPoints) * 100);

            $this->attempt->update([
                'score' => $score,
                'is_passed' => $score >= $this->examination->passing_score,
                'status' => 'completed',
            ]);
        });

        session()->flash('success', "Penilaian essay berhasil disimpan. Nilai akhir siswa: {$this->attempt->score}");
        $this->redirect(route('teacher.exams.monitor', $this->examination), navigate: true);
    }

    public function render()
    {
        $essayQuestions = $this->examination->questions()
            ->where('question_type', 'essay')
            ->get();

        $essayAnswers = ExamAnswer::where('exam_attempt_id', $this->attempt->id)
            ->whereIn('question_id', $essayQuestions->pluck('id'))
            ->get()
            ->keyBy('question_id');

        // Multiple choice score
        $pgQuestions = $this->examination->questions()->where('question_type', 'multiple_choice')->get();
        $pgEarned = ExamAnswer::where('exam_attempt_id', $this->attempt->id)
            ->whereIn('question_id', $pgQuestions->pluck('id'))
            ->sum('points_earned');
        $pgTotal = $pgQuestions->sum('points');

        return view('livewire.teacher.exam-grading', [
            'essayQuestions' => $essayQuestions,
            'essayAnswers' => $essayAnswers,
            'student' => $this->attempt->student,
            'pgEarned' => $pgEarned,
            'pgTotal' => $pgTotal,
        ])->layout('components.layouts.teacher', ['title' => 'Nilai Essay: ' . $this->examination->title]);
    }
}
