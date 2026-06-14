<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $primaryKey = 'id_assignment';

    protected $fillable = [
        'class_session_id',
        'title',
        'instructions',
        'file_path',
        'deadline_at'
    ];

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'assignment_id', 'id_assignment');
    }

    public function classSession()
    {
        return $this->belongsTo(ClassSession::class, 'class_session_id', 'id_class_session');
    }
}
