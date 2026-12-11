<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TeacherAttendanceSeeder extends Seeder
{
    /**
     * Jalankan penambahan data riwayat presensi tutor PKBM Bina Insan Kamil.
     */
    public function run(): void
    {
        $teachers = Teacher::all();

        if ($teachers->isEmpty()) {
            return;
        }

        // Koordinat kampus PKBM Bina Insan Kamil (simulasi Bandung / Jakarta)
        $baseLat = -6.2088;
        $baseLng = 106.8456;

        // Buat data presensi untuk 7 hari terakhir termasuk hari ini
        for ($day = 6; $day >= 0; $day--) {
            $date = Carbon::today()->subDays($day);

            // Lewati hari Minggu
            if ($date->isSunday()) {
                continue;
            }

            foreach ($teachers as $idx => $teacher) {
                // Hari ini (day 0): tutor terakhir belum presensi datang untuk simulasi belum absen
                if ($day === 0 && $idx === 4) {
                    continue;
                }

                $status = 'hadir';
                $checkInHour = rand(7, 8);
                $checkInMin = rand(5, 50);

                $checkInTime = sprintf('%02d:%02d:00', $checkInHour, $checkInMin);
                $checkOutHour = rand(14, 16);
                $checkOutMin = rand(10, 50);
                // Hari ini: sebagian belum presensi pulang
                $checkOutTime = ($day === 0 && $idx >= 2) ? null : sprintf('%02d:%02d:00', $checkOutHour, $checkOutMin);

                // Sedikit variasi koordinat GPS dalam radius 100 meter
                $latOffset = (rand(-50, 50) / 100000);
                $lngOffset = (rand(-50, 50) / 100000);

                TeacherAttendance::updateOrCreate(
                    [
                        'teacher_id' => $teacher->id,
                        'date' => $date->toDateString(),
                    ],
                    [
                        'check_in_time' => $checkInTime,
                        'check_in_photo' => 'images/logo-pkbm.jpg',
                        'check_in_lat' => ($baseLat + $latOffset),
                        'check_in_lng' => ($baseLng + $lngOffset),
                        'check_in_address' => 'Kampus Utama PKBM Bina Insan Kamil',
                        'check_out_time' => $checkOutTime,
                        'check_out_photo' => $checkOutTime ? 'images/logo-pkbm.jpg' : null,
                        'check_out_lat' => $checkOutTime ? ($baseLat + $latOffset) : null,
                        'check_out_lng' => $checkOutTime ? ($baseLng + $lngOffset) : null,
                        'check_out_address' => $checkOutTime ? 'Kampus Utama PKBM Bina Insan Kamil' : null,
                        'status' => 'hadir',
                        'notes' => 'Mengajar tatap muka dan pendampingan tutorial modul mandiri.',
                    ]
                );
            }
        }
    }
}
