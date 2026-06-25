@extends('layouts.app')

@section('content')
    <div class="col-span-full space-y-6 select-none">
        
        <!-- Flash Alerts -->
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3.5 rounded-xl text-xs font-bold flex items-center gap-2.5 shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3.5 rounded-xl text-xs font-bold flex items-center gap-2.5 shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Banner Kelas -->
        <div class="relative bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm overflow-hidden flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <!-- Background premium graphic glow -->
            <div class="absolute top-0 right-0 w-80 h-full bg-gradient-to-l from-accentPurple/5 to-transparent pointer-events-none"></div>
            
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-accentPurple/10 border border-accentPurple/20 flex items-center justify-center text-accentPurple text-2xl shrink-0 uppercase font-black">
                    {{ substr($classroom->name, 0, 2) }}
                </div>
                <div>
                    <span class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-[10px] px-2.5 py-0.5 rounded-full font-bold uppercase select-none">
                        {{ $classroom->subject->name ?? 'Mata Pelajaran' }}
                    </span>
                    <h1 class="text-lg sm:text-xl font-bold text-textDark mt-1 leading-tight">{{ $classroom->name }}</h1>
                    <p class="text-xs text-textGray mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="flex items-center gap-1.5">
                            <i class="fa-solid fa-user-tie text-accentPurple/50"></i>
                            <span>Guru: <strong>{{ $classroom->teacher->name ?? 'Guru Terhapus' }}</strong></span>
                        </span>
                        <span class="text-borderLight hidden sm:inline">|</span>
                        <span class="flex items-center gap-1.5 font-medium">
                            <i class="fa-regular fa-calendar-days text-accentPurple/50"></i>
                            <span>T.A {{ $classroom->academic_year }} &bull; Smt. {{ ucfirst($classroom->semester) }}</span>
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 relative z-10 shrink-0">
                <a href="{{ route('students.my-classroom') }}"
                    class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    Kembali ke Kelas Saya
                </a>
            </div>
        </div>

        <!-- Section Sessions / Accordion -->
        <div class="space-y-4">
            <div class="flex items-center justify-between px-1">
                <h2 class="text-sm font-bold text-textDark uppercase tracking-wider">Sesi Pertemuan Kelas</h2>
                <span class="text-xs text-textMuted">{{ count($sessions) }} Pertemuan Terdaftar</span>
            </div>

            @if($sessions->isEmpty())
                <div class="flex flex-col items-center justify-center py-16 px-4 text-center border-2 border-dashed border-borderLight rounded-2xl bg-bgMain/10">
                    <div class="w-16 h-16 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple/50 text-2xl mb-4">
                        <i class="fa-solid fa-door-closed"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Belum Ada Sesi Pertemuan</h3>
                    <p class="text-xs text-textGray max-w-sm">Guru pengampu kelas ini belum membuat sesi pertemuan belajar aktif saat ini.</p>
                </div>
            @else
                @foreach($sessions as $index => $session)
                    @php
                        // Get attendance for current student
                        $myAttendance = $session->attendances->first();
                        $isAbsenTerbuka = $session->status === 'terbuka';
                    @endphp
                    <!-- Accordion Item Container -->
                    <div class="bg-cardBg border border-borderLight rounded-2xl overflow-hidden shadow-sm transition-all hover:border-accentPurple/15">
                        
                        <!-- Accordion Header -->
                        <button type="button" onclick="toggleAccordion({{ $session->id_class_session }})"
                            class="w-full flex items-center justify-between p-5 text-left bg-white hover:bg-bgMain/10 transition-colors focus:outline-none select-none">
                            <div class="flex items-center gap-3 min-w-0 pr-4">
                                <div class="w-9 h-9 rounded-xl bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple shrink-0">
                                    <i class="fa-regular fa-calendar-check text-sm"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm sm:text-base font-extrabold text-textDark truncate leading-tight">{{ $session->session_title }}</h3>
                                    <p class="text-[10px] text-textMuted mt-0.5 leading-none">
                                        Dibuka: {{ $session->opened_at ? \Carbon\Carbon::parse($session->opened_at)->format('d M Y (H:i)') : '-' }} WIB
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <!-- Status Badge Absensi Sesi -->
                                @if($isAbsenTerbuka)
                                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-100 text-emerald-700 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Absensi Terbuka
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-rose-50 border border-rose-100 text-rose-700 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        <i class="fa-solid fa-lock text-[8px]"></i>
                                        Absensi Tertutup
                                    </span>
                                @endif

                                <!-- Collapse Indicator Arrow -->
                                <span id="session-arrow-{{ $session->id_class_session }}" class="text-textMuted text-xs transition-transform duration-300 transform {{ $index === 0 ? 'rotate-180' : '' }}">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </span>
                            </div>
                        </button>

                        <!-- Accordion Content -->
                        <div id="session-content-{{ $session->id_class_session }}" class="transition-all duration-300 ease-in-out {{ $index === 0 ? 'max-h-infinite p-5 border-t border-borderLight' : 'max-h-0 overflow-hidden' }}">
                            <div class="space-y-6">
                                
                                <!-- a. SECTION ABSENSI -->
                                <div class="bg-bgMain/30 border border-borderLight rounded-xl p-4">
                                    <div class="flex items-center gap-2 mb-3 pb-2 border-b border-borderLight">
                                        <i class="fa-solid fa-circle-user text-accentPurple text-xs"></i>
                                        <h4 class="text-xs font-bold text-textDark uppercase tracking-wider">Laporan Absensi Siswa</h4>
                                    </div>

                                    @if($myAttendance)
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div class="flex items-center gap-3">
                                                @if($myAttendance->status === 'hadir')
                                                    <span class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                                                        <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                                                        Hadir Tepat Waktu
                                                    </span>
                                                @elseif($myAttendance->status === 'terlambat')
                                                    <span class="bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                                                        <i class="fa-solid fa-clock text-amber-500 text-sm"></i>
                                                        Terlambat Hadir
                                                    </span>
                                                @elseif(in_array($myAttendance->status, ['sakit', 'izin']))
                                                    <span class="bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                                                        <i class="fa-solid fa-envelope text-blue-500 text-sm"></i>
                                                        Izin / Sakit
                                                    </span>
                                                @else
                                                    <span class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                                                        <i class="fa-solid fa-circle-xmark text-rose-500 text-sm"></i>
                                                        Alpa (Tidak Hadir)
                                                    </span>
                                                @endif

                                                <div class="text-[10px] text-textMuted leading-tight">
                                                    <p class="font-bold text-textDark">Waktu Check-In:</p>
                                                    <p class="mt-0.5">{{ \Carbon\Carbon::parse($myAttendance->clock_in)->format('d-m-Y H:i') }} WIB</p>
                                                </div>
                                            </div>
                                            <p class="text-[10px] text-textGray italic">Absensi Anda telah terverifikasi oleh sistem.</p>
                                        </div>
                                    @else
                                        @if($isAbsenTerbuka)
                                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                                <div>
                                                    <p class="text-xs text-textDark font-bold">Anda belum mengisi absensi kehadiran.</p>
                                                    <p class="text-[10px] text-textMuted mt-0.5">Silakan pilih status kehadiran Anda dan klik tombol simpan sebelum sesi ditutup.</p>
                                                </div>
                                                <form method="POST" action="{{ route('students.my-classroom.absen', $session->id_class_session) }}" class="flex flex-col sm:flex-row items-end sm:items-center gap-3 w-full md:w-auto">
                                                    @csrf
                                                    <div class="w-full sm:w-44 select-none">
                                                        <select name="status" required
                                                            class="w-full bg-white border border-borderLight focus:border-accentPurple rounded-xl py-2 px-3 text-xs text-textDark focus:outline-none focus:ring-1 focus:ring-accentPurple/25 transition-all shadow-sm font-semibold cursor-pointer">
                                                            <option value="hadir">Hadir</option>
                                                            <option value="terlambat">Terlambat</option>
                                                            <option value="sakit">Sakit</option>
                                                            <option value="izin">Izin</option>
                                                            <option value="alpa">Alpa</option>
                                                        </select>
                                                    </div>
                                                    <button type="submit"
                                                        class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs py-2 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-1.5 shrink-0 h-[36px] justify-center w-full sm:w-auto">
                                                        <i class="fa-solid fa-fingerprint text-xs"></i>
                                                        Kirim Kehadiran
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-2.5 text-rose-700">
                                                <span class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                                                    <i class="fa-solid fa-circle-xmark text-rose-500 text-sm"></i>
                                                    Alpa
                                                </span>
                                                <div class="text-[10px] leading-tight">
                                                    <p class="font-bold">Sesi Absen Telah Berakhir</p>
                                                    <p class="text-textMuted mt-0.5">Sesi absensi ditutup oleh guru pengampu dan Anda tidak melakukan check-in tepat waktu.</p>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                <!-- Grid layout for b. MATERI & c. TUGAS -->
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                                    
                                    <!-- b. SECTION MATERI -->
                                    <div class="bg-white border border-borderLight rounded-xl p-4 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3 pb-2 border-b border-borderLight">
                                                <i class="fa-solid fa-book-open text-accentPurple text-xs"></i>
                                                <h4 class="text-xs font-bold text-textDark uppercase tracking-wider">Materi Belajar</h4>
                                            </div>

                                            @if($session->materials->isEmpty())
                                                <p class="text-xs text-textMuted italic py-4">Belum ada materi belajar yang diunggah untuk pertemuan ini.</p>
                                            @else
                                                <div class="space-y-3">
                                                    @foreach($session->materials as $material)
                                                        <div class="flex items-start justify-between gap-3 p-3 bg-bgMain/30 rounded-xl border border-borderLight hover:bg-white hover:shadow-sm transition-all">
                                                            <div class="min-w-0">
                                                                <p class="text-xs font-bold text-textDark truncate">{{ $material->title }}</p>
                                                                <p class="text-[10px] text-textGray mt-0.5 line-clamp-1">{{ $material->description ?? 'Tidak ada deskripsi.' }}</p>
                                                            </div>
                                                            <a href="{{ asset($material->file_path) }}" download
                                                                class="w-7 h-7 rounded-lg bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple hover:bg-accentPurple hover:text-white transition-all shrink-0"
                                                                title="Unduh berkas materi">
                                                                <i class="fa-solid fa-download text-[10px]"></i>
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- c. SECTION TUGAS -->
                                    <div class="bg-white border border-borderLight rounded-xl p-4 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center gap-2 mb-3 pb-2 border-b border-borderLight">
                                                <i class="fa-solid fa-list-check text-accentPurple text-xs"></i>
                                                <h4 class="text-xs font-bold text-textDark uppercase tracking-wider">Tugas Pembelajaran</h4>
                                            </div>

                                            @if($session->assignments->isEmpty())
                                                <p class="text-xs text-textMuted italic py-4">Tidak ada tugas terdaftar untuk pertemuan ini.</p>
                                            @else
                                                <div class="space-y-4">
                                                    @foreach($session->assignments as $assignment)
                                                        @php
                                                            $mySubmission = $assignment->submissions->first();
                                                            $deadline = \Carbon\Carbon::parse($assignment->deadline_at);
                                                            $isExpired = now()->greaterThan($deadline);
                                                        @endphp
                                                        <div class="p-3 bg-bgMain/30 rounded-xl border border-borderLight">
                                                            <div class="flex items-start justify-between gap-3 mb-2">
                                                                <div>
                                                                    <p class="text-xs font-extrabold text-textDark">{{ $assignment->title }}</p>
                                                                    <p class="text-[10px] text-textGray mt-0.5 leading-relaxed">{{ $assignment->instructions }}</p>
                                                                </div>
                                                                @if($assignment->file_path)
                                                                    <a href="{{ asset($assignment->file_path) }}" download
                                                                        class="w-7 h-7 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shrink-0"
                                                                        title="Unduh lampiran soal tugas">
                                                                        <i class="fa-solid fa-file-pdf text-[10px]"></i>
                                                                    </a>
                                                                @endif
                                                            </div>

                                                            <!-- Deadline Badge -->
                                                            <div class="flex items-center gap-1.5 text-[9px] font-bold py-1 px-2.5 rounded-lg w-max mb-3 {{ $isExpired ? 'bg-rose-50 border border-rose-100 text-rose-600' : 'bg-amber-50 border border-amber-100 text-amber-700' }}">
                                                                <i class="fa-solid fa-hourglass-half"></i>
                                                                <span>Deadline: {{ $deadline->format('d M Y (H:i)') }} WIB</span>
                                                            </div>

                                                            <!-- Submission Status / Action Forms -->
                                                            <div class="border-t border-borderLight/60 pt-3 mt-2">
                                                                @if($mySubmission)
                                                                    <div class="flex items-center justify-between gap-3">
                                                                        <span class="inline-flex items-center gap-1 bg-emerald-50 border border-emerald-100 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-xl">
                                                                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                                                            Sudah Mengumpulkan
                                                                        </span>

                                                                        @if($mySubmission->grade !== null)
                                                                            <div class="text-right">
                                                                                <span class="bg-indigo-600 text-white text-[10px] font-black px-2.5 py-1 rounded-xl">
                                                                                    Nilai: {{ $mySubmission->grade }} / 100
                                                                                </span>
                                                                                @if($mySubmission->teacher_feedback)
                                                                                    <p class="text-[9px] text-textMuted mt-1.5 italic max-w-xs">Feedback: "{{ $mySubmission->teacher_feedback }}"</p>
                                                                                @endif
                                                                            </div>
                                                                        @else
                                                                            <span class="bg-gray-100 border border-gray-200 text-gray-600 text-[10px] font-extrabold px-2.5 py-1 rounded-xl">
                                                                                Menunggu Penilaian
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                @else
                                                                    @if(!$isExpired)
                                                                        <!-- Form submission -->
                                                                        <form method="POST" action="{{ route('students.my-classroom.submit-assignment', $assignment->id_assignment) }}" enctype="multipart/form-data">
                                                                            @csrf
                                                                            <div class="flex flex-col sm:flex-row items-end sm:items-center gap-3">
                                                                                <div class="flex-1 w-full">
                                                                                    <label class="block text-[9px] font-bold text-textGray mb-1">Unggah Jawaban (.pdf, .zip, gambar, dll):</label>
                                                                                    <input type="file" name="file" required
                                                                                        class="w-full bg-white border border-borderLight focus:border-accentPurple rounded-xl p-1 text-[10px] text-textDark focus:outline-none focus:ring-1 focus:ring-accentPurple/20 transition-all shadow-sm">
                                                                                </div>
                                                                                <button type="submit"
                                                                                    class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-[10px] py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-1 shrink-0 w-full sm:w-auto justify-center">
                                                                                    <i class="fa-solid fa-paper-plane"></i>
                                                                                    Kirim Tugas
                                                                                </button>
                                                                            </div>
                                                                        </form>
                                                                    @else
                                                                        <span class="inline-flex items-center gap-1 bg-rose-50 border border-rose-100 text-rose-700 text-[10px] font-bold px-2.5 py-1 rounded-xl">
                                                                            <i class="fa-solid fa-circle-xmark text-rose-500"></i>
                                                                            Tenggat Waktu Terlewati (Gagal Kumpul)
                                                                        </span>
                                                                    @endif
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                </div>

                                <!-- d. SECTION FORUM DISKUSI -->
                                <div class="bg-bgMain/10 border border-borderLight rounded-xl p-4">
                                    <div class="flex items-center gap-2 mb-4 pb-2 border-b border-borderLight">
                                        <i class="fa-solid fa-comments text-accentPurple text-xs"></i>
                                        <h4 class="text-xs font-bold text-textDark uppercase tracking-wider">Forum Diskusi Kelas</h4>
                                    </div>

                                    <!-- Chat Bubbles logs -->
                                    <div class="space-y-4 max-h-80 overflow-y-auto mb-4 p-2 bg-white rounded-xl border border-borderLight/60">
                                        @if($session->discussions->isEmpty())
                                            <p class="text-xs text-textMuted italic text-center py-8">Belum ada diskusi yang dimulai. Jadilah yang pertama berkomentar!</p>
                                        @else
                                            @foreach($session->discussions as $disc)
                                                @php
                                                    $isMe = $disc->user_id === auth()->user()->id_user;
                                                @endphp
                                                <div class="flex gap-2.5 {{ $isMe ? 'flex-row-reverse' : '' }} mb-3">
                                                    <!-- Avatar -->
                                                    <div class="w-8 h-8 rounded-full border border-accentPurple/10 bg-accentPurple/5 flex items-center justify-center text-accentPurple shrink-0 select-none text-[10px] font-extrabold uppercase">
                                                        {{ substr($disc->user->name ?? 'U', 0, 2) }}
                                                    </div>
                                                    
                                                    <div class="max-w-[75%]">
                                                        <!-- Header with Name, Date, and Reply button -->
                                                        <div class="flex items-center gap-2 mb-0.5 px-1 {{ $isMe ? 'flex-row-reverse' : '' }}">
                                                            <span class="text-[9px] font-extrabold text-textDark">{{ $disc->user->name ?? 'Mantan Siswa' }}</span>
                                                            <span class="text-[8px] text-textMuted">({{ $disc->created_at ? $disc->created_at->diffForHumans() : '-' }})</span>
                                                            <span class="text-textMuted select-none text-[8px]">•</span>
                                                            <button type="button" onclick="activateReply({{ $session->id_class_session }}, {{ $disc->id_discussion }}, '{{ addslashes($disc->user->name ?? 'Siswa') }}', '{{ addslashes(Str::limit($disc->comment, 40)) }}')"
                                                                class="text-[9px] font-bold text-accentPurple hover:text-accentPurpleHover flex items-center gap-0.5 transition-colors cursor-pointer select-none">
                                                                <i class="fa-solid fa-reply text-[8px]"></i> Balas
                                                            </button>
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

                                    <!-- Quick comment input with reply preview -->
                                    <form method="POST" action="{{ route('students.my-classroom.store-discussion', $session->id_class_session) }}">
                                        @csrf
                                        <input type="hidden" name="parent_id" id="parent-id-{{ $session->id_class_session }}" value="">

                                        <!-- Reply preview banner -->
                                        <div id="reply-preview-{{ $session->id_class_session }}" class="hidden flex items-center justify-between bg-indigo-50 border border-indigo-100 rounded-xl p-2.5 mb-2.5 text-[10px] select-none">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <div class="w-1 h-5 bg-accentPurple rounded-full shrink-0"></div>
                                                <div class="truncate">
                                                    <span class="text-accentPurple font-black">Membalas <span id="reply-user-{{ $session->id_class_session }}">Siswa</span>:</span>
                                                    <span class="text-textGray italic ml-1" id="reply-text-{{ $session->id_class_session }}">Isi chat...</span>
                                                </div>
                                            </div>
                                            <button type="button" onclick="cancelReply({{ $session->id_class_session }})"
                                                class="w-4 h-4 rounded-full bg-white border border-borderLight flex items-center justify-center text-textMuted hover:text-rose-500 hover:border-rose-100 transition-all shrink-0">
                                                <i class="fa-solid fa-xmark text-[9px]"></i>
                                            </button>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <input type="text" name="comment" required placeholder="Tulis komentar atau ajukan pertanyaan di sini..."
                                                class="flex-1 bg-white border border-borderLight focus:border-accentPurple focus:ring-accentPurple/15 rounded-xl py-2 px-4 text-xs text-textDark placeholder-textMuted focus:outline-none focus:ring-2 transition-all shadow-sm">
                                            <button type="submit"
                                                class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-1 shrink-0">
                                                <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                                Kirim
                                            </button>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>

                    </div>
                @endforeach
            @endif
        </div>

    </div>

    <!-- JavaScript to toggle Accordion & WhatsApp style replies dynamically -->
    <script>
        function toggleAccordion(sessionId) {
            const content = document.getElementById(`session-content-${sessionId}`);
            const arrow = document.getElementById(`session-arrow-${sessionId}`);

            if (content.style.maxHeight === 'none' || content.style.maxHeight === 'infinite' || content.classList.contains('max-h-infinite')) {
                // If it is open (like the first one initially), close it
                content.style.maxHeight = '0px';
                content.classList.remove('max-h-infinite', 'p-5', 'border-t');
                content.classList.add('max-h-0', 'overflow-hidden');
                arrow.classList.remove('rotate-180');
            } else {
                // Open it
                content.style.maxHeight = 'none';
                content.classList.remove('max-h-0', 'overflow-hidden');
                content.classList.add('max-h-infinite', 'p-5', 'border-t', 'border-borderLight');
                arrow.classList.add('rotate-180');
            }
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
