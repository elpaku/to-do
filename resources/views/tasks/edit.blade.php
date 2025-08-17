<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edytuj Zadanie') }}: {{ $task->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- Podsumowanie błędów walidacji --}}
                    @if ($errors->any())
                        <div
                            class="mb-6 rounded-md border border-red-300 bg-red-50 p-4 text-red-800 dark:bg-red-900/30 dark:text-red-200 dark:border-red-700">
                            <ul class="list-disc pl-5 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formularz edycji zadania --}}
                    <form action="{{ route('tasks.update', $task) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Tytuł --}}
                            <div class="md:col-span-1">
                                <label for="title"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Tytuł') }}</label>
                                <input type="text" name="title" id="title" required
                                    value="{{ old('title', $task->title) }}"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Status (select) --}}
                            <div class="md:col-span-1">
                                <label for="status"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Status') }}</label>
                                <select name="status" id="status" required
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                                    <option value="to-do"
                                        {{ old('status', $task->status) == 'to-do' ? 'selected' : '' }}>
                                        {{ __('Do zrobienia') }}</option>
                                    <option value="in-progress"
                                        {{ old('status', $task->status) == 'in-progress' ? 'selected' : '' }}>
                                        {{ __('W trakcie') }}</option>
                                    <option value="done"
                                        {{ old('status', $task->status) == 'done' ? 'selected' : '' }}>
                                        {{ __('Ukończone') }}</option>
                                </select>
                                @error('status')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Opis --}}
                            <div class="md:col-span-2">
                                <label for="description"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Opis (opcjonalnie)') }}</label>
                                <textarea name="description" id="description" rows="4"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">{{ old('description', $task->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Data wykonania --}}
                            <div class="md:col-span-1">
                                <label for="due_date"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Data Wykonania (opcjonalnie)') }}</label>
                                <input type="date" name="due_date" id="due_date"
                                    value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                                @error('due_date')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Obserwator --}}
                            <div class="md:col-span-1">
                                <label for="observer_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Obserwator (opcjonalnie)') }}</label>
                                <select name="observer_id" id="observer_id"
                                    class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                                    <option value="">{{ __('Brak obserwatora') }}</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('observer_id', $task->observer_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('observer_id')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Akcje --}}
                        <div
                            class="mt-6 flex items-center justify-end gap-3 border-t border-gray-200 dark:border-gray-700 pt-4">
                            {{-- Wstecz: cofnięcie historii przeglądarki --}}
                            <button type="button" onclick="history.back()"
                                class="inline-flex items-center justify-center h-10 px-4 rounded-md bg-white text-gray-900 border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 dark:hover:bg-gray-600">
                                {{ __('Wstecz') }}
                            </button>

                            {{-- Anuluj: powrót do listy zadań --}}
                            <a href="{{ route('tasks.index') }}"
                                class="inline-flex items-center justify-center h-10 px-4 rounded-md bg-white text-gray-900 border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 dark:hover:bg-gray-600">
                                {{ __('Anuluj') }}
                            </a>

                            {{-- Zapis zmian --}}
                            <button type="submit"
                                class="inline-flex items-center justify-center h-10 px-4 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                {{ __('Zaktualizuj Zadanie') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
