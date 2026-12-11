<?php

namespace App\Livewire\Teacher;

use App\Models\Examination;
use App\Models\Student;
use Livewire\Component;

class ExamPrint extends Component
{
    public Examination $examination;
    public string $printType = 'kartu';

    public function mount(Examination $examination): void
    {
        $teacherId = auth()->user()->teacher?->id;
        if (!$teacherId || $examination->teacher_id !== $teacherId) {
            abort(403, 'Anda tidak memiliki hak akses untuk mencetak ujian ini.');
        }

        $this->examination = $examination;
    }

    public function render()
    {
        $students = Student::with('user')
            ->where('classroom_id', $this->examination->classroom_id)
            ->orderBy('nis')
            ->get();

        return view('livewire.teacher.exam-print', [
            'students' => $students,
            'exam' => $this->examination,
        ])->layout('components.layouts.teacher', ['title' => 'Cetak Naskah: ' . $this->examination->title]);
    }
}
