<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $primaryKey = 'id_classroom';
    protected $table = 'classrooms';

    protected $fillable = [
        'teacher_id',
        'subject_id',
        'name',
        'academic_year',
        'semester',
        'enrollment_code'
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id', 'id_subject');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id', 'id_user');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'classroom_id', 'id_classroom');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments', 'classroom_id', 'student_id')->withPivot('created_at');
    }
}
