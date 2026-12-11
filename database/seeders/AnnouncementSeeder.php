<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Warta dan pengumuman resmi lingkungan pembelajaran PKBM Bina Insan Kamil.
     */
    public function run(): void
    {
        Announcement::query()->delete();

        $announcements = [
            [
                'title' => 'Sosialisasi Persiapan Uji Kesetaraan (UK) Nasional 2026',
                'content' => 'PKBM Bina Insan Kamil mengimbau seluruh warga belajar tingkat akhir (Paket A, Paket B, dan Paket C) untuk melengkapi verifikasi data induk kependudukan (NIK/NISN) sebelum gladi bersih Uji Kesetaraan Nasional. Jadwal pendampingan belajar intensif dan simulasi CBT dapat diakses pada menu portal ujian masing-masing.',
                'target' => 'all',
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Lokakarya Kurikulum Merdeka & Bank Soal Asesmen Kesetaraan',
                'content' => 'Seluruh bapak/ibu tutor dan pendidik diundang menghadiri workshop penyusunan bank soal HOTS (Higher Order Thinking Skills) dan rubrik penilaian portofolio vokasi kesetaraan di lingkungan PKBM Bina Insan Kamil. Acara bertempat di Aula Utama PKBM pada Sabtu, 4 Oktober 2026 pukul 08.30 WIB.',
                'target' => 'teacher',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Panduan & Tata Tertib Ujian Berbasis Komputer (CBT)',
                'content' => 'Warga belajar diwajibkan memeriksa token ujian dan kelancaran sambungan peramban sebelum waktu pengerjaan dimulai. Sistem dilengkapi pengawasan deteksi perpindahan jendela ujian untuk menjaga integritas dan kejujuran akademik warga belajar binaan.',
                'target' => 'student',
                'is_published' => true,
                'published_at' => now()->subHours(8),
            ],
            [
                'title' => 'Distribusi Modul Pembelajaran Mandiri & Pengayaan Vokasi',
                'content' => 'Modul digital semester ganjil telah diperbarui dan dapat diakses langsung melalui modul Materi Belajar. Warga belajar dapat berdiskusi aktif bersama tutor pengampu melalui dialog interaktif tugas terstruktur.',
                'target' => 'all',
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Pendaftaran Program Magang & Keterampilan Wirausaha Mandiri',
                'content' => 'Dibuka pendaftaran unit keterampilan vokasi desain digital dan tata boga bagi warga belajar Paket C semester genap. Kuota terbatas 25 peserta per angkatan.',
                'target' => 'student',
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::create($item);
        }
    }
}
