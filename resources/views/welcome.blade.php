<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Between Pages — Your Personal Reading Space</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-cream font-sans text-espresso antialiased">

    {{-- Navigation --}}
    <header class="border-b border-border bg-cream">

        <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-5 lg:px-10">

            <x-brand />

            <div class="flex items-center gap-4">

                @auth

                    <a href="{{ route('dashboard') }}"
                        class="rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:bg-espresso">
                        Dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}"
                        class="text-sm font-semibold text-mocha hover:underline">
                        Sign In
                    </a>

                    <a href="{{ route('register') }}"
                        class="rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:bg-espresso">
                        Get Started
                    </a>

                @endauth

            </div>

        </nav>

    </header>

    <main>

        {{-- Hero Section --}}
        <section class="relative overflow-hidden px-6 py-20 text-center sm:py-28">

            <div class="pointer-events-none absolute -left-32 top-10 h-80 w-80 rounded-full bg-beige/50"></div>

            <div class="pointer-events-none absolute -right-32 bottom-0 h-96 w-96 rounded-full bg-sage/10"></div>

            <div class="relative mx-auto max-w-3xl">

                <div class="mx-auto mb-8 flex h-24 w-24 items-center justify-center rounded-3xl bg-beige shadow-soft">

                    <x-application-logo class="h-16 w-16 text-mocha" />

                </div>

                <p class="mb-5 text-xs font-semibold uppercase tracking-widest text-mocha">
                    Your Personal Reading Space
                </p>

                <h1 class="font-heading text-5xl font-semibold leading-tight sm:text-6xl lg:text-7xl">

                    Every page is

                    <span class="block italic text-mocha">
                        a new beginning.
                    </span>

                </h1>

                <p class="mx-auto mt-6 max-w-xl text-base leading-relaxed text-muted sm:text-lg">

                    Discover new stories, organize your personal library,
                    track your reading progress, and make every chapter count.

                </p>

                <div class="mt-9 flex flex-wrap justify-center gap-4">

                    @auth

                        <a href="{{ route('dashboard') }}"
                            class="rounded-xl bg-mocha px-7 py-4 text-sm font-semibold text-white shadow-soft transition hover:bg-espresso">

                            Go to Dashboard

                        </a>

                    @else

                        <a href="{{ route('register') }}"
                            class="rounded-xl bg-mocha px-7 py-4 text-sm font-semibold text-white shadow-soft transition hover:bg-espresso">

                            Start Your Journey

                        </a>

                        <a href="{{ route('login') }}"
                            class="rounded-xl border border-mocha px-7 py-4 text-sm font-semibold text-mocha transition hover:bg-beige">

                            Sign In

                        </a>

                    @endauth

                </div>

            </div>

        </section>

        {{-- Features Section --}}
        <section class="border-y border-border bg-white/50 px-6 py-16 lg:px-10">

            <div class="mx-auto max-w-6xl">

                <div class="mb-12 text-center">

                    <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-mocha">
                        Explore Between Pages
                    </p>

                    <h2 class="font-heading text-3xl font-semibold sm:text-4xl">
                        A space for every reader
                    </h2>

                    <p class="mt-3 text-sm text-muted">
                        Everything you need for a more meaningful reading journey.
                    </p>

                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ([
                        [
                            'number' => '01',
                            'title' => 'Discover Books',
                            'description' => 'Explore books and find your next favorite story through Open Library.'
                        ],
                        [
                            'number' => '02',
                            'title' => 'Personal Library',
                            'description' => 'Organize your books, create reading lists, and track your reading progress.'
                        ],
                        [
                            'number' => '03',
                            'title' => 'Reading Goals',
                            'description' => 'Set annual reading challenges and celebrate every milestone.'
                        ],
                        [
                            'number' => '04',
                            'title' => 'Reading Journal',
                            'description' => 'Record your thoughts, write reviews, and rate the books you finish.'
                        ],
                        [
                            'number' => '05',
                            'title' => 'Favorites and Quotes',
                            'description' => 'Keep your favorite books and memorable passages in one place.'
                        ],
                        [
                            'number' => '06',
                            'title' => 'Reading Statistics',
                            'description' => 'Understand your reading habits and visualize your progress over time.'
                        ]
                    ] as $feature)

                        <article class="rounded-card border border-border bg-white p-7 shadow-soft transition hover:-translate-y-1 hover:shadow-card">

                            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-beige font-heading text-xl font-semibold text-mocha">

                                {{ $feature['number'] }}

                            </div>

                            <h3 class="font-heading text-xl font-semibold">
                                {{ $feature['title'] }}
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-muted">
                                {{ $feature['description'] }}
                            </p>

                        </article>

                    @endforeach

                </div>

            </div>

        </section>

        {{-- Closing Section --}}
        <section class="px-6 py-16 text-center">

            <h2 class="font-heading text-3xl italic text-mocha">
                Your next chapter awaits.
            </h2>

            <p class="mt-4 text-sm text-muted">
                Make room for more stories, more discoveries, and more moments worth remembering.
            </p>

            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}"
                class="mt-7 inline-flex rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                {{ auth()->check() ? 'Continue Reading' : 'Create Your Free Account' }}

            </a>

        </section>

    </main>

    {{-- Footer --}}
    <footer class="border-t border-border px-6 py-8 text-center">

        <div class="mb-4 flex justify-center">
            <x-application-logo class="h-9 w-9 text-mocha" />
        </div>

        <p class="font-heading text-lg font-semibold">
            Between Pages
        </p>

        <p class="mt-2 text-xs text-muted">
            Made for readers, one page at a time.
        </p>

        <p class="mt-4 text-xs text-muted">
            &copy; {{ date('Y') }} Between Pages. All rights reserved.
        </p>

    </footer>

</body>
</html>