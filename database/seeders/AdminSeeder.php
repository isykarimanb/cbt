<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan penambahan akun administrator utama sistem PKBM Bina Insan Kamil.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin = User::updateOrCreate(
            ['email' => 'admin@isykariman.id'],
            [
                'name' => 'Administrator PKBM Bina Insan Kamil',
                'password' => Hash::make('rahasia123'),
                'phone' => '082111222333',
                'is_active' => true,
            ]
        );

        $admin->syncRoles([$role]);
    }
}
