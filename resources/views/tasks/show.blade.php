<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Szczegóły Zadania') }}: {{ $task->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-6">

                    {{-- Tytuł --}}
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Tytuł') }}</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ $task->title }}
                        </p>
                    </div>

                    {{-- Opis --}}
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Opis') }}</h3>
                        <p class="mt-1 text-gray-900 dark:text-gray-100 whitespace-pre-line">
                            {{ $task->description ?: __('Brak opisu') }}
                        </p>
                    </div>

                    {{-- Status --}}
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Status') }}</h3>
                        <p
                            class="mt-1 inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if ($task->status === 'to-do') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                            @elseif($task->status === 'in-progress') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                            @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 @endif">
                            {{ __('statuses.' . $task->status) }}
                        </p>
                    </div>

                    {{-- Data wykonania --}}
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Data Wykonania') }}</h3>
                        <p class="mt-1 text-gray-900 dark:text-gray-100">
                            {{ $task->due_date ? $task->due_date->format('d.m.Y') : __('Brak daty') }}
                        </p>
                    </div>

                    {{-- Obserwator --}}
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Obserwator') }}</h3>
                        <p class="mt-1 text-gray-900 dark:text-gray-100">
                            {{ $task->observer ? $task->observer->name . ' (' . $task->observer->email . ')' : __('Brak obserwatora') }}
                        </p>
                    </div>

                    {{-- Daty systemowe --}}
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Utworzono') }}</h3>
                            <p class="mt-1 text-gray-900 dark:text-gray-100">
                                {{ $task->created_at->format('d.m.Y H:i') }}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                {{ __('Ostatnia aktualizacja') }}</h3>
                            <p class="mt-1 text-gray-900 dark:text-gray-100">
                                {{ $task->updated_at->format('d.m.Y H:i') }}
                            </p>
                        </div>
                    </div>

                    {{-- Akcje --}}
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-4">
                        <button type="button" onclick="history.back()"
                            class="inline-flex items-center justify-center h-10 px-4 rounded-md bg-white text-gray-900 border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 dark:hover:bg-gray-600">
                            {{ __('Wstecz') }}
                        </button>

                        @if (Auth::id() === $task->user_id)
                            <a href="{{ route('tasks.edit', $task) }}"
                                class="inline-flex items-center justify-center h-10 px-4 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                {{ __('Edytuj') }}
                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
