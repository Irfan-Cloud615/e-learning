<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    protected $primaryKey = 'id_discussion';

    protected $fillable = [
        'class_session_id',
        'user_id',
        'parent_id',
        'comment'
    ];

    public function classSession()
    {
        return $this->belongsTo(ClassSession::class, 'class_session_id', 'id_class_session');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function replies()
    {
        return $this->hasMany(Discussion::class, 'parent_id', 'id_discussion')->orderBy('created_at', 'asc');
    }

    public function parent()
    {
        return $this->belongsTo(Discussion::class, 'parent_id', 'id_discussion');
    }
}
