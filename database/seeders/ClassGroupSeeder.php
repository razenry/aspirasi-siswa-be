<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classX = DB::table('classes')->where('name', 'X')->first();
        $year = DB::table('academic_years')->where('is_active', true)->first();

        DB::table('class_groups')->insert([
            [
                'name' => 'X RPL 1',
                'class_id' => $classX->id,
                'academic_year_id' => $year->id,
                'created_at' => now(),
            ],
            [
                'name' => 'X RPL 2',
                'class_id' => $classX->id,
                'academic_year_id' => $year->id,
                'created_at' => now(),
            ],
        ]);
    }
}
