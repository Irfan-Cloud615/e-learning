@extends('layouts.app')

@section('content')
<div class="col-span-full select-none">
    
    <!-- Breadcrumbs and Header Info -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <a href="{{ route('teachers.classroom') }}" class="text-xs font-bold text-accentPurple hover:text-accentPurpleHover flex items-center gap-1 mb-2 transition-colors">
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
                Kembali ke Daftar Kelas
            </a>
            <h1 class="text-lg sm:text-xl font-bold tracking-tight text-textDark flex items-center gap-2">
                <span class="w-9 h-9 rounded-xl bg-accentPurple/10 text-accentPurple flex items-center justify-center font-black uppercase text-sm">
                    {{ substr($classroom->name, 0, 2) }}
                </span>
                {{ $classroom->name }}
            </h1>
            <p class="text-xs text-textGray mt-1">Mata Pelajaran: <span class="font-bold text-indigo-600">{{ $classroom->subject->name }}</span> &bull; Pengampu: <span class="font-semibold">{{ auth()->user()->name }}</span></p>
        </div>

        <!-- Enrollment Code Panel -->
        <div class="bg-cardBg border border-borderLight rounded-2xl p-4 shadow-sm flex items-center gap-4 self-start md:self-auto select-text">
            <div>
                <p class="text-[10px] uppercase tracking-wider font-extrabold text-textMuted">Kode Akses Kelas</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="font-mono bg-amber-50 border border-amber-200 text-amber-700 text-sm px-3 py-1 rounded-xl font-extrabold select-all tracking-widest shadow-sm">
                        {{ $classroom->enrollment_code }}
                    </span>
                    <button onclick="navigator.clipboard.writeText('{{ $classroom->enrollment_code }}'); alert('Kode akses disalin!');" 
                        class="p-2 bg-bgMain rounded-xl border border-borderLight text-textGray hover:text-textDark hover:bg-borderLight transition-all" title="Salin Kode">
                        <i class="fa-regular fa-copy text-xs"></i>
                    </button>
                </div>
            </div>
            <div class="border-l border-borderLight pl-4 py-1">
                <p class="text-[10px] uppercase tracking-wider font-extrabold text-textMuted">Siswa Terdaftar</p>
                <p class="text-lg font-black text-textDark mt-0.5">{{ $students->count() }} <span class="text-xs font-bold text-textGray">Siswa</span></p>
            </div>
        </div>
    </div>

    <!-- Success & Error Alerts -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3.5 rounded-xl text-xs font-bold mb-6 flex items-center gap-2.5 transition-all shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3.5 rounded-xl text-xs font-bold mb-6 space-y-1 transition-all shadow-sm">
            <div class="flex items-center gap-2.5 mb-1 text-rose-800">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm"></i>
                <span class="font-bold">Mohon perbaiki kesalahan berikut:</span>
            </div>
            <ul class="list-disc list-inside pl-4 font-semibold text-[11px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Beautiful Glass Tab Bar -->
    <div class="flex border-b border-borderLight mb-6 overflow-x-auto no-scrollbar gap-1 bg-cardBg p-1.5 rounded-2xl border shadow-sm">
        <button onclick="switchTab('sessions')" id="tab-sessions" class="tab-btn px-4 py-2.5 text-xs font-extrabold text-textGray rounded-xl flex items-center gap-2 transition-all hover:bg-bgMain whitespace-nowrap active-tab bg-accentPurple/10 text-accentPurple">
            <i class="fa-solid fa-clock text-xs"></i>
            Sesi & Absensi
        </button>
        <button onclick="switchTab('materials')" id="tab-materials" class="tab-btn px-4 py-2.5 text-xs font-extrabold text-textGray rounded-xl flex items-center gap-2 transition-all hover:bg-bgMain whitespace-nowrap">
            <i class="fa-solid fa-book-open text-xs"></i>
            Materi Belajar
        </button>
        <button onclick="switchTab('assignments')" id="tab-assignments" class="tab-btn px-4 py-2.5 text-xs font-extrabold text-textGray rounded-xl flex items-center gap-2 transition-all hover:bg-bgMain whitespace-nowrap">
            <i class="fa-solid fa-file-signature text-xs"></i>
            Tugas & Jawaban
        </button>
        <button onclick="switchTab('discussion')" id="tab-discussion" class="tab-btn px-4 py-2.5 text-xs font-extrabold text-textGray rounded-xl flex items-center gap-2 transition-all hover:bg-bgMain whitespace-nowrap">
            <i class="fa-solid fa-comments text-xs"></i>
            Forum Diskusi
        </button>
        <button onclick="switchTab('students-list')" id="tab-students-list" class="tab-btn px-4 py-2.5 text-xs font-extrabold text-textGray rounded-xl flex items-center gap-2 transition-all hover:bg-bgMain whitespace-nowrap">
            <i class="fa-solid fa-graduation-cap text-xs"></i>
            Daftar Siswa
        </button>
    </div>

    <!-- TAB CONTENTS -->
    
    <!-- Tab 1: Sesi & Absensi -->
    <div id="content-sessions" class="tab-content transition-all duration-300">
        <div class="bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Daftar Sesi Pertemuan Kelas</h3>
                    <p class="text-xs text-textGray">Buka sesi pertemuan sebelum memulai pelajaran agar siswa bisa check-in mandiri.</p>
                </div>
                <button onclick="openSessionModal()" class="bg-accentPurple hover:bg-accentPurpleHover text-white text-xs font-bold py-2.5 px-4 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    Mulai Pertemuan Baru
                </button>
            </div>

            @if($sessions->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center bg-bgMain/10 border-2 border-dashed border-borderLight rounded-xl">
                    <div class="w-12 h-12 rounded-full bg-accentPurple/5 text-accentPurple/50 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-bold text-textDark mb-0.5">Belum Ada Sesi Pertemuan</h4>
                    <p class="text-[11px] text-textGray max-w-sm">Pertemuan belajar belum pernah dibuka untuk kelas ini. Klik tombol di atas untuk membuat sesi belajar pertama.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($sessions as $session)
                        <div class="border border-borderLight rounded-2xl p-5 hover:border-accentPurple/30 transition-all shadow-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 select-text">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="text-sm font-extrabold text-textDark">{{ $session->session_title }}</h4>
                                        @if($session->status === 'terbuka')
                                            <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-full select-none flex items-center gap-1 animate-pulse">
                                                <i class="fa-solid fa-circle text-[6px]"></i>
                                                Absensi Terbuka
                                            </span>
                                        @else
                                            <span class="bg-rose-50 border border-rose-200 text-rose-700 text-[10px] font-bold px-2 py-0.5 rounded-full select-none flex items-center gap-1">
                                                <i class="fa-solid fa-circle text-[6px]"></i>
                                                Absensi Tertutup
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-textMuted mt-1">Dibuka pada: {{ $session->opened_at ? date('d-m-Y H:i', strtotime($session->opened_at)) : '-' }} @if($session->closed_at) &bull; Ditutup pada: {{ date('d-m-Y H:i', strtotime($session->closed_at)) }} @endif</p>
                                </div>
                                <div class="flex items-center gap-2 self-start sm:self-auto select-none">
                                    <form method="POST" action="{{ route('teachers.session.toggle', $session->id_class_session) }}">
                                        @csrf
                                        @if($session->status === 'terbuka')
                                            <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs py-2 px-3.5 rounded-xl transition-all shadow-sm flex items-center gap-1">
                                                <i class="fa-solid fa-lock text-[10px]"></i>
                                                Tutup Absensi
                                            </button>
                                        @else
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2 px-3.5 rounded-xl transition-all shadow-sm flex items-center gap-1">
                                                <i class="fa-solid fa-lock-open text-[10px]"></i>
                                                Buka Absensi
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </div>

                            <!-- Attendance collapsible drawer -->
                            <div class="bg-bgMain/30 border border-borderLight rounded-xl p-4 select-text">
                                <div class="flex items-center justify-between mb-3 border-b border-borderLight pb-2 select-none">
                                    <span class="text-xs font-extrabold text-textDark flex items-center gap-1.5">
                                        <i class="fa-solid fa-clipboard-user text-indigo-500"></i>
                                        Rekapitulasi Kehadiran Sesi
                                    </span>
                                    <span class="text-[10px] font-bold text-textGray">
                                        Hadir: {{ $session->attendances->where('status', 'hadir')->count() }} &bull; Alpa: {{ $session->attendances->where('status', 'alpa')->count() }}
                                    </span>
                                </div>

                                @if($session->attendances->isEmpty())
                                    <p class="text-[10px] text-textMuted italic text-center py-2">Belum ada siswa yang mengisi absensi untuk pertemuan ini.</p>
                                @else
                                    <div class="max-h-56 overflow-y-auto pr-1 space-y-2">
                                        @foreach($session->attendances as $attendance)
                                            <div class="flex items-center justify-between text-xs py-1.5 border-b border-borderLight/50 last:border-b-0">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-6 h-6 rounded-full bg-accentPurple/5 text-accentPurple flex items-center justify-center font-bold text-[9px] uppercase">
                                                        {{ substr($attendance->student->name ?? '?', 0, 2) }}
                                                    </div>
                                                    <span class="font-bold text-textDark">{{ $attendance->student->name ?? 'Siswa Terhapus' }}</span>
                                                </div>
                                                <div class="flex items-center gap-3 font-semibold text-[10px]">
                                                    <span class="text-textMuted">{{ date('H:i', strtotime($attendance->clock_in)) }} WIB</span>
                                                    @if($attendance->status === 'hadir')
                                                        <span class="bg-emerald-50 border border-emerald-100 text-emerald-700 text-[9px] font-bold px-2 py-0.5 rounded-full select-none uppercase">Hadir</span>
                                                    @elseif($attendance->status === 'alpa')
                                                        <span class="bg-rose-50 border border-rose-100 text-rose-700 text-[9px] font-bold px-2 py-0.5 rounded-full select-none uppercase">Alpa</span>
                                                    @else
                                                        <span class="bg-amber-50 border border-amber-100 text-amber-700 text-[9px] font-bold px-2 py-0.5 rounded-full select-none uppercase">{{ $attendance->status }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Tab 2: Materi Belajar -->
    <div id="content-materials" class="tab-content hidden transition-all duration-300">
        <div class="bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Katalog Materi Belajar</h3>
                    <p class="text-xs text-textGray">Bagikan modul PDF, dokumen rangkuman, atau referensi pembelajaran berbasis Sesi Pertemuan.</p>
                </div>
                <button onclick="openMaterialModal()" class="bg-accentPurple hover:bg-accentPurpleHover text-white text-xs font-bold py-2.5 px-4 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    Unggah Materi Baru
                </button>
            </div>

            @if($materials->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center bg-bgMain/10 border-2 border-dashed border-borderLight rounded-xl">
                    <div class="w-12 h-12 rounded-full bg-accentPurple/5 text-accentPurple/50 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-bold text-textDark mb-0.5">Belum Ada Materi</h4>
                    <p class="text-[11px] text-textGray max-w-sm">Belum ada modul ajar yang ditambahkan untuk kelas ini. Klik tombol di atas untuk berbagi modul pertama.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 select-text">
                    @foreach($materials as $material)
                        <div class="border border-borderLight rounded-2xl p-5 hover:border-accentPurple/30 transition-all shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-3 select-none">
                                    <div class="flex items-center gap-2">
                                        <span class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase">MODUL</span>
                                        <span class="bg-indigo-50/50 text-indigo-600 text-[10px] font-bold px-2 py-0.5 rounded-lg border border-indigo-100/30">
                                            {{ $material->classSession->session_title ?? 'Sesi Terhapus' }}
                                        </span>
                                    </div>
                                    <form method="POST" action="{{ route('teachers.material.destroy', $material->id_material) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-textMuted hover:text-rose-500 transition-colors" title="Hapus Materi">
                                            <i class="fa-regular fa-trash-can text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                                <h4 class="text-xs sm:text-sm font-bold text-textDark mb-1.5">{{ $material->title }}</h4>
                                <p class="text-xs text-textGray leading-relaxed mb-4 whitespace-pre-line">{{ $material->description ?? 'Tidak ada deskripsi tambahan.' }}</p>
                            </div>
                            
                            @if($material->file_path)
                                <div class="mt-2 pt-3 border-t border-borderLight select-none">
                                    <a href="{{ asset($material->file_path) }}" target="_blank" class="w-full bg-bgMain hover:bg-borderLight border border-borderLight text-textDark font-bold text-xs py-2 px-3 rounded-xl transition-all flex items-center justify-between">
                                        <span class="flex items-center gap-2 truncate">
                                            <i class="fa-solid fa-file-pdf text-rose-500 text-sm"></i>
                                            <span class="truncate pr-4 text-[11px]">{{ basename($material->file_path) }}</span>
                                        </span>
                                        <i class="fa-solid fa-download text-textMuted text-xs"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Tab 3: Tugas & Jawaban -->
    <div id="content-assignments" class="tab-content hidden transition-all duration-300">
        <div class="bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Manajemen Tugas Belajar</h3>
                    <p class="text-xs text-textGray">Berikan tugas terstruktur per Sesi Pertemuan, atur tenggat waktu, dan beri penilaian.</p>
                </div>
                <button onclick="openAssignmentModal()" class="bg-accentPurple hover:bg-accentPurpleHover text-white text-xs font-bold py-2.5 px-4 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    Buat Tugas Baru
                </button>
            </div>

            @if($assignments->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center bg-bgMain/10 border-2 border-dashed border-borderLight rounded-xl">
                    <div class="w-12 h-12 rounded-full bg-accentPurple/5 text-accentPurple/50 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-bold text-textDark mb-0.5">Belum Ada Tugas Aktif</h4>
                    <p class="text-[11px] text-textGray max-w-sm">Belum ada tugas belajar yang dibuat untuk kelas ini. Klik tombol di atas untuk menugaskan latihan pertama.</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($assignments as $assignment)
                        <div class="border border-borderLight rounded-2xl p-5 hover:border-accentPurple/25 transition-all shadow-sm">
                            <!-- Assignment info header -->
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 mb-4 select-text">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="text-sm font-extrabold text-textDark">{{ $assignment->title }}</h4>
                                        <span class="bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full select-none">
                                            Tenggat: {{ date('d-m-Y H:i', strtotime($assignment->deadline_at)) }}
                                        </span>
                                        <span class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full select-none">
                                            Sesi: {{ $assignment->classSession->session_title ?? 'Sesi Terhapus' }}
                                        </span>
                                    </div>
                                    <p class="text-[10px] text-textMuted mt-1">Ditugaskan pada: {{ $assignment->created_at ? $assignment->created_at->format('d-m-Y H:i') : '-' }}</p>
                                </div>
                                <div class="flex items-center gap-2 select-none">
                                    <form method="POST" action="{{ route('teachers.assignment.destroy', $assignment->id_assignment) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Semua jawaban terkumpul dari siswa akan terhapus permanen.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-600 font-bold text-xs py-2 px-3.5 rounded-xl transition-all shadow-sm flex items-center gap-1">
                                            <i class="fa-regular fa-trash-can text-[10px]"></i>
                                            Hapus Tugas
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Assignment instructions -->
                            <div class="text-xs text-textGray leading-relaxed mb-4 border-l-4 border-indigo-500/50 pl-3.5 whitespace-pre-line select-text">
                                {{ $assignment->instructions }}
                            </div>

                            <!-- Attachment link -->
                            @if($assignment->file_path)
                                <div class="mb-4 select-none">
                                    <a href="{{ asset($assignment->file_path) }}" target="_blank" class="inline-flex bg-bgMain hover:bg-borderLight border border-borderLight text-textDark font-bold text-[10px] py-1.5 px-3 rounded-lg transition-all items-center gap-2">
                                        <i class="fa-solid fa-file-invoice text-indigo-500 text-xs"></i>
                                        Lampiran Tugas: {{ basename($assignment->file_path) }}
                                    </a>
                                </div>
                            @endif

                            <!-- Student Submissions inside assignment collapsible -->
                            <div class="bg-bgMain/30 border border-borderLight rounded-xl p-4 select-text">
                                <div class="flex items-center justify-between mb-3 border-b border-borderLight pb-2 select-none">
                                    <span class="text-xs font-extrabold text-textDark flex items-center gap-1.5">
                                        <i class="fa-solid fa-file-import text-accentPurple"></i>
                                        Jawaban Dikumpulkan ({{ $assignment->submissions->count() }})
                                    </span>
                                </div>

                                @if($assignment->submissions->isEmpty())
                                    <p class="text-[10px] text-textMuted italic text-center py-2">Belum ada siswa yang mengumpulkan tugas ini.</p>
                                @else
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-left text-xs">
                                            <thead>
                                                <tr class="text-[9px] uppercase tracking-wider font-extrabold text-textMuted border-b border-borderLight select-none">
                                                    <th class="pb-2">Siswa</th>
                                                    <th class="pb-2">Waktu Kumpul</th>
                                                    <th class="pb-2">Jawaban File</th>
                                                    <th class="pb-2">Nilai</th>
                                                    <th class="pb-2 text-right">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-borderLight/50 font-semibold text-textGray">
                                                @foreach($assignment->submissions as $sub)
                                                    <tr class="hover:bg-bgMain/40 transition-colors">
                                                        <td class="py-2.5">
                                                            <div class="flex items-center gap-2">
                                                                <div class="w-5 h-5 rounded-full bg-accentPurple/5 text-accentPurple flex items-center justify-center text-[8px] font-bold uppercase select-none">
                                                                    {{ substr($sub->student->name ?? '?', 0, 2) }}
                                                                </div>
                                                                <span class="text-textDark font-bold">{{ $sub->student->name ?? 'Siswa Terhapus' }}</span>
                                                            </div>
                                                        </td>
                                                        <td class="py-2.5 text-textMuted">
                                                            {{ $sub->submitted_at ? date('d-m-Y H:i', strtotime($sub->submitted_at)) : '-' }}
                                                        </td>
                                                        <td class="py-2.5">
                                                            @if($sub->file_path)
                                                                <a href="{{ asset($sub->file_path) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 transition-colors underline flex items-center gap-1 select-none">
                                                                    <i class="fa-solid fa-file-arrow-down"></i>
                                                                    Unduh
                                                                </a>
                                                            @else
                                                                <span class="text-textMuted">Tidak ada file</span>
                                                            @endif
                                                        </td>
                                                        <td class="py-2.5">
                                                            @if($sub->grade !== null)
                                                                <span class="bg-emerald-50 border border-emerald-100 text-emerald-700 text-[10px] font-extrabold px-2 py-0.5 rounded-lg select-none">
                                                                    {{ $sub->grade }}/100
                                                                </span>
                                                            @else
                                                                <span class="bg-amber-50 border border-amber-100 text-amber-700 text-[10px] font-extrabold px-2 py-0.5 rounded-lg select-none">
                                                                    Belum dinilai
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="py-2.5 text-right select-none">
                                                            <button onclick="openGradeModal({{ $sub->id_submission }}, '{{ addslashes($sub->student->name ?? '') }}', '{{ $sub->grade ?? '' }}', '{{ addslashes($sub->teacher_feedback ?? '') }}')" class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-[10px] py-1 px-2.5 rounded-lg transition-all shadow-sm">
                                                                Beri Nilai
                                                            </button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Tab 4: Forum Diskusi -->
    <div id="content-discussion" class="tab-content hidden transition-all duration-300">
        <div class="bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm">
            
            @php
                $sessionsWithDiscussions = \App\Models\Discussion::whereIn('class_session_id', $sessions->pluck('id_class_session'))
                    ->whereNull('parent_id')
                    ->pluck('class_session_id')
                    ->unique()
                    ->values()
                    ->toArray();
            @endphp

            <!-- Forum Header with Session Selection Filter -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-4 border-b border-borderLight select-none">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1.5">Forum Diskusi Kelas</h3>
                    <p class="text-xs text-textGray">Gunakan forum ini untuk berinteraksi, tanya jawab, atau memberikan pengumuman terstruktur per Sesi.</p>
                </div>
                @if(!$sessions->isEmpty())
                    <div class="flex items-center gap-2 shrink-0">
                        <label for="filter_discussion_session" class="text-xs font-bold text-textGray">Tampilkan Diskusi Sesi:</label>
                        <select id="filter_discussion_session" onchange="window.location.href='?discussion_session_id=' + this.value + '&tab=discussion'"
                            class="bg-white border border-borderLight rounded-xl py-1.5 px-3 text-xs font-semibold text-textDark focus:outline-none focus:ring-1 focus:ring-accentPurple transition-all shadow-sm cursor-pointer">
                            @foreach($sessions as $session)
                                <option value="{{ $session->id_class_session }}" {{ $selectedSessionId == $session->id_class_session ? 'selected' : '' }}>
                                    {{ $session->session_title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <!-- Posting Thread Form with Confirmation -->
            @if($sessions->isEmpty())
                <div class="bg-rose-50 border border-rose-100 rounded-2xl p-5 text-center text-xs font-bold text-rose-700 mb-8 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm"></i>
                    <span>Harap buat Sesi Pertemuan terlebih dahulu untuk dapat memulai postingan diskusi forum kelas!</span>
                </div>
            @else
                <form id="post-discussion-form" method="POST" action="{{ route('teachers.classroom.store-discussion', $classroom->id_classroom) }}" onsubmit="return handleNewDiscussionSubmit(event)" class="mb-8 select-none">
                    @csrf
                    <div class="bg-bgMain/30 border border-borderLight rounded-2xl p-4 shadow-inner">
                        <div class="mb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2 border-b border-borderLight/40">
                            <div class="flex items-center gap-2">
                                <label for="discussion_session" class="text-xs font-bold text-textGray">Pilih Sesi Diskusi:</label>
                                <select id="discussion_session" name="class_session_id" required class="bg-white border border-borderLight rounded-xl py-1 px-3 text-xs text-textDark focus:outline-none focus:ring-1 focus:ring-accentPurple transition-all shadow-sm font-semibold cursor-pointer">
                                    @foreach($sessions as $session)
                                        <option value="{{ $session->id_class_session }}" {{ $selectedSessionId == $session->id_class_session ? 'selected' : '' }}>
                                            {{ $session->session_title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <span class="text-[10px] text-textMuted italic">*Memulai pengumuman utama baru per sesi</span>
                        </div>
                        <textarea name="comment" required placeholder="Tulis pengumuman kelas baru atau instruksi diskusi utama Anda di sini..." rows="3"
                            class="w-full bg-transparent border-0 resize-none text-xs text-textDark placeholder-textMuted focus:outline-none focus:ring-0"></textarea>
                        <div class="flex justify-end pt-3 border-t border-borderLight/70">
                            <button type="submit" class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-5 rounded-xl transition-all shadow-sm flex items-center gap-1.5 cursor-pointer">
                                <i class="fa-solid fa-bullhorn text-[10px]"></i>
                                Posting Pengumuman Baru
                            </button>
                        </div>
                    </div>
                </form>
            @endif

            <!-- Chronological WhatsApp-style Stream per Selected Session -->
            @if($selectedSessionId)
                @php
                    $activeSession = $sessions->firstWhere('id_class_session', $selectedSessionId);
                @endphp
                <div class="bg-bgMain/10 border border-borderLight rounded-xl p-4">
                    <div class="flex items-center justify-between mb-4 pb-2 border-b border-borderLight select-none">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-comments text-accentPurple text-xs"></i>
                            <h4 class="text-xs font-bold text-textDark uppercase tracking-wider">Log Chat Sesi: {{ $activeSession->session_title ?? '-' }}</h4>
                        </div>
                        <span class="text-[10px] bg-accentPurple/10 text-accentPurple font-black px-2.5 py-1 rounded-xl">WhatsApp Group View</span>
                    </div>

                    <!-- Chat Bubbles logs -->
                    <div class="space-y-4 max-h-[420px] overflow-y-auto mb-4 p-4 bg-white rounded-xl border border-borderLight/60 select-text">
                        @if($discussions->isEmpty())
                            <p class="text-xs text-textMuted italic text-center py-8 select-none">Belum ada diskusi yang dimulai pada sesi ini. Posting pengumuman di atas atau ketik chat pertama Anda di bawah!</p>
                        @else
                            @foreach($discussions as $disc)
                                @php
                                    $isMe = $disc->user_id === auth()->user()->id_user;
                                    $userRole = $disc->user->role ?? 'siswa';
                                @endphp
                                <div class="flex gap-2.5 {{ $isMe ? 'flex-row-reverse' : '' }} mb-3">
                                    <!-- Avatar -->
                                    <div class="w-8 h-8 rounded-full border border-accentPurple/10 bg-accentPurple/5 flex items-center justify-center text-accentPurple shrink-0 select-none text-[10px] font-extrabold uppercase">
                                        {{ substr($disc->user->name ?? 'U', 0, 2) }}
                                    </div>
                                    
                                    <div class="max-w-[75%]">
                                        <!-- Header with Name, Role Badge, Date, Reply, and Delete -->
                                        <div class="flex flex-wrap items-center gap-1.5 mb-0.5 px-1 {{ $isMe ? 'flex-row-reverse' : '' }} select-none">
                                            <span class="text-[9px] font-extrabold text-textDark">{{ $disc->user->name ?? 'Mantan Siswa' }}</span>
                                            
                                            @if($userRole === 'guru')
                                                <span class="bg-amber-50 border border-amber-200 text-amber-700 text-[8px] font-extrabold px-1.5 py-0.2 rounded select-none uppercase">GURU</span>
                                            @else
                                                <span class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-[8px] font-extrabold px-1.5 py-0.2 rounded select-none uppercase">SISWA</span>
                                            @endif

                                            <span class="text-[8px] text-textMuted">({{ $disc->created_at ? $disc->created_at->diffForHumans() : '-' }})</span>
                                            <span class="text-textMuted select-none text-[8px]">•</span>
                                            
                                            <button type="button" onclick="activateReply({{ $selectedSessionId }}, {{ $disc->id_discussion }}, '{{ addslashes($disc->user->name ?? 'Siswa') }}', '{{ addslashes(Str::limit($disc->comment, 40)) }}')"
                                                class="text-[9px] font-bold text-accentPurple hover:text-accentPurpleHover flex items-center gap-0.5 transition-colors cursor-pointer select-none">
                                                <i class="fa-solid fa-reply text-[8px]"></i> Balas
                                            </button>

                                            <!-- Teacher can delete any message -->
                                            <span class="text-textMuted select-none text-[8px]">•</span>
                                            <form method="POST" action="{{ route('teachers.discussion.destroy', $disc->id_discussion) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')" class="inline select-none">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-[9px] font-bold text-rose-500 hover:text-rose-700 transition-colors cursor-pointer select-none">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                        
                                        <!-- Message Bubble -->
                                        <div class="rounded-2xl py-2 px-3 text-xs leading-relaxed {{ $isMe ? 'bg-accentPurple text-white rounded-tr-none' : 'bg-bgMain border border-borderLight text-textDark rounded-tl-none' }}">
                                            <!-- WhatsApp Style Quoted Box if parent exists -->
                                            @if($disc->parent_id && $disc->parent)
                                                @if($isMe)
                                                    <div class="border-l-4 border-white/60 bg-white/10 p-2 rounded-r-lg mb-2 text-[10px] leading-tight text-white/95 select-none">
                                                        <p class="font-extrabold text-white mb-0.5">{{ $disc->parent->user->name ?? 'Mantan Siswa' }}</p>
                                                        <p class="truncate">{{ $disc->parent->comment }}</p>
                                                    </div>
                                                @else
                                                    <div class="border-l-4 border-indigo-500 bg-indigo-50/70 p-2 rounded-r-lg mb-2 text-[10px] leading-tight text-textGray select-none">
                                                        <p class="font-extrabold text-indigo-700 mb-0.5">{{ $disc->parent->user->name ?? 'Mantan Siswa' }}</p>
                                                        <p class="truncate">{{ $disc->parent->comment }}</p>
                                                    </div>
                                                @endif
                                            @endif
                                            
                                            <p class="whitespace-pre-wrap">{{ $disc->comment }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <!-- Quick chat input with reply preview -->
                    <form method="POST" action="{{ route('teachers.classroom.store-discussion', $classroom->id_classroom) }}" class="select-none">
                        @csrf
                        <input type="hidden" name="class_session_id" value="{{ $selectedSessionId }}">
                        <input type="hidden" name="parent_id" id="parent-id-{{ $selectedSessionId }}" value="">

                        <!-- Reply preview banner -->
                        <div id="reply-preview-{{ $selectedSessionId }}" class="hidden flex items-center justify-between bg-indigo-50 border border-indigo-100 rounded-xl p-2.5 mb-2.5 text-[10px] select-none">
                            <div class="flex items-center gap-2 min-w-0">
                                <div class="w-1 h-5 bg-accentPurple rounded-full shrink-0"></div>
                                <div class="truncate">
                                    <span class="text-accentPurple font-black">Membalas <span id="reply-user-{{ $selectedSessionId }}">Siswa</span>:</span>
                                    <span class="text-textGray italic ml-1" id="reply-text-{{ $selectedSessionId }}">Isi chat...</span>
                                </div>
                            </div>
                            <button type="button" onclick="cancelReply({{ $selectedSessionId }})"
                                class="w-4 h-4 rounded-full bg-white border border-borderLight flex items-center justify-center text-textMuted hover:text-rose-500 hover:border-rose-100 transition-all shrink-0">
                                <i class="fa-solid fa-xmark text-[9px]"></i>
                            </button>
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="text" name="comment" required placeholder="Tulis komentar atau ketik chat per sesi di sini..."
                                class="flex-1 bg-white border border-borderLight focus:border-accentPurple focus:ring-accentPurple/15 rounded-xl py-2 px-4 text-xs text-textDark placeholder-textMuted focus:outline-none focus:ring-2 transition-all shadow-sm">
                            <button type="submit"
                                class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-1 shrink-0 cursor-pointer">
                                <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                Kirim
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Tab 5: Daftar Siswa -->
    <div id="content-students-list" class="tab-content hidden transition-all duration-300">
        <div class="bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm">
            <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Anggota Kelas / Siswa Terdaftar</h3>
            <p class="text-xs text-textGray mb-6">Berikut adalah daftar seluruh siswa aktif SMA Ma'arif 1 Metro yang telah bergabung dalam ruang kelas belajar ini.</p>

            @if($students->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center bg-bgMain/10 border-2 border-dashed border-borderLight rounded-xl select-text">
                    <div class="w-12 h-12 rounded-full bg-accentPurple/5 text-accentPurple/50 flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-bold text-textDark mb-0.5">Belum Ada Siswa</h4>
                    <p class="text-[11px] text-textGray max-w-sm mb-4">Belum ada siswa yang bergabung. Bagikan kode unik akses bergabung di atas kepada siswa Anda.</p>
                    <div class="flex items-center gap-2">
                        <span class="font-mono bg-amber-50 border border-amber-200 text-amber-700 text-xs px-3 py-1.5 rounded-xl font-bold select-all tracking-widest">{{ $classroom->enrollment_code }}</span>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto select-text">
                    <table class="w-full border-collapse text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-borderLight text-[10px] font-bold uppercase tracking-wider text-textMuted select-none">
                                <th class="py-3 px-3">Nama Lengkap Siswa</th>
                                <th class="py-3 px-3">Email</th>
                                <th class="py-3 px-3 text-right">Tanggal Bergabung</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-borderLight text-textGray font-semibold">
                            @foreach($students as $student)
                                <tr class="hover:bg-bgMain/30 transition-colors">
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-7 h-7 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple text-[10px] font-bold select-none uppercase">
                                                {{ substr($student->name, 0, 2) }}
                                            </div>
                                            <span class="text-textDark font-extrabold">{{ $student->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 text-textMuted font-mono text-[11px]">{{ $student->email }}</td>
                                    <td class="py-3 px-3 text-right text-textMuted select-none">{{ $student->pivot->created_at ? $student->pivot->created_at->format('d-m-Y') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>

<!-- MODALS -->

<!-- Modal 1: Create Session -->
<div id="add-session-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none">
    <div class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">
        <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-accentPurple/10 text-accentPurple flex items-center justify-center">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-textDark">Buka Pertemuan Baru</h3>
            </div>
            <button type="button" onclick="closeSessionModal()" class="text-textMuted hover:text-textDark transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('teachers.classroom.store-session', $classroom->id_classroom) }}">
            @csrf
            <div class="mb-6">
                <label for="session_title" class="block text-xs font-bold text-textGray mb-1.5">Judul Sesi / Pokok Bahasan</label>
                <input type="text" id="session_title" name="session_title" required placeholder="Contoh: Pertemuan 1 - Aljabar Linier"
                    class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                <p class="text-[10px] text-textMuted mt-1.5">Setelah dibuat, sistem absensi untuk pertemuan ini langsung berstatus Terbuka.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                <button type="button" onclick="closeSessionModal()"
                    class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                    Batal
                </button>
                <button type="submit"
                    class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                    Buka Sesi Belajar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Upload Material -->
<div id="add-material-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none">
    <div class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">
        <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-textDark">Unggah Materi Belajar</h3>
            </div>
            <button type="button" onclick="closeMaterialModal()" class="text-textMuted hover:text-textDark transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('teachers.classroom.store-material', $classroom->id_classroom) }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4 mb-6">
                @if($sessions->isEmpty())
                    <div class="bg-rose-50 border border-rose-100 rounded-xl p-4 text-center text-xs font-bold text-rose-700">
                        Mohon buat Sesi Pertemuan terlebih dahulu sebelum mengunggah materi belajar!
                    </div>
                @else
                    <div>
                        <label for="material_session" class="block text-xs font-bold text-textGray mb-1.5">Pilih Sesi Pertemuan</label>
                        <select id="material_session" name="class_session_id" required class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-2 px-3 text-xs text-textDark focus:outline-none focus:bg-white transition-all shadow-sm">
                            @foreach($sessions as $session)
                                <option value="{{ $session->id_class_session }}">{{ $session->session_title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="material_title" class="block text-xs font-bold text-textGray mb-1.5">Judul Materi</label>
                        <input type="text" id="material_title" name="title" required placeholder="Contoh: Modul Bab 2 - Sistem Persamaan"
                            class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                    </div>
                    <div>
                        <label for="material_description" class="block text-xs font-bold text-textGray mb-1.5">Deskripsi / Catatan Tambahan (Opsional)</label>
                        <textarea id="material_description" name="description" placeholder="Beri rangkuman singkat atau catatan pengerjaan bagi siswa..." rows="3"
                            class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm resize-none"></textarea>
                    </div>
                    <div>
                        <label for="material_file" class="block text-xs font-bold text-textGray mb-1.5">Unggah Lampiran File (PDF/DOCX/Gambar, Max 10MB)</label>
                        <input type="file" id="material_file" name="file" required
                            class="w-full bg-bgMain/30 border border-borderLight rounded-xl py-2 px-3 text-xs text-textDark focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm cursor-pointer file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-accentPurple/10 file:text-accentPurple hover:file:bg-accentPurple/25 file:cursor-pointer">
                    </div>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                <button type="button" onclick="closeMaterialModal()"
                    class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                    Batal
                </button>
                @if(!$sessions->isEmpty())
                    <button type="submit"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Simpan Materi
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Create Assignment -->
<div id="add-assignment-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none">
    <div class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">
        <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-textDark">Buat Tugas Belajar</h3>
            </div>
            <button type="button" onclick="closeAssignmentModal()" class="text-textMuted hover:text-textDark transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('teachers.classroom.store-assignment', $classroom->id_classroom) }}" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4 mb-6">
                @if($sessions->isEmpty())
                    <div class="bg-rose-50 border border-rose-100 rounded-xl p-4 text-center text-xs font-bold text-rose-700">
                        Mohon buat Sesi Pertemuan terlebih dahulu sebelum membuat tugas belajar baru!
                    </div>
                @else
                    <div>
                        <label for="assignment_session" class="block text-xs font-bold text-textGray mb-1.5">Pilih Sesi Pertemuan</label>
                        <select id="assignment_session" name="class_session_id" required class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-2 px-3 text-xs text-textDark focus:outline-none focus:bg-white transition-all shadow-sm">
                            @foreach($sessions as $session)
                                <option value="{{ $session->id_class_session }}">{{ $session->session_title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="assign_title" class="block text-xs font-bold text-textGray mb-1.5">Judul Tugas</label>
                        <input type="text" id="assign_title" name="title" required placeholder="Contoh: Tugas Individu 1 - Turunan Aljabar"
                            class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                    </div>
                    <div>
                        <label for="assign_inst" class="block text-xs font-bold text-textGray mb-1.5">Instruksi Pengerjaan Tugas</label>
                        <textarea id="assign_inst" name="instructions" required placeholder="Tulis instruksi lengkap tugas, poin penilaian, atau panduan pengerjaan..." rows="3"
                            class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm resize-none"></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="assign_deadline" class="block text-xs font-bold text-textGray mb-1.5">Tenggat Waktu (Deadline)</label>
                            <input type="datetime-local" id="assign_deadline" name="deadline_at" required
                                class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-2 px-3 text-xs text-textDark focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        </div>
                        <div>
                            <label for="assign_file" class="block text-xs font-bold text-textGray mb-1.5">Lampiran File (Opsional)</label>
                            <input type="file" id="assign_file" name="file"
                                class="w-full bg-bgMain/30 border border-borderLight rounded-xl py-1.5 px-3 text-[10px] text-textDark focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm cursor-pointer file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[10px] file:font-bold file:bg-accentPurple/10 file:text-accentPurple hover:file:bg-accentPurple/25 file:cursor-pointer">
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                <button type="button" onclick="closeAssignmentModal()"
                    class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                    Batal
                </button>
                @if(!$sessions->isEmpty())
                    <button type="submit"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Simpan & Rilis Tugas
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Modal 4: Grade Student Submission -->
<div id="grade-submission-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none">
    <div class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">
        <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                    <i class="fa-solid fa-square-poll-vertical"></i>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-textDark">Koreksi Jawaban Siswa</h3>
            </div>
            <button type="button" onclick="closeGradeModal()" class="text-textMuted hover:text-textDark transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="grade-submission-form" method="POST" action="">
            @csrf
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-xs font-bold text-textGray mb-1">Nama Siswa</label>
                    <p id="grade-student-name" class="text-sm font-extrabold text-textDark bg-bgMain py-2.5 px-4 rounded-xl border border-borderLight"></p>
                </div>
                <div>
                    <label for="sub_grade" class="block text-xs font-bold text-textGray mb-1.5">Nilai Tugas (Skala 0 - 100)</label>
                    <input type="number" id="sub_grade" name="grade" min="0" max="100" required placeholder="Contoh: 85"
                        class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm font-bold">
                </div>
                <div>
                    <label for="sub_feedback" class="block text-xs font-bold text-textGray mb-1.5">Umpan Balik / Catatan Guru</label>
                    <textarea id="sub_feedback" name="teacher_feedback" placeholder="Tulis masukan, kritik membangun, atau instruksi perbaikan..." rows="3"
                        class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                <button type="button" onclick="closeGradeModal()"
                    class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                    Batal
                </button>
                <button type="submit"
                    class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                    Simpan Penilaian
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 5: Warning Duplicate Discussion -->
<div id="duplicate-discussion-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none">
    <div class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-borderLight select-none">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-sm sm:text-base font-bold text-textDark">Peringatan Batasan Diskusi</h3>
            </div>
            <button type="button" onclick="closeDuplicateDiscussionModal()" class="text-textMuted hover:text-textDark transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="mb-6 select-text text-left">
            <p class="text-xs text-textGray leading-relaxed">
                Sesi pertemuan ini sudah memiliki **Forum Diskusi Utama** yang aktif. Berdasarkan kebijakan sistem, **satu sesi hanya diperbolehkan memiliki 1 diskusi utama**.
            </p>
            <p class="text-xs text-textGray leading-relaxed mt-2.5">
                Silakan gunakan fitur **Balas (Reply)** pada kolom chat di bagian bawah forum untuk melanjutkan obrolan, bertanya, atau memberikan jawaban pada sesi tersebut.
            </p>
        </div>

        <div class="flex items-center justify-end pt-3 border-t border-borderLight select-none">
            <button type="button" onclick="closeDuplicateDiscussionModal()"
                class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-5 rounded-xl transition-all shadow-sm">
                Mengerti
            </button>
        </div>
    </div>
</div>

<!-- Vanilla Javascript Dashboard Controls -->
<script>
    // Lightweight snappy tab toggler
    function switchTab(tabName) {
        // Toggle Active Tab Style
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-accentPurple/10', 'text-accentPurple');
        });
        const activeBtn = document.getElementById(`tab-${tabName}`);
        activeBtn.classList.add('bg-accentPurple/10', 'text-accentPurple');

        // Toggle Tab Content Visibilities
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        const activeContent = document.getElementById(`content-${tabName}`);
        activeContent.classList.remove('hidden');
    }

    // Restore Tab focus on page load from URL parameters
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab');
        if (tab) {
            switchTab(tab);
        }
        
        // Auto scroll chat box to the bottom to mimic real chat
        const chatLogs = document.querySelector('.max-h-\\[420px\\]');
        if (chatLogs) {
            chatLogs.scrollTop = chatLogs.scrollHeight;
        }
    });

    // Modal 1: Create Session controls
    function openSessionModal() {
        const modal = document.getElementById('add-session-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-95');
        dialog.classList.add('scale-100');
        setTimeout(() => {
            document.getElementById('session_title').focus();
        }, 150);
    }

    function closeSessionModal() {
        const modal = document.getElementById('add-session-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.add('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-100');
        dialog.classList.add('scale-95');
    }

    // Modal 2: Upload Material controls
    function openMaterialModal() {
        const modal = document.getElementById('add-material-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-95');
        dialog.classList.add('scale-100');
        setTimeout(() => {
            const el = document.getElementById('material_title');
            if (el) el.focus();
        }, 150);
    }

    function closeMaterialModal() {
        const modal = document.getElementById('add-material-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.add('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-100');
        dialog.classList.add('scale-95');
    }

    // Modal 3: Create Assignment controls
    function openAssignmentModal() {
        const modal = document.getElementById('add-assignment-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-95');
        dialog.classList.add('scale-100');
        setTimeout(() => {
            const el = document.getElementById('assign_title');
            if (el) el.focus();
        }, 150);
    }

    function closeAssignmentModal() {
        const modal = document.getElementById('add-assignment-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.add('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-100');
        dialog.classList.add('scale-95');
    }

    // Modal 4: Grade Student Submission controls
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

    // Discussion Reply and Confirmation Handlers
    const sessionsWithDiscussions = @json($sessionsWithDiscussions);

    function handleNewDiscussionSubmit(event) {
        const selectEl = document.getElementById('discussion_session');
        if (!selectEl) return true;
        const sessionId = parseInt(selectEl.value);
        
        if (sessionsWithDiscussions.includes(sessionId)) {
            event.preventDefault();
            openDuplicateDiscussionModal();
            return false;
        }
        return true;
    }

    function openDuplicateDiscussionModal() {
        const modal = document.getElementById('duplicate-discussion-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-95');
        dialog.classList.add('scale-100');
    }

    function closeDuplicateDiscussionModal() {
        const modal = document.getElementById('duplicate-discussion-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.add('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-100');
        dialog.classList.add('scale-95');
    }

    function activateReply(sessionId, discussionId, userName, commentSnippet) {
        const parentInput = document.getElementById(`parent-id-${sessionId}`);
        const previewDiv = document.getElementById(`reply-preview-${sessionId}`);
        const replyUser = document.getElementById(`reply-user-${sessionId}`);
        const replyText = document.getElementById(`reply-text-${sessionId}`);

        if (parentInput && previewDiv && replyUser && replyText) {
            parentInput.value = discussionId;
            replyUser.textContent = userName;
            replyText.textContent = `"${commentSnippet}"`;
            previewDiv.classList.remove('hidden');
            
            // Scroll preview gently to show it clearly
            previewDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function cancelReply(sessionId) {
        const parentInput = document.getElementById(`parent-id-${sessionId}`);
        const previewDiv = document.getElementById(`reply-preview-${sessionId}`);

        if (parentInput && previewDiv) {
            parentInput.value = '';
            previewDiv.classList.add('hidden');
        }
    }
</script>
@endsection