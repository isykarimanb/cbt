<?php

namespace App\Livewire\Teacher;

use App\Models\Classroom;
use App\Models\Examination;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ExamIndex extends Component
{
    use WithPagination;

    // Filter & Kontrol State
    public string $search = '';
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $editingId = null;
    public ?int $deletingId = null;

    // Data Form Asesmen / Ujian
    public string $title = '';
    public string $description = '';
    public string $type = 'quiz';
    public string $subject_id = '';
    public string $classroom_id = '';
    public int $duration_minutes = 60;
    public int $passing_score = 75;
    public string $start_at = '';
    public string $end_at = '';
    public bool $shuffle_questions = false;
    public bool $shuffle_options = false;
    public bool $show_result = false;
    public bool $allow_retry = false;
    public string $status = 'draft';

    /**
     * Aturan validasi paket ujian CBT.
     */
    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:4|max:200',
            'type' => 'required|in:quiz,uts,uas,praktik,tryout',
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'duration_minutes' => 'required|integer|min:5|max:300',
            'passing_score' => 'required|integer|min:0|max:100',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'status' => 'required|in:draft,published,closed',
        ];
    }

    /**
     * Pesan validasi kustom bahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'title.required' => 'Judul asesmen ujian wajib diisi.',
            'title.min' => 'Judul asesmen minimal 4 karakter.',
            'type.required' => 'Tipe format ujian wajib ditentukan.',
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'classroom_id.required' => 'Target kelas wajib dipilih.',
            'duration_minutes.required' => 'Durasi waktu pengerjaan wajib ditentukan.',
            'duration_minutes.min' => 'Durasi waktu pengerjaan minimal 5 menit.',
            'duration_minutes.max' => 'Durasi pengerjaan tidak boleh lebih dari 300 menit (5 jam).',
            'passing_score.required' => 'Nilai standar kelulusan (KKM) wajib diisi.',
            'start_at.required' => 'Waktu dimulainya akses ujian wajib diatur.',
            'end_at.required' => 'Batas akhir akses ujian wajib diatur.',
            'end_at.after' => 'Batas waktu akhir harus setelah waktu mulai ujian.',
            'status.required' => 'Status rilis ujian wajib ditentukan.',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->reset(['title', 'description', 'subject_id', 'classroom_id', 'editingId']);
        $this->type = 'quiz';
        $this->duration_minutes = 60;
        $this->passing_score = 75;
        $this->shuffle_questions = false;
        $this->shuffle_options = false;
        $this->show_result = false;
        $this->allow_retry = false;
        $this->status = 'draft';
        $this->start_at = now()->addHour()->format('Y-m-d\TH:i');
        $this->end_at = now()->addDays(2)->format('Y-m-d\TH:i');
        $this->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $teacherId = auth()->user()->teacher?->id;
        $exam = Examination::where('teacher_id', $teacherId)->findOrFail($id);

        $this->editingId = $id;
        $this->title = $exam->title;
        $this->description = $exam->description ?? '';
        $this->type = $exam->type;
        $this->subject_id = (string) $exam->subject_id;
        $this->classroom_id = (string) $exam->classroom_id;
        $this->duration_minutes = $exam->duration_minutes;
        $this->passing_score = $exam->passing_score;
        $this->start_at = $exam->start_at ? $exam->start_at->format('Y-m-d\TH:i') : '';
        $this->end_at = $exam->end_at ? $exam->end_at->format('Y-m-d\TH:i') : '';
        $this->shuffle_questions = (bool) $exam->shuffle_questions;
        $this->shuffle_options = (bool) $exam->shuffle_options;
        $this->show_result = (bool) $exam->show_result;
        $this->allow_retry = (bool) $exam->allow_retry;
        $this->status = $exam->status;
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
            'type' => $this->type,
            'subject_id' => (int) $this->subject_id,
            'classroom_id' => (int) $this->classroom_id,
            'teacher_id' => $teacherId,
            'duration_minutes' => $this->duration_minutes,
            'passing_score' => $this->passing_score,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
            'shuffle_questions' => $this->shuffle_questions,
            'shuffle_options' => $this->shuffle_options,
            'show_result' => $this->show_result,
            'allow_retry' => $this->allow_retry,
            'status' => $this->status,
        ];

        DB::transaction(function () use ($payload, $teacherId) {
            if ($this->editingId) {
                Examination::where('teacher_id', $teacherId)
                    ->findOrFail($this->editingId)
                    ->update($payload);

                session()->flash('success', 'Paket ujian ' . $payload['title'] . ' berhasil diperbarui.');
            } else {
                Examination::create($payload);
                session()->flash('success', 'Paket asesmen ujian baru berhasil dibuat.');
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
            Examination::where('teacher_id', $teacherId)
                ->findOrFail($this->deletingId)
                ->delete();
        });

        $this->showDeleteModal = false;
        $this->deletingId = null;
        session()->flash('success', 'Paket ujian telah berhasil dihapus.');
    }

    public function render(): View
    {
        $teacherId = auth()->user()->teacher?->id;

        $exams = Examination::with(['subject', 'classroom'])
            ->withCount(['questions', 'attempts'])
            ->where('teacher_id', $teacherId)
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(10);

        return view('livewire.teacher.exam-index', [
            'exams' => $exams,
            'subjects' => Subject::orderBy('name')->get(),
            'classrooms' => Classroom::orderBy('name')->get(),
        ])->layout('components.layouts.teacher', [
            'title' => 'Asesmen CBT - PKBM Bina Insan Kamil',
        ]);
    }
}
