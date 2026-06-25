<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class ClassListController extends Controller
{
    public function index(Request $request)
    {
        $studentId = auth()->user()->id_user;

        // Base query with relationships and student count
        $query = ClassRoom::with(['subject', 'teacher', 'enrollments'])
            ->withCount('students');

        // Apply search keyword filter across class, subject, or teacher names
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('subject', function($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('teacher', function($tq) use ($search) {
                      $tq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $academicYear = $request->query('academic_year');
        $semester = $request->query('semester');

        if ($academicYear) {
            $query->where('academic_year', $academicYear);
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        // Paginate classrooms with a premium list of 6 items per page
        $classrooms = $query->paginate(6)->withQueryString();

        // Pluck enrolled classroom IDs to easily check status on Blade
        $enrolledClassroomIds = Enrollment::where('student_id', $studentId)
            ->pluck('classroom_id')
            ->toArray();

        $academicYears = ClassRoom::select('academic_year')
            ->whereNotNull('academic_year')
            ->distinct()
            ->orderBy('academic_year', 'desc')
            ->pluck('academic_year');

        return view('students.classrooms.list', compact('classrooms', 'enrolledClassroomIds', 'academicYears'));
    }

    public function enroll(Request $request)
    {
        $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id_classroom'],
            'enrollment_code' => ['required', 'string', 'max:50'],
        ], [
            'classroom_id.required' => 'ID Kelas tidak valid.',
            'classroom_id.exists' => 'Kelas yang dituju tidak ditemukan.',
            'enrollment_code.required' => 'Kode akses kelas wajib diisi.',
        ]);

        $studentId = auth()->user()->id_user;
        $classroomId = $request->classroom_id;
        $code = trim($request->enrollment_code);

        // Retrieve the classroom
        $classroom = ClassRoom::findOrFail($classroomId);

        // Check if student is already enrolled in this class
        $isEnrolled = Enrollment::where('student_id', $studentId)
            ->where('classroom_id', $classroomId)
            ->exists();

        if ($isEnrolled) {
            return redirect()->back()->with('error', 'Anda sudah bergabung dengan kelas "' . $classroom->name . '"!');
        }

        // Verify the enrollment code
        if ($classroom->enrollment_code !== $code) {
            return redirect()->back()->with('error', 'Kode akses yang Anda masukkan salah. Silakan hubungi guru pengampu kelas!');
        }

        // Create enrollment record
        Enrollment::create([
            'student_id' => $studentId,
            'classroom_id' => $classroomId
        ]);

        return redirect()->back()->with('success', 'Selamat! Anda telah berhasil terdaftar di kelas "' . $classroom->name . '".');
    }
}
