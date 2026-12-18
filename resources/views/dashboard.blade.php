<x-app-layout>

    @php
        $firstName = explode(' ', trim($user->name))[0];

        $statistics = [
            [
                'label' => 'My Library',
                'value' => $totalBooks,
                'description' => 'Titles in your collection',
                'color' => 'bg-beige/60 text-mocha',
                'icon' => 'library',
                'status' => 'all',
            ],
            [
                'label' => 'Currently Reading',
                'value' => $readingBooks,
                'description' => 'Books in progress',
                'color' => 'bg-sage/20 text-sage',
                'icon' => 'reading',
                'status' => 'reading',
            ],
            [
                'label' => 'Completed',
                'value' => $completedBooks,
                'description' => 'Finished reading',
                'color' => 'bg-rose/20 text-rose',
                'icon' => 'completed',
                'status' => 'completed',
            ],
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Success Message --}}
        @if (session('success'))

            <div x-data="{ visible: true }"
                x-show="visible"
                class="flex items-center justify-between gap-4 rounded-xl border border-sage/30 bg-sage/10 p-4 text-sm text-espresso">

                <span>{{ session('success') }}</span>

                <button type="button"
                    x-on:click="visible = false"
                    aria-label="Dismiss message"
                    class="text-lg font-semibold text-sage">

                    &times;

                </button>

            </div>

        @endif

        {{-- Error Messages --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        {{-- Welcome Section --}}
        <section class="relative overflow-hidden rounded-card bg-espresso p-8 text-white shadow-card sm:p-10">

            <div class="relative z-10 max-w-2xl">

                <p class="text-xs font-semibold uppercase tracking-widest text-beige">
                    Your personal reading space
                </p>

                <h1 class="mt-4 font-heading text-3xl font-semibold sm:text-5xl">
                    Welcome back, {{ $firstName }}!
                </h1>

                <p class="mt-4 max-w-lg text-sm leading-relaxed text-beige sm:text-base">
                    A little reading every day can take you somewhere
                    extraordinary. Let's continue your reading journey.
                </p>

                {{-- Welcome Actions --}}
                <div class="mt-7 flex flex-wrap gap-3">

                    <a href="{{ route('discover.index') }}"
                        class="inline-flex items-center justify-center rounded-xl bg-beige px-6 py-3 text-sm font-semibold text-espresso transition hover:bg-white">

                        Discover Your Next Book

                    </a>

                    {{-- Favorites Shortcut --}}
                    <a href="{{ route('favorites.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-beige/40 px-6 py-3 text-sm font-semibold text-beige transition hover:bg-white/10">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>

                        </svg>

                        My Favorites

                    </a>

                </div>

            </div>

            <div class="pointer-events-none absolute -bottom-12 -right-8 opacity-10">

                <x-application-logo class="h-64 w-64 text-white" />

            </div>

        </section>

        {{-- Reading Overview --}}
        <section>

            <div class="mb-5">

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Your Reading Overview
                </h2>

                <p class="mt-2 text-sm text-muted">
                    A little look at how far you've come.
                </p>

            </div>

            <div class="grid gap-5 sm:grid-cols-3">

                @foreach ($statistics as $stat)

                    <a href="{{ route('library.index', ['status' => $stat['status']]) }}"
                        class="rounded-card border border-border bg-white p-6 shadow-soft transition hover:-translate-y-1 hover:shadow-card">

                        <div class="flex items-center justify-between gap-3">

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $stat['color'] }}">

                                @if ($stat['icon'] === 'library')

                                    <svg
                                        class="h-6 w-6"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">

                                        <path d="M4 6h4v14H4z"/>
                                        <path d="M10 4h4v16h-4z"/>
                                        <path d="m16 6 3-1 4 14-4 1z"/>

                                    </svg>

                                @elseif ($stat['icon'] === 'reading')

                                    <svg
                                        class="h-6 w-6"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">

                                        <path d="M12 7v14"/>
                                        <path d="M3 4h4a5 5 0 0 1 5 5 5 5 0 0 1 5-5h4v15h-5a4 4 0 0 0-4 2 4 4 0 0 0-4-2H3z"/>

                                    </svg>

                                @else

                                    <svg
                                        class="h-6 w-6"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">

                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="m8 12 3 3 5-6"/>

                                    </svg>

                                @endif

                            </div>

                            <span class="text-lg text-muted">
                                &nearr;
                            </span>

                        </div>

                        <p class="mt-5 text-sm font-medium text-muted">
                            {{ $stat['label'] }}
                        </p>

                        <p class="mt-2 font-heading text-4xl font-semibold text-espresso">
                            {{ $stat['value'] }}
                        </p>

                        <p class="mt-2 text-xs text-muted">
                            {{ $stat['description'] }}
                        </p>

                    </a>

                @endforeach

            </div>

        </section>

        {{-- Currently Reading and Annual Goal --}}
        <div class="grid items-start gap-6 xl:grid-cols-3">

            {{-- Currently Reading --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8 xl:col-span-2">

                <div class="flex flex-wrap items-center justify-between gap-4">

                    <div>

                        <h2 class="font-heading text-2xl font-semibold text-espresso">
                            Currently Reading
                        </h2>

                        <p class="mt-2 text-sm text-muted">
                            Pick up where you left off.
                        </p>

                    </div>

                    <a href="{{ route('library.index', ['status' => 'reading']) }}"
                        class="text-sm font-semibold text-mocha hover:underline">

                        View All &rarr;

                    </a>

                </div>

                @forelse ($currentlyReading as $userBook)

                    @php
                        $totalPages = $userBook->display_total_pages;
                        $progress = $userBook->progress_percentage;
                    @endphp

                    <article class="mt-6 rounded-xl border border-border bg-cream p-4 sm:p-5">

                        <div class="flex items-start gap-4 sm:gap-5">

                            {{-- Personalized Book Cover --}}
                            <a href="{{ route('library.show', $userBook->id) }}"
                                class="flex h-36 w-24 shrink-0 items-center justify-center rounded-lg bg-beige p-2">

                                @if ($userBook->display_cover_url)

                                    <img
                                        src="{{ $userBook->display_cover_url }}"
                                        alt="Cover of {{ $userBook->display_title }}"
                                        loading="lazy"
                                        referrerpolicy="no-referrer"
                                        class="max-h-full max-w-full rounded object-contain shadow-soft"
                                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                    />

                                    <div class="hidden">

                                        <x-application-logo class="h-12 w-12 text-mocha" />

                                    </div>

                                @else

                                    <x-application-logo class="h-12 w-12 text-mocha" />

                                @endif

                            </a>

                            {{-- Personalized Book Information --}}
                            <div class="min-w-0 flex-1">

                                {{-- Book Title and Favorite Button --}}
                                <div class="flex items-start justify-between gap-3">

                                    <div class="min-w-0 flex-1">

                                        <a href="{{ route('library.show', $userBook->id) }}"
                                            class="break-words font-heading text-lg font-semibold text-espresso hover:text-mocha">

                                            {{ $userBook->display_title }}

                                        </a>

                                        <p class="mt-1 text-sm text-muted">
                                            {{ $userBook->display_author }}
                                        </p>

                                    </div>

                                    {{-- Interactive Favorite Button --}}
                                    <x-favorite-button
                                        :user-book="$userBook"
                                        size="sm"
                                    />

                                </div>

                                {{-- Favorite Indicator --}}
                                @if ($userBook->is_favorite)

                                    <p class="mt-2 text-xs font-medium text-rose">
                                        &hearts; Favorite Book
                                    </p>

                                @endif

                                {{-- Book Metadata --}}
                                <div class="mt-3 flex flex-wrap gap-2">

                                    @if ($userBook->book_format)

                                        <span class="rounded-full bg-beige px-3 py-1 text-xs text-mocha">

                                            {{ $userBook->format_label }}

                                        </span>

                                    @endif

                                    @if ($totalPages)

                                        <span class="rounded-full bg-white px-3 py-1 text-xs text-muted">

                                            {{ $totalPages }} pages

                                            @if ($userBook->custom_total_pages === null)
                                                (approx.)
                                            @endif

                                        </span>

                                    @endif

                                </div>

                                {{-- Reading Progress --}}
                                <div class="mt-4">

                                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2 text-xs">

                                        <span class="text-muted">

                                            {{ $userBook->current_page }}

                                            @if ($totalPages)
                                                / {{ $totalPages }}
                                            @endif

                                            pages read

                                        </span>

                                        <span class="font-semibold text-mocha">

                                            {{ $progress !== null
                                                ? $progress . '%'
                                                : 'N/A' }}

                                        </span>

                                    </div>

                                    <div class="h-2 overflow-hidden rounded-full bg-beige">

                                        <div class="h-full rounded-full bg-sage transition-all"
                                            style="width: {{ $progress ?? 0 }}%">
                                        </div>

                                    </div>

                                </div>

                                {{-- Update Progress --}}
                                <a href="{{ route('library.edit', $userBook->id) }}"
                                    class="mt-4 inline-flex text-xs font-semibold text-mocha hover:underline">

                                    Update Progress &rarr;

                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    {{-- Empty Currently Reading State --}}
                    <div class="mt-6 rounded-xl border border-dashed border-border bg-cream px-6 py-12 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-beige">

                            <x-application-logo class="h-10 w-10 text-mocha" />

                        </div>

                        <h3 class="mt-5 font-heading text-xl font-semibold text-espresso">
                            Your next chapter awaits
                        </h3>

                        <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-muted">
                            You don't have any books marked as currently reading.
                            Choose a book from your library to get started.
                        </p>

                        <a href="{{ route('library.index') }}"
                            class="mt-5 inline-flex rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white hover:bg-espresso">

                            Visit My Library

                        </a>

                    </div>

                @endforelse

            </section>

            {{-- Annual Reading Goal --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft">

                <div>

                    <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                        {{ $year }} Reading Challenge
                    </p>

                    <h2 class="mt-3 font-heading text-2xl font-semibold text-espresso">
                        Annual Reading Goal
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Small steps lead to wonderful stories.
                    </p>

                </div>

                @if ($readingGoal)

                    <div class="mt-7 text-center">

                        {{-- Circular Goal Progress --}}
                        <div class="relative mx-auto h-40 w-40">

                            <svg
                                viewBox="0 0 120 120"
                                class="h-full w-full -rotate-90">

                                <circle
                                    cx="60"
                                    cy="60"
                                    r="48"
                                    fill="none"
                                    stroke="#E8DFD1"
                                    stroke-width="10"
                                />

                                <circle
                                    cx="60"
                                    cy="60"
                                    r="48"
                                    fill="none"
                                    stroke="#829B87"
                                    stroke-width="10"
                                    stroke-linecap="round"
                                    pathLength="100"
                                    stroke-dasharray="{{ $goalProgress }} 100"
                                />

                            </svg>

                            <div class="absolute inset-0 flex flex-col items-center justify-center">

                                <p class="font-heading text-3xl font-semibold text-mocha">
                                    {{ $goalProgress }}%
                                </p>

                                <p class="mt-1 text-xs text-muted">
                                    Completed
                                </p>

                            </div>

                        </div>

                        <p class="mt-5 font-heading text-2xl font-semibold text-espresso">

                            {{ $completedThisYear }}
                            /
                            {{ $readingGoal->target_books }}

                        </p>

                        <p class="mt-1 text-xs text-muted">
                            Books completed this year
                        </p>

                    </div>

                    <div class="mt-6 rounded-xl bg-cream p-4 text-center">

                        @if ($completedThisYear >= $readingGoal->target_books)

                            <p class="text-sm font-semibold text-sage">
                                Congratulations! You've reached your goal.
                            </p>

                        @else

                            <p class="text-sm text-muted">

                                {{ max(0, $readingGoal->target_books - $completedThisYear) }}

                                more books to reach your goal!

                            </p>

                        @endif

                    </div>

                @else

                    {{-- Empty Reading Goal State --}}
                    <div class="mt-7 rounded-xl bg-cream p-6 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-beige text-mocha">

                            <svg
                                class="h-8 w-8"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5">

                                <circle cx="12" cy="12" r="9"/>
                                <circle cx="12" cy="12" r="5"/>
                                <circle cx="12" cy="12" r="1.5"/>

                            </svg>

                        </div>

                        <h3 class="mt-4 font-heading text-lg font-semibold text-espresso">
                            Set your own pace
                        </h3>

                        <p class="mt-3 text-xs leading-relaxed text-muted">
                            Create a reading goal and celebrate every
                            book you finish this year.
                        </p>

                        <p class="mt-4 text-sm font-semibold text-mocha">

                            {{ $completedThisYear }}

                            {{ $completedThisYear === 1
                                ? 'book completed'
                                : 'books completed' }}

                            this year

                        </p>

                    </div>

                @endif

                {{-- Reading Goal Action --}}
                @if (Route::has('goals.index'))

                    <a href="{{ route('goals.index') }}"
                        class="mt-6 block rounded-xl bg-mocha px-5 py-3 text-center text-sm font-semibold text-white hover:bg-espresso">

                        {{ $readingGoal ? 'Manage Reading Goal' : 'Set Reading Goal' }}

                    </a>

                @else

                    <p class="mt-5 text-center text-xs italic text-muted">
                        Reading Goals — Coming soon
                    </p>

                @endif

            </section>

        </div>

        {{-- Closing Message --}}
        <section class="rounded-card border border-border bg-beige/40 p-8 text-center">

            <x-application-logo class="mx-auto h-10 w-10 text-mocha" />

            <p class="mt-4 font-heading text-xl italic text-espresso">
                Every page is a new beginning.
            </p>

            <p class="mt-2 text-xs text-muted">
                Enjoy the journey, one book at a time.
            </p>

        </section>

    </div>

</x-app-layout>