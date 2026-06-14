<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $primaryKey = 'id_submission';

    protected  $fillable = [
        'assignment_id',
        'student_id',
        'file_path',
        'submitted_at',
        'grade',
        'teacher_feedback'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'id_user');
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id', 'id_assignment');
    }
}
