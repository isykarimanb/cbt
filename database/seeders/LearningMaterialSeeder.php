<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\LearningMaterial;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class LearningMaterialSeeder extends Seeder
{
    /**
     * Repositori materi instruksional dan bahan kajian ilmiah Isykariman.
     */
    public function run(): void
    {
        LearningMaterial::query()->delete();

        $teachers = Teacher::orderBy('id')->get();
        $subjects = Subject::orderBy('id')->get();
        $classrooms = Classroom::orderBy('id')->get();

        if ($subjects->isEmpty() || $teachers->isEmpty()) {
            return;
        }

        $materials = [
            [
                'subject_code' => 'ALGO',
                'title' => 'Paradigma Divide and Conquer dalam Optimasi Pencarian Data',
                'type' => 'document',
                'description' => 'Kajian mendalam perancangan algoritma partisi rekursif, perbandingan pohon keputusan pada Merge Sort dan Quick Sort, serta kalkulasi batas asimtotik teorema master.',
                'content' => null,
                'file_url' => null,
            ],
            [
                'subject_code' => 'KALK',
                'title' => 'Visualisasi Dinamis Teorema Nilai Rata-Rata dan Integrasi Numerik',
                'type' => 'video',
                'description' => 'Video animasi visualisasi geometris konsep garis singgung Lagrange dan konvergensi aturan trapesium pada estimasi luas daerah kurva tertutup.',
                'content' => null,
                'file_url' => 'https://www.youtube.com/watch?v=kalkulus-teorema-lagrange',
            ],
            [
                'subject_code' => 'ASTF',
                'title' => 'Diktat Kuliah: Mekanika Celestial dan Geometri Bola Langit',
                'type' => 'text',
                'description' => 'Uraian matematis koordinat ekuatorial, deklinasi matahari harian, dan kalkulasi sudut zenit berbasis trigonometri bola.',
                'content' => "MEKANIKA CELESTIAL & TRIGONOMETRI BOLA LANGIT\n\n1. Sistem Koordinat Horisontal vs Ekuatorial:\n   - Horizon mengukur Altitude (h) dan Azimuth (A) yang terikat posisi pengamat lokal di bumi.\n   - Ekuatorial mengukur Right Ascension (α) dan Deklinasi (δ) yang bersandar pada perpanjangan ekuator bumi ke kubah langit, relatif tetap terhadap bintang jauh.\n\n2. Segitiga Astronomis Bola:\n   Dalam segitiga bola P-Z-S (Kutub Langit, Zenit Pengamat, Posisi Benda Langit), berlaku aturan kosinus sisi:\n   cos(z) = sin(φ) sin(δ) + cos(φ) cos(δ) cos(t)\n   di mana:\n   - z = jarak zenit (90° - h)\n   - φ = lintang geografis pengamat\n   - δ = deklinasi benda langit\n   - t = sudut waktu lokal (Local Hour Angle)\n\nPenerapan praktis formulasi ini memungkinkan penetapan waktu matahari sejati dan hisab posisi hilal dengan akurasi fraksi detik busur.",
                'file_url' => null,
            ],
            [
                'subject_code' => 'BIOT',
                'title' => 'Portal Riset: Bioprospeksi Enzim Ekstremofil Geotermal Nusantara',
                'type' => 'link',
                'description' => 'Akses rujukan pangkalan data mengenai isolasi DNA polimerase tahan panas dari mikroba vulkanik pegunungan vulkanik Indonesia.',
                'content' => null,
                'file_url' => 'https://bioteknologi.brin.go.id/publikasi/bioprospeksi-enzim',
            ],
            [
                'subject_code' => 'KIMM',
                'title' => 'Rekaman Dialog Pakar: Fabrikasi Elektrolit Padat untuk Baterai Generasi Masa Depan',
                'type' => 'audio',
                'description' => 'Wawancara interaktif dengan peneliti kimia material perihal kinetika transport ion litium dalam kristal garnet LLZO.',
                'content' => null,
                'file_url' => null,
            ],
            [
                'subject_code' => 'TARK',
                'title' => 'Naskah Monograf: Rekonstruksi Jalur Niaga Maritim Sriwijaya dan Samudera Pasai',
                'type' => 'document',
                'description' => 'Studi komparasi kronik pelayaran abad pertengahan mengenai manajemen pelabuhan transit, komoditas kapur barus, dan hukum laut kepulauan.',
                'content' => null,
                'file_url' => null,
            ],
            [
                'subject_code' => 'EKOD',
                'title' => 'Kajian Terapan: Model Pembiayaan Berkelanjutan Musyarakah Mutanaqisah',
                'type' => 'text',
                'description' => 'Analisis komparatif struktur kemitraan kepemilikan modal bertahap dalam mitigasi risiko kredit sektor riil.',
                'content' => "MUSYARAKAH MUTANAQISAH DALAM PRAKTIK PEMBIAYAAN MODERN\n\nMusyarakah Mutanaqisah (MMQ) merupakan perpaduan akad perkongsian kepemilikan aset (syirkah al-milk) dengan janji sewa (ijarah) yang diakhiri pemindahan porsi kepemilikan secara proporsional.\n\nKarakteristik Finansial:\n1. Bank dan nasabah membeli aset bersama-sama dengan rasio penyertaan awal (misal 80% : 20%).\n2. Nasabah menyewa aset tersebut dan membayar sewa bulanan kepada bank sesuai porsi modal bank yang tersisa.\n3. Secara berkala, nasabah menebus unit kepemilikan bank secara bertahap hingga porsi modal nasabah mencapai 100%.\n\nKeunggulan utamanya terletak pada keadilan risiko: nilai sewa berfluktuasi menurut indeks pasar nyata, bukan compounding suku bunga penalti.",
                'file_url' => null,
            ],
            [
                'subject_code' => 'FILM',
                'title' => 'Buku Panduan: Dekonstruksi Bias Kognitif dalam Penyelidikan Empiris',
                'type' => 'document',
                'description' => 'Pedoman metodologis mengidentifikasi confirmation bias, p-hacking dalam pengolahan statistik, dan kaidah falsifikasi Popperian.',
                'content' => null,
                'file_url' => null,
            ],
        ];

        foreach ($materials as $index => $mat) {
            $subj = $subjects->firstWhere('code', $mat['subject_code']) ?? $subjects[$index % $subjects->count()];
            $tch = $teachers[$index % $teachers->count()];
            $cls = $classrooms->isNotEmpty() ? $classrooms[$index % $classrooms->count()] : null;

            LearningMaterial::create([
                'title' => $mat['title'],
                'type' => $mat['type'],
                'description' => $mat['description'],
                'content' => $mat['content'],
                'file_url' => $mat['file_url'],
                'subject_id' => $subj->id,
                'teacher_id' => $tch->id,
                'classroom_id' => ($index < 5 && $cls) ? $cls->id : null,
                'is_published' => true,
            ]);
        }
    }
}
