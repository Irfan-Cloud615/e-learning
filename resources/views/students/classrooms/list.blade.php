@extends('layouts.app')

@section('content')
    <div class="col-span-full bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm hover:shadow-md transition-all select-none">

        <!-- Success & Error Alert Panels -->
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3.5 rounded-xl text-xs font-bold mb-6 flex items-center gap-2.5 select-none transition-all shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3.5 rounded-xl text-xs font-bold mb-6 flex items-center gap-2.5 select-none transition-all shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-base sm:text-lg font-bold tracking-tight text-textDark">Katalog Kelas Belajar</h2>
                <p class="text-xs text-textGray">Temukan kelas belajar Anda, masukkan kode akses unik dari guru, dan bergabunglah ke sesi belajar.</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Search and Filter Form -->
                <form method="GET" action="{{ route('students.classrooms.list') }}" class="flex items-center gap-2">
                    <div class="relative flex items-center">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-textMuted pointer-events-none">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" name="search" placeholder="Cari kelas, mapel..." value="{{ request('search') }}"
                            onblur="this.form.submit()"
                            class="bg-white border border-borderLight rounded-xl py-2 pl-9 pr-3 text-xs text-textDark placeholder-textMuted focus:outline-none focus:border-accentPurple/50 transition-all shadow-sm w-44 sm:w-56">
                    </div>

                    <div class="relative">
                        <select name="academic_year"
                            class="appearance-none bg-white border border-borderLight rounded-xl py-2 pl-3 pr-8 text-xs text-textDark focus:outline-none focus:border-accentPurple/50 transition-all shadow-sm cursor-pointer w-28 sm:w-32"
                            onchange="this.form.submit()">
                            <option value="">Semua Tahun</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year }}" @selected(request('academic_year') == $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none text-[10px]">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </div>

                    <div class="relative">
                        <select name="semester"
                            class="appearance-none bg-white border border-borderLight rounded-xl py-2 pl-3 pr-8 text-xs text-textDark focus:outline-none focus:border-accentPurple/50 transition-all shadow-sm cursor-pointer w-24 sm:w-28"
                            onchange="this.form.submit()">
                            <option value="">Semua Sem.</option>
                            <option value="ganjil" @selected(request('semester') == 'ganjil')>Ganjil</option>
                            <option value="genap" @selected(request('semester') == 'genap')>Genap</option>
                        </select>
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none text-[10px]">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </div>

                    @if(request('search') || request('academic_year') || request('semester'))
                        <a href="{{ route('students.classrooms.list') }}"
                            class="flex items-center text-textMuted hover:text-rose-500 transition-colors ml-1"
                            title="Bersihkan filter">
                            <i class="fa-solid fa-circle-xmark text-sm"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Table or Empty State -->
        @if($classrooms->isEmpty())
            <div class="flex flex-col items-center justify-center py-16 px-4 text-center border-2 border-dashed border-borderLight rounded-xl bg-bgMain/10">
                <div class="w-16 h-16 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple/50 text-2xl mb-4">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                @if(request('search') || request('academic_year') || request('semester'))
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Hasil Pencarian Tidak Ditemukan</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Tidak ada kelas yang cocok dengan filter atau kata kunci "{{ request('search') }}".</p>
                    <a href="{{ route('students.classrooms.list') }}"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Bersihkan Pencarian
                    </a>
                @else
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Tidak Ada Kelas Tersedia</h3>
                    <p class="text-xs text-textGray max-w-sm">Saat ini belum ada ruang kelas belajar aktif yang terdaftar di sistem.</p>
                @endif
            </div>
        @else
            <!-- Table Container -->
            <div class="overflow-x-auto select-text">
                <table class="w-full border-collapse text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-borderLight text-[10px] font-bold uppercase tracking-wider text-textMuted select-none">
                            <th class="py-3.5 px-4">Nama Kelas Belajar</th>
                            <th class="py-3.5 px-3">Mata Pelajaran</th>
                            <th class="py-3.5 px-3">Tahun Ajaran</th>
                            <th class="py-3.5 px-3">Guru Pengampu</th>
                            <th class="py-3.5 px-3 text-center">Siswa Terdaftar</th>
                            <th class="py-3.5 pr-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-borderLight text-textGray font-semibold">
                        @foreach($classrooms as $classroom)
                            @php
                                $isEnrolled = in_array($classroom->id_classroom, $enrolledClassroomIds);
                            @endphp
                            <tr class="hover:bg-bgMain/30 transition-colors">
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple text-xs font-bold select-none uppercase">
                                            {{ substr($classroom->name, 0, 2) }}
                                        </div>
                                        <span class="text-textDark font-extrabold">{{ $classroom->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-3">
                                    <span class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-[10px] px-2.5 py-1 rounded-full font-bold select-none uppercase">
                                        {{ $classroom->subject->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-3">
                                    <div class="flex flex-col">
                                        <span class="text-textDark font-bold">{{ $classroom->academic_year }}</span>
                                        <span class="text-[10px] text-textMuted capitalize">{{ $classroom->semester }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-3 text-textDark">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-chalkboard-user text-accentPurple/60 text-xs"></i>
                                        <span>{{ $classroom->teacher->name ?? 'Guru Terhapus' }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-3 text-center text-textDark font-extrabold">
                                    {{ $classroom->students_count }} <span class="text-textGray font-normal text-[10px]">Siswa</span>
                                </td>
                                <td class="py-4 pr-4 text-right select-none">
                                    @if($isEnrolled)
                                        <span class="inline-flex items-center gap-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold px-3 py-1.5 rounded-xl">
                                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                            Sudah Bergabung
                                        </span>
                                    @else
                                        <button onclick="openEnrollModal({{ $classroom->id_classroom }}, '{{ addslashes($classroom->name) }}')"
                                            class="bg-accentPurple hover:bg-accentPurpleHover text-white text-xs font-bold py-1.5 px-3.5 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-1.5 ml-auto">
                                            <i class="fa-solid fa-right-to-bracket text-[10px]"></i>
                                            Gabung Kelas
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Premium Pagination Footer -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-borderLight pt-5 mt-5 text-xs text-textGray select-none">
                <div>
                    Menampilkan <span class="font-bold text-textDark">{{ $classrooms->firstItem() ?? 0 }}</span> - <span class="font-bold text-textDark">{{ $classrooms->lastItem() ?? 0 }}</span> dari <span class="font-bold text-textDark">{{ $classrooms->total() }}</span> data kelas
                </div>
                <div class="flex items-center gap-1.5">
                    @if($classrooms->onFirstPage())
                        <span class="px-3 py-2 bg-sidebarBg border border-borderLight text-textMuted rounded-xl font-bold cursor-not-allowed select-none transition-all">Sebelumnya</span>
                    @else
                        <a href="{{ $classrooms->previousPageUrl() }}" class="px-3 py-2 bg-white border border-borderLight hover:border-accentPurple text-textGray hover:text-accentPurple rounded-xl font-bold transition-all shadow-sm">Sebelumnya</a>
                    @endif

                    @if($classrooms->hasMorePages())
                        <a href="{{ $classrooms->nextPageUrl() }}" class="px-3 py-2 bg-white border border-borderLight hover:border-accentPurple text-textGray hover:text-accentPurple rounded-xl font-bold transition-all shadow-sm">Selanjutnya</a>
                    @else
                        <span class="px-3 py-2 bg-sidebarBg border border-borderLight text-textMuted rounded-xl font-bold cursor-not-allowed select-none transition-all">Selanjutnya</span>
                    @endif
                </div>
            </div>
        @endif

    </div>

    <!-- MODAL: ENTER ENROLLMENT CODE -->
    <div id="enroll-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none">
        <div class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-accentPurple/10 text-accentPurple flex items-center justify-center">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Gabung Kelas Belajar</h3>
                </div>
                <button type="button" onclick="closeEnrollModal()" class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('students.classrooms.enroll') }}">
                @csrf
                <input type="hidden" id="enroll_classroom_id" name="classroom_id">
                
                <div class="mb-5">
                    <label class="block text-xs font-bold text-textGray mb-1">Kelas Belajar</label>
                    <p id="enroll_classroom_name" class="text-sm font-extrabold text-textDark bg-bgMain py-2.5 px-4 rounded-xl border border-borderLight"></p>
                </div>

                <div class="mb-6">
                    <label for="enrollment_code" class="block text-xs font-bold text-textGray mb-1.5">Masukkan Kode Akses Kelas</label>
                    <input type="text" id="enrollment_code" name="enrollment_code" required placeholder="Contoh: K3L4S8" maxlength="50"
                        class="w-full bg-bgMain/30 border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm font-mono tracking-widest uppercase text-center text-lg font-black">
                    <p class="text-[10px] text-textMuted mt-1.5">Tanyakan kode akses unik kelas ini kepada guru pengampu Anda.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                    <button type="button" onclick="closeEnrollModal()"
                        class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Gabung Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script to manage the Modal smoothly -->
    <script>
        function openEnrollModal(classroomId, classroomName) {
            const modal = document.getElementById('enroll-modal');
            const dialog = modal.querySelector('.transform');
            document.getElementById('enroll_classroom_id').value = classroomId;
            document.getElementById('enroll_classroom_name').textContent = classroomName;
            
            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
            setTimeout(() => {
                document.getElementById('enrollment_code').focus();
            }, 150);
        }

        document.getElementById('enroll-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEnrollModal();
            }
        });

        function closeEnrollModal() {
            const modal = document.getElementById('enroll-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
            document.getElementById('enrollment_code').value = '';
        }
    </script>
@endsection