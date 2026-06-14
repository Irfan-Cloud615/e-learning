@extends('layouts.app')

@section('content')
<div class="col-span-full select-none">
    
    <!-- Ultra-Clean Welcome Header -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 select-none pb-4 border-b border-borderLight">
        <div>
            <h1 class="text-xl sm:text-2xl font-black tracking-tight text-textDark">Teacher Workspace</h1>
            <p class="text-xs text-textGray mt-1 font-semibold">Tinjau kelas digital, progres belajar, dan nilai tugas siswa dalam satu dasbor terpadu.</p>
        </div>
        <div class="shrink-0 flex items-center gap-2 font-bold text-xs text-textMuted bg-cardBg py-2 px-3.5 rounded-xl border border-borderLight self-start md:self-auto shadow-sm select-text">
            <i class="fa-regular fa-calendar text-accentPurple text-xs"></i>
            {{ date('l, d F Y') }}
        </div>
    </div>

    <!-- Elegant Success Alert -->
    @if (session('success'))
        <div class="bg-emerald-50/50 border border-emerald-150 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold mb-6 flex items-center gap-2.5 transition-all">
            <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- COHESIVE SaaS-INSPIRED KPI CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8 select-text">
        
        <!-- KPI 1: Classrooms Count -->
        <div class="bg-white border border-borderLight rounded-xl p-5 shadow-sm hover:shadow-md hover:border-accentPurple/25 transition-all flex items-center justify-between relative overflow-hidden group">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-accentPurple"></div>
            <div class="space-y-1 pl-1">
                <p class="text-[10px] uppercase font-extrabold text-textMuted tracking-wider">Kelas yang Diajar</p>
                <h3 class="text-3xl font-black text-textDark leading-none transition-colors group-hover:text-accentPurple">{{ $totalClassrooms }}</h3>
                <p class="text-[10px] text-textGray font-medium">Kelas digital aktif saat ini</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-bgMain text-textMuted flex items-center justify-center text-sm border border-borderLight group-hover:text-accentPurple group-hover:border-accentPurple/20 transition-all select-none">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </div>

        <!-- KPI 2: Students Count -->
        <div class="bg-white border border-borderLight rounded-xl p-5 shadow-sm hover:shadow-md hover:border-indigo-400/25 transition-all flex items-center justify-between relative overflow-hidden group">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-indigo-500"></div>
            <div class="space-y-1 pl-1">
                <p class="text-[10px] uppercase font-extrabold text-textMuted tracking-wider">Total Siswa Aktif</p>
                <h3 class="text-3xl font-black text-textDark leading-none transition-colors group-hover:text-indigo-600">{{ $totalStudents }}</h3>
                <p class="text-[10px] text-textGray font-medium">Siswa terdaftar di seluruh kelas</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-bgMain text-textMuted flex items-center justify-center text-sm border border-borderLight group-hover:text-indigo-600 group-hover:border-indigo-500/20 transition-all select-none">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
        </div>

        <!-- KPI 3: Ungraded Submissions -->
        <div class="bg-white border border-borderLight rounded-xl p-5 shadow-sm hover:shadow-md hover:border-amber-400/25 transition-all flex items-center justify-between relative overflow-hidden group">
            <div class="absolute left-0 top-0 bottom-0 w-1 
                @if($ungradedSubmissionsCount > 0) bg-amber-500 @else bg-emerald-500 @endif"></div>
            <div class="space-y-1 pl-1">
                <p class="text-[10px] uppercase font-extrabold text-textMuted tracking-wider">Tugas Menunggu Dinilai</p>
                <h3 class="text-3xl font-black leading-none transition-colors 
                    @if($ungradedSubmissionsCount > 0) text-amber-600 group-hover:text-amber-750 @else text-textDark group-hover:text-emerald-600 @endif">
                    {{ $ungradedSubmissionsCount }}
                </h3>
                <p class="text-[10px] text-textGray font-medium">Pengumpulan tugas siap dikoreksi</p>
            </div>
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-sm border transition-all select-none
                @if($ungradedSubmissionsCount > 0) 
                    bg-amber-50 text-amber-650 border-amber-200 group-hover:bg-amber-100/50 
                @else 
                    bg-emerald-50 text-emerald-650 border-emerald-250 group-hover:bg-emerald-100/50 
                @endif">
                @if($ungradedSubmissionsCount > 0)
                    <i class="fa-solid fa-circle-exclamation animate-pulse"></i>
                @else
                    <i class="fa-solid fa-circle-check"></i>
                @endif
            </div>
        </div>
    </div>

    <!-- DETAIL DETAILS SPLIT-PANE -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- LEFT COLUMN: BORDERLESS CLASS LIST -->
        <div class="lg:col-span-5 bg-white border border-borderLight rounded-xl p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between border-b border-borderLight pb-3 mb-4 select-none">
                <h3 class="text-xs font-black text-textDark uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-book-open-reader text-accentPurple text-[13px]"></i>
                    Kelas Digital Anda
                </h3>
                <a href="{{ route('teachers.classroom') }}" class="text-[10px] font-black text-accentPurple hover:text-accentPurpleHover flex items-center gap-0.5 transition-colors">
                    Kelola Kelas <i class="fa-solid fa-chevron-right text-[6.5px]"></i>
                </a>
            </div>

            @if($classrooms->isEmpty())
                <div class="flex flex-col items-center justify-center py-16 text-center select-none flex-grow">
                    <div class="w-10 h-10 rounded-xl bg-bgMain text-textMuted flex items-center justify-center text-sm mb-3 border border-borderLight">
                        <i class="fa-solid fa-folder"></i>
                    </div>
                    <h4 class="text-xs font-bold text-textDark mb-1">Belum Ada Kelas</h4>
                    <p class="text-[10px] text-textGray max-w-[200px] mb-4">Silakan buat kelas baru terlebih dahulu.</p>
                    <a href="{{ route('teachers.classroom') }}" class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-[10px] py-2 px-4 rounded-lg transition-all shadow-sm">
                        Buat Kelas Baru
                    </a>
                </div>
            @else
                <div class="divide-y divide-borderLight/60 max-h-[460px] overflow-y-auto pr-1 flex-grow select-text">
                    @foreach($classrooms as $room)
                        <a href="{{ route('teachers.classroom.show', $room->id_classroom) }}" 
                            class="group block py-3.5 first:pt-0 last:pb-0 hover:bg-bgMain/25 rounded-xl px-2.5 -mx-2.5 transition-all">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h4 class="text-xs sm:text-sm font-extrabold text-textDark group-hover:text-accentPurple transition-colors truncate">{{ $room->name }}</h4>
                                    <p class="text-[10px] text-textMuted font-bold mt-0.5">{{ $room->subject->name }}</p>
                                </div>
                                <span class="text-[9px] font-mono bg-bgMain border border-borderLight text-textGray px-2 py-0.5 rounded-lg shrink-0 select-all group-hover:border-accentPurple/20 transition-all">
                                    {{ $room->enrollment_code }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3 mt-2.5 text-[10px] text-textGray font-semibold select-none">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-users text-indigo-500 text-[9px]"></i>
                                    {{ $room->students->count() }} Siswa Terdaftar
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- RIGHT COLUMN: MINIMALIST GRADING QUEUE -->
        <div class="lg:col-span-7 bg-white border border-borderLight rounded-xl p-6 shadow-sm flex flex-col">
            <div class="border-b border-borderLight pb-3 mb-4 select-none">
                <h3 class="text-xs font-black text-textDark uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-list text-amber-500 text-[13px]"></i>
                    Antrean Penilaian Tugas
                </h3>
            </div>

            @if($ungradedSubmissions->isEmpty())
                <div class="flex flex-col items-center justify-center py-16 text-center select-none flex-grow">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-3 border border-emerald-100">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <h4 class="text-xs font-bold text-textDark mb-1">Semua Tugas Selesai Dinilai!</h4>
                    <p class="text-[10px] text-textMuted max-w-[280px]">Bagus sekali! Tidak ada pengumpulan tugas dari siswa yang menanti koreksi Anda.</p>
                </div>
            @else
                <div class="overflow-y-auto max-h-[460px] pr-1 flex-grow select-text">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-[9px] uppercase tracking-wider font-extrabold text-textMuted border-b border-borderLight select-none pb-2">
                                    <th class="pb-2 pl-1">Siswa & Kelas</th>
                                    <th class="pb-2">Tugas / Pertemuan</th>
                                    <th class="pb-2">File Jawaban</th>
                                    <th class="pb-2 text-right pr-1">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-borderLight/60 font-semibold text-textGray">
                                @foreach($ungradedSubmissions as $sub)
                                    <tr class="hover:bg-bgMain/25 transition-colors">
                                        <td class="py-3 pl-1">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-6 h-6 rounded-full bg-accentPurple/5 text-accentPurple flex items-center justify-center text-[8.5px] font-black uppercase select-none">
                                                    {{ substr($sub->student->name ?? 'S', 0, 2) }}
                                                </div>
                                                <div class="min-w-0">
                                                    <span class="text-textDark font-black block truncate text-[11px] sm:text-xs">{{ $sub->student->name ?? 'Siswa' }}</span>
                                                    <span class="text-[9.5px] text-textMuted block font-bold truncate">{{ $sub->assignment->classSession->classroom->name ?? 'Kelas' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <span class="text-textDark font-extrabold block truncate max-w-[150px] text-[11px] sm:text-xs" title="{{ $sub->assignment->title }}">{{ $sub->assignment->title }}</span>
                                            <span class="text-[9.5px] text-textMuted block font-bold mt-0.5">{{ $sub->assignment->classSession->session_title ?? 'Pertemuan' }}</span>
                                        </td>
                                        <td class="py-3">
                                            @if($sub->file_path)
                                                <a href="{{ asset($sub->file_path) }}" target="_blank" class="text-indigo-650 hover:text-indigo-850 transition-colors inline-flex items-center gap-1 select-none text-[10px] font-bold">
                                                    <i class="fa-solid fa-file-pdf"></i> Unduh
                                                </a>
                                            @else
                                                <span class="text-textMuted select-none">No file</span>
                                            @endif
                                        </td>
                                        <td class="py-3 text-right pr-1 select-none">
                                            <button onclick="openGradeModal({{ $sub->id_submission }}, '{{ addslashes($sub->student->name ?? '') }}', '', '{{ addslashes($sub->teacher_feedback ?? '') }}')" 
                                                class="bg-accentPurple hover:bg-accentPurpleHover text-white font-black text-[9px] py-1 px-3 rounded-lg transition-all shadow-sm">
                                                Nilai
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal 3: Clean SaaS-style Grade Student Submission -->
<div id="grade-submission-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none select-none">
    <div class="bg-white border border-borderLight rounded-xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">
        <div class="flex items-center justify-between mb-4 pb-2.5 border-b border-borderLight">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                    <i class="fa-solid fa-feather-pointed"></i>
                </div>
                <h3 class="text-sm sm:text-base font-extrabold text-textDark">Koreksi & Nilai Jawaban</h3>
            </div>
            <button type="button" onclick="closeGradeModal()" class="text-textMuted hover:text-textDark transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="grade-submission-form" method="POST" action="">
            @csrf
            <div class="space-y-4 mb-5">
                <div>
                    <label class="block text-[10px] font-black text-textGray uppercase mb-1">Nama Siswa</label>
                    <p id="grade-student-name" class="text-xs font-black text-textDark bg-bgMain py-2 px-3.5 rounded-lg border border-borderLight select-text"></p>
                </div>
                <div>
                    <label for="sub_grade" class="block text-[10px] font-black text-textGray uppercase mb-1">Nilai Tugas (Skala 0 - 100)</label>
                    <input type="number" id="sub_grade" name="grade" min="0" max="100" required placeholder="Contoh: 85"
                        class="w-full bg-bgMain border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-lg py-2 px-3.5 text-xs text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all font-black">
                </div>
                <div>
                    <label for="sub_feedback" class="block text-[10px] font-black text-textGray uppercase mb-1">Catatan / Umpan Balik Guru</label>
                    <textarea id="sub_feedback" name="teacher_feedback" placeholder="Tulis catatan perbaikan, ulasan singkat, atau pujian pengerjaan tugas..." rows="3"
                        class="w-full bg-bgMain border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-lg py-2 px-3.5 text-xs text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all resize-none font-semibold"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-borderLight">
                <button type="button" onclick="closeGradeModal()"
                    class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2 px-4 rounded-lg transition-all">
                    Batal
                </button>
                <button type="submit"
                    class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2 px-4 rounded-lg transition-all shadow-sm">
                    Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Modal controls for Grading
    function openGradeModal(submissionId, studentName, currentGrade, currentFeedback) {
        const modal = document.getElementById('grade-submission-modal');
        const dialog = modal.querySelector('.transform');
        const form = document.getElementById('grade-submission-form');
        const nameP = document.getElementById('grade-student-name');
        const gradeInput = document.getElementById('sub_grade');
        const feedbackInput = document.getElementById('sub_feedback');

        form.action = `/teachers/submission/${submissionId}/grade`;
        nameP.textContent = studentName;
        gradeInput.value = currentGrade;
        feedbackInput.value = currentFeedback;

        modal.classList.remove('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-95');
        dialog.classList.add('scale-100');
        setTimeout(() => {
            gradeInput.focus();
        }, 150);
    }

    function closeGradeModal() {
        const modal = document.getElementById('grade-submission-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.add('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-100');
        dialog.classList.add('scale-95');
    }
</script>
@endsection