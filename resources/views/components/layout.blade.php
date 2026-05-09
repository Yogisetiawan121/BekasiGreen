<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Bekasi Green' }}</title>
    <meta name="description" content="Bekasi Green - Sustainable Urban Living">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    {{-- Apply dark mode before page paint to prevent flash --}}
    <script>
        (function() {
            const theme = localStorage.getItem('bg-theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased min-h-screen flex flex-col">
    <header class="bg-white dark:bg-gray-900 sticky top-0 z-50 border-b border-gray-100 dark:border-gray-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-green-800 dark:text-green-400 tracking-tight">BEKASI GREEN</a>
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400' : 'text-gray-600 dark:text-gray-300 hover:text-green-700 dark:hover:text-green-400' }} inline-flex items-center px-1 pt-1 text-sm font-medium transition-colors">Explore</a>
                    <a href="{{ route('how-it-works') }}" class="{{ request()->routeIs('how-it-works') ? 'text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400' : 'text-gray-600 dark:text-gray-300 hover:text-green-700 dark:hover:text-green-400' }} inline-flex items-center px-1 pt-1 text-sm font-medium transition-colors">How it Works</a>
                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400' : 'text-gray-600 dark:text-gray-300 hover:text-green-700 dark:hover:text-green-400' }} inline-flex items-center px-1 pt-1 text-sm font-medium transition-colors">Contact</a>
                </nav>
                <div class="flex items-center gap-3">
                    {{-- Dark Mode Toggle --}}
                    <button onclick="toggleDarkMode()" id="darkToggle" class="w-10 h-10 rounded-full flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors" title="Toggle dark mode">
                        {{-- Sun icon (shown in dark mode) --}}
                        <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        {{-- Moon icon (shown in light mode) --}}
                        <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>

                    @auth
                        <div class="flex items-center space-x-3">
                            <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=E5F2EB&color=0D6B22&size=40' }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-full border-2 border-green-200 dark:border-green-800">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 hidden sm:block">{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-gray-500 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 text-sm font-medium transition-colors ml-2">Logout</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="bg-green-700 hover:bg-green-800 dark:bg-green-600 dark:hover:bg-green-700 text-white px-6 py-2 rounded-full text-sm font-medium transition-all shadow-md hover:shadow-lg">Sign In</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        {{ $slot }}
    </main>

    <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 mt-auto pb-20 md:pb-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex justify-center md:justify-start mb-6 md:mb-0">
                    <div>
                        <span class="text-xl font-bold text-green-800 dark:text-green-400 block">Bekasi Green</span>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">&copy; 2026 Bekasi Green. Built for sustainable urban living.</p>
                    </div>
                </div>
                <div class="flex justify-center space-x-6 md:order-2 text-sm text-gray-500 dark:text-gray-400">
                    <a href="#" class="hover:text-green-700 dark:hover:text-green-400 transition-colors">About Us</a>
                    <a href="#" class="hover:text-green-700 dark:hover:text-green-400 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-green-700 dark:hover:text-green-400 transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    @if(!isset($hideMobileNav) || !$hideMobileNav)
    <!-- Mobile Navigation (Bottom) -->
    <nav class="md:hidden fixed bottom-0 w-full bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 z-50 flex justify-around items-center h-16 pb-safe">
        <a href="{{ route('explore') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('explore') ? 'text-green-700 dark:text-green-400' : 'text-gray-500 dark:text-gray-400 hover:text-green-700 dark:hover:text-green-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke-width="2"></circle>
                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" stroke-width="2"></polygon>
            </svg>
            <span class="text-xs font-medium">Explore</span>
        </a>
        <a href="{{ route('how-it-works') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('how-it-works') ? 'text-green-700 dark:text-green-400' : 'text-gray-500 dark:text-gray-400 hover:text-green-700 dark:hover:text-green-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-xs font-medium">How it Works</span>
        </a>
        <a href="{{ route('contact') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('contact') ? 'text-green-700 dark:text-green-400' : 'text-gray-500 dark:text-gray-400 hover:text-green-700 dark:hover:text-green-400' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span class="text-xs font-medium">Contact</span>
        </a>
    </nav>
    @endif

    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            html.classList.add('transitioning');
            html.classList.toggle('dark');
            localStorage.setItem('bg-theme', html.classList.contains('dark') ? 'dark' : 'light');
            setTimeout(() => html.classList.remove('transitioning'), 400);
        }
    </script>
</body>
</html>
