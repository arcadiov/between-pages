<x-app-layout>

    <div class="mx-auto max-w-3xl space-y-8">

        {{-- Back Navigation --}}
        <a href="{{ route('reading-lists.show', $readingList->id) }}"
            class="inline-flex text-sm font-semibold text-mocha hover:underline">

            &larr; Back to Reading List

        </a>

        {{-- Page Heading --}}
        <section>

            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                Make it your own
            </p>

            <h1 class="font-heading text-4xl font-semibold text-espresso">
                Edit Reading List
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-muted">
                Update your collection information as your reading
                interests and plans evolve.
            </p>

        </section>

        {{-- Current Collection --}}
        <section class="flex items-center gap-5 rounded-card border border-border bg-white p-6 shadow-soft">

            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-beige">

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

            <div class="min-w-0">

                <p class="text-xs font-semibold uppercase tracking-widest text-mocha">
                    Current Collection
                </p>

                <h2 class="mt-2 break-words font-heading text-xl font-semibold text-espresso">

                    {{ $readingList->name }}

                </h2>

                <p class="mt-2 text-xs text-muted">

                    Created {{ $readingList->created_at->format('M d, Y') }}

                </p>

                <p class="mt-1 text-xs text-muted">

                    Updated {{ $readingList->updated_at->diffForHumans() }}

                </p>

            </div>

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

        {{-- Edit Reading List Form --}}
        <form
            method="POST"
            action="{{ route('reading-lists.update', $readingList->id) }}"
            class="space-y-8"
            x-data="{
                name: @js(old('name', $readingList->name) ?? ''),
                description: @js(old('description', $readingList->description) ?? ''),
                originalName: @js($readingList->name),
                originalDescription: @js($readingList->description ?? ''),

                resetDetails() {
                    this.name = this.originalName;
                    this.description = this.originalDescription;
                }
            }">

            @csrf
            @method('PATCH')

            {{-- Collection Information --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Collection Information
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Personalize the name and description of your reading list.
                    </p>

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
                        value="{{ old('name', $readingList->name) }}"
                        x-model="name"
                        placeholder="Enter your reading list name"
                        maxlength="255"
                        required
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
                        placeholder="Describe your reading list..."
                        class="block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha"
                    >{{ old('description', $readingList->description) }}</textarea>

                    <div class="mt-2 flex justify-between gap-3">

                        <p class="text-xs text-muted">
                            Describe what makes this collection special.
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

                {{-- Suggested Collection Names --}}
                <div class="rounded-xl border border-border bg-beige/30 p-5">

                    <p class="text-sm font-semibold text-espresso">
                        Looking for a new name?
                    </p>

                    <p class="mt-1 text-xs text-muted">
                        Select a suggestion or enter your own collection name.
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

                {{-- Reset Changes --}}
                <div
                    x-show="name !== originalName || description !== originalDescription"
                    x-cloak
                    class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border bg-cream p-4">

                    <p class="text-xs text-muted">
                        You have unsaved changes.
                    </p>

                    <button
                        type="button"
                        x-on:click="resetDetails()"
                        class="text-sm font-semibold text-mocha hover:underline">

                        Reset Changes

                    </button>

                </div>

            </section>

            {{-- Live Collection Preview --}}
            <section class="space-y-4">

                <h2 class="font-heading text-2xl font-semibold text-espresso">
                    Collection Preview
                </h2>

                <p class="text-sm text-muted">
                    See how your updated reading list will appear.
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
                            Existing Collection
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
                    Your books will remain unchanged.
                </p>

                <p class="mt-2 text-xs leading-relaxed text-muted">
                    Updating your reading list only changes its name
                    and description. All books currently included in
                    this collection will remain in the reading list.
                    Your personal library and reading progress will
                    not be affected.
                </p>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-wrap justify-end gap-3 pb-6">

                <a href="{{ route('reading-lists.show', $readingList->id) }}"
                    class="rounded-xl border border-border bg-white px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-beige">

                    Cancel

                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-mocha px-8 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</x-app-layout>