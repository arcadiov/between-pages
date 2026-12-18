<x-app-layout>

    @php
        $statusColors = [
            'want_to_read' => 'bg-beige text-mocha',
            'reading' => 'bg-sage/20 text-espresso',
            'completed' => 'bg-green-100 text-green-700',
            'on_hold' => 'bg-amber-100 text-amber-700',
            'dropped' => 'bg-rose/20 text-espresso',
        ];

        $ratingLabels = [
            1 => 'Not for me',
            2 => 'It was okay',
            3 => 'I liked it',
            4 => 'I really liked it',
            5 => 'Absolutely loved it',
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Page Heading --}}
        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>

                <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                    Your thoughts between the pages
                </p>

                <h1 class="mt-2 font-heading text-3xl font-semibold text-espresso sm:text-4xl">
                    Reading Journal
                </h1>

                <p class="mt-3 text-sm text-muted">
                    Every book leaves a little something behind.
                    Keep your thoughts, ratings, and reflections here.
                </p>

            </div>

            <a href="#new-entry"
                class="rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                + Write a Journal Entry

            </a>

        </div>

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

        {{-- Journal Summary --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">

            {{-- Total Entries --}}
            <div class="rounded-card border border-border bg-white p-5 shadow-soft">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-beige/60">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6 text-mocha"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="M8 7h8M8 11h8M8 15h5"/>

                    </svg>

                </div>

                <p class="mt-4 text-xs font-medium text-muted">
                    Journal Entries
                </p>

                <p class="mt-2 font-heading text-3xl font-semibold text-espresso">
                    {{ $totalEntries }}
                </p>

            </div>

            {{-- Reviewed Books --}}
            <div class="rounded-card border border-border bg-white p-5 shadow-soft">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sage/20">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6 text-sage"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M12 20h9"/>
                        <path d="m16 4 4 4L8 20l-5 1 1-5Z"/>

                    </svg>

                </div>

                <p class="mt-4 text-xs font-medium text-muted">
                    Reviewed Books
                </p>

                <p class="mt-2 font-heading text-3xl font-semibold text-espresso">
                    {{ $reviewedBooks }}
                </p>

            </div>

            {{-- Rated Books --}}
            <div class="rounded-card border border-border bg-white p-5 shadow-soft">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6 text-amber-600"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linejoin="round">

                        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9Z"/>

                    </svg>

                </div>

                <p class="mt-4 text-xs font-medium text-muted">
                    Rated Books
                </p>

                <p class="mt-2 font-heading text-3xl font-semibold text-espresso">
                    {{ $ratedBooks }}
                </p>

            </div>

            {{-- Average Rating --}}
            <div class="rounded-card border border-border bg-white p-5 shadow-soft">

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose/10">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6 text-rose"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M4 19V5M4 19h16M8 15v-4M12 15V7M16 15v-6"/>

                    </svg>

                </div>

                <p class="mt-4 text-xs font-medium text-muted">
                    Average Rating
                </p>

                <p class="mt-2 font-heading text-3xl font-semibold text-espresso">

                    {{ $ratedBooks > 0 ? number_format($averageRating, 1) : '—' }}

                    @if ($ratedBooks > 0)
                        <span class="text-sm text-muted">/ 5</span>
                    @endif

                </p>

            </div>

        </div>

        {{-- Rating Distribution --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <div class="grid gap-8 lg:grid-cols-[1fr_2fr]">

                <div class="flex flex-col justify-center">

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Your Reading Taste
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-muted">
                        A little glimpse into how you feel about
                        the books you've encountered along the way.
                    </p>

                    <div class="mt-5 flex items-center gap-3">

                        <span class="font-heading text-5xl font-semibold text-mocha">

                            {{ $ratedBooks > 0 ? number_format($averageRating, 1) : '—' }}

                        </span>

                        <div>

                            <div class="flex gap-1">

                                @for ($star = 1; $star <= 5; $star++)

                                    <span class="text-xl {{ $star <= round($averageRating) ? 'text-amber-500' : 'text-beige' }}">
                                        &#9733;
                                    </span>

                                @endfor

                            </div>

                            <p class="mt-1 text-xs text-muted">
                                Based on {{ $ratedBooks }} rated
                                {{ $ratedBooks === 1 ? 'book' : 'books' }}
                            </p>

                        </div>

                    </div>

                </div>

                <div class="space-y-4">

                    @for ($star = 5; $star >= 1; $star--)

                        @php
                            $count = $ratingDistribution[$star] ?? 0;

                            $percentage = $ratedBooks > 0
                                ? round(($count / $ratedBooks) * 100)
                                : 0;
                        @endphp

                        <div class="flex items-center gap-4">

                            <span class="w-10 shrink-0 text-sm font-medium text-espresso">
                                {{ $star }}
                                <span class="text-amber-500">&#9733;</span>
                            </span>

                            <div class="h-3 flex-1 overflow-hidden rounded-full bg-cream">

                                <div
                                    class="h-full rounded-full bg-mocha transition-all"
                                    style="width: {{ $percentage }}%">
                                </div>

                            </div>

                            <span class="w-8 text-right text-xs text-muted">
                                {{ $count }}
                            </span>

                            <span class="w-10 text-right text-xs text-muted">
                                {{ $percentage }}%
                            </span>

                        </div>

                    @endfor

                </div>

            </div>

        </section>

        {{-- Create Journal Entry --}}
        <section
            id="new-entry"
            class="scroll-mt-8 rounded-card border border-border bg-beige/40 p-6 sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-4">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        A New Reflection
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Choose a book from your library and share your thoughts.
                    </p>

                </div>

                <a href="{{ route('library.index') }}"
                    class="text-sm font-semibold text-mocha hover:underline">

                    Browse My Library &rarr;

                </a>

            </div>

            @if ($availableBooks->isNotEmpty())

                <div
                    x-data="{
                        selectedBook: '',
                        routes: @js($availableBooks->mapWithKeys(fn ($book) => [
                            $book->id => route('journal.edit', $book->id)
                        ])->all())
                    }"
                    class="mt-6 flex flex-col gap-3 sm:flex-row">

                    <div class="flex-1">

                        <label for="journal_book" class="sr-only">
                            Select a book
                        </label>

                        <select
                            id="journal_book"
                            x-model="selectedBook"
                            class="block w-full rounded-xl border-border bg-white px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                            <option value="">
                                Select a book from your library
                            </option>

                            @foreach ($availableBooks as $availableBook)

                                <option value="{{ $availableBook->id }}">

                                    {{ $availableBook->display_title }}
                                    — {{ $availableBook->display_author }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <button
                        type="button"
                        disabled
                        x-bind:disabled="!selectedBook"
                        x-on:click="if (routes[selectedBook]) window.location.href = routes[selectedBook]"
                        class="rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso disabled:cursor-not-allowed disabled:opacity-50">

                        Write Entry

                    </button>

                </div>

            @else

                <div class="mt-5 rounded-xl border border-border bg-white p-5">

                    @if ($totalEntries > 0)

                        <p class="text-sm font-semibold text-espresso">
                            All your library books have journal entries.
                        </p>

                        <p class="mt-2 text-xs text-muted">
                            You can edit your existing entries or add more books to your library.
                        </p>

                    @else

                        <p class="text-sm font-semibold text-espresso">
                            Your library is waiting to be filled.
                        </p>

                        <p class="mt-2 text-xs text-muted">
                            Add a book to your personal library before writing a journal entry.
                        </p>

                    @endif

                    <a href="{{ route('discover.index') }}"
                        class="mt-4 inline-flex text-sm font-semibold text-mocha hover:underline">

                        + Discover More Books

                    </a>

                </div>

            @endif

        </section>

        {{-- Journal Entries Heading --}}
        <div>

            <h2 class="font-heading text-2xl font-semibold text-espresso">
                My Journal Entries
            </h2>

            <p class="mt-2 text-sm text-muted">
                A collection of your thoughts and reading memories.
            </p>

        </div>

        {{-- Search and Filters --}}
        <section class="rounded-card border border-border bg-white p-5 shadow-soft">

            <form
                method="GET"
                action="{{ route('journal.index') }}"
                class="grid gap-4 lg:grid-cols-[1fr_180px_180px_auto]">

                {{-- Search --}}
                <div>

                    <label for="q"
                        class="mb-2 block text-xs font-semibold text-muted">

                        Search Journal

                    </label>

                    <input
                        type="search"
                        id="q"
                        name="q"
                        value="{{ $query }}"
                        maxlength="150"
                        placeholder="Search by title or author..."
                        class="block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted focus:border-mocha focus:ring-mocha"
                    />

                </div>

                {{-- Rating Filter --}}
                <div>

                    <label for="rating"
                        class="mb-2 block text-xs font-semibold text-muted">

                        Filter by Rating

                    </label>

                    <select
                        id="rating"
                        name="rating"
                        class="block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                        <option value="all" @selected($rating === 'all')>
                            All Ratings
                        </option>

                        @for ($star = 5; $star >= 1; $star--)

                            <option
                                value="{{ $star }}"
                                @selected((string) $rating === (string) $star)>

                                {{ $star }} {{ $star === 1 ? 'Star' : 'Stars' }}

                            </option>

                        @endfor

                        <option value="unrated" @selected($rating === 'unrated')>
                            Unrated
                        </option>

                    </select>

                </div>

                {{-- Sort --}}
                <div>

                    <label for="sort"
                        class="mb-2 block text-xs font-semibold text-muted">

                        Sort By

                    </label>

                    <select
                        id="sort"
                        name="sort"
                        class="block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                        <option value="recent" @selected($sort === 'recent')>
                            Recently Updated
                        </option>

                        <option value="highest" @selected($sort === 'highest')>
                            Highest Rated
                        </option>

                        <option value="lowest" @selected($sort === 'lowest')>
                            Lowest Rated
                        </option>

                    </select>

                </div>

                {{-- Filter Actions --}}
                <div class="flex items-end gap-2">

                    <button
                        type="submit"
                        class="rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                        Apply

                    </button>

                    <a href="{{ route('journal.index') }}"
                        class="rounded-xl border border-border px-4 py-3 text-sm font-semibold text-mocha hover:bg-cream">

                        Clear

                    </a>

                </div>

            </form>

        </section>

        {{-- Result Count --}}
        @if ($entries->total() > 0)

            <p class="text-sm text-muted">

                Showing {{ $entries->firstItem() }}
                – {{ $entries->lastItem() }}
                of {{ $entries->total() }}
                {{ $entries->total() === 1 ? 'entry' : 'entries' }}

            </p>

        @endif

        {{-- Journal Entry Cards --}}
        @forelse ($entries as $entry)

            <article class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div class="grid gap-6 sm:grid-cols-[130px_1fr]">

                    {{-- Book Cover --}}
                    <div class="flex h-48 items-center justify-center rounded-xl bg-beige/40 p-3">

                        @if ($entry->display_cover_url)

                            <img
                                src="{{ $entry->display_cover_url }}"
                                alt="Cover of {{ $entry->display_title }}"
                                referrerpolicy="no-referrer"
                                loading="lazy"
                                class="max-h-full max-w-full rounded-md object-contain shadow-soft"
                                onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                            />

                            <div class="hidden text-center">

                                <x-application-logo class="mx-auto h-12 w-12 text-mocha" />

                                <p class="mt-2 text-xs text-muted">
                                    No cover
                                </p>

                            </div>

                        @else

                            <div class="text-center">

                                <x-application-logo class="mx-auto h-12 w-12 text-mocha" />

                                <p class="mt-2 text-xs text-muted">
                                    No cover
                                </p>

                            </div>

                        @endif

                    </div>

                    {{-- Journal Content --}}
                    <div class="min-w-0">

                        <div class="flex flex-wrap items-center justify-between gap-3">

                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $statusColors[$entry->status] ?? 'bg-beige text-mocha' }}">

                                {{ $entry->status_label }}

                            </span>

                            <span class="text-xs text-muted">

                                Book record updated
                                {{ $entry->updated_at->diffForHumans() }}

                            </span>

                        </div>

                        {{-- Book Title --}}
                        <a href="{{ route('library.show', $entry->id) }}"
                            class="mt-4 block break-words font-heading text-2xl font-semibold text-espresso hover:text-mocha">

                            {{ $entry->display_title }}

                        </a>

                        <p class="mt-1 text-sm text-muted">
                            by {{ $entry->display_author }}
                        </p>

                        {{-- Rating --}}
                        <div class="mt-4 flex flex-wrap items-center gap-3">

                            @if ($entry->rating !== null)

                                <div class="flex gap-1">

                                    @for ($star = 1; $star <= 5; $star++)

                                        <span class="text-2xl {{ $star <= $entry->rating ? 'text-amber-500' : 'text-beige' }}">

                                            &#9733;

                                        </span>

                                    @endfor

                                </div>

                                <span class="text-sm font-semibold text-mocha">
                                    {{ $entry->rating }}/5
                                </span>

                                <span class="text-xs italic text-muted">

                                    {{ $ratingLabels[$entry->rating] ?? '' }}

                                </span>

                            @else

                                <span class="text-sm italic text-muted">
                                    Not rated yet
                                </span>

                            @endif

                        </div>

                        {{-- Review --}}
                        <div class="mt-5 rounded-xl bg-cream p-5">

                            <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-mocha">

                                My Reflection

                            </p>

                            @if ($entry->review)

                                <div
                                    x-data="{ expanded: false }"
                                    class="space-y-3">

                                    <p
                                        x-bind:class="expanded ? '' : 'line-clamp-4'"
                                        class="whitespace-pre-line break-words text-sm leading-relaxed text-espresso">{{ $entry->review }}</p>

                                    @if (mb_strlen($entry->review) > 200)

                                        <button
                                            type="button"
                                            x-on:click="expanded = !expanded"
                                            x-text="expanded ? 'Read less' : 'Read full review'"
                                            class="text-xs font-semibold text-mocha hover:underline">

                                            Read full review

                                        </button>

                                    @endif

                                </div>

                            @else

                                <p class="text-sm italic text-muted">
                                    No written review yet.
                                </p>

                            @endif

                        </div>

                        {{-- Journal Actions --}}
                        <div class="mt-5 flex flex-wrap items-center gap-3">

                            <a href="{{ route('journal.edit', $entry->id) }}"
                                class="rounded-xl bg-mocha px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-espresso">

                                Edit Entry

                            </a>

                            <a href="{{ route('library.show', $entry->id) }}"
                                class="rounded-xl border border-border px-5 py-2.5 text-sm font-semibold text-mocha hover:bg-cream">

                                View Book

                            </a>

                            <form
                                method="POST"
                                action="{{ route('journal.destroy', $entry->id) }}"
                                onsubmit="return confirm('Delete this journal entry? Your book and reading progress will remain in My Library.');">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-xl border border-rose/30 px-5 py-2.5 text-sm font-semibold text-rose transition hover:bg-rose/10">

                                    Delete Entry

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </article>

        @empty

            {{-- Empty State --}}
            <section class="rounded-card border border-dashed border-border bg-white px-6 py-16 text-center">

                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-beige/50">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-10 w-10 text-mocha"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.3"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="M8 7h8M8 11h8M8 15h5"/>

                    </svg>

                </div>

                @if ($query !== '' || $rating !== 'all')

                    <h3 class="mt-6 font-heading text-2xl font-semibold text-espresso">

                        No Matching Entries

                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">

                        We couldn't find any journal entries matching your search.
                        Try another title, author, or rating.

                    </p>

                    <a href="{{ route('journal.index') }}"
                        class="mt-6 inline-flex rounded-xl border border-border px-6 py-3 text-sm font-semibold text-mocha hover:bg-cream">

                        Clear Filters

                    </a>

                @else

                    <h3 class="mt-6 font-heading text-2xl font-semibold text-espresso">

                        Your Story Starts Here

                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">

                        Capture the feelings, lessons, and little moments
                        that make each book special to you.

                    </p>

                    <a href="#new-entry"
                        class="mt-6 inline-flex rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white hover:bg-espresso">

                        + Write Your First Entry

                    </a>

                @endif

            </section>

        @endforelse

        {{-- Pagination --}}
        @if ($entries->hasPages())

            <div class="rounded-card border border-border bg-white p-5 shadow-soft">

                {{ $entries->links() }}

            </div>

        @endif

        {{-- Journal Reminder --}}
        <section class="rounded-card bg-espresso p-8 text-center sm:p-10">

            <p class="font-heading text-2xl italic leading-relaxed text-white">

                Some stories stay with us long after the last page.

            </p>

            <p class="mt-4 text-sm text-white/70">

                Your reading journal is a little space to remember them.

            </p>

        </section>

        {{-- Closing Message --}}
        <p class="pb-6 text-center font-heading text-sm italic text-muted">

            Every page is a new beginning.

        </p>

    </div>

</x-app-layout>