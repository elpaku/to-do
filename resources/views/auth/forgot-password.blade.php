<x-layouts.auth :title="__('Przypomnienie hasła')">
    <!-- Karta: Przypomnienie hasła -->
    <div
        class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Przypomnienie hasła') }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">
                    {{ __('Podaj adres e-mail, aby otrzymać link do resetowania hasła.') }}
                </p>
            </div>

            {{-- Status wysyłki linku --}}
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Formularz wysłania linku resetującego --}}
            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                {{-- E-mail --}}
                <div>
                    <x-forms.input name="email" type="email" label="{{ __('E-mail') }}"
                        placeholder="twoj@email.com" />
                </div>

                {{-- Wyślij link --}}
                <x-button type="primary" buttonType="submit" class="w-full">
                    {{ __('Wyślij link do resetowania hasła') }}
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
