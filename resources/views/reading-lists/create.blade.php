<x-app-layout>

    <div class="mx-auto max-w-3xl space-y-8">

        {{-- Back Navigation --}}
        <a href="{{ route('reading-lists.index') }}"
            class="inline-flex text-sm font-semibold text-mocha hover:underline">

            &larr; Back to Reading Lists

        </a>

        {{-- Page Heading --}}
        <section>

            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                Start a new collection
            </p>

            <h1 class="font-heading text-4xl font-semibold text-espresso">
                Create Reading List
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-muted">
                Give your collection a name and make room for
                your next reading adventure.
            </p>

        </section>

        {{-- Validation Summary --}}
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

        {{-- Create Reading List Form --}}
        <form
            method="POST"
            action="{{ route('reading-lists.store') }}"
            class="space-y-8"
            x-data="{
                name: @js(old('name', '')),
                description: @js(old('description', ''))
            }">

            @csrf

            {{-- Collection Information --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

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
                            Collection Information
                        </h2>

                        <p class="mt-1 text-sm text-muted">
                            Make your reading list uniquely yours.
                        </p>

                    </div>

                </div>

                {{-- Reading List Name --}}
                <div>

                    <label for="name"
                        class="mb-2 block text-sm font-semibold text-espresso">

                        Reading List Name
                        <span class="text-red-500">*</span>

                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        x-model="name"
                        placeholder="e.g. My Weekend Reads"
                        maxlength="255"
                        required
                        autofocus
                        class="block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha"
                    />

                    <div class="mt-2 flex justify-between gap-3">

                        <p class="text-xs text-muted">
                            Choose a name that represents your collection.
                        </p>

                        <span
                            x-text="name.length + '/255'"
                            class="shrink-0 text-xs text-muted">
                        </span>

                    </div>

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2"
                    />

                </div>

                {{-- Description --}}
                <div>

                    <label for="description"
                        class="mb-2 block text-sm font-semibold text-espresso">

                        Description

                        <span class="font-normal text-muted">
                            (Optional)
                        </span>

                    </label>

                    <textarea
                        id="description"
                        name="description"
                        x-model="description"
                        rows="5"
                        maxlength="2000"
                        placeholder="What is this collection all about?"
                        class="block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha"
                    >{{ old('description') }}</textarea>

                    <div class="mt-2 flex justify-between gap-3">

                        <p class="text-xs text-muted">
                            Add a short description of your reading list.
                        </p>

                        <span
                            x-text="description.length + '/2000'"
                            class="shrink-0 text-xs text-muted">
                        </span>

                    </div>

                    <x-input-error
                        :messages="$errors->get('description')"
                        class="mt-2"
                    />

                </div>

                {{-- Suggested Names --}}
                <div class="rounded-xl border border-border bg-beige/30 p-5">

                    <p class="text-sm font-semibold text-espresso">
                        Need some inspiration?
                    </p>

                    <p class="mt-1 text-xs text-muted">
                        Select a suggested name or create your own.
                    </p>

                    <div class="mt-4 flex flex-wrap gap-2">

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

                            <button
                                type="button"
                                x-on:click="name = @js($suggestion)"
                                class="rounded-full border border-border bg-white px-4 py-2 text-xs font-medium text-mocha transition hover:border-mocha hover:bg-beige">

                                {{ $suggestion }}

                            </button>

                        @endforeach

                    </div>

                </div>

            </section>

            {{-- Live Collection Preview --}}
            <section class="space-y-4">

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Collection Preview
                </h2>

                <p class="text-sm text-muted">
                    See how your new reading list will appear.
                </p>

                <article class="overflow-hidden rounded-card border border-border bg-white shadow-soft">

                    <div class="flex h-36 items-center justify-center border-b border-border bg-gradient-to-br from-beige to-cream">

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

                    </div>

                    <div class="space-y-4 p-6">

                        <span class="inline-flex rounded-full bg-beige/60 px-3 py-1 text-xs font-semibold text-mocha">
                            0 books
                        </span>

                        <h3
                            x-text="name.trim() || 'Your Reading List'"
                            class="break-words font-heading text-xl font-semibold text-espresso">
                        </h3>

                        <p
                            x-text="description.trim() || 'No description added yet.'"
                            class="whitespace-pre-wrap break-words text-sm leading-relaxed text-muted">
                        </p>

                    </div>

                </article>

            </section>

            {{-- Information Notice --}}
            <div class="rounded-xl border border-border bg-beige/30 p-5">

                <p class="text-sm font-semibold text-mocha">
                    Your books, your collections.
                </p>

                <p class="mt-2 text-xs leading-relaxed text-muted">
                    After creating your reading list, you can add books
                    from your personal library. A book can belong to
                    multiple reading lists without duplicating your
                    library records.
                </p>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-wrap justify-end gap-3 pb-6">

                <a href="{{ route('reading-lists.index') }}"
                    class="rounded-xl border border-border bg-white px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-beige">

                    Cancel

                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-mocha px-8 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                    Create Reading List

                </button>

            </div>

        </form>

    </div>

</x-app-layout>