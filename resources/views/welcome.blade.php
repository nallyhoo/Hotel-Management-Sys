<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-background-light dark:bg-background-dark text-text-main dark:text-text-light font-sans">

<div class="relative min-h-screen flex flex-col items-center justify-center">

    <div class="fixed top-0 right-0 p-6">
        @if (Route::has('login'))
            <nav class="flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}">
                        <x-button>
                            Dashboard
                        </x-button>
                    </a>
                @else
                    <a href="{{ route('login') }}">
                        <x-button variant="secondary">
                            Log in
                        </x-button>
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">
                            <x-button>
                                Register
                            </x-button>
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </div>

    <div class="text-center">
        <div class="mb-4">
            <span class="text-7xl font-extrabold text-primary">HotelAdmin</span>
        </div>
        <p class="text-2xl text-text-sub max-w-2xl mx-auto">
            The ultimate solution for modern hotel management. Streamline your operations, delight your guests, and unlock your property's full potential.
        </p>
    </div>

    <div class="absolute bottom-0 left-0 right-0 p-6 text-center text-sm text-text-sub">
        &copy; {{ date('Y') }} HotelAdmin. All rights reserved.
    </div>

</div>

</body>
</html>
