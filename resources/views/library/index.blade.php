<x-app-layout>

    @php
        $statuses = [
            'all' => 'All Books',
            'want_to_read' => 'Want to Read',
            'reading' => 'Reading',
            'completed' => 'Completed',
            'on_hold' => 'On Hold',
            'dropped' => 'Dropped',
        ];

        $statusColors = [
            'want_to_read' => 'bg-beige text-mocha',
            'reading' => 'bg-sage/20 text-espresso',
            'completed' => 'bg-green-100 text-green-700',
            'on_hold' => 'bg-amber-100 text-amber-700',
            'dropped' => 'bg-rose/20 text-espresso',
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Page Heading --}}
        <section class="flex flex-wrap items-center justify-between gap-4">

            <div>

                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                    Your personal collection
                </p>

                <h1 class="font-heading text-4xl font-semibold text-espresso">
                    My Library
                </h1>

                <p class="mt-3 text-sm text-muted">
                    Every book has a place in your reading journey.
                </p>

            </div>

            <div class="flex flex-wrap gap-3">

                @if (Route::has('library.manual.create'))

                    <a href="{{ route('library.manual.create') }}"
                        class="rounded-xl border border-border bg-white px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-beige">
                        + Add Manually
                    </a>

                @endif

                <a href="{{ route('discover.index') }}"
                    class="rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">
                    + Discover Books
                </a>

            </div>

        </section>

        {{-- Success Message --}}
        @if (session('success'))

            <div class="rounded-xl border border-sage/30 bg-sage/10 p-4 text-sm text-espresso">
                {{ session('success') }}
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

        {{-- Library Summary --}}
        <section class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">

            @foreach ($statuses as $key => $label)

                <a href="{{ route('library.index', ['status' => $key, 'q' => $query]) }}"
                    class="rounded-card border p-5 shadow-soft transition hover:-translate-y-1
                    {{ $status === $key
                        ? 'border-mocha bg-mocha text-white'
                        : 'border-border bg-white text-espresso' }}">

                    <p class="text-xs font-medium">
                        {{ $label }}
                    </p>

                    <p class="mt-2 font-heading text-3xl font-semibold">
                        {{ $counts[$key] }}
                    </p>

                </a>

            @endforeach

        </section>

        {{-- Search and Filter --}}
        <section class="rounded-card border border-border bg-white p-5 shadow-soft">

            <form method="GET"
                action="{{ route('library.index') }}"
                class="flex flex-col gap-3 md:flex-row">

                <input
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    maxlength="150"
                    aria-label="Search your library"
                    placeholder="Search your library by title or author..."
                    class="flex-1 rounded-xl border-border bg-cream px-4 py-3 text-sm focus:border-mocha focus:ring-mocha"
                />

                <select
                    name="status"
                    aria-label="Filter by reading status"
                    class="rounded-xl border-border bg-cream px-4 py-3 text-sm focus:border-mocha focus:ring-mocha">

                    @foreach ($statuses as $key => $label)

                        <option value="{{ $key }}" @selected($status === $key)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

                <button type="submit"
                    class="rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">
                    Search
                </button>

                <a href="{{ route('library.index') }}"
                    class="rounded-xl border border-border px-5 py-3 text-center text-sm font-semibold text-mocha hover:bg-cream">
                    Reset
                </a>

            </form>

        </section>

        {{-- Empty Library --}}
        @if ($library->isEmpty())

            <section class="rounded-card border border-dashed border-border bg-white px-6 py-16 text-center">

                <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-beige">
                    <x-application-logo class="h-12 w-12 text-mocha" />
                </div>

                @if ($counts['all'] === 0)

                    <h2 class="font-heading text-2xl font-semibold">
                        Your bookshelf is waiting
                    </h2>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">
                        Start building your personal collection by discovering
                        books you love and adding them to your library.
                    </p>

                    <a href="{{ route('discover.index') }}"
                        class="mt-6 inline-flex rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white">
                        Discover Books
                    </a>

                @else

                    <h2 class="font-heading text-2xl font-semibold">
                        No matching books
                    </h2>

                    <p class="mt-3 text-sm text-muted">
                        Try a different search or reading status.
                    </p>

                    <a href="{{ route('library.index') }}"
                        class="mt-6 inline-flex rounded-xl bg-beige px-6 py-3 text-sm font-semibold text-mocha">
                        Clear Filters
                    </a>

                @endif

            </section>

        @else

            {{-- Collection Heading --}}
            <section class="flex flex-wrap items-center justify-between gap-3">

                <h2 class="font-heading text-2xl font-semibold">
                    {{ $statuses[$status] }}
                </h2>

                <p class="text-sm text-muted">
                    {{ $library->total() }}
                    {{ $library->total() === 1 ? 'title' : 'titles' }}
                </p>

            </section>

            {{-- Library Cards --}}
            <section class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">

                @foreach ($library as $userBook)

                    @php
                        $progress = $userBook->progress_percentage;
                        $totalPages = $userBook->display_total_pages;
                    @endphp

                    <article class="flex flex-col overflow-hidden rounded-card border border-border bg-white shadow-soft transition hover:-translate-y-1 hover:shadow-card">

                        {{-- Personalized Book Cover --}}
                        <div class="relative flex h-64 items-center justify-center bg-beige/50 p-5">

                            @if ($userBook->display_cover_url)

                                <img
                                    src="{{ $userBook->display_cover_url }}"
                                    alt="Cover of {{ $userBook->display_title }}"
                                    loading="lazy"
                                    referrerpolicy="no-referrer"
                                    class="max-h-full max-w-full rounded-md object-contain shadow-card"
                                    onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                />

                                <div class="hidden text-center">

                                    <x-application-logo class="mx-auto h-16 w-16 text-mocha" />

                                    <p class="mt-3 text-xs text-muted">
                                        Cover unavailable
                                    </p>

                                </div>

                            @else

                                <div class="text-center">

                                    <x-application-logo class="mx-auto h-16 w-16 text-mocha" />

                                    <p class="mt-3 text-xs text-muted">
                                        Cover unavailable
                                    </p>

                                </div>

                            @endif

                            {{-- Reading Status --}}
                            <span class="absolute left-3 top-3 rounded-full px-3 py-1 text-xs font-semibold
                                {{ $statusColors[$userBook->status] ?? 'bg-beige text-mocha' }}">

                                {{ $userBook->status_label }}

                            </span>

                            {{-- Interactive Favorite Button --}}
                            <div class="absolute right-3 top-3 z-10">

                                <x-favorite-button
                                    :user-book="$userBook"
                                    size="sm"
                                />

                            </div>

                        </div>

                        {{-- Personalized Book Information --}}
                        <div class="flex flex-1 flex-col p-5">

                            <h3 class="line-clamp-2 font-heading text-lg font-semibold text-espresso">
                                {{ $userBook->display_title }}
                            </h3>

                            <p class="mt-2 line-clamp-2 text-sm text-muted">
                                {{ $userBook->display_author }}
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2">

                                @if ($userBook->display_publication_year)

                                    <span class="rounded-full bg-beige/60 px-3 py-1 text-xs text-mocha">
                                        {{ $userBook->display_publication_year }}
                                    </span>

                                @endif

                                @if ($totalPages)

                                    <span class="rounded-full bg-cream px-3 py-1 text-xs text-muted">

                                        {{ $totalPages }} pages

                                        @if ($userBook->custom_total_pages === null)
                                            (approx.)
                                        @endif

                                    </span>

                                @endif

                                @if ($userBook->book_format)

                                    <span class="rounded-full bg-sage/10 px-3 py-1 text-xs text-espresso">
                                        {{ $userBook->format_label }}
                                    </span>

                                @endif

                            </div>

                            {{-- Genre --}}
                            @if ($userBook->display_genre)

                                <p class="mt-3 line-clamp-1 text-xs text-muted">
                                    {{ $userBook->display_genre }}
                                </p>

                            @endif

                            {{-- Personal Collection Information --}}
                            <div class="mt-4 space-y-2 rounded-xl bg-cream p-3">

                                <div class="flex items-center justify-between gap-2 text-xs">

                                    <span class="text-muted">
                                        Quantity
                                    </span>

                                    <span class="font-semibold text-espresso">

                                        {{ $userBook->quantity ?? 1 }}

                                        {{ ($userBook->quantity ?? 1) === 1
                                            ? 'copy'
                                            : 'copies' }}

                                    </span>

                                </div>

                                @if ($userBook->acquisition_type)

                                    <div class="flex items-center justify-between gap-2 text-xs">

                                        <span class="text-muted">
                                            Acquisition
                                        </span>

                                        <span class="font-semibold text-espresso">
                                            {{ $userBook->acquisition_label }}
                                        </span>

                                    </div>

                                @endif

                                @if ($userBook->purchase_price !== null)

                                    <div class="flex items-center justify-between gap-2 text-xs">

                                        <span class="text-muted">
                                            Purchase Price
                                        </span>

                                        <span class="font-semibold text-mocha">
                                            ₱{{ number_format($userBook->purchase_price, 2) }}
                                        </span>

                                    </div>

                                @endif

                            </div>

                            {{-- Reading Progress --}}
                            <div class="mt-5">

                                <div class="mb-2 flex items-center justify-between text-xs">

                                    <span class="font-medium text-muted">
                                        Reading Progress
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

                                <p class="mt-2 text-xs text-muted">

                                    {{ $userBook->current_page }}

                                    @if ($totalPages)
                                        / {{ $totalPages }}
                                    @endif

                                    pages read

                                </p>

                            </div>

                            {{-- Book Actions --}}
                            <div class="mt-auto space-y-2 pt-5">

                                <a href="{{ route('library.show', $userBook->id) }}"
                                    class="block rounded-xl bg-mocha px-3 py-3 text-center text-xs font-semibold text-white transition hover:bg-espresso">
                                    View Details
                                </a>

                                <div class="grid grid-cols-2 gap-2">

                                    <a href="{{ route('library.details.edit', $userBook->id) }}"
                                        class="rounded-xl border border-border px-3 py-3 text-center text-xs font-semibold text-mocha transition hover:bg-cream">
                                        Edit Details
                                    </a>

                                    <a href="{{ route('library.edit', $userBook->id) }}"
                                        class="rounded-xl border border-border px-3 py-3 text-center text-xs font-semibold text-mocha transition hover:bg-cream">
                                        Edit Progress
                                    </a>

                                </div>

                            </div>

                        </div>

                    </article>

                @endforeach

            </section>

            {{-- Pagination --}}
            <section class="py-4">
                {{ $library->links() }}
            </section>

        @endif

    </div>

</x-app-layout>