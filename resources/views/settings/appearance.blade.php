<x-layouts.app>
    {{-- nawigacja --}}
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}"
            class="text-blue-600 dark:text-blue-400 hover:underline">{{ __('Pulpit') }}</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('settings.profile.edit') }}"
            class="text-blue-600 dark:text-blue-400 hover:underline">{{ __('Ustawienia') }}</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">{{ __('Wygląd') }}</span>
    </div>

    {{-- Tytuł strony --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Wygląd') }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">{{ __('Zaktualizuj ustawienia wyglądu swojego konta') }}</p>
    </div>

    <div class="p-6">
        <div class="flex flex-col md:flex-row gap-6">
            {{-- Sidebar --}}
            @include('settings.partials.navigation')

            {{-- Zawartość --}}
            <div class="flex-1">
                <div
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="p-6">
                        {{-- Wybór motywu  --}}
                        <div class="mb-4">
                            <label for="theme"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('Motyw') }}
                            </label>
                            <div class="inline-flex rounded-md shadow-sm" role="group"
                                aria-label="{{ __('Wybór motywu') }}">
                                <button type="button" data-theme="light"
                                    class="px-4 h-10 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-l-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                                    {{ __('Jasny') }}
                                </button>
                                <button type="button" data-theme="dark"
                                    class="px-4 h-10 text-sm font-medium text-gray-900 bg-white border-t border-b border-gray-200 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                                    {{ __('Ciemny') }}
                                </button>
                                <button type="button" data-theme="system"
                                    class="px-4 h-10 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-r-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                                    {{ __('Systemowy') }}
                                </button>
                            </div>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ __('Ustawienie zapisywane lokalnie w przeglądarce (localStorage).') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layouts.app>
