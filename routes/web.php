<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\StudentController;

Route::get('/', function () { return view('welcome'); });

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Instructors
Route::get('/admin/instructors', [InstructorController::class, 'index'])->name('admin.instructors.index');
Route::get('/admin/instructors/create', [InstructorController::class, 'create'])->name('admin.instructors.create');
Route::post('/admin/instructors', [InstructorController::class, 'store'])->name('admin.instructors.store');
Route::get('/admin/instructors/{id}/edit', [InstructorController::class, 'edit'])->name('admin.instructors.edit');
Route::put('/admin/instructors/{id}', [InstructorController::class, 'update'])->name('admin.instructors.update');
Route::delete('/admin/instructors/{id}', [InstructorController::class, 'destroy'])->name('admin.instructors.destroy');

// Courses
Route::get('/admin/courses', [CourseController::class, 'index'])->name('admin.courses.index');
Route::get('/admin/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
Route::post('/admin/courses', [CourseController::class, 'store'])->name('admin.courses.store');
Route::get('/admin/courses/{id}', [CourseController::class, 'show'])->name('admin.courses.show');
Route::get('/admin/courses/{id}/edit', [CourseController::class, 'edit'])->name('admin.courses.edit');
Route::put('/admin/courses/{id}', [CourseController::class, 'update'])->name('admin.courses.update');
Route::delete('/admin/courses/{id}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');

// Lessons
Route::get('/admin/lessons', [LessonController::class, 'index'])->name('admin.lessons.index');
Route::get('/admin/lessons/create', [LessonController::class, 'create'])->name('admin.lessons.create');
Route::post('/admin/lessons', [LessonController::class, 'store'])->name('admin.lessons.store');
Route::get('/admin/lessons/{id}/edit', [LessonController::class, 'edit'])->name('admin.lessons.edit');
Route::put('/admin/lessons/{id}', [LessonController::class, 'update'])->name('admin.lessons.update');
Route::delete('/admin/lessons/{id}', [LessonController::class, 'destroy'])->name('admin.lessons.destroy');

// Quizzes
Route::get('/admin/quizzes', [QuizController::class, 'index'])->name('admin.quizzes.index');
Route::get('/admin/quizzes/create', [QuizController::class, 'create'])->name('admin.quizzes.create');
Route::post('/admin/quizzes', [QuizController::class, 'store'])->name('admin.quizzes.store');
Route::get('/admin/quizzes/{id}/edit', [QuizController::class, 'edit'])->name('admin.quizzes.edit');
Route::put('/admin/quizzes/{id}', [QuizController::class, 'update'])->name('admin.quizzes.update');
Route::delete('/admin/quizzes/{id}', [QuizController::class, 'destroy'])->name('admin.quizzes.destroy');

// Students
Route::get('/admin/students', [StudentController::class, 'index'])->name('admin.students.index');
Route::get('/admin/students/{id}', [StudentController::class, 'show'])->name('admin.students.show');

// Enrollments
Route::get('/admin/enrollments', [EnrollmentController::class, 'index'])->name('admin.enrollments.index');
Route::post('/admin/enrollments', [EnrollmentController::class, 'store'])->name('admin.enrollments.store');
Route::delete('/admin/enrollments/{id}', [EnrollmentController::class, 'destroy'])->name('admin.enrollments.destroy');

// Certificates
Route::get('/admin/certificates', [CertificateController::class, 'index'])->name('admin.certificates.index');
Route::get('/admin/certificates/{id}', [CertificateController::class, 'show'])->name('admin.certificates.show');