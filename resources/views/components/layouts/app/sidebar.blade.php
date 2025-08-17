<aside id="app-sidebar" :class="{ 'w-full md:w-64': sidebarOpen, 'w-0 md:w-16 hidden md:block': !sidebarOpen }"
    class="bg-sidebar text-sidebar-foreground border-r border-gray-200 dark:border-gray-700 sidebar-transition overflow-hidden"
    aria-label="{{ __('Nawigacja boczna') }}">
    <div class="h-full flex flex-col">
        <nav class="flex-1 overflow-y-auto custom-scrollbar py-4">
            <ul class="space-y-1 px-2">
                {{-- Pulpit --}}
                <x-layouts.sidebar-link href="{{ route('dashboard') }}" icon="fas-house" :active="request()->routeIs('dashboard*')">
                    {{ __('Pulpit') }}
                </x-layouts.sidebar-link>

                {{-- Zadania --}}
                <x-layouts.sidebar-link href="{{ route('tasks.index') }}" icon="fas-clipboard-check" :active="request()->routeIs('tasks*')">
                    {{ __('Zadania') }}
                </x-layouts.sidebar-link>
            </ul>
        </nav>
    </div>
</aside>
