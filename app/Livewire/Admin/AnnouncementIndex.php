<?php

namespace App\Livewire\Admin;

use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class AnnouncementIndex extends Component
{
    use WithPagination;

    // Filter & Kontrol State
    public bool $showForm = false;
    public bool $showDeleteModal = false;
    public ?int $editingId = null;
    public ?int $deletingId = null;

    // Data Form Pengumuman
    public string $title = '';
    public string $content = '';
    public string $target = 'all';
    public bool $is_published = false;

    /**
     * Aturan validasi pengumuman.
     */
    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:200',
            'content' => 'required|string|min:10',
            'target' => 'required|in:all,teacher,student',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Pesan validasi kustom dalam bahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.min' => 'Judul pengumuman minimal 5 karakter.',
            'content.required' => 'Isi materi warta/pengumuman tidak boleh kosong.',
            'content.min' => 'Isi pengumuman minimal terdiri dari 10 karakter.',
            'target.required' => 'Sasaran audiens pengumuman wajib ditentukan.',
            'target.in' => 'Pilihan sasaran audiens tidak valid.',
        ];
    }

    /**
     * Tampilkan modal formulir pembuatan pengumuman.
     */
    public function create(): void
    {
        $this->reset(['title', 'content', 'editingId']);
        $this->target = 'all';
        $this->is_published = false;
        $this->resetValidation();
        $this->showForm = true;
    }

    /**
     * Buka modal edit untuk pengumuman terpilih.
     */
    public function edit(int $id): void
    {
        $announcement = Announcement::findOrFail($id);
        $this->editingId = $id;
        $this->title = $announcement->title;
        $this->content = $announcement->content;
        $this->target = $announcement->target;
        $this->is_published = (bool) $announcement->is_published;
        $this->resetValidation();
        $this->showForm = true;
    }

    /**
     * Simpan pengumuman ke basis data.
     */
    public function save(): void
    {
        $this->validate();

        $data = [
            'title' => trim($this->title),
            'content' => trim($this->content),
            'target' => $this->target,
            'is_published' => $this->is_published,
        ];

        DB::transaction(function () use ($data) {
            if ($this->editingId) {
                $item = Announcement::findOrFail($this->editingId);
                // Pertahankan waktu publikasi jika sudah pernah terbit sebelumnya
                $data['published_at'] = $this->is_published ? ($item->published_at ?? now()) : null;
                $item->update($data);
                session()->flash('success', 'Warta pengumuman berhasil diperbarui.');
            } else {
                $data['published_at'] = $this->is_published ? now() : null;
                Announcement::create($data);
                session()->flash('success', 'Warta pengumuman baru berhasil diterbitkan.');
            }
        });

        $this->showForm = false;
    }

    /**
     * Konfirmasi hapus pengumuman.
     */
    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    /**
     * Eksekusi penghapusan pengumuman.
     */
    public function delete(): void
    {
        if (! $this->deletingId) {
            return;
        }

        DB::transaction(function () {
            Announcement::findOrFail($this->deletingId)->delete();
        });

        $this->showDeleteModal = false;
        $this->deletingId = null;
        session()->flash('success', 'Warta pengumuman telah dihapus.');
    }

    /**
     * Render antarmuka daftar pengumuman.
     */
    public function render(): View
    {
        return view('livewire.admin.announcement-index', [
            'announcements' => Announcement::latest()->paginate(10),
        ])->layout('components.layouts.admin', [
            'title' => 'Warta & Pengumuman - PKBM Bina Insan Kamil',
        ]);
    }
}
