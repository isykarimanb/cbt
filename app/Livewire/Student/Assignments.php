<?php

namespace App\Livewire\Student;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Assignments extends Component
{
    use WithFileUploads, WithPagination;

    // Kontrol Modal & Status Submisi
    public bool $showSubmit = false;
    public ?int $submittingId = null;
    public string $notes = '';
    public $submission_file;

    /**
     * Aturan validasi pengumpulan tugas siswa.
     */
    protected function rules(): array
    {
        return [
            'submission_file' => 'required|file|max:51200|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,zip,rar',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Pesan validasi kustom bahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'submission_file.required' => 'Wajib melampirkan berkas jawaban tugas.',
            'submission_file.file' => 'Berkas yang diunggah tidak valid.',
            'submission_file.max' => 'Ukuran berkas jawaban maksimal adalah 50MB.',
            'submission_file.mimes' => 'Format berkas tidak diizinkan. Gunakan PDF, Office Doc, gambar, atau ZIP.',
            'notes.max' => 'Catatan pengantar maksimal 1000 karakter.',
        ];
    }

    public function openSubmit(int $assignmentId): void
    {
        $student = auth()->user()->student;
        if (! $student) {
            session()->flash('error', 'Profil siswa Anda tidak ditemukan.');
            return;
        }

        $assignment = Assignment::where('classroom_id', $student->classroom_id)->findOrFail($assignmentId);

        // Validasi batas waktu jika tidak mengizinkan pengumpulan terlambat
        if (now()->greaterThan($assignment->due_date) && ! $assignment->allow_late_submission) {
            session()->flash('error', 'Batas waktu pengumpulan tugas ini telah berakhir.');
            return;
        }

        $this->submittingId = $assignmentId;
        $this->notes = '';
        $this->submission_file = null;
        $this->resetValidation();
        $this->showSubmit = true;
    }

    public function submit(): void
    {
        $this->validate();

        $student = auth()->user()->student;
        if (! $student || ! $this->submittingId) {
            return;
        }

        $assignment = Assignment::where('classroom_id', $student->classroom_id)->findOrFail($this->submittingId);

        if (now()->greaterThan($assignment->due_date) && ! $assignment->allow_late_submission) {
            session()->flash('error', 'Waktu pengumpulan tugas telah ditutup.');
            $this->showSubmit = false;
            return;
        }

        DB::transaction(function () use ($student, $assignment) {
            $existing = AssignmentSubmission::where('assignment_id', $assignment->id)
                ->where('student_id', $student->id)
                ->first();

            $newPath = $this->submission_file->store('submissions', 'public');

            if ($existing) {
                if ($existing->file_path && Storage::disk('public')->exists($existing->file_path)) {
                    Storage::disk('public')->delete($existing->file_path);
                }

                $existing->update([
                    'file_path' => $newPath,
                    'notes' => ! empty($this->notes) ? trim($this->notes) : null,
                    'status' => 'submitted',
                    'submitted_at' => now(),
                ]);
            } else {
                AssignmentSubmission::create([
                    'assignment_id' => $assignment->id,
                    'student_id' => $student->id,
                    'file_path' => $newPath,
                    'notes' => ! empty($this->notes) ? trim($this->notes) : null,
                    'status' => 'submitted',
                    'submitted_at' => now(),
                ]);
            }
        });

        $this->showSubmit = false;
        session()->flash('success', 'Jawaban tugas Anda berhasil dikirimkan ke tutor pengampu.');
    }

    public function render(): View
    {
        $student = auth()->user()->student;
        $classroomId = $student?->classroom_id;
        $studentId = $student?->id;

        $assignments = Assignment::with(['subject', 'teacher.user'])
            ->where('classroom_id', $classroomId)
            ->where('status', 'published')
            ->latest()
            ->paginate(10);

        $submittedIds = $studentId
            ? AssignmentSubmission::where('student_id', $studentId)->pluck('assignment_id')->toArray()
            : [];

        $submissionsMap = $studentId
            ? AssignmentSubmission::where('student_id', $studentId)->get()->keyBy('assignment_id')
            : collect();

        return view('livewire.student.assignments', [
            'assignments' => $assignments,
            'submittedIds' => $submittedIds,
            'submissionsMap' => $submissionsMap,
        ])->layout('components.layouts.student', [
            'title' => 'Daftar Tugas Belajar - PKBM Bina Insan Kamil',
        ]);
    }
}
