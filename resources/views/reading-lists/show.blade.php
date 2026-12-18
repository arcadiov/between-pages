<x-app-layout>

    @php
        $statusColors = [
            'want_to_read' => 'bg-beige text-mocha',
            'reading' => 'bg-sage/15 text-sage',
            'completed' => 'bg-sage/20 text-sage',
            'on_hold' => 'bg-amber-100 text-amber-700',
            'dropped' => 'bg-rose/10 text-rose',
        ];

        $totalBooks = $readingList->books->count();

        $completedBooks = $personalBooks
            ->where('status', 'completed')
            ->count();

        $readingBooks = $personalBooks
            ->where('status', 'reading')
            ->count();

        $collectionProgress = $totalBooks > 0
            ? round(($completedBooks / $totalBooks) * 100)
            : 0;
    @endphp

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Back Navigation --}}
        <a href="{{ route('reading-lists.index') }}"
            class="inline-flex text-sm font-semibold text-mocha hover:underline">

            &larr; Back to Reading Lists

        </a>

        {{-- Success Message --}}
        @if (session('success'))

            <div class="rounded-xl border border-sage/30 bg-sage/10 px-5 py-4 text-sm font-medium text-sage">

                {{ session('success') }}

            </div>

        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 p-5">

                <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Collection Header --}}
        <section class="rounded-card bg-espresso p-6 text-white shadow-card sm:p-8">

            <div class="flex flex-col justify-between gap-6 sm:flex-row">

                <div class="flex flex-col gap-5 sm:flex-row">

                    <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-12 w-12 text-beige"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M4 6h16M4 12h16M4 18h16"/>
                            <path d="M8 4v4M16 10v4M8 16v4"/>

                        </svg>

                    </div>

                    <div class="min-w-0">

                        <p class="text-xs font-semibold uppercase tracking-widest text-beige">

                            Personal Reading Collection

                        </p>

                        <h1 class="mt-3 break-words font-heading text-3xl font-semibold sm:text-4xl">

                            {{ $readingList->name }}

                        </h1>

                        <p class="mt-3 max-w-2xl whitespace-pre-wrap break-words text-sm leading-relaxed text-beige">

                            {{ $readingList->description ?: 'A personal collection of books for your reading journey.' }}

                        </p>

                        <p class="mt-4 text-xs text-beige/70">

                            Created {{ $readingList->created_at->format('M d, Y') }}

                        </p>

                    </div>

                </div>

                <div class="flex shrink-0 flex-wrap items-start gap-3">

                    <a href="{{ route('reading-lists.edit', $readingList->id) }}"
                        class="rounded-xl border border-white/30 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">

                        Edit List

                    </a>

                </div>

            </div>

        </section>

        {{-- Collection Statistics --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-card border border-border bg-white p-6 shadow-soft">

                <p class="text-sm font-medium text-muted">

                    Total Books

                </p>

                <p class="mt-3 font-heading text-3xl font-semibold text-espresso">

                    {{ $totalBooks }}

                </p>

                <p class="mt-2 text-xs text-muted">

                    Books in this collection

                </p>

            </div>

            <div class="rounded-card border border-border bg-white p-6 shadow-soft">

                <p class="text-sm font-medium text-muted">

                    Currently Reading

                </p>

                <p class="mt-3 font-heading text-3xl font-semibold text-mocha">

                    {{ $readingBooks }}

                </p>

                <p class="mt-2 text-xs text-muted">

                    Books in progress

                </p>

            </div>

            <div class="rounded-card border border-border bg-white p-6 shadow-soft">

                <p class="text-sm font-medium text-muted">

                    Completed

                </p>

                <p class="mt-3 font-heading text-3xl font-semibold text-sage">

                    {{ $completedBooks }}

                </p>

                <p class="mt-2 text-xs text-muted">

                    Finished reading

                </p>

            </div>

        </section>

        {{-- Collection Progress --}}
        <section class="space-y-4 rounded-card border border-border bg-white p-6 shadow-soft">

            <div class="flex items-center justify-between gap-4">

                <div>

                    <h2 class="font-heading text-xl font-semibold text-espresso">

                        Collection Progress

                    </h2>

                    <p class="mt-1 text-xs text-muted">

                        {{ $completedBooks }} of {{ $totalBooks }} books completed

                    </p>

                </div>

                <span class="font-heading text-2xl font-semibold text-sage">

                    {{ $collectionProgress }}%

                </span>

            </div>

            <div class="h-3 overflow-hidden rounded-full bg-beige">

                <div
                    class="h-full rounded-full bg-sage transition-all"
                    style="width: {{ $collectionProgress }}%">

                </div>

            </div>

        </section>

        {{-- Add Books Section --}}
        <section
            x-data="{ expanded: true }"
            class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-4">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">

                        Add Books to Collection

                    </h2>

                    <p class="mt-2 text-sm text-muted">

                        Choose books from your personal library.

                    </p>

                </div>

                <button
                    type="button"
                    x-on:click="expanded = !expanded"
                    x-bind:aria-expanded="expanded"
                    class="rounded-xl border border-border px-4 py-2 text-sm font-semibold text-mocha hover:bg-beige/40">

                    <span x-text="expanded ? 'Hide' : 'Show'"></span>

                </button>

            </div>

            <div x-show="expanded" class="mt-6">

                @if ($availableBooks->isNotEmpty())

                    <form
                        method="POST"
                        action="{{ route('reading-lists.books.store', $readingList->id) }}"
                        class="space-y-4">

                        @csrf

                        <div>

                            <label for="book_id"
                                class="mb-2 block text-sm font-semibold text-espresso">

                                Select a Book

                            </label>

                            <select
                                id="book_id"
                                name="book_id"
                                required
                                class="block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                                <option value="">

                                    Choose a book from My Library

                                </option>

                                @foreach ($availableBooks as $availableBook)

                                    <option
                                        value="{{ $availableBook->book_id }}"
                                        @selected((string) old('book_id') === (string) $availableBook->book_id)>

                                        {{ $availableBook->display_title }}
                                        — {{ $availableBook->display_author }}

                                    </option>

                                @endforeach

                            </select>

                            <x-input-error
                                :messages="$errors->get('book_id')"
                                class="mt-2"
                            />

                        </div>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round">

                                <path d="M12 5v14M5 12h14"/>

                            </svg>

                            Add to Reading List

                        </button>

                    </form>

                @else

                    <div class="rounded-xl border border-border bg-cream p-5">

                        <p class="text-sm font-semibold text-espresso">

                            No available books to add.

                        </p>

                        <p class="mt-2 text-sm leading-relaxed text-muted">

                            Your library is empty, or all your current
                            library books are already included in this
                            reading list.

                        </p>

                        <div class="mt-4 flex flex-wrap gap-3">

                            <a href="{{ route('library.index') }}"
                                class="rounded-xl border border-border bg-white px-4 py-2 text-sm font-semibold text-mocha hover:bg-beige">

                                My Library

                            </a>

                            <a href="{{ route('discover.index') }}"
                                class="rounded-xl bg-mocha px-4 py-2 text-sm font-semibold text-white hover:bg-espresso">

                                Discover Books

                            </a>

                        </div>

                    </div>

                @endif

            </div>

        </section>

        {{-- Books in Collection --}}
        <section class="space-y-5">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <h2 class="font-heading text-2xl font-semibold text-espresso">

                    Books in This Collection

                </h2>

                <span class="text-sm text-muted">

                    {{ $totalBooks }}
                    {{ $totalBooks === 1 ? 'book' : 'books' }}

                </span>

            </div>

            @if ($readingList->books->isEmpty())

                {{-- Empty Collection --}}
                <div class="rounded-card border border-border bg-white px-6 py-14 text-center shadow-soft">

                    <div class="mx-auto mb-5 flex h-24 w-24 items-center justify-center rounded-full bg-beige/60">

                        <x-application-logo class="h-12 w-12 text-mocha"/>

                    </div>

                    <h3 class="font-heading text-2xl font-semibold text-espresso">

                        Your collection is waiting

                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">

                        Add your first book using the selection above
                        and begin building this reading collection.

                    </p>

                </div>

            @else

                <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach ($readingList->books as $book)

                        @php
                            $personalBook = $personalBooks->get($book->id);

                            $title = $personalBook?->display_title
                                ?? $book->title;

                            $author = $personalBook?->display_author
                                ?? $book->author
                                ?? 'Unknown author';

                            $coverUrl = $personalBook?->display_cover_url
                                ?? $book->cover_url;

                            $genre = $personalBook?->display_genre
                                ?? $book->genre;

                            $totalPages = $personalBook?->display_total_pages
                                ?? $book->total_pages;

                            $progress = $personalBook?->progress_percentage;
                        @endphp

                        <article class="flex h-full flex-col overflow-hidden rounded-card border border-border bg-white shadow-soft transition hover:shadow-card">

                            {{-- Book Cover --}}
                            <div class="relative flex h-64 items-center justify-center bg-beige/50 p-5">

                                @if ($coverUrl)

                                    <img
                                        src="{{ $coverUrl }}"
                                        alt="Cover of {{ $title }}"
                                        loading="lazy"
                                        referrerpolicy="no-referrer"
                                        class="max-h-full max-w-full rounded-md object-contain shadow-card"
                                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                    />

                                    <div class="hidden">

                                        <x-application-logo class="h-20 w-20 text-mocha"/>

                                    </div>

                                @else

                                    <x-application-logo class="h-20 w-20 text-mocha"/>

                                @endif

                                {{-- Favorite Indicator --}}
                                @if ($personalBook?->is_favorite)

                                    <div class="absolute right-3 top-3 rounded-full bg-white p-2 shadow-soft">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5 text-rose"
                                            viewBox="0 0 24 24"
                                            fill="currentColor">

                                            <path d="M12 21s-8-4.8-10-10.1C.2 6.5 3 3 7 3c2.1 0 3.8 1.2 5 3 1.2-1.8 2.9-3 5-3 4 0 6.8 3.5 5 7.9C20 16.2 12 21 12 21Z"/>

                                        </svg>

                                    </div>

                                @endif

                            </div>

                            {{-- Book Information --}}
                            <div class="flex flex-1 flex-col space-y-4 p-5">

                                @if ($personalBook)

                                    <div>

                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$personalBook->status] ?? 'bg-beige text-mocha' }}">

                                            {{ $personalBook->status_label }}

                                        </span>

                                    </div>

                                @else

                                    <div>

                                        <span class="inline-flex rounded-full bg-beige px-3 py-1 text-xs font-semibold text-muted">

                                            Not in My Library

                                        </span>

                                    </div>

                                @endif

                                <div>

                                    <h3 class="line-clamp-2 break-words font-heading text-xl font-semibold text-espresso">

                                        {{ $title }}

                                    </h3>

                                    <p class="mt-2 line-clamp-2 text-sm text-muted">

                                        {{ $author }}

                                    </p>

                                </div>

                                <div class="flex flex-wrap gap-2">

                                    @if ($genre)

                                        <span class="rounded-full bg-cream px-3 py-1 text-xs text-mocha">

                                            {{ $genre }}

                                        </span>

                                    @endif

                                    @if ($personalBook?->format_label)

                                        <span class="rounded-full bg-cream px-3 py-1 text-xs text-mocha">

                                            {{ $personalBook->format_label }}

                                        </span>

                                    @endif

                                </div>

                                {{-- Reading Progress --}}
                                @if ($personalBook)

                                    <div class="space-y-2 rounded-xl bg-cream p-4">

                                        <div class="flex items-center justify-between gap-2">

                                            <span class="text-xs font-semibold text-muted">

                                                Reading Progress

                                            </span>

                                            <span class="text-xs font-semibold text-sage">

                                                {{ $progress !== null ? $progress . '%' : 'N/A' }}

                                            </span>

                                        </div>

                                        @if ($progress !== null)

                                            <div class="h-2 overflow-hidden rounded-full bg-beige">

                                                <div
                                                    class="h-full rounded-full bg-sage"
                                                    style="width: {{ $progress }}%">

                                                </div>

                                            </div>

                                        @endif

                                        <p class="text-xs text-muted">

                                            @if ($totalPages)

                                                {{ $personalBook->current_page }}
                                                of {{ $totalPages }} pages

                                            @else

                                                {{ $personalBook->current_page }}
                                                pages read

                                            @endif

                                        </p>

                                    </div>

                                @endif

                                {{-- Book Actions --}}
                                <div class="mt-auto space-y-3 border-t border-border pt-4">

                                    @if ($personalBook)

                                        <a href="{{ route('library.show', $personalBook->id) }}"
                                            class="block rounded-xl bg-mocha px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-espresso">

                                            View Book Details

                                        </a>

                                        <a href="{{ route('library.edit', $personalBook->id) }}"
                                            class="block rounded-xl border border-border px-4 py-2.5 text-center text-sm font-medium text-mocha hover:bg-beige/40">

                                            Edit Reading Progress

                                        </a>

                                    @endif

                                    <form
                                        method="POST"
                                        action="{{ route('reading-lists.books.destroy', [
                                            'id' => $readingList->id,
                                            'bookId' => $book->id,
                                        ]) }}"
                                        onsubmit="return confirm('Remove this book from the reading list? Your personal library will not be affected.');">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="w-full rounded-xl border border-rose/30 px-4 py-2.5 text-sm font-medium text-rose transition hover:bg-rose/10">

                                            Remove from List

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

        </section>

        {{-- Collection Information --}}
        <section class="rounded-card border border-border bg-beige/30 p-6">

            <h2 class="font-heading text-xl font-semibold text-espresso">

                Your books, your collections.

            </h2>

            <p class="mt-3 text-sm leading-relaxed text-muted">

                Reading lists help you organize your books without
                duplicating your personal library records. Your reading
                progress and customized book details are reflected in
                every collection containing that book.

                Removing a book from this collection does not delete
                it from My Library.

            </p>

        </section>

        {{-- Delete Reading List --}}
        <section class="rounded-card border border-rose/20 bg-white p-6 shadow-soft">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div>

                    <h2 class="font-heading text-xl font-semibold text-espresso">

                        Delete Reading List

                    </h2>

                    <p class="mt-2 text-sm text-muted">

                        Permanently delete this collection.
                        Your personal library books will remain unchanged.

                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route('reading-lists.destroy', $readingList->id) }}"
                    onsubmit="return confirm('Are you sure you want to delete this reading list? This cannot be undone.');">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="rounded-xl border border-rose/30 px-5 py-3 text-sm font-semibold text-rose transition hover:bg-rose/10">

                        Delete Reading List

                    </button>

                </form>

            </div>

        </section>

    </div>

</x-app-layout>