<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SchoolClass extends Model
{
   use HasFactory;

    protected $fillable = [
        'class_name', 'class_code', 'section', 'teacher_id'
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'school_class_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class, 'school_class_id');
    }

    public function exams()
    {
        return $this->hasMany(Exam::class, 'school_class_id');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class, 'class_id');
    }

    public function classSubjectTeachers()
    {
        return $this->hasMany(ClassSubjectTeacher::class, 'school_class_id');
    }
}
