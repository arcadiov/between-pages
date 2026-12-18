<x-app-layout>

    <div class="mx-auto max-w-5xl space-y-8">

        {{-- Back Navigation --}}
        <a href="{{ route('goals.index') }}"
            class="inline-flex text-sm font-semibold text-mocha hover:underline">

            &larr; Back to Reading Goals

        </a>

        {{-- Page Heading --}}
        <div>

            <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                Your personal reading challenge
            </p>

            <h1 class="mt-2 font-heading text-3xl font-semibold text-espresso sm:text-4xl">
                Edit Reading Goal
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-muted">
                Adjust your reading target to suit your personal journey.
                Every reader moves at their own pace.
            </p>

        </div>

        {{-- Success Message --}}
        @if (session('success'))

            <div class="rounded-xl border border-sage/30 bg-sage/10 p-4 text-sm text-espresso">

                {{ session('success') }}

            </div>

        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        {{-- Interactive Goal Editor --}}
        <div
            x-data="{
                target: @js((int) old('target_books', $goal->target_books)),
                originalTarget: @js((int) $goal->target_books),
                completed: @js((int) $completedBooks),

                get validTarget() {
                    return Number.isInteger(Number(this.target))
                        && Number(this.target) >= 1
                        && Number(this.target) <= 10000;
                },

                get progress() {
                    if (!this.validTarget) return 0;

                    return Math.min(
                        100,
                        Math.round(
                            (this.completed / Number(this.target)) * 100
                        )
                    );
                },

                get remaining() {
                    if (!this.validTarget) return 0;

                    return Math.max(
                        0,
                        Number(this.target) - this.completed
                    );
                },

                get achieved() {
                    return this.validTarget
                        && this.completed >= Number(this.target);
                },

                get hasChanges() {
                    return Number(this.target) !== this.originalTarget;
                },

                selectTarget(value) {
                    this.target = value;
                },

                resetTarget() {
                    this.target = this.originalTarget;
                }
            }"
            class="grid items-start gap-6 lg:grid-cols-5">

            {{-- Edit Reading Goal Form --}}
            <section class="rounded-card border border-border bg-white p-6 shadow-soft sm:p-8 lg:col-span-3">

                <div class="flex items-center gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-beige text-mocha">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-7 w-7"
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
                            Update Your Challenge
                        </h2>

                        <p class="mt-1 text-sm text-muted">
                            Make your reading goal work for you.
                        </p>

                    </div>

                </div>

                {{-- Existing Goal Summary --}}
                <div class="mt-6 grid grid-cols-3 gap-3">

                    <div class="rounded-xl bg-cream p-4 text-center">

                        <p class="text-xs text-muted">
                            Current Target
                        </p>

                        <p class="mt-2 font-heading text-2xl font-semibold text-mocha">

                            {{ $goal->target_books }}

                        </p>

                    </div>

                    <div class="rounded-xl bg-cream p-4 text-center">

                        <p class="text-xs text-muted">
                            Completed
                        </p>

                        <p class="mt-2 font-heading text-2xl font-semibold text-sage">

                            {{ $completedBooks }}

                        </p>

                    </div>

                    <div class="rounded-xl bg-cream p-4 text-center">

                        <p class="text-xs text-muted">
                            Progress
                        </p>

                        <p class="mt-2 font-heading text-2xl font-semibold text-espresso">

                            {{ $goalProgress }}%

                        </p>

                    </div>

                </div>

                <form
                    method="POST"
                    action="{{ route('goals.update', $goal->id) }}"
                    class="mt-8 space-y-7">

                    @csrf
                    @method('PATCH')

                    {{-- Reading Year --}}
                    <div>

                        <label for="year"
                            class="mb-2 block text-sm font-semibold text-espresso">

                            Reading Year

                        </label>

                        <input
                            type="number"
                            id="year"
                            value="{{ $goal->year }}"
                            readonly
                            class="block w-full cursor-not-allowed rounded-xl border-border bg-beige/40 px-4 py-3 text-sm text-muted focus:border-border focus:ring-0"
                        />

                        <p class="mt-2 text-xs text-muted">
                            The year of an existing reading goal cannot be changed.
                        </p>

                    </div>

                    {{-- Suggested Reading Targets --}}
                    <div>

                        <p class="text-sm font-semibold text-espresso">
                            Choose a Suggested Goal
                        </p>

                        <p class="mt-2 text-xs text-muted">
                            Select a suggested target or enter your own.
                        </p>

                        @php
                            $suggestedGoals = [
                                [
                                    'target' => 6,
                                    'label' => 'Casual Reader',
                                    'description' => 'One book every two months',
                                ],
                                [
                                    'target' => 12,
                                    'label' => 'Steady Reader',
                                    'description' => 'One book every month',
                                ],
                                [
                                    'target' => 24,
                                    'label' => 'Book Lover',
                                    'description' => 'Two books every month',
                                ],
                                [
                                    'target' => 52,
                                    'label' => 'Avid Reader',
                                    'description' => 'Approximately one book a week',
                                ],
                            ];
                        @endphp

                        <div class="mt-4 grid gap-3 sm:grid-cols-2">

                            @foreach ($suggestedGoals as $suggestion)

                                <button
                                    type="button"
                                    x-on:click="selectTarget({{ $suggestion['target'] }})"
                                    x-bind:aria-pressed="Number(target) === {{ $suggestion['target'] }}"
                                    x-bind:class="Number(target) === {{ $suggestion['target'] }}
                                        ? 'border-mocha bg-beige/50 ring-1 ring-mocha'
                                        : 'border-border bg-cream hover:border-mocha'"
                                    class="rounded-xl border p-5 text-left transition">

                                    <div class="flex items-center justify-between gap-3">

                                        <p class="font-heading text-3xl font-semibold text-mocha">

                                            {{ $suggestion['target'] }}

                                        </p>

                                        <span
                                            x-show="Number(target) === {{ $suggestion['target'] }}"
                                            x-cloak
                                            class="flex h-6 w-6 items-center justify-center rounded-full bg-mocha text-xs text-white">

                                            &#10003;

                                        </span>

                                    </div>

                                    <p class="mt-3 text-sm font-semibold text-espresso">

                                        {{ $suggestion['label'] }}

                                    </p>

                                    <p class="mt-2 text-xs leading-relaxed text-muted">

                                        {{ $suggestion['description'] }}

                                    </p>

                                </button>

                            @endforeach

                        </div>

                    </div>

                    {{-- Custom Reading Target --}}
                    <div>

                        <div class="mb-2 flex items-center justify-between gap-3">

                            <label for="target_books"
                                class="text-sm font-semibold text-espresso">

                                Target Number of Books
                                <span class="text-rose">*</span>

                            </label>

                            <button
                                type="button"
                                x-show="hasChanges"
                                x-cloak
                                x-on:click="resetTarget()"
                                class="text-xs font-semibold text-mocha hover:underline">

                                Restore Original

                            </button>

                        </div>

                        <div class="relative">

                            <input
                                type="number"
                                id="target_books"
                                name="target_books"
                                value="{{ old('target_books', $goal->target_books) }}"
                                x-model.number="target"
                                min="1"
                                max="10000"
                                step="1"
                                required
                                class="block w-full rounded-xl border-border bg-cream px-4 py-4 pr-20 text-lg font-semibold text-espresso focus:border-mocha focus:ring-mocha"
                            />

                            <span class="pointer-events-none absolute inset-y-0 right-5 flex items-center text-sm text-muted">

                                Books

                            </span>

                        </div>

                        <p class="mt-2 text-xs text-muted">
                            Enter any whole number between 1 and 10,000 books.
                        </p>

                        <p
                            x-show="!validTarget"
                            x-cloak
                            class="mt-2 text-xs text-red-600">

                            Please enter a valid target between 1 and 10,000.

                        </p>

                        @error('target_books')

                            <p class="mt-2 text-xs text-red-600">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                    {{-- Target Change Summary --}}
                    <div
                        x-show="hasChanges && validTarget"
                        x-cloak
                        class="rounded-xl border border-border bg-beige/30 p-5">

                        <p class="text-sm font-semibold text-espresso">
                            Changes to Your Reading Goal
                        </p>

                        <div class="mt-4 flex items-center justify-center gap-6">

                            <div class="text-center">

                                <p class="text-xs text-muted">
                                    Original Target
                                </p>

                                <p
                                    x-text="originalTarget"
                                    class="mt-2 font-heading text-3xl font-semibold text-muted">
                                </p>

                            </div>

                            <span class="text-xl text-mocha">
                                &rarr;
                            </span>

                            <div class="text-center">

                                <p class="text-xs text-muted">
                                    New Target
                                </p>

                                <p
                                    x-text="target"
                                    class="mt-2 font-heading text-3xl font-semibold text-mocha">
                                </p>

                            </div>

                        </div>

                        <p
                            x-text="Number(target) > originalTarget
                                ? 'Your reading target will increase by ' + (Number(target) - originalTarget) + ' book(s).'
                                : 'Your reading target will decrease by ' + (originalTarget - Number(target)) + ' book(s).'"
                            class="mt-4 text-center text-xs leading-relaxed text-muted">
                        </p>

                    </div>

                    {{-- Reading Records Information --}}
                    <div class="rounded-xl border border-sage/30 bg-sage/10 p-5">

                        <div class="flex items-start gap-3">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="mt-0.5 h-5 w-5 shrink-0 text-sage"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round">

                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 11v5M12 8h.01"/>

                            </svg>

                            <div>

                                <p class="text-sm font-semibold text-espresso">
                                    Your reading achievements are preserved
                                </p>

                                <p class="mt-2 text-xs leading-relaxed text-muted">

                                    You have completed {{ $completedBooks }}

                                    {{ $completedBooks === 1 ? 'book' : 'books' }}

                                    in {{ $goal->year }}.

                                    Changing your reading target will only
                                    recalculate your goal progress. Your books,
                                    completion dates, and reading records
                                    will remain unchanged.

                                </p>

                            </div>

                        </div>

                    </div>

                    {{-- Form Actions --}}
                    <div class="flex flex-wrap items-center gap-3 border-t border-border pt-6">

                        <button
                            type="submit"
                            x-bind:disabled="!validTarget || !hasChanges"
                            class="rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:bg-espresso disabled:cursor-not-allowed disabled:opacity-50">

                            Save Changes

                        </button>

                        <button
                            type="button"
                            x-on:click="resetTarget()"
                            x-bind:disabled="!hasChanges"
                            class="rounded-xl border border-border px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-cream disabled:cursor-not-allowed disabled:opacity-50">

                            Reset

                        </button>

                        <a href="{{ route('goals.index') }}"
                            class="rounded-xl border border-border px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-cream">

                            Cancel

                        </a>

                    </div>

                </form>

            </section>

            {{-- Live Goal Preview --}}
            <div class="space-y-6 lg:col-span-2">

                <section class="rounded-card border border-border bg-white p-6 shadow-soft">

                    <div class="flex items-center justify-between gap-3">

                        <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                            Live Preview
                        </p>

                        <span
                            x-show="hasChanges"
                            x-cloak
                            class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">

                            Unsaved Changes

                        </span>

                    </div>

                    <h2 class="mt-3 font-heading text-2xl font-semibold text-espresso">

                        {{ $goal->year }} Reading Challenge

                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Preview your updated reading progress.
                    </p>

                    {{-- Circular Progress --}}
                    <div class="relative mx-auto mt-8 h-48 w-48">

                        <svg
                            viewBox="0 0 120 120"
                            class="h-full w-full -rotate-90">

                            <circle
                                cx="60"
                                cy="60"
                                r="48"
                                fill="none"
                                stroke="#E8DFD1"
                                stroke-width="10"
                            />

                            <circle
                                cx="60"
                                cy="60"
                                r="48"
                                fill="none"
                                stroke="#829B87"
                                stroke-width="10"
                                stroke-linecap="round"
                                pathLength="100"
                                x-bind:stroke-dasharray="progress + ' 100'"
                                x-bind:opacity="progress > 0 ? 1 : 0"
                                class="transition-all duration-300"
                            />

                        </svg>

                        <div class="absolute inset-0 flex flex-col items-center justify-center">

                            <p
                                x-text="progress + '%'"
                                class="font-heading text-4xl font-semibold text-mocha">
                            </p>

                            <p class="mt-2 text-xs text-muted">
                                Completed
                            </p>

                        </div>

                    </div>

                    {{-- Completed Books --}}
                    <div class="mt-6 text-center">

                        <p class="font-heading text-2xl font-semibold text-espresso">

                            <span x-text="completed"></span>

                            of

                            <span x-text="validTarget ? target : '—'"></span>

                        </p>

                        <p class="mt-2 text-xs text-muted">
                            Books completed
                        </p>

                    </div>

                    {{-- Preview Statistics --}}
                    <div class="mt-6 grid grid-cols-3 gap-2">

                        <div class="rounded-xl bg-cream p-3 text-center">

                            <p
                                x-text="validTarget ? target : '—'"
                                class="font-heading text-xl font-semibold text-mocha">
                            </p>

                            <p class="mt-2 text-xs text-muted">
                                Target
                            </p>

                        </div>

                        <div class="rounded-xl bg-cream p-3 text-center">

                            <p
                                x-text="completed"
                                class="font-heading text-xl font-semibold text-sage">
                            </p>

                            <p class="mt-2 text-xs text-muted">
                                Completed
                            </p>

                        </div>

                        <div class="rounded-xl bg-cream p-3 text-center">

                            <p
                                x-text="validTarget ? remaining : '—'"
                                class="font-heading text-xl font-semibold text-espresso">
                            </p>

                            <p class="mt-2 text-xs text-muted">
                                Remaining
                            </p>

                        </div>

                    </div>

                    {{-- Linear Progress --}}
                    <div class="mt-6">

                        <div class="mb-2 flex items-center justify-between text-xs">

                            <span class="text-muted">
                                Overall Progress
                            </span>

                            <span
                                x-text="progress + '%'"
                                class="font-semibold text-mocha">
                            </span>

                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-beige">

                            <div
                                x-bind:style="'width: ' + progress + '%'"
                                class="h-full rounded-full bg-sage transition-all duration-300">
                            </div>

                        </div>

                    </div>

                    {{-- Achievement Message --}}
                    <div
                        x-bind:class="achieved ? 'bg-sage/10' : 'bg-beige/40'"
                        class="mt-6 rounded-xl p-5 text-center">

                        <p
                            x-text="!validTarget
                                ? 'Choose a valid reading target.'
                                : achieved
                                    ? 'Congratulations! You have reached this reading goal.'
                                    : remaining + (remaining === 1
                                        ? ' more book to reach your goal!'
                                        : ' more books to reach your goal!')"
                            class="text-sm font-semibold leading-relaxed text-espresso">
                        </p>

                    </div>

                </section>

                {{-- Reading Reminder --}}
                <section class="rounded-card border border-border bg-beige/40 p-6 text-center">

                    <x-application-logo class="mx-auto h-12 w-12 text-mocha" />

                    <h3 class="mt-4 font-heading text-xl font-semibold text-espresso">
                        Your journey, your pace
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-muted">

                        Changing your reading goal is perfectly fine.
                        What matters is enjoying the stories you discover
                        along the way.

                    </p>

                </section>

            </div>

        </div>

        {{-- Delete Reading Goal --}}
        <section class="rounded-card border border-red-200 bg-white p-6 sm:p-8">

            <div class="flex items-start gap-4">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M3 6h18"/>
                        <path d="M8 6V3h8v3"/>
                        <path d="m19 6-1 15H6L5 6"/>
                        <path d="M10 10v7M14 10v7"/>

                    </svg>

                </div>

                <div>

                    <h2 class="font-heading text-xl font-semibold text-red-700">
                        Delete Reading Goal
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-muted">

                        Permanently remove your {{ $goal->year }}
                        annual reading goal.

                    </p>

                    <p class="mt-2 text-xs leading-relaxed text-muted">

                        This action will not delete your books,
                        reading progress, reviews, favorites,
                        or completion records.

                    </p>

                </div>

            </div>

            <form
                method="POST"
                action="{{ route('goals.destroy', $goal->id) }}"
                onsubmit="return confirm('Are you sure you want to delete this reading goal? This action cannot be undone.');"
                class="mt-6">

                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="rounded-xl border border-red-200 bg-red-50 px-6 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100">

                    Delete Reading Goal

                </button>

            </form>

        </section>

        {{-- Closing Message --}}
        <p class="pb-6 text-center font-heading text-sm italic text-muted">

            Every page is a new beginning.

        </p>

    </div>

</x-app-layout>