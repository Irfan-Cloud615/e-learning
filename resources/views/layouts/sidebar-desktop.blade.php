@php
    $activeClass = 'flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition-all bg-white text-accentPurple shadow-sm border border-borderLight';
    $inactiveClass = 'nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all text-textGray hover:text-textDark';
@endphp

<div class="space-y-6">
    <!-- GENERAL -->
    <div>
        <div class="flex items-center justify-between mb-2 px-3">
            <h4 class="text-[10px] font-bold text-textMuted tracking-wider uppercase">General</h4>
            <span class="text-textMuted text-[10px] cursor-pointer"><i class="fa-solid fa-ellipsis"></i></span>
        </div>
        @if (auth()->user()->role == 'administrator')
            <nav class="space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-chart-pie"></i></span>
                    Dashboard
                </a>
                <a href="{{ route('admin.subjects') }}"
                    class="{{ request()->routeIs('admin.subjects') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-book-open"></i></span>
                    Mata Pelajaran
                </a>
                <a href="{{ route('admin.teachers') }}"
                    class="{{ request()->routeIs('admin.teachers') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-chalkboard-user"></i></span>
                    Manajemen Guru
                </a>
                <a href="{{ route('admin.students') }}"
                    class="{{ request()->routeIs('admin.students') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-user-graduate"></i></span>
                    Manajemen Murid
                </a>
            </nav>
        @endif

        @if (auth()->user()->role == 'guru')
            <nav class="space-y-1">
                <a href="{{ route('teachers.dashboard') }}"
                    class="{{ request()->routeIs('teachers.dashboard') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-chart-pie"></i></span>
                    Dashboard
                </a>
            </nav>
            <nav class="space-y-1">
                <a href="{{ route('teachers.classroom') }}"
                    class="{{ request()->routeIs('teachers.classroom') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-school"></i></span>
                    Classroom
                </a>
            </nav>

        @endif

        @if (auth()->user()->role == 'siswa')
            <nav class="space-y-1">
                <a href="{{ route('students.dashboard') }}"
                    class="{{ request()->routeIs('students.dashboard') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-chart-pie"></i></span>
                    Dashboard
                </a>
            </nav>
            <nav class="space-y-1">
                <a href="{{ route('students.classrooms.list') }}"
                    class="{{ request()->routeIs('students.classrooms.list') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-school"></i></span>
                    Enroll Classroom
                </a>
            </nav>
            <nav class="space-y-1">
                <a href="{{ route('students.my-classroom') }}"
                    class="{{ request()->routeIs('students.my-classroom') ? $activeClass : $inactiveClass }}">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-graduation-cap"></i></span>
                    My Classroom
                </a>
            </nav>
        @endif
    </div>
</div>