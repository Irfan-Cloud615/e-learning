@extends('layouts.app')

@section('content')
    <div class="col-span-full bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm hover:shadow-md transition-all select-none">
        
        <!-- Alerts -->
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

        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold tracking-tight text-textDark">Kelas Belajar Saya</h2>
                <p class="text-xs text-textGray">Masuk ke ruang belajar Anda untuk mengunduh materi, mengumpulkan tugas, dan berdiskusi secara interaktif.</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('students.my-classroom') }}" class="flex items-center gap-2">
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

                    @if(request('academic_year') || request('semester'))
                        <a href="{{ route('students.my-classroom') }}"
                            class="flex items-center text-textMuted hover:text-rose-500 transition-colors ml-1"
                            title="Bersihkan filter">
                            <i class="fa-solid fa-circle-xmark text-sm"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Grid layout -->
        @if($enrollments->isEmpty())
            <div class="flex flex-col items-center justify-center py-16 px-4 text-center border-2 border-dashed border-borderLight rounded-xl bg-bgMain/10">
                <div class="w-16 h-16 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple/50 text-2xl mb-4">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                @if(request('academic_year') || request('semester'))
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Hasil Filter Tidak Ditemukan</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Tidak ada kelas Anda yang cocok dengan filter tahun ajaran atau semester yang dipilih.</p>
                    <a href="{{ route('students.my-classroom') }}"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-2">
                        Bersihkan Filter
                    </a>
                @else
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Belum Terdaftar di Kelas Mana Pun</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Anda belum bergabung ke dalam kelas belajar apa pun saat ini. Silakan kunjungi menu "Enroll Classroom" untuk mendaftarkan kode akses Anda.</p>
                    <a href="{{ route('students.classrooms.list') }}"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-2">
                        <i class="fa-solid fa-right-to-bracket text-[10px]"></i>
                        Cari Kelas untuk Bergabung
                    </a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($enrollments as $enrollment)
                    @php
                        $classroom = $enrollment->classroom;
                    @endphp
                    @if($classroom)
                        <div class="group bg-white border border-borderLight hover:border-accentPurple/30 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden">
                            <!-- Premium glow corner accent -->
                            <div class="absolute -top-12 -right-12 w-24 h-24 bg-accentPurple/5 rounded-full blur-xl group-hover:bg-accentPurple/10 transition-all duration-300"></div>

                            <div>
                                <!-- Header Badge -->
                                <div class="flex items-center justify-between mb-4">
                                    <span class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-[10px] px-2.5 py-1 rounded-full font-extrabold uppercase tracking-wider">
                                        {{ $classroom->subject->name ?? 'Mata Pelajaran' }}
                                    </span>
                                    <span class="text-[10px] text-textMuted font-medium">
                                        Bergabung: {{ $enrollment->created_at ? $enrollment->created_at->format('d M Y') : '-' }}
                                    </span>
                                </div>

                                <!-- Class Details -->
                                <h3 class="text-base font-extrabold text-textDark group-hover:text-accentPurple transition-colors mb-1 line-clamp-1">
                                    {{ $classroom->name }}
                                </h3>
                                <p class="text-[10px] text-textMuted font-bold mb-3 flex items-center gap-1.5">
                                    <i class="fa-regular fa-calendar-days"></i>
                                    T.A {{ $classroom->academic_year }} &bull; Smt. {{ ucfirst($classroom->semester) }}
                                </p>

                                <div class="flex items-center gap-2.5 text-xs text-textGray mb-5">
                                    <div class="w-7 h-7 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple shrink-0">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] text-textMuted leading-none">Guru Pengampu</p>
                                        <p class="font-bold text-textDark truncate leading-normal mt-0.5">{{ $classroom->teacher->name ?? 'Guru Terhapus' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="border-t border-borderLight pt-4 mt-2 flex items-center justify-between">
                                <span class="text-[10px] text-textMuted font-bold">
                                    <i class="fa-solid fa-user-graduate text-accentPurple/50 mr-1.5"></i>
                                    Aktif Belajar
                                </span>
                                <a href="{{ route('students.my-classroom.show', $classroom->id_classroom) }}"
                                    class="bg-accentPurple hover:bg-accentPurpleHover text-white text-xs font-bold py-2 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-1.5 group-hover:scale-[1.02]">
                                    Masuk Kelas
                                    <i class="fa-solid fa-arrow-right text-[10px] transition-transform group-hover:translate-x-0.5"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

    </div>
@endsection