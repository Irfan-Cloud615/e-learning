<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $primaryKey = 'id_material';

    protected $fillable = [
        'class_session_id',
        'title',
        'description',
        'file_path'
    ];

    public function classSession()
    {
        return $this->belongsTo(ClassSession::class, 'class_session_id', 'id_class_session');
    }
}
