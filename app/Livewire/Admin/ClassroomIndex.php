<?php

namespace App\Livewire\Admin;

use App\Models\Classroom;
use App\Models\Teacher;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ClassroomIndex extends Component
{
    use WithPagination;

    // Filter pencarian
    public string $search = '';

    // Modal kontrol
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $editingId = null;
    public ?int $deletingId = null;

    // Model form fields
    public string $name = '';
    public int $level = 10;
    public string $homeroom_teacher_id = '';
    public int $capacity = 34;
    public string $academic_year = '2025/2026';

    /**
     * Aturan validasi masukan data rombongan belajar.
     */
    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:100',
            'level' => 'required|integer|between:10,12',
            'homeroom_teacher_id' => 'nullable|exists:teachers,id',
            'capacity' => 'required|integer|min:15|max:50',
            'academic_year' => 'required|string|regex:/^\d{4}\/\d{4}$/',
        ];
    }

    /**
     * Pesan validasi kustom berbahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'name.required' => 'Nama rombel/kelas wajib diisi.',
            'name.min' => 'Nama kelas minimal terdiri dari 3 karakter.',
            'level.required' => 'Tingkat kelas wajib ditentukan.',
            'level.between' => 'Tingkat kelas harus berada pada jenjang 10 hingga 12.',
            'capacity.required' => 'Kapasitas maksimal siswa wajib diisi.',
            'capacity.min' => 'Kapasitas minimal kelas adalah 15 siswa.',
            'capacity.max' => 'Kapasitas maksimal kelas tidak boleh melebihi 50 siswa.',
            'academic_year.required' => 'Tahun ajaran wajib diisi.',
            'academic_year.regex' => 'Format tahun ajaran harus berupa rentang tahun (contoh: 2025/2026).',
        ];
    }

    /**
     * Reset pagination saat kata kunci pencarian berubah.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Buka modal pembuatan rombel baru.
     */
    public function create(): void
    {
        $this->reset(['name', 'homeroom_teacher_id', 'editingId']);
        $this->level = 10;
        $this->capacity = 34;
        $this->academic_year = '2025/2026';
        $this->resetValidation();
        $this->showForm = true;
    }

    /**
     * Buka modal edit data rombel yang telah dipilih.
     */
    public function edit(int $id): void
    {
        $classroom = Classroom::findOrFail($id);
        $this->editingId = $id;
        $this->name = $classroom->name;
        $this->level = $classroom->level;
        $this->homeroom_teacher_id = (string) ($classroom->homeroom_teacher_id ?? '');
        $this->capacity = $classroom->capacity;
        $this->academic_year = $classroom->academic_year;
        $this->resetValidation();
        $this->showForm = true;
    }

    /**
     * Simpan data rombel (Insert baru atau Update).
     */
    public function save(): void
    {
        $this->validate();

        $attributes = [
            'name' => trim($this->name),
            'level' => $this->level,
            'homeroom_teacher_id' => ! empty($this->homeroom_teacher_id) ? (int) $this->homeroom_teacher_id : null,
            'capacity' => $this->capacity,
            'academic_year' => trim($this->academic_year),
        ];

        DB::transaction(function () use ($attributes) {
            if ($this->editingId) {
                Classroom::findOrFail($this->editingId)->update($attributes);
                session()->flash('success', 'Data rombel ' . $this->name . ' berhasil diperbarui.');
            } else {
                Classroom::create($attributes);
                session()->flash('success', 'Rombel ' . $this->name . ' berhasil ditambahkan.');
            }
        });

        $this->showForm = false;
    }

    /**
     * Konfirmasi hapus rombel.
     */
    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    /**
     * Eksekusi hapus rombel.
     */
    public function delete(): void
    {
        if (! $this->deletingId) {
            return;
        }

        DB::transaction(function () {
            Classroom::findOrFail($this->deletingId)->delete();
        });

        $this->showDeleteModal = false;
        $this->deletingId = null;
        session()->flash('success', 'Data kelas telah berhasil dihapus.');
    }

    /**
     * Render komponen antarmuka.
     */
    public function render(): View
    {
        $classrooms = Classroom::with(['homeroomTeacher.user'])
            ->withCount('students')
            ->when($this->search, function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhere('academic_year', 'like', "%{$this->search}%");
            })
            ->orderBy('level')
            ->orderBy('name')
            ->paginate(10);

        $teachers = Teacher::with('user')->get()->sortBy(fn ($t) => $t->user->name ?? '');

        return view('livewire.admin.classroom-index', [
            'classrooms' => $classrooms,
            'teachers' => $teachers,
        ])->layout('components.layouts.admin', [
            'title' => 'Manajemen Kelas - PKBM Bina Insan Kamil',
        ]);
    }
}
