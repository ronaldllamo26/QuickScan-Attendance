<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name', 'student_id', 'course', 'year_level', 'qr_code'
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}