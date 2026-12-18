<x-app-layout>

    @php
        $statuses = [
            'all' => 'All Favorites',
            'want_to_read' => 'Want to Read',
            'reading' => 'Reading',
            'completed' => 'Completed',
            'on_hold' => 'On Hold',
            'dropped' => 'Dropped',
        ];

        $statusColors = [
            'want_to_read' => 'bg-beige text-mocha',
            'reading' => 'bg-sage/15 text-sage',
            'completed' => 'bg-green-100 text-green-700',
            'on_hold' => 'bg-amber-100 text-amber-700',
            'dropped' => 'bg-gray-100 text-gray-600',
        ];

        $summaryCards = [
            [
                'label' => 'Favorite Books',
                'value' => $totalFavorites,
                'description' => 'Books close to your heart',
                'color' => 'text-rose',
                'background' => 'bg-rose/10',
                'icon' => 'heart',
            ],
            [
                'label' => 'Currently Reading',
                'value' => $readingFavorites,
                'description' => 'Stories in progress',
                'color' => 'text-sage',
                'background' => 'bg-sage/10',
                'icon' => 'book',
            ],
            [
                'label' => 'Completed Favorites',
                'value' => $completedFavorites,
                'description' => 'Stories worth remembering',
                'color' => 'text-mocha',
                'background' => 'bg-beige/60',
                'icon' => 'check',
            ],
            [
                'label' => 'Average Rating',
                'value' => $averageRating !== null
                    ? number_format($averageRating, 1) . '/5'
                    : '—',
                'description' => $ratedFavorites . ' rated favorites',
                'color' => 'text-amber-600',
                'background' => 'bg-amber-50',
                'icon' => 'star',
            ],
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Page Header --}}
        <div class="flex flex-col gap-5 sm:flex-row
                    sm:items-center sm:justify-between">

            <div>
                <p class="mb-2 text-xs font-semibold uppercase
                          tracking-widest text-rose">
                    The stories closest to your heart
                </p>

                <h1 class="font-heading text-3xl font-bold
                           text-espresso sm:text-4xl">
                    My Favorites
                </h1>

                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Some books deserve a special place
                    in your collection.
                </p>
            </div>

            <a href="{{ route('library.index') }}"
               class="inline-flex items-center justify-center gap-2
                      rounded-xl bg-mocha px-5 py-3 text-sm
                      font-semibold text-white transition
                      hover:bg-espresso">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5
                             0 0 1 4 19.5v-15A2.5 2.5
                             0 0 1 6.5 2Z"/>

                </svg>

                Browse My Library
            </a>

        </div>

        {{-- Success Message --}}
        @if (session('success'))

            <div x-data="{ visible: true }"
                 x-show="visible"
                 class="flex items-center justify-between gap-4
                        rounded-xl border border-sage/30
                        bg-sage/10 px-5 py-4 text-sm text-sage">

                <span>{{ session('success') }}</span>

                <button type="button"
                        x-on:click="visible = false"
                        aria-label="Dismiss message"
                        class="text-lg font-semibold">
                    &times;
                </button>

            </div>

        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200
                        bg-red-50 p-4 text-sm text-red-700">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4
                    sm:grid-cols-2 xl:grid-cols-4">

            @foreach ($summaryCards as $card)

                <div class="rounded-card border border-border
                            bg-white p-5 shadow-soft">

                    <div class="mb-4 flex h-11 w-11
                                items-center justify-center rounded-xl
                                {{ $card['background'] }}
                                {{ $card['color'] }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            @switch($card['icon'])

                                @case('heart')
                                    <path d="M20.84 4.61a5.5 5.5
                                        0 0 0-7.78 0L12 5.67
                                        l-1.06-1.06a5.5 5.5
                                        0 0 0-7.78 7.78
                                        l1.06 1.06L12 21.23
                                        l7.78-7.78 1.06-1.06
                                        a5.5 5.5 0 0 0 0-7.78Z"/>
                                    @break

                                @case('book')
                                    <path d="M12 7v14"/>
                                    <path d="M3 18V5c4-1 7 0 9 2
                                             2-2 5-3 9-2v13
                                             c-4-1-7 0-9 3
                                             -2-3-5-4-9-3Z"/>
                                    @break

                                @case('check')
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="m8 12 3 3 5-6"/>
                                    @break

                                @case('star')
                                    <path d="m12 3 2.8 5.7
                                             6.2.9-4.5 4.4
                                             1.1 6.2-5.6-2.9
                                             -5.6 2.9 1.1-6.2
                                             L3 9.6l6.2-.9Z"/>
                                    @break

                            @endswitch

                        </svg>

                    </div>

                    <p class="text-sm font-medium text-muted">
                        {{ $card['label'] }}
                    </p>

                    <p class="mt-1 font-heading text-3xl
                              font-bold text-espresso">
                        {{ $card['value'] }}
                    </p>

                    <p class="mt-2 text-xs text-muted">
                        {{ $card['description'] }}
                    </p>

                </div>

            @endforeach

        </div>

        {{-- Search and Filters --}}
        <div class="rounded-card border border-border
                    bg-white p-5 shadow-soft">

            <form method="GET"
                  action="{{ route('favorites.index') }}"
                  class="grid grid-cols-1 gap-4 lg:grid-cols-12">

                {{-- Search --}}
                <div class="lg:col-span-5">

                    <label for="q"
                           class="mb-2 block text-sm
                                  font-medium text-espresso">
                        Search Favorites
                    </label>

                    <input type="text"
                           id="q"
                           name="q"
                           value="{{ $query }}"
                           maxlength="150"
                           placeholder="Search by title or author..."
                           class="w-full rounded-xl border-border
                                  bg-cream px-4 py-3 text-sm
                                  text-espresso focus:border-mocha
                                  focus:ring-mocha">

                </div>

                {{-- Reading Status --}}
                <div class="lg:col-span-3">

                    <label for="status"
                           class="mb-2 block text-sm
                                  font-medium text-espresso">
                        Reading Status
                    </label>

                    <select id="status"
                            name="status"
                            class="w-full rounded-xl border-border
                                   bg-cream px-4 py-3 text-sm
                                   text-espresso focus:border-mocha
                                   focus:ring-mocha">

                        @foreach ($statuses as $value => $label)

                            <option value="{{ $value }}"
                                @selected($status === $value)>

                                {{ $label }}
                                ({{ $counts[$value] ?? 0 }})

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Sorting --}}
                <div class="lg:col-span-4">

                    <label for="sort"
                           class="mb-2 block text-sm
                                  font-medium text-espresso">
                        Sort By
                    </label>

                    <select id="sort"
                            name="sort"
                            class="w-full rounded-xl border-border
                                   bg-cream px-4 py-3 text-sm
                                   text-espresso focus:border-mocha
                                   focus:ring-mocha">

                        <option value="recent"
                            @selected($sort === 'recent')>
                            Recently Favorited
                        </option>

                        <option value="title_asc"
                            @selected($sort === 'title_asc')>
                            Title: A–Z
                        </option>

                        <option value="title_desc"
                            @selected($sort === 'title_desc')>
                            Title: Z–A
                        </option>

                        <option value="highest_rated"
                            @selected($sort === 'highest_rated')>
                            Highest Rated
                        </option>

                    </select>

                </div>

                {{-- Filter Actions --}}
                <div class="flex flex-wrap gap-3 lg:col-span-12">

                    <button type="submit"
                            class="rounded-xl bg-mocha px-5 py-2.5
                                   text-sm font-semibold text-white
                                   transition hover:bg-espresso">

                        Apply Filters

                    </button>

                    <a href="{{ route('favorites.index') }}"
                       class="rounded-xl border border-border
                              px-5 py-2.5 text-sm font-medium
                              text-muted transition hover:bg-cream">

                        Clear Filters

                    </a>

                </div>

            </form>

        </div>

        {{-- Collection Heading --}}
        <div class="flex items-center justify-between gap-4">

            <h2 class="font-heading text-2xl font-bold text-espresso">
                Your Favorite Collection
            </h2>

            <span class="text-sm text-muted">
                {{ $favorites->total() }}
                {{ $favorites->total() === 1 ? 'book' : 'books' }}
            </span>

        </div>

        {{-- Empty State --}}
        @if ($favorites->isEmpty())

            <div class="rounded-card border border-dashed
                        border-border bg-white px-6 py-16
                        text-center shadow-soft">

                <div class="mx-auto mb-5 flex h-20 w-20
                            items-center justify-center
                            rounded-full bg-rose/10 text-rose">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-10 w-10"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M20.84 4.61a5.5 5.5
                            0 0 0-7.78 0L12 5.67
                            l-1.06-1.06a5.5 5.5
                            0 0 0-7.78 7.78
                            l1.06 1.06L12 21.23
                            l7.78-7.78 1.06-1.06
                            a5.5 5.5 0 0 0 0-7.78Z"/>

                    </svg>

                </div>

                @if ($totalFavorites === 0)

                    <h3 class="font-heading text-2xl
                               font-bold text-espresso">
                        Your favorites are waiting
                    </h3>

                    <p class="mx-auto mt-3 max-w-md
                              text-sm leading-relaxed text-muted">
                        Every reader has stories that stay with them.
                        Mark the books you love using the heart button
                        in your personal library.
                    </p>

                    <a href="{{ route('library.index') }}"
                       class="mt-6 inline-flex rounded-xl
                              bg-mocha px-6 py-3 text-sm
                              font-semibold text-white
                              transition hover:bg-espresso">

                        Explore My Library

                    </a>

                @else

                    <h3 class="font-heading text-2xl
                               font-bold text-espresso">
                        No matching favorites
                    </h3>

                    <p class="mt-3 text-sm text-muted">
                        Try another search or change your filters.
                    </p>

                    <a href="{{ route('favorites.index') }}"
                       class="mt-6 inline-flex rounded-xl
                              bg-mocha px-6 py-3 text-sm
                              font-semibold text-white
                              transition hover:bg-espresso">

                        Clear Filters

                    </a>

                @endif

            </div>

        @else

            {{-- Favorite Book Cards --}}
            <div class="grid grid-cols-1 gap-6
                        md:grid-cols-2 xl:grid-cols-3">

                @foreach ($favorites as $userBook)

                    <article class="flex flex-col overflow-hidden
                                    rounded-card border border-border
                                    bg-white shadow-soft transition
                                    hover:shadow-card">

                        <div class="flex flex-1 flex-col p-5">

                            <div class="flex items-start gap-4">

                                {{-- Book Cover --}}
                                <a href="{{ route('library.show', $userBook->id) }}"
                                   class="block h-40 w-28 shrink-0
                                          overflow-hidden rounded-lg
                                          bg-beige shadow-sm">

                                    @if ($userBook->display_cover_url)

                                        <img
                                            src="{{ $userBook->display_cover_url }}"
                                            alt="{{ $userBook->display_title }}"
                                            loading="lazy"
                                            referrerpolicy="no-referrer"
                                            class="h-full w-full object-cover"
                                            onerror="this.onerror=null;
                                                this.style.display='none';
                                                this.nextElementSibling.classList.remove('hidden');
                                                this.nextElementSibling.classList.add('flex');">

                                        <div class="hidden h-full w-full
                                                    items-center justify-center
                                                    p-3 text-center">

                                            <span class="font-heading text-sm
                                                         font-semibold text-mocha">
                                                {{ $userBook->display_title }}
                                            </span>

                                        </div>

                                    @else

                                        <div class="flex h-full w-full
                                                    items-center justify-center
                                                    p-3 text-center">

                                            <span class="font-heading text-sm
                                                         font-semibold text-mocha">
                                                {{ $userBook->display_title }}
                                            </span>

                                        </div>

                                    @endif

                                </a>

                                {{-- Book Information --}}
                                <div class="min-w-0 flex-1">

                                    <div class="mb-3 flex items-start
                                                justify-between gap-2">

                                        <span class="inline-flex rounded-full
                                                     px-2.5 py-1 text-xs
                                                     font-medium
                                                     {{ $statusColors[$userBook->status]
                                                        ?? 'bg-gray-100 text-gray-600' }}">

                                            {{ $userBook->status_label }}

                                        </span>

                                        <x-favorite-button
                                            :user-book="$userBook"
                                            size="sm"
                                        />

                                    </div>

                                    <a href="{{ route('library.show', $userBook->id) }}"
                                       class="font-heading text-lg font-bold
                                              leading-snug text-espresso
                                              transition hover:text-mocha
                                              line-clamp-2">

                                        {{ $userBook->display_title }}

                                    </a>

                                    <p class="mt-1 text-sm text-muted
                                              line-clamp-2">
                                        {{ $userBook->display_author }}
                                    </p>

                                    @if ($userBook->display_publication_year)

                                        <p class="mt-2 text-xs text-muted">
                                            {{ $userBook->display_publication_year }}
                                        </p>

                                    @endif

                                    @if ($userBook->book_format)

                                        <p class="mt-1 text-xs text-muted">
                                            {{ $userBook->format_label }}
                                        </p>

                                    @endif

                                    {{-- Rating --}}
                                    <div class="mt-3">

                                        @if ($userBook->rating)

                                            <div class="flex items-center
                                                        gap-1 text-amber-500">

                                                @for ($star = 1; $star <= 5; $star++)

                                                    <span class="text-lg">
                                                        {{ $star <= $userBook->rating
                                                            ? '★' : '☆' }}
                                                    </span>

                                                @endfor

                                            </div>

                                            <p class="text-xs text-muted">
                                                {{ $userBook->rating }}/5 rating
                                            </p>

                                        @else

                                            <p class="text-xs italic text-muted">
                                                Not rated yet
                                            </p>

                                        @endif

                                    </div>

                                </div>

                            </div>

                            {{-- Genre --}}
                            @if ($userBook->display_genre)

                                <div class="mt-4">

                                    <span class="inline-block max-w-full
                                                 truncate rounded-full
                                                 bg-cream px-3 py-1
                                                 text-xs text-mocha">

                                        {{ $userBook->display_genre }}

                                    </span>

                                </div>

                            @endif

                            {{-- Reading Progress --}}
                            <div class="mt-5 rounded-xl bg-cream p-4">

                                <div class="mb-2 flex items-center
                                            justify-between gap-2">

                                    <span class="text-xs font-medium
                                                 text-muted">
                                        Reading Progress
                                    </span>

                                    <span class="text-xs font-semibold
                                                 text-sage">

                                        {{ $userBook->progress_percentage !== null
                                            ? $userBook->progress_percentage . '%'
                                            : 'Unknown' }}

                                    </span>

                                </div>

                                <div class="h-2 overflow-hidden
                                            rounded-full bg-beige">

                                    <div class="h-full rounded-full
                                                bg-sage transition-all"
                                         style="width: {{ $userBook->progress_percentage ?? 0 }}%">
                                    </div>

                                </div>

                                <p class="mt-2 text-xs text-muted">

                                    @if ($userBook->display_total_pages)

                                        {{ number_format($userBook->current_page) }}
                                        of
                                        {{ number_format($userBook->display_total_pages) }}
                                        pages

                                    @else

                                        {{ number_format($userBook->current_page) }}
                                        pages read

                                    @endif

                                </p>

                            </div>

                            {{-- Date Favorited --}}
                            <p class="mt-4 text-xs text-muted">

                                @if ($userBook->favorited_at)

                                    Favorited on
                                    {{ $userBook->favorited_at->format('M d, Y') }}

                                @else

                                    Favorite date unavailable

                                @endif

                            </p>

                            {{-- Book Actions --}}
                            <div class="mt-auto pt-5">

                                <div class="flex flex-wrap gap-2">

                                    <a href="{{ route('library.show', $userBook->id) }}"
                                       class="flex-1 rounded-xl bg-mocha
                                              px-3 py-2.5 text-center
                                              text-xs font-semibold
                                              text-white transition
                                              hover:bg-espresso">

                                        View Details

                                    </a>

                                    <a href="{{ route('journal.edit', $userBook->id) }}"
                                       class="flex-1 rounded-xl border
                                              border-border px-3 py-2.5
                                              text-center text-xs
                                              font-semibold text-mocha
                                              transition hover:bg-cream">

                                        {{ $userBook->rating || $userBook->review
                                            ? 'Edit Journal'
                                            : 'Write Review' }}

                                    </a>

                                </div>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="pt-2">
                {{ $favorites->links() }}
            </div>

        @endif

        {{-- Closing Message --}}
        <div class="rounded-card border border-border
                    bg-beige/40 px-6 py-8 text-center">

            <p class="font-heading text-xl italic text-mocha">
                “Some stories end, but they never really leave us.”
            </p>

            <p class="mt-2 text-xs uppercase
                      tracking-widest text-muted">
                Between Pages
            </p>

        </div>

    </div>

</x-app-layout>