
<x-app-layout>

    {{-- Page Heading --}}
    <div class="mb-8">

        <a href="{{ route('quotes.index') }}"
           class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-mocha transition hover:text-espresso">

            <svg class="h-4 w-4" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="m12 19-7-7 7-7M5 12h14"/>
            </svg>

            Back to Favorite Quotes

        </a>

        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            Your Personal Collection
        </p>

        <h1 class="font-heading text-3xl font-bold text-espresso sm:text-4xl">
            Save a Favorite Quote
        </h1>

        <p class="mt-2 text-sm text-muted">
            Keep the words that mean something to you.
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

    @if ($books->isEmpty())

        {{-- Empty Library State --}}
        <div class="rounded-card border border-border bg-white px-6 py-16 text-center shadow-soft">

            <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-beige text-mocha">

                <svg class="h-10 w-10"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 7v14m0-14C9 4 5 4 2 5v14c4-1 7 0 10 2 3-2 6-3 10-2V5c-3-1-7-1-10 2Z"/>

                </svg>

            </div>

            <h2 class="font-heading text-2xl font-semibold text-espresso">
                Your library is empty
            </h2>

            <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-muted">
                Before saving a favorite quote, add at least one book
                to your personal library.
            </p>

            <div class="mt-6 flex flex-wrap justify-center gap-3">

                <a href="{{ route('discover.index') }}"
                   class="rounded-xl bg-mocha px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90">

                    Discover Books

                </a>

                <a href="{{ route('library.manual.create') }}"
                   class="rounded-xl border border-border px-5 py-3 text-sm font-semibold text-mocha transition hover:bg-cream">

                    Add Book Manually

                </a>

            </div>

        </div>

    @else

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

            $initialBookId = (string) old(
                'book_id',
                $selectedBookId ?? ''
            );

            $initialQuote = old('quote', '');
            $initialPage = old('page_number', '');
            $initialNotes = old('notes', '');
        @endphp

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

            {{-- Add Quote Form --}}
            <div class="xl:col-span-2">

                <form method="POST"
                      action="{{ route('quotes.store') }}"
                      class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                    @csrf

                    <div class="mb-8 border-b border-border pb-5">

                        <h2 class="font-heading text-xl font-semibold text-espresso">
                            Quote Details
                        </h2>

                        <p class="mt-2 text-sm text-muted">
                            Fields marked with an asterisk (*) are required.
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

                            <option value="">
                                Choose a book from your library
                            </option>

                            @foreach ($books as $userBook)

                                <option value="{{ $userBook->book_id }}"
                                    @selected($initialBookId === (string) $userBook->book_id)>

                                    {{ $userBook->display_title }}
                                    — {{ $userBook->display_author }}

                                </option>

                            @endforeach

                        </select>

                        <p class="mt-2 text-xs text-muted">
                            Only books in your personal library are available.
                        </p>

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

                    {{-- Quote --}}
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
                                  placeholder="Enter the passage or words you want to remember..."
                                  class="w-full resize-y rounded-xl border-border bg-cream px-4 py-3 text-sm leading-relaxed text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha">{{ old('quote') }}</textarea>

                        <p class="mt-2 text-xs text-muted">
                            Save the exact words that stood out to you.
                        </p>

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
                               value="{{ old('page_number') }}"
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

                            Leave this blank if you do not remember the page.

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
                                  class="w-full resize-y rounded-xl border-border bg-cream px-4 py-3 text-sm leading-relaxed text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha">{{ old('notes') }}</textarea>

                        <p class="mt-2 text-xs text-muted">
                            Write your thoughts, feelings, or memories associated with this passage.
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
                                 stroke-width="1.8">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M6 4h12v17l-6-4-6 4V4Z"/>

                            </svg>

                            Save Quote

                        </button>

                    </div>

                </form>

            </div>

            {{-- Right Sidebar --}}
            <div class="space-y-6">

                {{-- Live Quote Preview --}}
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

                {{-- Helpful Information --}}
                <div class="rounded-card bg-beige p-6">

                    <div class="mb-4 flex items-center gap-2">

                        <svg class="h-5 w-5 text-mocha"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <circle cx="12" cy="12" r="9"/>

                            <path stroke-linecap="round"
                                  d="M12 11v5m0-8h.01"/>

                        </svg>

                        <h3 class="font-heading text-lg font-semibold text-espresso">
                            Make it meaningful
                        </h3>

                    </div>

                    <ul class="space-y-3 text-sm leading-relaxed text-muted">

                        <li class="flex items-start gap-2">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-mocha"></span>
                            Save passages that inspire you or make you think.
                        </li>

                        <li class="flex items-start gap-2">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-mocha"></span>
                            Include a page number so you can find the passage again.
                        </li>

                        <li class="flex items-start gap-2">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-mocha"></span>
                            Add a personal reflection to remember why it matters.
                        </li>

                        <li class="flex items-start gap-2">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-mocha"></span>
                            You can save multiple quotes from the same book.
                        </li>

                    </ul>

                </div>

                {{-- Decorative Banner --}}
                <div class="rounded-card bg-espresso p-6 text-center">

                    <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-beige">
                        Between Pages
                    </p>

                    <p class="font-heading text-xl italic leading-relaxed text-white">
                        Every meaningful passage deserves a place to stay.
                    </p>

                </div>

            </div>

        </div>

    @endif

</x-app-layout>
