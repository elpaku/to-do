<x-layouts.auth :title="__('Logowanie')">
    <div class="mb-3">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Zaloguj się do konta') }}</h1>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('Wprowadź dane logowania, aby kontynuować.') }}
        </p>
    </div>

    {{-- Komunikaty sesji (np. status po resetowaniu hasła) --}}
    @if (session('status'))
        <div class="mb-4 text-sm text-green-700 dark:text-green-300">
            {{ session('status') }}
        </div>
    @endif

    {{-- Formularz logowania --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-3">
        @csrf

        {{-- E-mail --}}
        <div>
            <x-forms.input label="{{ __('E-mail') }}" name="email" type="email" placeholder="twoj@email.com" />
        </div>

        {{-- Hasło + akcje --}}
        <div>
            <x-forms.input label="{{ __('Hasło') }}" name="password" type="password" placeholder="••••••••" />

            <div class="flex items-center justify-between mt-2">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-xs text-blue-600 dark:text-blue-400 hover:underline">
                        {{ __('Nie pamiętasz hasła?') }}
                    </a>
                @endif
                <x-forms.checkbox label="{{ __('Zapamiętaj mnie') }}" name="remember" />
            </div>
        </div>

        {{-- Zaloguj --}}
        <x-button type="primary" class="w-full">
            {{ __('Zaloguj się') }}
        </x-button>
    </form>

    {{-- Rejestracja --}}
    @if (Route::has('register'))
        <div class="text-center mt-6">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('Nie masz konta?') }}
                <a href="{{ route('register') }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">
                    {{ __('Zarejestruj się') }}
                </a>
            </p>
        </div>
    @endif
</x-layouts.auth>
