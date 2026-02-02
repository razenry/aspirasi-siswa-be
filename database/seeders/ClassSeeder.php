<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = ['X', 'XI', 'XII'];

        foreach ($classes as $class) {
            DB::table('classes')->insert([
                'name' => $class,
                'created_at' => now(),
            ]);
        }
    }
}
