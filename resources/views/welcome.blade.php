<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'To-do') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    {{-- Styles / Scripts --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body
    class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">

    {{-- Top nav (Login / Register / Dashboard) --}}
    <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="inline-block px-5 py-1.5 border text-[#1b1b18] dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm">
                        {{ __('Pulpit') }}
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm">
                        {{ __('Zaloguj się') }}
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="inline-block px-5 py-1.5 border text-[#1b1b18] dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm">
                            {{ __('Utwórz konto') }}
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-700 lg:grow">
        <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row gap-0 lg:gap-6">

            {{-- Left card: intro + actions --}}
            <div
                class="text-[13px] leading-[20px] flex-1 p-6 pb-12 lg:p-20 bg-white dark:bg-[#161615] shadow-[inset_0_0_0_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0_0_0_1px_#fffaed2d] rounded-bl-lg rounded-br-lg lg:rounded-lg">
                <h1 class="mb-1 text-2xl font-semibold">
                    {{ __('Witaj w') }} <span
                        class="text-blue-600 dark:text-blue-400">{{ config('app.name', 'To-do') }}</span>
                </h1>
                <p class="mb-4 text-[#706f6c] dark:text-[#A1A09A]">
                    {{ __('Prosty panel do zarządzania zadaniami: widok tabela/karty, filtrowanie, statusy i tryb ciemny.') }}
                </p>

                {{-- Szybkie akcje --}}
                <div class="flex flex-wrap gap-3 mb-6">
                    @auth
                        <a href="{{ route('tasks.index') }}"
                            class="inline-block px-5 py-2 bg-[#1b1b18] text-white dark:bg-white dark:text-[#1C1C1A] rounded-sm border border-black dark:border-white hover:opacity-90">
                            {{ __('Przejdź do zadań') }}
                        </a>
                        <a href="{{ route('tasks.create') }}"
                            class="inline-block px-5 py-2 border border-[#1b1b18] dark:border-[#EDEDEC] rounded-sm hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-[#1C1C1A]">
                            {{ __('Dodaj nowe zadanie') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-block px-5 py-2 bg-[#1b1b18] text-white rounded-sm border border-black hover:opacity-90">
                            {{ __('Zaloguj się') }}
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="inline-block px-5 py-2 border border-[#1b1b18] dark:border-[#EDEDEC] rounded-sm hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-[#1C1C1A]">
                                {{ __('Utwórz konto') }}
                            </a>
                        @endif
                    @endauth
                </div>

                {{-- "Funkcjonalności" --}}
                <h2 class="mb-2 font-medium">{{ __('Funkcjonalności') }}</h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                    <li class="flex items-start gap-3">
                        <span
                            class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                            <svg class="h-3.5 w-3.5 text-blue-600 dark:text-blue-300" viewBox="0 0 24 24"
                                fill="none">
                                <path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span>{{ __('Widok tabeli lub kart + szybkie filtrowanie (status, wyszukiwarka).') }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span
                            class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-green-100 dark:bg-green-900">
                            <svg class="h-3.5 w-3.5 text-green-600 dark:text-green-300" viewBox="0 0 24 24"
                                fill="none">
                                <path d="M12 6v12M6 12h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span>{{ __('Dodawanie, edycja i podgląd zadań z poziomu kart/tabeli.') }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span
                            class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-yellow-100 dark:bg-yellow-900">
                            <svg class="h-3.5 w-3.5 text-yellow-600 dark:text-yellow-300" viewBox="0 0 24 24"
                                fill="none">
                                <path d="M12 3v18M4.5 7.5h15M4.5 16.5h15" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>
                        </span>
                        <span>{{ __('Statusy: to-do / in-progress / done z licznikami.') }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span
                            class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-purple-100 dark:bg-purple-900">
                            <svg class="h-3.5 w-3.5 text-purple-600 dark:text-purple-300" viewBox="0 0 24 24"
                                fill="none">
                                <path d="M4 6h16M4 12h10M4 18h7" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>
                        </span>
                        <span>{{ __('Tryb jasny/ciemny oraz motyw systemowy.') }}</span>
                    </li>
                </ul>
                <li class="flex items-start gap-3">
                    <span
                        class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-indigo-100 dark:bg-indigo-900">
                        <svg class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-300" viewBox="0 0 24 24"
                            fill="none">
                            <path d="M4 6h16M4 12h10M4 18h7" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                    </span>
                    <span>{{ __('API endpoint dla zadań (GET /api/tasks) + możliwość generowania tokenu w ustawieniach i podgląd w zewnętrznym oknie.') }}</span>

                </li>
                <li class="flex items-start gap-3">
                    <a href="{{ route('public.tasks') }}"
                        class="inline-block px-5 py-2 border border-[#1b1b18] dark:border-[#EDEDEC] rounded-sm hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-[#1C1C1A]">
                        {{ __('Podgląd API (wklej token)') }}
                    </a>
                </li>

                {{-- Przełącznik motywu --}}
                <div class=" py-2">
                    <h3 class="font-medium mb-2">{{ __('Motyw interfejsu') }}</h3>
                    <div class="inline-flex rounded-md shadow-sm" role="group" aria-label="{{ __('Wybór motywu') }}">
                        <button type="button" data-theme="light"
                            class="px-4 h-9 text-sm font-medium bg-white dark:bg-[#1f1f1f] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-l-md hover:bg-gray-100">
                            {{ __('Jasny') }}
                        </button>
                        <button type="button" data-theme="dark"
                            class="px-4 h-9 text-sm font-medium bg-white dark:bg-[#1f1f1f] border-t border-b border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-gray-100">
                            {{ __('Ciemny') }}
                        </button>
                        <button type="button" data-theme="system"
                            class="px-4 h-9 text-sm font-medium bg-white dark:bg-[#1f1f1f] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-r-md hover:bg-gray-100">
                            {{ __('Systemowy') }}
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        {{ __('Ustawienie zapisywane lokalnie w przeglądarce (localStorage).') }}
                    </p>
                </div>
            </div>
        </main>
    </div>

    @if (Route::has('login'))
        <div class="h-14.5 hidden lg:block"></div>
    @endif

    {{-- Logika motywu --}}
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

            function setTheme(theme) {
                try {
                    localStorage.setItem(KEY, theme);
                } catch (_) {}
                apply(theme);
                highlight(theme);
            }

            function getTheme() {
                try {
                    return localStorage.getItem(KEY) || 'system';
                } catch (_) {
                    return 'system';
                }
            }

            function highlight(theme) {
                document.querySelectorAll('[data-theme]').forEach(btn => {
                    const active = btn.getAttribute('data-theme') === theme;
                    btn.classList.toggle('ring-2', active);
                    btn.classList.toggle('ring-blue-500', active);
                    btn.classList.toggle('border-blue-500', active);
                });
            }
            const current = getTheme();
            apply(current);
            highlight(current);
            document.querySelectorAll('[data-theme]').forEach(btn => {
                btn.addEventListener('click', () => setTheme(btn.getAttribute('data-theme')));
            });
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                if (getTheme() === 'system') apply('system');
            });
        })();
    </script>
</body>

</html>
