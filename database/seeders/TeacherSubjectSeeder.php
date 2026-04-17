<?php

namespace Database\Seeders;

use App\Models\TeacherSubject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherSubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teacherSubjects = [
            ['teacher_id' => 1, 'subject_id' => 1], // Budi - Matematika
            ['teacher_id' => 2, 'subject_id' => 2], // Siti - Bahasa Indonesia
            ['teacher_id' => 2, 'subject_id' => 3], // Siti - Bahasa Inggris
            ['teacher_id' => 3, 'subject_id' => 4], // Adi - Fisika
            ['teacher_id' => 4, 'subject_id' => 5], // Dewi - Kimia
            ['teacher_id' => 5, 'subject_id' => 6], // Hendra - Biologi
            ['teacher_id' => 6, 'subject_id' => 7], // Linda - Sejarah
            ['teacher_id' => 1, 'subject_id' => 8], // Budi - Geografi
            ['teacher_id' => 3, 'subject_id' => 9], // Adi - PKn
        ];

        foreach ($teacherSubjects as $teacherSubject) {
            TeacherSubject::create($teacherSubject);
        }
    }
}
