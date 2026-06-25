<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\ClassSession;
use App\Models\Attendance;
use App\Models\Material;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Discussion;
use Illuminate\Support\Facades\File;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $academicYear = $request->query('academic_year');
        $semester = $request->query('semester');
        $teacherId = auth()->user()->id_user;

        // Query classrooms belonging only to the logged-in teacher
        $query = ClassRoom::with('subject')->where('teacher_id', $teacherId);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('enrollment_code', 'like', '%' . $search . '%')
                    ->orWhereHas('subject', function ($sq) use ($search) {
                        $sq->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($academicYear) {
            $query->where('academic_year', $academicYear);
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        $classrooms = $query->orderBy('id_classroom', 'desc')->paginate(10);
        $subjects = Subject::orderBy('name', 'asc')->get();
        
        $academicYears = ClassRoom::where('teacher_id', $teacherId)
            ->select('academic_year')
            ->distinct()
            ->orderBy('academic_year', 'desc')
            ->pluck('academic_year');

        return view('teachers.classroom.index', compact('classrooms', 'subjects', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject_id' => ['required', 'exists:subjects,id_subject'],
            'enrollment_code' => ['required', 'string', 'max:50', 'unique:classrooms,enrollment_code'],
            'academic_year' => ['required', 'string', 'max:9'],
            'semester' => ['required', 'in:ganjil,genap'],
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'subject_id.required' => 'Mata pelajaran harus dipilih.',
            'subject_id.exists' => 'Mata pelajaran tidak valid.',
            'enrollment_code.required' => 'Kode akses masuk kelas wajib diisi.',
            'enrollment_code.unique' => 'Kode akses masuk ini sudah digunakan kelas lain.',
            'academic_year.required' => 'Tahun ajaran wajib diisi.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.in' => 'Semester tidak valid.',
        ]);

        ClassRoom::create([
            'teacher_id' => auth()->user()->id_user,
            'subject_id' => $request->subject_id,
            'name' => $request->name,
            'academic_year' => $request->academic_year,
            'semester' => $request->semester,
            'enrollment_code' => strtoupper($request->enrollment_code),
        ]);

        return redirect()->route('teachers.classroom')->with('success', 'Kelas baru berhasil dibuat!');
    }

    public function show(Request $request, $id)
    {
        $teacherId = auth()->user()->id_user;

        // Ensure classroom belongs to logged-in teacher
        $classroom = ClassRoom::where('teacher_id', $teacherId)->with('subject')->findOrFail($id);

        // Fetch all sessions of the classroom
        $sessions = ClassSession::where('classroom_id', $id)
            ->with(['attendances.student'])
            ->orderBy('id_class_session', 'desc')
            ->get();

        $sessionIds = $sessions->pluck('id_class_session')->toArray();

        // Get selected session for discussion filter
        $selectedSessionId = $request->query('discussion_session_id');
        if (!$selectedSessionId && !empty($sessionIds)) {
            $selectedSessionId = $sessionIds[0]; // Default to the latest session
        }

        // Fetch materials under these sessions
        $materials = Material::whereIn('class_session_id', $sessionIds)
            ->with('classSession')
            ->orderBy('id_material', 'desc')
            ->get();

        // Fetch assignments under these sessions
        $assignments = Assignment::whereIn('class_session_id', $sessionIds)
            ->with(['submissions.student', 'classSession'])
            ->orderBy('id_assignment', 'desc')
            ->get();

        // Fetch discussions under the selected session (flat stream like WhatsApp)
        $discussions = collect();
        if ($selectedSessionId) {
            $discussions = Discussion::where('class_session_id', $selectedSessionId)
                ->with(['user', 'parent.user', 'classSession'])
                ->orderBy('created_at', 'asc') // chronological chat log
                ->get();
        }

        $students = $classroom->students()->orderBy('name', 'asc')->get();

        return view('teachers.classroom.classroom-show', compact(
            'classroom',
            'sessions',
            'materials',
            'assignments',
            'discussions',
            'students',
            'selectedSessionId'
        ));
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'subject_id' => ['required', 'exists:subjects,id_subject'],
                'enrollment_code' => ['required', 'string', 'max:50', 'unique:classrooms,enrollment_code,' . $id . ',id_classroom'],
                'academic_year' => ['required', 'string', 'max:9'],
                'semester' => ['required', 'in:ganjil,genap'],
            ], [
                'name.required' => 'Nama kelas wajib diisi.',
                'subject_id.required' => 'Mata pelajaran harus dipilih.',
                'subject_id.exists' => 'Mata pelajaran tidak valid.',
                'enrollment_code.required' => 'Kode akses masuk kelas wajib diisi.',
                'enrollment_code.unique' => 'Kode akses masuk ini sudah digunakan kelas lain.',
                'academic_year.required' => 'Tahun ajaran wajib diisi.',
                'semester.required' => 'Semester wajib dipilih.',
                'semester.in' => 'Semester tidak valid.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            session()->flash('edit_classroom_id', $id);
            session()->flash('edit_classroom_name', ClassRoom::find($id)->name ?? '');
            throw $e;
        }

        $classroom = ClassRoom::where('teacher_id', auth()->user()->id_user)->findOrFail($id);

        $classroom->update([
            'subject_id' => $request->subject_id,
            'name' => $request->name,
            'academic_year' => $request->academic_year,
            'semester' => $request->semester,
            'enrollment_code' => strtoupper($request->enrollment_code),
        ]);

        return redirect()->route('teachers.classroom')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $classroom = ClassRoom::where('teacher_id', auth()->user()->id_user)->findOrFail($id);
        $classroom->delete();

        return redirect()->route('teachers.classroom')->with('success', 'Kelas berhasil dihapus!');
    }

    // --- SESSIONS & ATTENDANCE ---
    public function storeSession(Request $request, $id)
    {
        $request->validate([
            'session_title' => ['required', 'string', 'max:255'],
        ], [
            'session_title.required' => 'Judul pertemuan/sesi wajib diisi.',
        ]);

        $classroom = ClassRoom::where('teacher_id', auth()->user()->id_user)->findOrFail($id);

        ClassSession::create([
            'classroom_id' => $classroom->id_classroom,
            'session_title' => $request->session_title,
            'status' => 'terbuka',
            'opened_at' => now(),
            'closed_at' => null,
        ]);

        return redirect()->route('teachers.classroom.show', $id)->with('success', 'Sesi pertemuan belajar berhasil dibuka!');
    }

    public function toggleSession(Request $request, $sessionId)
    {
        $session = ClassSession::findOrFail($sessionId);
        $classroom = ClassRoom::where('teacher_id', auth()->user()->id_user)->findOrFail($session->classroom_id);

        if ($session->status === 'terbuka') {
            // Close session & Auto mark unrecorded enrolled students as 'alpa'
            $session->update([
                'status' => 'tertutup',
                'closed_at' => now(),
            ]);

            $enrolledStudents = $classroom->students;
            foreach ($enrolledStudents as $student) {
                $hasAttended = Attendance::where('class_session_id', $session->id_class_session)
                    ->where('student_id', $student->id_user)
                    ->exists();

                if (!$hasAttended) {
                    Attendance::create([
                        'class_session_id' => $session->id_class_session,
                        'student_id' => $student->id_user,
                        'clock_in' => now(),
                        'status' => 'alpa'
                    ]);
                }
            }
            $msg = 'Sesi absensi kelas berhasil ditutup. Siswa yang tidak hadir otomatis diabsen Alpa.';
        } else {
            // Re-open session & delete any automated 'alpa' records to give students a chance to check in again
            $session->update([
                'status' => 'terbuka',
                'closed_at' => null,
            ]);

            Attendance::where('class_session_id', $session->id_class_session)
                ->where('status', 'alpa')
                ->delete();

            $msg = 'Sesi absensi kelas berhasil dibuka kembali!';
        }

        return redirect()->route('teachers.classroom.show', $classroom->id_classroom)->with('success', $msg);
    }

    // --- MATERIALS ---
    public function storeMaterial(Request $request, $id)
    {
        $request->validate([
            'class_session_id' => ['required', 'exists:class_sessions,id_class_session'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['required', 'file', 'max:10240'], // 10MB (Wajib file sesuai skema database)
        ], [
            'class_session_id.required' => 'Pilih sesi pertemuan materi terlebih dahulu.',
            'title.required' => 'Judul materi wajib diisi.',
            'file.required' => 'File lampiran materi wajib diunggah.',
            'file.max' => 'Ukuran file materi maksimal adalah 10MB.',
        ]);

        // Verify session ownership
        $session = ClassSession::where('classroom_id', $id)->findOrFail($request->class_session_id);
        $filePath = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            // Ensure uploads/materials directory exists
            $destinationPath = public_path('uploads/materials');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);
            $filePath = 'uploads/materials/' . $fileName;
        }

        Material::create([
            'class_session_id' => $request->class_session_id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
        ]);

        return redirect()->route('teachers.classroom.show', $id)->with('success', 'Materi belajar baru berhasil diunggah!');
    }

    public function destroyMaterial($materialId)
    {
        $material = Material::findOrFail($materialId);
        $session = ClassSession::findOrFail($material->class_session_id);
        $classroom = ClassRoom::where('teacher_id', auth()->user()->id_user)->findOrFail($session->classroom_id);

        if ($material->file_path && File::exists(public_path($material->file_path))) {
            File::delete(public_path($material->file_path));
        }

        $material->delete();

        return redirect()->route('teachers.classroom.show', $classroom->id_classroom)->with('success', 'Materi belajar berhasil dihapus!');
    }

    // --- ASSIGNMENTS ---
    public function storeAssignment(Request $request, $id)
    {
        $request->validate([
            'class_session_id' => ['required', 'exists:class_sessions,id_class_session'],
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['required', 'string'],
            'deadline_at' => ['required', 'date'],
            'file' => ['nullable', 'file', 'max:10240'], // 10MB
        ], [
            'class_session_id.required' => 'Pilih sesi pertemuan tugas terlebih dahulu.',
            'title.required' => 'Judul tugas wajib diisi.',
            'instructions.required' => 'Instruksi pengerjaan tugas wajib diisi.',
            'deadline_at.required' => 'Tenggat waktu pengumpulan wajib diisi.',
            'file.max' => 'Ukuran lampiran file tugas maksimal adalah 10MB.',
        ]);

        // Verify session ownership
        $session = ClassSession::where('classroom_id', $id)->findOrFail($request->class_session_id);
        $filePath = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            // Ensure uploads/assignments directory exists
            $destinationPath = public_path('uploads/assignments');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);
            $filePath = 'uploads/assignments/' . $fileName;
        }

        Assignment::create([
            'class_session_id' => $request->class_session_id,
            'title' => $request->title,
            'instructions' => $request->instructions,
            'file_path' => $filePath,
            'deadline_at' => $request->deadline_at,
        ]);

        return redirect()->route('teachers.classroom.show', $id)->with('success', 'Tugas belajar baru berhasil dibagikan!');
    }

    public function destroyAssignment($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $session = ClassSession::findOrFail($assignment->class_session_id);
        $classroom = ClassRoom::where('teacher_id', auth()->user()->id_user)->findOrFail($session->classroom_id);

        if ($assignment->file_path && File::exists(public_path($assignment->file_path))) {
            File::delete(public_path($assignment->file_path));
        }

        // Submissions files will also be deleted if present
        $submissions = Submission::where('assignment_id', $assignmentId)->get();
        foreach ($submissions as $sub) {
            if ($sub->file_path && File::exists(public_path($sub->file_path))) {
                File::delete(public_path($sub->file_path));
            }
            $sub->delete();
        }

        $assignment->delete();

        return redirect()->route('teachers.classroom.show', $classroom->id_classroom)->with('success', 'Tugas dan semua jawaban siswa berhasil dihapus!');
    }

    // --- GRADING SUBMISSION ---
    public function gradeSubmission(Request $request, $submissionId)
    {
        $request->validate([
            'grade' => ['required', 'integer', 'min:0', 'max:100'],
            'teacher_feedback' => ['nullable', 'string'],
        ], [
            'grade.required' => 'Nilai tugas wajib diisi.',
            'grade.integer' => 'Nilai harus berupa angka.',
            'grade.min' => 'Nilai minimal adalah 0.',
            'grade.max' => 'Nilai maksimal adalah 100.',
        ]);

        $submission = Submission::findOrFail($submissionId);
        $assignment = Assignment::findOrFail($submission->assignment_id);
        $session = ClassSession::findOrFail($assignment->class_session_id);
        $classroom = ClassRoom::where('teacher_id', auth()->user()->id_user)->findOrFail($session->classroom_id);

        $submission->update([
            'grade' => $request->grade,
            'teacher_feedback' => $request->teacher_feedback,
        ]);

        return redirect()->route('teachers.classroom.show', $classroom->id_classroom)->with('success', 'Nilai dan umpan balik tugas berhasil disimpan!');
    }

    // --- DISCUSSION FORUM ---
    public function storeDiscussion(Request $request, $id)
    {
        $request->validate([
            'class_session_id' => ['required', 'exists:class_sessions,id_class_session'],
            'comment' => ['required', 'string'],
            'parent_id' => ['nullable', 'exists:discussions,id_discussion'],
        ], [
            'class_session_id.required' => 'Pilih sesi pertemuan diskusi terlebih dahulu.',
            'comment.required' => 'Pesan diskusi tidak boleh kosong.',
        ]);

        // Verify session ownership
        $session = ClassSession::where('classroom_id', $id)->findOrFail($request->class_session_id);

        // Only 1 root discussion (where parent_id is null) is allowed per class_session_id
        if (is_null($request->parent_id)) {
            $exists = Discussion::where('class_session_id', $request->class_session_id)
                ->whereNull('parent_id')
                ->exists();

            if ($exists) {
                return redirect()->route('teachers.classroom.show', [
                    'id' => $id,
                    'discussion_session_id' => $request->class_session_id,
                    'tab' => 'discussion'
                ])->withErrors(['comment' => 'Sesi ini sudah memiliki forum diskusi utama. Anda hanya diperbolehkan membuat satu diskusi utama per sesi.']);
            }
        }

        Discussion::create([
            'class_session_id' => $request->class_session_id,
            'user_id' => auth()->user()->id_user,
            'parent_id' => $request->parent_id,
            'comment' => $request->comment,
        ]);

        return redirect()->route('teachers.classroom.show', [
            'id' => $id,
            'discussion_session_id' => $request->class_session_id,
            'tab' => 'discussion'
        ])->with('success', 'Pesan diskusi berhasil diposting di forum kelas!');
    }

    public function replyDiscussion(Request $request, $id)
    {
        $request->validate([
            'comment' => ['required', 'string'],
            'parent_id' => ['required', 'exists:discussions,id_discussion'],
        ], [
            'comment.required' => 'Balasan komentar tidak boleh kosong.',
        ]);

        $parent = Discussion::findOrFail($request->parent_id);
        $session = ClassSession::where('classroom_id', $id)->findOrFail($parent->class_session_id);

        Discussion::create([
            'class_session_id' => $parent->class_session_id,
            'user_id' => auth()->user()->id_user,
            'parent_id' => $request->parent_id,
            'comment' => $request->comment,
        ]);

        return redirect()->route('teachers.classroom.show', [
            'id' => $id,
            'discussion_session_id' => $parent->class_session_id,
            'tab' => 'discussion'
        ])->with('success', 'Balasan berhasil diposting!');
    }

    public function destroyDiscussion($discussionId)
    {
        $discussion = Discussion::findOrFail($discussionId);
        $session = ClassSession::findOrFail($discussion->class_session_id);
        $classroom = ClassRoom::where('teacher_id', auth()->user()->id_user)->findOrFail($session->classroom_id);

        // Delete nested replies to prevent orphans
        Discussion::where('parent_id', $discussion->id_discussion)->delete();
        $discussion->delete();

        return redirect()->route('teachers.classroom.show', [
            'id' => $classroom->id_classroom,
            'discussion_session_id' => $session->id_class_session,
            'tab' => 'discussion'
        ])->with('success', 'Postingan diskusi berhasil dihapus!');
    }
}
