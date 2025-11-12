<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
   use HasFactory;

    protected $fillable = [
        'user_id', 'designation', 'subject', 'joining_date', 'salary', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClasses()
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function classSubjectTeachers()
    {
        return $this->hasMany(ClassSubjectTeacher::class);
    }
}
