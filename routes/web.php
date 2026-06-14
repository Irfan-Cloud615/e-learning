<?php

use App\Http\Controllers\Admin\ManagementStudentController;
use App\Http\Controllers\Admin\ManagementTeacherController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\ClassListController;
use App\Http\Controllers\Student\MyClassController;
use App\Http\Controllers\Teacher\ClassroomController;
use App\Http\Controllers\Teacher\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Root Route: dynamic redirection based on role, or to login if guest
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = auth()->user()->role;
    if ($role === 'administrator') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'guru') {
        return redirect()->route('teachers.dashboard');
    } else {
        return redirect()->route('students.dashboard');
    }
});

Route::get('/profile', [ProfileController::class, 'index'])->name('profile')->middleware('auth');
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

// Role-based Dashboard Routes
Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/subjects', [SubjectController::class, 'index'])->name('admin.subjects');
    Route::post('/admin/subjects', [SubjectController::class, 'store'])->name('admin.subjects.store');
    Route::put('/admin/subjects/{id}', [SubjectController::class, 'update'])->name('admin.subjects.update');
    Route::delete('/admin/subjects/{id}', [SubjectController::class, 'destroy'])->name('admin.subjects.destroy');
    Route::get('/admin/students', [ManagementStudentController::class, 'index'])->name('admin.students');
    Route::post('/admin/students', [ManagementStudentController::class, 'store'])->name('admin.students.store');
    Route::put('/admin/students/{id}', [ManagementStudentController::class, 'update'])->name('admin.students.update');
    Route::delete('/admin/students/{id}', [ManagementStudentController::class, 'destroy'])->name('admin.students.destroy');
    Route::get('/admin/teachers', [ManagementTeacherController::class, 'index'])->name('admin.teachers');
    Route::post('/admin/teachers', [ManagementTeacherController::class, 'store'])->name('admin.teachers.store');
    Route::put('/admin/teachers/{id}', [ManagementTeacherController::class, 'update'])->name('admin.teachers.update');
    Route::delete('/admin/teachers/{id}', [ManagementTeacherController::class, 'destroy'])->name('admin.teachers.destroy');
});

Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/teachers/dashboard', [DashboardController::class, 'index'])->name('teachers.dashboard');
    Route::get('/teachers/classroom', [ClassroomController::class, 'index'])->name('teachers.classroom');
    Route::post('/teachers/classroom', [ClassroomController::class, 'store'])->name('teachers.classroom.store');
    Route::get('/teachers/classroom/{id}', [ClassroomController::class, 'show'])->name('teachers.classroom.show');
    Route::put('/teachers/classroom/{id}', [ClassroomController::class, 'update'])->name('teachers.classroom.update');
    Route::delete('/teachers/classroom/{id}', [ClassroomController::class, 'destroy'])->name('teachers.classroom.destroy');

    // Classroom Sessions & Attendance
    Route::post('/teachers/classroom/{id}/session', [ClassroomController::class, 'storeSession'])->name('teachers.classroom.store-session');
    Route::post('/teachers/session/{sessionId}/toggle', [ClassroomController::class, 'toggleSession'])->name('teachers.session.toggle');

    // Materials
    Route::post('/teachers/classroom/{id}/material', [ClassroomController::class, 'storeMaterial'])->name('teachers.classroom.store-material');
    Route::delete('/teachers/material/{materialId}', [ClassroomController::class, 'destroyMaterial'])->name('teachers.material.destroy');

    // Assignments & Submissions
    Route::post('/teachers/classroom/{id}/assignment', [ClassroomController::class, 'storeAssignment'])->name('teachers.classroom.store-assignment');
    Route::delete('/teachers/assignment/{assignmentId}', [ClassroomController::class, 'destroyAssignment'])->name('teachers.assignment.destroy');
    Route::post('/teachers/submission/{submissionId}/grade', [ClassroomController::class, 'gradeSubmission'])->name('teachers.submission.grade');

    // Discussions
    Route::post('/teachers/classroom/{id}/discussion', [ClassroomController::class, 'storeDiscussion'])->name('teachers.classroom.store-discussion');
    Route::post('/teachers/classroom/{id}/discussion/reply', [ClassroomController::class, 'replyDiscussion'])->name('teachers.classroom.reply-discussion');
    Route::delete('/teachers/discussion/{discussionId}', [ClassroomController::class, 'destroyDiscussion'])->name('teachers.discussion.destroy');
});

Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/students/dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('students.dashboard');
    Route::get('/students/classrooms', [ClassListController::class, 'index'])->name('students.classrooms.list');
    Route::post('/students/classrooms/enroll', [ClassListController::class, 'enroll'])->name('students.classrooms.enroll');
    Route::get('/students/my-classroom', [MyClassController::class, 'index'])->name('students.my-classroom');
    Route::get('/students/my-classroom/{id_classroom}', [MyClassController::class, 'show'])->name('students.my-classroom.show');
    Route::post('/students/session/{id_class_session}/absen', [MyClassController::class, 'storeAbsen'])->name('students.my-classroom.absen');
    Route::post('/students/assignment/{id_assignment}/submit', [MyClassController::class, 'storeSubmission'])->name('students.my-classroom.submit-assignment');
    Route::post('/students/session/{id_class_session}/discussion', [MyClassController::class, 'storeDiscussion'])->name('students.my-classroom.store-discussion');
});
