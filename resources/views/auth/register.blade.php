<x-layouts.auth :title="__('Rejestracja')">
    <div class="mb-3">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Załóż konto') }}</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('Uzupełnij dane, aby utworzyć konto.') }}</p>
    </div>

    {{-- Formularz rejestracji --}}
    <form method="POST" action="{{ route('register') }}" class="space-y-3">
        @csrf

        {{-- Imię i nazwisko --}}
        <div>
            <x-forms.input label="{{ __('Imię i nazwisko') }}" name="name" type="text"
                placeholder="{{ __('Jan Kowalski') }}" />
        </div>

        {{-- E-mail --}}
        <div>
            <x-forms.input label="{{ __('E-mail') }}" name="email" type="email" placeholder="twoj@email.com" />
        </div>

        {{-- Hasło --}}
        <div>
            <x-forms.input label="{{ __('Hasło') }}" name="password" type="password" placeholder="••••••••" />
        </div>

        {{-- Potwierdź hasło --}}
        <div>
            <x-forms.input label="{{ __('Potwierdź hasło') }}" name="password_confirmation" type="password"
                placeholder="••••••••" />
        </div>

        {{-- Utwórz konto --}}
        <x-button type="primary" class="w-full">
            {{ __('Utwórz konto') }}
        </x-button>
    </form>

    {{-- Logowanie --}}
    <div class="text-center mt-6">
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ __('Masz już konto?') }}
            <a href="{{ route('login') }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">
                {{ __('Zaloguj się') }}
            </a>
        </p>
    </div>
</x-layouts.auth>
