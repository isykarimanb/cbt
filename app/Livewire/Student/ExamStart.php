<?php

namespace App\Livewire\Student;

use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\Examination;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ExamStart extends Component
{
    public Examination $examination;
    public ?ExamAttempt $attempt = null;
    public int $currentIndex = 0;
    public array $answers = [];
    public bool $showConfirm = false;
    public bool $examStarted = false;

    public function mount(Examination $examination): void
    {
        $this->examination = $examination;
        $student = auth()->user()->student;

        if (!$student) {
            abort(403, 'Akses ditolak: Akun Anda tidak terdaftar sebagai profil siswa.');
        }

        // Classroom scope check
        if ($examination->classroom_id && $examination->classroom_id !== $student->classroom_id) {
            abort(403, 'Ujian ini tidak ditugaskan untuk kelas Anda.');
        }

        // Check ongoing attempt
        $this->attempt = ExamAttempt::where('examination_id', $examination->id)
            ->where('student_id', $student->id)
            ->where('status', 'in_progress')
            ->first();

        if ($this->attempt) {
            $this->examStarted = true;
            $this->loadAnswers();
            return;
        }

        // Check if finished and retry not allowed
        if (!$examination->allow_retry) {
            $hasFinished = ExamAttempt::where('examination_id', $examination->id)
                ->where('student_id', $student->id)
                ->whereIn('status', ['completed', 'needs_grading'])
                ->exists();

            if ($hasFinished) {
                session()->flash('error', 'Anda sudah pernah menyelesaikan ujian ini.');
                $this->redirect(route('student.exams'), navigate: true);
                return;
            }
        }

        // Check schedule if not started yet
        if (!$examination->isActive()) {
            session()->flash('error', 'Ujian belum dimulai atau jadwal pengerjaan telah berakhir.');
            $this->redirect(route('student.exams'), navigate: true);
        }
    }

    public function startExam(): void
    {
        $student = auth()->user()->student;
        if (!$student) {
            abort(403);
        }

        if (!$this->examination->isActive() && !$this->attempt) {
            session()->flash('error', 'Waktu ujian telah berakhir.');
            $this->redirect(route('student.exams'), navigate: true);
            return;
        }

        DB::transaction(function () use ($student) {
            $attemptNumber = ExamAttempt::where('examination_id', $this->examination->id)
                ->where('student_id', $student->id)
                ->count() + 1;

            $this->attempt = ExamAttempt::create([
                'examination_id' => $this->examination->id,
                'student_id' => $student->id,
                'started_at' => now(),
                'attempt_number' => $attemptNumber,
                'status' => 'in_progress',
                'violations' => 0,
            ]);
        });

        $this->examStarted = true;
        $this->loadAnswers();
    }

    public function loadAnswers(): void
    {
        if (!$this->attempt) {
            return;
        }

        $existingAnswers = ExamAnswer::where('exam_attempt_id', $this->attempt->id)
            ->pluck('answer_text', 'question_id')
            ->toArray();

        $this->answers = $existingAnswers;
    }

    public function saveAnswer(int $questionId, string $answer): void
    {
        if (!$this->attempt || $this->attempt->isFinished()) {
            return;
        }

        $this->answers[$questionId] = $answer;

        ExamAnswer::updateOrCreate(
            ['exam_attempt_id' => $this->attempt->id, 'question_id' => $questionId],
            ['answer_text' => $answer, 'answered_at' => now()]
        );
    }

    public function goTo(int $index): void
    {
        $this->currentIndex = $index;
    }

    public function next(): void
    {
        $questions = $this->examination->questions;
        if ($this->currentIndex < $questions->count() - 1) {
            $this->currentIndex++;
        }
    }

    public function prev(): void
    {
        if ($this->currentIndex > 0) {
            $this->currentIndex--;
        }
    }

    public function confirmFinish(): void
    {
        $this->showConfirm = true;
    }

    public function logViolation(): void
    {
        if ($this->attempt && !$this->attempt->isFinished()) {
            $this->attempt->increment('violations');
        }
    }

    public function autoFinish(): void
    {
        $this->finishExam();
    }

    public function finishExam(): void
    {
        if (!$this->attempt || $this->attempt->isFinished()) {
            $this->redirect(route('student.exams'), navigate: true);
            return;
        }

        DB::transaction(function () {
            $questions = $this->examination->questions;
            $totalPoints = 0;
            $earnedPoints = 0;
            $hasEssay = false;

            foreach ($questions as $q) {
                $totalPoints += ($q->points ?: 1);
                $answer = $this->answers[$q->id] ?? null;

                if ($q->question_type === 'essay') {
                    $hasEssay = true;
                    // Essay awaits teacher grading
                } elseif ($answer && $q->question_type === 'multiple_choice') {
                    $isCorrect = strtoupper(trim($answer)) === strtoupper(trim($q->correct_answer ?? ''));
                    $pointsEarned = $isCorrect ? ($q->points ?: 1) : 0;

                    ExamAnswer::updateOrCreate(
                        ['exam_attempt_id' => $this->attempt->id, 'question_id' => $q->id],
                        [
                            'answer_text' => $answer,
                            'is_correct' => $isCorrect,
                            'points_earned' => $pointsEarned,
                            'answered_at' => now(),
                        ]
                    );

                    if ($isCorrect) {
                        $earnedPoints += $pointsEarned;
                    }
                }
            }

            $score = $totalPoints > 0 ? (int) round(($earnedPoints / $totalPoints) * 100) : 0;
            $status = $hasEssay ? 'needs_grading' : 'completed';

            $this->attempt->update([
                'finished_at' => now(),
                'score' => $score,
                'is_passed' => $score >= $this->examination->passing_score,
                'status' => $status,
            ]);
        });

        $message = $this->attempt->status === 'needs_grading'
            ? 'Ujian selesai dikerjakan! Nilai akhir akan dihitung setelah soal essay dinilai oleh tutor.'
            : "Ujian selesai dikerjakan! Perolehan nilai akhir Anda: {$this->attempt->score}";

        session()->flash('success', $message);
        $this->redirect(route('student.exams'), navigate: true);
    }

    public function render()
    {
        $questions = $this->examination->questions()->orderBy('id')->get();
        $currentQuestion = $questions[$this->currentIndex] ?? null;
        $answeredCount = count(array_filter($this->answers));

        $remainingSeconds = 0;
        if ($this->attempt && $this->attempt->started_at) {
            $deadline = $this->attempt->started_at->addMinutes($this->examination->duration_minutes);
            $remainingSeconds = max(0, (int) now()->diffInSeconds($deadline, false));
        }

        return view('livewire.student.exam-start', compact('questions', 'currentQuestion', 'answeredCount', 'remainingSeconds'))
            ->layout('components.layouts.student-exam', ['title' => $this->examination->title]);
    }
}
