<x-app-layout>

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Page Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                    Your reading journey
                </p>

                <h1 class="mt-2 font-heading text-3xl font-semibold text-espresso sm:text-4xl">
                    Reading Goals
                </h1>

                <p class="mt-3 text-sm text-muted">
                    Set your own pace and celebrate every book you finish.
                </p>

            </div>

            @if (!$currentGoal)

                <a href="{{ route('goals.create') }}"
                    class="rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                    + Set Reading Goal

                </a>

            @else

                <a href="{{ route('goals.edit', $currentGoal->id) }}"
                    class="rounded-xl border border-border bg-white px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-beige">

                    Edit Reading Goal

                </a>

            @endif

        </div>

        {{-- Success Message --}}
        @if (session('success'))

            <div x-data="{ visible: true }"
                x-show="visible"
                class="flex items-center justify-between gap-4 rounded-xl border border-sage/30 bg-sage/10 p-4 text-sm text-espresso">

                <span>{{ session('success') }}</span>

                <button type="button"
                    x-on:click="visible = false"
                    aria-label="Dismiss message"
                    class="text-xl font-semibold text-sage">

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

        {{-- Reading Challenge Banner --}}
        <section class="relative overflow-hidden rounded-card bg-espresso p-8 text-white shadow-card sm:p-10">

            <div class="relative z-10 max-w-2xl">

                <p class="text-xs font-semibold uppercase tracking-widest text-beige">
                    {{ $year }} Reading Challenge
                </p>

                <h2 class="mt-4 font-heading text-3xl font-semibold sm:text-4xl">
                    A year full of stories
                </h2>

                <p class="mt-4 max-w-lg text-sm leading-relaxed text-beige sm:text-base">

                    Reading is not a race. Every page you turn is a small
                    achievement worth celebrating.

                </p>

                <a href="{{ route('library.index') }}"
                    class="mt-6 inline-flex rounded-xl bg-beige px-6 py-3 text-sm font-semibold text-espresso transition hover:bg-white">

                    Explore My Library

                </a>

            </div>

            <div class="pointer-events-none absolute -bottom-12 -right-8 opacity-10">

                <x-application-logo class="h-64 w-64 text-white" />

            </div>

        </section>

        {{-- Overall Statistics --}}
        <section class="grid gap-5 sm:grid-cols-3">

            {{-- Books Completed --}}
            <div class="rounded-card border border-border bg-white p-6 shadow-soft">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sage/20 text-sage">

                    <svg class="h-6 w-6"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6"/>

                    </svg>

                </div>

                <p class="mt-5 text-sm font-medium text-muted">
                    Completed This Year
                </p>

                <p class="mt-2 font-heading text-4xl font-semibold text-espresso">
                    {{ $completedThisYear }}
                </p>

                <p class="mt-2 text-xs text-muted">
                    Books finished in {{ $year }}
                </p>

            </div>

            {{-- Total Reading Goals --}}
            <div class="rounded-card border border-border bg-white p-6 shadow-soft">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-beige/60 text-mocha">

                    <svg class="h-6 w-6"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7">

                        <circle cx="12" cy="12" r="9"/>
                        <circle cx="12" cy="12" r="5"/>
                        <circle cx="12" cy="12" r="1.5"/>

                    </svg>

                </div>

                <p class="mt-5 text-sm font-medium text-muted">
                    Total Reading Goals
                </p>

                <p class="mt-2 font-heading text-4xl font-semibold text-espresso">
                    {{ $totalGoals }}
                </p>

                <p class="mt-2 text-xs text-muted">
                    Annual challenges created
                </p>

            </div>

            {{-- Achieved Goals --}}
            <div class="rounded-card border border-border bg-white p-6 shadow-soft">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose/20 text-rose">

                    <svg class="h-6 w-6"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M8 21h8M12 17v4"/>
                        <path d="M7 3h10v7a5 5 0 0 1-10 0z"/>
                        <path d="M7 5H3v3a4 4 0 0 0 4 4"/>
                        <path d="M17 5h4v3a4 4 0 0 1-4 4"/>

                    </svg>

                </div>

                <p class="mt-5 text-sm font-medium text-muted">
                    Achieved Goals
                </p>

                <p class="mt-2 font-heading text-4xl font-semibold text-espresso">
                    {{ $achievedGoals }}
                </p>

                <p class="mt-2 text-xs text-muted">
                    Reading challenges completed
                </p>

            </div>

        </section>

        {{-- Current Annual Reading Goal --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-4">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Your Annual Reading Goal
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Track your progress throughout {{ $year }}.
                    </p>

                </div>

                @if ($currentGoal)

                    <span class="rounded-full px-4 py-2 text-xs font-semibold
                        {{ $goalAchieved
                            ? 'bg-sage/20 text-espresso'
                            : 'bg-beige text-mocha' }}">

                        {{ $goalAchieved ? 'Goal Achieved' : 'In Progress' }}

                    </span>

                @endif

            </div>

            @if ($currentGoal)

                <div class="mt-8 grid items-center gap-8 lg:grid-cols-[280px_1fr]">

                    {{-- Circular Progress --}}
                    <div class="text-center">

                        <div class="relative mx-auto h-56 w-56">

                            <svg viewBox="0 0 120 120"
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

                                <p class="font-heading text-5xl font-semibold text-mocha">
                                    {{ $goalProgress }}%
                                </p>

                                <p class="mt-2 text-xs text-muted">
                                    Completed
                                </p>

                            </div>

                        </div>

                        <p class="mt-5 font-heading text-2xl font-semibold text-espresso">

                            {{ $completedThisYear }} of {{ $targetBooks }}

                        </p>

                        <p class="mt-2 text-sm text-muted">
                            Books completed
                        </p>

                    </div>

                    {{-- Goal Details --}}
                    <div>

                        <div class="grid gap-3 sm:grid-cols-3">

                            <div class="rounded-xl border border-border bg-cream p-5 text-center">

                                <p class="text-xs font-medium text-muted">
                                    Target
                                </p>

                                <p class="mt-3 font-heading text-3xl font-semibold text-mocha">
                                    {{ $targetBooks }}
                                </p>

                                <p class="mt-1 text-xs text-muted">
                                    Books
                                </p>

                            </div>

                            <div class="rounded-xl border border-border bg-cream p-5 text-center">

                                <p class="text-xs font-medium text-muted">
                                    Completed
                                </p>

                                <p class="mt-3 font-heading text-3xl font-semibold text-sage">
                                    {{ $completedThisYear }}
                                </p>

                                <p class="mt-1 text-xs text-muted">
                                    Books
                                </p>

                            </div>

                            <div class="rounded-xl border border-border bg-cream p-5 text-center">

                                <p class="text-xs font-medium text-muted">
                                    Remaining
                                </p>

                                <p class="mt-3 font-heading text-3xl font-semibold text-espresso">
                                    {{ $remainingBooks }}
                                </p>

                                <p class="mt-1 text-xs text-muted">
                                    Books
                                </p>

                            </div>

                        </div>

                        {{-- Motivation Message --}}
                        <div class="mt-6 rounded-xl border border-border p-5
                            {{ $goalAchieved ? 'bg-sage/10' : 'bg-beige/40' }}">

                            @if ($goalAchieved)

                                <h3 class="font-heading text-xl font-semibold text-espresso">
                                    Congratulations, Reader!
                                </h3>

                                <p class="mt-3 text-sm leading-relaxed text-muted">

                                    You've successfully achieved your
                                    {{ $year }} reading goal.
                                    Every story you finished is a wonderful achievement.

                                </p>

                                @if ($completedThisYear > $targetBooks)

                                    <p class="mt-3 text-sm font-semibold text-sage">

                                        You exceeded your goal by
                                        {{ $completedThisYear - $targetBooks }}

                                        {{ ($completedThisYear - $targetBooks) === 1
                                            ? 'book'
                                            : 'books' }}!

                                    </p>

                                @endif

                            @else

                                <h3 class="font-heading text-xl font-semibold text-espresso">
                                    Keep turning those pages
                                </h3>

                                <p class="mt-3 text-sm leading-relaxed text-muted">

                                    You have {{ $remainingBooks }}

                                    {{ $remainingBooks === 1 ? 'book' : 'books' }}

                                    left to reach your reading goal.
                                    Take it one chapter at a time.

                                </p>

                            @endif

                        </div>

                        {{-- Linear Progress --}}
                        <div class="mt-6">

                            <div class="mb-3 flex items-center justify-between text-xs">

                                <span class="font-medium text-muted">
                                    Overall Progress
                                </span>

                                <span class="font-semibold text-mocha">
                                    {{ $goalProgress }}%
                                </span>

                            </div>

                            <div class="h-3 overflow-hidden rounded-full bg-beige">

                                <div class="h-full rounded-full bg-sage transition-all"
                                    style="width: {{ $goalProgress }}%">
                                </div>

                            </div>

                        </div>

                        {{-- Goal Actions --}}
                        <div class="mt-6 flex flex-wrap gap-3">

                            <a href="{{ route('goals.edit', $currentGoal->id) }}"
                                class="rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                                Edit Reading Goal

                            </a>

                            <a href="{{ route('library.index', ['status' => 'completed']) }}"
                                class="rounded-xl border border-border px-5 py-3 text-sm font-semibold text-mocha transition hover:bg-cream">

                                View Completed Books

                            </a>

                        </div>

                    </div>

                </div>

            @else

                {{-- Empty Reading Goal State --}}
                <div class="mt-8 rounded-xl border border-dashed border-border bg-cream px-6 py-12 text-center">

                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-beige text-mocha">

                        <svg class="h-10 w-10"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5">

                            <circle cx="12" cy="12" r="9"/>
                            <circle cx="12" cy="12" r="5"/>
                            <circle cx="12" cy="12" r="1.5"/>

                        </svg>

                    </div>

                    <h3 class="mt-6 font-heading text-2xl font-semibold text-espresso">
                        Your next chapter starts here
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">

                        You haven't set a reading goal for {{ $year }} yet.
                        Choose a target that feels right for you and
                        start celebrating your reading achievements.

                    </p>

                    @if ($completedThisYear > 0)

                        <div class="mx-auto mt-6 max-w-sm rounded-xl border border-border bg-white p-4">

                            <p class="text-sm font-semibold text-mocha">

                                You've already completed
                                {{ $completedThisYear }}

                                {{ $completedThisYear === 1 ? 'book' : 'books' }}

                                this year!

                            </p>

                            <p class="mt-2 text-xs text-muted">
                                These books will automatically count toward your new goal.
                            </p>

                        </div>

                    @endif

                    <a href="{{ route('goals.create') }}"
                        class="mt-7 inline-flex rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                        + Create My Reading Goal

                    </a>

                </div>

            @endif

            {{-- Goal Information --}}
            <div class="mt-8 rounded-xl border border-border bg-beige/30 p-4">

                <p class="text-xs leading-relaxed text-muted">

                    Your reading progress is automatically calculated
                    using books marked as completed with a completion
                    date within the corresponding year. Updating your
                    reading records will update your goal progress.

                </p>

            </div>

        </section>

        {{-- Recently Completed Books --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-4">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Recently Completed Books
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Stories you've finished this year.
                    </p>

                </div>

                <a href="{{ route('library.index', ['status' => 'completed']) }}"
                    class="text-sm font-semibold text-mocha hover:underline">

                    View All &rarr;

                </a>

            </div>

            @if ($recentlyCompleted->isNotEmpty())

                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ($recentlyCompleted as $userBook)

                        <article class="rounded-xl border border-border bg-cream p-4">

                            <div class="flex items-start gap-4">

                                {{-- Book Cover --}}
                                <a href="{{ route('library.show', $userBook->id) }}"
                                    class="flex h-32 w-20 shrink-0 items-center justify-center rounded-lg bg-beige p-2">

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

                                            <x-application-logo class="h-10 w-10 text-mocha" />

                                        </div>

                                    @else

                                        <x-application-logo class="h-10 w-10 text-mocha" />

                                    @endif

                                </a>

                                {{-- Book Information --}}
                                <div class="min-w-0 flex-1">

                                    <div class="flex items-start justify-between gap-2">

                                        <a href="{{ route('library.show', $userBook->id) }}"
                                            class="break-words font-heading text-base font-semibold text-espresso hover:text-mocha">

                                            {{ $userBook->display_title }}

                                        </a>

                                        <x-favorite-button
                                            :user-book="$userBook"
                                            size="sm"
                                        />

                                    </div>

                                    <p class="mt-2 text-xs text-muted">
                                        {{ $userBook->display_author }}
                                    </p>

                                    <span class="mt-3 inline-flex rounded-full bg-sage/20 px-3 py-1 text-xs font-semibold text-espresso">

                                        Completed

                                    </span>

                                    <p class="mt-3 text-xs text-muted">

                                        Finished:
                                        {{ $userBook->finished_at?->format('M j, Y') ?? 'Not specified' }}

                                    </p>

                                    @if ($userBook->rating)

                                        <div class="mt-2 flex items-center gap-0.5">

                                            @for ($star = 1; $star <= 5; $star++)

                                                <span class="text-sm {{ $star <= $userBook->rating ? 'text-amber-500' : 'text-beige' }}">

                                                    &#9733;

                                                </span>

                                            @endfor

                                        </div>

                                    @endif

                                </div>

                            </div>

                            <a href="{{ route('library.show', $userBook->id) }}"
                                class="mt-4 block rounded-lg border border-border bg-white px-4 py-2.5 text-center text-xs font-semibold text-mocha transition hover:bg-beige/40">

                                View Book Details

                            </a>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="mt-6 rounded-xl border border-dashed border-border bg-cream px-6 py-10 text-center">

                    <x-application-logo class="mx-auto h-12 w-12 text-mocha" />

                    <h3 class="mt-4 font-heading text-lg font-semibold text-espresso">
                        More stories are waiting for you
                    </h3>

                    <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-muted">

                        You haven't completed any books this year yet.
                        Your finished books will appear here automatically.

                    </p>

                    <a href="{{ route('library.index', ['status' => 'reading']) }}"
                        class="mt-5 inline-flex text-sm font-semibold text-mocha hover:underline">

                        Continue Reading &rarr;

                    </a>

                </div>

            @endif

        </section>

        {{-- Previous Reading Goals --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <div>

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Previous Reading Goals
                </h2>

                <p class="mt-2 text-sm text-muted">
                    Look back at your past reading challenges.
                </p>

            </div>

            @if ($previousGoals->isNotEmpty())

                <div class="mt-6 space-y-5">

                    @foreach ($previousGoals as $goal)

                        <article class="rounded-xl border border-border bg-cream p-5 sm:p-6">

                            <div class="flex flex-wrap items-start justify-between gap-4">

                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                                        Annual Reading Challenge
                                    </p>

                                    <h3 class="mt-2 font-heading text-2xl font-semibold text-espresso">
                                        {{ $goal->year }}
                                    </h3>

                                    <p class="mt-2 text-sm text-muted">

                                        {{ $goal->completed_books }} of
                                        {{ $goal->target_books }} books completed

                                    </p>

                                </div>

                                <span class="rounded-full px-4 py-2 text-xs font-semibold
                                    {{ $goal->is_achieved
                                        ? 'bg-sage/20 text-espresso'
                                        : 'bg-beige text-mocha' }}">

                                    {{ $goal->is_achieved
                                        ? 'Goal Achieved'
                                        : 'Goal Not Reached' }}

                                </span>

                            </div>

                            {{-- Historical Goal Progress --}}
                            <div class="mt-6">

                                <div class="mb-3 flex items-center justify-between text-xs">

                                    <span class="text-muted">
                                        Reading Progress
                                    </span>

                                    <span class="font-semibold text-mocha">
                                        {{ $goal->progress }}%
                                    </span>

                                </div>

                                <div class="h-2.5 overflow-hidden rounded-full bg-beige">

                                    <div class="h-full rounded-full bg-sage"
                                        style="width: {{ $goal->progress }}%">
                                    </div>

                                </div>

                            </div>

                            <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-border pt-5">

                                <p class="text-xs text-muted">

                                    @if ($goal->is_achieved)

                                        A wonderful reading achievement.

                                    @else

                                        {{ $goal->remaining_books }}

                                        {{ $goal->remaining_books === 1
                                            ? 'book'
                                            : 'books' }}

                                        short of the target.

                                    @endif

                                </p>

                                <div class="flex flex-wrap items-center gap-3">

                                    <a href="{{ route('goals.edit', $goal->id) }}"
                                        class="rounded-lg border border-border bg-white px-4 py-2 text-xs font-semibold text-mocha transition hover:bg-beige">

                                        Edit Goal

                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('goals.destroy', $goal->id) }}"
                                        onsubmit="return confirm('Delete this reading goal? Your reading records will not be affected.');">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg border border-rose/30 px-4 py-2 text-xs font-semibold text-rose transition hover:bg-rose/10">

                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                {{-- Empty Previous Goals --}}
                <div class="mt-6 rounded-xl border border-dashed border-border bg-cream px-6 py-10 text-center">

                    <h3 class="font-heading text-lg font-semibold text-espresso">
                        A new reading tradition
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">

                        You don't have any previous reading goals yet.
                        Your annual reading challenges will appear here
                        as the years go by.

                    </p>

                </div>

            @endif

        </section>

        {{-- Delete Current Goal --}}
        @if ($currentGoal)

            <section class="rounded-card border border-red-200 bg-white p-6 sm:p-8">

                <h2 class="font-heading text-xl font-semibold text-red-700">
                    Remove Reading Goal
                </h2>

                <p class="mt-3 text-sm leading-relaxed text-muted">

                    You can remove your current annual reading goal
                    if you no longer wish to track it.

                </p>

                <p class="mt-2 text-xs text-muted">

                    Deleting your goal will not remove your books,
                    reading progress, reviews, or completion records.

                </p>

                <form
                    method="POST"
                    action="{{ route('goals.destroy', $currentGoal->id) }}"
                    onsubmit="return confirm('Are you sure you want to delete your annual reading goal?');"
                    class="mt-5">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="rounded-xl border border-red-200 bg-red-50 px-6 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">

                        Delete Reading Goal

                    </button>

                </form>

            </section>

        @endif

        {{-- Closing Message --}}
        <section class="rounded-card border border-border bg-beige/40 p-8 text-center">

            <x-application-logo class="mx-auto h-10 w-10 text-mocha" />

            <p class="mt-4 font-heading text-xl italic text-espresso">
                Every page is a new beginning.
            </p>

            <p class="mt-2 text-xs text-muted">
                One book, one chapter, one achievement at a time.
            </p>

        </section>

    </div>

</x-app-layout>