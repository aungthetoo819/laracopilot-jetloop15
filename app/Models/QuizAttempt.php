<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'student_id',
        'quiz_id',
        'score',
        'passed',
        'answers',
        'completed_at'
    ];
    
    protected $casts = [
        'score' => 'integer',
        'passed' => 'boolean',
        'answers' => 'array',
        'completed_at' => 'datetime'
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}