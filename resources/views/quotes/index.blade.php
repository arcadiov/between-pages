
<x-app-layout>

    {{-- Page Heading --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                Your Personal Collection
            </p>

            <h1 class="font-heading text-3xl font-bold text-espresso sm:text-4xl">
                Favorite Quotes
            </h1>

            <p class="mt-2 text-sm text-muted">
                Words worth remembering, stories worth keeping.
            </p>
        </div>

        <a href="{{ route('quotes.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90">

            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 5v14M5 12h14"/>
            </svg>

            Add Quote
        </a>

    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 rounded-xl border border-sage/30 bg-sage/10 px-5 py-4 text-sm text-espresso">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Overview Cards --}}
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">

        {{-- Total Quotes --}}
        <div class="rounded-card border border-border bg-white p-6 shadow-soft">

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-mocha/10 text-mocha">

                    <svg class="h-7 w-7" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 21c3 0 7-2 7-9V5H3v7h4c0 4-2 6-4 7v2ZM14 21c3 0 7-2 7-9V5h-7v7h4c0 4-2 6-4 7v2Z"/>
                    </svg>

                </div>

                <div>
                    <p class="text-sm text-muted">
                        Total Quotes
                    </p>

                    <p class="mt-1 text-3xl font-bold text-espresso">
                        {{ number_format($totalQuotes) }}
                    </p>
                </div>

            </div>

            <p class="mt-4 text-xs text-muted">
                Meaningful words saved in your collection.
            </p>

        </div>

        {{-- Books with Quotes --}}
        <div class="rounded-card border border-border bg-white p-6 shadow-soft">

            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sage/10 text-sage">

                    <svg class="h-7 w-7" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 7v14m0-14C9 4 5 4 2 5v14c4-1 7 0 10 2 3-2 6-3 10-2V5c-3-1-7-1-10 2Z"/>
                    </svg>

                </div>

                <div>
                    <p class="text-sm text-muted">
                        Books with Quotes
                    </p>

                    <p class="mt-1 text-3xl font-bold text-espresso">
                        {{ number_format($booksWithQuotes) }}
                    </p>
                </div>

            </div>

            <p class="mt-4 text-xs text-muted">
                Books that have left an impression on you.
            </p>

        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="mb-8 rounded-card border border-border bg-white p-5 shadow-soft">

        <form method="GET"
              action="{{ route('quotes.index') }}"
              class="grid grid-cols-1 gap-4 lg:grid-cols-12">

            {{-- Search --}}
            <div class="lg:col-span-5">

                <label for="q"
                       class="mb-2 block text-xs font-semibold text-espresso">
                    Search Quotes
                </label>

                <div class="relative">

                    <svg class="pointer-events-none absolute left-3 top-3 h-5 w-5 text-muted"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m20 20-4-4"/>
                    </svg>

                    <input type="search"
                           id="q"
                           name="q"
                           value="{{ $query }}"
                           maxlength="150"
                           placeholder="Quote, book, author, or notes..."
                           class="w-full rounded-xl border-border bg-cream py-3 pl-10 pr-4 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha">

                </div>

            </div>

            {{-- Filter by Book --}}
            <div class="lg:col-span-3">

                <label for="book_id"
                       class="mb-2 block text-xs font-semibold text-espresso">
                    Filter by Book
                </label>

                <select id="book_id"
                        name="book_id"
                        class="w-full rounded-xl border-border bg-cream py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                    <option value="">All Books</option>

                    @foreach ($filterBooks as $book)

                        <option value="{{ $book['id'] }}"
                            @selected((string) $bookId === (string) $book['id'])>

                            {{ $book['title'] }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Sort --}}
            <div class="lg:col-span-2">

                <label for="sort"
                       class="mb-2 block text-xs font-semibold text-espresso">
                    Sort By
                </label>

                <select id="sort"
                        name="sort"
                        class="w-full rounded-xl border-border bg-cream py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                    <option value="newest"
                        @selected($sort === 'newest')>
                        Newest First
                    </option>

                    <option value="oldest"
                        @selected($sort === 'oldest')>
                        Oldest First
                    </option>

                </select>

            </div>

            {{-- Filter Buttons --}}
            <div class="flex items-end gap-2 lg:col-span-2">

                <button type="submit"
                        class="flex-1 rounded-xl bg-mocha px-4 py-3 text-sm font-semibold text-white transition hover:opacity-90">

                    Apply

                </button>

                <a href="{{ route('quotes.index') }}"
                   class="rounded-xl border border-border px-4 py-3 text-sm font-medium text-muted transition hover:bg-cream">

                    Clear

                </a>

            </div>

        </form>

    </div>

    {{-- Quote Collection --}}
    @if ($quotes->count() > 0)

        <div class="mb-5 flex flex-wrap items-center justify-between gap-2">

            <h2 class="font-heading text-xl font-semibold text-espresso">
                Your Saved Quotes
            </h2>

            <p class="text-sm text-muted">
                Showing {{ $quotes->firstItem() }}–{{ $quotes->lastItem() }}
                of {{ number_format($quotes->total()) }} quotes
            </p>

        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

            @foreach ($quotes as $favoriteQuote)

                @php
                    $personalBook = $personalBooks->get($favoriteQuote->book_id);

                    $bookTitle = $personalBook?->display_title
                        ?? $favoriteQuote->book->title;

                    $bookAuthor = $personalBook?->display_author
                        ?? $favoriteQuote->book->author
                        ?? 'Unknown author';

                    $coverUrl = $personalBook?->display_cover_url
                        ?? $favoriteQuote->book->cover_url;
                @endphp

                <article class="flex flex-col rounded-card border border-border bg-white p-6 shadow-soft transition hover:shadow-card">

                    {{-- Quote Icon --}}
                    <div class="mb-4 text-mocha">

                        <svg class="h-9 w-9"
                             viewBox="0 0 24 24"
                             fill="currentColor">
                            <path d="M3 5h7v7c0 5-3 8-7 9v-3c2-1 4-3 4-6H3V5Zm11 0h7v7c0 5-3 8-7 9v-3c2-1 4-3 4-6h-4V5Z"/>
                        </svg>

                    </div>

                    {{-- Quote Text --}}
                    <blockquote class="mb-6 whitespace-pre-line break-words font-heading text-xl italic leading-relaxed text-espresso">
                        “{{ $favoriteQuote->quote }}”
                    </blockquote>

                    {{-- Associated Book --}}
                    <div class="flex items-center gap-4 border-t border-border pt-5">

                        {{-- Book Cover --}}
                        <div x-data="{ imageError: false }"
                             class="relative h-20 w-14 shrink-0 overflow-hidden rounded-md bg-beige">

                            @if ($coverUrl)

                                <img src="{{ $coverUrl }}"
                                     alt="{{ $bookTitle }} cover"
                                     loading="lazy"
                                     referrerpolicy="no-referrer"
                                     x-show="!imageError"
                                     x-on:error="imageError = true"
                                     class="h-full w-full object-cover">

                            @endif

                            <div @if ($coverUrl)
                                     x-show="imageError"
                                     x-cloak
                                 @endif
                                 class="absolute inset-0 flex items-center justify-center text-mocha">

                                <svg class="h-7 w-7"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 7v14m0-14C9 4 5 4 2 5v14c4-1 7 0 10 2 3-2 6-3 10-2V5c-3-1-7-1-10 2Z"/>
                                </svg>

                            </div>

                        </div>

                        {{-- Book Information --}}
                        <div class="min-w-0 flex-1">

                            @if ($personalBook)

                                <a href="{{ route('library.show', $personalBook->id) }}"
                                   class="break-words font-semibold text-espresso transition hover:text-mocha">

                                    {{ $bookTitle }}

                                </a>

                            @else

                                <p class="break-words font-semibold text-espresso">
                                    {{ $bookTitle }}
                                </p>

                            @endif

                            <p class="mt-1 break-words text-sm text-muted">
                                {{ $bookAuthor }}
                            </p>

                            @if ($favoriteQuote->page_number)

                                <span class="mt-2 inline-flex rounded-full bg-beige px-3 py-1 text-xs font-medium text-mocha">

                                    Page {{ number_format($favoriteQuote->page_number) }}

                                </span>

                            @endif

                            @unless ($personalBook)

                                <p class="mt-2 text-xs italic text-muted">
                                    No longer in your personal library
                                </p>

                            @endunless

                        </div>

                    </div>

                    {{-- Personal Reflection --}}
                    @if (filled($favoriteQuote->notes))

                        <div class="mt-5 rounded-xl bg-cream p-4">

                            <div class="mb-2 flex items-center gap-2">

                                <svg class="h-4 w-4 text-mocha"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 20h9M16 4l4 4M4 20l4-1L21 6l-4-4L4 15l-1 6 6-1"/>
                                </svg>

                                <p class="text-xs font-semibold uppercase tracking-wider text-mocha">
                                    Personal Reflection
                                </p>

                            </div>

                            <p class="whitespace-pre-line break-words text-sm leading-relaxed text-muted">
                                {{ $favoriteQuote->notes }}
                            </p>

                        </div>

                    @endif

                    {{-- Card Footer --}}
                    <div class="mt-auto pt-6">

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-border pt-4">

                            <div>

                                <p class="text-xs text-muted">
                                    Saved {{ $favoriteQuote->created_at->format('M d, Y') }}
                                </p>

                                @if ($favoriteQuote->updated_at->gt($favoriteQuote->created_at))

                                    <p class="mt-1 text-xs text-muted">
                                        Edited {{ $favoriteQuote->updated_at->format('M d, Y') }}
                                    </p>

                                @endif

                            </div>

                            <div class="flex items-center gap-2">

                                {{-- Edit Quote --}}
                                <a href="{{ route('quotes.edit', $favoriteQuote->id) }}"
                                   title="Edit quote"
                                   aria-label="Edit quote"
                                   class="inline-flex items-center gap-2 rounded-lg bg-mocha/10 px-3 py-2 text-xs font-semibold text-mocha transition hover:bg-mocha hover:text-white">

                                    <svg class="h-4 w-4"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m16 4 4 4M4 20l4-1L21 6l-4-4L4 15l-1 6 6-1"/>
                                    </svg>

                                    Edit

                                </a>

                                {{-- Delete Quote --}}
                                <form method="POST"
                                      action="{{ route('quotes.destroy', $favoriteQuote->id) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this favorite quote?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            title="Delete quote"
                                            aria-label="Delete quote"
                                            class="inline-flex items-center gap-2 rounded-lg bg-rose/10 px-3 py-2 text-xs font-semibold text-rose transition hover:bg-rose hover:text-white">

                                        <svg class="h-4 w-4"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/>
                                        </svg>

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        {{-- Pagination --}}
        @if ($quotes->hasPages())

            <div class="mt-8">
                {{ $quotes->links() }}
            </div>

        @endif

    @else

        {{-- Empty State --}}
        <div class="rounded-card border border-border bg-white px-6 py-16 text-center shadow-soft">

            <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-beige text-mocha">

                <svg class="h-10 w-10"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 21c3 0 7-2 7-9V5H3v7h4c0 4-2 6-4 7v2ZM14 21c3 0 7-2 7-9V5h-7v7h4c0 4-2 6-4 7v2Z"/>
                </svg>

            </div>

            @if ($totalQuotes === 0)

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Your quote collection awaits
                </h2>

                <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">
                    Found a passage that made you smile, think, or feel understood?
                    Save it here and revisit those meaningful words whenever you like.
                </p>

                <a href="{{ route('quotes.create') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90">

                    Save Your First Quote

                </a>

            @else

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    No matching quotes found
                </h2>

                <p class="mx-auto mt-3 max-w-md text-sm text-muted">
                    Try a different search term or clear your current filters.
                </p>

                <a href="{{ route('quotes.index') }}"
                   class="mt-6 inline-flex rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90">

                    Clear Filters

                </a>

            @endif

        </div>

    @endif

    {{-- Closing Banner --}}
    <div class="mt-10 rounded-card bg-beige px-6 py-8 text-center">

        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            Between Pages
        </p>

        <p class="font-heading text-xl italic text-espresso">
            Some words stay with us forever.
        </p>

        <p class="mt-2 text-sm text-muted">
            Keep the passages that make your reading journey meaningful.
        </p>

    </div>

</x-app-layout>
