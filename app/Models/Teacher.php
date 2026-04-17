<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'name',
        'gender',
        'birth_place',
        'birth_date',
        'phone',
        'photo',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function grades()
    {
        return $this->belongsToMany(Grade::class, 'teacher_grades');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subjects');
    }

    public function teacherGrades()
    {
        return $this->hasMany(TeacherGrade::class);
    }

    public function teacherSubjects()
    {
        return $this->hasMany(TeacherSubject::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
