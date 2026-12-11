<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentDiscussion;
use App\Models\AssignmentSubmission;
use App\Models\Student;
use Illuminate\Database\Seeder;

class AssignmentSubmissionSeeder extends Seeder
{
    /**
     * Submisi penugasan dan dialog akademik interaktif Isykariman.
     */
    public function run(): void
    {
        AssignmentDiscussion::query()->delete();
        AssignmentSubmission::query()->delete();

        $assignments = Assignment::with('teacher.user')->get();
        $students = Student::with('user')->orderBy('id')->get();

        if ($assignments->isEmpty() || $students->isEmpty()) {
            return;
        }

        $targetAssignment = $assignments->first();
        $studentOne = $students->get(0);
        $studentTwo = $students->get(1);

        if ($studentOne && $targetAssignment) {
            // Submisi yang sudah diperiksa dan dinilai oleh tutor pengampu
            AssignmentSubmission::create([
                'assignment_id' => $targetAssignment->id,
                'student_id' => $studentOne->id,
                'file_path' => 'submissions/simulasi_penjadwalan_cpu_galaksi.pdf',
                'notes' => 'Berikut berkas laporan perbandingan latensi antrian prioritas berbasis binary heap vs round robin reguler. Implementasi kode ditulis dalam Python lengkap dengan visualisasi matplotlib.',
                'score' => 96,
                'feedback' => 'Analisis kompleksitas waktu asimtotik sangat tajam. Grafik throughput menunjukkan pemahaman mendalam tentang amortized cost. Sangat baik, pertahankan!',
                'status' => 'graded',
                'submitted_at' => now()->subDays(2),
                'graded_at' => now()->subDay(),
            ]);

            // Diskusi akademik terhubung
            $parentDiscussion = AssignmentDiscussion::create([
                'assignment_id' => $targetAssignment->id,
                'user_id' => $studentOne->user_id,
                'parent_id' => null,
                'message' => 'Selamat siang Bapak/Ibu pengampu, apakah pada implementasi binary heap disarankan menambahkan operasi decrease-key untuk mendukung skenario preemptive scheduling?',
            ]);

            if ($targetAssignment->teacher && $targetAssignment->teacher->user_id) {
                AssignmentDiscussion::create([
                    'assignment_id' => $targetAssignment->id,
                    'user_id' => $targetAssignment->teacher->user_id,
                    'parent_id' => $parentDiscussion->id,
                    'message' => 'Ya, sangat tepat! Penambahan operasi decrease-key berbiaya O(log n) akan membuat algoritma adaptif terhadap dinamika prioritas proses secara real-time. Bagus sekali idenya.',
                ]);
            }
        }

        if ($studentTwo && $targetAssignment) {
            // Submisi baru yang menunggu pemeriksaan tutor
            AssignmentSubmission::create([
                'assignment_id' => $targetAssignment->id,
                'student_id' => $studentTwo->id,
                'file_path' => 'submissions/simulasi_penjadwalan_nebula.pdf',
                'notes' => 'Laporan simulasi penjadwalan antrian telah diunggah. Mohon masukan dan arahannya.',
                'score' => null,
                'feedback' => null,
                'status' => 'submitted',
                'submitted_at' => now()->subHours(4),
                'graded_at' => null,
            ]);
        }
    }
}
