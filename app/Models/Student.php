<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'active'
    ];
    
    protected $casts = [
        'active' => 'boolean'
    ];
    
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
    
    public function lessonCompletions()
    {
        return $this->hasMany(LessonCompletion::class);
    }
    
    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}