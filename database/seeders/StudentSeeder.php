<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classGroup = DB::table('class_groups')->where('name', 'X RPL 1')->first();

        if (!$classGroup) {
            $this->command->warn('Class group tidak ditemukan, StudentSeeder dilewati.');
            return;
        }

        $students = [
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@example.com',
                'nis' => '2024001',
            ],
            [
                'name' => 'Siti Aisyah',
                'email' => 'aisyah@example.com',
                'nis' => '2024002',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'nis' => '2024003',
            ],
        ];

        foreach ($students as $student) {
            // 1. Buat user
            $user = User::firstOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('password'),
                    'role' => 'user',
                    'is_active' => true,
                ]
            );

            // 2. Hubungkan ke tabel students
            DB::table('students')->updateOrInsert(
                ['user_id' => $user->id],
                [
                    'class_group_id' => $classGroup->id,
                    'nis' => $student['nis'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
