<?php

namespace App\Livewire\Teacher;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Attendance extends Component
{
    use WithFileUploads, WithPagination;

    public ?Teacher $teacher = null;
    public ?TeacherAttendance $todayAttendance = null;

    // Modal Form State
    public bool $showModal = false;
    public string $modalMode = 'check_in'; // 'check_in', 'check_out'
    public ?string $photoData = null; // Base64 data URL from webcam
    public $photoFile = null; // Uploaded file fallback
    public ?float $latitude = null;
    public ?float $longitude = null;
    public string $address = '';
    public string $notes = '';

    // History filter
    public int $filterMonth;
    public int $filterYear;

    // Detail Photo Modal
    public bool $showPhotoModal = false;
    public ?string $previewPhotoUrl = null;
    public ?string $previewPhotoTitle = null;

    protected $paginationTheme = 'tailwind';

    public function mount(): void
    {
        $user = Auth::user();
        $this->teacher = $user->teacher;

        if (!$this->teacher) {
            // Auto create teacher record if user has role tutor but no teacher profile
            $this->teacher = Teacher::create([
                'user_id' => $user->id,
                'nip' => 'TUTOR-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
            ]);
        }

        $this->filterMonth = (int) now()->month;
        $this->filterYear = (int) now()->year;

        $this->loadTodayAttendance();
    }

    public function loadTodayAttendance(): void
    {
        if ($this->teacher) {
            $this->todayAttendance = TeacherAttendance::where('teacher_id', $this->teacher->id)
                ->whereDate('date', now()->toDateString())
                ->first();
        }
    }

    public function openCheckIn(): void
    {
        $this->resetModalForm();
        $this->modalMode = 'check_in';
        $this->showModal = true;
    }

    public function openCheckOut(): void
    {
        $this->resetModalForm();
        $this->modalMode = 'check_out';
        $this->showModal = true;
    }


    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetModalForm();
    }

    public function resetModalForm(): void
    {
        $this->photoData = null;
        $this->photoFile = null;
        $this->latitude = null;
        $this->longitude = null;
        $this->address = '';
        $this->notes = '';
        $this->resetValidation();
    }

    public function viewPhoto(string $url, string $title): void
    {
        $this->previewPhotoUrl = $url;
        $this->previewPhotoTitle = $title;
        $this->showPhotoModal = true;
    }

    public function closePhotoModal(): void
    {
        $this->showPhotoModal = false;
        $this->previewPhotoUrl = null;
        $this->previewPhotoTitle = null;
    }

    public function saveAttendance(): void
    {
        if (!$this->teacher) {
            session()->flash('error', 'Profil tutor tidak ditemukan.');
            return;
        }

        // Check In / Check Out Validation
        if (!$this->photoData && !$this->photoFile) {
            $this->addError('photo', 'Foto selfie wajah wajib diambil melalui kamera atau diunggah.');
            return;
        }

        if (!$this->latitude || !$this->longitude) {
            $this->addError('location', 'Koordinat GPS lokasi wajib diizinkan dan terdeteksi.');
            return;
        }

        $photoPath = null;
        if ($this->photoFile) {
            $photoPath = $this->photoFile->store('attendances', 'public');
        } elseif ($this->photoData) {
            $prefix = $this->modalMode === 'check_in' ? 'in' : 'out';
            $photoPath = $this->storeBase64Photo($this->photoData, $prefix);
        }

        if ($this->modalMode === 'check_in') {
            TeacherAttendance::updateOrCreate(
                [
                    'teacher_id' => $this->teacher->id,
                    'date' => now()->toDateString(),
                ],
                [
                    'check_in_time' => now()->format('H:i:s'),
                    'check_in_photo' => $photoPath,
                    'check_in_lat' => $this->latitude,
                    'check_in_lng' => $this->longitude,
                    'check_in_address' => $this->address ?: 'Presensi Masuk PKBM Bina Insan Kamil',
                    'status' => 'hadir',
                    'notes' => $this->notes,
                ]
            );

            session()->flash('success', 'Presensi Masuk berhasil dicatat. Selamat bertugas!');
        } elseif ($this->modalMode === 'check_out') {
            if (!$this->todayAttendance) {
                session()->flash('error', 'Anda belum melakukan presensi masuk hari ini.');
                return;
            }

            $currentNotes = $this->todayAttendance->notes;
            if ($this->notes) {
                $currentNotes = $currentNotes ? "{$currentNotes}\n[Pulang]: {$this->notes}" : "[Pulang]: {$this->notes}";
            }

            $this->todayAttendance->update([
                'check_out_time' => now()->format('H:i:s'),
                'check_out_photo' => $photoPath,
                'check_out_lat' => $this->latitude,
                'check_out_lng' => $this->longitude,
                'check_out_address' => $this->address ?: 'Presensi Pulang PKBM Bina Insan Kamil',
                'notes' => $currentNotes,
            ]);

            session()->flash('success', 'Presensi Pulang berhasil dicatat. Terima kasih atas dedikasi dan kontribusi Anda hari ini!');
        }

        $this->closeModal();
        $this->loadTodayAttendance();
    }

    protected function storeBase64Photo(string $dataUrl, string $prefix): string
    {
        // Data format: "data:image/jpeg;base64,....."
        if (preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $type)) {
            $data = substr($dataUrl, strpos($dataUrl, ',') + 1);
            $type = strtolower($type[1]);
            if (!in_array($type, ['jpg', 'jpeg', 'png', 'webp'])) {
                $type = 'jpg';
            }
            $data = base64_decode($data);
            if ($data === false) {
                throw new \Exception('Gagal memproses data gambar foto.');
            }
        } else {
            $data = base64_decode($dataUrl);
            $type = 'jpg';
        }

        $filename = 'attendances/' . $prefix . '_' . $this->teacher->id . '_' . now()->format('Ymd_His') . '_' . Str::random(6) . '.' . $type;
        Storage::disk('public')->put($filename, $data);

        return $filename;
    }

    public function render()
    {
        $attendancesQuery = TeacherAttendance::query()
            ->where('teacher_id', $this->teacher?->id)
            ->whereYear('date', $this->filterYear)
            ->whereMonth('date', $this->filterMonth)
            ->orderBy('date', 'desc');

        $attendances = $attendancesQuery->paginate(15);

        // Stats for current filtered month
        $allMonthAttendances = TeacherAttendance::where('teacher_id', $this->teacher?->id)
            ->whereYear('date', $this->filterYear)
            ->whereMonth('date', $this->filterMonth)
            ->get();

        $stats = [
            'total_hadir' => $allMonthAttendances->where('status', 'hadir')->count(),
        ];

        return view('livewire.teacher.attendance', [
            'attendances' => $attendances,
            'stats' => $stats,
        ])->layout('components.layouts.teacher', [
            'title' => 'Presensi Mandiri Tutor - PKBM Bina Insan Kamil',
        ]);
    }
}
