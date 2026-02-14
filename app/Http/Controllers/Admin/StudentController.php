<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $students = Student::withCount(['enrollments', 'certificates'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.students.index', compact('students'));
    }
    
    public function show($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $student = Student::with(['enrollments.course', 'certificates.course'])
            ->withCount(['enrollments', 'certificates'])
            ->findOrFail($id);
        
        return view('admin.students.show', compact('student'));
    }
}