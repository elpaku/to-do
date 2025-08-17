<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Moje Zadania') }}
        </h2>
    </x-slot>

    @php
        // Stan filtrów/widoku
        $currentView = request()->query('view', 'table');
        $searchValue = request('search', '');
        $statusValue = request('status', '');

        // Licznik wyników (paginacja lub kolekcja)
        $totalCount = method_exists($tasks, 'total') ? $tasks->total() : (is_countable($tasks) ? count($tasks) : 0);

        // Klasy wielokrotnego użycia
        $btnPrimary =
            'inline-flex items-center justify-center h-10 px-4 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500';

        $viewBase = 'inline-flex w-10 h-10 items-center justify-center border rounded-md';
        $viewActive = 'bg-blue-600 text-white border-blue-600 dark:bg-blue-700 dark:text-gray-100 dark:border-blue-700';
        $viewInactive =
            'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600';

        $cardBase = 'bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 border cursor-pointer select-none transition';
        $cardActive = 'border-blue-600 ring-2 ring-blue-200 dark:ring-blue-800';
        $cardInactive = 'border-gray-200 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600';
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Nagłówek strony --}}
            <div class="mb-4">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Panel zadań') }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">{{ __('Przegląd i zarządzanie zadaniami') }}</p>
            </div>

            {{-- Filtry (karty statystyk + pasek akcji) --}}
            <form action="{{ route('tasks.index') }}" method="GET" id="filtersForm" class="space-y-4 mb-6">
                <input type="hidden" name="view" value="{{ $currentView }}">
                <input type="hidden" name="status" id="statusHidden" value="{{ $statusValue }}">

                {{-- Wiersz 1: klikane karty statystyk jako filtr --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <button type="button"
                        class="{{ $cardBase }} {{ $statusValue === '' ? $cardActive : $cardInactive }}"
                        onclick="setStatusAndSubmit('')" aria-pressed="{{ $statusValue === '' ? 'true' : 'false' }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                    {{ __('Wszystkie zadania') }}</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $totalTasks }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center mt-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                    {{ __('Liczba wszystkich zadań (Twoich i obserwowanych)') }}
                                </p>
                            </div>
                            <div class="bg-blue-100 dark:bg-blue-900 text-blue-500 dark:text-blue-300 p-3 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m7 0V5a2 2 0 012-2h2a2 2 0 012 2v2M7 11v-2a2 2 0 012-2h2a2 2 0 012 2v2" />
                                </svg>
                            </div>
                        </div>
                    </button>

                    <button type="button"
                        class="{{ $cardBase }} {{ $statusValue === 'to-do' ? $cardActive : $cardInactive }}"
                        onclick="setStatusAndSubmit('to-do')"
                        aria-pressed="{{ $statusValue === 'to-do' ? 'true' : 'false' }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                    {{ __('Do zrobienia') }}</p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $tasksToDo }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center mt-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ __('Zadania ze statusem "to-do"') }}
                                </p>
                            </div>
                            <div class="bg-red-100 dark:bg-red-900 text-red-500 dark:text-red-300 p-3 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                        </div>
                    </button>

                    <button type="button"
                        class="{{ $cardBase }} {{ $statusValue === 'in-progress' ? $cardActive : $cardInactive }}"
                        onclick="setStatusAndSubmit('in-progress')"
                        aria-pressed="{{ $statusValue === 'in-progress' ? 'true' : 'false' }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('W trakcie') }}
                                </p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">
                                    {{ $tasksInProgress }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center mt-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    {{ __('Zadania ze statusem "in-progress"') }}
                                </p>
                            </div>
                            <div
                                class="bg-yellow-100 dark:bg-yellow-900 text-yellow-500 dark:text-yellow-300 p-3 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6V4m0 2a2 2 0 00-2 2v4a2 2 0 002 2m0-6V4m0 6v4m0 0a2 2 0 01-2 2h-4a2 2 0 01-2-2v-4a2 2 0 012-2h4a2 2 0 012 2v4z" />
                                </svg>
                            </div>
                        </div>
                    </button>

                    <button type="button"
                        class="{{ $cardBase }} {{ $statusValue === 'done' ? $cardActive : $cardInactive }}"
                        onclick="setStatusAndSubmit('done')"
                        aria-pressed="{{ $statusValue === 'done' ? 'true' : 'false' }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Ukończone') }}
                                </p>
                                <p class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-1">
                                    {{ $tasksDone }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center mt-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ __('Zadania ze statusem "done"') }}
                                </p>
                            </div>
                            <div
                                class="bg-green-100 dark:bg-green-900 text-green-500 dark:text-green-300 p-3 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </div>
                    </button>
                </div>

                {{-- Wiersz 2: wyszukiwanie + akcje + przełączanie widoku --}}
                <div class="flex flex-col md:flex-row md:items-center md:flex-wrap gap-4 py-3">
                    <a href="{{ route('tasks.create') }}" class="{{ $btnPrimary }}">
                        {{ __('Dodaj Nowe Zadanie') }}
                    </a>

                    <div class="flex items-center gap-2 flex-1 min-w-[240px]">
                        <label class="sr-only" for="search">{{ __('Szukaj po tytule/opisie...') }}</label>
                        <input type="text" name="search" id="search"
                            placeholder="{{ __('Szukaj po tytule/opisie...') }}" value="{{ $searchValue }}"
                            class="flex-1 rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 py-2 px-3 text-sm">
                        <span
                            class="inline-flex ml-3 items-center justify-center px-2 h-7 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-300 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600">
                            {{ $totalCount }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="{{ $btnPrimary }}">{{ __('Filtruj') }}</button>
                        <a href="{{ route('tasks.index', ['view' => $currentView]) }}"
                            class="inline-flex items-center justify-center h-10 px-4 rounded-md bg-white text-gray-900 border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 dark:hover:bg-gray-600">
                            {{ __('Wyczyść') }}
                        </a>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ request()->fullUrlWithQuery([
                            'view' => 'table',
                            'page' => null,
                            'search' => $searchValue !== '' ? $searchValue : null,
                            'status' => $statusValue !== '' ? $statusValue : null,
                        ]) }}"
                            class="{{ $viewBase }} {{ $currentView === 'table' ? $viewActive : $viewInactive }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span class="sr-only">{{ __('Widok Tabeli') }}</span>
                        </a>

                        <a href="{{ request()->fullUrlWithQuery([
                            'view' => 'cards',
                            'page' => null,
                            'search' => $searchValue !== '' ? $searchValue : null,
                            'status' => $statusValue !== '' ? $statusValue : null,
                        ]) }}"
                            class="{{ $viewBase }} {{ $currentView === 'cards' ? $viewActive : $viewInactive }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span class="sr-only">{{ __('Widok Kart') }}</span>
                        </a>
                    </div>
                </div>
            </form>

            {{-- Wiadomości flash --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 dark:bg-green-800 dark:text-green-100"
                    role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 dark:bg-red-800 dark:text-red-100"
                    role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            {{-- Lista zadań --}}
            @if ($currentView === 'table')
                {{-- Tabela (ukryta na mobile) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full table-auto divide-y divide-gray-200 dark:divide-gray-700">
                        <colgroup>
                            <col style="width:20%">
                            <col style="width:30%">
                            <col style="width:12%">
                            <col style="width:12%">
                            <col style="width:12%">
                            <col style="width:8%">
                            <col style="width:6%">
                        </colgroup>
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('Tytuł') }}</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('Opis') }}</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('Status') }}</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('Data Wykonania') }}</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('Właściciel') }}</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('Obserwator') }}</th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    {{ __('Akcje') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($tasks as $task)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{-- Tytuł jako link do show --}}
                                        <a href="{{ route('tasks.show', $task) }}"
                                            class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-400">
                                            {{ $task->title }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900 dark:text-gray-100">
                                            {{ Str::limit($task->description, 80, '...') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if ($task->status == 'to-do') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                                            @elseif($task->status == 'in-progress') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                                            @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300 @endif">
                                            {{ $task->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        {{ $task->due_date ? $task->due_date->format('Y-m-d') : __('Brak daty') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        {{ $task->user->name }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        {{ $task->observer ? $task->observer->name : __('Brak') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                        {{-- Zawsze dostępny podgląd (show) --}}
                                        <a href="{{ route('tasks.show', $task) }}"
                                            class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 mr-3">
                                            {{ __('Szczegóły') }}
                                        </a>

                                        @if (Auth::check() && Auth::user()->id === $task->user_id)
                                            <a href="{{ route('tasks.edit', $task) }}"
                                                class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-600 mr-3">
                                                {{ __('Edytuj') }}
                                            </a>
                                            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('{{ __('Czy na pewno chcesz usunąć to zadanie?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-600">
                                                    {{ __('Usuń') }}
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7"
                                        class="px-4 py-4 text-center text-sm text-gray-500 dark:text-gray-300">
                                        {{ __('Brak zadań do wyświetlenia.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="sm:hidden text-sm text-gray-600 dark:text-gray-300">
                    {{ __('Widok tabeli jest niedostępny na urządzeniach mobilnych. Przełączono na widok kart.') }}
                </div>
            @else
                {{-- Karty: 3 kolumny na lg/xl --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-6">
                    @forelse ($tasks as $task)
                        <div
                            class="bg-white dark:bg-gray-800 rounded-md shadow-sm p-6 border border-gray-200 dark:border-gray-700 flex flex-col justify-between">
                            <div>
                                {{-- Tytuł jako link do show --}}
                                <h3 class="text-xl font-semibold mb-2">
                                    <a href="{{ route('tasks.show', $task) }}"
                                        class="text-gray-800 dark:text-gray-100 hover:underline">
                                        {{ $task->title }}
                                    </a>
                                </h3>

                                <p class="text-gray-600 dark:text-gray-300 text-sm mb-3">
                                    {{ Str::limit($task->description, 150, '...') }}
                                </p>

                                <div class="flex flex-wrap items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    <span
                                        class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full mr-2
                                        @if ($task->status == 'to-do') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                                        @elseif($task->status == 'in-progress') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                                        @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300 @endif">
                                        {{ $task->status }}
                                    </span>
                                    @if ($task->due_date)
                                        <span class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 mr-1 text-gray-500 dark:text-gray-400" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h.01M7 16h.01M17 16h.01M21 12v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3m18 0V9a2 2 0 00-2-2H5a2 2 0 00-2 2v3m18 0H3" />
                                            </svg>
                                            {{ $task->due_date->format('Y-m-d') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    {{ __('Właściciel') }}:
                                    <span
                                        class="font-medium text-gray-700 dark:text-gray-200">{{ $task->user->name }}</span>
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                    {{ __('Obserwator') }}:
                                    <span
                                        class="font-medium text-gray-700 dark:text-gray-200">{{ $task->observer ? $task->observer->name : __('Brak') }}</span>
                                </div>
                            </div>

                            <div class="flex justify-end mt-auto pt-4 border-t border-gray-200 dark:border-gray-700">
                                {{-- Zawsze dostępny podgląd (show) w kartach --}}
                                <a href="{{ route('tasks.show', $task) }}"
                                    class="px-3 py-1 bg-blue-500 text-white rounded-md text-xs hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 mr-2">
                                    {{ __('Szczegóły') }}
                                </a>

                                @if (Auth::check() && Auth::user()->id === $task->user_id)
                                    <a href="{{ route('tasks.edit', $task) }}"
                                        class="px-3 py-1 bg-indigo-500 text-white rounded-md text-xs hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 mr-2">
                                        {{ __('Edytuj') }}
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('{{ __('Czy na pewno chcesz usunąć to zadanie?') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1 bg-red-500 text-white rounded-md text-xs hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                            {{ __('Usuń') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div
                            class="col-span-full bg-white dark:bg-gray-800 rounded-md shadow-sm p-6 text-center text-gray-500 dark:text-gray-300">
                            {{ __('Brak zadań do wyświetlenia.') }}
                        </div>
                    @endforelse
                </div>
            @endif

            {{-- Paginacja --}}
            <div class="mt-6">
                {{ $tasks->appends(request()->except('page') + ['view' => $currentView])->links() }}
            </div>

        </div>
    </div>

    {{-- Zachowanie: wymuś karty na mobile; obsługa klików kart statusu --}}
    <script>
        (function() {
            const isMobile = () => window.matchMedia('(max-width: 767.98px)').matches;
            const params = new URLSearchParams(window.location.search);
            const view = params.get('view') || 'table';
            if (isMobile() && view === 'table') {
                params.set('view', 'cards');
                window.location.search = params.toString();
            }
        })();

        function setStatusAndSubmit(value) {
            const input = document.getElementById('statusHidden');
            if (input) input.value = value;
            document.getElementById('filtersForm').submit();
        }
    </script>
</x-layouts.app>
