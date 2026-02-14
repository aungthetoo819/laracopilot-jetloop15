<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use App\Models\Certificate;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $totalInstructors = Instructor::count();
        $totalCourses = Course::count();
        $totalStudents = Student::count();
        $activeEnrollments = Enrollment::where('status', 'active')->count();
        $completedEnrollments = Enrollment::where('status', 'completed')->count();
        $certificatesIssued = Certificate::count();
        
        $enrollmentRate = $totalStudents > 0 
            ? round(($activeEnrollments / $totalStudents) * 100, 1) 
            : 0;
        
        $completionRate = $activeEnrollments > 0 
            ? round(($completedEnrollments / ($activeEnrollments + $completedEnrollments)) * 100, 1) 
            : 0;
        
        $recentEnrollments = Enrollment::with(['student', 'course'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        $popularCourses = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalInstructors',
            'totalCourses',
            'totalStudents',
            'activeEnrollments',
            'completedEnrollments',
            'certificatesIssued',
            'enrollmentRate',
            'completionRate',
            'recentEnrollments',
            'popularCourses'
        ));
    }
}