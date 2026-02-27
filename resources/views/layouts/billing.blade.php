<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - DG Hotel</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <!-- Styles -->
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
                        "border-light": "#e0e0e0",
                        "border-dark": "#42382e",
                        "text-primary-light": "#1c140d",
                        "text-primary-dark": "#f8f7f5",
                        "text-secondary-light": "#9c7349",
                        "text-secondary-dark": "#9c7349",
                    },
                    fontFamily: {
                        sans: ['Manrope', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="antialiased bg-background-light dark:bg-background-dark font-sans">
    <div class="flex flex-col min-h-screen">
        <!-- Header -->
        <header class="bg-surface-light dark:bg-surface-dark/80 backdrop-blur-md border-b border-border-light dark:border-border-dark sticky top-0 z-30">
            <div class="px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <a class="flex items-center gap-3" href="#">
                            <div class="w-10 h-10 rounded-full bg-cover bg-center shrink-0" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBipFPD0WZ7w_ZJoBhwdcIXR4pjc_89agCwL5OW9WdFoZZWsYQk6GYnqToZjTPxD0O0MOjyUHp26CC8aJC8BC04LZErGf1p3-ltd9cESJouYjYaVFIme5vLNhKiMRJ3xi685D5r0V4YY-J8R2KgHiF-HxSv8CNYYo6rJ_x-ySCz9kzOBzHYgdbleL7O3MEv2sQbLAzqcsVNycWf30AguSVaDLNYZvcXcGgPYBJldGXFfyaqahF7YN4q9MtmgQB6qIt-crwvGa3RLWI');"></div>
                            <h1 class="text-lg font-bold text-text-primary-light dark:text-text-primary-dark">Hotel Manager Pro</h1>
                        </a>
                    </div>

                    <!-- Navigation -->
                    <nav class="hidden md:flex md:items-center md:gap-6">
                        <a href="#" class="text-sm font-semibold text-text-secondary-light dark:text-text-secondary-dark hover:text-primary transition-colors">Dashboard</a>
                        <a href="#" class="text-sm font-semibold text-primary">Bookings</a>
                        <a href="#" class="text-sm font-semibold text-text-secondary-light dark:text-text-secondary-dark hover:text-primary transition-colors">Guests</a>
                        <a href="#" class="text-sm font-semibold text-text-secondary-light dark:text-text-secondary-dark hover:text-primary transition-colors">Rooms</a>
                        <a href="#" class="text-sm font-semibold text-text-secondary-light dark:text-text-secondary-dark hover:text-primary transition-colors">Reports</a>
                    </nav>

                    <!-- Right side -->
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <input type="text" placeholder="Search guests, bookings..." class="w-full max-w-xs pl-10 pr-4 py-2 text-sm rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark focus:ring-2 focus:ring-primary focus:border-transparent">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-secondary-light dark:text-text-secondary-dark">search</span>
                        </div>
                        <button class="p-2 rounded-full text-text-secondary-light dark:text-text-secondary-dark hover:bg-background-light dark:hover:bg-background-dark/50">
                            <span class="material-symbols-outlined">notifications</span>
                        </button>
                        <div class="w-10 h-10 rounded-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/a-/ALV-UjXpS4a-m8F2Z_A_1_wZq2Z-Z2mZ2Z-Z2mZ2Z-Z2mZ2Z-Z2mZ2Y=s96-c')"></div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 bg-background-light dark:bg-background-dark px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
