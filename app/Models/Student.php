<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'name',
        'gender',
        'birth_place',
        'birth_date',
        'grade_id',
        'photo',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class);
    }
}
