<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSession extends Model
{
    protected $primaryKey = 'id_class_session';
    protected $fillable = [
        'classroom_id',
        'session_title',
        'status',
        'opened_at',
        'closed_at'
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'class_session_id', 'id_class_session');
    }

    public function classroom()
    {
        return $this->belongsTo(ClassRoom::class, 'classroom_id', 'id_classroom');
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'class_session_id', 'id_class_session');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'class_session_id', 'id_class_session');
    }

    public function discussions()
    {
        return $this->hasMany(Discussion::class, 'class_session_id', 'id_class_session');
    }
}
