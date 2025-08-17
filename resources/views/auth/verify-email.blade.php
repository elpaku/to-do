<x-layouts.auth :title="__('Weryfikacja e-mail')">
    <!-- Karta: Weryfikacja e-mail -->
    <div
        class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Zweryfikuj swój adres e-mail') }}
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">
                    {{ __('Zanim przejdziesz dalej, sprawdź skrzynkę pocztową i kliknij link weryfikacyjny.') }}<br>
                    {{ __('Jeśli nie otrzymałeś wiadomości, możesz poprosić o wysłanie kolejnej.') }}
                </p>
            </div>

            {{-- Komunikat o wysłaniu nowego linku --}}
            @if (session('status') === 'verification-link-sent')
                <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                    {{ __('Nowy link weryfikacyjny został wysłany na podany adres e-mail.') }}
                </div>
            @endif

            {{-- Wyślij ponownie link weryfikacyjny --}}
            <form method="POST" action="{{ route('verification.store') }}" class="space-y-4">
                @csrf
                <x-button type="primary" buttonType="submit" class="w-full">
                    {{ __('Wyślij ponownie link weryfikacyjny') }}
                </x-button>
            </form>

            {{-- Wyloguj --}}
            <div class="text-center mt-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">
                        {{ __('Wyloguj się') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.auth>
