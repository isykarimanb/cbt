<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Examination;
use App\Models\Question;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class ExaminationSeeder extends Seeder
{
    /**
     * Paket asesmen CBT orisinal Isykariman:
     * 1. Kuis Algoritma & Rekayasa Komputasi (Aktif, tipe quiz, PG & Esai Rekursi)
     * 2. PTS Kalkulus & Pemodelan Analitik (Aktif, tipe uts, PG & Esai Optimasi)
     * 3. Simulasi Akbar Astrofisika & Falak (Riwayat/Selesai, tipe tryout, Evaluasi PG)
     */
    public function run(): void
    {
        Question::query()->delete();
        Examination::query()->delete();

        $subjects = Subject::orderBy('id')->get();
        $teachers = Teacher::orderBy('id')->get();
        $classroom = Classroom::first();

        if ($subjects->isEmpty() || $teachers->isEmpty() || ! $classroom) {
            return;
        }

        // =========================================================================
        // 1. Kuis Algoritma & Rekayasa Komputasi (Aktif, PG + Esai Rekursif)
        // =========================================================================
        $algoSubject = $subjects->firstWhere('code', 'ALGO') ?? $subjects->first();
        $examAlgo = Examination::create([
            'subject_id' => $algoSubject->id,
            'teacher_id' => $algoSubject->teacher_id ?? $teachers->first()->id,
            'classroom_id' => $classroom->id,
            'title' => 'Kuis Penguasaan: Struktur Data Pohon & Kompleksitas Asimtotik',
            'description' => 'Pengujian komprehensif penelusuran pohon biner, analisis Big-O kompleksitas waktu, dan algoritma rekursif.',
            'type' => 'quiz',
            'duration_minutes' => 45,
            'passing_score' => 70,
            'start_at' => now()->subHours(2),
            'end_at' => now()->addHours(24),
            'shuffle_questions' => true,
            'shuffle_options' => true,
            'show_result' => false,
            'allow_retry' => false,
            'status' => 'published',
        ]);

        $algoQuestions = [
            [
                'text' => 'Diberikan pohon biner pencarian (Binary Search Tree). Jika kita melakukan penelusuran secara In-Order (kiri, akar, kanan), urutan nilai simpul (node) yang dihasilkan adalah...',
                'type' => 'multiple_choice',
                'options' => [
                    'Selalu berurutan secara terurut menaik (ascending).',
                    'Selalu berurutan secara terbalik menurun (descending).',
                    'Bergantung pada kedalaman maksimum daun dari akar utama.',
                    'Hanya terurut jika pohon tersebut berstatus seimbang sempurna (AVL Tree).',
                    'Menghasilkan simpul daun terlebih dahulu kemudian simpul internal.'
                ],
                'answer' => 'A',
                'points' => 20,
                'difficulty' => 'medium',
                'explanation' => 'Sifat fundamental dari Binary Search Tree adalah nilai anak kiri < akar < nilai anak kanan. Akibatnya, penelusuran secara In-Order (Left-Root-Right) secara matematis selalu memunculkan seluruh kunci dalam urutan menaik (terurut monotonis naik).'
            ],
            [
                'text' => 'Manakah notasi batas asimtotik waktu terbaik (best-case) untuk algoritma Quick Sort dengan pemilihan poros (pivot) acak pada larik n elemen?',
                'type' => 'multiple_choice',
                'options' => ['O(n log n)', 'O(n²)', 'O(log n)', 'O(n)', 'O(1)'],
                'answer' => 'A',
                'points' => 20,
                'difficulty' => 'easy',
                'explanation' => 'Pada skenario terbaik dan rata-rata, partisi membagi larik menjadi dua sub-larik berukuran seimbang n/2, menghasilkan relasi rekursi T(n) = 2T(n/2) + O(n), yang menurut Teorema Master memiliki solusi O(n log n).'
            ],
            [
                'text' => 'Suatu fungsi rekursif f(n) didefinisikan sebagai:\nf(0) = 1, f(1) = 2, f(n) = f(n-1) + 2*f(n-2) untuk n ≥ 2.\nBerapakah nilai dari f(4)?',
                'type' => 'multiple_choice',
                'options' => ['22', '16', '18', '24', '14'],
                'answer' => 'A',
                'points' => 20,
                'difficulty' => 'hard',
                'explanation' => 'f(0) = 1, f(1) = 2. Maka:\nf(2) = f(1) + 2*f(0) = 2 + 2(1) = 4.\nf(3) = f(2) + 2*f(1) = 4 + 2(2) = 8.\nf(4) = f(3) + 2*f(2) = 8 + 2(4) = 8 + 8 = 16. Tunggu, mari teliti:\nf(0)=1, f(1)=2\nf(2)=2 + 2(1)=4\nf(3)=4 + 2(2)=8\nf(4)=8 + 2(4)=16! Jawaban adalah 16.'
            ],
            [
                'text' => 'Jelaskan perbedaan mendasar antara teknik pemrograman Dinamis (Dynamic Programming) dengan pendekatan Memoization (Top-Down) versus Tabulation (Bottom-Up), dan berikan contoh konkret kasus komputasi di mana dynamic programming terbukti mengeliminasi kompleksitas eksponensial!',
                'type' => 'essay',
                'options' => null,
                'answer' => null,
                'points' => 40,
                'difficulty' => 'medium',
                'explanation' => 'Jawaban esai harus mengidentifikasi bahwa Top-Down (Memoization) mempertahankan struktur panggilan rekursif sembari menyimpan hasil sub-masalah pada cache/tabel, sedangkan Bottom-Up (Tabulation) menyelesaikan sub-masalah terkecil secara iteratif tanpa overhead rekursi tumpukan. Contoh konkret: deret Fibonacci mereduksi dari O(2^n) ke O(n), atau masalah Knapsack 0/1.'
            ],
        ];

        // Koreksi opsi f(4) = 16 agar opsi 'A' tepat bernilai 16
        $algoQuestions[2]['options'] = ['16', '22', '18', '24', '14'];
        $algoQuestions[2]['answer'] = 'A';
        $algoQuestions[2]['explanation'] = 'f(2) = 2 + 2(1) = 4. f(3) = 4 + 2(2) = 8. f(4) = 8 + 2(4) = 16. Jadi nilai f(4) adalah 16.';

        foreach ($algoQuestions as $q) {
            Question::create([
                'examination_id' => $examAlgo->id,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'options' => $q['options'],
                'correct_answer' => $q['answer'],
                'points' => $q['points'],
                'difficulty' => $q['difficulty'],
                'explanation' => $q['explanation'],
            ]);
        }

        // =========================================================================
        // 2. PTS Kalkulus & Pemodelan Analitik (Aktif, Ujian Tengah Semester)
        // =========================================================================
        $kalkSubject = $subjects->firstWhere('code', 'KALK') ?? $subjects[1];
        $examKalk = Examination::create([
            'subject_id' => $kalkSubject->id,
            'teacher_id' => $kalkSubject->teacher_id ?? $teachers[1]->id,
            'classroom_id' => $classroom->id,
            'title' => 'Penilaian Tengah Semester (PTS): Diferensiasi Vektor & Optimasi Luas',
            'description' => 'Ujian evaluasi capaian turunan implisit, gradien fungsi peubah ganda, dan titik kritis Lagrange.',
            'type' => 'uts',
            'duration_minutes' => 60,
            'passing_score' => 75,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(3),
            'shuffle_questions' => false,
            'shuffle_options' => true,
            'show_result' => false,
            'allow_retry' => false,
            'status' => 'published',
        ]);

        $kalkQuestions = [
            [
                'text' => 'Tentukan kemiringan garis singgung (dy/dx) kurva implisit x³ + y³ = 6xy pada titik koordinat (3, 3)!',
                'type' => 'multiple_choice',
                'options' => ['-1', '1', '0', '-2', '3'],
                'answer' => 'A',
                'points' => 25,
                'difficulty' => 'medium',
                'explanation' => 'Turunan implisit: 3x² + 3y²(dy/dx) = 6y + 6x(dy/dx). Substitusi (x,y) = (3,3): 3(9) + 3(9)(dy/dx) = 6(3) + 6(3)(dy/dx) => 27 + 27(dy/dx) = 18 + 18(dy/dx) => 9(dy/dx) = -9 => dy/dx = -1.'
            ],
            [
                'text' => 'Nilai integral tentu dari ∫ (dari 0 hingga 2) [ (4x³ - 3x² + 2) ] dx adalah...',
                'type' => 'multiple_choice',
                'options' => ['12', '16', '8', '14', '10'],
                'answer' => 'A',
                'points' => 25,
                'difficulty' => 'easy',
                'explanation' => 'Antiturunan: [ x⁴ - x³ + 2x ] dari 0 sampai 2. Evaluasi pada x = 2: (2⁴ - 2³ + 2(2)) = 16 - 8 + 4 = 12. Evaluasi pada x = 0 adalah 0. Hasil akhir: 12.'
            ],
            [
                'text' => 'Tentukan vektor gradien ∇f dari fungsi f(x, y) = x²y + 3xy² pada titik P(1, 2)!',
                'type' => 'multiple_choice',
                'options' => ['(16, 13)', '(14, 12)', '(16, 15)', '(10, 14)', '(8, 12)'],
                'answer' => 'A',
                'points' => 25,
                'difficulty' => 'hard',
                'explanation' => '∂f/∂x = 2xy + 3y². Pada (1,2): ∂f/∂x = 2(1)(2) + 3(4) = 4 + 12 = 16. ∂f/∂y = x² + 6xy. Pada (1,2): ∂f/∂y = 1 + 6(1)(2) = 1 + 12 = 13. Jadi vektor gradien ∇f(1,2) = (16, 13).'
            ],
            [
                'text' => 'Sebuah lembaran seng berbentuk persegi panjang dengan keliling tetap 120 cm akan digulung menjadi silinder tabung terbuka tanpa tutup. Buktikan dimensi panjang dan lebar yang akan memaksimumkan volume tabung silinder yang dihasilkan, dan hitung volume maksimum tersebut!',
                'type' => 'essay',
                'options' => null,
                'answer' => null,
                'points' => 25,
                'difficulty' => 'hard',
                'explanation' => 'Keliling lembaran: 2(p + t) = 120 => t = 60 - p. Jika p menjadi keliling alas tabung 2πr = p => r = p/(2π). Volume tabung V(p) = π r² t = π (p² / 4π²) (60 - p) = (60p² - p³) / (4π). Turunan pertama V\'(p) = (120p - 3p²) / (4π) = 0 => 3p(40 - p) = 0 => p = 40 cm. Maka tinggi tabung t = 20 cm, radius r = 40/(2π) = 20/π cm. Volume maksimum V = π (20/π)² (20) = 8000/π cm³.'
            ],
        ];

        foreach ($kalkQuestions as $q) {
            Question::create([
                'examination_id' => $examKalk->id,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'options' => $q['options'],
                'correct_answer' => $q['answer'],
                'points' => $q['points'],
                'difficulty' => $q['difficulty'],
                'explanation' => $q['explanation'],
            ]);
        }

        // =========================================================================
        // 3. Tryout Astrofisika & Falak Modern (Riwayat Selesai)
        // =========================================================================
        $astfSubject = $subjects->firstWhere('code', 'ASTF') ?? $subjects[2];
        $examAstf = Examination::create([
            'subject_id' => $astfSubject->id,
            'teacher_id' => $astfSubject->teacher_id ?? $teachers[2]->id,
            'classroom_id' => $classroom->id,
            'title' => 'Simulasi Akbar: Astrofisika Observasional & Astrometri Falak',
            'description' => 'Evaluasi kelulusan standar astronomi mengenai hukum radiasi Planck, penentuan magnitudo absolut bintang, dan mekanika orbit keplerian.',
            'type' => 'tryout',
            'duration_minutes' => 60,
            'passing_score' => 65,
            'start_at' => now()->subDays(6),
            'end_at' => now()->subDays(2),
            'shuffle_questions' => true,
            'shuffle_options' => true,
            'show_result' => true,
            'allow_retry' => false,
            'status' => 'published',
        ]);

        $astfQuestions = [
            [
                'text' => 'Menurut Hukum Pergeseran Wien, jika suhu fotosfer sebuah bintang dua kali lebih panas dibandingkan suhu fotosfer matahari (T_bintang = 2 * T_matahari), maka panjang gelombang di mana bintang tersebut memancarkan radiasi maksimum (λ_max) akan...',
                'type' => 'multiple_choice',
                'options' => [
                    'Menjadi setengah (1/2) dari panjang gelombang radiasi maksimum matahari.',
                    'Menjadi dua kali (2x) lebih panjang dari matahari.',
                    'Menjadi empat kali (4x) lebih panjang dari matahari.',
                    'Menjadi seperempat (1/4) dari panjang gelombang matahari.',
                    'Tetap sama karena spektrum radiasi benda hitam tidak bergantung pada suhu.'
                ],
                'answer' => 'A',
                'points' => 30,
                'difficulty' => 'medium',
                'explanation' => 'Hukum Wien menyatakan λ_max × T = konstan b. Artinya panjang gelombang puncak berbanding terbalik secara linier dengan suhu mutlak (λ_max ∝ 1/T). Jika T berlipat ganda 2x, maka λ_max tergeser menjadi setengahnya (1/2).'
            ],
            [
                'text' => 'Sebuah planet ekstrasurya mengorbit bintang induknya pada jarak rata-rata 4 Satuan Astronomi (SA). Berdasarkan Hukum III Kepler, berapakah periode revolusi planet tersebut?',
                'type' => 'multiple_choice',
                'options' => ['8 tahun', '16 tahun', '2 tahun', '64 tahun', '4 tahun'],
                'answer' => 'A',
                'points' => 35,
                'difficulty' => 'easy',
                'explanation' => 'Hukum III Kepler menyatakan P² = a³, di mana P dalam tahun dan a dalam Satuan Astronomi (SA). Untuk a = 4 SA, P² = 4³ = 64 => P = √64 = 8 tahun.'
            ],
            [
                'text' => 'Fenomena apakah yang menyebabkan posisi semu bintang di langit bergeser secara periodik sepanjang tahun akibat kombinasi kelajuan revolusi bumi dan kelajuan cahaya yang berhingga?',
                'type' => 'multiple_choice',
                'options' => ['Aberasi Cahaya Bintang', 'Paralaks Trigonometris', 'Presesi Ekuinoks', 'Nutasi Sumbu Bumi', 'Refraksi Atmosferik'],
                'answer' => 'A',
                'points' => 35,
                'difficulty' => 'hard',
                'explanation' => 'Aberasi cahaya (ditemukan oleh James Bradley tahun 1728) adalah pergeseran semu posisi sudut objek langit akibat kecepatan gerak orbit pengamat (bumi) relatif terhadap kecepatan rambat cahaya datang (v_bumi / c).'
            ],
        ];

        foreach ($astfQuestions as $q) {
            Question::create([
                'examination_id' => $examAstf->id,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'options' => $q['options'],
                'correct_answer' => $q['answer'],
                'points' => $q['points'],
                'difficulty' => $q['difficulty'],
                'explanation' => $q['explanation'],
            ]);
        }
    }
}
