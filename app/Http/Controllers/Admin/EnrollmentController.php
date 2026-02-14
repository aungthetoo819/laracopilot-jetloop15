<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use App\Models\Certificate;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $enrollments = Enrollment::with(['student', 'course'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.enrollments.index', compact('enrollments'));
    }
    
    public function store(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id'
        ]);
        
        $existing = Enrollment::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->first();
        
        if ($existing) {
            return back()->withErrors(['error' => 'Student already enrolled in this course']);
        }
        
        $enrollment = Enrollment::create([
            'student_id' => $validated['student_id'],
            'course_id' => $validated['course_id'],
            'status' => 'active',
            'progress_percentage' => 0
        ]);
        
        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment created successfully!');
    }
    
    public function destroy($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        Enrollment::findOrFail($id)->delete();
        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment deleted successfully!');
    }
}