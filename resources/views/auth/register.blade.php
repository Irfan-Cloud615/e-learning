<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn Sync - Register">
    <title>Learn Sync | Create Account</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="styles.css">

    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bgMain: '#f5f6f8', // Light gray page background
                        sidebarBg: '#f8f9fa', // Off-white sidebar
                        cardBg: '#ffffff', // Pure white card background
                        accentPurple: '#7f56d9', // Lavender/purple primary accent
                        accentPurpleHover: '#6941c6',
                        textDark: '#1d2939', // Primary dark text
                        textGray: '#475467', // Secondary gray text
                        textMuted: '#98a2b3', // Very muted text
                        borderLight: '#eaecf0', // Soft light border
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-bgMain text-textDark font-sans min-h-screen flex items-center justify-center p-0 ">

    <!-- Main Split Layout Container -->
    <div
        class="w-full max-w-7xl bg-cardBg rounded-none md:rounded-2xl border border-borderLight shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[600px] md:min-h-[750px]">

        <!-- Left Column: Authentication Form (Spans 5 cols on desktop) -->
        <div class="col-span-1 lg:col-span-6 flex flex-col justify-between p-8 sm:p-12 md:p-16">

            <!-- Top Logo/Header -->
            <div class="flex items-center gap-3 select-none">
                <div
                    class="w-8 h-8 rounded-lg bg-accentPurple/10 border border-accentPurple/20 flex items-center justify-center text-accentPurple text-lg font-bold">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <span class="text-lg font-extrabold tracking-tight text-textDark">Learn Sync</span>
            </div>

            <!-- Center: Register Card -->
            <div class="my-6 sm:my-10">
                <div class="mb-6">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-textDark tracking-tight mb-2">Create an account
                    </h1>
                    <p class="text-xs sm:text-sm text-textGray">Start learning and tracking your skills for free.</p>
                </div>

                <!-- Form fields -->
                <form action="login.html" class="space-y-4">
                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-textGray mb-1.5">Full Name</label>
                        <input type="text" id="name" required placeholder="Steve Rogers"
                            class="w-full bg-bgMain/30 border border-borderLight rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:border-accentPurple focus:ring-2 focus:ring-accentPurple/10 transition-all shadow-sm">
                    </div>

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-textGray mb-1.5">Email Address</label>
                        <input type="email" id="email" required placeholder="you@example.com"
                            class="w-full bg-bgMain/30 border border-borderLight rounded-xl py-3 px-4 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:border-accentPurple focus:ring-2 focus:ring-accentPurple/10 transition-all shadow-sm">
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-xs font-bold text-textGray mb-1.5">Password</label>
                        <div class="relative">
                            <input type="password" id="password" required placeholder="Minimum 8 characters"
                                class="w-full bg-bgMain/30 border border-borderLight rounded-xl py-3 pl-4 pr-10 text-sm text-textDark placeholder-textMuted focus:outline-none focus:bg-white focus:border-accentPurple focus:ring-2 focus:ring-accentPurple/10 transition-all shadow-sm">
                            <button type="button" onclick="togglePasswordVisibility()"
                                class="absolute inset-y-0 right-3 flex items-center text-textMuted hover:text-textDark transition-colors text-sm">
                                <i id="password-eye-icon" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Terms Checkbox -->
                    <div class="flex items-start gap-2 pt-1">
                        <input type="checkbox" id="terms" required
                            class="w-4 h-4 mt-0.5 rounded border-borderLight text-accentPurple focus:ring-accentPurple/30 cursor-pointer">
                        <label for="terms" class="text-xs font-semibold text-textGray cursor-pointer select-none">I
                            agree to the <a href="#" class="text-accentPurple hover:underline">Terms of
                                Service</a> and
                            <a href="#" class="text-accentPurple hover:underline">Privacy Policy</a></label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-accentPurple hover:bg-accentPurpleHover text-white font-bold text-sm py-3 rounded-xl transition-all shadow-[0_4px_12px_rgba(127,86,217,0.15)] hover:shadow-[0_4px_16px_rgba(127,86,217,0.25)] select-none">
                        Get Started
                    </button>
                </form>
            </div>

            <!-- Bottom Link -->
            <div class="text-center text-xs text-textGray">
                Already have an account?
                <a href="login.html" class="font-bold text-accentPurple hover:underline">Sign in instead</a>
            </div>

        </div>

        <!-- Right Column: Premium Learning Illustration Showcase (Spans 7 cols on desktop, hidden on tablet/mobile) -->
        <div
            class="col-span-1 lg:col-span-6 bg-sidebarBg border-l border-borderLight hidden lg:flex flex-col justify-between p-12 relative overflow-hidden select-none">
            <!-- Decorative blurry gradient background glow elements -->
            <div class="absolute -top-24 -right-24 w-80 h-80 bg-accentPurple/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-emerald-500/5 rounded-full blur-3xl"></div>

            <!-- Top Header text in illustration -->
            <div>
                <div
                    class="flex items-center gap-2 bg-white/80 border border-borderLight rounded-full py-1.5 px-3.5 w-fit text-[11px] font-bold text-accentPurple shadow-sm backdrop-blur-sm">
                    <span>✨</span>
                    <span>E-Learning Dashboard Release v2.0</span>
                </div>
            </div>

            <!-- Center: High-fidelity mockup elements -->
            <div class="relative w-full max-w-md mx-auto my-12">

                <!-- Background decorative card showing mini layout -->
                <div
                    class="bg-white border border-borderLight rounded-2xl p-6 shadow-lg relative transform -rotate-2 scale-[0.97] z-0">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-8 h-8 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-xs font-bold text-emerald-600">
                            PH</div>
                        <div class="flex-1">
                            <div class="h-3 bg-bgMain rounded-full w-24"></div>
                            <div class="h-2 bg-bgMain rounded-full w-36 mt-1.5"></div>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-600">⚡ 88%</span>
                    </div>
                    <div class="h-2 bg-bgMain rounded-full w-full"></div>
                    <div class="h-2 bg-bgMain rounded-full w-3/4 mt-2"></div>
                </div>

                <!-- Main floating card showcasing active progress -->
                <div
                    class="bg-white border border-borderLight rounded-2xl p-6 shadow-2xl relative z-10 -mt-16 transform rotate-2">

                    <!-- Student profile header card -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full overflow-hidden border border-borderLight">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=100"
                                    alt="Steve Rogers" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-textDark leading-tight">Steve Rogers</h4>
                                <p class="text-[10px] text-textMuted">UI/UX Design Track</p>
                            </div>
                        </div>
                        <span
                            class="flex items-center gap-1.5 text-[9px] font-extrabold text-accentPurple bg-accentPurple/5 px-2 py-0.5 rounded-full border border-accentPurple/10">
                            Active Student
                        </span>
                    </div>

                    <!-- Mini report metrics -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="bg-bgMain/40 border border-borderLight rounded-xl p-3.5">
                            <div class="text-[9px] font-bold text-textGray uppercase mb-1">Completed</div>
                            <div class="text-xl font-black text-textDark">11 Courses</div>
                        </div>
                        <div class="bg-bgMain/40 border border-borderLight rounded-xl p-3.5">
                            <div class="text-[9px] font-bold text-textGray uppercase mb-1">Total Study</div>
                            <div class="text-xl font-black text-textDark">148 Hours</div>
                        </div>
                    </div>

                    <!-- Highlight progress block -->
                    <div class="space-y-2 border-t border-borderLight pt-4">
                        <div class="flex items-center justify-between text-[10px] font-bold text-textGray">
                            <span>Overall Track Progress</span>
                            <span>78% Completed</span>
                        </div>
                        <div class="h-2 bg-bgMain rounded-full overflow-hidden relative">
                            <div class="h-full bg-accentPurple rounded-full" style="width: 78%;"></div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Bottom illustration text -->
            <div class="text-center max-w-sm mx-auto">
                <h3 class="text-base font-extrabold text-textDark mb-1.5">Learn faster with visual statistics</h3>
                <p class="text-xs text-textGray leading-relaxed">Unlock complete control over your study courses, task
                    updates, upcoming schedules, and performance trackers.</p>
            </div>

        </div>

    </div>

    <!-- Vanilla Script controls -->
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('password-eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-regular', 'fa-eye');
                eyeIcon.classList.add('fa-solid', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-solid', 'fa-eye-slash');
                eyeIcon.classList.add('fa-regular', 'fa-eye');
            }
        }
    </script>

</body>

</html>
