<?php

namespace Database\Seeders;

use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\Examination;
use App\Models\Student;
use Illuminate\Database\Seeder;

class ExamAttemptSeeder extends Seeder
{
    /**
     * Sesi pengerjaan dan log lembar jawaban siswa Isykariman.
     */
    public function run(): void
    {
        ExamAnswer::query()->delete();
        ExamAttempt::query()->delete();

        $examinations = Examination::with('questions')->get();
        $students = Student::orderBy('id')->get();

        if ($examinations->isEmpty() || $students->isEmpty()) {
            return;
        }

        // =========================================================================
        // 1. Sesi untuk Ujian Tryout Astrofisika & Falak Modern (Riwayat Selesai)
        // =========================================================================
        $tryoutExam = $examinations->firstWhere('type', 'tryout');
        if ($tryoutExam) {
            $sampleScores = [100, 70, 65, 35];
            foreach ($students->take(4) as $idx => $student) {
                $score = $sampleScores[$idx % 4];
                $isPassed = $score >= $tryoutExam->passing_score;

                $attempt = ExamAttempt::create([
                    'examination_id' => $tryoutExam->id,
                    'student_id' => $student->id,
                    'started_at' => now()->subDays(4)->addMinutes($idx * 15),
                    'finished_at' => now()->subDays(4)->addMinutes($idx * 15 + 42),
                    'score' => $score,
                    'is_passed' => $isPassed,
                    'is_force_finished' => false,
                    'attempt_number' => 1,
                    'status' => 'completed',
                    'violations' => ($idx === 2) ? 1 : 0,
                ]);

                foreach ($tryoutExam->questions as $qIdx => $q) {
                    $isCorrect = ($score === 100) || ($qIdx === 0 && $score >= 65);
                    ExamAnswer::create([
                        'exam_attempt_id' => $attempt->id,
                        'question_id' => $q->id,
                        'answer_text' => $isCorrect ? $q->correct_answer : 'C',
                        'is_correct' => $isCorrect,
                        'points_earned' => $isCorrect ? $q->points : 0,
                        'answered_at' => $attempt->started_at->addMinutes(($qIdx + 1) * 8),
                    ]);
                }
            }
        }

        // =========================================================================
        // 2. Sesi untuk Kuis Algoritma & Rekayasa Komputasi (Aktif: 1 Perlu Nilai Esai, 1 Berlangsung)
        // =========================================================================
        $algoExam = $examinations->firstWhere('type', 'quiz');
        if ($algoExam) {
            $studentA = $students->get(0);
            $studentB = $students->get(1);

            // Siswa A: Sudah menyelesaikan PG, jawaban esai menanti pemeriksaan tutor
            if ($studentA) {
                $attemptA = ExamAttempt::create([
                    'examination_id' => $algoExam->id,
                    'student_id' => $studentA->id,
                    'started_at' => now()->subHour(),
                    'finished_at' => now()->subMinutes(18),
                    'score' => 60, // 3 PG benar (60 poin), esai belum dinilai
                    'is_passed' => false,
                    'is_force_finished' => false,
                    'attempt_number' => 1,
                    'status' => 'needs_grading',
                    'violations' => 0,
                ]);

                foreach ($algoExam->questions as $q) {
                    if ($q->question_type === 'multiple_choice') {
                        ExamAnswer::create([
                            'exam_attempt_id' => $attemptA->id,
                            'question_id' => $q->id,
                            'answer_text' => $q->correct_answer,
                            'is_correct' => true,
                            'points_earned' => $q->points,
                            'answered_at' => $attemptA->started_at->addMinutes(6),
                        ]);
                    } else {
                        ExamAnswer::create([
                            'exam_attempt_id' => $attemptA->id,
                            'question_id' => $q->id,
                            'answer_text' => 'Perbedaan fundamental: Pendekatan Top-Down (Memoization) menggunakan pohon pemanggilan rekursif alami dan menyimpan nilai kembali setiap sub-masalah pada tabel pencarian (cache), sehingga cabang rekursi berulang tidak dievaluasi ulang. Sebaliknya, pendekatan Bottom-Up (Tabulation) mengisi tabel secara iteratif mulai dari kasus dasar terkecil menuju solusi akhir tanpa rekursi sama sekali, sehingga menghemat overhead call stack memori. Contoh konkret pada penentuan deret Fibonacci: rekursi naif membutuhkan waktu eksponensial O(2^n) karena tumpang tindih pohon sub-masalah, sedangkan dynamic programming memangkasnya menjadi O(n) linier.',
                            'is_correct' => null,
                            'points_earned' => 0,
                            'answered_at' => $attemptA->started_at->addMinutes(28),
                        ]);
                    }
                }
            }

            // Siswa B: Sesi sedang berlangsung
            if ($studentB) {
                $attemptB = ExamAttempt::create([
                    'examination_id' => $algoExam->id,
                    'student_id' => $studentB->id,
                    'started_at' => now()->subMinutes(20),
                    'finished_at' => null,
                    'score' => null,
                    'is_passed' => false,
                    'is_force_finished' => false,
                    'attempt_number' => 1,
                    'status' => 'in_progress',
                    'violations' => 1,
                ]);

                $firstQuestion = $algoExam->questions->first();
                if ($firstQuestion) {
                    ExamAnswer::create([
                        'exam_attempt_id' => $attemptB->id,
                        'question_id' => $firstQuestion->id,
                        'answer_text' => $firstQuestion->correct_answer,
                        'is_correct' => true,
                        'points_earned' => $firstQuestion->points,
                        'answered_at' => now()->subMinutes(12),
                    ]);
                }
            }
        }
    }
}
