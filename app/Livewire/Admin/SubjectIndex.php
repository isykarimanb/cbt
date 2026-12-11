<?php

namespace App\Livewire\Admin;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class SubjectIndex extends Component
{
    use WithPagination;

    // Filter & Kontrol State
    public string $search = '';
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $editingId = null;
    public ?int $deletingId = null;

    // Data Form Mata Pelajaran
    public string $name = '';
    public string $code = '';
    public string $description = '';
    public string $teacher_id = '';
    public int $credits = 3;

    /**
     * Aturan validasi masukan mata pelajaran.
     */
    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:150',
            'code' => $this->editingId
                ? "required|string|min:2|max:15|unique:subjects,code,{$this->editingId}"
                : 'required|string|min:2|max:15|unique:subjects,code',
            'description' => 'nullable|string|max:500',
            'teacher_id' => 'nullable|exists:teachers,id',
            'credits' => 'required|integer|between:1,8',
        ];
    }

    /**
     * Pesan validasi kustom berbahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'Nama mata pelajaran wajib diisi.',
            'name.min' => 'Nama mata pelajaran minimal 3 karakter.',
            'code.required' => 'Kode mata pelajaran unik wajib diisi.',
            'code.unique' => 'Kode mata pelajaran sudah digunakan pada kurikulum lain.',
            'credits.required' => 'Bobot SKS / Jam pelajaran wajib ditentukan.',
            'credits.between' => 'Bobot sks harus bernilai antara 1 sampai 8 jam.',
            'teacher_id.exists' => 'Pengampu terpilih tidak valid di sistem.',
        ];
    }

    /**
     * Reset pagination jika kata kunci pencarian berubah.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Siapkan form modal penambahan mapel.
     */
    public function create(): void
    {
        $this->reset(['name', 'code', 'description', 'teacher_id', 'editingId']);
        $this->credits = 3;
        $this->resetValidation();
        $this->showForm = true;
    }

    /**
     * Buka modal edit mapel yang dipilih.
     */
    public function edit(int $id): void
    {
        $subject = Subject::findOrFail($id);
        $this->editingId = $id;
        $this->name = $subject->name;
        $this->code = $subject->code;
        $this->description = $subject->description ?? '';
        $this->teacher_id = (string) ($subject->teacher_id ?? '');
        $this->credits = $subject->credits;
        $this->resetValidation();
        $this->showForm = true;
    }

    /**
     * Simpan data mata pelajaran.
     */
    public function save(): void
    {
        $this->validate();

        $payload = [
            'name' => trim($this->name),
            'code' => strtoupper(trim($this->code)),
            'description' => ! empty($this->description) ? trim($this->description) : null,
            'teacher_id' => ! empty($this->teacher_id) ? (int) $this->teacher_id : null,
            'credits' => $this->credits,
        ];

        DB::transaction(function () use ($payload) {
            if ($this->editingId) {
                Subject::findOrFail($this->editingId)->update($payload);
                session()->flash('success', 'Mata pelajaran ' . $payload['name'] . ' berhasil diperbarui.');
            } else {
                Subject::create($payload);
                session()->flash('success', 'Mata pelajaran ' . $payload['name'] . ' berhasil didaftarkan.');
            }
        });

        $this->showForm = false;
    }

    /**
     * Tampilkan konfirmasi penghapusan.
     */
    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    /**
     * Eksekusi hapus data mapel.
     */
    public function delete(): void
    {
        if (! $this->deletingId) {
            return;
        }

        DB::transaction(function () {
            Subject::findOrFail($this->deletingId)->delete();
        });

        $this->showDeleteModal = false;
        $this->deletingId = null;
        session()->flash('success', 'Mata pelajaran berhasil dihapus dari kurikulum.');
    }

    /**
     * Render tampilan manajemen mapel.
     */
    public function render(): View
    {
        $subjects = Subject::with('teacher.user')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhere('code', 'like', "%{$this->search}%");
            })
            ->orderBy('name')
            ->paginate(10);

        $teachers = Teacher::with('user')->get()->sortBy(fn ($t) => $t->user->name ?? '');

        return view('livewire.admin.subject-index', [
            'subjects' => $subjects,
            'teachers' => $teachers,
        ])->layout('components.layouts.admin', [
            'title' => 'Mata Pelajaran - PKBM Bina Insan Kamil',
        ]);
    }
}
