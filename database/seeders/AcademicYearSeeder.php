<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('academic_years')->insert([
            [
                'name' => '2024/2025',
                'is_active' => true,
                'created_at' => now(),
            ],
            [
                'name' => '2025/2026',
                'is_active' => false,
                'created_at' => now(),
            ],
        ]);
    }
}
