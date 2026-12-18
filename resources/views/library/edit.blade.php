<x-app-layout>

    @php
        $totalPages = $userBook->display_total_pages;

        $statuses = [
            'want_to_read' => 'Want to Read',
            'reading' => 'Reading',
            'completed' => 'Completed',
            'on_hold' => 'On Hold',
            'dropped' => 'Dropped',
        ];

        $statusDescriptions = [
            'want_to_read' => 'A book you plan to read in the future.',
            'reading' => 'A book you are currently reading.',
            'completed' => 'A book you have finished reading.',
            'on_hold' => 'A book you have temporarily stopped reading.',
            'dropped' => 'A book you have decided not to finish.',
        ];
    @endphp

    <div class="mx-auto max-w-4xl space-y-8">

        {{-- Back Navigation --}}
        <a href="{{ route('library.show', $userBook->id) }}"
            class="inline-flex text-sm font-semibold text-mocha hover:underline">
            &larr; Back to Book Details
        </a>

        {{-- Page Heading --}}
        <section>

            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                Your reading journey
            </p>

            <h1 class="font-heading text-4xl font-semibold text-espresso">
                Edit Reading Progress
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-muted">
                Keep track of where you are, one page at a time.
            </p>

        </section>

        {{-- Personalized Book Information --}}
        <section class="flex items-center gap-5 rounded-card border border-border bg-white p-6 shadow-soft">

            <div class="flex h-36 w-24 shrink-0 items-center justify-center rounded-lg bg-beige p-2">

                @if ($userBook->display_cover_url)

                    <img
                        src="{{ $userBook->display_cover_url }}"
                        alt="Cover of {{ $userBook->display_title }}"
                        referrerpolicy="no-referrer"
                        class="max-h-full max-w-full rounded object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                    />

                    <div class="hidden">
                        <x-application-logo class="h-12 w-12 text-mocha" />
                    </div>

                @else

                    <x-application-logo class="h-12 w-12 text-mocha" />

                @endif

            </div>

            <div class="min-w-0">

                <h2 class="break-words font-heading text-xl font-semibold text-espresso">
                    {{ $userBook->display_title }}
                </h2>

                <p class="mt-2 text-sm text-muted">
                    by {{ $userBook->display_author }}
                </p>

                <div class="mt-3 flex flex-wrap gap-2">

                    @if ($totalPages)

                        <span class="rounded-full bg-beige/60 px-3 py-1 text-xs text-mocha">

                            {{ $totalPages }} pages

                            @if ($userBook->custom_total_pages === null)
                                (approx.)
                            @endif

                        </span>

                    @endif

                    @if ($userBook->book_format)

                        <span class="rounded-full bg-sage/10 px-3 py-1 text-xs text-espresso">
                            {{ $userBook->format_label }}
                        </span>

                    @endif

                </div>

                <a href="{{ route('library.details.edit', $userBook->id) }}"
                    class="mt-4 inline-flex text-xs font-semibold text-mocha hover:underline">
                    Edit Book Information
                </a>

            </div>

        </section>

        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 p-5">

                <p class="text-sm font-semibold text-red-700">
                    Please correct the following information:
                </p>

                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-600">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Reading Progress Form --}}
        <form
            method="POST"
            action="{{ route('library.update', $userBook->id) }}"
            class="space-y-6"
            x-data="{
                status: @js(old('status', $userBook->status)),
                currentPage: @js((int) old('current_page', $userBook->current_page)),
                totalPages: @js((int) ($totalPages ?? 0)),

                get progress() {
                    if (this.status === 'completed') return 100;
                    if (this.status === 'want_to_read') return 0;
                    if (this.totalPages <= 0) return null;

                    return Math.max(
                        0,
                        Math.min(
                            100,
                            Math.round(
                                (Number(this.currentPage) / this.totalPages) * 100
                            )
                        )
                    );
                },

                get remainingPages() {
                    return Math.max(
                        0,
                        this.totalPages - Number(this.currentPage)
                    );
                },

                updateStatus() {
                    if (this.status === 'want_to_read') {
                        this.currentPage = 0;
                    }

                    if (
                        this.status === 'completed' &&
                        this.totalPages > 0
                    ) {
                        this.currentPage = this.totalPages;
                    }
                }
            }">

            @csrf
            @method('PATCH')

            {{-- Reading Status --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Reading Status
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Where are you in your reading journey?
                    </p>

                </div>

                <div class="space-y-3">

                    @foreach ($statuses as $value => $label)

                        <label
                            class="flex cursor-pointer items-start gap-4 rounded-xl border p-4 transition"
                            :class="status === '{{ $value }}'
                                ? 'border-mocha bg-beige/40'
                                : 'border-border bg-white hover:bg-cream'">

                            <input
                                type="radio"
                                name="status"
                                value="{{ $value }}"
                                x-model="status"
                                @change="updateStatus()"
                                @checked(old('status', $userBook->status) === $value)
                                required
                                class="mt-1 border-border text-mocha focus:ring-mocha"
                            />

                            <div>

                                <p class="text-sm font-semibold text-espresso">
                                    {{ $label }}
                                </p>

                                <p class="mt-1 text-xs leading-relaxed text-muted">
                                    {{ $statusDescriptions[$value] }}
                                </p>

                            </div>

                        </label>

                    @endforeach

                </div>

                <x-input-error
                    :messages="$errors->get('status')"
                    class="mt-2"
                />

            </section>

            {{-- Current Page --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Current Page
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Enter the number of pages you have read.
                    </p>

                </div>

                <div>

                    <label for="current_page"
                        class="mb-2 block text-sm font-semibold text-espresso">
                        Pages Read
                    </label>

                    <div class="flex items-center gap-4">

                        <input
                            id="current_page"
                            type="number"
                            name="current_page"
                            x-model.number="currentPage"
                            value="{{ old('current_page', $userBook->current_page) }}"
                            min="0"
                            :max="totalPages > 0 ? totalPages : 4294967295"
                            :readonly="status === 'want_to_read' ||
                                (status === 'completed' && totalPages > 0)"
                            step="1"
                            required
                            class="w-full rounded-xl border-border bg-cream px-4 py-3 text-lg font-semibold text-espresso focus:border-mocha focus:ring-mocha sm:max-w-xs"
                        />

                        @if ($totalPages)

                            <span class="shrink-0 text-sm text-muted">
                                / {{ $totalPages }} pages
                            </span>

                        @endif

                    </div>

                    <x-input-error
                        :messages="$errors->get('current_page')"
                        class="mt-2"
                    />

                </div>

                {{-- Page Count Information --}}
                @if (!$totalPages)

                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">

                        <p class="text-sm font-semibold text-amber-800">
                            Total page count unavailable
                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-amber-700">
                            You can still record your current page.
                            Add the total page count to calculate your
                            reading progress percentage.
                        </p>

                        <a href="{{ route('library.details.edit', $userBook->id) }}"
                            class="mt-3 inline-flex text-xs font-semibold text-amber-800 hover:underline">
                            + Add Total Page Count
                        </a>

                    </div>

                @elseif ($userBook->custom_total_pages !== null)

                    <div class="rounded-xl border border-sage/30 bg-sage/10 p-4">

                        <p class="text-sm font-semibold text-espresso">
                            Using your customized page count
                        </p>

                        <p class="mt-2 text-xs text-muted">
                            Reading progress is calculated using your
                            personalized total of {{ $totalPages }} pages.
                        </p>

                    </div>

                @else

                    <div class="rounded-xl bg-beige/40 p-4">

                        <p class="text-xs leading-relaxed text-muted">
                            The current page count is based on Open Library
                            information and may differ from your edition.
                        </p>

                        <a href="{{ route('library.details.edit', $userBook->id) }}"
                            class="mt-2 inline-flex text-xs font-semibold text-mocha hover:underline">
                            Correct Total Page Count
                        </a>

                    </div>

                @endif

                {{-- Status Notices --}}
                <div
                    x-show="status === 'want_to_read'"
                    x-cloak
                    class="rounded-xl bg-beige/40 p-4 text-xs leading-relaxed text-muted">

                    Saving this status will reset your reading progress
                    and reading dates.

                </div>

                <div
                    x-show="status === 'completed'"
                    x-cloak
                    class="rounded-xl bg-sage/10 p-4 text-xs leading-relaxed text-espresso">

                    Marking this book as completed will record your
                    completion date and set your progress to 100%.

                </div>

            </section>

            {{-- Live Reading Progress Preview --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Progress Preview
                </h2>

                <p class="mt-2 text-sm text-muted">
                    See your updated reading progress before saving.
                </p>

                <div class="mt-6 rounded-xl bg-cream p-6">

                    <div class="flex flex-wrap items-end justify-between gap-3">

                        <div>

                            <p class="text-xs font-medium text-muted">
                                Reading Progress
                            </p>

                            <p
                                class="mt-2 font-heading text-4xl font-semibold text-mocha"
                                x-text="progress === null ? 'N/A' : progress + '%'">
                            </p>

                        </div>

                        <p class="text-sm text-muted">

                            <span x-text="currentPage"></span>

                            <template x-if="totalPages > 0">

                                <span>
                                    / <span x-text="totalPages"></span>
                                </span>

                            </template>

                            pages read

                        </p>

                    </div>

                    {{-- Progress Bar --}}
                    <div class="mt-5 h-3 overflow-hidden rounded-full bg-beige">

                        <div
                            class="h-full rounded-full bg-sage transition-all duration-300"
                            :style="'width: ' + (progress ?? 0) + '%'">
                        </div>

                    </div>

                    <p
                        x-show="totalPages > 0 && status !== 'completed'"
                        class="mt-3 text-xs text-muted">

                        <span x-text="remainingPages"></span>
                        pages remaining

                    </p>

                    <p
                        x-show="status === 'completed'"
                        x-cloak
                        class="mt-3 text-sm font-semibold text-sage">

                        Congratulations on finishing your book!

                    </p>

                    <p
                        x-show="totalPages > 0 && Number(currentPage) > totalPages"
                        x-cloak
                        class="mt-3 text-xs font-semibold text-red-600">

                        Pages read cannot exceed the total page count.

                    </p>

                </div>

            </section>

            {{-- Form Actions --}}
            <div class="flex flex-wrap justify-end gap-3 pb-6">

                <a href="{{ route('library.show', $userBook->id) }}"
                    class="rounded-xl border border-border bg-white px-6 py-3 text-sm font-semibold text-mocha hover:bg-beige">
                    Cancel
                </a>

                <button
                    type="submit"
                    :disabled="Number(currentPage) < 0 ||
                        (totalPages > 0 && Number(currentPage) > totalPages)"
                    class="rounded-xl bg-mocha px-8 py-3 text-sm font-semibold text-white transition hover:bg-espresso disabled:cursor-not-allowed disabled:opacity-50">

                    Save Reading Progress

                </button>

            </div>

        </form>

    </div>

</x-app-layout>