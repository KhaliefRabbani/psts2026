<?php

namespace Database\Seeders;

use App\Models\TeacherGrade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teacherGrades = [
            ['teacher_id' => 1, 'grade_id' => 1],
            ['teacher_id' => 2, 'grade_id' => 1],
            ['teacher_id' => 3, 'grade_id' => 2],
            ['teacher_id' => 4, 'grade_id' => 2],
            ['teacher_id' => 5, 'grade_id' => 3],
            ['teacher_id' => 6, 'grade_id' => 3],
            ['teacher_id' => 1, 'grade_id' => 4],
            ['teacher_id' => 2, 'grade_id' => 4],
            ['teacher_id' => 3, 'grade_id' => 5],
            ['teacher_id' => 4, 'grade_id' => 5],
            ['teacher_id' => 5, 'grade_id' => 6],
            ['teacher_id' => 6, 'grade_id' => 6],
        ];

        foreach ($teacherGrades as $teacherGrade) {
            TeacherGrade::create($teacherGrade);
        }
    }
}
