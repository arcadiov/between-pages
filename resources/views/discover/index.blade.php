<x-app-layout>

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Page Heading --}}
        <section>
            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                Explore new stories
            </p>

            <h1 class="font-heading text-4xl font-semibold text-espresso">
                Discover Books
            </h1>

            <p class="mt-3 text-sm text-muted">
                Find your next favorite book and add it to your personal library.
            </p>
        </section>

        {{-- Search Section --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft">

            <form method="GET" action="{{ route('discover.index') }}">

                <label for="q" class="mb-3 block text-sm font-semibold text-espresso">
                    What would you like to read?
                </label>

                <div class="flex flex-col gap-3 sm:flex-row">

                    <div class="relative flex-1">

                        <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-muted"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" stroke-width="2"/>
                            <path d="m21 21-4.35-4.35" stroke-width="2"
                                stroke-linecap="round"/>
                        </svg>

                        <input
                            id="q"
                            type="search"
                            name="q"
                            value="{{ $query }}"
                            maxlength="150"
                            required
                            placeholder="Search by title, author, or keyword..."
                            class="block w-full rounded-xl border-border bg-cream py-3 pl-12 pr-4 text-sm text-espresso focus:border-mocha focus:ring-mocha"
                        />

                    </div>

                    <button type="submit"
                        class="rounded-xl bg-mocha px-8 py-3 text-sm font-semibold text-white transition hover:bg-espresso">
                        Search Books
                    </button>

                </div>

                <x-input-error :messages="$errors->get('q')" class="mt-2" />
                <x-input-error :messages="$errors->get('page')" class="mt-2" />

            </form>

            <p class="mt-4 text-xs text-muted">
                Book information provided by
                <a href="https://openlibrary.org"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="font-semibold text-mocha hover:underline">
                    Open Library
                </a>.
            </p>

        </section>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="rounded-xl border border-sage/30 bg-sage/10 p-4 text-sm text-espresso">
                {{ session('success') }}
            </div>
        @endif

        {{-- Library Validation Errors --}}
        @if ($errors->has('book') || $errors->has('open_library_key'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                @foreach ($errors->get('book') as $message)
                    <p>{{ $message }}</p>
                @endforeach

                @foreach ($errors->get('open_library_key') as $message)
                    <p>{{ $message }}</p>
                @endforeach

            </div>
        @endif

        {{-- Error Message --}}
        @if ($error)

            <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                {{ $error }}
            </div>

        @elseif ($query === '')

            {{-- Initial Empty State --}}
            <section class="rounded-card border border-dashed border-border bg-white px-6 py-16 text-center">

                <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-beige">
                    <x-application-logo class="h-12 w-12 text-mocha" />
                </div>

                <h2 class="font-heading text-2xl font-semibold">
                    Your next chapter awaits
                </h2>

                <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">
                    Search for a book, author, or topic to discover
                    something new for your reading collection.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3">

                    @foreach (['Fantasy', 'Romance', 'Mystery', 'Classic Literature', 'Self Help'] as $suggestion)

                        <a href="{{ route('discover.index', ['q' => $suggestion]) }}"
                            class="rounded-full border border-border bg-cream px-4 py-2 text-sm text-mocha transition hover:bg-beige">

                            {{ $suggestion }}

                        </a>

                    @endforeach

                </div>

            </section>

        @elseif (empty($books))

            {{-- No Results --}}
            <section class="rounded-card border border-border bg-white px-6 py-16 text-center">

                <h2 class="font-heading text-2xl font-semibold">
                    No books found
                </h2>

                <p class="mt-3 text-sm text-muted">
                    No books were found for "{{ $query }}" on this page.
                    Try another search or return to the first page.
                </p>

                <a href="{{ route('discover.index') }}"
                    class="mt-6 inline-flex rounded-xl bg-beige px-5 py-3 text-sm font-semibold text-mocha">
                    Clear Search
                </a>

            </section>

        @else

            {{-- Results Heading --}}
            <section class="flex flex-wrap items-center justify-between gap-3">

                <div>
                    <h2 class="font-heading text-2xl font-semibold">
                        Search Results
                    </h2>

                    <p class="mt-1 text-sm text-muted">
                        {{ number_format($total) }} results for "{{ $query }}"
                    </p>
                </div>

                <a href="{{ route('discover.index') }}"
                    class="text-sm font-semibold text-mocha hover:underline">
                    Clear Search
                </a>

            </section>

            {{-- Book Cards --}}
            <section class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">

                @foreach ($books as $book)

                    <article class="flex flex-col overflow-hidden rounded-card border border-border bg-white shadow-soft transition hover:-translate-y-1 hover:shadow-card">

                        {{-- Book Cover --}}
                        <div class="flex h-64 items-center justify-center bg-beige/50 p-5">

                            @if ($book['cover_url'])

                                <img
                                    src="{{ $book['cover_url'] }}"
                                    alt="Cover of {{ $book['title'] }}"
                                    loading="lazy"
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

                        </div>

                        {{-- Book Information --}}
                        <div class="flex flex-1 flex-col p-5">

                            <h3 class="line-clamp-2 font-heading text-lg font-semibold leading-snug text-espresso">
                                {{ $book['title'] }}
                            </h3>

                            <p class="mt-2 line-clamp-2 text-sm text-muted">
                                {{ $book['author'] }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">

                                @if ($book['publication_year'])
                                    <span class="rounded-full bg-beige/60 px-3 py-1 text-xs text-mocha">
                                        {{ $book['publication_year'] }}
                                    </span>
                                @endif

                                @if ($book['total_pages'])
                                    <span class="rounded-full bg-sage/10 px-3 py-1 text-xs text-espresso">
                                        {{ $book['total_pages'] }} pages (approx.)
                                    </span>
                                @endif

                            </div>

                            @if ($book['genre'])
                                <p class="mt-3 line-clamp-1 text-xs text-muted">
                                    Subject: {{ $book['genre'] }}
                                </p>
                            @endif

                            {{-- Book Actions --}}
                            <div class="mt-auto pt-5">

                                @if (in_array($book['open_library_key'], $libraryKeys, true))

                                    <button type="button" disabled
                                        class="w-full cursor-default rounded-xl bg-sage/20 px-4 py-3 text-sm font-semibold text-espresso">

                                        Already in Library

                                    </button>

                                @elseif (Route::has('library.store'))

                                    <form method="POST" action="{{ route('library.store') }}">

                                        @csrf

                                        <input type="hidden"
                                            name="open_library_key"
                                            value="{{ $book['open_library_key'] }}">

                                        <button type="submit"
                                            class="w-full rounded-xl bg-mocha px-4 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                                            + Add to Library

                                        </button>

                                    </form>

                                @else

                                    <button type="button" disabled
                                        class="w-full cursor-not-allowed rounded-xl bg-mocha px-4 py-3 text-sm font-semibold text-white opacity-60">

                                        + Add to Library

                                    </button>

                                @endif

                            </div>

                        </div>

                    </article>

                @endforeach

            </section>

            {{-- Pagination --}}
            @if ($totalPages > 1)

                <section class="flex flex-wrap items-center justify-center gap-4 py-6">

                    @if ($page > 1)

                        <a href="{{ route('discover.index', ['q' => $query, 'page' => $page - 1]) }}"
                            class="rounded-xl border border-border bg-white px-5 py-3 text-sm font-semibold text-mocha transition hover:bg-beige">

                            Previous

                        </a>

                    @endif

                    <span class="text-sm text-muted">
                        Page {{ $page }} of {{ $totalPages }}
                    </span>

                    @if ($page < $totalPages)

                        <a href="{{ route('discover.index', ['q' => $query, 'page' => $page + 1]) }}"
                            class="rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                            Next

                        </a>

                    @endif

                </section>

            @endif

        @endif

    </div>

{{-- Manual Book Entry --}}
<section class="mx-auto mt-8 max-w-7xl rounded-card border border-border bg-beige/40 p-6 sm:p-8">

    <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">

        <div class="flex items-start gap-4">

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white text-mocha">

                <svg
                    class="h-7 w-7"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M12 7v14"/>
                    <path d="M3 4h4a5 5 0 0 1 5 5"/>
                    <path d="M3 4v15h5a4 4 0 0 1 4 2"/>
                    <path d="M12 21a4 4 0 0 1 4-2h5v-7"/>
                    <path d="M18 2v8M14 6h8"/>

                </svg>

            </div>

            <div>

                <h2 class="font-heading text-xl font-semibold text-espresso">
                    Can't find your book?
                </h2>

                <p class="mt-2 max-w-lg text-sm leading-relaxed text-muted">
                    Not every book is available in Open Library.
                    You can manually enter its information and add it
                    directly to your personal collection.
                </p>

            </div>

        </div>

        <a href="{{ route('library.manual.create') }}"
            class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

            <svg
                class="h-5 w-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round">

                <path d="M12 5v14M5 12h14"/>

            </svg>

            Add Book Manually

        </a>

    </div>

</section>
</x-app-layout>