<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'instructor_id',
        'duration_hours',
        'level',
        'price',
        'active'
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'duration_hours' => 'integer',
        'active' => 'boolean'
    ];
    
    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }
    
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }
    
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
    
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}