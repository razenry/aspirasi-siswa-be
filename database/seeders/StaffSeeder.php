<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffs = [
            [
                'name' => 'Pak Budi',
                'email' => 'budi.guru@sekolah.test',
                'role' => 'guru',
            ],
            [
                'name' => 'Bu Sari',
                'email' => 'sari.guru@sekolah.test',
                'role' => 'petugas',
            ],
            [
                'name' => 'Operator Sekolah',
                'email' => 'operator@sekolah.test',
                'role' => 'petugas',
            ],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@sekolah.test',
                'role' => 'admin',
            ],
        ];

        foreach ($staffs as $staff) {
            User::firstOrCreate(
                ['email' => $staff['email']],
                [
                    'name' => $staff['name'],
                    'password' => Hash::make('password'),
                    'role' => $staff['role'],
                    'is_active' => true,
                ]
            );
        }
    }
}
