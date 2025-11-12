<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'staff_id', 'designation', 'joining_date', 'salary', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
