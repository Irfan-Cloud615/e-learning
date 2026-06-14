<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $studentId = auth()->user()->id_user;

        // 1. Fetch classrooms that this student is enrolled in, ordered by enrollment date DESC
        $enrolledClassrooms = ClassRoom::with(['subject', 'teacher'])
            ->join('enrollments', 'classrooms.id_classroom', '=', 'enrollments.classroom_id')
            ->where('enrollments.student_id', $studentId)
            ->select('classrooms.*', 'enrollments.created_at as enrolled_at')
            ->orderBy('enrollments.created_at', 'desc')
            ->get();

        $enrolledIds = $enrolledClassrooms->pluck('id_classroom')->toArray();

        // 2. Fetch the latest classrooms in the system (up to 6) that the student has not enrolled in
        $latestClassrooms = ClassRoom::with(['subject', 'teacher'])
            ->whereNotIn('id_classroom', $enrolledIds)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('students.dashboard', compact('enrolledClassrooms', 'latestClassrooms'));
    }
}
