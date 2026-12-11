<?php

namespace App\Livewire\Teacher;

use App\Models\Examination;
use App\Models\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class QuestionIndex extends Component
{
    use WithPagination;

    // Filter & Kontrol State
    public string $search = '';
    public string $filterExam = '';
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $editingId = null;
    public ?int $deletingId = null;

    // Data Form Soal
    public string $examination_id = '';
    public string $question_text = '';
    public string $question_type = 'multiple_choice';
    public array $options = ['', '', '', '', ''];
    public string $correct_answer = '';
    public string $explanation = '';
    public int $points = 20;
    public string $difficulty = 'medium';

    /**
     * Aturan validasi butir soal asesmen.
     */
    protected function rules(): array
    {
        return [
            'examination_id' => 'required|exists:examinations,id',
            'question_text' => 'required|string|min:5',
            'question_type' => 'required|in:multiple_choice,short_answer,essay',
            'correct_answer' => 'nullable|string',
            'explanation' => 'nullable|string',
            'points' => 'required|integer|min:1|max:100',
            'difficulty' => 'required|in:easy,medium,hard',
        ];
    }

    /**
     * Pesan validasi kustom bahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'examination_id.required' => 'Pilihan paket ujian wajib ditentukan.',
            'question_text.required' => 'Naskah teks soal tidak boleh kosong.',
            'question_text.min' => 'Naskah teks soal minimal terdiri dari 5 karakter.',
            'question_type.required' => 'Tipe butir soal wajib ditentukan.',
            'points.required' => 'Bobot poin soal wajib diisi.',
            'points.min' => 'Bobot poin minimal adalah 1.',
            'difficulty.required' => 'Tingkat kesulitan soal wajib ditentukan.',
        ];
    }

    public function mount(): void
    {
        if (request()->has('exam_id')) {
            $this->filterExam = (string) request()->get('exam_id');
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterExam(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->reset(['question_text', 'correct_answer', 'explanation', 'editingId']);
        $this->examination_id = $this->filterExam;
        $this->question_type = 'multiple_choice';
        $this->options = ['', '', '', '', ''];
        $this->points = 20;
        $this->difficulty = 'medium';
        $this->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $teacherId = auth()->user()->teacher?->id;
        $question = Question::whereHas('examination', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->findOrFail($id);

        $this->editingId = $id;
        $this->examination_id = (string) $question->examination_id;
        $this->question_text = $question->question_text;
        $this->question_type = $question->question_type;
        $this->options = ! empty($question->options) ? array_pad($question->options, 5, '') : ['', '', '', '', ''];
        $this->correct_answer = $question->correct_answer ?? '';
        $this->explanation = $question->explanation ?? '';
        $this->points = $question->points;
        $this->difficulty = $question->difficulty;
        $this->resetValidation();
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $teacherId = auth()->user()->teacher?->id;

        // Otorisasi: Pastikan ujian target dimiliki oleh pengampu yang sedang login
        $exam = Examination::where('id', $this->examination_id)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $cleanOptions = null;
        if ($this->question_type === 'multiple_choice') {
            $filtered = array_values(array_filter(array_map('trim', $this->options)));
            $cleanOptions = ! empty($filtered) ? $filtered : null;
        }

        $payload = [
            'examination_id' => $exam->id,
            'question_text' => trim($this->question_text),
            'question_type' => $this->question_type,
            'options' => $cleanOptions,
            'correct_answer' => ! empty($this->correct_answer) ? trim($this->correct_answer) : null,
            'explanation' => ! empty($this->explanation) ? trim($this->explanation) : null,
            'points' => $this->points,
            'difficulty' => $this->difficulty,
        ];

        DB::transaction(function () use ($payload, $teacherId) {
            if ($this->editingId) {
                $question = Question::whereHas('examination', function ($query) use ($teacherId) {
                    $query->where('teacher_id', $teacherId);
                })->findOrFail($this->editingId);

                $question->update($payload);
                session()->flash('success', 'Butir soal berhasil diperbarui.');
            } else {
                Question::create($payload);
                session()->flash('success', 'Butir soal baru berhasil ditambahkan ke bank soal.');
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
            Question::whereHas('examination', function ($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })->findOrFail($this->deletingId)->delete();
        });

        $this->showDeleteModal = false;
        $this->deletingId = null;
        session()->flash('success', 'Butir soal telah berhasil dihapus dari bank soal.');
    }

    public function render(): View
    {
        $teacherId = auth()->user()->teacher?->id;

        $questions = Question::with('examination')
            ->whereHas('examination', fn ($q) => $q->where('teacher_id', $teacherId))
            ->when($this->search, fn ($q) => $q->where('question_text', 'like', "%{$this->search}%"))
            ->when($this->filterExam, fn ($q) => $q->where('examination_id', $this->filterExam))
            ->latest()
            ->paginate(10);

        $exams = Examination::where('teacher_id', $teacherId)->orderBy('title')->get();

        return view('livewire.teacher.question-index', [
            'questions' => $questions,
            'exams' => $exams,
        ])->layout('components.layouts.teacher', [
            'title' => 'Bank Soal & Asesmen - PKBM Bina Insan Kamil',
        ]);
    }
}
