<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class ClassroomSeeder extends Seeder
{
    /**
     * Data rombongan belajar (rombel) Pendidikan Kesetaraan PKBM Bina Insan Kamil.
     */
    public function run(): void
    {
        $teachers = Teacher::orderBy('id')->get();

        $rombelList = [
            ['name' => 'Paket A (Tingkat 6 / SD)', 'level' => 6, 'capacity' => 25, 'academic_year' => '2025/2026'],
            ['name' => 'Paket B (Tingkat 9 / SMP)', 'level' => 9, 'capacity' => 30, 'academic_year' => '2025/2026'],
            ['name' => 'Paket C - MIPA 1 (Tingkat 10)', 'level' => 10, 'capacity' => 30, 'academic_year' => '2025/2026'],
            ['name' => 'Paket C - IPS 1 (Tingkat 10)', 'level' => 10, 'capacity' => 30, 'academic_year' => '2025/2026'],
            ['name' => 'Paket C - MIPA 2 (Tingkat 11)', 'level' => 11, 'capacity' => 30, 'academic_year' => '2025/2026'],
            ['name' => 'Paket C - Akhir (Tingkat 12 / UK)', 'level' => 12, 'capacity' => 30, 'academic_year' => '2025/2026'],
        ];

        foreach ($rombelList as $idx => $rombel) {
            $homeroomId = $teachers->isNotEmpty() ? $teachers[$idx % $teachers->count()]->id : null;

            Classroom::updateOrCreate(
                ['name' => $rombel['name'], 'academic_year' => $rombel['academic_year']],
                [
                    'level' => $rombel['level'],
                    'capacity' => $rombel['capacity'],
                    'homeroom_teacher_id' => $homeroomId,
                ]
            );
        }
    }
}
