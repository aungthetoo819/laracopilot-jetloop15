<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'video_url',
        'duration_minutes',
        'order',
        'content'
    ];
    
    protected $casts = [
        'duration_minutes' => 'integer',
        'order' => 'integer'
    ];
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function completions()
    {
        return $this->hasMany(LessonCompletion::class);
    }
}