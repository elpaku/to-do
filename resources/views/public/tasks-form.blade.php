<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Zewnętrzny podgląd zadań') }} — {{ config('app.name', 'To-do') }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 antialiased">
    <main class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">{{ __('Zewnętrzny podgląd zadań') }}</h1>

        <form method="GET" action="{{ route('public.tasks') }}" class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Token') }}</label>
            <div class="flex gap-2">
                <input type="text" name="token" value="{{ old('token', $token) }}"
                    class="flex-1 rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 py-2 px-3 text-sm"
                    placeholder="{{ __('Wklej token...') }}">
                <button type="submit"
                    class="px-4 h-10 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    {{ __('Pokaż zadania') }}
                </button>
            </div>
            @isset($error)
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $error }}</p>
            @endisset
        </form>

        @if ($owner)
            <div class="mb-4 text-sm text-gray-700 dark:text-gray-300">
                {{ __('Właściciel tokenu:') }}
                <span class="font-medium">{{ $owner->name }} ({{ $owner->email }})</span>
            </div>

            <div
                class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full table-auto divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th
                                    class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    {{ __('Tytuł') }}</th>
                                <th
                                    class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    {{ __('Opis') }}</th>
                                <th
                                    class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    {{ __('Status') }}</th>
                                <th
                                    class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    {{ __('Termin') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($tasks as $task)
                                <tr>
                                    <td class="px-4 py-2">{{ $task->title }}</td>
                                    <td class="px-4 py-2">
                                        {{ \Illuminate\Support\Str::limit($task->description, 120, '…') }}</td>
                                    <td class="px-4 py-2">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            @if ($task->status == 'to-do') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                                            @elseif($task->status == 'in-progress') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300
                                            @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300 @endif">
                                            {{ $task->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ $task->due_date ? $task->due_date->format('Y-m-d') : __('Brak') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="px-4 py-4 text-center text-sm text-gray-500 dark:text-gray-300">
                                        {{ __('Brak zadań do wyświetlenia.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </main>
</body>

</html>
