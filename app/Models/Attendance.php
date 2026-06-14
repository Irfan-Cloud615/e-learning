<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $primaryKey = 'id_attendance';
    protected $fillable = [
        'class_session_id',
        'student_id',
        'clock_in',
        'status'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'id_user');
    }

    public function classSession()
    {
        return $this->belongsTo(ClassSession::class, 'class_session_id', 'id_class_session');
    }
}
