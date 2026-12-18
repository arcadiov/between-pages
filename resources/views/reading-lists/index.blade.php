<x-app-layout>

    <div class="mx-auto max-w-7xl space-y-8">

        {{-- Page Heading --}}
        <section class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>

                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                    Your curated collections
                </p>

                <h1 class="font-heading text-4xl font-semibold text-espresso">
                    Reading Lists
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-muted">
                    Organize your books into meaningful collections
                    and create your own reading adventures.
                </p>

            </div>

            <a href="{{ route('reading-lists.create') }}"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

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

                Create Reading List

            </a>

        </section>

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

        {{-- Collection Summary --}}
        <section class="flex items-center gap-5 rounded-card border border-border bg-white p-6 shadow-soft">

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

                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>

                </svg>

            </div>

            <div>

                <p class="text-sm font-medium text-muted">
                    My Collections
                </p>

                <p class="mt-1 font-heading text-3xl font-semibold text-espresso">

                    {{ number_format($readingLists->total()) }}

                </p>

                <p class="mt-1 text-xs text-muted">
                    Personal reading lists
                </p>

            </div>

        </section>

        {{-- Reading Lists --}}
        @if ($readingLists->isEmpty())

            {{-- Empty State --}}
            <section class="rounded-card border border-border bg-white px-6 py-16 text-center shadow-soft">

                <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-beige/60">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-12 w-12 text-mocha"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.4"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14"/>
                        <path d="M4 19a2 2 0 0 1 2-2h14v4H6a2 2 0 0 1-2-2Z"/>
                        <path d="M8 7h8M8 11h5"/>

                    </svg>

                </div>

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Your collections start here
                </h2>

                <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">
                    Create your first reading list to organize books
                    by genre, mood, reading plans, or anything
                    meaningful to you.
                </p>

                <a href="{{ route('reading-lists.create') }}"
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                    Create Your First List

                </a>

            </section>

        @else

            <section class="space-y-5">

                <div class="flex items-center justify-between">

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        My Reading Lists
                    </h2>

                    <span class="text-xs text-muted">

                        {{ $readingLists->total() }}
                        {{ $readingLists->total() === 1 ? 'collection' : 'collections' }}

                    </span>

                </div>

                <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach ($readingLists as $readingList)

                        <article class="flex h-full flex-col overflow-hidden rounded-card border border-border bg-white shadow-soft transition hover:shadow-card">

                            {{-- Collection Header --}}
                            <a href="{{ route('reading-lists.show', $readingList->id) }}"
                                class="flex h-36 items-center justify-center border-b border-border bg-gradient-to-br from-beige to-cream">

                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-white/80 bg-white/70 shadow-soft">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-10 w-10 text-mocha"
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

                            </a>

                            {{-- Collection Information --}}
                            <div class="flex flex-1 flex-col p-6">

                                <div class="flex items-center justify-between gap-3">

                                    <span class="rounded-full bg-beige/60 px-3 py-1 text-xs font-semibold text-mocha">

                                        {{ $readingList->books_count }}
                                        {{ $readingList->books_count === 1 ? 'book' : 'books' }}

                                    </span>

                                    <span class="text-xs text-muted">

                                        {{ $readingList->created_at->format('M d, Y') }}

                                    </span>

                                </div>

                                <a href="{{ route('reading-lists.show', $readingList->id) }}"
                                    class="mt-4 break-words font-heading text-xl font-semibold text-espresso transition hover:text-mocha">

                                    {{ $readingList->name }}

                                </a>

                                <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-muted">

                                    {{ $readingList->description ?: 'No description added yet.' }}

                                </p>

                                <p class="mb-5 mt-4 text-xs text-muted">

                                    Updated {{ $readingList->updated_at->diffForHumans() }}

                                </p>

                                {{-- Collection Actions --}}
                                <div class="mt-auto space-y-3 border-t border-border pt-5">

                                    <a href="{{ route('reading-lists.show', $readingList->id) }}"
                                        class="block w-full rounded-xl bg-mocha px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-espresso">

                                        View Reading List

                                    </a>

                                    <div class="grid grid-cols-2 gap-3">

                                        <a href="{{ route('reading-lists.edit', $readingList->id) }}"
                                            class="rounded-xl border border-border px-4 py-2.5 text-center text-sm font-medium text-mocha transition hover:bg-beige/40">

                                            Edit

                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('reading-lists.destroy', $readingList->id) }}"
                                            onsubmit="return confirm('Delete this reading list? Your books will remain in My Library.');">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="w-full rounded-xl border border-rose/30 px-4 py-2.5 text-sm font-medium text-rose transition hover:bg-rose/10">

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
                @if ($readingLists->hasPages())

                    <div class="pt-4">

                        {{ $readingLists->links() }}

                    </div>

                @endif

            </section>

        @endif

        {{-- Reading List Inspiration --}}
        <section class="rounded-card border border-border bg-beige/30 p-6 sm:p-8">

            <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                A little inspiration
            </p>

            <h2 class="mt-2 font-heading text-2xl font-semibold text-espresso">
                Make every collection your own.
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-muted">
                Not sure where to start? Here are some ideas
                for your next reading list.
            </p>

            <div class="mt-5 flex flex-wrap gap-2">

                @foreach ([
                    'To Be Read (TBR)',
                    'Weekend Reads',
                    'Romance Collection',
                    'Comfort Reads',
                    'Books to Buy',
                    'Five-Star Reads',
                    'Reading Challenge',
                    'All-Time Favorites',
                ] as $suggestion)

                    <span class="rounded-full border border-border bg-white px-4 py-2 text-xs font-medium text-mocha">

                        {{ $suggestion }}

                    </span>

                @endforeach

            </div>

        </section>

    </div>

</x-app-layout>