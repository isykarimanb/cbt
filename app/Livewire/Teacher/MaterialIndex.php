<?php

namespace App\Livewire\Teacher;

use App\Models\Classroom;
use App\Models\LearningMaterial;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class MaterialIndex extends Component
{
    use WithFileUploads, WithPagination;

    // Filter & Kontrol State
    public string $search = '';
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $editingId = null;
    public ?int $deletingId = null;

    // Data Form Materi
    public string $title = '';
    public string $description = '';
    public string $type = 'document';
    public string $subject_id = '';
    public string $classroom_id = '';
    public string $content = '';
    public string $file_url = '';
    public bool $is_published = false;
    public $file_upload;

    /**
     * Aturan validasi materi pembelajaran.
     */
    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:4|max:200',
            'type' => 'required|in:document,video,text,link,audio',
            'subject_id' => 'required|exists:subjects,id',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'description' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'file_url' => 'nullable|url',
            'is_published' => 'boolean',
            'file_upload' => 'nullable|file|max:51200|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,gif,mp4,mp3,wav,zip,rar',
        ];
    }

    /**
     * Pesan validasi kustom bahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'title.required' => 'Judul materi pembelajaran wajib diisi.',
            'title.min' => 'Judul materi minimal 4 karakter.',
            'type.required' => 'Tipe format materi wajib dipilih.',
            'subject_id.required' => 'Mata pelajaran wajib dipilih.',
            'file_url.url' => 'Tautan URL yang dimasukkan tidak valid.',
            'file_upload.max' => 'Ukuran berkas unggahan maksimal adalah 50MB.',
            'file_upload.mimes' => 'Format berkas unggahan tidak didukung oleh sistem.',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->reset(['title', 'description', 'type', 'subject_id', 'classroom_id', 'content', 'file_url', 'is_published', 'editingId', 'file_upload']);
        $this->type = 'document';
        $this->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $teacherId = auth()->user()->teacher?->id;
        $material = LearningMaterial::where('teacher_id', $teacherId)->findOrFail($id);

        $this->editingId = $id;
        $this->title = $material->title;
        $this->description = $material->description ?? '';
        $this->type = $material->type;
        $this->subject_id = (string) $material->subject_id;
        $this->classroom_id = (string) ($material->classroom_id ?? '');
        $this->content = $material->content ?? '';
        $this->file_url = $material->file_url ?? '';
        $this->is_published = (bool) $material->is_published;
        $this->file_upload = null;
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
            'classroom_id' => ! empty($this->classroom_id) ? (int) $this->classroom_id : null,
            'content' => ! empty($this->content) ? trim($this->content) : null,
            'file_url' => ! empty($this->file_url) ? trim($this->file_url) : null,
            'is_published' => $this->is_published,
            'teacher_id' => $teacherId,
        ];

        DB::transaction(function () use ($payload, $teacherId) {
            if ($this->file_upload) {
                $payload['file_path'] = $this->file_upload->store('materials', 'public');
            }

            if ($this->editingId) {
                $existing = LearningMaterial::where('teacher_id', $teacherId)->findOrFail($this->editingId);
                // Jika upload berkas baru, hapus berkas lama jika ada
                if ($this->file_upload && $existing->file_path && Storage::disk('public')->exists($existing->file_path)) {
                    Storage::disk('public')->delete($existing->file_path);
                }
                $existing->update($payload);
                session()->flash('success', 'Materi instruksional berhasil diperbarui.');
            } else {
                LearningMaterial::create($payload);
                session()->flash('success', 'Materi pembelajaran baru berhasil ditambahkan.');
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
            $material = LearningMaterial::where('teacher_id', $teacherId)->findOrFail($this->deletingId);
            if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
                Storage::disk('public')->delete($material->file_path);
            }
            $material->delete();
        });

        $this->showDeleteModal = false;
        $this->deletingId = null;
        session()->flash('success', 'Materi pembelajaran telah berhasil dihapus.');
    }

    public function render(): View
    {
        $teacherId = auth()->user()->teacher?->id;

        $materials = LearningMaterial::with(['subject', 'classroom'])
            ->withCount('views')
            ->where('teacher_id', $teacherId)
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(10);

        return view('livewire.teacher.material-index', [
            'materials' => $materials,
            'subjects' => Subject::orderBy('name')->get(),
            'classrooms' => Classroom::orderBy('name')->get(),
        ])->layout('components.layouts.teacher', [
            'title' => 'Materi Pembelajaran - PKBM Bina Insan Kamil',
        ]);
    }
}
