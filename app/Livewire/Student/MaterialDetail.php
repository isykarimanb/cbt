<?php

namespace App\Livewire\Student;

use App\Models\LearningMaterial;
use App\Models\MaterialView;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class MaterialDetail extends Component
{
    public int $materialId;

    public function mount(int $materialId): void
    {
        $this->materialId = $materialId;

        $student = auth()->user()->student;
        if (! $student) {
            abort(403, 'Akses terbatas untuk akun peserta didik.');
        }

        // Validasi hak akses bahan ajar (harus terbit dan sesuai rombel atau terbuka umum)
        $material = LearningMaterial::where('is_published', true)
            ->where(function ($query) use ($student) {
                $query->where('classroom_id', $student->classroom_id)
                    ->orWhereNull('classroom_id');
            })
            ->findOrFail($this->materialId);

        // Catat jejak kehadiran membaca / interaksi materi oleh siswa
        MaterialView::firstOrCreate(
            [
                'learning_material_id' => $material->id,
                'student_id' => $student->id,
            ],
            [
                'viewed_at' => now(),
            ]
        );
    }

    /**
     * Ekstraksi ID video YouTube dari URL jika tersedia.
     */
    public function getYoutubeId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);

        return $matches[1] ?? null;
    }

    public function render(): View
    {
        $student = auth()->user()->student;

        $material = LearningMaterial::with(['subject', 'teacher.user'])
            ->where('is_published', true)
            ->where(function ($query) use ($student) {
                $query->where('classroom_id', $student?->classroom_id)
                    ->orWhereNull('classroom_id');
            })
            ->findOrFail($this->materialId);

        return view('livewire.student.material-detail', [
            'material' => $material,
            'youtubeId' => $this->getYoutubeId($material->file_url),
        ])->layout('components.layouts.student', [
            'title' => $material->title . ' - PKBM Bina Insan Kamil',
        ]);
    }
}
