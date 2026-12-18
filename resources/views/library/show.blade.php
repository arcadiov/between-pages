<x-app-layout>

    @php
        $book = $userBook->book;
        $totalPages = $userBook->display_total_pages;
        $progress = $userBook->progress_percentage;

        $hasJournalEntry = $userBook->rating !== null
            || $userBook->review !== null;

        $ratingLabels = [
            1 => 'Not for me',
            2 => 'It was okay',
            3 => 'I liked it',
            4 => 'I really liked it',
            5 => 'Absolutely loved it',
        ];

        $statusColors = [
            'want_to_read' => 'bg-beige text-mocha',
            'reading' => 'bg-sage/20 text-espresso',
            'completed' => 'bg-green-100 text-green-700',
            'on_hold' => 'bg-amber-100 text-amber-700',
            'dropped' => 'bg-rose/20 text-espresso',
        ];

        $editionDetails = [
            'Publication Year' => $userBook->display_publication_year,
            'Total Pages' => $totalPages
                ? $totalPages . ($userBook->custom_total_pages === null ? ' (approx.)' : '')
                : null,
            'Genre' => $userBook->display_genre,
            'Edition' => $userBook->edition,
            'Publisher' => $userBook->publisher,
            'ISBN' => $userBook->isbn,
        ];

        $collectionDetails = [
            'Book Format' => $userBook->format_label,
            'Quantity' => ($userBook->quantity ?? 1)
                . (($userBook->quantity ?? 1) === 1 ? ' copy' : ' copies'),
            'Acquisition Type' => $userBook->acquisition_label,
        ];
    @endphp

    <div class="mx-auto max-w-6xl space-y-8">

        {{-- Back Navigation --}}
        <a href="{{ route('library.index') }}"
            class="inline-flex text-sm font-semibold text-mocha hover:underline">
            &larr; Back to My Library
        </a>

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

        {{-- Book Overview --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <div class="grid gap-8 md:grid-cols-[220px_1fr]">

                {{-- Book Cover --}}
                <div class="flex min-h-72 items-center justify-center rounded-xl bg-beige/50 p-5">

                    @if ($userBook->display_cover_url)

                        <img
                            src="{{ $userBook->display_cover_url }}"
                            alt="Cover of {{ $userBook->display_title }}"
                            referrerpolicy="no-referrer"
                            class="max-h-80 max-w-full rounded-lg object-contain shadow-card"
                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                        />

                        <div class="hidden text-center">

                            <x-application-logo class="mx-auto h-20 w-20 text-mocha" />

                            <p class="mt-3 text-xs text-muted">
                                Cover unavailable
                            </p>

                        </div>

                    @else

                        <div class="text-center">

                            <x-application-logo class="mx-auto h-20 w-20 text-mocha" />

                            <p class="mt-3 text-xs text-muted">
                                Cover unavailable
                            </p>

                        </div>

                    @endif

                </div>

                {{-- Main Book Information --}}
                <div class="flex flex-col justify-center">

                    <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-mocha">
                        A part of your reading journey
                    </p>

                    <div class="mb-4 flex flex-wrap items-center gap-2">

                        <span class="rounded-full px-4 py-1.5 text-xs font-semibold
                            {{ $statusColors[$userBook->status] ?? 'bg-beige text-mocha' }}">

                            {{ $userBook->status_label }}

                        </span>

                        {{-- Favorite Badge --}}
                        @if ($userBook->is_favorite)

                            <span class="rounded-full bg-rose/10 px-4 py-1.5 text-xs font-semibold text-rose">
                                &hearts; Favorite
                            </span>

                        @endif

                    </div>

                    <h1 class="break-words font-heading text-3xl font-semibold text-espresso sm:text-4xl">
                        {{ $userBook->display_title }}
                    </h1>

                    <p class="mt-3 text-lg text-muted">
                        by {{ $userBook->display_author }}
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">

                        @if ($userBook->display_publication_year)

                            <span class="rounded-full bg-beige/60 px-4 py-2 text-xs text-mocha">
                                {{ $userBook->display_publication_year }}
                            </span>

                        @endif

                        @if ($totalPages)

                            <span class="rounded-full bg-cream px-4 py-2 text-xs text-muted">

                                {{ $totalPages }} pages

                                @if ($userBook->custom_total_pages === null)
                                    (approx.)
                                @endif

                            </span>

                        @endif

                        @if ($userBook->book_format)

                            <span class="rounded-full bg-sage/10 px-4 py-2 text-xs text-espresso">
                                {{ $userBook->format_label }}
                            </span>

                        @endif

                        @if ($userBook->display_genre)

                            <span class="rounded-full bg-beige/50 px-4 py-2 text-xs text-mocha">
                                {{ $userBook->display_genre }}
                            </span>

                        @endif

                    </div>

                    {{-- Main Actions --}}
                    <div class="mt-8 flex flex-wrap items-center gap-3">

                        {{-- Edit Book Details --}}
                        <a href="{{ route('library.details.edit', $userBook->id) }}"
                            class="rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                            Edit Book Details

                        </a>

                        {{-- Edit Reading Progress --}}
                        <a href="{{ route('library.edit', $userBook->id) }}"
                            class="rounded-xl border border-border px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-cream">

                            Edit Reading Progress

                        </a>

                        {{-- Add to Reading List --}}
                        <a href="#reading-lists"
                            class="rounded-xl border border-border px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-cream">

                            + Add to Reading List

                        </a>

                        {{-- Reading Journal --}}
                        <a href="#reading-journal"
                            class="rounded-xl border border-border px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-cream">

                            {{ $hasJournalEntry ? 'View Journal Entry' : '+ Write a Review' }}

                        </a>

                        {{-- Interactive Favorite Button --}}
                        <x-favorite-button
                            :user-book="$userBook"
                            :show-label="true"
                            size="lg"
                        />

                    </div>

                    {{-- Original Open Library Record --}}
                    @if (preg_match('~^(?:/works/)?OL[0-9]+W$~', $book->open_library_key ?? ''))

                        <a href="https://openlibrary.org/works/{{ basename($book->open_library_key) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-5 text-xs font-medium text-muted hover:text-mocha hover:underline">

                            View original record on Open Library &nearr;

                        </a>

                    @endif

                </div>

            </div>

        </section>

        {{-- Description --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <h2 class="font-heading text-2xl font-semibold text-espresso">
                About This Book
            </h2>

            @if ($userBook->display_description)

                <p class="mt-5 whitespace-pre-line break-words text-sm leading-relaxed text-muted">{{ $userBook->display_description }}</p>

            @else

                <p class="mt-4 text-sm italic text-muted">
                    No description has been added yet.
                </p>

                <a href="{{ route('library.details.edit', $userBook->id) }}"
                    class="mt-4 inline-flex text-sm font-semibold text-mocha hover:underline">

                    + Add a Description

                </a>

            @endif

        </section>

        {{-- Edition and Collection Details --}}
        <div class="grid gap-6 lg:grid-cols-2">

            {{-- Edition Information --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft">

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Edition Information
                </h2>

                <p class="mt-2 text-sm text-muted">
                    Details about your book's edition.
                </p>

                <dl class="mt-5 divide-y divide-border">

                    @foreach ($editionDetails as $label => $value)

                        <div class="flex items-start justify-between gap-4 py-4">

                            <dt class="shrink-0 text-sm text-muted">
                                {{ $label }}
                            </dt>

                            <dd class="min-w-0 break-words text-right text-sm font-semibold text-espresso">
                                {{ $value ?? 'Not specified' }}
                            </dd>

                        </div>

                    @endforeach

                </dl>

            </section>

            {{-- Personal Collection Information --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft">

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    My Copy
                </h2>

                <p class="mt-2 text-sm text-muted">
                    Information about your personal collection.
                </p>

                <dl class="mt-5 divide-y divide-border">

                    @foreach ($collectionDetails as $label => $value)

                        <div class="flex items-start justify-between gap-4 py-4">

                            <dt class="text-sm text-muted">
                                {{ $label }}
                            </dt>

                            <dd class="text-right text-sm font-semibold text-espresso">
                                {{ $value }}
                            </dd>

                        </div>

                    @endforeach

                </dl>

                {{-- Purchase Information --}}
                @if ($userBook->acquisition_type === 'purchased')

                    <div class="mt-5 rounded-xl border border-border bg-cream p-5">

                        <h3 class="font-heading text-lg font-semibold text-espresso">
                            Purchase Information
                        </h3>

                        <dl class="mt-4 space-y-4">

                            <div class="flex justify-between gap-4">

                                <dt class="text-sm text-muted">
                                    Purchase Date
                                </dt>

                                <dd class="text-right text-sm font-semibold text-espresso">
                                    {{ $userBook->purchase_date?->format('F j, Y') ?? 'Not specified' }}
                                </dd>

                            </div>

                            <div class="flex justify-between gap-4">

                                <dt class="text-sm text-muted">
                                    Purchased From
                                </dt>

                                <dd class="min-w-0 break-words text-right text-sm font-semibold text-espresso">
                                    {{ $userBook->purchased_from ?? 'Not specified' }}
                                </dd>

                            </div>

                            <div class="border-t border-border pt-4">

                                <p class="text-xs text-muted">
                                    Total Purchase Price
                                </p>

                                <p class="mt-2 font-heading text-3xl font-semibold text-mocha">

                                    @if ($userBook->purchase_price !== null)

                                        ₱{{ number_format($userBook->purchase_price, 2) }}

                                    @else

                                        <span class="text-lg">
                                            Not specified
                                        </span>

                                    @endif

                                </p>

                                @if ($userBook->purchase_price !== null && $userBook->quantity > 1)

                                    <p class="mt-2 text-xs text-muted">

                                        Average ₱{{ number_format(
                                            $userBook->purchase_price / $userBook->quantity,
                                            2
                                        ) }} per copy

                                    </p>

                                @endif

                            </div>

                        </dl>

                    </div>

                @endif

            </section>

        </div>

        {{-- Reading Progress --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-4">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Reading Progress
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Every page brings you a little further.
                    </p>

                </div>

                <a href="{{ route('library.edit', $userBook->id) }}"
                    class="rounded-xl border border-border px-5 py-3 text-sm font-semibold text-mocha hover:bg-cream">

                    Update Progress

                </a>

            </div>

            <div class="mt-8 rounded-xl bg-cream p-6">

                <div class="flex flex-wrap items-end justify-between gap-3">

                    <div>

                        <p class="text-xs font-medium text-muted">
                            Overall Progress
                        </p>

                        <p class="mt-2 font-heading text-4xl font-semibold text-mocha">
                            {{ $progress !== null ? $progress . '%' : 'N/A' }}
                        </p>

                    </div>

                    <p class="text-sm text-muted">

                        {{ $userBook->current_page }}

                        @if ($totalPages)
                            / {{ $totalPages }}
                        @endif

                        pages read

                    </p>

                </div>

                <div class="mt-5 h-3 overflow-hidden rounded-full bg-beige">

                    <div class="h-full rounded-full bg-sage transition-all"
                        style="width: {{ $progress ?? 0 }}%">
                    </div>

                </div>

                @if ($totalPages && $userBook->status !== 'completed')

                    <p class="mt-3 text-xs text-muted">

                        {{ max(0, $totalPages - $userBook->current_page) }}

                        pages remaining

                    </p>

                @elseif (!$totalPages && $userBook->status !== 'completed')

                    <p class="mt-3 text-xs text-muted">
                        Add the total page count to calculate your reading percentage.
                    </p>

                @endif

            </div>

            {{-- Reading Dates --}}
            <div class="mt-6 grid gap-4 sm:grid-cols-2">

                <div class="rounded-xl border border-border p-5">

                    <p class="text-xs font-medium text-muted">
                        Date Started
                    </p>

                    <p class="mt-2 text-sm font-semibold text-espresso">
                        {{ $userBook->started_at?->format('F j, Y') ?? 'Not started yet' }}
                    </p>

                </div>

                <div class="rounded-xl border border-border p-5">

                    <p class="text-xs font-medium text-muted">
                        Date Finished
                    </p>

                    <p class="mt-2 text-sm font-semibold text-espresso">
                        {{ $userBook->finished_at?->format('F j, Y') ?? 'Not completed yet' }}
                    </p>

                </div>

            </div>

        </section>

        {{-- Reading Lists --}}
        <section
            id="reading-lists"
            class="scroll-mt-8 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            {{-- Section Heading --}}
            <div class="flex flex-wrap items-center justify-between gap-4">

                <div class="flex items-center gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-beige">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-7 w-7 text-mocha"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M4 6h16M4 12h16M4 18h10"/>
                            <path d="M19 15v6M16 18h6"/>

                        </svg>

                    </div>

                    <div>

                        <h2 class="font-heading text-2xl font-semibold text-espresso">
                            Reading Lists
                        </h2>

                        <p class="mt-2 text-sm text-muted">
                            Organize this book into your personal collections.
                        </p>

                    </div>

                </div>

                <a href="{{ route('reading-lists.index') }}"
                    class="rounded-xl border border-border px-4 py-2.5 text-sm font-semibold text-mocha transition hover:bg-cream">

                    View All Lists

                </a>

            </div>

            {{-- Existing Reading Lists --}}
            <div class="mt-8">

                <div class="mb-4 flex items-center justify-between gap-3">

                    <h3 class="text-sm font-semibold text-espresso">
                        Included in These Collections
                    </h3>

                    <span class="rounded-full bg-beige/60 px-3 py-1 text-xs font-semibold text-mocha">

                        {{ $existingReadingLists->count() }}

                        {{ $existingReadingLists->count() === 1 ? 'list' : 'lists' }}

                    </span>

                </div>

                @if ($existingReadingLists->isNotEmpty())

                    <div class="space-y-3">

                        @foreach ($existingReadingLists as $readingList)

                            <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-border bg-cream p-4">

                                <div class="flex min-w-0 flex-1 items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-beige">

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5 text-mocha"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round">

                                            <path d="M4 6h16M4 12h16M4 18h16"/>

                                        </svg>

                                    </div>

                                    <div class="min-w-0">

                                        <a href="{{ route('reading-lists.show', $readingList->id) }}"
                                            class="break-words text-sm font-semibold text-espresso hover:text-mocha hover:underline">

                                            {{ $readingList->name }}

                                        </a>

                                        @if ($readingList->description)

                                            <p class="mt-1 line-clamp-2 text-xs text-muted">
                                                {{ $readingList->description }}
                                            </p>

                                        @endif

                                    </div>

                                </div>

                                {{-- Remove from Reading List --}}
                                <form
                                    method="POST"
                                    action="{{ route('reading-lists.books.destroy', [
                                        'id' => $readingList->id,
                                        'bookId' => $userBook->book_id,
                                    ]) }}"
                                    onsubmit="return confirm('Remove this book from the reading list? Your personal library will not be affected.');">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="rounded-lg border border-rose/30 px-3 py-2 text-xs font-semibold text-rose transition hover:bg-rose/10">

                                        Remove

                                    </button>

                                </form>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="rounded-xl border border-dashed border-border bg-cream p-6 text-center">

                        <p class="text-sm font-medium text-espresso">
                            This book is not included in any reading lists yet.
                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-muted">
                            Add it to a collection to keep your reading journey organized.
                        </p>

                    </div>

                @endif

            </div>

            {{-- Add to Reading List --}}
            <div class="mt-8 border-t border-border pt-6">

                <h3 class="text-sm font-semibold text-espresso">
                    Add to a Reading List
                </h3>

                <p class="mt-2 text-xs text-muted">
                    A book can belong to multiple reading lists.
                </p>

                @if ($availableReadingLists->isNotEmpty())

                    <form
                        method="POST"
                        action="{{ route('reading-lists.books.store', $availableReadingLists->first()->id) }}"
                        x-data="{
                            selectedAction: ''
                        }"
                        x-bind:action="selectedAction"
                        x-on:submit="if (!selectedAction) $event.preventDefault()"
                        class="mt-5 space-y-4">

                        @csrf

                        <input
                            type="hidden"
                            name="book_id"
                            value="{{ $userBook->book_id }}"
                        />

                        <div>

                            <label for="reading_list_id"
                                class="mb-2 block text-sm font-medium text-espresso">

                                Select a Reading List

                            </label>

                            <select
                                id="reading_list_id"
                                x-model="selectedAction"
                                required
                                class="block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                                <option value="">
                                    Choose a reading list
                                </option>

                                @foreach ($availableReadingLists as $readingList)

                                    <option value="{{ route('reading-lists.books.store', $readingList->id) }}">

                                        {{ $readingList->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <button
                            type="submit"
                            disabled
                            x-bind:disabled="!selectedAction"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso disabled:cursor-not-allowed disabled:opacity-50">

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

                    <div class="mt-5 rounded-xl border border-border bg-cream p-5">

                        @if ($existingReadingLists->isEmpty())

                            <p class="text-sm font-semibold text-espresso">
                                You don't have any reading lists yet.
                            </p>

                            <p class="mt-2 text-xs leading-relaxed text-muted">
                                Create your first reading list to start organizing your books.
                            </p>

                        @else

                            <p class="text-sm font-semibold text-espresso">
                                This book is already in all your reading lists.
                            </p>

                            <p class="mt-2 text-xs leading-relaxed text-muted">
                                You can create another collection if you want to organize this book differently.
                            </p>

                        @endif

                    </div>

                @endif

                {{-- Create New Reading List --}}
                <a href="{{ route('reading-lists.create') }}"
                    class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-mocha hover:underline">

                    + Create a New Reading List

                </a>

            </div>

            {{-- Reading List Information --}}
            <div class="mt-6 rounded-xl border border-border bg-beige/30 p-4">

                <p class="text-xs leading-relaxed text-muted">
                    Adding or removing this book from a reading list
                    will not change your personal library record,
                    reading progress, purchase information, or review.
                </p>

            </div>

        </section>

        {{-- Personal Notes --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Personal Notes
                </h2>

                <a href="{{ route('library.details.edit', $userBook->id) }}"
                    class="text-sm font-semibold text-mocha hover:underline">

                    Edit Notes

                </a>

            </div>

            @if ($userBook->personal_notes)

                <div class="mt-5 rounded-xl bg-cream p-5">

                    <p class="whitespace-pre-line break-words text-sm leading-relaxed text-espresso">{{ $userBook->personal_notes }}</p>

                </div>

            @else

                <p class="mt-4 text-sm italic text-muted">
                    You haven't added any personal notes for this book.
                </p>

            @endif

        </section>

        {{-- Reading Journal --}}
        <section
            id="reading-journal"
            class="scroll-mt-8 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

            {{-- Journal Heading --}}
            <div class="flex flex-wrap items-center justify-between gap-4">

                <div class="flex items-center gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-beige">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-7 w-7 text-mocha"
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

                    <div>

                        <h2 class="font-heading text-2xl font-semibold text-espresso">
                            Reading Journal
                        </h2>

                        <p class="mt-2 text-sm text-muted">
                            Your thoughts and reflections about this book.
                        </p>

                    </div>

                </div>

                <a href="{{ route('journal.edit', $userBook->id) }}"
                    class="rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                    {{ $hasJournalEntry ? 'Edit Journal Entry' : '+ Write Journal Entry' }}

                </a>

            </div>

            @if ($hasJournalEntry)

                {{-- Rating --}}
                <div class="mt-8">

                    <p class="mb-3 text-sm font-semibold text-espresso">
                        Your Rating
                    </p>

                    @if ($userBook->rating !== null)

                        <div class="rounded-xl bg-cream p-5">

                            <div class="flex flex-wrap items-center gap-3">

                                <div class="flex items-center gap-1">

                                    @for ($star = 1; $star <= 5; $star++)

                                        <span class="text-3xl {{ $star <= $userBook->rating ? 'text-amber-500' : 'text-beige' }}">

                                            &#9733;

                                        </span>

                                    @endfor

                                </div>

                                <span class="font-heading text-2xl font-semibold text-mocha">
                                    {{ $userBook->rating }}/5
                                </span>

                            </div>

                            <p class="mt-3 text-sm italic text-muted">
                                {{ $ratingLabels[$userBook->rating] ?? '' }}
                            </p>

                        </div>

                    @else

                        <div class="rounded-xl bg-cream p-5">

                            <p class="text-sm italic text-muted">
                                Not rated yet.
                            </p>

                            <a href="{{ route('journal.edit', $userBook->id) }}"
                                class="mt-3 inline-flex text-xs font-semibold text-mocha hover:underline">

                                + Add a Rating

                            </a>

                        </div>

                    @endif

                </div>

                {{-- Review --}}
                <div class="mt-6 border-t border-border pt-6">

                    <p class="mb-3 text-sm font-semibold text-espresso">
                        Your Review
                    </p>

                    @if ($userBook->review)

                        <div class="rounded-xl bg-cream p-5 sm:p-6">

                            <p class="mb-4 text-xs font-semibold uppercase tracking-widest text-mocha">
                                My Reflection
                            </p>

                            <p class="whitespace-pre-line break-words text-sm leading-relaxed text-espresso">{{ $userBook->review }}</p>

                        </div>

                    @else

                        <div class="rounded-xl bg-cream p-5">

                            <p class="text-sm italic text-muted">
                                No review has been written yet.
                            </p>

                            <a href="{{ route('journal.edit', $userBook->id) }}"
                                class="mt-3 inline-flex text-xs font-semibold text-mocha hover:underline">

                                + Write a Review

                            </a>

                        </div>

                    @endif

                </div>

                {{-- Journal Actions --}}
                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-border pt-6">

                    <a href="{{ route('journal.index') }}"
                        class="text-sm font-semibold text-mocha hover:underline">

                        View Reading Journal &rarr;

                    </a>

                    <form
                        method="POST"
                        action="{{ route('journal.destroy', $userBook->id) }}"
                        onsubmit="return confirm('Delete this journal entry? Your book and reading progress will remain unchanged.');">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="rounded-xl border border-rose/30 px-4 py-2.5 text-xs font-semibold text-rose transition hover:bg-rose/10">

                            Delete Entry

                        </button>

                    </form>

                </div>

            @else

                {{-- Empty Journal State --}}
                <div class="mt-8 rounded-xl border border-dashed border-border bg-cream px-6 py-10 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-beige">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-8 w-8 text-mocha"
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

                    <h3 class="mt-5 font-heading text-xl font-semibold text-espresso">
                        A Story Worth Remembering
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">

                        You haven't rated or reviewed this book yet.
                        Capture your thoughts and feelings to remember
                        what made this reading experience special.

                    </p>

                    <div class="mt-5 flex justify-center gap-2">

                        @for ($star = 1; $star <= 5; $star++)

                            <span class="text-3xl text-beige">

                                &#9733;

                            </span>

                        @endfor

                    </div>

                    <a href="{{ route('journal.edit', $userBook->id) }}"
                        class="mt-6 inline-flex rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                        Rate and Review This Book

                    </a>

                </div>

                <div class="mt-5 text-center">

                    <a href="{{ route('journal.index') }}"
                        class="text-xs font-semibold text-mocha hover:underline">

                        Explore My Reading Journal &rarr;

                    </a>

                </div>

            @endif

            {{-- Journal Information --}}
            <div class="mt-6 rounded-xl border border-border bg-beige/30 p-4">

                <p class="text-xs leading-relaxed text-muted">

                    Your ratings and reviews are personal.
                    You can update or remove your journal entry at any time
                    without affecting your book details or reading progress.

                </p>

            </div>

        </section>

        {{-- Remove Book --}}
        <section class="rounded-card border border-red-200 bg-white p-6 sm:p-8">

            <h2 class="font-heading text-xl font-semibold text-red-700">
                Remove Book
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-muted">

                Removing this book will delete its personal library record,
                including your customized details, reading progress,
                purchase information, rating, review, and favorite status.

            </p>

            <p class="mt-2 text-xs text-muted">

                The original book record and existing reading list
                associations will not be deleted.
                This action cannot be undone.

            </p>

            <form
                method="POST"
                action="{{ route('library.destroy', $userBook->id) }}"
                onsubmit="return confirm('Are you sure you want to remove this book from your library?');"
                class="mt-5">

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="rounded-xl border border-red-200 bg-red-50 px-6 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">

                    Remove from My Library

                </button>

            </form>

        </section>

        {{-- Closing Message --}}
        <p class="pb-6 text-center font-heading text-sm italic text-muted">
            Every page is a new beginning.
        </p>

    </div>

</x-app-layout>