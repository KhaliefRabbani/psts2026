<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grades = Grade::all();

        $students = [
            // Grade X-A
            ['nis' => '2024001', 'name' => 'Ahmad Budiman', 'gender' => 'L', 'birth_place' => 'Jakarta', 'birth_date' => '2008-05-15', 'grade_id' => 1, 'photo' => 'students/students_1.jpg'],
            ['nis' => '2024002', 'name' => 'Bela Salsabila', 'gender' => 'P', 'birth_place' => 'Bandung', 'birth_date' => '2008-07-22', 'grade_id' => 1, 'photo' => 'students/students_2.jpg'],
            ['nis' => '2024003', 'name' => 'Cahya Pratama', 'gender' => 'L', 'birth_place' => 'Surabaya', 'birth_date' => '2008-03-10', 'grade_id' => 1, 'photo' => 'students/students_3.jpg'],
            ['nis' => '2024004', 'name' => 'Dinda Rosita', 'gender' => 'P', 'birth_place' => 'Medan', 'birth_date' => '2008-09-18', 'grade_id' => 1, 'photo' => 'students/students_4.jpg'],
            ['nis' => '2024005', 'name' => 'Eka Prasetya', 'gender' => 'L', 'birth_place' => 'Yogyakarta', 'birth_date' => '2008-11-12', 'grade_id' => 1, 'photo' => 'students/students_5.jpg'],
            // Grade X-B
            ['nis' => '2024006', 'name' => 'Farah Nabila', 'gender' => 'P', 'birth_place' => 'Jakarta', 'birth_date' => '2008-02-20', 'grade_id' => 2, 'photo' => 'students/students_6.jpg'],
            ['nis' => '2024007', 'name' => 'Gandi Wijaya', 'gender' => 'L', 'birth_place' => 'Bandung', 'birth_date' => '2008-08-14', 'grade_id' => 2, 'photo' => 'students/students_7.jpg'],
            ['nis' => '2024008', 'name' => 'Hana Kristina', 'gender' => 'P', 'birth_place' => 'Surabaya', 'birth_date' => '2008-06-08', 'grade_id' => 2, 'photo' => 'students/students_8.jpg'],
            ['nis' => '2024009', 'name' => 'Irfan Hakim', 'gender' => 'L', 'birth_place' => 'Medan', 'birth_date' => '2008-04-25', 'grade_id' => 2, 'photo' => 'students/students_9.jpg'],
            ['nis' => '2024010', 'name' => 'Jelita Sari', 'gender' => 'P', 'birth_place' => 'Yogyakarta', 'birth_date' => '2008-10-30', 'grade_id' => 2, 'photo' => 'students/students_10.jpg'],
            // Grade XI-A
            ['nis' => '2023001', 'name' => 'Krisna Dewanto', 'gender' => 'L', 'birth_place' => 'Jakarta', 'birth_date' => '2007-05-12', 'grade_id' => 3, 'photo' => 'students/students_11.jpg'],
            ['nis' => '2023002', 'name' => 'Luna Hartono', 'gender' => 'P', 'birth_place' => 'Bandung', 'birth_date' => '2007-07-28', 'grade_id' => 3, 'photo' => 'students/students_12.jpg'],
            ['nis' => '2023003', 'name' => 'Mira Sutrisno', 'gender' => 'P', 'birth_place' => 'Surabaya', 'birth_date' => '2007-03-15', 'grade_id' => 3, 'photo' => 'students/students_13.jpg'],
            ['nis' => '2023004', 'name' => 'Novan Julianto', 'gender' => 'L', 'birth_place' => 'Medan', 'birth_date' => '2007-09-22', 'grade_id' => 3, 'photo' => 'students/students_14.jpg'],
            ['nis' => '2023005', 'name' => 'Olivia Putri', 'gender' => 'P', 'birth_place' => 'Yogyakarta', 'birth_date' => '2007-11-08', 'grade_id' => 3, 'photo' => 'students/students_15.jpg'],
            // Grade XI-B
            ['nis' => '2023006', 'name' => 'Pandu Wiranto', 'gender' => 'L', 'birth_place' => 'Jakarta', 'birth_date' => '2007-01-20', 'grade_id' => 4, 'photo' => 'students/students_16.jpg'],
            ['nis' => '2023007', 'name' => 'Qila Damayanti', 'gender' => 'P', 'birth_place' => 'Bandung', 'birth_date' => '2007-08-16', 'grade_id' => 4, 'photo' => 'students/students_17.jpg'],
            ['nis' => '2023008', 'name' => 'Raga Satria', 'gender' => 'L', 'birth_place' => 'Surabaya', 'birth_date' => '2007-06-11', 'grade_id' => 4, 'photo' => 'students/students_18.jpg'],
            ['nis' => '2023009', 'name' => 'Sita Kumala', 'gender' => 'P', 'birth_place' => 'Medan', 'birth_date' => '2007-04-19', 'grade_id' => 4, 'photo' => 'students/students_19.jpg'],
            ['nis' => '2023010', 'name' => 'Tito Mandala', 'gender' => 'L', 'birth_place' => 'Yogyakarta', 'birth_date' => '2007-10-02', 'grade_id' => 4, 'photo' => 'students/students_20.jpg'],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
