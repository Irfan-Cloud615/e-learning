<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\ClassRoom;
use App\Models\ClassSession;
use App\Models\Attendance;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Discussion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class MyClassController extends Controller
{
    public function index(Request $request)
    {
        $studentId = auth()->user()->id_user;

        // Retrieve classrooms that the student has enrolled in
        $query = Enrollment::where('student_id', $studentId)
            ->with(['classroom.subject', 'classroom.teacher']);

        $academicYear = $request->query('academic_year');
        $semester = $request->query('semester');

        if ($academicYear || $semester) {
            $query->whereHas('classroom', function($q) use ($academicYear, $semester) {
                if ($academicYear) {
                    $q->where('academic_year', $academicYear);
                }
                if ($semester) {
                    $q->where('semester', $semester);
                }
            });
        }

        $enrollments = $query->orderBy('created_at', 'desc')->get();

        $academicYears = ClassRoom::select('academic_year')
            ->whereNotNull('academic_year')
            ->distinct()
            ->orderBy('academic_year', 'desc')
            ->pluck('academic_year');

        return view('students.classrooms.my-classroom', compact('enrollments', 'academicYears'));
    }

    public function show($id_classroom)
    {
        $studentId = auth()->user()->id_user;

        // Security check: Verify if the student is enrolled in this classroom
        $isEnrolled = Enrollment::where('student_id', $studentId)
            ->where('classroom_id', $id_classroom)
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'Anda tidak memiliki hak akses untuk masuk ke kelas ini.');
        }

        // Get classroom info
        $classroom = ClassRoom::with(['subject', 'teacher'])->findOrFail($id_classroom);

        // Fetch all sessions belonging to the classroom sorted by id_class_session descending
        $sessions = ClassSession::where('classroom_id', $id_classroom)
            ->with([
                'materials',
                'assignments.submissions' => function ($q) use ($studentId) {
                    $q->where('student_id', $studentId);
                },
                'discussions' => function ($q) {
                    $q->orderBy('created_at', 'asc')->with(['user', 'parent.user']);
                },
                'attendances' => function ($q) use ($studentId) {
                    $q->where('student_id', $studentId);
                }
            ])
            ->orderBy('id_class_session', 'desc')
            ->get();

        return view('students.classrooms.show-my-classroom', compact('classroom', 'sessions'));
    }

    public function storeAbsen(Request $request, $id_class_session)
    {
        $studentId = auth()->user()->id_user;
        $session = ClassSession::findOrFail($id_class_session);

        // Security check: Verify enrollment for the classroom this session belongs to
        $isEnrolled = Enrollment::where('student_id', $studentId)
            ->where('classroom_id', $session->classroom_id)
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'Akses ditolak.');
        }

        // Check if already checked in
        $alreadyAttended = Attendance::where('class_session_id', $id_class_session)
            ->where('student_id', $studentId)
            ->exists();

        if ($alreadyAttended) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi pada sesi pertemuan ini.');
        }

        // If status is closed
        if ($session->status === 'tertutup') {
            return redirect()->back()->with('error', 'Sesi absensi untuk pertemuan ini telah ditutup oleh Guru.');
        }

        $request->validate([
            'status' => ['required', 'string', 'in:hadir,terlambat,sakit,izin,alpa'],
        ], [
            'status.required' => 'Status kehadiran wajib dipilih.',
            'status.in' => 'Status kehadiran tidak valid.',
        ]);

        Attendance::create([
            'class_session_id' => $id_class_session,
            'student_id' => $studentId,
            'clock_in' => now(),
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Kehadiran berhasil disimpan dengan status: ' . ucfirst($request->status));
    }

    public function storeSubmission(Request $request, $id_assignment)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240'], // Max 10MB
        ], [
            'file.required' => 'Berkas jawaban wajib dipilih untuk diunggah.',
            'file.max' => 'Ukuran berkas jawaban tidak boleh melebihi 10MB.',
        ]);

        $studentId = auth()->user()->id_user;
        $assignment = Assignment::findOrFail($id_assignment);
        $session = ClassSession::findOrFail($assignment->class_session_id);

        // Security check: Verify enrollment
        $isEnrolled = Enrollment::where('student_id', $studentId)
            ->where('classroom_id', $session->classroom_id)
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'Akses ditolak.');
        }

        // Check if already submitted
        $alreadySubmitted = Submission::where('assignment_id', $id_assignment)
            ->where('student_id', $studentId)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()->back()->with('error', 'Anda sudah mengumpulkan jawaban untuk tugas ini.');
        }

        // Check deadline
        $deadline = Carbon::parse($assignment->deadline_at);
        if (now()->greaterThan($deadline)) {
            return redirect()->back()->with('error', 'Batas waktu pengumpulan (deadline) tugas ini sudah terlewati.');
        }

        // Handle file upload
        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_student_' . $studentId . '_' . $file->getClientOriginalName();
            
            $destinationPath = public_path('uploads/submissions');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            
            $file->move($destinationPath, $fileName);
            $filePath = 'uploads/submissions/' . $fileName;
        }

        Submission::create([
            'assignment_id' => $id_assignment,
            'student_id' => $studentId,
            'file_path' => $filePath,
            'submitted_at' => now(),
            'grade' => null,
            'teacher_feedback' => null
        ]);

        return redirect()->back()->with('success', 'Berkas jawaban tugas berhasil diunggah.');
    }

    public function storeDiscussion(Request $request, $id_class_session)
    {
        $request->validate([
            'comment' => ['required', 'string'],
            'parent_id' => ['nullable', 'exists:discussions,id_discussion'],
        ], [
            'comment.required' => 'Pesan diskusi tidak boleh kosong.',
        ]);

        $studentId = auth()->user()->id_user;
        $session = ClassSession::findOrFail($id_class_session);

        // Security check: Verify enrollment
        $isEnrolled = Enrollment::where('student_id', $studentId)
            ->where('classroom_id', $session->classroom_id)
            ->exists();

        if (!$isEnrolled) {
            abort(403, 'Akses ditolak.');
        }

        Discussion::create([
            'class_session_id' => $id_class_session,
            'user_id' => $studentId,
            'parent_id' => $request->parent_id,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Komentar Anda berhasil diposting di forum!');
    }
}
