<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    
    protected $fillable = ['lecturer_name'];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'lecturer_student', 'lecturer_id', 'student_id');
    }

    public function subject()
    {
        return $this->hasOne(Subject::class, 'lecturer_id');
    }
}

