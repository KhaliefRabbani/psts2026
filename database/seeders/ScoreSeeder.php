<?php

namespace Database\Seeders;

use App\Models\Score;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $scores = [
            // Student 1 - Ahmad Budiman
            ['student_id' => 1, 'subject_id' => 1, 'teacher_id' => 1, 'score' => 85],
            ['student_id' => 1, 'subject_id' => 2, 'teacher_id' => 2, 'score' => 90],
            ['student_id' => 1, 'subject_id' => 3, 'teacher_id' => 2, 'score' => 88],
            // Student 2 - Bela Salsabila
            ['student_id' => 2, 'subject_id' => 1, 'teacher_id' => 1, 'score' => 92],
            ['student_id' => 2, 'subject_id' => 2, 'teacher_id' => 2, 'score' => 95],
            ['student_id' => 2, 'subject_id' => 3, 'teacher_id' => 2, 'score' => 93],
            // Student 3 - Cahya Pratama
            ['student_id' => 3, 'subject_id' => 1, 'teacher_id' => 1, 'score' => 78],
            ['student_id' => 3, 'subject_id' => 2, 'teacher_id' => 2, 'score' => 82],
            ['student_id' => 3, 'subject_id' => 3, 'teacher_id' => 2, 'score' => 80],
            // Student 4 - Dinda Rosita
            ['student_id' => 4, 'subject_id' => 1, 'teacher_id' => 1, 'score' => 88],
            ['student_id' => 4, 'subject_id' => 2, 'teacher_id' => 2, 'score' => 91],
            ['student_id' => 4, 'subject_id' => 3, 'teacher_id' => 2, 'score' => 89],
            // Student 5 - Eka Prasetya
            ['student_id' => 5, 'subject_id' => 1, 'teacher_id' => 1, 'score' => 75],
            ['student_id' => 5, 'subject_id' => 2, 'teacher_id' => 2, 'score' => 79],
            ['student_id' => 5, 'subject_id' => 3, 'teacher_id' => 2, 'score' => 77],
        ];

        foreach ($scores as $score) {
            Score::create($score);
        }
    }
}
