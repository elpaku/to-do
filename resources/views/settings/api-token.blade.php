<x-layouts.app>
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}"
            class="text-blue-600 dark:text-blue-400 hover:underline">{{ __('Pulpit') }}</a>
        <svg class="h-4 w-4 mx-2 text-gray-400" viewBox="0 0 24 24" fill="none">
            <path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <a href="{{ route('settings.profile.edit') }}"
            class="text-blue-600 dark:text-blue-400 hover:underline">{{ __('Ustawienia') }}</a>
        <svg class="h-4 w-4 mx-2 text-gray-400" viewBox="0 0 24 24" fill="none">
            <path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">{{ __('Token API') }}</span>
    </div>

    {{-- tytuł --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ __('Token API') }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
            {{ __('Wygeneruj lub zresetuj swój token dostępu. Token jest widoczny tylko w momencie utworzenia - skopiuj go i przechowuj bezpiecznie.') }}
        </p>
    </div>

    <div class="p-6">
        <div class="flex flex-col md:flex-row gap-6">
            @include('settings.partials.navigation')

            <div class="flex-1">
                <div
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
                    <div class="p-6">
                        {{-- przycisk: generuj / resetuj --}}
                        <form method="POST" action="{{ route('settings.api_token.refresh') }}" class="mb-6">
                            @csrf
                            <button type="submit"
                                class="px-4 h-10 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                {{ __('Wygeneruj / Zresetuj token') }}
                            </button>
                        </form>

                        {{-- nowy token (plaintext) + link do zewnętrznego widoku --}}
                        @if ($newToken)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ __('Twój nowy token') }}
                                </label>
                                <div class="flex items-center gap-2">
                                    <input type="text" id="api-token" readonly value="{{ $newToken }}"
                                        class="flex-1 rounded-md shadow-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 py-2 px-3 text-sm">
                                    <button type="button" id="copy-token"
                                        class="px-3 h-10 rounded-md bg-gray-700 text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                        {{ __('Kopiuj') }}
                                    </button>
                                </div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    {{ __('Uwaga: po odświeżeniu strony nie będzie możliwości ponownego podglądu tokenu.') }}
                                </p>
                            </div>

                            {{-- link do zewnętrznego widoku z prefill tokenem --}}
                            <div class="mt-4">
                                <p class="text-sm text-gray-700 dark:text-gray-300 mb-1">
                                    {{ __('Szybki podgląd zadań z tokenem:') }}</p>
                                <a href="{{ route('public.tasks', ['token' => $newToken]) }}"
                                    class="inline-flex items-center px-3 h-9 rounded-md bg-green-600 text-white text-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    {{ __('Otwórz zewnętrzny podgląd') }}
                                </a>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    {{ __('Adres publiczny:') }} {{ route('public.tasks') }}{{ '?token=TWÓJ_TOKEN' }}
                                </p>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ __('Aby otrzymać token, użyj przycisku „Wygeneruj / Zresetuj token”.') }}
                            </p>
                        @endif
                    </div>
                </div>

                {{-- krótka instrukcja --}}
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                    <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100 mb-2">{{ __('Jak użyć?') }}</h2>
                    <ol class="list-decimal ml-5 space-y-1 text-sm text-gray-700 dark:text-gray-300">
                        <li>{{ __('Wygeneruj token i skopiuj go.') }}</li>
                        <li>{{ __('Wejdź w publiczny podgląd i wklej token (lub użyj linku z parametrem ?token=...).') }}
                        </li>
                        <li>{{ __('Udostępniaj token tylko zaufanym integracjom. W razie wycieku zresetuj token.') }}
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const btn = document.getElementById("copy-token");
            const input = document.getElementById("api-token");

            if (btn && input) {
                btn.addEventListener("click", async () => {
                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            // nowoczesny sposób
                            await navigator.clipboard.writeText(input.value);
                        } else {
                            // fallback dla http/nieobsługiwanych przeglądarek
                            input.select();
                            input.setSelectionRange(0, 99999); // dla mobile
                            document.execCommand("copy");
                        }

                        btn.textContent = "{{ __('Skopiowano!') }}";
                        setTimeout(() => btn.textContent = "{{ __('Kopiuj') }}", 2000);
                    } catch (e) {
                        console.error("Clipboard error:", e);
                        alert("Nie udało się skopiować tokenu.");
                    }
                });
            }
        });
    </script>

</x-layouts.app>
