<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    /**
     * Data tenaga pendidik Isykariman.
     */
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'Rendra Mahardika, M.Pd.',
                'email' => 'rendra@isykariman.id',
                'nip' => '197812152005011003',
                'phone' => '082111222001',
                'address' => 'Griya Asri Pratama Blok A No. 12, Sukamaju',
            ],
            [
                'name' => 'Dr. Zahra Permatasari, M.Si.',
                'email' => 'zahra@isykariman.id',
                'nip' => '198309202008012007',
                'phone' => '082111222002',
                'address' => 'Komplek Permata Hijau Residence Kav. 08, Sukamaju',
            ],
            [
                'name' => 'Gading Wirawan, S.T., M.Kom.',
                'email' => 'gading@isykariman.id',
                'nip' => '197506102003011009',
                'phone' => '082111222003',
                'address' => 'Jl. Lembah Pinus Utara No. 27, Sukamaju',
            ],
            [
                'name' => 'Larasati Kusumaningrum, M.Hum.',
                'email' => 'laras@isykariman.id',
                'nip' => '198801182010012005',
                'phone' => '082111222004',
                'address' => 'Pesona Cendekia Regency Blok C-15, Sukamaju',
            ],
            [
                'name' => 'Pradipta Nuswantoro, M.Ed.',
                'email' => 'pradipta@isykariman.id',
                'nip' => '197003042001011011',
                'phone' => '082111222005',
                'address' => 'Boulevard Harmoni Indah No. 44, Sukamaju',
            ],
        ];

        foreach ($teachers as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('rahasia123'),
                    'phone' => $data['phone'],
                    'is_active' => true,
                ]
            );

            $user->syncRoles(['tutor']);

            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => $data['nip'],
                    'address' => $data['address'],
                ]
            );
        }
    }
}
