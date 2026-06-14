@extends('layouts.app')

@section('content')
<div class="col-span-full select-none">
    
    <!-- Welcome Header Banner -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 select-none pb-4 border-b border-borderLight">
        <div>
            <h1 class="text-xl sm:text-2xl font-black tracking-tight text-textDark">Halo, {{ auth()->user()->name }}!</h1>
            <p class="text-xs text-textGray mt-1 font-semibold">Selamat datang kembali di portal E-Learning. Tinjau materi, diskusikan tugas, dan ikuti sesi kelas aktif Anda.</p>
        </div>
        <div class="shrink-0 flex items-center gap-2 font-bold text-xs text-textMuted bg-cardBg py-2 px-3.5 rounded-xl border border-borderLight self-start md:self-auto shadow-sm select-text">
            <i class="fa-regular fa-calendar text-accentPurple text-xs"></i>
            {{ date('l, d F Y') }}
        </div>
    </div>

    <!-- Alert Messages (Success & Errors) -->
    @if (session('success'))
        <div class="bg-emerald-50/50 border border-emerald-150 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold mb-6 flex items-center gap-2.5 transition-all">
            <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-rose-50/50 border border-rose-150 text-rose-800 px-4 py-3 rounded-xl text-xs font-semibold mb-6 flex items-center gap-2.5 transition-all">
            <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- MAIN STUDENT DASHBOARD GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- LEFT PANEL: KELAS YANG ANDA IKUTI (Terakhir Di-enroll) -->
        <div class="lg:col-span-7 bg-white border border-borderLight rounded-xl p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between border-b border-borderLight pb-3 mb-4 select-none">
                <h3 class="text-xs font-black text-textDark uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-chalkboard text-accentPurple text-[13px]"></i>
                    Kelas yang Anda Ikuti (Terakhir Di-enroll)
                </h3>
                <span class="text-[10px] font-black text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-lg select-none">
                    {{ $enrolledClassrooms->count() }} Kelas Terdaftar
                </span>
            </div>

            @if($enrolledClassrooms->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 text-center select-none flex-grow">
                    <div class="w-12 h-12 rounded-xl bg-bgMain text-textMuted flex items-center justify-center text-base mb-4 border border-borderLight">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h4 class="text-xs font-bold text-textDark mb-1">Belum Terdaftar di Kelas Apapun</h4>
                    <p class="text-[10px] text-textGray max-w-[240px] mb-4">Silakan temukan kelas digital di daftar saran sebelah kanan atau gunakan menu cari kelas.</p>
                    <a href="{{ route('students.classrooms.list') }}" class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-[10px] py-2 px-4 rounded-lg transition-all shadow-sm">
                        Cari Kelas Digital
                    </a>
                </div>
            @else
                <div class="divide-y divide-borderLight/60 max-h-[500px] overflow-y-auto pr-1 flex-grow select-text">
                    @foreach($enrolledClassrooms as $room)
                        <div class="group py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-bgMain/20 rounded-xl px-2.5 -mx-2.5 transition-all">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-accentPurple/5 text-accentPurple flex items-center justify-center shrink-0 text-xs font-black uppercase group-hover:bg-accentPurple/10 transition-all select-none">
                                    {{ substr($room->name, 0, 2) }}
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('students.my-classroom.show', $room->id_classroom) }}" class="text-xs sm:text-sm font-extrabold text-textDark hover:text-accentPurple transition-colors block truncate">{{ $room->name }}</a>
                                    <p class="text-[10px] text-textMuted font-bold mt-0.5 truncate">{{ $room->subject->name }} &bull; Guru: {{ $room->teacher->name ?? 'Pengampu' }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0 border-t border-borderLight/30 pt-3 sm:border-0 sm:pt-0 select-none">
                                <div class="text-left">
                                    <span class="text-[9px] font-mono bg-white border border-borderLight text-textGray px-2 py-0.5 rounded-md block select-all group-hover:border-accentPurple/15 transition-all">
                                        {{ $room->enrollment_code }}
                                    </span>
                                    <span class="text-[8.5px] text-textMuted block mt-1 font-semibold text-right">
                                        Join: {{ date('d-m-Y', strtotime($room->enrolled_at)) }}
                                    </span>
                                </div>
                                <a href="{{ route('students.my-classroom.show', $room->id_classroom) }}" 
                                    class="bg-indigo-650 hover:bg-indigo-750 text-white font-extrabold text-[10px] py-1.5 px-3.5 rounded-lg transition-all shadow-sm">
                                    Masuk Kelas
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- RIGHT PANEL: SARAN KELAS TERBARU (Belum Diikuti) -->
        <div class="lg:col-span-5 bg-white border border-borderLight rounded-xl p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between border-b border-borderLight pb-3 mb-4 select-none">
                <h3 class="text-xs font-black text-textDark uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-shapes text-indigo-500 text-[13px]"></i>
                    Saran Kelas Terbaru (Belum Diikuti)
                </h3>
            </div>

            @if($latestClassrooms->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 text-center select-none flex-grow">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm mb-3 border border-emerald-100">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h4 class="text-xs font-bold text-textDark mb-1">Semua Kelas Diikuti</h4>
                    <p class="text-[10px] text-textMuted max-w-[200px]">Hebat! Anda telah bergabung dengan semua kelas digital yang tersedia di sistem.</p>
                </div>
            @else
                <div class="divide-y divide-borderLight/60 max-h-[500px] overflow-y-auto pr-1 flex-grow select-text">
                    @foreach($latestClassrooms as $room)
                        <div class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3 hover:bg-bgMain/20 rounded-xl px-2.5 -mx-2.5 transition-all">
                            <div class="min-w-0">
                                <h4 class="text-xs font-extrabold text-textDark truncate">{{ $room->name }}</h4>
                                <p class="text-[9.5px] text-textMuted font-bold mt-0.5 truncate">{{ $room->subject->name }} &bull; {{ $room->teacher->name ?? 'Guru' }}</p>
                            </div>
                            <button onclick="openEnrollModal({{ $room->id_classroom }}, '{{ addslashes($room->name) }}')" 
                                class="bg-accentPurple hover:bg-accentPurpleHover text-white font-extrabold text-[9px] py-1.5 px-3 rounded-lg transition-all shadow-sm shrink-0 select-none">
                                Gabung
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal: Quick Classroom Enrollment -->
<div id="quick-enroll-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none select-none">
    <div class="bg-white border border-borderLight rounded-xl w-full max-w-sm shadow-2xl p-6 transform scale-95 transition-all duration-300">
        <div class="flex items-center justify-between mb-4 pb-2.5 border-b border-borderLight">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-650 flex items-center justify-center border border-indigo-100">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </div>
                <h3 class="text-sm sm:text-base font-extrabold text-textDark">Gabung Kelas Digital</h3>
            </div>
            <button type="button" onclick="closeEnrollModal()" class="text-textMuted hover:text-textDark transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('students.classrooms.enroll') }}">
            @csrf
            <input type="hidden" id="enroll-classroom-id" name="classroom_id" value="">
            
            <div class="space-y-4 mb-5">
                <div>
                    <label class="block text-[10px] font-black text-textGray uppercase mb-1">Kelas yang Dituju</label>
                    <p id="enroll-classroom-name" class="text-xs font-black text-textDark bg-bgMain py-2 px-3.5 rounded-lg border border-borderLight select-text"></p>
                </div>
                <div>
                    <label for="enroll_code" class="block text-[10px] font-black text-textGray uppercase mb-1">Kode Akses Masuk Kelas</label>
                    <input type="text" id="enroll_code" name="enrollment_code" required placeholder="Contoh: BIO11IPA"
                        class="w-full bg-bgMain border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-lg py-2 px-3.5 text-xs text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all font-black uppercase">
                    <p class="text-[9px] text-textMuted mt-1 font-semibold">*Tanyakan kode akses masuk kelas ini kepada guru pengampu.</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-borderLight">
                <button type="button" onclick="closeEnrollModal()"
                    class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2 px-4 rounded-lg transition-all">
                    Batal
                </button>
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-750 text-white font-bold text-xs py-2 px-4 rounded-lg transition-all shadow-sm">
                    Konfirmasi Gabung
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEnrollModal(classroomId, classroomName) {
        const modal = document.getElementById('quick-enroll-modal');
        const dialog = modal.querySelector('.transform');
        const idInput = document.getElementById('enroll-classroom-id');
        const nameP = document.getElementById('enroll-classroom-name');
        const codeInput = document.getElementById('enroll_code');

        idInput.value = classroomId;
        nameP.textContent = classroomName;
        codeInput.value = '';

        modal.classList.remove('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-95');
        dialog.classList.add('scale-100');
        setTimeout(() => {
            codeInput.focus();
        }, 150);
    }

    function closeEnrollModal() {
        const modal = document.getElementById('quick-enroll-modal');
        const dialog = modal.querySelector('.transform');
        modal.classList.add('opacity-0', 'pointer-events-none');
        dialog.classList.remove('scale-100');
        dialog.classList.add('scale-95');
    }
</script>
@endsection