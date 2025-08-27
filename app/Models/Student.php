<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = ['student_id'];
    protected $fillable = ['student_name'];

    public function lecturers()
    {
        return $this->belongsToMany(Lecturer::class, 'lecturer_student', 'student_id', 'lecturer_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subject', 'student_id', 'subject_id');
    }
}

