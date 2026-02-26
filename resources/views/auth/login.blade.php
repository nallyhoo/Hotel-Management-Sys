<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HotelAdmin - Login</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#f27f0d",
                        "background-light": "#f8f7f5",
                        "background-dark": "#221910",
                        "surface-light": "#ffffff",
                        "surface-dark": "#2d241b",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "2xl": "1rem", "full": "9999px" },
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display min-h-screen flex flex-col text-slate-900 dark:text-slate-100">
    <div class="flex flex-1 w-full h-screen overflow-hidden">
        <!-- Left Side - Image/Branding -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-surface-dark overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center opacity-80 mix-blend-overlay" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDuAPk4jEhKJq778unA27ujYDByPFJwGOzr5gSfrU1zVjT9qABTkelupPn4i_EidK1M_RL7Js0ccsyV7AGm94d_nHN1ZwbnNSGY10x2tRb5PKn3OskO_spqyG087GlDKwyco2gBHZ3Fasa9kg-zwu1DGWfZm5poVAceC_SgrjmpboXaaVsGZoJKeEkmQf99TDu5yjjlcQqilAK-9U5ZfaNlhUFt25ZEup8wyMhbCYrkpRl73rjz8vKfpP8DEWArMrO3k1xcNEap7Yc');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
            <div class="relative z-10 flex flex-col justify-between p-12 w-full h-full text-white">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-primary rounded-lg">
                        <span class="material-symbols-outlined text-white" style="font-size: 24px;">apartment</span>
                    </div>
                    <span class="text-xl font-bold tracking-tight">HotelAdmin</span>
                </div>
                <div class="max-w-md">
                    <h2 class="text-4xl font-bold mb-4 leading-tight">Elevate your guest experience.</h2>
                    <p class="text-white/80 text-lg leading-relaxed">Manage bookings, staff, and operations seamlessly from one centralized dashboard.</p>
                </div>
                <div class="flex items-center gap-4 text-sm text-white/60">
                    <span>© 2024 HotelAdmin Inc.</span>
                    <a class="hover:text-white transition-colors" href="#">Privacy Policy</a>
                    <a class="hover:text-white transition-colors" href="#">Terms of Service</a>
                </div>
            </div>
        </div>
        <!-- Right Side - Login Form -->
        <div class="flex-1 flex flex-col justify-center items-center p-6 lg:p-24 bg-background-light dark:bg-background-dark overflow-y-auto">
            <div class="w-full max-w-[420px] mx-auto flex flex-col gap-8">
                <!-- Mobile Header Logo (Only visible on small screens) -->
                <div class="lg:hidden flex items-center gap-2 mb-4 text-slate-900 dark:text-white">
                    <div class="p-2 bg-primary rounded-lg text-white">
                        <span class="material-symbols-outlined" style="font-size: 24px;">apartment</span>
                    </div>
                    <span class="text-xl font-bold">HotelAdmin</span>
                </div>
                <!-- Header Text -->
                <div class="flex flex-col gap-2">
                    <h1 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Welcome back</h1>
                    <p class="text-slate-500 dark:text-slate-400">Please enter your details to sign in.</p>
                </div>
                <!-- Form -->
                <form class="flex flex-col gap-5" method="POST" action="{{ route('login') }}">
                    @csrf
                    <!-- Username Field -->
                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-200" for="username">
                            Username or Staff ID
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500">
                                <span class="material-symbols-outlined text-[20px]">person</span>
                            </span>
                            <input class="w-full h-12 pl-11 pr-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-surface-dark text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all text-sm font-medium" id="username" name="username" placeholder="Enter your username" type="text" required autofocus />
                        </div>
                    </div>
                    <!-- Password Field -->
                    <div class="flex flex-col gap-1.5">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-200" for="password">
                            Password
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500">
                                <span class="material-symbols-outlined text-[20px]">lock</span>
                            </span>
                            <input class="w-full h-12 pl-11 pr-4 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-surface-dark text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all text-sm font-medium" id="password" name="password" placeholder="••••••••" type="password" required />
                        </div>
                    </div>
                    <!-- Actions Row -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary/50 transition-colors" type="checkbox" name="remember" />
                            <span class="text-sm font-medium text-slate-600 dark:text-slate-400 group-hover:text-slate-900 dark:group-hover:text-slate-200 transition-colors">Remember me</span>
                        </label>
                        <a class="text-sm font-bold text-primary hover:text-primary/80 transition-colors" href="#">Forgot password?</a>
                    </div>
                    <!-- Submit Button -->
                    <button class="h-12 w-full bg-primary hover:bg-primary/90 text-white font-bold rounded-lg shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2 mt-2 group" type="submit">
                        <span>Sign in</span>
                        <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                    </button>
                </form>
                <!-- Footer / Sign Up Prompt -->
                <div class="text-center mt-4">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Don't have an account?
                        <a class="font-bold text-primary hover:text-primary/80 transition-colors" href="#">Contact Admin</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>