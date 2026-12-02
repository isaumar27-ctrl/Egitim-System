<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable=[
        'course_id',
        'user_id',
         'title',
         'content',
         'status',
         'file_path',
    ];
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
