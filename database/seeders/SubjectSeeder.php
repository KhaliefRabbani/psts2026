<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            ['name' => 'Matematika', 'sks' => 4],
            ['name' => 'Bahasa Indonesia', 'sks' => 3],
            ['name' => 'Bahasa Inggris', 'sks' => 3],
            ['name' => 'Fisika', 'sks' => 3],
            ['name' => 'Kimia', 'sks' => 3],
            ['name' => 'Biologi', 'sks' => 3],
            ['name' => 'Sejarah', 'sks' => 2],
            ['name' => 'Geografi', 'sks' => 2],
            ['name' => 'Pendidikan Kewarganegaraan', 'sks' => 2],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}
