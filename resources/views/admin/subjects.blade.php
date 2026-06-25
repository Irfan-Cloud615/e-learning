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
                <h2 class="text-base sm:text-lg font-bold tracking-tight text-textDark">Daftar Mata Pelajaran</h2>
                <p class="text-xs text-textGray">Kelola kurikulum dan daftar mata pelajaran SMA Ma'arif 1 Metro.</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Search bar -->
                <form method="GET" action="{{ route('admin.subjects') }}" class="relative flex items-center">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-textMuted pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" placeholder="Cari mapel..." value="{{ request('search') }}"
                        class="bg-white border border-borderLight rounded-xl py-2 pl-9 pr-10 text-xs text-textDark placeholder-textMuted focus:outline-none focus:border-accentPurple/50 transition-all shadow-sm w-44 sm:w-56">
                    @if(request('search'))
                        <a href="{{ route('admin.subjects') }}"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-textMuted hover:text-rose-500 transition-colors"
                            title="Bersihkan pencarian">
                            <i class="fa-solid fa-circle-xmark text-xs"></i>
                        </a>
                    @endif
                </form>
                <!-- Add Subject Button -->
                <button onclick="openSubjectModal()"
                    class="bg-accentPurple hover:bg-accentPurpleHover text-white text-xs font-bold py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow flex items-center gap-2">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    Tambah Mapel
                </button>
            </div>
        </div>

        <!-- Table or Empty State -->
        @if($subjects->isEmpty())
            <!-- Gorgeous Empty State "Data Not Found" -->
            <div
                class="flex flex-col items-center justify-center py-16 px-4 text-center border-2 border-dashed border-borderLight rounded-xl bg-bgMain/10">
                <div
                    class="w-16 h-16 rounded-full bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple/50 text-2xl mb-4">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                @if(request('search'))
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Hasil Pencarian Tidak Ditemukan</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Tidak ada mata pelajaran yang cocok dengan kata kunci
                        "{{ request('search') }}". Silakan bersihkan pencarian Anda.</p>
                    <a href="{{ route('admin.subjects') }}"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Bersihkan Pencarian
                    </a>
                @else
                    <h3 class="text-sm sm:text-base font-bold text-textDark mb-1">Mata Pelajaran Tidak Ditemukan</h3>
                    <p class="text-xs text-textGray max-w-sm mb-5">Belum ada data mata pelajaran yang tersimpan di sistem. Silakan
                        klik tombol di bawah untuk menambahkan mata pelajaran pertama.</p>
                    <button onclick="openSubjectModal()"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Tambah Mata Pelajaran Pertama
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
                            <th class="py-3.5 px-3">Nama Mata Pelajaran</th>
                            <th class="py-3.5 px-3">Tanggal Dibuat</th>

                            <th class="py-3.5 pr-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-borderLight text-textGray font-semibold">
                        @foreach($subjects as $subject)
                            <tr class="hover:bg-bgMain/30 transition-colors">
                                <td class="py-4 pl-4 select-none">
                                    <input type="checkbox" class="rounded border-borderLight pointer-events-none">
                                </td>
                                <td class="py-4 px-3 text-textDark font-bold">{{$loop->iteration }}</td>
                                <td class="py-4 px-3">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-lg bg-accentPurple/5 border border-accentPurple/10 flex items-center justify-center text-accentPurple text-xs font-bold select-none">
                                            {{ strtoupper(substr($subject->name, 0, 2)) }}
                                        </div>
                                        <span class="text-textDark font-extrabold">{{ $subject->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-3 text-textMuted">
                                    {{ $subject->created_at ? $subject->created_at->format('d-m-Y') : '-' }}
                                </td>

                                <td class="py-4 pr-4 text-right text-textMuted hover:text-textDark space-x-3 select-none">
                                    <button
                                        onclick="openEditSubjectModal({{ $subject->id_subject }}, '{{ addslashes($subject->name) }}')"
                                        class="hover:text-amber-500 transition-colors" title="Edit Mapel"><i
                                            class="fa-regular fa-pen-to-square text-sm"></i></button>
                                    <button
                                        onclick="openDeleteModal({{ $subject->id_subject }}, '{{ addslashes($subject->name) }}')"
                                        class="hover:text-rose-500 transition-colors" title="Hapus Mapel"><i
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
                    Menampilkan <span class="font-bold text-textDark">{{ $subjects->firstItem() ?? 0 }}</span> - <span
                        class="font-bold text-textDark">{{ $subjects->lastItem() ?? 0 }}</span> dari <span
                        class="font-bold text-textDark">{{ $subjects->total() }}</span> data mata pelajaran.
                </div>

                <div class="flex items-center gap-2.5">
                    <!-- Previous Button -->
                    @if ($subjects->onFirstPage())
                        <button
                            class="border border-borderLight rounded-xl py-2 px-3.5 font-bold text-textMuted bg-bgMain/30 cursor-not-allowed"
                            disabled>Sebelumnya</button>
                    @else
                        <a href="{{ $subjects->appends(request()->query())->previousPageUrl() }}"
                            class="border border-borderLight rounded-xl py-2 px-3.5 font-bold hover:bg-bgMain text-textGray hover:text-textDark transition-all shadow-sm">Sebelumnya</a>
                    @endif

                    <!-- Page numbers (Max 5 pages for premium aesthetics) -->
                    <div class="hidden sm:flex items-center gap-1.5">
                        @foreach ($subjects->getUrlRange(max(1, $subjects->currentPage() - 2), min($subjects->lastPage(), $subjects->currentPage() + 2)) as $page => $url)
                            @if ($page == $subjects->currentPage())
                                <span
                                    class="w-8 h-8 rounded-xl bg-accentPurple text-white flex items-center justify-center font-bold shadow-sm shadow-accentPurple/25">{{ $page }}</span>
                            @else
                                <a href="{{ $subjects->appends(request()->query())->url($page) }}"
                                    class="w-8 h-8 rounded-xl border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark flex items-center justify-center font-semibold transition-all">{{ $page }}</a>
                            @endif
                        @endforeach
                    </div>

                    <!-- Next Button -->
                    @if ($subjects->hasMorePages())
                        <a href="{{ $subjects->appends(request()->query())->nextPageUrl() }}"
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

    <!-- Add Subject Modal (Overlay & Dialog) -->
    <div id="add-subject-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none select-none">
        <div
            class="bg-white border border-borderLight rounded-2xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">

            <!-- Modal Header -->
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-borderLight">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-accentPurple/10 text-accentPurple flex items-center justify-center">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Tambah Mata Pelajaran</h3>
                </div>
                <button type="button" onclick="closeSubjectModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="add-subject-form" method="POST" action="{{ route('admin.subjects.store') }}">
                @csrf
                <div class="space-y-4 mb-6">
                    <div>
                        <label for="name" class="block text-xs font-bold text-textGray mb-1.5">Nama Mata Pelajaran</label>
                        <input type="text" id="name" name="name" required placeholder="Contoh: Matematika Peminatan"
                            value="{{ old('name') }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('name') && !session('edit_subject_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('name') && !session('edit_subject_id'))
                            <p
                                class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse select-none">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('name') }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-borderLight">
                    <button type="button" onclick="closeSubjectModal()"
                        class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-all shadow-sm hover:shadow">
                        Simpan Mapel
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Edit Subject Modal (Overlay & Dialog) -->
    <div id="edit-subject-modal"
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
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Ubah Mata Pelajaran</h3>
                </div>
                <button type="button" onclick="closeEditModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="edit-subject-form" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="space-y-4 mb-6">
                    <div>
                        <label for="edit-name" class="block text-xs font-bold text-textGray mb-1.5">Nama Mata
                            Pelajaran</label>
                        <input type="text" id="edit-name" name="name" required placeholder="Contoh: Matematika Peminatan"
                            value="{{ session('edit_subject_id') ? old('name') : '' }}"
                            class="w-full bg-bgMain/30 border @if($errors->has('name') && session('edit_subject_id')) border-rose-300 focus:border-rose-500 focus:ring-rose-500/10 @else border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 @endif rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all shadow-sm">
                        @if($errors->has('name') && session('edit_subject_id'))
                            <p
                                class="text-rose-600 text-[11px] font-semibold mt-1.5 flex items-center gap-1 animate-pulse select-none">
                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i> {{ $errors->first('name') }}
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

    <!-- Delete Subject Modal (Overlay & Dialog) -->
    <div id="delete-subject-modal"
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
                    <h3 class="text-sm sm:text-base font-bold text-textDark">Hapus Mata Pelajaran</h3>
                </div>
                <button type="button" onclick="closeDeleteModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <p class="text-xs text-textGray leading-relaxed mb-6">Apakah Anda yakin ingin menghapus mata pelajaran <span
                    id="delete-subject-name"
                    class="font-extrabold text-textDark underline decoration-rose-500/30 decoration-2"></span>? Tindakan ini
                tidak dapat dibatalkan.</p>

            <form id="delete-subject-form" method="POST" action="">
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
                        Hapus Mapel
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Vanilla Javascript Controls -->
    <script>
        // Add Subject Modal Controls
        function openSubjectModal() {
            const modal = document.getElementById('add-subject-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
            setTimeout(() => {
                document.getElementById('name').focus();
            }, 150);
        }

        function closeSubjectModal() {
            const modal = document.getElementById('add-subject-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Edit Subject Modal Controls
        function openEditSubjectModal(id, name) {
            const modal = document.getElementById('edit-subject-modal');
            const dialog = modal.querySelector('.transform');
            const form = document.getElementById('edit-subject-form');
            const input = document.getElementById('edit-name');

            form.action = `/admin/subjects/${id}`;
            input.value = name;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
            setTimeout(() => {
                input.focus();
            }, 150);
        }

        function closeEditModal() {
            const modal = document.getElementById('edit-subject-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Delete Subject Modal Controls
        function openDeleteModal(id, name) {
            const modal = document.getElementById('delete-subject-modal');
            const dialog = modal.querySelector('.transform');
            const form = document.getElementById('delete-subject-form');
            const nameSpan = document.getElementById('delete-subject-name');

            form.action = `/admin/subjects/${id}`;
            nameSpan.textContent = name;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-subject-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        // Auto open Add modal if name error belongs to Add form
        @if ($errors->has('name') && !session('edit_subject_id'))
            document.addEventListener("DOMContentLoaded", function () {
                openSubjectModal();
            });
        @endif

        // Auto open Edit modal if name error belongs to Edit form
        @if ($errors->has('name') && session('edit_subject_id'))
            document.addEventListener("DOMContentLoaded", function () {
                openEditSubjectModal({{ session('edit_subject_id') }}, "{{ session('edit_subject_name') }}");
            });
        @endif
    </script>
@endsection