<?php

namespace App\Livewire\Teacher;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Classroom;
use App\Models\Examination;
use App\Models\LearningMaterial;
use App\Models\Student;
use Livewire\Component;

class Dashboard extends Component
{
  public function render()
  {
    $teacher = auth()->user()->teacher;
    $teacherId = $teacher?->id;

    $taughtClasses = $teacher ? $teacher->classrooms()->count() : 0;
    if ($taughtClasses === 0) {
      $taughtClasses = Classroom::count();
    }

    $totalStudents = Student::count();
    $pendingGrading = $teacherId
      ? AssignmentSubmission::whereHas('assignment', fn($q) => $q->where('teacher_id', $teacherId))->whereNull('graded_at')->count()
      : 0;

    $activeExams = $teacherId
      ? Examination::where('teacher_id', $teacherId)->where('status', 'published')->count()
      : 0;

    $upcomingExams = $teacherId
      ? Examination::where('teacher_id', $teacherId)->latest('start_at')->take(5)->get()
      : collect();

    $recentAssignments = $teacherId
      ? Assignment::where('teacher_id', $teacherId)->withCount('submissions')->latest()->take(5)->get()
      : collect();

    $recentSubmissions = $teacherId
      ? AssignmentSubmission::whereHas('assignment', fn($q) => $q->where('teacher_id', $teacherId))
          ->with(['student.user', 'assignment'])
          ->latest('submitted_at')
          ->take(5)
          ->get()
      : collect();

    $todayAttendance = $teacherId
      ? \App\Models\TeacherAttendance::where('teacher_id', $teacherId)->whereDate('date', now()->toDateString())->first()
      : null;

    return view('livewire.teacher.dashboard', [
      'taughtClasses' => $taughtClasses,
      'totalStudents' => $totalStudents,
      'pendingGrading' => $pendingGrading,
      'activeExams' => $activeExams,
      'upcomingExams' => $upcomingExams,
      'recentAssignments' => $recentAssignments,
      'recentSubmissions' => $recentSubmissions,
      'todayAttendance' => $todayAttendance,
    ])->layout('components.layouts.teacher', ['title' => 'Dasbor Tutor - PKBM Bina Insan Kamil']);
  }
}
