<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Between Pages') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-cream font-sans text-espresso antialiased">

    <div x-data="{ sidebarOpen: false }" class="min-h-screen">

        {{-- Mobile Overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden">
        </div>

        {{-- Sidebar --}}
        <div
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 transform transition-transform duration-300 lg:translate-x-0">

            <x-sidebar />

        </div>

        {{-- Main Content --}}
        <div class="min-h-screen lg:ml-64">

            {{-- Mobile Header --}}
            <div class="flex items-center justify-between border-b border-border bg-white px-4 py-3 lg:hidden">

                <button
                    type="button"
                    @click="sidebarOpen = true"
                    aria-label="Open navigation"
                    class="rounded-lg p-2 text-espresso hover:bg-beige">

                    <svg class="h-6 w-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                </button>

                <span class="font-heading text-xl font-semibold">
                    Between Pages
                </span>

                <div class="w-10"></div>

            </div>

            {{-- Page Header --}}
            @isset($header)
                <header class="border-b border-border bg-white/60">
                    <div class="px-6 py-6 lg:px-10">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            {{-- Page Content --}}
            <main class="px-4 py-6 sm:px-6 lg:px-10 lg:py-8">

                {{ $slot }}

            </main>

            {{-- Footer --}}
            <footer class="px-6 py-6 text-center text-xs text-muted">
                &copy; {{ date('Y') }} Between Pages.
                Every page is a new beginning.
            </footer>

        </div>

    </div>

</body>
</html>