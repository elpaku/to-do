@props(['title' => __('Logowanie')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }} — {{ config('app.name', 'To-do') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    {{-- Vite (CSS/JS) --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <script>
        (function() {
            const KEY = 'theme';
            const root = document.documentElement;
            const prefersDark = () => window.matchMedia('(prefers-color-scheme: dark)').matches;

            function apply(theme) {
                if (theme === 'dark' || (theme === 'system' && prefersDark())) {
                    root.classList.add('dark');
                } else {
                    root.classList.remove('dark');
                }
            }

            function get() {
                try {
                    return localStorage.getItem(KEY) || 'system';
                } catch (_) {
                    return 'system';
                }
            }

            // Ustawienie motywu przed wyrenderowaniem body (żeby uniknąć migotania)
            apply(get());

            // Reaguj na zmianę systemowego motywu jeśli wybrano "system"
            try {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                    if (get() === 'system') apply('system');
                });
            } catch (e) {}
        })();
    </script>

</head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] min-h-screen antialiased">
    <header class="w-full">
        <div class="max-w-md mx-auto px-6 pt-8 pb-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="font-semibold text-xl text-blue-600 dark:text-blue-400">
                {{ config('app.name', 'To-do') }}
            </a>
            @if (Route::has('login'))
                <nav class="text-sm">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                            {{ __('Pulpit') }}
                        </a>
                    @else
                        @if (Route::has('register') && !request()->routeIs('register'))
                            <a href="{{ route('register') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                                {{ __('Utwórz konto') }}
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    {{-- Główna karta formularza --}}
    <main class="flex items-center justify-center px-6 pb-12">
        <div class="w-full max-w-md">
            <div
                class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </main>

    {{-- Stopka  --}}
    <footer class="py-6">
        <p class="text-center text-xs text-gray-500 dark:text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name', 'To-do') }}
        </p>
    </footer>
</body>

</html>
