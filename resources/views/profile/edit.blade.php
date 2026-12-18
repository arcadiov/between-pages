
<x-app-layout>

    @php
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        $profileStats = [
            [
                'label' => 'Library Titles',
                'value' => $totalBooks,
                'icon' => 'library',
                'color' => 'text-mocha',
                'background' => 'bg-mocha/10',
                'route' => 'library.index',
            ],
            [
                'label' => 'Book Copies',
                'value' => $totalCopies,
                'icon' => 'copies',
                'color' => 'text-mocha',
                'background' => 'bg-mocha/10',
                'route' => 'library.index',
            ],
            [
                'label' => 'Completed',
                'value' => $completedBooks,
                'icon' => 'completed',
                'color' => 'text-sage',
                'background' => 'bg-sage/10',
                'route' => 'library.index',
            ],
            [
                'label' => 'Currently Reading',
                'value' => $readingBooks,
                'icon' => 'reading',
                'color' => 'text-sage',
                'background' => 'bg-sage/10',
                'route' => 'library.index',
            ],
            [
                'label' => 'Favorites',
                'value' => $favoriteBooks,
                'icon' => 'heart',
                'color' => 'text-rose',
                'background' => 'bg-rose/10',
                'route' => 'favorites.index',
            ],
            [
                'label' => 'Reading Lists',
                'value' => $totalReadingLists,
                'icon' => 'list',
                'color' => 'text-mocha',
                'background' => 'bg-mocha/10',
                'route' => 'reading-lists.index',
            ],
            [
                'label' => 'Favorite Quotes',
                'value' => $totalQuotes,
                'icon' => 'quote',
                'color' => 'text-rose',
                'background' => 'bg-rose/10',
                'route' => 'quotes.index',
            ],
            [
                'label' => 'Book Reviews',
                'value' => $totalReviews,
                'icon' => 'journal',
                'color' => 'text-mocha',
                'background' => 'bg-mocha/10',
                'route' => 'journal.index',
            ],
        ];
    @endphp

    {{-- Page Heading --}}
    <div class="mb-8">

        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            Your Reading Space
        </p>

        <h1 class="font-heading text-3xl font-bold text-espresso sm:text-4xl">
            My Profile
        </h1>

        <p class="mt-2 text-sm text-muted">
            Make your reading journey uniquely yours.
        </p>

    </div>

    {{-- Success Message --}}
    @if (session('success'))

        <div x-data="{ visible: true }"
             x-show="visible"
             class="mb-6 flex items-center justify-between gap-4 rounded-xl border border-sage/30 bg-sage/10 p-4">

            <div class="flex items-center gap-3 text-sm font-medium text-espresso">

                <svg class="h-5 w-5 shrink-0 text-sage"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">

                    <circle cx="12" cy="12" r="9"/>

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="m8 12 3 3 5-6"/>

                </svg>

                {{ session('success') }}

            </div>

            <button type="button"
                    x-on:click="visible = false"
                    aria-label="Dismiss notification"
                    class="text-muted hover:text-espresso">

                <svg class="h-5 w-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          d="m6 6 12 12M18 6 6 18"/>

                </svg>

            </button>

        </div>

    @endif

    {{-- Profile Overview --}}
    <section class="relative mb-8 overflow-hidden rounded-card bg-espresso p-6 shadow-card sm:p-8">

        {{-- Decorative Elements --}}
        <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full border border-white/10"></div>

        <div class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 rounded-full border border-white/10"></div>

        <div class="relative">

            <div class="flex flex-col items-center gap-5 text-center sm:flex-row sm:items-start sm:text-left">

                {{-- Profile Avatar --}}
                <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full border-4 border-white/20 text-3xl font-bold text-white shadow-lg"
                     style="background-color: {{ $avatarColors[$user->avatar_color] ?? false ? $user->avatar_color : '#8B7355' }}">

                    {{ $initials ?: 'R' }}

                </div>

                {{-- Profile Information --}}
                <div class="min-w-0 flex-1">

                    <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-beige">
                        Book Lover
                    </p>

                    <h2 class="break-words font-heading text-3xl font-semibold text-white">

                        {{ $user->name }}

                    </h2>

                    <p class="mt-2 break-all text-sm text-beige">

                        {{ $user->email }}

                    </p>

                    <div class="mt-4 flex flex-wrap justify-center gap-2 sm:justify-start">

                        {{-- Membership Date --}}
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-2 text-xs text-beige">

                            <svg class="h-4 w-4"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <rect x="3" y="5" width="18" height="16" rx="2"/>

                                <path stroke-linecap="round"
                                      d="M16 3v4M8 3v4M3 10h18"/>

                            </svg>

                            Member since {{ $user->created_at->format('F Y') }}

                        </span>

                        {{-- Favorite Genre --}}
                        @if (filled($user->favorite_genre))

                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-2 text-xs text-beige">

                                <svg class="h-4 w-4"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>

                                </svg>

                                {{ $user->favorite_genre }} Lover

                            </span>

                        @endif

                    </div>

                </div>

                {{-- Edit Profile Shortcut --}}
                <a href="#personal-information"
                   class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/20">

                    <svg class="h-4 w-4"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m16 4 4 4M4 20l4-1L21 6l-4-4L4 15l-1 6 6-1"/>

                    </svg>

                    Edit Profile

                </a>

            </div>

            {{-- Personal Biography --}}
            <div class="mt-6 border-t border-white/10 pt-5">

                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-beige">
                    About Me
                </p>

                @if (filled($user->bio))

                    <p class="whitespace-pre-line break-words text-sm leading-relaxed text-white/90">

                        {{ $user->bio }}

                    </p>

                @else

                    <p class="text-sm italic leading-relaxed text-beige/80">
                        Every reader has a story. Add a personal bio to share yours.
                    </p>

                @endif

            </div>

        </div>

    </section>

    {{-- Reading Statistics --}}
    <section class="mb-8">

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

            <div>

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Your Reading Journey
                </h2>

                <p class="mt-1 text-sm text-muted">
                    A little look at how far you have come.
                </p>

            </div>

            <a href="{{ route('statistics.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-mocha transition hover:text-espresso">

                View Reading Statistics

                <svg class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 12h14m-7-7 7 7-7 7"/>

                </svg>

            </a>

        </div>

        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">

            @foreach ($profileStats as $stat)

                <a href="{{ route($stat['route']) }}"
                   class="group rounded-card border border-border bg-white p-5 shadow-soft transition hover:-translate-y-1 hover:shadow-card">

                    <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl {{ $stat['background'] }} {{ $stat['color'] }}">

                        <svg class="h-6 w-6"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            @switch($stat['icon'])

                                @case('library')

                                    <path d="M4 4h4v16H4zM10 4h4v16h-4zM16 5l3-1 4 15-3 1z"/>

                                    @break

                                @case('copies')

                                    <rect x="8" y="8" width="12" height="13" rx="2"/>

                                    <path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h3"/>

                                    @break

                                @case('completed')

                                    <path d="M5 3h13v18H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>

                                    <path d="m7 11 3 3 5-6M3 17h15"/>

                                    @break

                                @case('reading')

                                    <path d="M12 7v14m0-14C9 4 5 4 2 5v14c4-1 7 0 10 2 3-2 6-3 10-2V5c-3-1-7-1-10 2Z"/>

                                    @break

                                @case('heart')

                                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>

                                    @break

                                @case('list')

                                    <path d="M9 6h12M9 12h12M9 18h12"/>

                                    <circle cx="4" cy="6" r="1"/>

                                    <circle cx="4" cy="12" r="1"/>

                                    <circle cx="4" cy="18" r="1"/>

                                    @break

                                @case('quote')

                                    <path d="M3 5h7v7c0 5-3 8-7 9v-3c2-1 4-3 4-6H3V5Zm11 0h7v7c0 5-3 8-7 9v-3c2-1 4-3 4-6h-4V5Z"/>

                                    @break

                                @case('journal')

                                    <rect x="5" y="3" width="15" height="18" rx="2"/>

                                    <path d="M3 7h4M3 12h4M3 17h4M10 8h6M10 12h6M10 16h4"/>

                                    @break

                            @endswitch

                        </svg>

                    </div>

                    <p class="text-2xl font-bold text-espresso">

                        {{ number_format($stat['value']) }}

                    </p>

                    <p class="mt-1 text-xs font-medium text-muted sm:text-sm">

                        {{ $stat['label'] }}

                    </p>

                </a>

            @endforeach

        </div>

    </section>

    {{-- Annual Reading Goal --}}
    <section class="mb-8 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">

            <div class="flex items-center gap-3">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sage/10 text-sage">

                    <svg class="h-6 w-6"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="12" r="9"/>

                        <circle cx="12" cy="12" r="5"/>

                        <circle cx="12" cy="12" r="1"/>

                    </svg>

                </div>

                <div>

                    <h2 class="font-heading text-xl font-semibold text-espresso">
                        {{ $year }} Reading Goal
                    </h2>

                    <p class="mt-1 text-xs text-muted">
                        One book closer to your goal.
                    </p>

                </div>

            </div>

            <a href="{{ route('goals.index') }}"
               class="text-sm font-semibold text-mocha transition hover:text-espresso">

                Manage Goal

            </a>

        </div>

        @if ($readingGoal)

            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">

                <div>

                    <p class="text-3xl font-bold text-espresso">

                        {{ number_format($completedThisYear) }}

                        <span class="text-lg font-normal text-muted">

                            / {{ number_format($readingGoal->target_books) }} books

                        </span>

                    </p>

                    <p class="mt-1 text-xs text-muted">
                        Books completed this year
                    </p>

                </div>

                <p class="text-xl font-bold text-sage">

                    {{ $goalProgress }}%

                </p>

            </div>

            <div class="h-3 overflow-hidden rounded-full bg-beige">

                <div class="h-full rounded-full bg-sage transition-all duration-500"
                     style="width: {{ $goalProgress }}%">

                </div>

            </div>

            @if ($completedThisYear >= $readingGoal->target_books)

                <div class="mt-4 rounded-xl bg-sage/10 p-4">

                    <p class="text-sm font-semibold text-sage">
                        Congratulations! You have achieved your reading goal.
                    </p>

                </div>

            @else

                <p class="mt-3 text-sm text-muted">

                    {{ number_format(max(0, $readingGoal->target_books - $completedThisYear)) }}

                    more books to reach your goal. Keep turning those pages!

                </p>

            @endif

        @else

            <div class="rounded-xl border border-dashed border-border bg-cream p-6 text-center">

                <h3 class="font-heading text-lg font-semibold text-espresso">
                    Your next chapter starts with a goal.
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-muted">
                    Set an annual reading target and celebrate your progress throughout the year.
                </p>

                <a href="{{ route('goals.create') }}"
                   class="mt-5 inline-flex rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90">

                    Set Reading Goal

                </a>

            </div>

        @endif

    </section>

    {{-- Account Settings --}}
    <section>

        <div class="mb-6">

            <h2 class="font-heading text-2xl font-semibold text-espresso">
                Account Settings
            </h2>

            <p class="mt-1 text-sm text-muted">
                Manage your personal information and account security.
            </p>

        </div>

        <div class="space-y-6">

            {{-- Personal Information Form --}}
            <div id="personal-information"
                 class="scroll-mt-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                @include('profile.partials.update-profile-information-form')

            </div>

            {{-- Change Password Form --}}
            <div id="change-password"
                 class="scroll-mt-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                @include('profile.partials.update-password-form')

            </div>

            {{-- Delete Account Form --}}
            <div id="delete-account"
                 class="scroll-mt-6 rounded-card border border-rose/30 bg-white p-6 shadow-soft sm:p-8">

                @include('profile.partials.delete-user-form')

            </div>

        </div>

    </section>

    {{-- Closing Banner --}}
    <div class="mt-8 rounded-card bg-beige px-6 py-8 text-center">

        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            Between Pages
        </p>

        <p class="font-heading text-xl italic leading-relaxed text-espresso">
            Your story is still being written, one page at a time.
        </p>

    </div>

</x-app-layout>
