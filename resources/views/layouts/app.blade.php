<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') - DG Hotel</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#f27f0d",
                        "background-light": "#f8f7f5",
                        "background-dark": "#221910",
                        "surface-light": "#ffffff",
                        "surface-dark": "#2f241a",
                        "text-main": "#1c140d",
                        "text-sub": "#9c7349",
                        "text-light": "#f8f7f5",
                    },
                    fontFamily: {
                        display: ["Manrope", "sans-serif"],
                    },
                },
            },
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-text-main dark:text-text-light antialiased min-h-screen flex overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-surface-light dark:bg-surface-dark border-r border-stone-200 dark:border-stone-800 flex flex-col justify-between shrink-0 h-screen transition-all duration-300">
        <div class="flex flex-col h-full">
            <!-- Logo Section -->
            <a href="{{ route('dashboard') }}" class="p-6 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-cover bg-center shrink-0" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBipFPD0WZ7w_ZJoBhwdcIXR4pjc_89agCwL5OW9WdFoZZWsYQk6GYnqToZjTPxD0O0MOjyUHp26CC8aJC8BC04LZErGf1p3-ltd9cESJouYjYaVFIme5vLNhKiMRJ3xi685D5r0V4YY-J8R2KgHiF-HxSv8CNYYo6rJ_x-ySCz9kzOBzHYgdbleL7O3MEv2sQbLAzqcsVNycWf30AguSVaDLNYZvcXcGgPYBJldGXFfyaqahF7YN4q9MtmgQB6qIt-crwvGa3RLWI');"></div>
                <div class="flex flex-col">
                    <h1 class="text-base font-bold leading-tight text-text-main dark:text-text-light">DG Hotel</h1>
                    <p class="text-xs font-medium text-text-sub">Admin Panel</p>
                </div>
            </a>
            <!-- Navigation -->
            <nav class="flex-1 px-4 flex flex-col gap-2 overflow-y-auto">
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-primary/10 text-primary font-bold' : 'text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-text-main dark:hover:text-text-light transition-colors' }}" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="text-sm">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('bookings.index') ? 'bg-primary/10 text-primary font-bold' : 'text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-text-main dark:hover:text-text-light transition-colors' }}" href="{{ route('bookings.index') }}">
                    <span class="material-symbols-outlined">calendar_month</span>
                    <span class="text-sm font-medium">Bookings</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('rooms.index') ? 'bg-primary/10 text-primary font-bold' : 'text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-text-main dark:hover:text-text-light transition-colors' }}" href="{{ route('rooms.index') }}">
                    <span class="material-symbols-outlined">bed</span>
                    <span class="text-sm font-medium">Rooms</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('guests.index') ? 'bg-primary/10 text-primary font-bold' : 'text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-text-main dark:hover:text-text-light transition-colors' }}" href="{{ route('guests.index') }}">
                    <span class="material-symbols-outlined">group</span>
                    <span class="text-sm font-medium">Guests</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('housekeeping.index') ? 'bg-primary/10 text-primary font-bold' : 'text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-text-main dark:hover:text-text-light transition-colors' }}" href="{{ route('housekeeping.index') }}">
                    <span class="material-symbols-outlined">cleaning_services</span>
                    <span class="text-sm font-medium">Housekeeping</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('staff.index') ? 'bg-primary/10 text-primary font-bold' : 'text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-text-main dark:hover:text-text-light transition-colors' }}" href="{{ route('staff.index') }}">
                    <span class="material-symbols-outlined">badge</span>
                    <span class="text-sm font-medium">Staff</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reports.index') ? 'bg-primary/10 text-primary font-bold' : 'text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-text-main dark:hover:text-text-light transition-colors' }}" href="{{ route('reports.index') }}">
                    <span class="material-symbols-outlined">bar_chart</span>
                    <span class="text-sm font-medium">Reports</span>
                </a>
            </nav>
            <!-- CTA Button -->
            <div class="p-4">
                <a href="#" class="w-full flex items-center justify-center gap-2 h-10 px-4 bg-primary hover:bg-primary/90 text-white text-sm font-bold rounded-lg transition-colors shadow-md shadow-primary/20">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    <span>New Booking</span>
                </a>
            </div>
        </div>
    </aside>
    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <!-- Header -->
        <header class="flex items-center justify-between h-16 px-8 border-b border-stone-200 dark:border-stone-800 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md sticky top-0 z-10">
            <h2 class="text-xl font-bold tracking-tight text-text-main dark:text-text-light">@yield('title')</h2>
            <div class="flex items-center gap-6">
                <!-- Search -->
                <div class="hidden md:flex items-center relative">
                    <span class="material-symbols-outlined absolute left-3 text-text-sub">search</span>
                    <input class="pl-10 pr-4 py-2 w-64 rounded-lg bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub" placeholder="Search for bookings, guests..." type="text" />
                </div>
                <!-- Actions -->
                <div class="flex items-center gap-3">
                    <button class="relative p-2 rounded-full hover:bg-stone-200 dark:hover:bg-stone-800 text-text-sub hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border border-white dark:border-background-dark"></span>
                    </button>
                    <div class="w-px h-6 bg-stone-300 dark:bg-stone-700"></div>
                    <div class="flex items-center gap-3 cursor-pointer group">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-text-main dark:text-text-light group-hover:text-primary transition-colors">Alex Morgan</p>
                            <p class="text-xs text-text-sub">Administrator</p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-cover bg-center ring-2 ring-transparent group-hover:ring-primary/20 transition-all" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC6kAI_8tZiaXPoNar45bW5h8zzIHiTINPcYaZmdxmPH7w2CEO_Kq8WrIleT9WZpwVJazKCgM-WDr5rCUU0zFsKtvEJ1-Q5W_E1YF3747XUnIAOs4IV4YSTvrhkG5NK-QHztztj2_iZmdxp0e90goHRsmoSS8cRp5CID6oqhmRUCOXBkEBp8MoIPXym3qH3uQAYY70mjqgEdTHmv99VZ_9S3UOTl3h73T6sGEXGeawzIaOzuj9vUhAeg78X0TdkgOuDAOYLXtny5tQ');"></div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Dashboard Content Scrollable Area -->
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
