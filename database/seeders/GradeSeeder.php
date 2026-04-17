<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grades = [
            ['name' => 'X-A', 'capacity' => 40, 'filled' => 0],
            ['name' => 'X-B', 'capacity' => 40, 'filled' => 0],
            ['name' => 'XI-A', 'capacity' => 38, 'filled' => 0],
            ['name' => 'XI-B', 'capacity' => 38, 'filled' => 0],
            ['name' => 'XII-A', 'capacity' => 35, 'filled' => 0],
            ['name' => 'XII-B', 'capacity' => 35, 'filled' => 0],
        ];

        foreach ($grades as $grade) {
            Grade::create($grade);
        }
    }
}
