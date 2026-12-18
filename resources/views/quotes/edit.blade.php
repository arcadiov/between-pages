
<x-app-layout>

    @php
        $bookOptions = $books->mapWithKeys(function ($userBook) {
            return [
                $userBook->book_id => [
                    'title' => $userBook->display_title,
                    'author' => $userBook->display_author,
                    'cover' => $userBook->display_cover_url,
                    'pages' => $userBook->display_total_pages,
                ],
            ];
        })->all();

        // Preserve the original book if removed from My Library.
        if (!$personalBook) {
            $bookOptions[$favoriteQuote->book_id] = [
                'title' => $favoriteQuote->book->title,
                'author' => $favoriteQuote->book->author ?? 'Unknown author',
                'cover' => $favoriteQuote->book->cover_url,
                'pages' => $favoriteQuote->book->total_pages,
            ];
        }

        $initialBookId = (string) old(
            'book_id',
            $favoriteQuote->book_id
        );

        $initialQuote = (string) old(
            'quote',
            $favoriteQuote->quote
        );

        $initialPage = old(
            'page_number',
            $favoriteQuote->page_number ?? ''
        );

        $initialNotes = (string) old(
            'notes',
            $favoriteQuote->notes ?? ''
        );
    @endphp

    {{-- Page Heading --}}
    <div class="mb-8">

        <a href="{{ route('quotes.index') }}"
           class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-mocha transition hover:text-espresso">

            <svg class="h-4 w-4"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="m12 19-7-7 7-7M5 12h14"/>

            </svg>

            Back to Favorite Quotes

        </a>

        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            Your Personal Collection
        </p>

        <h1 class="font-heading text-3xl font-bold text-espresso sm:text-4xl">
            Edit Favorite Quote
        </h1>

        <p class="mt-2 text-sm text-muted">
            Revisit the words that stayed with you.
        </p>

    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())

        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">

            <p class="mb-2 text-sm font-semibold text-red-700">
                Please review the following:
            </p>

            <ul class="list-inside list-disc space-y-1 text-sm text-red-600">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <div
        x-data="{
            books: @js($bookOptions),
            selectedBookId: @js($initialBookId),
            quoteText: @js($initialQuote),
            pageNumber: @js($initialPage),
            notes: @js($initialNotes),
            imageError: false,

            get selectedBook() {
                return this.books[this.selectedBookId] || null;
            }
        }"
        class="grid grid-cols-1 items-start gap-8 xl:grid-cols-3">

        {{-- Edit Quote Form --}}
        <div class="xl:col-span-2">

            <form method="POST"
                  action="{{ route('quotes.update', $favoriteQuote->id) }}"
                  class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                @csrf
                @method('PATCH')

                <div class="mb-8 border-b border-border pb-5">

                    <h2 class="font-heading text-xl font-semibold text-espresso">
                        Update Quote Details
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Make changes to your saved quote and personal reflection.
                    </p>

                </div>

                {{-- Book Selection --}}
                <div class="mb-6">

                    <label for="book_id"
                           class="mb-2 block text-sm font-semibold text-espresso">

                        Select Book
                        <span class="text-rose">*</span>

                    </label>

                    <select id="book_id"
                            name="book_id"
                            x-model="selectedBookId"
                            x-on:change="imageError = false"
                            required
                            class="w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                        @unless ($personalBook)

                            <option value="{{ $favoriteQuote->book_id }}"
                                @selected($initialBookId === (string) $favoriteQuote->book_id)>

                                {{ $favoriteQuote->book->title }}
                                (Removed from Library)

                            </option>

                        @endunless

                        @foreach ($books as $userBook)

                            <option value="{{ $userBook->book_id }}"
                                @selected($initialBookId === (string) $userBook->book_id)>

                                {{ $userBook->display_title }}
                                — {{ $userBook->display_author }}

                            </option>

                        @endforeach

                    </select>

                    @unless ($personalBook)

                        <div class="mt-3 rounded-lg bg-beige p-3 text-xs leading-relaxed text-muted">

                            The original book is no longer in your personal
                            library. You can keep this association or select
                            another book from your library.

                        </div>

                    @endunless

                    <x-input-error
                        :messages="$errors->get('book_id')"
                        class="mt-2"/>

                </div>

                {{-- Selected Book Information --}}
                <div x-show="selectedBook"
                     x-cloak
                     class="mb-6 flex items-center gap-4 rounded-xl border border-border bg-cream p-4">

                    <div class="relative h-24 w-16 shrink-0 overflow-hidden rounded-md bg-beige">

                        <template x-if="selectedBook && selectedBook.cover && !imageError">

                            <img x-bind:src="selectedBook.cover"
                                 x-bind:alt="selectedBook.title + ' cover'"
                                 x-on:error="imageError = true"
                                 referrerpolicy="no-referrer"
                                 class="h-full w-full object-cover">

                        </template>

                        <div x-show="!selectedBook?.cover || imageError"
                             class="absolute inset-0 flex items-center justify-center text-mocha">

                            <svg class="h-8 w-8"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 7v14m0-14C9 4 5 4 2 5v14c4-1 7 0 10 2 3-2 6-3 10-2V5c-3-1-7-1-10 2Z"/>

                            </svg>

                        </div>

                    </div>

                    <div class="min-w-0">

                        <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-mocha">
                            Selected Book
                        </p>

                        <p x-text="selectedBook?.title"
                           class="break-words font-semibold text-espresso">
                        </p>

                        <p x-text="selectedBook?.author"
                           class="mt-1 text-sm text-muted">
                        </p>

                        <p x-show="selectedBook?.pages"
                           class="mt-2 text-xs text-muted">

                            Recorded pages:
                            <span x-text="selectedBook?.pages"></span>

                        </p>

                    </div>

                </div>

                {{-- Favorite Quote --}}
                <div class="mb-6">

                    <div class="mb-2 flex items-center justify-between gap-2">

                        <label for="quote"
                               class="text-sm font-semibold text-espresso">

                            Favorite Quote
                            <span class="text-rose">*</span>

                        </label>

                        <span class="text-xs text-muted">

                            <span x-text="quoteText.length"></span>/5000

                        </span>

                    </div>

                    <textarea id="quote"
                              name="quote"
                              x-model="quoteText"
                              rows="6"
                              maxlength="5000"
                              required
                              placeholder="Enter your favorite quote..."
                              class="w-full resize-y rounded-xl border-border bg-cream px-4 py-3 text-sm leading-relaxed text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha">{{ $initialQuote }}</textarea>

                    <x-input-error
                        :messages="$errors->get('quote')"
                        class="mt-2"/>

                </div>

                {{-- Page Number --}}
                <div class="mb-6">

                    <label for="page_number"
                           class="mb-2 block text-sm font-semibold text-espresso">

                        Page Number

                        <span class="font-normal text-muted">
                            (Optional)
                        </span>

                    </label>

                    <input type="number"
                           id="page_number"
                           name="page_number"
                           x-model="pageNumber"
                           value="{{ $initialPage }}"
                           min="1"
                           step="1"
                           x-bind:max="selectedBook?.pages || 4294967295"
                           placeholder="e.g. 125"
                           class="w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha sm:max-w-xs">

                    <p x-show="selectedBook?.pages"
                       x-cloak
                       class="mt-2 text-xs text-muted">

                        Enter a page number between 1 and
                        <span x-text="selectedBook?.pages"></span>.

                    </p>

                    <p x-show="!selectedBook?.pages"
                       class="mt-2 text-xs text-muted">

                        Leave this blank if the page number is unknown.

                    </p>

                    <x-input-error
                        :messages="$errors->get('page_number')"
                        class="mt-2"/>

                </div>

                {{-- Personal Reflection --}}
                <div class="mb-8">

                    <div class="mb-2 flex items-center justify-between gap-2">

                        <label for="notes"
                               class="text-sm font-semibold text-espresso">

                            Personal Reflection

                            <span class="font-normal text-muted">
                                (Optional)
                            </span>

                        </label>

                        <span class="text-xs text-muted">

                            <span x-text="notes.length"></span>/5000

                        </span>

                    </div>

                    <textarea id="notes"
                              name="notes"
                              x-model="notes"
                              rows="5"
                              maxlength="5000"
                              placeholder="Why does this quote mean something to you?"
                              class="w-full resize-y rounded-xl border-border bg-cream px-4 py-3 text-sm leading-relaxed text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha">{{ $initialNotes }}</textarea>

                    <p class="mt-2 text-xs text-muted">
                        Your thoughts may change as you revisit a passage.
                    </p>

                    <x-input-error
                        :messages="$errors->get('notes')"
                        class="mt-2"/>

                </div>

                {{-- Form Actions --}}
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-border pt-6">

                    <a href="{{ route('quotes.index') }}"
                       class="rounded-xl border border-border px-5 py-3 text-sm font-semibold text-muted transition hover:bg-cream">

                        Cancel

                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90">

                        <svg class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="m5 12 4 4L19 6"/>

                        </svg>

                        Save Changes

                    </button>

                </div>

            </form>

            {{-- Delete Quote Section --}}
            <div class="mt-6 rounded-card border border-rose/30 bg-white p-6 shadow-soft">

                <h3 class="font-heading text-lg font-semibold text-rose">
                    Delete Quote
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Permanently remove this quote and its personal reflection
                    from your collection. This will not delete the associated book.
                </p>

                <form method="POST"
                      action="{{ route('quotes.destroy', $favoriteQuote->id) }}"
                      onsubmit="return confirm('Are you sure you want to permanently delete this favorite quote?');"
                      class="mt-4">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl border border-rose/30 bg-rose/10 px-5 py-3 text-sm font-semibold text-rose transition hover:bg-rose hover:text-white">

                        <svg class="h-4 w-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/>

                        </svg>

                        Delete Quote

                    </button>

                </form>

            </div>

        </div>

        {{-- Right Sidebar --}}
        <div class="space-y-6">

            {{-- Live Preview --}}
            <div class="rounded-card border border-border bg-white p-6 shadow-soft">

                <p class="mb-5 text-xs font-semibold uppercase tracking-widest text-mocha">
                    Live Preview
                </p>

                <svg class="mb-4 h-10 w-10 text-mocha"
                     viewBox="0 0 24 24"
                     fill="currentColor">

                    <path d="M3 5h7v7c0 5-3 8-7 9v-3c2-1 4-3 4-6H3V5Zm11 0h7v7c0 5-3 8-7 9v-3c2-1 4-3 4-6h-4V5Z"/>

                </svg>

                <blockquote
                    x-text="quoteText.trim() ? '“' + quoteText + '”' : 'Your favorite words will appear here...'"
                    class="whitespace-pre-line break-words font-heading text-xl italic leading-relaxed text-espresso">
                </blockquote>

                <div class="mt-6 border-t border-border pt-4">

                    <p x-text="selectedBook?.title || 'Book title'"
                       class="break-words text-sm font-semibold text-espresso">
                    </p>

                    <p x-text="selectedBook?.author || 'Author name'"
                       class="mt-1 text-xs text-muted">
                    </p>

                    <span x-show="pageNumber"
                          x-cloak
                          class="mt-3 inline-flex rounded-full bg-beige px-3 py-1 text-xs font-medium text-mocha">

                        Page&nbsp;<span x-text="pageNumber"></span>

                    </span>

                </div>

                <div x-show="notes.trim()"
                     x-cloak
                     class="mt-5 rounded-xl bg-cream p-4">

                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-mocha">
                        Personal Reflection
                    </p>

                    <p x-text="notes"
                       class="whitespace-pre-line break-words text-sm leading-relaxed text-muted">
                    </p>

                </div>

            </div>

            {{-- Quote Information --}}
            <div class="rounded-card border border-border bg-white p-6 shadow-soft">

                <h3 class="mb-5 font-heading text-lg font-semibold text-espresso">
                    Quote Information
                </h3>

                <div class="space-y-4">

                    <div class="flex items-start gap-3">

                        <div class="rounded-lg bg-beige p-2 text-mocha">

                            <svg class="h-5 w-5"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <rect x="3" y="5" width="18" height="16" rx="2"/>

                                <path stroke-linecap="round"
                                      d="M16 3v4M8 3v4M3 10h18"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-xs text-muted">
                                Date Saved
                            </p>

                            <p class="mt-1 text-sm font-semibold text-espresso">
                                {{ $favoriteQuote->created_at->format('F d, Y') }}
                            </p>

                        </div>

                    </div>

                    <div class="flex items-start gap-3">

                        <div class="rounded-lg bg-beige p-2 text-mocha">

                            <svg class="h-5 w-5"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <circle cx="12" cy="12" r="9"/>

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 7v5l3 2"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-xs text-muted">
                                Last Updated
                            </p>

                            <p class="mt-1 text-sm font-semibold text-espresso">
                                {{ $favoriteQuote->updated_at->format('F d, Y') }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Decorative Banner --}}
            <div class="rounded-card bg-espresso p-6 text-center">

                <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-beige">
                    Between Pages
                </p>

                <p class="font-heading text-xl italic leading-relaxed text-white">
                    The same words can mean something different
                    at different moments in our lives.
                </p>

            </div>

        </div>

    </div>

</x-app-layout>
