<?php

namespace App\Livewire\Student;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\ExamAttempt;
use App\Models\Examination;
use App\Models\LearningMaterial;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Grades extends Component
{
    /**
     * Render kalkulasi performa akademik dan capaian hasil belajar siswa.
     */
    public function render(): View
    {
        $student = auth()->user()->student;

        if (! $student) {
            abort(403, 'Akses terbatas untuk akun siswa terdaftar.');
        }

        $classroomId = $student->classroom_id;

        // Ambil himpunan mata pelajaran yang berelasi dengan kelas siswa
        $subjectIds = collect()
            ->merge(LearningMaterial::where('classroom_id', $classroomId)->pluck('subject_id'))
            ->merge(Examination::where('classroom_id', $classroomId)->pluck('subject_id'))
            ->merge(Assignment::where('classroom_id', $classroomId)->pluck('subject_id'))
            ->unique()
            ->filter();

        // Jika belum ada materi spesifik kelas, tampilkan mata pelajaran aktif
        $subjects = $subjectIds->isNotEmpty()
            ? Subject::whereIn('id', $subjectIds)->orderBy('name')->get()
            : Subject::orderBy('name')->take(6)->get();

        $gradesData = $subjects->map(function ($subject) use ($student) {
            // Performa Asesmen Ujian
            $examAttempts = ExamAttempt::whereHas('examination', fn ($q) => $q->where('subject_id', $subject->id))
                ->where('student_id', $student->id)
                ->whereIn('status', ['completed', 'needs_grading'])
                ->get();

            $avgExamScore = $examAttempts->whereNotNull('score')->avg('score') ?? 0;
            $totalExams = $examAttempts->count();
            $passedExams = $examAttempts->where('is_passed', true)->count();

            // Performa Penugasan
            $submissions = AssignmentSubmission::whereHas('assignment', fn ($q) => $q->where('subject_id', $subject->id))
                ->where('student_id', $student->id)
                ->whereNotNull('score')
                ->get();

            $avgAssignmentScore = $submissions->avg('score') ?? 0;
            $totalAssignments = $submissions->count();

            // Rata-rata Kumulatif Mapel
            $scores = collect();
            if ($totalExams > 0 && $avgExamScore > 0) {
                $scores->push($avgExamScore);
            }
            if ($totalAssignments > 0 && $avgAssignmentScore > 0) {
                $scores->push($avgAssignmentScore);
            }

            $overall = $scores->isNotEmpty() ? round($scores->avg()) : 0;

            return (object) [
                'subject' => $subject,
                'avg_exam' => round($avgExamScore),
                'avg_assignment' => round($avgAssignmentScore),
                'total_exams' => $totalExams,
                'passed_exams' => $passedExams,
                'total_assignments' => $totalAssignments,
                'overall' => $overall,
            ];
        });

        // Rata-rata Nilai Keseluruhan & Statistik Kelulusan
        $validAverages = $gradesData->where('overall', '>', 0);
        $overallAvg = $validAverages->isNotEmpty() ? round($validAverages->avg('overall')) : 0;

        $totalExams = ExamAttempt::where('student_id', $student->id)
            ->whereIn('status', ['completed', 'needs_grading'])
            ->count();

        $totalPassed = ExamAttempt::where('student_id', $student->id)
            ->where('is_passed', true)
            ->count();

        return view('livewire.student.grades', [
            'gradesData' => $gradesData,
            'overallAvg' => $overallAvg,
            'totalExams' => $totalExams,
            'totalPassed' => $totalPassed,
        ])->layout('components.layouts.student', [
            'title' => 'Transkrip Nilai & Progres Belajar - PKBM Bina Insan Kamil',
        ]);
    }
}
