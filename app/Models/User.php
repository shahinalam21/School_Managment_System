<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
   use HasFactory;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'otp', 'profile_image', 'status'
    ];

    // Relation: User hasOne Teacher
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    // Relation: User hasOne Student
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    // Relation: User hasOne Staff
    public function staff()
    {
        return $this->hasOne(Staff::class);
    }

    // Relation: User hasMany Announcements
    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

}
