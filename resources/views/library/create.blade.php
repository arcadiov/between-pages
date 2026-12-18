<x-app-layout>

    @php
        $formats = [
            'paperback' => 'Paperback',
            'hardcover' => 'Hardcover',
            'ebook' => 'E-book',
            'kindle' => 'Kindle',
            'audiobook' => 'Audiobook',
            'other' => 'Other',
        ];

        $acquisitionTypes = [
            'purchased' => 'Purchased',
            'gift' => 'Gift',
            'borrowed' => 'Borrowed',
            'free' => 'Free',
            'other' => 'Other',
        ];
    @endphp

    <div class="mx-auto max-w-4xl space-y-8">

        {{-- Back Navigation --}}
        <a href="{{ route('library.index') }}"
            class="inline-flex text-sm font-semibold text-mocha hover:underline">
            &larr; Back to My Library
        </a>

        {{-- Page Heading --}}
        <section>

            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
                Grow your personal collection
            </p>

            <h1 class="font-heading text-4xl font-semibold text-espresso">
                Add Book Manually
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-muted">
                Can't find your book in Open Library?
                Add it yourself and make it part of your reading journey.
            </p>

        </section>

        {{-- Information Notice --}}
        <div class="rounded-xl border border-border bg-beige/40 p-5">

            <div class="flex items-start gap-4">

                <svg class="mt-0.5 h-6 w-6 shrink-0 text-mocha"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5"/>
                    <path d="M12 7h.01"/>

                </svg>

                <div>

                    <p class="text-sm font-semibold text-espresso">
                        Make it your own
                    </p>

                    <p class="mt-2 text-xs leading-relaxed text-muted">
                        Books added manually belong to your personal library.
                        You can edit their information, track reading progress,
                        and add ratings and reviews afterward.
                    </p>

                    <p class="mt-2 text-xs text-muted">
                        Only the book title and quantity are required.
                    </p>

                </div>

            </div>

        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 p-5">

                <p class="text-sm font-semibold text-red-700">
                    Please correct the following information:
                </p>

                <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-red-600">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Manual Book Form --}}
        <form
            method="POST"
            action="{{ route('library.manual.store') }}"
            enctype="multipart/form-data"
            class="space-y-6"
            x-data="{
                acquisition: @js(old('acquisition_type', ''))
            }">

            @csrf

            {{-- Book Information --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div class="border-b border-border pb-5">

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Book Information
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Enter the basic information about your book.
                    </p>

                </div>

                {{-- Book Title --}}
                <div>

                    <x-input-label for="title">
                        Book Title *
                    </x-input-label>

                    <x-text-input
                        id="title"
                        name="title"
                        type="text"
                        class="mt-2 block w-full"
                        :value="old('title')"
                        placeholder="Enter the book title"
                        maxlength="255"
                        required
                    />

                    <x-input-error
                        :messages="$errors->get('title')"
                        class="mt-2"
                    />

                </div>

                <div class="grid gap-6 sm:grid-cols-2">

                    {{-- Author --}}
                    <div>

                        <x-input-label for="author" value="Author" />

                        <x-text-input
                            id="author"
                            name="author"
                            type="text"
                            class="mt-2 block w-full"
                            :value="old('author')"
                            placeholder="Enter author's name"
                            maxlength="255"
                        />

                        <x-input-error
                            :messages="$errors->get('author')"
                            class="mt-2"
                        />

                    </div>

                    {{-- Genre --}}
                    <div>

                        <x-input-label for="genre" value="Genre" />

                        <x-text-input
                            id="genre"
                            name="genre"
                            type="text"
                            class="mt-2 block w-full"
                            :value="old('genre')"
                            placeholder="e.g. Romance, Fantasy, Mystery"
                            maxlength="255"
                        />

                        <x-input-error
                            :messages="$errors->get('genre')"
                            class="mt-2"
                        />

                    </div>

                    {{-- Publication Year --}}
                    <div>

                        <x-input-label
                            for="publication_year"
                            value="Publication Year"
                        />

                        <x-text-input
                            id="publication_year"
                            name="publication_year"
                            type="number"
                            class="mt-2 block w-full"
                            :value="old('publication_year')"
                            placeholder="e.g. 2026"
                            min="1"
                            max="65535"
                            step="1"
                        />

                        <x-input-error
                            :messages="$errors->get('publication_year')"
                            class="mt-2"
                        />

                    </div>

                    {{-- Total Pages --}}
                    <div>

                        <x-input-label
                            for="total_pages"
                            value="Total Pages"
                        />

                        <x-text-input
                            id="total_pages"
                            name="total_pages"
                            type="number"
                            class="mt-2 block w-full"
                            :value="old('total_pages')"
                            placeholder="e.g. 350"
                            min="1"
                            max="4294967295"
                            step="1"
                        />

                        <p class="mt-2 text-xs text-muted">
                            Used to calculate your reading progress.
                        </p>

                        <x-input-error
                            :messages="$errors->get('total_pages')"
                            class="mt-2"
                        />

                    </div>

                </div>

                {{-- Description --}}
                <div>

                    <x-input-label
                        for="description"
                        value="Book Description"
                    />

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        maxlength="10000"
                        placeholder="Write a short description or synopsis..."
                        class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/60 focus:border-mocha focus:ring-mocha">{{ old('description') }}</textarea>

                    <x-input-error
                        :messages="$errors->get('description')"
                        class="mt-2"
                    />

                </div>

                {{-- Book Cover Upload --}}
                <div class="space-y-6 rounded-xl border border-border bg-cream p-5 sm:p-6">

                    <x-book-cover-upload
                        :current-cover="old('cover_url')"
                    />

                    {{-- Alternative Cover URL --}}
                    <div class="border-t border-border pt-5">

                        <x-input-label
                            for="cover_url"
                            value="Or use an image URL (Optional)"
                        />

                        <x-text-input
                            id="cover_url"
                            name="cover_url"
                            type="url"
                            class="mt-2 block w-full"
                            :value="old('cover_url')"
                            placeholder="https://example.com/book-cover.jpg"
                            maxlength="2048"
                        />

                        <p class="mt-2 text-xs leading-relaxed text-muted">
                            Paste a direct image URL if you prefer not to upload
                            a cover. Uploaded images take priority over image URLs.
                            If neither is provided, the default book icon will be used.
                        </p>

                        <x-input-error
                            :messages="$errors->get('cover_url')"
                            class="mt-2"
                        />

                    </div>

                </div>

            </section>

            {{-- Edition Information --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div class="border-b border-border pb-5">

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Edition Information
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Add information about the specific edition you own.
                    </p>

                </div>

                <div class="grid gap-6 sm:grid-cols-2">

                    {{-- Edition --}}
                    <div>

                        <x-input-label for="edition" value="Edition" />

                        <x-text-input
                            id="edition"
                            name="edition"
                            type="text"
                            class="mt-2 block w-full"
                            :value="old('edition')"
                            placeholder="e.g. First Edition"
                            maxlength="255"
                        />

                        <x-input-error
                            :messages="$errors->get('edition')"
                            class="mt-2"
                        />

                    </div>

                    {{-- Publisher --}}
                    <div>

                        <x-input-label for="publisher" value="Publisher" />

                        <x-text-input
                            id="publisher"
                            name="publisher"
                            type="text"
                            class="mt-2 block w-full"
                            :value="old('publisher')"
                            placeholder="Enter publisher's name"
                            maxlength="255"
                        />

                        <x-input-error
                            :messages="$errors->get('publisher')"
                            class="mt-2"
                        />

                    </div>

                </div>

                {{-- ISBN --}}
                <div>

                    <x-input-label for="isbn" value="ISBN" />

                    <x-text-input
                        id="isbn"
                        name="isbn"
                        type="text"
                        class="mt-2 block w-full"
                        :value="old('isbn')"
                        placeholder="e.g. 9780735211292"
                        maxlength="20"
                    />

                    <p class="mt-2 text-xs text-muted">
                        Enter the ISBN-10 or ISBN-13, if available.
                    </p>

                    <x-input-error
                        :messages="$errors->get('isbn')"
                        class="mt-2"
                    />

                </div>

            </section>

            {{-- Personal Collection Information --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div class="border-b border-border pb-5">

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        My Copy
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Tell us more about your personal copy of this book.
                    </p>

                </div>

                <div class="grid gap-6 sm:grid-cols-2">

                    {{-- Book Format --}}
                    <div>

                        <x-input-label
                            for="book_format"
                            value="Book Format"
                        />

                        <select
                            id="book_format"
                            name="book_format"
                            class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                            <option value="">
                                Select book format
                            </option>

                            @foreach ($formats as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    @selected(old('book_format') === $value)>

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                        <x-input-error
                            :messages="$errors->get('book_format')"
                            class="mt-2"
                        />

                    </div>

                    {{-- Quantity --}}
                    <div>

                        <x-input-label for="quantity">
                            Quantity *
                        </x-input-label>

                        <x-text-input
                            id="quantity"
                            name="quantity"
                            type="number"
                            class="mt-2 block w-full"
                            :value="old('quantity', 1)"
                            min="1"
                            max="10000"
                            step="1"
                            required
                        />

                        <p class="mt-2 text-xs text-muted">
                            Number of copies associated with this book.
                        </p>

                        <x-input-error
                            :messages="$errors->get('quantity')"
                            class="mt-2"
                        />

                    </div>

                </div>

                {{-- Acquisition Type --}}
                <div>

                    <x-input-label
                        for="acquisition_type"
                        value="Acquisition Type"
                    />

                    <select
                        id="acquisition_type"
                        name="acquisition_type"
                        x-model="acquisition"
                        class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                        <option value="">
                            How did you acquire this book?
                        </option>

                        @foreach ($acquisitionTypes as $value => $label)

                            <option
                                value="{{ $value }}"
                                @selected(old('acquisition_type') === $value)>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                    <x-input-error
                        :messages="$errors->get('acquisition_type')"
                        class="mt-2"
                    />

                </div>

                {{-- Conditional Purchase Information --}}
                <div
                    x-show="acquisition === 'purchased'"
                    x-cloak
                    class="space-y-6 rounded-xl border border-border bg-cream p-5 sm:p-6">

                    <div>

                        <h3 class="font-heading text-xl font-semibold text-espresso">
                            Purchase Information
                        </h3>

                        <p class="mt-2 text-xs leading-relaxed text-muted">
                            Keep track of when and where you purchased
                            your book and how much you spent.
                        </p>

                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">

                        {{-- Purchase Date --}}
                        <div>

                            <x-input-label
                                for="purchase_date"
                                value="Purchase Date"
                            />

                            <x-text-input
                                id="purchase_date"
                                name="purchase_date"
                                type="date"
                                class="mt-2 block w-full"
                                :value="old('purchase_date')"
                                max="{{ now()->toDateString() }}"
                                x-bind:disabled="acquisition !== 'purchased'"
                            />

                            <x-input-error
                                :messages="$errors->get('purchase_date')"
                                class="mt-2"
                            />

                        </div>

                        {{-- Purchase Price --}}
                        <div>

                            <x-input-label
                                for="purchase_price"
                                value="Total Purchase Price (PHP)"
                            />

                            <div class="relative mt-2">

                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-mocha">
                                    ₱
                                </span>

                                <x-text-input
                                    id="purchase_price"
                                    name="purchase_price"
                                    type="number"
                                    class="block w-full pl-9"
                                    :value="old('purchase_price')"
                                    placeholder="0.00"
                                    min="0"
                                    max="9999999999.99"
                                    step="0.01"
                                    x-bind:disabled="acquisition !== 'purchased'"
                                />

                            </div>

                            <p class="mt-2 text-xs text-muted">
                                Enter the total amount paid for all copies.
                            </p>

                            <x-input-error
                                :messages="$errors->get('purchase_price')"
                                class="mt-2"
                            />

                        </div>

                    </div>

                    {{-- Purchased From --}}
                    <div>

                        <x-input-label
                            for="purchased_from"
                            value="Purchased From"
                        />

                        <x-text-input
                            id="purchased_from"
                            name="purchased_from"
                            type="text"
                            class="mt-2 block w-full"
                            :value="old('purchased_from')"
                            placeholder="e.g. Fully Booked, National Book Store"
                            maxlength="255"
                            x-bind:disabled="acquisition !== 'purchased'"
                        />

                        <x-input-error
                            :messages="$errors->get('purchased_from')"
                            class="mt-2"
                        />

                    </div>

                </div>

            </section>

            {{-- Personal Notes --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div class="border-b border-border pb-5">

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Personal Notes
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Save anything you want to remember about this book.
                    </p>

                </div>

                <div>

                    <x-input-label
                        for="personal_notes"
                        value="Your Notes"
                    />

                    <textarea
                        id="personal_notes"
                        name="personal_notes"
                        rows="5"
                        maxlength="10000"
                        placeholder="Why you bought this book, who recommended it, or anything worth remembering..."
                        class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/60 focus:border-mocha focus:ring-mocha">{{ old('personal_notes') }}</textarea>

                    <x-input-error
                        :messages="$errors->get('personal_notes')"
                        class="mt-2"
                    />

                </div>

            </section>

            {{-- Default Reading Status Notice --}}
            <div class="rounded-xl border border-sage/30 bg-sage/10 p-5">

                <p class="text-sm font-semibold text-espresso">
                    Ready for a new chapter?
                </p>

                <p class="mt-2 text-xs leading-relaxed text-muted">
                    Your new book will be added with the status
                    "Want to Read." You can update its reading progress
                    after adding it to your library.
                </p>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-wrap justify-end gap-3 pb-6">

                <a href="{{ route('library.index') }}"
                    class="rounded-xl border border-border bg-white px-6 py-3 text-sm font-semibold text-mocha transition hover:bg-beige">

                    Cancel

                </a>

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-mocha px-8 py-3 text-sm font-semibold text-white transition hover:bg-espresso">

                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round">

                        <path d="M12 5v14M5 12h14"/>

                    </svg>

                    Add to My Library

                </button>

            </div>

        </form>

        {{-- Closing Message --}}
        <p class="pb-6 text-center font-heading text-sm italic text-muted">
            Every page is a new beginning.
        </p>

    </div>

</x-app-layout>