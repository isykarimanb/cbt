<?php

namespace App\Livewire\Teacher;

use App\Models\ExamAttempt;
use App\Models\Examination;
use App\Models\Student;
use Livewire\Component;

class ExamMonitor extends Component
{
    public Examination $examination;

    public function mount(Examination $examination): void
    {
        $teacherId = auth()->user()->teacher?->id;
        if (!$teacherId || $examination->teacher_id !== $teacherId) {
            abort(403, 'Anda tidak memiliki hak akses untuk memantau ujian ini.');
        }

        $this->examination = $examination;
    }

    public function render()
    {
        $classroomId = $this->examination->classroom_id;
        $totalQuestions = $this->examination->questions()->count();

        // All students in the classroom
        $students = Student::with('user')
            ->where('classroom_id', $classroomId)
            ->get();

        // All attempts for this exam
        $attempts = ExamAttempt::with('answers')
            ->where('examination_id', $this->examination->id)
            ->get()
            ->keyBy('student_id');

        $monitorData = $students->map(function ($student) use ($attempts, $totalQuestions) {
            $attempt = $attempts->get($student->id);
            $answeredCount = $attempt ? $attempt->answers->count() : 0;

            return (object)[
                'student' => $student,
                'attempt' => $attempt,
                'status' => $attempt ? $attempt->status : 'belum_mulai',
                'answered' => $answeredCount,
                'total' => $totalQuestions,
                'progress' => $totalQuestions > 0 ? round(($answeredCount / $totalQuestions) * 100) : 0,
                'score' => $attempt ? $attempt->score : null,
                'is_passed' => $attempt ? $attempt->is_passed : false,
                'started_at' => $attempt?->started_at,
                'finished_at' => $attempt?->finished_at,
                'violations' => $attempt ? $attempt->violations : 0,
            ];
        });

        // Summary stats
        $stats = (object)[
            'total' => $students->count(),
            'not_started' => $monitorData->where('status', 'belum_mulai')->count(),
            'in_progress' => $monitorData->where('status', 'in_progress')->count(),
            'completed' => $monitorData->where('status', 'completed')->count(),
            'needs_grading' => $monitorData->where('status', 'needs_grading')->count(),
            'avg_score' => $attempts->whereNotNull('score')->avg('score') ?? 0,
            'passed' => $attempts->where('is_passed', true)->count(),
        ];

        return view('livewire.teacher.exam-monitor', compact('monitorData', 'stats'))
            ->layout('components.layouts.teacher', ['title' => 'Monitor Ujian: ' . $this->examination->title]);
    }
}
