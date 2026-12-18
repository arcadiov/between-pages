<x-app-layout>

    @php
        $overviewCards = [
            [
                'label' => 'Book Titles',
                'value' => number_format($totalBooks),
                'description' => 'Titles in your library',
                'icon' => 'books',
                'color' => 'bg-beige text-mocha',
            ],
            [
                'label' => 'Book Copies',
                'value' => number_format($totalCopies),
                'description' => 'Total recorded copies',
                'icon' => 'copies',
                'color' => 'bg-beige text-mocha',
            ],
            [
                'label' => 'Completed Books',
                'value' => number_format($completedBooks),
                'description' => 'Stories you have finished',
                'icon' => 'completed',
                'color' => 'bg-sage/15 text-sage',
            ],
            [
                'label' => 'Pages Read',
                'value' => number_format($totalPagesRead),
                'description' => 'Recorded reading progress',
                'icon' => 'pages',
                'color' => 'bg-sage/15 text-sage',
            ],
            [
                'label' => 'Average Rating',
                'value' => $averageRating !== null
                    ? number_format($averageRating, 1) . ' / 5'
                    : '—',
                'description' => 'Your personal book ratings',
                'icon' => 'star',
                'color' => 'bg-amber-100 text-amber-600',
            ],
            [
                'label' => 'Total Spending',
                'value' => '₱' . number_format($totalSpending, 2),
                'description' => 'Recorded book purchases',
                'icon' => 'wallet',
                'color' => 'bg-rose/15 text-rose',
            ],
        ];

        $charts = [
            [
                'id' => 'readingStatusChart',
                'key' => 'readingStatus',
                'title' => 'Reading Status',
                'description' => 'Where you are in your reading journey.',
                'empty' => 'Add books to see your reading status distribution.',
            ],
            [
                'id' => 'genreChart',
                'key' => 'genres',
                'title' => 'Genre Distribution',
                'description' => 'Explore the genres in your collection.',
                'empty' => 'Add books with genres to see your distribution.',
            ],
            [
                'id' => 'formatChart',
                'key' => 'formats',
                'title' => 'Book Formats',
                'description' => 'Your recorded copies by book format.',
                'empty' => 'Add books to see your preferred formats.',
            ],
            [
                'id' => 'ratingChart',
                'key' => 'ratings',
                'title' => 'Rating Distribution',
                'description' => 'How you have rated your books.',
                'empty' => 'Rate a book to see your rating distribution.',
            ],
            [
                'id' => 'acquisitionChart',
                'key' => 'acquisition',
                'title' => 'Acquisition Types',
                'description' => 'How the books in your collection were acquired.',
                'empty' => 'Add books to see your acquisition distribution.',
            ],
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Page Heading --}}
        <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                    Your Reading Journey
                </p>

                <h1 class="font-heading text-3xl font-semibold text-espresso sm:text-4xl">
                    Reading Statistics
                </h1>

                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Discover the story behind your reading habits,
                    book collection, and progress.
                </p>
            </div>

            <a href="{{ route('library.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl
                      border border-border bg-white px-5 py-3 text-sm font-medium
                      text-mocha transition hover:bg-beige">

                <svg class="h-5 w-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.7">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M4 6h4v14H4zM10 4h4v16h-4zM16 7l3-1 4 13-3 1z"/>
                </svg>

                My Library
            </a>

        </section>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                <ul class="space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Welcome Banner --}}
        <section class="relative overflow-hidden rounded-2xl bg-espresso p-6 text-white sm:p-8">

            <div class="pointer-events-none absolute -right-12 -top-12
                        h-48 w-48 rounded-full border border-white/10">
            </div>

            <div class="pointer-events-none absolute -bottom-20 right-16
                        h-56 w-56 rounded-full border border-white/10">
            </div>

            <div class="relative max-w-2xl">

                <p class="text-xs font-medium uppercase tracking-widest text-beige">
                    Every Page Counts
                </p>

                <h2 class="mt-3 font-heading text-2xl sm:text-3xl">
                    Your reading journey, in numbers.
                </h2>

                <p class="mt-3 text-sm leading-relaxed text-white/70">
                    Every book you discover, every page you turn,
                    and every story you finish becomes part of your
                    personal reading journey.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">

                    <span class="rounded-full bg-white/10 px-4 py-2 text-sm">
                        {{ number_format($completedBooks) }}
                        completed titles
                    </span>

                    <span class="rounded-full bg-white/10 px-4 py-2 text-sm">
                        {{ number_format($favoriteBooks) }}
                        favorites
                    </span>

                    <span class="rounded-full bg-white/10 px-4 py-2 text-sm">
                        {{ number_format($totalReviews) }}
                        reviews
                    </span>

                </div>

            </div>

        </section>

        {{-- Overall Library Statistics --}}
        <section class="space-y-4">

            <div>
                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Library Overview
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Statistics from your entire current library.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                @foreach ($overviewCards as $card)

                    <article class="rounded-2xl border border-border
                                    bg-white p-5 shadow-soft">

                        <div class="flex items-start justify-between gap-3">

                            <div class="min-w-0">

                                <p class="text-sm font-medium text-muted">
                                    {{ $card['label'] }}
                                </p>

                                <p class="mt-3 break-words text-2xl font-semibold
                                          text-espresso sm:text-3xl">
                                    {{ $card['value'] }}
                                </p>

                            </div>

                            <div class="flex h-12 w-12 shrink-0 items-center
                                        justify-center rounded-xl {{ $card['color'] }}">

                                <svg class="h-6 w-6"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    @switch($card['icon'])

                                        @case('books')
                                            <path d="M4 5h4v15H4zM10 3h4v17h-4zM16 6l3-1 4 14-3 1z"/>
                                            @break

                                        @case('copies')
                                            <rect x="8" y="6" width="12" height="15" rx="2"/>
                                            <path d="M16 6V5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v12"/>
                                            @break

                                        @case('completed')
                                            <path d="M5 4h12a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4z"/>
                                            <path d="m9 11 2 2 4-4"/>
                                            @break

                                        @case('pages')
                                            <path d="M12 7C9 4 5 4 3 5v15c3-1 6-1 9 1 3-2 6-2 9-1V5c-2-1-6-1-9 2z"/>
                                            <path d="M12 7v14"/>
                                            @break

                                        @case('star')
                                            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"/>
                                            @break

                                        @case('wallet')
                                            <rect x="3" y="5" width="18" height="15" rx="3"/>
                                            <path d="M21 10h-5a3 3 0 0 0 0 6h5"/>
                                            <path d="M16 13h.01"/>
                                            @break

                                    @endswitch

                                </svg>

                            </div>

                        </div>

                        <p class="mt-4 text-xs text-muted">
                            {{ $card['description'] }}
                        </p>

                    </article>

                @endforeach

            </div>

        </section>

        {{-- Reading Insights --}}
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">

            {{-- Completion Rate --}}
            <article class="rounded-2xl border border-border bg-white p-6 shadow-soft">

                <h3 class="font-heading text-xl font-semibold text-espresso">
                    Library Completion Rate
                </h3>

                <p class="mt-1 text-sm text-muted">
                    The percentage of titles you have completed.
                </p>

                <div class="mt-6 flex items-end justify-between">

                    <span class="text-4xl font-semibold text-sage">
                        {{ number_format($completionRate, 1) }}%
                    </span>

                    <span class="text-sm text-muted">
                        {{ number_format($completedBooks) }}
                        of
                        {{ number_format($totalBooks) }}
                        titles
                    </span>

                </div>

                <div class="mt-4 h-3 overflow-hidden rounded-full bg-beige/60">

                    <div class="h-full rounded-full bg-sage transition-all"
                         style="width: {{ $completionRate }}%">
                    </div>

                </div>

                <p class="mt-4 text-xs leading-relaxed text-muted">
                    Take your time. Reading is a journey, not a race.
                </p>

            </article>

            {{-- Collection Insights --}}
            <article class="rounded-2xl border border-border bg-white p-6 shadow-soft">

                <h3 class="font-heading text-xl font-semibold text-espresso">
                    Collection Insights
                </h3>

                <p class="mt-1 text-sm text-muted">
                    A closer look at your personal library.
                </p>

                <div class="mt-5 divide-y divide-border">

                    <div class="flex items-center justify-between gap-4 py-3">
                        <span class="text-sm text-muted">
                            Most Common Genre
                        </span>

                        <span class="max-w-[55%] break-words text-right
                                     text-sm font-semibold text-mocha">
                            {{ $favoriteGenre ?? 'Not available yet' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-3">
                        <span class="text-sm text-muted">
                            Currently Reading
                        </span>

                        <span class="font-semibold text-espresso">
                            {{ number_format($readingBooks) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-3">
                        <span class="text-sm text-muted">
                            Purchased Copies
                        </span>

                        <span class="font-semibold text-espresso">
                            {{ number_format($purchasedCopies) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-3">
                        <span class="text-sm text-muted">
                            Written Reviews
                        </span>

                        <span class="font-semibold text-espresso">
                            {{ number_format($totalReviews) }}
                        </span>
                    </div>

                </div>

            </article>

        </section>

        {{-- Annual Statistics Heading and Filter --}}
        <section class="space-y-5">

            <div class="flex flex-col gap-4 sm:flex-row
                        sm:items-center sm:justify-between">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Annual Reading Activity
                    </h2>

                    <p class="mt-1 text-sm text-muted">
                        Explore your reading activity and purchases by year.
                    </p>

                </div>

                <form method="GET"
                      action="{{ route('statistics.index') }}"
                      class="flex items-center gap-2">

                    <label for="year" class="sr-only">
                        Select Year
                    </label>

                    <select id="year"
                            name="year"
                            class="rounded-xl border-border bg-white py-3 pl-4
                                   pr-10 text-sm text-espresso
                                   focus:border-mocha focus:ring-mocha">

                        @foreach ($availableYears as $availableYear)

                            <option value="{{ $availableYear }}"
                                    @selected($year === $availableYear)>
                                {{ $availableYear }}
                            </option>

                        @endforeach

                    </select>

                    <button type="submit"
                            class="rounded-xl bg-mocha px-5 py-3 text-sm
                                   font-medium text-white transition
                                   hover:bg-espresso">
                        Apply
                    </button>

                </form>

            </div>

            {{-- Annual Summary --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <article class="rounded-2xl border border-border bg-white p-5 shadow-soft">

                    <p class="text-sm text-muted">
                        Books Completed
                    </p>

                    <p class="mt-3 text-3xl font-semibold text-sage">
                        {{ number_format($yearlyCompleted) }}
                    </p>

                    <p class="mt-2 text-xs text-muted">
                        Completed in {{ $year }}
                    </p>

                </article>

                <article class="rounded-2xl border border-border bg-white p-5 shadow-soft">

                    <p class="text-sm text-muted">
                        Book Spending
                    </p>

                    <p class="mt-3 break-words text-2xl font-semibold text-rose">
                        ₱{{ number_format($yearlySpending, 2) }}
                    </p>

                    <p class="mt-2 text-xs text-muted">
                        Dated purchases in {{ $year }}
                    </p>

                </article>

                <article class="rounded-2xl border border-border bg-white p-5 shadow-soft">

                    <p class="text-sm text-muted">
                        Purchased Copies
                    </p>

                    <p class="mt-3 text-3xl font-semibold text-mocha">
                        {{ number_format($yearlyPurchasedCopies) }}
                    </p>

                    <p class="mt-2 text-xs text-muted">
                        Recorded in {{ $year }}
                    </p>

                </article>

                <article class="rounded-2xl border border-border bg-white p-5 shadow-soft">

                    <p class="text-sm text-muted">
                        Best Reading Month
                    </p>

                    <p class="mt-3 text-3xl font-semibold text-espresso">
                        {{ $bestReadingMonth ?? '—' }}
                    </p>

                    <p class="mt-2 text-xs text-muted">
                        @if ($bestReadingMonth)
                            {{ $highestMonthlyCompleted }}
                            {{ $highestMonthlyCompleted === 1 ? 'book' : 'books' }}
                            completed
                        @else
                            No completed books yet
                        @endif
                    </p>

                </article>

            </div>

            {{-- Monthly Reading Chart --}}
            <article class="rounded-2xl border border-border bg-white p-5 shadow-soft sm:p-6">

                <div class="flex flex-wrap items-start justify-between gap-3">

                    <div>

                        <h3 class="font-heading text-xl font-semibold text-espresso">
                            Monthly Reading Activity
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            Number of books completed each month in {{ $year }}.
                        </p>

                    </div>

                    <span class="rounded-full bg-sage/15 px-3 py-1
                                 text-xs font-medium text-sage">
                        {{ $year }}
                    </span>

                </div>

                @if ($yearlyCompleted > 0)

                    <div class="relative mt-6 h-72 w-full sm:h-80">

                        <canvas id="monthlyReadingChart"
                                role="img"
                                aria-label="Monthly completed books for {{ $year }}">
                        </canvas>

                    </div>

                @else

                    <div class="flex min-h-64 flex-col items-center
                                justify-center px-4 text-center">

                        <div class="flex h-14 w-14 items-center justify-center
                                    rounded-full bg-beige/60 text-mocha">

                            <svg class="h-7 w-7"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M4 19V5M4 19h16M9 15v-4M14 15V7M19 15v-7"/>
                            </svg>

                        </div>

                        <h4 class="mt-4 font-heading text-lg text-espresso">
                            No reading activity yet
                        </h4>

                        <p class="mt-2 max-w-sm text-sm text-muted">
                            Complete a book in {{ $year }} to start
                            seeing your monthly reading activity.
                        </p>

                        <a href="{{ route('library.index') }}"
                           class="mt-4 text-sm font-medium text-mocha
                                  hover:underline">
                            Visit My Library
                        </a>

                    </div>

                @endif

            </article>

            {{-- Monthly Spending Chart --}}
            <article class="rounded-2xl border border-border bg-white p-5 shadow-soft sm:p-6">

                <div class="flex flex-wrap items-start justify-between gap-3">

                    <div>

                        <h3 class="font-heading text-xl font-semibold text-espresso">
                            Monthly Book Spending
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            Track your recorded book purchases throughout {{ $year }}.
                        </p>

                    </div>

                    <span class="rounded-full bg-rose/15 px-3 py-1
                                 text-xs font-medium text-rose">
                        {{ $year }}
                    </span>

                </div>

                <div class="mt-5">

                    <p class="text-xs uppercase tracking-wider text-muted">
                        Recorded Annual Spending
                    </p>

                    <p class="mt-1 text-3xl font-semibold text-rose">
                        ₱{{ number_format($yearlySpending, 2) }}
                    </p>

                </div>

                @if ($yearlySpending > 0)

                    <div class="relative mt-6 h-72 w-full sm:h-80">

                        <canvas id="monthlySpendingChart"
                                role="img"
                                aria-label="Monthly book spending for {{ $year }}">
                        </canvas>

                    </div>

                @else

                    <div class="flex min-h-56 flex-col items-center
                                justify-center px-4 text-center">

                        <div class="flex h-14 w-14 items-center justify-center
                                    rounded-full bg-rose/10 text-rose">

                            <svg class="h-7 w-7"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.7">
                                <rect x="3" y="5" width="18" height="15" rx="3"/>
                                <path d="M21 10h-5a3 3 0 0 0 0 6h5"/>
                                <path d="M16 13h.01"/>
                            </svg>

                        </div>

                        <h4 class="mt-4 font-heading text-lg text-espresso">
                            No recorded spending yet
                        </h4>

                        <p class="mt-2 max-w-sm text-sm text-muted">
                            Record a purchase price and purchase date
                            in your book details to track your spending.
                        </p>

                    </div>

                @endif

                <div class="mt-4 rounded-xl bg-cream p-4">

                    <p class="text-xs leading-relaxed text-muted">
                        Only purchases with a recorded purchase date
                        and price contribute to the monthly spending chart.
                        Undated purchases are included in overall library spending.
                    </p>

                </div>

            </article>

        </section>

        {{-- Annual Reading Goal --}}
        <section class="rounded-2xl border border-border bg-white p-6 shadow-soft">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div>

                    <h2 class="font-heading text-xl font-semibold text-espresso">
                        {{ $year }} Reading Goal
                    </h2>

                    <p class="mt-1 text-sm text-muted">
                        See how close you are to your annual reading target.
                    </p>

                </div>

                <a href="{{ route('goals.index') }}"
                   class="rounded-xl border border-border px-4 py-2
                          text-sm font-medium text-mocha
                          transition hover:bg-cream">
                    Reading Goals
                </a>

            </div>

            @if ($readingGoal)

                <div class="mt-6 grid grid-cols-1 items-center gap-8 md:grid-cols-3">

                    {{-- Circular Progress --}}
                    <div class="flex justify-center">

                        <div class="relative h-40 w-40">

                            <svg viewBox="0 0 120 120"
                                 class="h-full w-full -rotate-90">

                                <circle cx="60"
                                        cy="60"
                                        r="50"
                                        fill="none"
                                        stroke="#E8DFD1"
                                        stroke-width="10"/>

                                <circle cx="60"
                                        cy="60"
                                        r="50"
                                        fill="none"
                                        stroke="#829B87"
                                        stroke-width="10"
                                        stroke-linecap="round"
                                        pathLength="100"
                                        stroke-dasharray="{{ $goalProgress }} 100"/>

                            </svg>

                            <div class="absolute inset-0 flex flex-col
                                        items-center justify-center">

                                <span class="text-3xl font-semibold text-sage">
                                    {{ $goalProgress }}%
                                </span>

                                <span class="mt-1 text-xs text-muted">
                                    Completed
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="space-y-5 md:col-span-2">

                        <div class="grid grid-cols-3 gap-3">

                            <div class="rounded-xl bg-cream p-4 text-center">

                                <p class="text-xs text-muted">
                                    Target
                                </p>

                                <p class="mt-2 text-2xl font-semibold text-mocha">
                                    {{ number_format($goalTarget) }}
                                </p>

                            </div>

                            <div class="rounded-xl bg-cream p-4 text-center">

                                <p class="text-xs text-muted">
                                    Completed
                                </p>

                                <p class="mt-2 text-2xl font-semibold text-sage">
                                    {{ number_format($yearlyCompleted) }}
                                </p>

                            </div>

                            <div class="rounded-xl bg-cream p-4 text-center">

                                <p class="text-xs text-muted">
                                    Remaining
                                </p>

                                <p class="mt-2 text-2xl font-semibold text-espresso">
                                    {{ number_format($remainingGoalBooks) }}
                                </p>

                            </div>

                        </div>

                        <div class="h-3 overflow-hidden rounded-full bg-beige/60">

                            <div class="h-full rounded-full bg-sage"
                                 style="width: {{ $goalProgress }}%">
                            </div>

                        </div>

                        @if ($goalAchieved)

                            <div class="rounded-xl bg-sage/10 p-4">

                                <p class="text-sm font-semibold text-sage">
                                    Congratulations! You reached your reading goal.
                                </p>

                                <p class="mt-1 text-xs text-muted">
                                    Celebrate every story that brought you here.
                                </p>

                            </div>

                        @else

                            <p class="text-sm text-muted">
                                You have
                                <span class="font-semibold text-mocha">
                                    {{ $remainingGoalBooks }}
                                    {{ $remainingGoalBooks === 1 ? 'book' : 'books' }}
                                </span>
                                left to reach your annual reading goal.
                            </p>

                        @endif

                    </div>

                </div>

            @else

                <div class="mt-6 rounded-xl border border-dashed
                            border-border bg-cream p-8 text-center">

                    <h3 class="font-heading text-lg text-espresso">
                        No reading goal for {{ $year }}
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                        Set a personal reading target to track your progress
                        throughout the year.
                    </p>

                    @if ($year === $currentYear)

                        <a href="{{ route('goals.create') }}"
                           class="mt-5 inline-flex rounded-xl bg-mocha px-5
                                  py-3 text-sm font-medium text-white
                                  transition hover:bg-espresso">
                            Set a Reading Goal
                        </a>

                    @endif

                </div>

            @endif

        </section>

        {{-- Collection Analytics --}}
        <section class="space-y-5">

            <div>

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Collection Analytics
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Understand the books and reading preferences
                    in your entire library.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

                @foreach ($charts as $chart)

                    <article class="min-w-0 rounded-2xl border border-border
                                    bg-white p-5 shadow-soft sm:p-6">

                        <h3 class="font-heading text-xl font-semibold text-espresso">
                            {{ $chart['title'] }}
                        </h3>

                        <p class="mt-1 text-sm text-muted">
                            {{ $chart['description'] }}
                        </p>

                        @if (array_sum($chartData[$chart['key']]['data']) > 0)

                            <div class="relative mt-6 h-80 w-full">

                                <canvas id="{{ $chart['id'] }}"
                                        role="img"
                                        aria-label="{{ $chart['title'] }}">
                                </canvas>

                            </div>

                            {{-- Chart Data Summary --}}
                            <details class="mt-5 rounded-xl bg-cream p-4">

                                <summary class="cursor-pointer text-xs
                                                font-medium text-mocha">
                                    View chart data
                                </summary>

                                <div class="mt-3 divide-y divide-border">

                                    @foreach ($chartData[$chart['key']]['labels'] as $index => $label)

                                        <div class="flex items-center justify-between
                                                    gap-4 py-2 text-xs">

                                            <span class="break-words text-muted">
                                                {{ $label }}
                                            </span>

                                            <span class="font-semibold text-espresso">
                                                {{ number_format($chartData[$chart['key']]['data'][$index]) }}
                                            </span>

                                        </div>

                                    @endforeach

                                </div>

                            </details>

                        @else

                            <div class="flex min-h-72 flex-col items-center
                                        justify-center px-4 text-center">

                                <div class="flex h-14 w-14 items-center
                                            justify-center rounded-full
                                            bg-beige/60 text-mocha">

                                    <svg class="h-7 w-7"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M4 19V5M4 19h16M9 15v-4M14 15V7M19 15v-7"/>
                                    </svg>

                                </div>

                                <h4 class="mt-4 font-heading text-lg text-espresso">
                                    Not enough data yet
                                </h4>

                                <p class="mt-2 max-w-xs text-sm text-muted">
                                    {{ $chart['empty'] }}
                                </p>

                            </div>

                        @endif

                    </article>

                @endforeach

                {{-- Statistics Information --}}
                <article class="rounded-2xl border border-border bg-beige/40 p-6">

                    <div class="flex h-12 w-12 items-center justify-center
                                rounded-xl bg-white text-mocha">

                        <svg class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round"
                                  d="M12 11v5M12 8h.01"/>
                        </svg>

                    </div>

                    <h3 class="mt-5 font-heading text-xl font-semibold text-espresso">
                        Understanding Your Statistics
                    </h3>

                    <div class="mt-4 space-y-4 text-sm leading-relaxed text-muted">

                        <p>
                            <strong class="text-espresso">Book Titles</strong>
                            represent individual records in your personal library.
                        </p>

                        <p>
                            <strong class="text-espresso">Book Copies</strong>
                            include the quantities recorded for each title.
                        </p>

                        <p>
                            <strong class="text-espresso">Pages Read</strong>
                            represent your current recorded reading progress,
                            rather than cumulative lifetime reading activity.
                        </p>

                        <p>
                            <strong class="text-espresso">Book Spending</strong>
                            is based on the total purchase prices you have
                            entered in your current library.
                        </p>

                        <p>
                            <strong class="text-espresso">Annual Activity</strong>
                            is calculated using recorded completion dates
                            and purchase dates.
                        </p>

                        <p>
                            Statistics automatically change whenever you
                            update or remove a library record.
                        </p>

                    </div>

                </article>

            </div>

        </section>

        {{-- Closing Message --}}
        <section class="rounded-2xl border border-border bg-beige/40
                        px-6 py-10 text-center">

            <p class="text-xs font-medium uppercase tracking-widest text-mocha">
                Between Pages
            </p>

            <h2 class="mt-3 font-heading text-2xl text-espresso">
                Every page is a new beginning.
            </h2>

            <p class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-muted">
                Your reading journey is more than numbers.
                Keep discovering stories, collecting memories,
                and enjoying every page along the way.
            </p>

            <a href="{{ route('discover.index') }}"
               class="mt-5 inline-flex rounded-xl bg-mocha px-5 py-3
                      text-sm font-medium text-white transition
                      hover:bg-espresso">
                Discover Your Next Book
            </a>

        </section>

    </div>

    {{-- Chart.js Data --}}
    <script type="application/json" id="statistics-chart-data">
        {!! json_encode(
            $chartData,
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_AMP |
            JSON_HEX_QUOT |
            JSON_INVALID_UTF8_SUBSTITUTE |
            JSON_THROW_ON_ERROR
        ) !!}
    </script>

</x-app-layout>