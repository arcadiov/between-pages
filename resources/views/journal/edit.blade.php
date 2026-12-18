<x-app-layout>

    @php
        $hasEntry = $userBook->rating !== null || $userBook->review !== null;

        $statusColors = [
            'want_to_read' => 'bg-beige text-mocha',
            'reading' => 'bg-sage/20 text-espresso',
            'completed' => 'bg-green-100 text-green-700',
            'on_hold' => 'bg-amber-100 text-amber-700',
            'dropped' => 'bg-rose/20 text-espresso',
        ];
    @endphp

    <div class="mx-auto max-w-4xl space-y-8">

        {{-- Back Navigation --}}
        <a href="{{ route('journal.index') }}"
            class="inline-flex text-sm font-semibold text-mocha hover:underline">

            &larr; Back to Reading Journal

        </a>

        {{-- Page Heading --}}
        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                Your thoughts between the pages
            </p>

            <h1 class="mt-2 font-heading text-3xl font-semibold text-espresso sm:text-4xl">

                {{ $hasEntry ? 'Edit Journal Entry' : 'Write a Journal Entry' }}

            </h1>

            <p class="mt-3 text-sm leading-relaxed text-muted">

                Capture your thoughts, favorite moments, and feelings about this book.

            </p>

        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">

                <p class="mb-2 font-semibold">
                    Please review the following:
                </p>

                @foreach ($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        {{-- Selected Book --}}
        <section class="rounded-card border border-border bg-white p-6 shadow-soft">

            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">

                {{-- Book Cover --}}
                <div class="flex h-44 w-full shrink-0 items-center justify-center rounded-xl bg-beige/50 p-4 sm:w-32">

                    @if ($userBook->display_cover_url)

                        <img
                            src="{{ $userBook->display_cover_url }}"
                            alt="Cover of {{ $userBook->display_title }}"
                            referrerpolicy="no-referrer"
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

                {{-- Book Information --}}
                <div class="min-w-0 flex-1">

                    <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                        Your selected book
                    </p>

                    <h2 class="mt-3 break-words font-heading text-2xl font-semibold text-espresso">

                        {{ $userBook->display_title }}

                    </h2>

                    <p class="mt-2 text-sm text-muted">

                        by {{ $userBook->display_author }}

                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-2">

                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $statusColors[$userBook->status] ?? 'bg-beige text-mocha' }}">

                            {{ $userBook->status_label }}

                        </span>

                        @if ($userBook->display_genre)

                            <span class="rounded-full bg-cream px-3 py-1 text-xs text-muted">

                                {{ $userBook->display_genre }}

                            </span>

                        @endif

                        @if ($userBook->book_format)

                            <span class="rounded-full bg-beige/50 px-3 py-1 text-xs text-mocha">

                                {{ $userBook->format_label }}

                            </span>

                        @endif

                    </div>

                    <a href="{{ route('library.show', $userBook->id) }}"
                        class="mt-5 inline-flex text-sm font-semibold text-mocha hover:underline">

                        View Book Details &rarr;

                    </a>

                </div>

            </div>

        </section>

        {{-- Journal Form --}}
        <form
            method="POST"
            action="{{ route('journal.update', $userBook->id) }}"
            x-data="{
                rating: @js((int) old('rating', $userBook->rating ?? 0)),
                hoverRating: 0,
                review: @js(old('review', $userBook->review) ?? ''),

                originalRating: @js((int) ($userBook->rating ?? 0)),
                originalReview: @js($userBook->review ?? ''),

                labels: {
                    0: 'Select a rating',
                    1: 'Not for me',
                    2: 'It was okay',
                    3: 'I liked it',
                    4: 'I really liked it',
                    5: 'Absolutely loved it'
                },

                get activeRating() {
                    return this.hoverRating || this.rating;
                },

                get characterCount() {
                    return Array.from(this.review).length;
                },

                get hasChanges() {
                    return this.rating !== this.originalRating
                        || this.review !== this.originalReview;
                },

                get canSubmit() {
                    return (
                        (this.rating >= 1 && this.rating <= 5)
                        || this.review.trim().length > 0
                    ) && this.characterCount <= 5000;
                },

                resetEntry() {
                    this.rating = this.originalRating;
                    this.review = this.originalReview;
                    this.hoverRating = 0;
                }
            }"
            class="space-y-6">

            @csrf
            @method('PATCH')

            {{-- Rating Section --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6 text-amber-600"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linejoin="round">

                            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9Z"/>

                        </svg>

                    </div>

                    <div>

                        <h2 class="font-heading text-2xl font-semibold text-espresso">

                            Your Rating

                        </h2>

                        <p class="mt-2 text-sm text-muted">

                            How much did you enjoy this book?

                        </p>

                    </div>

                </div>

                {{-- Rating Input --}}
                <input
                    type="hidden"
                    name="rating"
                    x-bind:value="rating > 0 ? rating : ''"
                />

                {{-- Interactive Stars --}}
                <div class="mt-8 rounded-xl bg-cream p-6 text-center sm:p-8">

                    <p class="text-xs font-semibold uppercase tracking-widest text-mocha">

                        Rate your reading experience

                    </p>

                    <div
                        class="mt-6 flex flex-wrap items-center justify-center gap-2 sm:gap-4"
                        x-on:mouseleave="hoverRating = 0">

                        @for ($star = 1; $star <= 5; $star++)

                            <button
                                type="button"
                                x-on:mouseenter="hoverRating = {{ $star }}"
                                x-on:focus="hoverRating = {{ $star }}"
                                x-on:blur="hoverRating = 0"
                                x-on:click="rating = {{ $star }}"
                                x-bind:aria-pressed="rating === {{ $star }}"
                                aria-label="Rate {{ $star }} out of 5 stars"
                                class="rounded-lg p-1 transition hover:scale-110 focus:outline-none focus:ring-2 focus:ring-mocha">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-10 w-10 transition sm:h-12 sm:w-12"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.2"
                                    stroke-linejoin="round"
                                    x-bind:class="activeRating >= {{ $star }}
                                        ? 'fill-amber-400 stroke-amber-500'
                                        : 'fill-beige stroke-mocha/40'">

                                    <path d="m12 2 3.1 6.3 7 .9-5 4.9 1.2 6.9-6.3-3.3-6.3 3.3 1.2-6.9-5-4.9 7-.9Z"/>

                                </svg>

                            </button>

                        @endfor

                    </div>

                    {{-- Selected Rating --}}
                    <p class="mt-5 font-heading text-3xl font-semibold text-mocha"
                        x-text="activeRating > 0 ? activeRating + ' / 5' : '—'">

                    </p>

                    <p class="mt-2 text-sm font-medium text-espresso"
                        x-text="labels[activeRating] || labels[0]">

                    </p>

                    {{-- Clear Rating --}}
                    <button
                        type="button"
                        x-show="rating > 0"
                        x-cloak
                        x-on:click="rating = 0; hoverRating = 0"
                        class="mt-5 text-xs font-semibold text-muted hover:text-rose hover:underline">

                        Clear Rating

                    </button>

                </div>

                <x-input-error
                    :messages="$errors->get('rating')"
                    class="mt-3"
                />

                {{-- Rating Guide --}}
                <div class="mt-6 grid gap-2 sm:grid-cols-2">

                    @foreach ([
                        1 => 'Not for me',
                        2 => 'It was okay',
                        3 => 'I liked it',
                        4 => 'I really liked it',
                        5 => 'Absolutely loved it',
                    ] as $value => $label)

                        <div class="flex items-center gap-3 rounded-lg px-3 py-2">

                            <span class="w-16 shrink-0 text-xs text-amber-500">

                                {{ str_repeat('★', $value) }}

                            </span>

                            <span class="text-xs text-muted">

                                {{ $label }}

                            </span>

                        </div>

                    @endforeach

                </div>

            </section>

            {{-- Review Section --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sage/20">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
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

                    <div>

                        <h2 class="font-heading text-2xl font-semibold text-espresso">

                            Your Review

                        </h2>

                        <p class="mt-2 text-sm text-muted">

                            Write freely about your reading experience.

                        </p>

                    </div>

                </div>

                <div class="mt-6">

                    <label for="review"
                        class="mb-3 block text-sm font-semibold text-espresso">

                        My Reflection

                    </label>

                    <textarea
                        id="review"
                        name="review"
                        rows="12"
                        maxlength="5000"
                        x-model="review"
                        placeholder="What did you love about this book? How did it make you feel? What will stay with you after the last page?"
                        class="block w-full resize-y rounded-xl border-border bg-cream px-5 py-4 text-sm leading-relaxed text-espresso placeholder:text-muted focus:border-mocha focus:ring-mocha">{{ old('review', $userBook->review) }}</textarea>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">

                        <p class="text-xs text-muted">

                            Your review is personal and visible only to you.

                        </p>

                        <p
                            class="text-xs font-medium"
                            x-bind:class="characterCount >= 5000
                                ? 'text-red-600'
                                : 'text-muted'">

                            <span x-text="characterCount.toLocaleString()"></span>
                            / 5,000 characters

                        </p>

                    </div>

                    <x-input-error
                        :messages="$errors->get('review')"
                        class="mt-3"
                    />

                </div>

                {{-- Writing Prompts --}}
                <div class="mt-8 rounded-xl border border-border bg-beige/30 p-5 sm:p-6">

                    <div class="flex items-center gap-2">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 text-mocha"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M9 18h6M10 22h4"/>
                            <path d="M8 14a6 6 0 1 1 8 0c-1 1-1 2-1 2H9s0-1-1-2Z"/>

                        </svg>

                        <h3 class="font-heading text-lg font-semibold text-espresso">

                            Need a Little Inspiration?

                        </h3>

                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-muted">

                        Here are a few questions to help you reflect on your reading experience.

                    </p>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">

                        @foreach ([
                            'What did I enjoy most about this book?',
                            'Which character stood out to me, and why?',
                            'How did this book make me feel?',
                            'What lessons or messages did I take away?',
                            'Was there anything I did not enjoy?',
                            'Would I recommend this book to someone else?',
                        ] as $prompt)

                            <div class="rounded-lg border border-border bg-white p-4">

                                <p class="text-xs leading-relaxed text-espresso">

                                    {{ $prompt }}

                                </p>

                            </div>

                        @endforeach

                    </div>

                </div>

            </section>

            {{-- Live Journal Preview --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-3">

                    <h2 class="font-heading text-2xl font-semibold text-espresso">

                        Entry Preview

                    </h2>

                    <span class="rounded-full bg-beige/60 px-3 py-1 text-xs font-semibold text-mocha">

                        Live Preview

                    </span>

                </div>

                <p class="mt-2 text-sm text-muted">

                    See how your entry will appear in your reading journal.

                </p>

                <div class="mt-6 rounded-xl border border-border bg-cream p-6">

                    <h3 class="break-words font-heading text-xl font-semibold text-espresso">

                        {{ $userBook->display_title }}

                    </h3>

                    <p class="mt-1 text-xs text-muted">

                        by {{ $userBook->display_author }}

                    </p>

                    {{-- Preview Rating --}}
                    <div class="mt-4 flex flex-wrap items-center gap-3">

                        <div
                            x-show="rating > 0"
                            x-cloak
                            class="flex gap-1">

                            @for ($star = 1; $star <= 5; $star++)

                                <span
                                    class="text-2xl"
                                    x-bind:class="rating >= {{ $star }}
                                        ? 'text-amber-500'
                                        : 'text-beige'">

                                    &#9733;

                                </span>

                            @endfor

                        </div>

                        <span
                            class="text-xs font-medium text-muted"
                            x-text="rating > 0 ? rating + '/5 — ' + labels[rating] : 'Not rated yet'">

                        </span>

                    </div>

                    {{-- Preview Review --}}
                    <div class="mt-5 border-t border-border pt-5">

                        <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-mocha">

                            My Reflection

                        </p>

                        <p
                            class="whitespace-pre-line break-words text-sm leading-relaxed"
                            x-bind:class="review.trim().length > 0
                                ? 'text-espresso'
                                : 'italic text-muted'"
                            x-text="review.trim().length > 0
                                ? review
                                : 'Your written reflection will appear here.'">

                        </p>

                    </div>

                </div>

            </section>

            {{-- Form Actions --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft">

                <div class="flex flex-wrap items-center justify-between gap-4">

                    <div>

                        <p class="text-sm font-semibold text-espresso">

                            Ready to save your reflection?

                        </p>

                        <p class="mt-2 text-xs text-muted">

                            Provide at least a rating or a written review.

                        </p>

                        <p
                            x-show="hasChanges"
                            x-cloak
                            class="mt-2 text-xs font-medium text-amber-600">

                            You have unsaved changes.

                        </p>

                    </div>

                    <button
                        type="button"
                        x-show="hasChanges"
                        x-cloak
                        x-on:click="resetEntry()"
                        class="text-xs font-semibold text-mocha hover:underline">

                        Reset Changes

                    </button>

                </div>

                <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-border pt-6">

                    <a href="{{ route('journal.index') }}"
                        class="rounded-xl border border-border px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-cream">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        disabled
                        x-bind:disabled="!canSubmit"
                        class="rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso disabled:cursor-not-allowed disabled:opacity-50">

                        {{ $hasEntry ? 'Update Journal Entry' : 'Save Journal Entry' }}

                    </button>

                </div>

            </section>

        </form>

        {{-- Delete Existing Journal Entry --}}
        @if ($hasEntry)

            <section class="rounded-card border border-red-200 bg-white p-6 sm:p-8">

                <h2 class="font-heading text-xl font-semibold text-red-700">

                    Delete Journal Entry

                </h2>

                <p class="mt-3 text-sm leading-relaxed text-muted">

                    Deleting this entry will remove your rating and written review.
                    Your book, reading progress, personal details, and reading lists
                    will remain unchanged.

                </p>

                <form
                    method="POST"
                    action="{{ route('journal.destroy', $userBook->id) }}"
                    onsubmit="return confirm('Are you sure you want to delete this journal entry? This action cannot be undone.');"
                    class="mt-5">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="rounded-xl border border-red-200 bg-red-50 px-6 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">

                        Delete Journal Entry

                    </button>

                </form>

            </section>

        @endif

        {{-- Closing Message --}}
        <p class="pb-6 text-center font-heading text-sm italic text-muted">

            Every page is a new beginning.

        </p>

    </div>

</x-app-layout>