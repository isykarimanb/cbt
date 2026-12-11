<?php

namespace App\Livewire\Admin;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class AttendanceIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $startDate = '';
    public string $endDate = '';
    public string $datePreset = 'today';
    public string $filterStatus = 'all';

    // Detail Photo Modal
    public bool $showPhotoModal = false;
    public ?string $previewPhotoUrl = null;
    public ?string $previewPhotoTitle = null;

    protected $paginationTheme = 'tailwind';

    public function mount(): void
    {
        $this->setPreset('today');
    }

    public function setPreset(string $preset): void
    {
        $this->datePreset = $preset;
        $today = now()->toDateString();

        switch ($preset) {
            case 'today':
                $this->startDate = $today;
                $this->endDate = $today;
                break;
            case 'last_7_days':
                $this->startDate = now()->subDays(6)->toDateString();
                $this->endDate = $today;
                break;
            case 'this_month':
                $this->startDate = now()->startOfMonth()->toDateString();
                $this->endDate = now()->endOfMonth()->toDateString();
                break;
            case 'custom':
                break;
        }

        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->datePreset = 'custom';
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->datePreset = 'custom';
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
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

    public function render()
    {
        $start = $this->startDate ?: now()->toDateString();
        $end = $this->endDate ?: $start;

        if ($start > $end) {
            [$start, $end] = [$end, $start];
        }

        $query = TeacherAttendance::with(['teacher.user'])
            ->whereBetween('date', [$start, $end]);

        if ($this->search) {
            $query->whereHas('teacher', function ($q) {
                $q->where('nip', 'like', "%{$this->search}%")
                  ->orWhereHas('user', function ($uq) {
                      $uq->where('name', 'like', "%{$this->search}%");
                  });
            });
        }

        if ($this->filterStatus === 'sudah_pulang') {
            $query->whereNotNull('check_out_time');
        } elseif ($this->filterStatus === 'belum_pulang') {
            $query->whereNull('check_out_time');
        }

        $attendances = $query->orderByDesc('date')
            ->orderByDesc('check_in_time')
            ->paginate(15);

        // Period Statistics
        $periodRecords = TeacherAttendance::whereBetween('date', [$start, $end])->get();
        $totalTeachers = Teacher::count();
        $isSingleDay = ($start === $end);

        $stats = [
            'is_single_day' => $isSingleDay,
            'start_date' => $start,
            'end_date' => $end,
            'total_teachers' => $totalTeachers,
            'attended_count' => $periodRecords->whereNotNull('check_in_time')->count(),
            'completed_count' => $periodRecords->whereNotNull('check_out_time')->count(),
            'working_count' => $periodRecords->whereNotNull('check_in_time')->whereNull('check_out_time')->count(),
            'absent_count' => max(0, $totalTeachers - $periodRecords->count()),
            'active_teachers' => $periodRecords->pluck('teacher_id')->unique()->count(),
            'day_count' => Carbon::parse($start)->diffInDays(Carbon::parse($end)) + 1,
        ];

        return view('livewire.admin.attendance-index', [
            'attendances' => $attendances,
            'stats' => $stats,
        ])->layout('components.layouts.admin', [
            'title' => 'Rekap Presensi Tutor - PKBM Bina Insan Kamil',
        ]);
    }
}
