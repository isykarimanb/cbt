<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Data peserta didik aktif Isykariman.
     */
    public function run(): void
    {
        $classrooms = Classroom::orderBy('id')->get();

        $firstNames = [
            'Galaksi', 'Nebula', 'Aurora', 'Vega', 'Orion',
            'Lyra', 'Altair', 'Carina', 'Deneb', 'Eridani',
            'Faros', 'Gaia', 'Helios', 'Indra', 'Jora',
            'Kaya', 'Lumina', 'Mirza', 'Nayla', 'Prada'
        ];

        $lastNames = [
            'Anantara', 'Baskara', 'Cahyadi', 'Darmawan', 'Elvaretta',
            'Firdauzi', 'Gunawan', 'Hadinata', 'Iswara', 'Jayantika'
        ];

        $counter = 1;
        foreach ($classrooms as $classroom) {
            $studentCount = 5; // 5 per kelas sebagai representasi data
            for ($i = 0; $i < $studentCount; $i++) {
                $fn = $firstNames[($counter - 1) % count($firstNames)];
                $ln = $lastNames[($counter - 1) % count($lastNames)];
                $fullName = "{$fn} {$ln}";
                $email = strtolower("{$fn}.{$ln}") . $counter . '@isykariman.id';

                $user = User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $fullName,
                        'password' => Hash::make('rahasia123'),
                        'phone' => '0838' . str_pad($counter, 8, '0', STR_PAD_LEFT),
                        'is_active' => true,
                    ]
                );

                $user->syncRoles(['siswa']);

                Student::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'classroom_id' => $classroom->id,
                        'nis' => 'IK' . str_pad($counter, 5, '0', STR_PAD_LEFT),
                        'nisn' => '30' . str_pad($counter + 100, 8, '0', STR_PAD_LEFT),
                        'gender' => ($i % 2 === 0) ? 'L' : 'P',
                        'birth_date' => now()->subYears(16)->subMonths($i * 2)->subDays(rand(1, 28))->toDateString(),
                        'address' => 'Jl. Cendekia Muda No. ' . ($counter * 2) . ', Sukamaju',
                    ]
                );

                $counter++;
            }
        }
    }
}
