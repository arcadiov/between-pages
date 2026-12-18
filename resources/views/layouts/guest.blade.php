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

    <div class="grid min-h-screen lg:grid-cols-2">

        {{-- Branding Panel --}}
        <div class="relative hidden flex-col justify-between overflow-hidden bg-espresso p-12 text-cream lg:flex">

            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-mocha/20"></div>

            <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-sage/10"></div>

            <div class="relative flex items-center gap-3">

                <x-application-logo class="h-12 w-12 !text-beige" />

                <span class="font-heading text-2xl font-semibold">
                    Between Pages
                </span>

            </div>

            <div class="relative mx-auto max-w-md">

                <p class="mb-6 text-xs font-semibold uppercase tracking-widest text-beige">
                    Your Personal Reading Space
                </p>

                <h1 class="font-heading text-5xl leading-tight">
                    Every page is a new beginning.
                </h1>

                <p class="mt-6 text-base leading-relaxed text-beige">
                    Discover new stories, keep track of your favorite books,
                    and celebrate every chapter of your reading journey.
                </p>

                <div class="mt-10 h-px w-20 bg-mocha"></div>

                <p class="mt-6 font-heading text-xl italic text-beige">
                    A little progress every day makes a beautiful story.
                </p>

            </div>

            <p class="relative text-xs text-beige">
                &copy; {{ date('Y') }} Between Pages.
            </p>

        </div>

        {{-- Authentication Panel --}}
        <div class="flex min-h-screen flex-col items-center justify-center px-6 py-12 sm:px-12">

            <div class="mb-8 lg:hidden">
                <x-brand />
            </div>

            <div class="w-full max-w-md">

                <div class="rounded-card border border-border bg-white p-8 shadow-soft sm:p-10">

                    {{ $slot }}

                </div>

                <p class="mt-8 text-center text-xs text-muted">
                    Made for readers, one page at a time.
                </p>

            </div>

        </div>

    </div>

</body>
</html>