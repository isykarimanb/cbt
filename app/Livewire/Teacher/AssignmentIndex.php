<?php

namespace App\Livewire\Teacher;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class AssignmentIndex extends Component
{
    use WithPagination;

    // Filter & Kontrol Modal
    public string $search = '';
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $editingId = null;
    public ?int $deletingId = null;

    // Data Form Penugasan
    public string $title = '';
    public string $description = '';
    public string $instructions = '';
    public string $subject_id = '';
    public string $classroom_id = '';
    public int $max_score = 100;
    public string $due_date = '';
    public bool $allow_late_submission = false;
    public string $status = 'draft';

    /**
     * Aturan validasi penugasan terstruktur.
     */
    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:4|max:200',
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'max_score' => 'required|integer|min:10|max:100',
            'due_date' => 'required|date',
            'status' => 'required|in:draft,published,closed',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'allow_late_submission' => 'boolean',
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'title.required' => 'Judul penugasan wajib diisi.',
            'title.min' => 'Judul penugasan minimal 4 karakter.',
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'classroom_id.required' => 'Target rombel/kelas wajib ditentukan.',
            'max_score.required' => 'Nilai maksimal penugasan wajib diisi.',
            'max_score.min' => 'Nilai maksimal minimal adalah 10.',
            'max_score.max' => 'Nilai maksimal tidak boleh melebihi 100.',
            'due_date.required' => 'Batas waktu pengumpulan (deadline) wajib diisi.',
            'status.required' => 'Status publikasi tugas wajib dipilih.',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->reset(['title', 'description', 'instructions', 'subject_id', 'classroom_id', 'editingId']);
        $this->max_score = 100;
        $this->status = 'draft';
        $this->allow_late_submission = false;
        $this->due_date = now()->addDays(7)->setHour(23)->setMinute(59)->format('Y-m-d\TH:i');
        $this->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $teacherId = auth()->user()->teacher?->id;
        $assignment = Assignment::where('teacher_id', $teacherId)->findOrFail($id);

        $this->editingId = $id;
        $this->title = $assignment->title;
        $this->description = $assignment->description ?? '';
        $this->instructions = $assignment->instructions ?? '';
        $this->subject_id = (string) $assignment->subject_id;
        $this->classroom_id = (string) $assignment->classroom_id;
        $this->max_score = $assignment->max_score;
        $this->due_date = $assignment->due_date ? $assignment->due_date->format('Y-m-d\TH:i') : '';
        $this->allow_late_submission = (bool) $assignment->allow_late_submission;
        $this->status = $assignment->status;
        $this->resetValidation();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $teacherId = auth()->user()->teacher?->id;

        $payload = [
            'title' => trim($this->title),
            'description' => ! empty($this->description) ? trim($this->description) : null,
            'instructions' => ! empty($this->instructions) ? trim($this->instructions) : null,
            'subject_id' => (int) $this->subject_id,
            'classroom_id' => (int) $this->classroom_id,
            'teacher_id' => $teacherId,
            'max_score' => $this->max_score,
            'due_date' => $this->due_date,
            'allow_late_submission' => $this->allow_late_submission,
            'status' => $this->status,
        ];

        DB::transaction(function () use ($payload, $teacherId) {
            if ($this->editingId) {
                Assignment::where('teacher_id', $teacherId)
                    ->findOrFail($this->editingId)
                    ->update($payload);

                session()->flash('success', 'Rincian tugas berhasil diperbarui.');
            } else {
                Assignment::create($payload);
                session()->flash('success', 'Tugas baru berhasil diterbitkan untuk siswa.');
            }
        });

        $this->showForm = false;
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if (! $this->deletingId) {
            return;
        }

        $teacherId = auth()->user()->teacher?->id;

        DB::transaction(function () use ($teacherId) {
            Assignment::where('teacher_id', $teacherId)
                ->findOrFail($this->deletingId)
                ->delete();
        });

        $this->showDeleteModal = false;
        $this->deletingId = null;
        session()->flash('success', 'Tugas telah berhasil dihapus dari sistem.');
    }

    public function render(): View
    {
        $teacherId = auth()->user()->teacher?->id;

        $assignments = Assignment::with(['subject', 'classroom'])
            ->withCount('submissions')
            ->where('teacher_id', $teacherId)
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(10);

        return view('livewire.teacher.assignment-index', [
            'assignments' => $assignments,
            'subjects' => Subject::orderBy('name')->get(),
            'classrooms' => Classroom::orderBy('name')->get(),
        ])->layout('components.layouts.teacher', [
            'title' => 'Penugasan Pembelajaran - PKBM Bina Insan Kamil',
        ]);
    }
}
