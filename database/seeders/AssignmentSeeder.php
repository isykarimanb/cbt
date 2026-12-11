<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    /**
     * Penugasan terstruktur orisinal berbasis pemecahan masalah ilmiah.
     */
    public function run(): void
    {
        Assignment::query()->delete();

        $teachers = Teacher::orderBy('id')->get();
        $subjects = Subject::orderBy('id')->get();
        $classrooms = Classroom::orderBy('id')->get();

        if ($subjects->isEmpty() || $teachers->isEmpty() || $classrooms->isEmpty()) {
            return;
        }

        $assignments = [
            [
                'subject_code' => 'ALGO',
                'title' => 'Simulasi Efisiensi Algoritma Penjadwalan Tugas CPU',
                'description' => "Petunjuk Pengerjaan Proyek:\n1. Rancang algoritma penjadwalan antrian prioritas berbasis binary heap.\n2. Bandingkan latensi rata-rata pengerjaan tugas dibandingkan pendekatan Round Robin reguler.\n3. Uji dengan dataset berukuran minimal 1.000 pekerjaan acak dan lampirkan grafik performa runtime.\n4. Kumpulkan berkas laporan PDF beserta repositori kode sumber.",
                'max_score' => 100,
                'status' => 'published',
                'allow_late_submission' => true,
            ],
            [
                'subject_code' => 'KALK',
                'title' => 'Studi Laju Perubahan Terkait: Pengosongan Tangki Silinder Torricelli',
                'description' => "Analisis matematis pemodelan hukum Torricelli v = √(2gh) untuk tangki penampung air berdimensi radius 1,5 meter dengan lubang pembuangan di dasar.\n- Turunkan persamaan diferensial dh/dt sebagai fungsi ketinggian cairan h.\n- Tentukan durasi tepat pengosongan air dari ketinggian awal 4 meter hingga surut total.\n- Sajikan analisis analitik dan verifikasi visual grafisnya.",
                'max_score' => 100,
                'status' => 'published',
                'allow_late_submission' => false,
            ],
            [
                'subject_code' => 'ASTF',
                'title' => 'Kalkulasi Parameter Orbit Wahana Antariksa Satelit Geostasioner',
                'description' => "Hitung jari-jari orbit lingkaran tepat yang dibutuhkan satelit komunikasi agar periode revolusinya sinkron dengan rotasi bumi (1 hari sideris = 86.164 detik). Buktikan dengan kesetaraan gaya sentripetal dan gaya gravitasi Newton, serta hitung kelajuan orbitnya.",
                'max_score' => 90,
                'status' => 'published',
                'allow_late_submission' => true,
            ],
            [
                'subject_code' => 'BIOT',
                'title' => 'Protokol Eksperimen Isolasi Senyawa Antimikroba Mangrove',
                'description' => "Rancang desain eksperimen ekstraksi maserasi senyawa metabolit sekunder dari daun Rhizophora sp. Sertakan formulasi uji daya hambat zona bening terhadap bakteri uji Staphylococcus aureus, variabel kontrol, dan etika laboratorium.",
                'max_score' => 100,
                'status' => 'published',
                'allow_late_submission' => false,
            ],
            [
                'subject_code' => 'KIMM',
                'title' => 'Analisis Perilaku Termal Paduan Logam Solder Bebas Timbal',
                'description' => "Evaluasi diagram fasa biner sistem Timah-Perak (Sn-Ag) pada titik eutektik. Diskusikan mengapa titik lebur eutektik jauh lebih rendah dibandingkan unsur murninya dan implikasinya pada industri perakitan elektronika ramah lingkungan.",
                'max_score' => 85,
                'status' => 'draft',
                'allow_late_submission' => false,
            ],
            [
                'subject_code' => 'EKOD',
                'title' => 'Model Finansial Kelayakan Usaha Agribisnis Hidroponik Mandiri',
                'description' => "Susun proyeksi arus kas (cash flow) 3 tahun untuk inisiatif instalasi hidroponik sekolah. Hitung metrik kelayakan: Net Present Value (NPV), Payback Period, dan Internal Rate of Return (IRR) menggunakan asumsi diskonto wajar.",
                'max_score' => 95,
                'status' => 'published',
                'allow_late_submission' => true,
            ],
        ];

        foreach ($assignments as $idx => $item) {
            $subj = $subjects->firstWhere('code', $item['subject_code']) ?? $subjects[$idx % $subjects->count()];
            $tch = $teachers[$idx % $teachers->count()];
            $cls = $classrooms[$idx % $classrooms->count()];

            Assignment::create([
                'title' => $item['title'],
                'description' => $item['description'],
                'max_score' => $item['max_score'],
                'status' => $item['status'],
                'allow_late_submission' => $item['allow_late_submission'],
                'subject_id' => $subj->id,
                'teacher_id' => $tch->id,
                'classroom_id' => $cls->id,
                'due_date' => now()->addDays(($idx + 1) * 3)->setHour(23)->setMinute(59),
            ]);
        }
    }
}
