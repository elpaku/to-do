<div class="w-full md:w-64 shrink-0 border-r border-gray-200 dark:border-gray-700 pr-4">
    <nav class="bg-gray-50 dark:bg-gray-800 rounded-lg overflow-hidden">
        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
            <li>
                <a href="{{ route('settings.profile.edit') }}" @class([
                    // nieaktywne
                    'block px-4 py-3 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-white dark:hover:bg-gray-600' => !request()->routeIs(
                        'settings.profile.*'),
                    // aktywne
                    'block px-4 py-3 text-gray-900 dark:text-gray-100 font-medium bg-white dark:bg-gray-600' => request()->routeIs(
                        'settings.profile.*'),
                ])
                    aria-current="{{ request()->routeIs('settings.profile.*') ? 'page' : 'false' }}">
                    {{ __('Profil') }}
                </a>
            </li>
            <li>
                <a href="{{ route('settings.password.edit') }}" @class([
                    'block px-4 py-3 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-white dark:hover:bg-gray-600' => !request()->routeIs(
                        'settings.password.*'),
                    'block px-4 py-3 text-gray-900 dark:text-gray-100 font-medium bg-white dark:bg-gray-600' => request()->routeIs(
                        'settings.password.*'),
                ])
                    aria-current="{{ request()->routeIs('settings.password.*') ? 'page' : 'false' }}">
                    {{ __('Hasło') }}
                </a>
            </li>
            <li>
                <a href="{{ route('settings.appearance.edit') }}" @class([
                    'block px-4 py-3 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-white dark:hover:bg-gray-600' => !request()->routeIs(
                        'settings.appearance.*'),
                    'block px-4 py-3 text-gray-900 dark:text-gray-100 font-medium bg-white dark:bg-gray-600' => request()->routeIs(
                        'settings.appearance.*'),
                ])
                    aria-current="{{ request()->routeIs('settings.appearance.*') ? 'page' : 'false' }}">
                    {{ __('Wygląd') }}
                </a>
            </li>
            <li>
                <a href="{{ route('settings.api_token.index') }}" @class([
                    'block px-4 py-3 text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-white dark:hover:bg-gray-600' => !request()->routeIs(
                        'settings.api_token.*'),
                    'block px-4 py-3 text-gray-900 dark:text-gray-100 font-medium bg-white dark:bg-gray-600' => request()->routeIs(
                        'settings.api_token.*'),
                ])
                    aria-current="{{ request()->routeIs('settings.api_token.*') ? 'page' : 'false' }}">
                    {{ __('Token API') }}
                </a>
            </li>
        </ul>
    </nav>
</div>
