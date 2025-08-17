<x-layouts.app>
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
        <span class="text-gray-500 dark:text-gray-400">{{ __('Hasło') }}</span>
    </div>

    {{-- Tytuł --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Zmień hasło') }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            {{ __('Upewnij się, że używasz długiego, losowego hasła dla bezpieczeństwa konta.') }}
        </p>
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
                        <form class="max-w-md mb-10" action="{{ route('settings.password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <x-forms.input label="{{ __('Obecne hasło') }}" name="current_password"
                                    type="password" />
                            </div>

                            <div class="mb-6">
                                <x-forms.input label="{{ __('Nowe hasło') }}" name="password" type="password" />
                            </div>

                            <div class="mb-6">
                                <x-forms.input label="{{ __('Potwierdź hasło') }}" name="password_confirmation"
                                    type="password" />
                            </div>

                            <div>
                                <x-button type="primary">{{ __('Zmień hasło') }}</x-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
