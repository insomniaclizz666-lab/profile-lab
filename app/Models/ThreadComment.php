<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ThreadComment extends Model
{
    use SoftDeletes;

    protected $table = 'thread_comments';

    protected $fillable = [
        'thread_id',
        'user_id',
        'parent_id',
        'author_nama',
        'author_role',
        'body',
    ];

    public function thread()
    {
        return $this->belongsTo(Thread::class, 'thread_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parent()
    {
        return $this->belongsTo(ThreadComment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(ThreadComment::class, 'parent_id')
            ->with(['user', 'replies'])
            ->orderBy('created_at', 'asc');
    }
}
