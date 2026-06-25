@extends('layouts.app')

@section('content')
    <div class="col-span-full select-none">

        <!-- Header Banner -->
        <div
            class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 select-none pb-4 border-b border-borderLight">
            <div>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight text-textDark">Profil Pengguna</h1>
                <p class="text-xs text-textGray mt-1 font-semibold">Perbarui informasi akun, email, dan password Anda dengan
                    aman.</p>
            </div>
            <div
                class="shrink-0 flex items-center gap-2 font-bold text-xs text-textMuted bg-cardBg py-2 px-3.5 rounded-xl border border-borderLight self-start md:self-auto shadow-sm select-text">
                <i class="fa-solid fa-shield-halved text-accentPurple text-xs"></i>
                Keamanan Akun
            </div>
        </div>

        <!-- Alert Messages (Success & Errors) -->
        @if (session('success'))
            <div
                class="bg-emerald-50/50 border border-emerald-150 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold mb-6 flex items-center gap-2.5 transition-all">
                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- MAIN TWO-COLUMN SPLIT CONTAINER -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- LEFT PANEL: USER SUMMARY CARD -->
            <div
                class="lg:col-span-4 bg-white border border-borderLight rounded-xl p-6 shadow-sm flex flex-col items-center text-center justify-center min-h-[300px]">
                @if($user->image)
                    <img src="{{ asset($user->image) }}" alt="Foto Profil {{ $user->name }}"
                        class="w-20 h-20 rounded-2xl object-cover mb-4 border border-borderLight shadow-sm">
                @else
                    <div
                        class="w-20 h-20 rounded-2xl bg-accentPurple/5 text-accentPurple flex items-center justify-center text-3xl font-black uppercase select-none border border-accentPurple/15 mb-4 shadow-inner">
                        {{ substr($user->name, 0, 2) }}
                    </div>
                @endif

                <h3 class="text-base sm:text-lg font-black text-textDark truncate w-full px-4 select-text"
                    title="{{ $user->name }}">{{ $user->name }}</h3>
                <p class="text-xs text-textGray mt-0.5 select-text font-semibold">{{ $user->email }}</p>

                <div class="mt-4">
                    <span class="text-[9.5px] font-black uppercase tracking-wider px-3 py-1 rounded-full border 
                            @if($user->role === 'administrator')
                                bg-rose-50 text-rose-700 border-rose-100
                            @elseif($user->role === 'guru')
                                bg-indigo-50 text-indigo-700 border-indigo-100
                            @else
                                bg-emerald-50 text-emerald-700 border-emerald-100
                            @endif">
                        {{ $user->role }}
                    </span>
                </div>

                <div
                    class="w-full border-t border-borderLight mt-6 pt-5 flex flex-col gap-2 text-left text-[11px] text-textMuted font-semibold">
                    <div class="flex justify-between">
                        <span>Terdaftar Pada</span>
                        <span class="text-textDark select-text">{{ date('d M Y', strtotime($user->created_at)) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Terakhir Update</span>
                        <span class="text-textDark select-text">{{ date('d M Y H:i', strtotime($user->updated_at)) }}</span>
                    </div>
                </div>
            </div>

            <!-- RIGHT PANEL: EDIT PROFILE FORM -->
            <div class="lg:col-span-8 bg-white border border-borderLight rounded-xl p-6 shadow-sm">
                <div class="border-b border-borderLight pb-3 mb-4 select-none">
                    <h3 class="text-xs font-black text-textDark uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-user-gear text-accentPurple text-[13px]"></i>
                        Sunting Profil Akun Anda
                    </h3>
                </div>

                <form id="profile-update-form" method="POST" action="{{ route('profile.update') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="space-y-4 mb-6">
                        <!-- Image input -->
                        <div>
                            <label for="prof_image" class="block text-[10px] font-black text-textGray uppercase mb-1">Foto
                                Profil (Opsional)</label>
                            <input type="file" id="prof_image" name="image"
                                accept="image/jpeg, image/png, image/jpg, image/gif"
                                class="w-full bg-bgMain border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-lg py-1.5 px-3.5 text-xs text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all font-bold file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-black file:bg-accentPurple/10 file:text-accentPurple hover:file:bg-accentPurple/20 cursor-pointer @error('image') border-rose-500 focus:ring-rose-500/10 @enderror">
                            @error('image')
                                <p class="text-rose-500 text-[10px] font-bold mt-1.5"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                            <p id="js-error-image" class="hidden text-rose-500 text-[10px] font-bold mt-1.5"><i class="fa-solid fa-circle-exclamation mr-1"></i>Ukuran foto profil tidak boleh lebih dari 2MB.</p>
                        </div>

                        <!-- Name input -->
                        <div>
                            <label for="prof_name" class="block text-[10px] font-black text-textGray uppercase mb-1">Nama
                                Pengguna / Username</label>
                            <input type="text" id="prof_name" name="name" required value="{{ old('name', $user->name) }}"
                                placeholder="Ketik nama Anda..."
                                class="w-full bg-bgMain border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-lg py-2 px-3.5 text-xs text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all font-bold @error('name') border-rose-500 focus:ring-rose-500/10 @enderror">
                            @error('name')
                                <p class="text-rose-500 text-[10px] font-bold mt-1.5"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email input -->
                        <div>
                            <label for="prof_email" class="block text-[10px] font-black text-textGray uppercase mb-1">Alamat
                                Email</label>
                            <input type="email" id="prof_email" name="email" required
                                value="{{ old('email', $user->email) }}" placeholder="Ketik alamat email Anda..."
                                class="w-full bg-bgMain border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-lg py-2 px-3.5 text-xs text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all font-bold @error('email') border-rose-500 focus:ring-rose-500/10 @enderror">
                            @error('email')
                                <p class="text-rose-500 text-[10px] font-bold mt-1.5"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t border-borderLight/60 my-5 pt-4">
                            <h4 class="text-[10px] font-black text-accentPurple uppercase tracking-wider mb-3">Ubah Password
                                (Isi jika ingin diganti)</h4>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="prof_password"
                                        class="block text-[10px] font-black text-textGray uppercase mb-1">Password
                                        Baru</label>
                                    <input type="password" id="prof_password" name="password"
                                        placeholder="Minimal 8 karakter..."
                                        class="w-full bg-bgMain border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-lg py-2 px-3.5 text-xs text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all font-semibold @error('password') border-rose-500 focus:ring-rose-500/10 @enderror">
                                    @error('password')
                                        <p class="text-rose-500 text-[10px] font-bold mt-1.5"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="prof_password_confirm"
                                        class="block text-[10px] font-black text-textGray uppercase mb-1">Konfirmasi
                                        Password</label>
                                    <input type="password" id="prof_password_confirm" name="password_confirmation"
                                        placeholder="Ulangi password baru..."
                                        class="w-full bg-bgMain border border-borderLight focus:border-accentPurple focus:ring-accentPurple/10 rounded-lg py-2 px-3.5 text-xs text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:ring-2 transition-all font-semibold">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-3.5 border-t border-borderLight select-none">
                        <button type="button" onclick="triggerProfileSubmit()"
                            class="bg-accentPurple hover:bg-accentPurpleHover text-white font-extrabold text-xs py-2.5 px-5 rounded-lg transition-all shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Safe Profile Update Confirmation Warning -->
    <div id="profile-warn-modal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-textDark/45 backdrop-blur-sm transition-all duration-300 opacity-0 pointer-events-none select-none">
        <div
            class="bg-white border border-borderLight rounded-xl w-full max-w-md shadow-2xl p-6 transform scale-95 transition-all duration-300">

            <!-- Modal Header -->
            <div class="flex items-center justify-between mb-4 pb-2.5 border-b border-borderLight">
                <div class="flex items-center gap-2">
                    <div id="modal-icon-bg"
                        class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-650 flex items-center justify-center border border-indigo-100">
                        <i id="modal-icon" class="fa-solid fa-circle-question"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-extrabold text-textDark">Konfirmasi Perubahan</h3>
                </div>
                <button type="button" onclick="closeProfileWarnModal()"
                    class="text-textMuted hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="mb-5 select-text">
                <p id="modal-main-message" class="text-xs text-textGray font-semibold leading-relaxed">Apakah Anda yakin
                    ingin memperbarui profil akun Anda?</p>

                <!-- Dynamic notice warning (if email/password changes) -->
                <div id="modal-relogin-warning"
                    class="hidden mt-3.5 bg-rose-50 border border-rose-150 rounded-lg p-3 text-rose-800 flex items-start gap-2.5">
                    <i class="fa-solid fa-triangle-exclamation text-rose-500 text-sm mt-0.5 shrink-0 select-none"></i>
                    <div class="text-[10.5px] font-bold leading-normal">
                        <span
                            class="block text-rose-900 font-extrabold uppercase mb-0.5 tracking-wider select-none text-[9.5px]">Peringatan
                            Keamanan</span>
                        Anda terdeteksi mengubah <span class="text-rose-950 font-black">email</span> dan/atau <span
                            class="text-rose-950 font-black">password</span>. Menyimpan perubahan ini akan mengeluarkan Anda
                        dari sistem secara otomatis dan Anda wajib masuk kembali (re-login) dengan menggunakan kredensial
                        baru Anda.
                    </div>
                </div>
            </div>

            <!-- Modal Actions -->
            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-borderLight">
                <button type="button" onclick="closeProfileWarnModal()"
                    class="border border-borderLight hover:bg-bgMain text-textGray hover:text-textDark font-bold text-xs py-2 px-4 rounded-lg transition-all">
                    Batal
                </button>
                <button type="button" onclick="confirmProfileFormSubmit()" id="modal-confirm-btn"
                    class="bg-indigo-600 hover:bg-indigo-750 text-white font-bold text-xs py-2 px-4 rounded-lg transition-all shadow-sm">
                    Ya, Perbarui
                </button>
            </div>
        </div>
    </div>

    <script>
        // Original profile email to compare changes in JS
        const originalEmail = "{{ addslashes($user->email) }}";

        function triggerProfileSubmit() {
            const nameInput = document.getElementById('prof_name').value.trim();
            const emailInput = document.getElementById('prof_email').value.trim();
            const passwordInput = document.getElementById('prof_password').value;
            const confirmInput = document.getElementById('prof_password_confirm').value;
            const imageInput = document.getElementById('prof_image');

            // Basic validation check before showing modal
            if (!nameInput || !emailInput) {
                document.getElementById('profile-update-form').reportValidity();
                return;
            }

            // File size validation (Max 2MB based on php.ini)
            const jsErrorImage = document.getElementById('js-error-image');
            if (jsErrorImage) jsErrorImage.classList.add('hidden');
            imageInput.classList.remove('border-rose-500', 'focus:ring-rose-500/10');
            
            if (imageInput && imageInput.files.length > 0) {
                const fileSizeMB = imageInput.files[0].size / (1024 * 1024);
                if (fileSizeMB > 2) {
                    imageInput.classList.add('border-rose-500', 'focus:ring-rose-500/10');
                    if (jsErrorImage) jsErrorImage.classList.remove('hidden');
                    imageInput.value = ''; // Reset file input
                    return;
                }
            }

            // Check if password and confirmation match
            const jsErrorPassword = document.getElementById('prof_password');
            jsErrorPassword.classList.remove('border-rose-500', 'focus:ring-rose-500/10');
            
            if (passwordInput && passwordInput !== confirmInput) {
                jsErrorPassword.classList.add('border-rose-500', 'focus:ring-rose-500/10');
                alert('Konfirmasi password tidak cocok.');
                document.getElementById('prof_password_confirm').focus();
                return;
            }

            // Identify if email or password has been changed
            const emailChanged = emailInput !== originalEmail;
            const passwordChanged = passwordInput.length > 0;

            const modal = document.getElementById('profile-warn-modal');
            const dialog = modal.querySelector('.transform');

            const modalIconBg = document.getElementById('modal-icon-bg');
            const modalIcon = document.getElementById('modal-icon');
            const confirmBtn = document.getElementById('modal-confirm-btn');
            const reLoginWarning = document.getElementById('modal-relogin-warning');
            const mainMessage = document.getElementById('modal-main-message');

            if (emailChanged || passwordChanged) {
                // Apply high-attention warning colors
                modalIconBg.className = "w-8 h-8 rounded-lg bg-rose-50 text-rose-650 flex items-center justify-center border border-rose-100 select-none";
                modalIcon.className = "fa-solid fa-triangle-exclamation";
                confirmBtn.className = "bg-rose-600 hover:bg-rose-750 text-white font-bold text-xs py-2 px-4 rounded-lg transition-all shadow-sm";
                reLoginWarning.classList.remove('hidden');
                mainMessage.textContent = "Apakah Anda setuju dengan pembaruan profil yang memerlukan log-out sistem ini?";
            } else {
                // Apply standard confirmation colors
                modalIconBg.className = "w-8 h-8 rounded-lg bg-indigo-50 text-indigo-650 flex items-center justify-center border border-indigo-100 select-none";
                modalIcon.className = "fa-solid fa-circle-question";
                confirmBtn.className = "bg-indigo-600 hover:bg-indigo-750 text-white font-bold text-xs py-2 px-4 rounded-lg transition-all shadow-sm";
                reLoginWarning.classList.add('hidden');
                mainMessage.textContent = "Apakah Anda yakin ingin memperbarui profil akun Anda?";
            }

            modal.classList.remove('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-95');
            dialog.classList.add('scale-100');
        }

        function closeProfileWarnModal() {
            const modal = document.getElementById('profile-warn-modal');
            const dialog = modal.querySelector('.transform');
            modal.classList.add('opacity-0', 'pointer-events-none');
            dialog.classList.remove('scale-100');
            dialog.classList.add('scale-95');
        }

        function confirmProfileFormSubmit() {
            document.getElementById('profile-update-form').submit();
        }
    </script>
@endsection