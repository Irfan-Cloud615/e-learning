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
                <h2 class="text-base sm:text-lg font-bold tracking-tight text-textDark">Daftar Tenaga Pengajar</h2>
                <p class="text-xs text-textGray">Kelola akun dan informasi profil guru SMA Ma'arif 1 Metro.</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Search bar -->
                <form method="GET" action="{{ route('admin.teachers') }}" class="relative flex items-center">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-textMuted pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" placeholder="Cari guru..." value="{{ request('search') }}"
                        class="bg-white border border-borderLight rounded-xl py-2 pl-9 pr-10 text-xs text-textDark placeholder-textMuted focus:outline-none focus:border-accentPurple/50 transition-all shadow-sm w-44 sm:w-56">
                    @if(request('search'))
                        <a href="{{ route('admin.teachers') }}"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-textMuted hover:text-rose-500 transition-colors"
                            title="Bersihkan pencarian">
                            <i class="fa-solid fa-circle-xmark text-xs"></i>
                        </a>
                    @endif
                </form>
                <!-- Add Teacher Button -->
                <button onclick="openTeacherModal()"
                    class="bg-accentPurple hover:bg-accentPurpleHover text-white text-xs font-bold py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-2">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    Tambah Guru
                </button>
            </div>
        </div>

        <!-- Table or Empty State -->
        @if($teachers->isEmpty())
            <!-- Gorgeous Empty State "Data Not Found" -->
            <div
                class="flex flex-col items-center justify-center py-16 px-4 text-center border-2 border-dashed border-borderLight rounded-xl bg-bgMain/10">
                <div
                    class="w-16 h-16 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple/50 text-2xl mb-4">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                @if(request('search'))
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Hasil Pencarian Tidak Ditemukan</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Tidak ada data guru yang cocok dengan kata kunci
                        "{{ request('search') }}". Silakan bersihkan pencarian Anda.</p>
                    <a href="{{ route('admin.teachers') }}"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Bersihkan Pencarian
                    </a>
                @else
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Data Guru Tidak Ditemukan</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Belum ada data tenaga pengajar yang terdaftar di sistem. Silakan
                        klik tombol di bawah untuk menambahkan guru pertama.</p>
                    <button onclick="openTeacherModal()"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Tambah Guru Pertama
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
                            <th class="py-3.5 px-3">Nama Lengkap</th>
                            <th class="py-3.5 px-3">Alamat Email</th>
                            <th class="py-3.5 px-3">Tanggal Bergabung</th>
                            <th class="py-3.5 px-3">Peran</th>
                            <th class="py-3.5 pr-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-borderLight text-textGray font-semibold">
                        @foreach($teachers as $teacher)
                            <tr class="hover:bg-bgMain/30 transition-colors">
                                <td class="py-4 pl-4 select-none">
                                    <input type="checkbox" class="rounded border-borderLight pointer-events-none">
                                </td>
                                <td class="py-4 px-3 text-textDark font-bold">{{ $loop->iteration }}</td>
                                <td class="py-4 px-3">
                                    <div class="flex items-center gap-3">
                                        @if($teacher->image)
                                            <img src="{{ asset($teacher->image) }}" alt="{{ $teacher->name }}" class="w-8 h-8 rounded-full object-cover border border-accentPurple/20">
                                        @else
                                            <div
                                                class="w-8 h-8 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple text-xs font-bold select-none uppercase">
                                                {{ substr($teacher->name, 0, 2) }}
                                            </div>
                                        @endif
                                        <span class="text-textDark font-extrabold">{{ $teacher->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-3 text-textMuted font-bold">{{ $teacher->email }}</td>
                                <td class="py-4 px-3 text-textMuted">
                                    {{ $teacher->created_at ? $teacher->created_at->format('d-m-Y') : '-' }}</td>
                                <td class="py-4 px-3">
                                    <span
                                        class="inline-flex items-center gap-1.5 text-[9px] font-extrabold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-100 uppercase tracking-wide">
                                        Guru
                                    </span>
                                </td>
                                <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                                    <button
                                        onclick="openEditTeacherModal({{ $teacher->id_user }}, '{{ addslashes($teacher->name) }}', '{{ addslashes($teacher->email) }}')"
                                        class="hover:text-amber-500 transition-colors" title="Edit Guru"><i
                                            class="fa-regular fa-pen-to-square text-sm"></i></button>
                                    <button onclick="openDeleteModal({{ $teacher->id_user }}, '{{ addslashes($teacher->name) }}')"
                                        class="hover:text-rose-500 transition-colors" title="Hapus Guru"><i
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
                    Menampilkan <span class="font-bold text-textDark">{{ $teachers->firstItem() ?? 0 }}</span> - <span
                        class="font-bold text-textDark">{{ $teachers->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-textDark">{{ $teachers->total() }}</span> tenaga pengajar terdaftar.
                </div>

                <div class="flex items-center gap-2.5">
                    <!-- Previous Button -->
                    @if ($teachers->onFirstPage())
                        <button
                            class="border border-borderLight rounded-xl py-2 px-3.5 font-bold text-textMuted bg-bgMain/30 cursor-not-allowed"
                            disabled>Sebelumnya</button>
                    @else
                        <a href="{{ $teachers->appends(request()->query())->previousPageUrl() }}"
                            class="border border-borderLight rounded-xl py-2 px-3.5 font-bold hover:bg-bgMain text-textGray hover:text-textDark transition-all shadow-sm">Sebelumnya</a>
                    @endif

                    <!-- Page numbers (Max 5 pages for premium aesthetics) -->
                    <div class="hidden sm:flex items-center gap-1.5">
                        @foreach ($teachers->getUrlRange(max(1, $teachers->currentPage() - 2), min($teachers->lastPage(), $teachers->currentPage() + 2)) as $page => $url)
                            @if ($page == $teachers->currentPage())
                                <span
                                    class="w-8 h-8 rounded-xl bg-accentPurple text-white flex items-center justify-center font-bold shadow-sm shadow-accentPurple/25">{{ $page }}</span>
                            @else
                                <a href="{{ $teachers->appends(request()->query())->url($page) }}"
                                    class="w-8 h-8 rounded-xl border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark flex items-center justify-center font-semibold transition-all">{{ $page }}</a>
                            @endif
                        @endforeach
                    </div>

                    <!-- Next Button -->
                    @if ($teachers->hasMorePages())
                        <a href="{{ $teachers->appends(request()->query())->nextPageUrl() }}"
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

    <!-- Add Teacher Modal -->
    <div id="add-teacher-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none select-none">
        <div
            class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">

            <!-- Modal Header -->
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-accentPurple/10 text-accentPurple flex items-center justify-center">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Tambah Tenaga Pengajar</h3>
                </div>
                <button type="button" onclick="closeTeacherModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="add-teacher-form" method="POST" action="{{ route('admin.teachers.store') }}">
                @csrf
                <div class="space-y-4 mb-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-textGray mb-1.5">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required placeholder="Contoh: Dra. Sri Wahyuni"
                            value="{{ old('name') }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('name') && !session('edit_teacher_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('name') && !session('edit_teacher_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-textGray mb-1.5">Alamat Email</label>
                        <input type="email" id="email" name="email" required placeholder="guru@maarif1metro.sch.id"
                            value="{{ old('email') }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('email') && !session('edit_teacher_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('email') && !session('edit_teacher_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-textGray mb-1.5">Kata Sandi Akses</label>
                        <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter"
                            class="w-full bg-bgMain/30 border @if($errors->has('password') && !session('edit_teacher_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('password') && !session('edit_teacher_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('password') }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                    <button type="button" onclick="closeTeacherModal()"
                        class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Simpan Guru
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Edit Teacher Modal -->
    <div id="edit-teacher-modal"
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
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Ubah Profil Guru</h3>
                </div>
                <button type="button" onclick="closeEditModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="edit-teacher-form" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="space-y-4 mb-6">
                    <!-- Name -->
                    <div>
                        <label for="edit-name" class="block text-xs font-bold text-textGray mb-1.5">Nama Lengkap</label>
                        <input type="text" id="edit-name" name="name" required placeholder="Contoh: Dra. Sri Wahyuni"
                            value="{{ session('edit_teacher_id') ? old('name') : '' }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('name') && session('edit_teacher_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('name') && session('edit_teacher_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="edit-email" class="block text-xs font-bold text-textGray mb-1.5">Alamat Email</label>
                        <input type="email" id="edit-email" name="email" required placeholder="guru@maarif1metro.sch.id"
                            value="{{ session('edit_teacher_id') ? old('email') : '' }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('email') && session('edit_teacher_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('email') && session('edit_teacher_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="edit-password" class="block text-xs font-bold text-textGray mb-1.5">Kata Sandi Baru
                            <span class="text-textMuted font-medium">(Opsional)</span></label>
                        <input type="password" id="edit-password" name="password"
                            placeholder="Kosongkan jika tidak ingin diubah"
                            class="w-full bg-bgMain/30 border @if($errors->has('password') && session('edit_teacher_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('password') && session('edit_teacher_id'))
                            <p class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('password') }}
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

    <!-- Delete Teacher Modal -->
    <div id="delete-teacher-modal"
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
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Hapus Akun Guru</h3>
                </div>
                <button type="button" onclick="closeDeleteModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <p class="text-xs text-textGray leading-relaxed mb-6">Apakah Anda yakin ingin menghapus data profil guru <span
                    id="delete-teacher-name"
                    class="font-extrabold text-textDark underline decoration-rose-500/30 decoration-2"></span>? Seluruh
                akses login guru ini akan segera dicabut secara permanen.</p>

            <form id="delete-teacher-form" method="POST" action="">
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
                        Hapus Guru
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Vanilla Javascript Controls -->
    <script>
        // Add Teacher Modal Controls
        function openTeacherModal() {
            const modal = document.getElementById('add-teacher-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
            setTimeout(() => {
                document.getElementById('name').focus();
            }, 150);
        }

        function closeTeacherModal() {
            const modal = document.getElementById('add-teacher-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Edit Teacher Modal Controls
        function openEditTeacherModal(id, name, email) {
            const modal = document.getElementById('edit-teacher-modal');
            const dialog = modal.querySelector('.transform');
            const form = document.getElementById('edit-teacher-form');
            const inputName = document.getElementById('edit-name');
            const inputEmail = document.getElementById('edit-email');
            const inputPassword = document.getElementById('edit-password');

            form.action = `/admin/teachers/${id}`;
            inputName.value = name;
            inputEmail.value = email;
            inputPassword.value = ''; // Reset password field

            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
            setTimeout(() => {
                inputName.focus();
            }, 150);
        }

        function closeEditModal() {
            const modal = document.getElementById('edit-teacher-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Delete Teacher Modal Controls
        function openDeleteModal(id, name) {
            const modal = document.getElementById('delete-teacher-modal');
            const dialog = modal.querySelector('.transform');
            const form = document.getElementById('delete-teacher-form');
            const nameSpan = document.getElementById('delete-teacher-name');

            form.action = `/admin/teachers/${id}`;
            nameSpan.textContent = name;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-teacher-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Auto open Add modal if name/email error belongs to Add form
        @if ($errors->any() && !session('edit_teacher_id'))
            document.addEventListener("DOMContentLoaded", function () {
                openTeacherModal();
            });
        @endif

        // Auto open Edit modal if name/email error belongs to Edit form
        @if ($errors->any() && session('edit_teacher_id'))
            document.addEventListener("DOMContentLoaded", function () {
                openEditTeacherModal({{ session('edit_teacher_id') }}, "{{ session('edit_teacher_name') }}", "{{ old('email') }}");
            });
        @endif
    </script>
@endsection