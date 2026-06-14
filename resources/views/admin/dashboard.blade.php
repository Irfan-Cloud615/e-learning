@extends('layouts.app')

@section('content')
<div class="col-span-full select-none">
    
    <!-- Welcome Header Banner -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 select-none pb-4 border-b border-borderLight">
        <div>
            <h1 class="text-xl sm:text-2xl font-black tracking-tight text-textDark">Administrator Portal</h1>
            <p class="text-xs text-textGray mt-1 font-semibold">Kelola konfigurasi sistem e-learning, registrasi akademik, mata pelajaran, dan hak akses guru & siswa.</p>
        </div>
        <div class="shrink-0 flex items-center gap-2 font-bold text-xs text-textMuted bg-cardBg py-2 px-3.5 rounded-xl border border-borderLight self-start md:self-auto shadow-sm select-text">
            <i class="fa-solid fa-server text-accentPurple text-xs animate-pulse"></i>
            System Status: Active
        </div>
    </div>

    <!-- KPI STATS CARDS GRID -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 select-text">
        
        <!-- CARD 1: TOTAL MATA PELAJARAN -->
        <div class="relative bg-white border border-borderLight border-l-4 border-l-accentPurple rounded-xl p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between overflow-hidden">
            <div>
                <h4 class="text-[10px] font-black text-textMuted uppercase tracking-wider select-none">Mata Pelajaran</h4>
                <p class="text-2xl sm:text-3xl font-black text-textDark mt-1.5 leading-none">{{ $totalSubjects }}</p>
                <span class="text-[9px] text-textGray font-semibold select-none block mt-2">Kurikulum Aktif</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-accentPurple/5 text-accentPurple flex items-center justify-center text-lg select-none">
                <i class="fa-solid fa-book-open"></i>
            </div>
        </div>

        <!-- CARD 2: TOTAL SISWA -->
        <div class="relative bg-white border border-borderLight border-l-4 border-l-indigo-600 rounded-xl p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between overflow-hidden">
            <div>
                <h4 class="text-[10px] font-black text-textMuted uppercase tracking-wider select-none">Siswa Terdaftar</h4>
                <p class="text-2xl sm:text-3xl font-black text-textDark mt-1.5 leading-none">{{ $totalStudents }}</p>
                <span class="text-[9px] text-textGray font-semibold select-none block mt-2">Akun Siswa Aktif</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-650 flex items-center justify-center text-lg select-none">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
        </div>

        <!-- CARD 3: TOTAL GURU -->
        <div class="relative bg-white border border-borderLight border-l-4 border-l-emerald-500 rounded-xl p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between overflow-hidden">
            <div>
                <h4 class="text-[10px] font-black text-textMuted uppercase tracking-wider select-none">Guru Pengampu</h4>
                <p class="text-2xl sm:text-3xl font-black text-textDark mt-1.5 leading-none">{{ $totalTeachers }}</p>
                <span class="text-[9px] text-textGray font-semibold select-none block mt-2">Tenaga Pengajar Aktif</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg select-none">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
        </div>

    </div>

    <!-- QUICK ACTIONS HUB / PANEL -->
    <div class="bg-white border border-borderLight rounded-xl p-6 shadow-sm">
        <div class="border-b border-borderLight pb-3 mb-5 select-none">
            <h3 class="text-xs font-black text-textDark uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-wand-magic-sparkles text-accentPurple text-[13px]"></i>
                Aksi Cepat Administrator
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            
            <!-- Link Card 1: Siswa -->
            <div class="group border border-borderLight hover:border-indigo-600/30 bg-bgMain/10 hover:bg-white rounded-xl p-5 transition-all flex flex-col justify-between">
                <div>
                    <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-650 flex items-center justify-center text-sm font-black mb-3.5 select-none">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-extrabold text-textDark group-hover:text-indigo-600 transition-colors">Manajemen Siswa</h4>
                    <p class="text-[10px] text-textGray font-medium mt-1 mb-4 leading-relaxed">Tambah data siswa baru, ganti informasi login, perbarui data kelas, atau hapus akun siswa.</p>
                </div>
                <a href="{{ route('admin.students') }}" class="inline-flex items-center gap-1.5 text-indigo-650 hover:text-indigo-800 font-extrabold text-[10px] uppercase select-none mt-auto">
                    Kelola Siswa
                    <i class="fa-solid fa-arrow-right text-[9px] group-hover:translate-x-0.5 transition-transform"></i>
                </a>
            </div>

            <!-- Link Card 2: Guru -->
            <div class="group border border-borderLight hover:border-emerald-500/30 bg-bgMain/10 hover:bg-white rounded-xl p-5 transition-all flex flex-col justify-between">
                <div>
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-black mb-3.5 select-none">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-extrabold text-textDark group-hover:text-emerald-600 transition-colors">Manajemen Guru</h4>
                    <p class="text-[10px] text-textGray font-medium mt-1 mb-4 leading-relaxed">Kelola data tenaga pengajar (guru), delegasikan akun pengampu, serta atur autentikasi login guru.</p>
                </div>
                <a href="{{ route('admin.teachers') }}" class="inline-flex items-center gap-1.5 text-emerald-600 hover:text-emerald-800 font-extrabold text-[10px] uppercase select-none mt-auto">
                    Kelola Guru
                    <i class="fa-solid fa-arrow-right text-[9px] group-hover:translate-x-0.5 transition-transform"></i>
                </a>
            </div>

            <!-- Link Card 3: Mata Pelajaran -->
            <div class="group border border-borderLight hover:border-accentPurple/30 bg-bgMain/10 hover:bg-white rounded-xl p-5 transition-all flex flex-col justify-between col-span-1 sm:col-span-2 lg:col-span-1">
                <div>
                    <div class="w-9 h-9 rounded-lg bg-accentPurple/5 text-accentPurple flex items-center justify-center text-sm font-black mb-3.5 select-none">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-extrabold text-textDark group-hover:text-accentPurple transition-colors">Manajemen Mapel</h4>
                    <p class="text-[10px] text-textGray font-medium mt-1 mb-4 leading-relaxed">Susun dan daftarkan kurikulum mata pelajaran (Mapel) yang diajarkan pada SMA Ma'arif 1 Metro.</p>
                </div>
                <a href="{{ route('admin.subjects') }}" class="inline-flex items-center gap-1.5 text-accentPurple hover:text-accentPurpleHover font-extrabold text-[10px] uppercase select-none mt-auto">
                    Kelola Mapel
                    <i class="fa-solid fa-arrow-right text-[9px] group-hover:translate-x-0.5 transition-transform"></i>
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
