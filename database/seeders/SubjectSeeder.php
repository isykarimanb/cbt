<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Kurikulum mata pelajaran terpadu Isykariman.
     */
    public function run(): void
    {
        $teachers = Teacher::orderBy('id')->get();

        $subjects = [
            [
                'code' => 'ALGO',
                'name' => 'Algoritma & Rekayasa Komputasi',
                'credits' => 4,
                'description' => 'Kajian logika komputasional terapan, analisis efisiensi kompleksitas waktu-ruang, struktur data dinamis, dan perancangan algoritma modular.',
            ],
            [
                'code' => 'KALK',
                'name' => 'Kalkulus & Pemodelan Analitik',
                'credits' => 4,
                'description' => 'Eksplorasi kalkulus diferensial dan integral, optimasi fungsi peubah ganda, persamaan diferensial sederhana, dan aproksimasi numerik fenomena alam.',
            ],
            [
                'code' => 'ASTF',
                'name' => 'Astrofisika & Falak Modern',
                'credits' => 3,
                'description' => 'Mekanika orbit tata surya, spektrometri fotonik bintang, sistem kalender berbasis presisi astronomis, dan pemrosesan citra teleskop digital.',
            ],
            [
                'code' => 'BIOT',
                'name' => 'Bioteknologi & Sains Lingkungan',
                'credits' => 3,
                'description' => 'Genomika fungsional mikrobia, bioremediasi polutan industri, teknologi kultur jaringan, dan dinamika konservasi biodiversitas kepulauan.',
            ],
            [
                'code' => 'KIMM',
                'name' => 'Kimia Material Maju & Nanoteknologi',
                'credits' => 3,
                'description' => 'Studi struktur kristal zat padat, termodinamika permukaan, katalisis hijau, polimer pintar, dan fabrikasi sel fotovoltaik generasi baru.',
            ],
            [
                'code' => 'TARK',
                'name' => 'Tarikh Peradaban & Sejarah Maritim',
                'credits' => 2,
                'description' => 'Rekonstruksi geopolitik jalur rempah kepulauan nusantara, peradaban bahari, interaksi naskah manuskrip klasik, dan transformasi kelembagaan sosial.',
            ],
            [
                'code' => 'EKOD',
                'name' => 'Ekonomi Terapan & Muamalah Modern',
                'credits' => 3,
                'description' => 'Teori mikro-makro ekonomi perilaku, analisis instrumen pembiayaan berbasis bagi hasil, audit tata kelola usaha, dan dinamika pasar digital etis.',
            ],
            [
                'code' => 'FILM',
                'name' => 'Filsafat Ilmu & Komunikasi Ilmiah',
                'credits' => 2,
                'description' => 'Epistemologi penyelidikan ilmiah, metodologi riset kritis, etika perancangan teknologi otomasi, dan kemahiran penulisan argumentasi akademik bertaraf internasional.',
            ],
        ];

        foreach ($subjects as $idx => $s) {
            $teacherId = $teachers->isNotEmpty() ? $teachers[$idx % $teachers->count()]->id : null;

            Subject::updateOrCreate(
                ['code' => $s['code']],
                [
                    'name' => $s['name'],
                    'credits' => $s['credits'],
                    'description' => $s['description'],
                    'teacher_id' => $teacherId,
                ]
            );
        }
    }
}
