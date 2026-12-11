<?php

namespace Tests\Feature;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TeacherAttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'siswa', 'guard_name' => 'web']);
    }

    public function test_guest_cannot_access_teacher_attendance_page(): void
    {
        $response = $this->get('/teacher/attendance');
        $response->assertRedirect('/login');
    }

    public function test_teacher_can_access_attendance_page(): void
    {
        $user = User::factory()->create();
        $user->assignRole('tutor');
        Teacher::create([
            'user_id' => $user->id,
            'nip' => 'NIP-' . uniqid(),
        ]);

        $response = $this->actingAs($user)->get('/teacher/attendance');
        $response->assertStatus(200);
        $response->assertSeeText('Presensi Mandiri Tutor');
    }

    public function test_teacher_can_submit_check_in_with_photo_and_location(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $user->assignRole('tutor');
        $teacher = Teacher::create([
            'user_id' => $user->id,
            'nip' => 'NIP-' . uniqid(),
        ]);

        $fakePhoto = UploadedFile::fake()->image('selfie.jpg', 640, 480);

        Livewire::actingAs($user)
            ->test(\App\Livewire\Teacher\Attendance::class)
            ->call('openCheckIn')
            ->set('photoFile', $fakePhoto)
            ->set('latitude', -6.2088)
            ->set('longitude', 106.8456)
            ->set('notes', 'Hadir tepat waktu di PKBM')
            ->call('saveAttendance')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('teacher_attendances', [
            'teacher_id' => $teacher->id,
            'date' => now()->toDateString(),
            'notes' => 'Hadir tepat waktu di PKBM',
        ]);
    }

    public function test_teacher_can_submit_check_out(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $user->assignRole('tutor');
        $teacher = Teacher::create([
            'user_id' => $user->id,
            'nip' => 'NIP-' . uniqid(),
        ]);

        // Existing check-in
        TeacherAttendance::create([
            'teacher_id' => $teacher->id,
            'date' => now()->toDateString(),
            'check_in_time' => '07:15:00',
            'check_in_lat' => -6.2088,
            'check_in_lng' => 106.8456,
            'status' => 'hadir',
        ]);

        $fakePhotoOut = UploadedFile::fake()->image('selfie_out.jpg', 640, 480);

        Livewire::actingAs($user)
            ->test(\App\Livewire\Teacher\Attendance::class)
            ->call('openCheckOut')
            ->set('photoFile', $fakePhotoOut)
            ->set('latitude', -6.2088)
            ->set('longitude', 106.8456)
            ->set('notes', 'Selesai bertugas hari ini')
            ->call('saveAttendance')
            ->assertHasNoErrors();

        $attendance = TeacherAttendance::where('teacher_id', $teacher->id)
            ->whereDate('date', now()->toDateString())
            ->first();

        $this->assertNotNull($attendance->check_out_time);
        $this->assertNotNull($attendance->check_out_photo);
    }

    public function test_admin_can_access_attendances_monitoring_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/attendances');
        $response->assertStatus(200);
        $response->assertSeeText('Rekap Presensi Tutor');
    }

    public function test_admin_can_filter_attendances_by_date_range(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $user = User::factory()->create();
        $user->assignRole('tutor');
        $teacher = Teacher::create([
            'user_id' => $user->id,
            'nip' => 'NIP-' . uniqid(),
        ]);

        TeacherAttendance::create([
            'teacher_id' => $teacher->id,
            'date' => now()->subDays(3)->toDateString(),
            'check_in_time' => '07:30:00',
            'status' => 'hadir',
        ]);

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Admin\AttendanceIndex::class)
            ->call('setPreset', 'last_7_days')
            ->assertSee($teacher->nip)
            ->assertSee('7 Hari');
    }

    public function test_server_time_api_returns_wib_synchronized_time(): void
    {
        $response = $this->get('/api/server-time');
        $response->assertStatus(200);
        $response->assertJsonStructure(['timestamp', 'time', 'date', 'timezone']);
        $this->assertEquals('WIB', $response->json('timezone'));
    }
}
