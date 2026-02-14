<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $lessons = Lesson::with('course')
            ->orderBy('course_id')
            ->orderBy('order')
            ->paginate(15);
        
        return view('admin.lessons.index', compact('lessons'));
    }
    
    public function create()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $courses = Course::where('active', true)->get();
        return view('admin.lessons.create', compact('courses'));
    }
    
    public function store(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
            'content' => 'nullable|string'
        ]);
        
        Lesson::create($validated);
        return redirect()->route('admin.lessons.index')->with('success', 'Lesson created successfully!');
    }
    
    public function edit($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $lesson = Lesson::findOrFail($id);
        $courses = Course::where('active', true)->get();
        return view('admin.lessons.edit', compact('lesson', 'courses'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
            'content' => 'nullable|string'
        ]);
        
        $lesson = Lesson::findOrFail($id);
        $lesson->update($validated);
        return redirect()->route('admin.lessons.index')->with('success', 'Lesson updated successfully!');
    }
    
    public function destroy($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        Lesson::findOrFail($id)->delete();
        return redirect()->route('admin.lessons.index')->with('success', 'Lesson deleted successfully!');
    }
}