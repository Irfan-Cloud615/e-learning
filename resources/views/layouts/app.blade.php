<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ Auth::user()->name }} - {{ ucfirst(Auth::user()->role) }} Dashboard">
    <title>{{ Auth::user()->name }} | {{ ucfirst(Auth::user()->role) }} Dashboard</title>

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

<body class="bg-bgMain text-textDark font-sans overflow-x-hidden min-h-screen">

    <div class="flex min-h-screen relative">

        <!-- Mobile Sidebar Drawer (Slide-out menu for mobile/tablet) -->
        <div id="mobile-sidebar" class="fixed inset-0 z-50 flex hidden">
            <!-- Backdrop Mask overlay -->
            <div id="mobile-overlay"
                class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity duration-300 opacity-0"></div>

            <!-- Drawer Menu Content -->
            <aside id="mobile-drawer"
                class="relative flex flex-col w-64 max-w-xs bg-sidebarBg border-r border-borderLight p-6 transition-transform duration-300 -translate-x-full z-10 overflow-y-auto">
                <!-- Close Button -->
                <button id="close-mobile-btn"
                    class="absolute top-5 right-5 text-textGray hover:text-textDark transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>

                <div class="flex flex-col justify-between h-full">
                    <div>
                        <!-- Profile Block -->
                        <div class="flex items-center justify-between p-2 mb-6 border-b border-borderLight select-none">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-accentPurple/20 bg-accentPurple/5 flex items-center justify-center text-accentPurple font-bold uppercase text-xs">
                                    @if(Auth::user()->image)
                                        <img src="{{ asset(Auth::user()->image) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ substr(Auth::user()->name, 0, 2) }}
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-textDark leading-tight">{{ Auth::user()->name }}
                                    </h3>
                                    <p class="text-xs text-textMuted leading-none mt-1">
                                        {{ ucfirst(Auth::user()->role) }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-textGray text-xs"><i class="fa-solid fa-chevron-up-down"></i></span>
                        </div>

                        <!-- Navigation Links -->
                        @include('layouts.sidebar')
                    </div>

                    <!-- Bottom Menu -->
                    <div class="space-y-1 pt-6 border-t border-borderLight">
                        <a href="{{ route('profile') }}"
                            class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all text-textGray hover:text-textDark">
                            <span class="w-5 text-center text-base"><i class="fa-solid fa-user"></i></span>
                            Profile
                        </a>
                        <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                        <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
                            class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all text-textGray hover:text-textDark">
                            <span class="w-5 text-center text-base"><i
                                    class="fa-solid fa-right-from-bracket"></i></span>
                            Log Out
                        </a>
                    </div>
                </div>
            </aside>
        </div>

        <!-- Permanent Sidebar (Visible on Desktop only) -->
        <aside
            class="w-64 bg-sidebarBg border-r border-borderLight flex flex-col justify-between p-6 shrink-0 fixed inset-y-0 left-0 z-40 hidden lg:flex overflow-y-auto select-none">
            <div>
                <!-- Profile Block -->
                <div class="flex items-center justify-between p-2 mb-6 border-b border-borderLight cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-accentPurple/20 bg-accentPurple/5 flex items-center justify-center text-accentPurple font-bold uppercase text-xs">
                            @if(Auth::user()->image)
                                <img src="{{ asset(Auth::user()->image) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                            @else
                                {{ substr(Auth::user()->name, 0, 2) }}
                            @endif
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-textDark leading-tight">{{ Auth::user()->name }}</h3>
                            <p class="text-xs text-textMuted leading-none mt-1">{{ ucfirst(Auth::user()->role) }}</p>
                        </div>
                    </div>
                    <span class="text-textGray text-xs"><i class="fa-solid fa-chevron-up-down"></i></span>
                </div>

                <!-- Navigation Links -->
                @include('layouts.sidebar-desktop')
            </div>

            <!-- Bottom Menu -->
            <div class="space-y-1 pt-6 border-t border-borderLight mt-8">
                <a href="{{ route('profile') }}"
                    class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all text-textGray hover:text-textDark">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-user"></i></span>
                    Profile
                </a>
                <form id="logout-form-desktop" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-desktop').submit();"
                    class="nav-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all text-textGray hover:text-textDark">
                    <span class="w-5 text-center text-base"><i class="fa-solid fa-right-from-bracket"></i></span>
                    Log Out
                </a>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">

            <!-- Top Header -->
            <header
                class="h-20 border-b border-borderLight flex items-center justify-between px-4 md:px-8 bg-white sticky top-0 z-40 shadow-sm">
                <div class="flex items-center gap-3 flex-1">
                    <!-- Mobile Menu Hamburger Trigger -->
                    <button id="open-mobile-btn"
                        class="w-10 h-10 rounded-xl bg-white border border-borderLight flex items-center justify-center text-textGray hover:text-textDark transition-colors lg:hidden">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <!-- Large Search Bar -->
                    <div class="relative w-full max-w-xl">
                        <span
                            class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-textMuted text-sm sm:text-base">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" placeholder="What are you working on..."
                            class="w-full bg-white border border-borderLight rounded-xl py-2.5 pl-10 pr-10 text-xs sm:text-sm text-textDark placeholder-textMuted focus:outline-none focus:border-accentPurple/50 transition-all shadow-sm">
                        <span
                            class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-textMuted text-xs font-bold bg-bgMain border border-borderLight px-2 py-0.5 my-2.5 rounded">
                            /
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-4 pl-4 select-none">
                    <!-- Real-time Live Clock Widget -->
                    <div class="flex items-center gap-2 px-3.5 py-2.5 bg-white border border-borderLight rounded-xl text-[10.5px] sm:text-xs font-extrabold text-textDark shadow-sm select-text">
                        <i class="fa-regular fa-clock text-accentPurple text-xs"></i>
                        <span id="live-clock-time" class="font-bold tracking-wide text-textDark/85">--:--:--</span>
                    </div>

                    <!-- Lightbulb Toggle -->
                    <!-- <button
                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-white border border-borderLight flex items-center justify-center text-textGray hover:text-textDark transition-all shadow-sm">
                        <i class="fa-regular fa-lightbulb text-xs sm:text-sm"></i>
                    </button> -->


                </div>
            </header>

            <!-- Dashboard Grid -->
            <main class="flex-1 p-4 md:p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Drawer Toggle Script -->
    <script>
        const openBtn = document.getElementById('open-mobile-btn');
        const closeBtn = document.getElementById('close-mobile-btn');
        const sidebar = document.getElementById('mobile-sidebar');
        const overlay = document.getElementById('mobile-overlay');
        const drawer = document.getElementById('mobile-drawer');

        function openSidebar() {
            sidebar.classList.remove('hidden');
            setTimeout(() => {
                overlay.classList.remove('opacity-0');
                drawer.classList.remove('-translate-x-full');
            }, 50);
        }

        function closeSidebar() {
            overlay.classList.add('opacity-0');
            drawer.classList.add('-translate-x-full');
            setTimeout(() => {
                sidebar.classList.add('hidden');
            }, 300);
        }

        openBtn.addEventListener('click', openSidebar);
        closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);

        // Dynamic Real-time Clock Ticker
        function updateLiveClock() {
            const clockEl = document.getElementById('live-clock-time');
            if (!clockEl) return;

            const now = new Date();
            
            // Format Day and Date in Indonesian locale
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            const dateStr = now.toLocaleDateString('id-ID', options);
            
            // Format hours, minutes, seconds with leading zeros
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            clockEl.textContent = `${dateStr} • ${hours}:${minutes}:${seconds}`;
        }
        
        // Run immediately and establish one-second interval loop
        updateLiveClock();
        setInterval(updateLiveClock, 1000);
    </script>

</body>

</html>