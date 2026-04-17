<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            ['nip' => '198505152008011001', 'name' => 'Budi Santoso, S.Pd', 'gender' => 'L', 'birth_place' => 'Semarang', 'birth_date' => '1985-05-15', 'phone' => '08123456789', 'photo' => 'teachers/teachers_1.jpg'],
            ['nip' => '198703202009022002', 'name' => 'Siti Nurhaliza, S.Pd', 'gender' => 'P', 'birth_place' => 'Jakarta', 'birth_date' => '1987-03-20', 'phone' => '08234567890', 'photo' => 'teachers/teachers_2.jpg'],
            ['nip' => '198801102010033003', 'name' => 'Adi Pratama, S.Pd', 'gender' => 'L', 'birth_place' => 'Bandung', 'birth_date' => '1988-01-10', 'phone' => '08345678901', 'photo' => 'teachers/teachers_3.jpg'],
            ['nip' => '199002152011044004', 'name' => 'Dewi Lestari, S.Pd', 'gender' => 'P', 'birth_place' => 'Yogyakarta', 'birth_date' => '1990-02-15', 'phone' => '08456789012', 'photo' => 'teachers/teachers_4.jpg'],
            ['nip' => '198904102012055005', 'name' => 'Hendra Wijaya, S.Pd', 'gender' => 'L', 'birth_place' => 'Surabaya', 'birth_date' => '1989-04-10', 'phone' => '08567890123', 'photo' => 'teachers/teachers_5.jpg'],
            ['nip' => '199105252013066006', 'name' => 'Linda Setiawati, S.Pd', 'gender' => 'P', 'birth_place' => 'Medan', 'birth_date' => '1991-05-25', 'phone' => '08678901234', 'photo' => 'teachers/teachers_6.jpg'],
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }
    }
}
