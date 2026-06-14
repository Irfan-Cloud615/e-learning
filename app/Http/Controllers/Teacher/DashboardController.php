<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassRoom;
use App\Models\Enrollment;
use App\Models\ClassSession;
use App\Models\Assignment;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        $teacherId = auth()->user()->id_user;

        // 1. Get Classrooms created by teacher
        $classrooms = ClassRoom::with(['subject', 'students'])
            ->where('teacher_id', $teacherId)
            ->orderBy('created_at', 'desc')
            ->get();
        $totalClassrooms = $classrooms->count();

        $classroomIds = $classrooms->pluck('id_classroom')->toArray();

        // 2. Get Unique Student count registered in teacher's classrooms
        $totalStudents = Enrollment::whereIn('classroom_id', $classroomIds)
            ->distinct('student_id')
            ->count('student_id');

        // 3. Get Ungraded Submissions count for teacher's assignments
        $sessionIds = ClassSession::whereIn('classroom_id', $classroomIds)
            ->pluck('id_class_session')
            ->toArray();

        $assignmentIds = Assignment::whereIn('class_session_id', $sessionIds)
            ->pluck('id_assignment')
            ->toArray();

        $ungradedSubmissionsCount = Submission::whereIn('assignment_id', $assignmentIds)
            ->whereNull('grade')
            ->count();

        // 4. Fetch list of ungraded submissions for quick actions
        $ungradedSubmissions = Submission::whereIn('assignment_id', $assignmentIds)
            ->with(['student', 'assignment.classSession.classroom'])
            ->whereNull('grade')
            ->orderBy('submitted_at', 'desc')
            ->get();

        return view('teachers.dashboard', compact(
            'classrooms',
            'totalClassrooms',
            'totalStudents',
            'ungradedSubmissionsCount',
            'ungradedSubmissions'
        ));
    }
}
