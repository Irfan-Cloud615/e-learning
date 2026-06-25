@extends('layouts.app')

@section('content')
    <div
        class="col-span-full bg-cardBg border border-borderLight rounded-2xl p-6 shadow-sm hover:shadow-md transition-all select-none">

        <!-- Success Flash Alert -->
        @if (session('success'))
            <div
                class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3.5 rounded-xl text-xs font-bold mb-6 flex items-center gap-2.5 select-none transition-all shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Header Section with Title and Search/Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-base sm:text-lg font-bold tracking-tight text-textDark">Manajemen classroom</h2>
                <p class="text-xs text-textGray">Kelola daftar classroom belajar aktif dan kode akses masuk siswa SMA
                    Ma'arif 1
                    Metro.</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Search & Filters -->
                <form method="GET" action="{{ route('teachers.classroom') }}" class="flex flex-wrap items-center gap-2">
                    <div class="relative flex items-center">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-textMuted pointer-events-none">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" name="search" placeholder="Cari kelas..." value="{{ request('search') }}"
                            onblur="this.form.submit()"
                            class="bg-white border border-borderLight rounded-xl py-2 pl-9 pr-3 text-xs text-textDark placeholder-textMuted focus:outline-none focus:border-accentPurple/50 transition-all shadow-sm w-36 sm:w-44">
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
                        <span
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none text-[10px]">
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
                        <span
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none text-[10px]">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </div>

                    @if(request('search') || request('academic_year') || request('semester'))
                        <a href="{{ route('teachers.classroom') }}"
                            class="flex items-center text-textMuted hover:text-rose-500 transition-colors ml-1"
                            title="Bersihkan filter">
                            <i class="fa-solid fa-circle-xmark text-sm"></i>
                        </a>
                    @endif
                </form>
                <!-- Add Classroom Button -->
                <button onclick="openClassroomModal()"
                    class="bg-accentPurple hover:bg-accentPurpleHover text-white text-xs font-bold py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-2">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    Tambah Kelas
                </button>
            </div>
        </div>

        <!-- Table or Empty State -->
        @if($classrooms->isEmpty())
            <!-- Gorgeous Empty State "Data Not Found" -->
            <div
                class="flex flex-col items-center justify-center py-16 px-4 text-center border-2 border-dashed border-borderLight rounded-xl bg-bgMain/10">
                <div
                    class="w-16 h-16 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple/50 text-2xl mb-4">
                    <i class="fa-solid fa-door-open"></i>
                </div>
                @if(request('search') || request('academic_year') || request('semester'))
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Hasil Pencarian Tidak Ditemukan</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Tidak ada kelas Anda yang cocok dengan filter yang dipilih.
                        Silakan bersihkan pencarian/filter Anda.</p>
                    <a href="{{ route('teachers.classroom') }}"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Bersihkan Pencarian
                    </a>
                @else
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Kelas Belum Terdaftar</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Anda belum mengampu kelas apa pun saat ini. Silakan klik tombol
                        di bawah untuk membuat kelas belajar pertama Anda.</p>
                    <button onclick="openClassroomModal()"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Tambah Kelas Pertama
                    </button>
                @endif
            </div>
        @else
            <!-- Table Container with Horizontal Scroll Support -->
            <div class="overflow-x-auto select-text">
                <table class="w-full border-collapse text-left text-xs sm:text-sm">
                    <thead>
                        <tr
                            class="border-b border-borderLight text-[10px] font-bold uppercase tracking-wider text-textMuted select-none">
                            <th class="py-3.5 pl-4 w-6">
                                <input type="checkbox"
                                    class="rounded border-borderLight text-accentPurple focus:ring-accentPurple pointer-events-none">
                            </th>
                            <th class="py-3.5 px-3 w-16">ID</th>
                            <th class="py-3.5 px-3">Nama Kelas Belajar</th>
                            <th class="py-3.5 px-3">Mata Pelajaran</th>
                            <th class="py-3.5 px-3">Tahun Ajaran</th>
                            <th class="py-3.5 px-3">Kode Akses Masuk</th>
                            <th class="py-3.5 px-3">Tanggal Dibuat</th>
                            <th class="py-3.5 pr-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-borderLight text-textGray font-semibold">
                        @foreach($classrooms as $classroom)
                            <tr class="hover:bg-bgMain/30 transition-colors">
                                <td class="py-4 pl-4 select-none">
                                    <input type="checkbox" class="rounded border-borderLight pointer-events-none">
                                </td>
                                <td class="py-4 px-3 text-textDark font-bold">{{ $loop->iteration }}</td>
                                <td class="py-4 px-3">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple text-xs font-bold select-none uppercase">
                                            {{ substr($classroom->name, 0, 2) }}
                                        </div>
                                        <span class="text-textDark font-extrabold">{{ $classroom->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-3">
                                    <span
                                        class="bg-indigo-50 border border-indigo-100 text-indigo-700 text-[10px] px-2.5 py-1 rounded-full font-bold select-none">
                                        {{ $classroom->subject->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-3">
                                    <div class="flex flex-col">
                                        <span class="text-textDark font-bold">{{ $classroom->academic_year }}</span>
                                        <span class="text-[10px] text-textMuted capitalize">{{ $classroom->semester }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-3">
                                    <span
                                        class="font-mono bg-amber-50 border border-amber-200 text-amber-700 text-xs px-2.5 py-1 rounded-lg font-bold select-all tracking-wider"
                                        title="Klik ganda untuk menyalin kode">
                                        {{ $classroom->enrollment_code }}
                                    </span>
                                </td>
                                <td class="py-4 px-3 text-textMuted">
                                    {{ $classroom->created_at ? $classroom->created_at->format('d-m-Y') : '-' }}
                                </td>
                                <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                                    <a href="{{ route('teachers.classroom.show', $classroom->id_classroom) }}"
                                        class="hover:text-blue-500 transition-colors inline-block" title="Lihat Detail Kelas"><i
                                            class="fa-regular fa-eye text-sm"></i></a>
                                    <button
                                        onclick="openEditClassroomModal({{ $classroom->id_classroom }}, '{{ addslashes($classroom->name) }}', {{ $classroom->subject_id }}, '{{ $classroom->enrollment_code }}', '{{ $classroom->academic_year }}', '{{ $classroom->semester }}')"
                                        class="hover:text-amber-500 transition-colors" title="Edit classroom"><i
                                            class="fa-regular fa-pen-to-square text-sm"></i></button>
                                    <button
                                        onclick="openDeleteModal({{ $classroom->id_classroom }}, '{{ addslashes($classroom->name) }}')"
                                        class="hover:text-rose-500 transition-colors" title="Hapus classroom"><i
                                            class="fa-regular fa-trash-can text-sm"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Premium Pagination Footer -->
            <div
                class="flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-borderLight pt-5 mt-5 text-xs text-textGray select-none">
                <div>
                    Menampilkan <span class="font-bold text-textDark">{{ $classrooms->firstItem() ?? 0 }}</span> - <span
                        class="font-bold text-textDark">{{ $classrooms->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-textDark">{{ $classrooms->total() }}</span> kelas yang Anda ampu.
                </div>

                <div class="flex items-center gap-2.5">
                    <!-- Previous Button -->
                    @if ($classrooms->onFirstPage())
                        <button
                            class="border border-borderLight rounded-xl py-2 px-3.5 font-bold text-textMuted bg-bgMain/30 cursor-not-allowed"
                            disabled>Sebelumnya</button>
                    @else
                        <a href="{{ $classrooms->appends(request()->query())->previousPageUrl() }}"
                            class="border border-borderLight rounded-xl py-2 px-3.5 font-bold hover:bg-bgMain text-textGray hover:text-textDark transition-all shadow-sm">Sebelumnya</a>
                    @endif

                    <!-- Page numbers -->
                    <div class="hidden sm:flex items-center gap-1.5">
                        @foreach ($classrooms->getUrlRange(max(1, $classrooms->currentPage() - 2), min($classrooms->lastPage(), $classrooms->currentPage() + 2)) as $page => $url)
                            @if ($page == $classrooms->currentPage())
                                <span
                                    class="w-8 h-8 rounded-xl bg-accentPurple text-white flex items-center justify-center font-bold shadow-sm shadow-accentPurple/25">{{ $page }}</span>
                            @else
                                <a href="{{ $classrooms->appends(request()->query())->url($page) }}"
                                    class="w-8 h-8 rounded-xl border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark flex items-center justify-center font-semibold transition-all">{{ $page }}</a>
                            @endif
                        @endforeach
                    </div>

                    <!-- Next Button -->
                    @if ($classrooms->hasMorePages())
                        <a href="{{ $classrooms->appends(request()->query())->nextPageUrl() }}"
                            class="border border-borderLight rounded-xl py-2 px-3.5 font-bold hover:bg-bgMain text-textGray hover:text-textDark transition-all shadow-sm">Selanjutnya</a>
                    @else
                        <button
                            class="border border-borderLight rounded-xl py-2 px-3.5 font-bold text-textMuted bg-bgMain/30 cursor-not-allowed"
                            disabled>Selanjutnya</button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Add Classroom Modal -->
    <div id="add-classroom-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none select-none">
        <div
            class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">

            <!-- Modal Header -->
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-accentPurple/10 text-accentPurple flex items-center justify-center">
                        <i class="fa-solid fa-door-open"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Tambah Kelas Baru</h3>
                </div>
                <button type="button" onclick="closeClassroomModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="add-classroom-form" method="POST" action="{{ route('teachers.classroom.store') }}">
                @csrf
                <div class="space-y-4 mb-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-textGray mb-1.5">Nama Rombel / Kelas</label>
                        <input type="text" id="name" name="name" required
                            placeholder="Contoh: XI IPA 1 - Matematika Peminatan" value="{{ old('name') }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('name') && !session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('name') && !session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>

                    <!-- Academic Year -->
                    <div>
                        <label for="academic_year" class="block text-xs font-bold text-textGray mb-1.5">Tahun Ajaran</label>
                        <input type="text" id="academic_year" name="academic_year" required placeholder="Contoh: 2026/2027"
                            value="{{ old('academic_year') }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('academic_year') && !session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('academic_year') && !session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                                {{ $errors->first('academic_year') }}
                            </p>
                        @endif
                    </div>

                    <!-- Semester Select Dropdown -->
                    <div>
                        <label for="semester" class="block text-xs font-bold text-textGray mb-1.5">Semester</label>
                        <div class="relative">
                            <select id="semester" name="semester" required
                                class="w-full appearance-none bg-bgMain/30 border @if($errors->has('semester') && !session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 pl-4 pr-10 text-sm text-textDark focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm cursor-pointer">
                                <option value="" disabled selected>Pilih semester...</option>
                                <option value="ganjil" @selected(old('semester') == 'ganjil')>Ganjil</option>
                                <option value="genap" @selected(old('semester') == 'genap')>Genap</option>
                            </select>
                            <span
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none text-[10px]">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </div>
                        @if($errors->has('semester') && !session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('semester') }}
                            </p>
                        @endif
                    </div>

                    <!-- Subject Select Dropdown -->
                    <div>
                        <label for="subject_id" class="block text-xs font-bold text-textGray mb-1.5">Mata Pelajaran</label>
                        <div class="relative">
                            <select id="subject_id" name="subject_id" required
                                class="w-full appearance-none bg-bgMain/30 border @if($errors->has('subject_id') && !session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 pl-4 pr-10 text-sm text-textDark focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm cursor-pointer">
                                <option value="" disabled selected>Pilih mata pelajaran...</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id_subject }}"
                                        @selected(old('subject_id') == $subject->id_subject)>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            <span
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none text-[10px]">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </div>
                        @if($errors->has('subject_id') && !session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('subject_id') }}
                            </p>
                        @endif
                    </div>

                    <!-- Enrollment Code -->
                    <div>
                        <label for="enrollment_code" class="block text-xs font-bold text-textGray mb-1.5">Kode Akses Masuk
                            Kelas</label>
                        <div class="flex gap-2">
                            <input type="text" id="enrollment_code" name="enrollment_code" required
                                placeholder="Contoh: KLS12IPA" value="{{ old('enrollment_code') }}"
                                class="flex-1 bg-bgMain/30 border @if($errors->has('enrollment_code') && !session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm uppercase tracking-wider font-semibold">
                            <button type="button" onclick="generateRandomCode('enrollment_code')"
                                class="bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 text-xs font-bold px-3.5 rounded-xl transition-all shadow-sm flex items-center gap-1"
                                title="Buat kode unik acak">
                                <i class="fa-solid fa-arrows-rotate"></i>
                                Acak
                            </button>
                        </div>
                        <p class="text-[10px] text-textMuted mt-1">Kode unik ini digunakan oleh siswa untuk bergabung ke
                            kelas Anda.</p>
                        @if($errors->has('enrollment_code') && !session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                                {{ $errors->first('enrollment_code') }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                    <button type="button" onclick="closeClassroomModal()"
                        class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Buat Kelas
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Edit Classroom Modal -->
    <div id="edit-classroom-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none select-none">
        <div
            class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">

            <!-- Modal Header -->
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
                <div class="flex items-center gap-2.5">
                    <div
                        class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Ubah Informasi Kelas</h3>
                </div>
                <button type="button" onclick="closeEditModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="edit-classroom-form" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="space-y-4 mb-6">
                    <!-- Name -->
                    <div>
                        <label for="edit-name" class="block text-xs font-bold text-textGray mb-1.5">Nama Rombel /
                            Kelas</label>
                        <input type="text" id="edit-name" name="name" required
                            placeholder="Contoh: XI IPA 1 - Matematika Peminatan"
                            value="{{ session('edit_classroom_id') ? old('name') : '' }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('name') && session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('name') && session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>

                    <!-- Academic Year -->
                    <div>
                        <label for="edit-academic_year" class="block text-xs font-bold text-textGray mb-1.5">Tahun
                            Ajaran</label>
                        <input type="text" id="edit-academic_year" name="academic_year" required
                            placeholder="Contoh: 2026/2027"
                            value="{{ session('edit_classroom_id') ? old('academic_year') : '' }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('academic_year') && session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('academic_year') && session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                                {{ $errors->first('academic_year') }}
                            </p>
                        @endif
                    </div>

                    <!-- Semester Select Dropdown -->
                    <div>
                        <label for="edit-semester" class="block text-xs font-bold text-textGray mb-1.5">Semester</label>
                        <div class="relative">
                            <select id="edit-semester" name="semester" required
                                class="w-full appearance-none bg-bgMain/30 border @if($errors->has('semester') && session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 pl-4 pr-10 text-sm text-textDark focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm cursor-pointer">
                                <option value="" disabled>Pilih semester...</option>
                                <option value="ganjil" @selected((session('edit_classroom_id') ? old('semester') : '') == 'ganjil')>Ganjil</option>
                                <option value="genap" @selected((session('edit_classroom_id') ? old('semester') : '') == 'genap')>Genap</option>
                            </select>
                            <span
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none text-[10px]">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </div>
                        @if($errors->has('semester') && session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('semester') }}
                            </p>
                        @endif
                    </div>

                    <!-- Subject Select Dropdown -->
                    <div>
                        <label for="edit-subject_id" class="block text-xs font-bold text-textGray mb-1.5">Mata
                            Pelajaran</label>
                        <div class="relative">
                            <select id="edit-subject_id" name="subject_id" required
                                class="w-full appearance-none bg-bgMain/30 border @if($errors->has('subject_id') && session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 pl-4 pr-10 text-sm text-textDark focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm cursor-pointer">
                                <option value="" disabled>Pilih mata pelajaran...</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id_subject }}" @selected((session('edit_classroom_id') ? old('subject_id') : '') == $subject->id_subject)>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            <span
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-textMuted pointer-events-none text-[10px]">
                                <i class="fa-solid fa-chevron-down"></i>
                            </span>
                        </div>
                        @if($errors->has('subject_id') && session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('subject_id') }}
                            </p>
                        @endif
                    </div>

                    <!-- Enrollment Code -->
                    <div>
                        <label for="edit-enrollment_code" class="block text-xs font-bold text-textGray mb-1.5">Kode Akses
                            Masuk Kelas</label>
                        <div class="flex gap-2">
                            <input type="text" id="edit-enrollment_code" name="enrollment_code" required
                                placeholder="Contoh: KLS12IPA"
                                value="{{ session('edit_classroom_id') ? old('enrollment_code') : '' }}"
                                class="flex-1 bg-bgMain/30 border @if($errors->has('enrollment_code') && session('edit_classroom_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm uppercase tracking-wider font-semibold">
                            <button type="button" onclick="generateRandomCode('edit-enrollment_code')"
                                class="bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 text-xs font-bold px-3.5 rounded-xl transition-all shadow-sm flex items-center gap-1"
                                title="Buat kode unik acak">
                                <i class="fa-solid fa-arrows-rotate"></i>
                                Acak
                            </button>
                        </div>
                        <p class="text-[10px] text-textMuted mt-1">Kode unik ini digunakan oleh siswa untuk bergabung ke
                            kelas Anda.</p>
                        @if($errors->has('enrollment_code') && session('edit_classroom_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                                {{ $errors->first('enrollment_code') }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                    <button type="button" onclick="closeEditModal()"
                        class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Delete Classroom Modal -->
    <div id="delete-classroom-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none select-none">
        <div
            class="bg-white border border-borderLight rounded-2xl w-full max-w-sm shadow-2xl p-6 transform scale-95 transition-all duration-300">

            <!-- Modal Header -->
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-borderLight">
                <div class="flex items-center gap-2.5 text-rose-600">
                    <div
                        class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-100 flex items-center justify-center text-sm">
                        <i class="fa-regular fa-trash-can"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Hapus Kelas Belajar</h3>
                </div>
                <button type="button" onclick="closeDeleteModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <p class="text-xs text-textGray leading-relaxed mb-6">Apakah Anda yakin ingin menghapus kelas <span
                    id="delete-classroom-name"
                    class="font-extrabold text-textDark underline decoration-rose-500/30 decoration-2"></span>? Siswa tidak
                akan dapat mengakses materi atau tugas di kelas ini lagi.</p>

            <form id="delete-classroom-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                    <button type="button" onclick="closeDeleteModal()"
                        class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Hapus Kelas
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Vanilla Javascript Controls -->
    <script>
        // Generates a random alphanumeric code of a given length
        function generateRandomCode(inputId) {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let code = '';
            for (let i = 0; i < 7; i++) {
                code += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById(inputId).value = code;
        }

        // Add Classroom Modal Controls
        function openClassroomModal() {
            const modal = document.getElementById('add-classroom-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
            // Pre-fill a random code for premium UX
            generateRandomCode('enrollment_code');
            setTimeout(() => {
                document.getElementById('name').focus();
            }, 150);
        }

        function closeClassroomModal() {
            const modal = document.getElementById('add-classroom-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Edit Classroom Modal Controls
        function openEditClassroomModal(id, name, subjectId, enrollmentCode, academicYear, semester) {
            const modal = document.getElementById('edit-classroom-modal');
            const dialog = modal.querySelector('.transform');
            const form = document.getElementById('edit-classroom-form');
            const inputName = document.getElementById('edit-name');
            const selectSubject = document.getElementById('edit-subject_id');
            const inputCode = document.getElementById('edit-enrollment_code');
            const inputAcademicYear = document.getElementById('edit-academic_year');
            const selectSemester = document.getElementById('edit-semester');

            form.action = `/teachers/classroom/${id}`;
            inputName.value = name;
            selectSubject.value = subjectId;
            inputCode.value = enrollmentCode;
            inputAcademicYear.value = academicYear;
            selectSemester.value = semester;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
            setTimeout(() => {
                inputName.focus();
            }, 150);
        }

        function closeEditModal() {
            const modal = document.getElementById('edit-classroom-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Delete Classroom Modal Controls
        function openDeleteModal(id, name) {
            const modal = document.getElementById('delete-classroom-modal');
            const dialog = modal.querySelector('.transform');
            const form = document.getElementById('delete-classroom-form');
            const nameSpan = document.getElementById('delete-classroom-name');

            form.action = `/teachers/classroom/${id}`;
            nameSpan.textContent = name;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-classroom-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Auto open Add modal if error belongs to Add form
        @if ($errors->any() && !session('edit_classroom_id'))
            document.addEventListener("DOMContentLoaded", function () {
                openClassroomModal();
            });
        @endif

        // Auto open Edit modal if error belongs to Edit form
        @if ($errors->any() && session('edit_classroom_id'))
            document.addEventListener("DOMContentLoaded", function () {
                openEditClassroomModal({{ session('edit_classroom_id') }}, "{{ session('edit_classroom_name') }}", "{{ old('subject_id') }}", "{{ old('enrollment_code') }}", "{{ old('academic_year') }}", "{{ old('semester') }}");
            });
        @endif
    </script>
@endsection