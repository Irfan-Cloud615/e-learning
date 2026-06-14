<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $primaryKey = 'id_enroll';
    protected $fillable = [
        'student_id',
        'classroom_id'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'id_user');
    }

    public function classroom()
    {
        return $this->belongsTo(ClassRoom::class, 'classroom_id', 'id_classroom');
    }
}
