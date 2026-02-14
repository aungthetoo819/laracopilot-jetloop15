<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'status',
        'progress_percentage',
        'completed_at'
    ];
    
    protected $casts = [
        'progress_percentage' => 'integer',
        'completed_at' => 'datetime'
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}