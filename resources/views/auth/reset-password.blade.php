<x-layouts.auth :title="__('Resetowanie hasła')">
    <!-- Karta: Resetowanie hasła -->
    <div
        class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Resetowanie hasła') }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">
                    {{ __('Wpisz swój e-mail oraz nowe hasło.') }}
                </p>
            </div>

            {{-- Formularz resetu hasła --}}
            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ request()->route('token') }}">

                {{-- E-mail --}}
                <div>
                    <x-forms.input name="email" type="email" label="{{ __('E-mail') }}"
                        value="{{ old('email', request('email')) }}" placeholder="twoj@email.com" />
                </div>

                {{-- Hasło --}}
                <div>
                    <x-forms.input name="password" type="password" label="{{ __('Nowe hasło') }}"
                        placeholder="••••••••" />
                </div>

                {{-- Potwierdź hasło --}}
                <div>
                    <x-forms.input name="password_confirmation" type="password" label="{{ __('Potwierdź hasło') }}"
                        placeholder="••••••••" />
                </div>

                {{-- Zresetuj --}}
                <x-button type="primary" buttonType="submit" class="w-full">
                    {{ __('Resetuj hasło') }}
                </x-button>
            </form>

            {{-- Powrót do logowania --}}
            <div class="text-center mt-6">
                <a href="{{ route('login') }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">
                    {{ __('Wróć do logowania') }}
                </a>
            </div>
        </div>
    </div>
</x-layouts.auth>
