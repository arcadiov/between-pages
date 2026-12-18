<x-app-layout>

    @php
        $book = $userBook->book;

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

        $inputClass = 'block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha';

        $labelClass = 'mb-2 block text-sm font-semibold text-espresso';

        $bookFields = [
            [
                'name' => 'custom_title',
                'label' => 'Book Title',
                'placeholder' => $book->title,
            ],
            [
                'name' => 'custom_author',
                'label' => 'Author',
                'placeholder' => $book->author,
            ],
            [
                'name' => 'custom_genre',
                'label' => 'Genre',
                'placeholder' => $book->genre ?? 'e.g. Fantasy, Romance',
            ],
        ];

        $editionFields = [
            [
                'name' => 'edition',
                'label' => 'Edition',
                'placeholder' => 'e.g. First Edition',
                'max' => 255,
            ],
            [
                'name' => 'publisher',
                'label' => 'Publisher',
                'placeholder' => 'e.g. Penguin Books',
                'max' => 255,
            ],
            [
                'name' => 'isbn',
                'label' => 'ISBN',
                'placeholder' => 'ISBN-10 or ISBN-13',
                'max' => 20,
            ],
        ];

        $fallbackCover = old(
            'custom_cover_url',
            $userBook->custom_cover_url
        ) ?: $book->cover_url;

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
                Make it your own
            </p>

            <h1 class="font-heading text-4xl font-semibold text-espresso">
                Edit Book Details
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-muted">
                Personalize your book information, collection details,
                and purchase records.
            </p>

        </section>

        {{-- Selected Book --}}
        <section class="flex items-center gap-5 rounded-card border border-border bg-white p-6 shadow-soft">

            <div class="flex h-32 w-24 shrink-0 items-center justify-center rounded-lg bg-beige p-2">

                @if ($userBook->display_cover_url)

                    <img
                        src="{{ $userBook->display_cover_url }}"
                        alt="Cover of {{ $userBook->display_title }}"
                        class="max-h-full max-w-full rounded object-contain"
                        referrerpolicy="no-referrer"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                    />

                    <div class="hidden">
                        <x-application-logo class="h-12 w-12 text-mocha" />
                    </div>

                @else

                    <x-application-logo class="h-12 w-12 text-mocha" />

                @endif

            </div>

            <div>

                <h2 class="font-heading text-xl font-semibold text-espresso">
                    {{ $userBook->display_title }}
                </h2>

                <p class="mt-2 text-sm text-muted">
                    {{ $userBook->display_author }}
                </p>

                <p class="mt-3 text-xs font-semibold text-mocha">
                    {{ $userBook->status_label }}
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

        {{-- Edit Details Form --}}
        <form
            method="POST"
            action="{{ route('library.details.update', $userBook->id) }}"
            enctype="multipart/form-data"
            class="space-y-8"
            x-data="{
                acquisition: @js(old('acquisition_type', $userBook->acquisition_type ?? ''))
            }">

            @csrf
            @method('PATCH')

            {{-- Book Information --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Book Information
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Correct or customize the original book information.
                        Leave a custom field blank to use the original value.
                    </p>

                </div>

                {{-- Title, Author and Genre --}}
                @foreach ($bookFields as $field)

                    <div>

                        <label for="{{ $field['name'] }}"
                            class="{{ $labelClass }}">
                            {{ $field['label'] }}
                        </label>

                        <input
                            id="{{ $field['name'] }}"
                            type="text"
                            name="{{ $field['name'] }}"
                            value="{{ old($field['name'], $userBook->{$field['name']}) }}"
                            placeholder="{{ $field['placeholder'] }}"
                            maxlength="255"
                            class="{{ $inputClass }}"
                        />

                        <x-input-error
                            :messages="$errors->get($field['name'])"
                            class="mt-2"
                        />

                    </div>

                @endforeach

                <div class="grid gap-6 sm:grid-cols-2">

                    {{-- Publication Year --}}
                    <div>

                        <label for="custom_publication_year"
                            class="{{ $labelClass }}">
                            Publication Year
                        </label>

                        <input
                            id="custom_publication_year"
                            type="number"
                            name="custom_publication_year"
                            value="{{ old('custom_publication_year', $userBook->custom_publication_year) }}"
                            placeholder="{{ $book->publication_year ?? 'e.g. 2024' }}"
                            min="1"
                            max="65535"
                            step="1"
                            class="{{ $inputClass }}"
                        />

                        <x-input-error
                            :messages="$errors->get('custom_publication_year')"
                            class="mt-2"
                        />

                    </div>

                    {{-- Total Pages --}}
                    <div>

                        <label for="custom_total_pages"
                            class="{{ $labelClass }}">
                            Total Number of Pages
                        </label>

                        <input
                            id="custom_total_pages"
                            type="number"
                            name="custom_total_pages"
                            value="{{ old('custom_total_pages', $userBook->custom_total_pages) }}"
                            placeholder="{{ $book->total_pages ?? 'e.g. 320' }}"
                            min="1"
                            max="4294967295"
                            step="1"
                            class="{{ $inputClass }}"
                        />

                        <p class="mt-2 text-xs text-muted">
                            Enter the actual page count of your edition.
                        </p>

                        <x-input-error
                            :messages="$errors->get('custom_total_pages')"
                            class="mt-2"
                        />

                    </div>

                </div>

                {{-- Description --}}
                <div>

                    <label for="custom_description"
                        class="{{ $labelClass }}">
                        Description / Synopsis
                    </label>

                    <textarea
                        id="custom_description"
                        name="custom_description"
                        rows="6"
                        maxlength="10000"
                        placeholder="{{ $book->description ?? 'Write or add a short description of the book...' }}"
                        class="{{ $inputClass }}">{{ old('custom_description', $userBook->custom_description) }}</textarea>

                    <x-input-error
                        :messages="$errors->get('custom_description')"
                        class="mt-2"
                    />

                </div>

                {{-- Book Cover Upload --}}
                <div class="space-y-6 rounded-xl border border-border bg-cream p-5 sm:p-6">

                    <x-book-cover-upload
                        :current-cover="$userBook->uploaded_cover_url ?? $fallbackCover"
                        :has-uploaded-cover="$userBook->has_uploaded_cover"
                        :fallback-cover="$fallbackCover"
                    />

                    {{-- Alternative Cover URL --}}
                    <div class="border-t border-border pt-5">

                        <label for="custom_cover_url"
                            class="{{ $labelClass }}">
                            Or use an image URL (Optional)
                        </label>

                        <input
                            id="custom_cover_url"
                            type="url"
                            name="custom_cover_url"
                            value="{{ old('custom_cover_url', $userBook->custom_cover_url) }}"
                            placeholder="https://example.com/book-cover.jpg"
                            maxlength="2048"
                            class="{{ $inputClass }}"
                        />

                        <p class="mt-2 text-xs leading-relaxed text-muted">
                            Paste a direct image URL if you prefer not to upload
                            a cover. Uploaded images take priority over image URLs.
                            Leave this field blank to use the original cover
                            when no uploaded cover is available.
                        </p>

                        <x-input-error
                            :messages="$errors->get('custom_cover_url')"
                            class="mt-2"
                        />

                    </div>

                    {{-- Cover Information --}}
                    <div class="rounded-lg border border-border bg-white p-4">

                        <p class="text-xs font-semibold text-espresso">
                            Current Cover Source
                        </p>

                        <p class="mt-1 text-xs text-muted">

                            @if ($userBook->has_uploaded_cover)

                                Uploaded image from your device.

                            @elseif ($userBook->custom_cover_url)

                                Custom image URL.

                            @elseif ($book->cover_url)

                                Original Open Library cover.

                            @else

                                Default book icon.

                            @endif

                        </p>

                    </div>

                </div>

            </section>

            {{-- Edition Information --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Edition Information
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Record the specific edition of your book.
                    </p>

                </div>

                @foreach ($editionFields as $field)

                    <div>

                        <label for="{{ $field['name'] }}"
                            class="{{ $labelClass }}">
                            {{ $field['label'] }}
                        </label>

                        <input
                            id="{{ $field['name'] }}"
                            type="text"
                            name="{{ $field['name'] }}"
                            value="{{ old($field['name'], $userBook->{$field['name']}) }}"
                            placeholder="{{ $field['placeholder'] }}"
                            maxlength="{{ $field['max'] }}"
                            class="{{ $inputClass }}"
                        />

                        <x-input-error
                            :messages="$errors->get($field['name'])"
                            class="mt-2"
                        />

                    </div>

                @endforeach

            </section>

            {{-- Personal Collection Information --}}
            <section class="space-y-6 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        My Copy
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Tell us more about the book in your collection.
                    </p>

                </div>

                {{-- Book Format --}}
                <div>

                    <label for="book_format"
                        class="{{ $labelClass }}">
                        Book Format
                    </label>

                    <select
                        id="book_format"
                        name="book_format"
                        class="{{ $inputClass }}">

                        <option value="">Select book format</option>

                        @foreach ($formats as $value => $label)

                            <option
                                value="{{ $value }}"
                                @selected(old('book_format', $userBook->book_format) === $value)>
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

                    <label for="quantity"
                        class="{{ $labelClass }}">
                        Quantity / Number of Copies
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="quantity"
                        type="number"
                        name="quantity"
                        value="{{ old('quantity', $userBook->quantity ?? 1) }}"
                        min="1"
                        max="10000"
                        step="1"
                        required
                        class="{{ $inputClass }}"
                    />

                    <p class="mt-2 text-xs text-muted">
                        Number of copies represented by this library record.
                    </p>

                    <x-input-error
                        :messages="$errors->get('quantity')"
                        class="mt-2"
                    />

                </div>

                {{-- Acquisition Type --}}
                <div>

                    <label for="acquisition_type"
                        class="{{ $labelClass }}">
                        Acquisition Type
                    </label>

                    <select
                        id="acquisition_type"
                        name="acquisition_type"
                        x-model="acquisition"
                        class="{{ $inputClass }}">

                        <option value="">How did you get this book?</option>

                        @foreach ($acquisitionTypes as $value => $label)

                            <option
                                value="{{ $value }}"
                                @selected(old('acquisition_type', $userBook->acquisition_type) === $value)>
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                    <x-input-error
                        :messages="$errors->get('acquisition_type')"
                        class="mt-2"
                    />

                </div>

                {{-- Purchase Information --}}
                <div
                    x-show="acquisition === 'purchased'"
                    x-cloak
                    class="space-y-6 rounded-xl border border-border bg-cream p-5">

                    <div>

                        <h3 class="font-heading text-xl font-semibold text-espresso">
                            Purchase Information
                        </h3>

                        <p class="mt-2 text-xs text-muted">
                            Keep track of your book purchases and expenses.
                        </p>

                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">

                        {{-- Purchase Date --}}
                        <div>

                            <label for="purchase_date"
                                class="{{ $labelClass }}">
                                Date of Purchase
                            </label>

                            <input
                                id="purchase_date"
                                type="date"
                                name="purchase_date"
                                value="{{ old('purchase_date', $userBook->purchase_date?->format('Y-m-d')) }}"
                                max="{{ now()->toDateString() }}"
                                :disabled="acquisition !== 'purchased'"
                                class="block w-full rounded-xl border-border bg-white px-4 py-3 text-sm focus:border-mocha focus:ring-mocha"
                            />

                            <x-input-error
                                :messages="$errors->get('purchase_date')"
                                class="mt-2"
                            />

                        </div>

                        {{-- Purchase Price --}}
                        <div>

                            <label for="purchase_price"
                                class="{{ $labelClass }}">
                                Total Purchase Price (₱)
                            </label>

                            <input
                                id="purchase_price"
                                type="number"
                                name="purchase_price"
                                value="{{ old('purchase_price', $userBook->purchase_price) }}"
                                placeholder="0.00"
                                min="0"
                                max="9999999999.99"
                                step="0.01"
                                :disabled="acquisition !== 'purchased'"
                                class="block w-full rounded-xl border-border bg-white px-4 py-3 text-sm focus:border-mocha focus:ring-mocha"
                            />

                            <p class="mt-2 text-xs text-muted">
                                Total amount paid for all recorded copies.
                            </p>

                            <x-input-error
                                :messages="$errors->get('purchase_price')"
                                class="mt-2"
                            />

                        </div>

                    </div>

                    {{-- Purchased From --}}
                    <div>

                        <label for="purchased_from"
                            class="{{ $labelClass }}">
                            Purchased From
                        </label>

                        <input
                            id="purchased_from"
                            type="text"
                            name="purchased_from"
                            value="{{ old('purchased_from', $userBook->purchased_from) }}"
                            placeholder="e.g. Fully Booked, National Book Store"
                            maxlength="255"
                            :disabled="acquisition !== 'purchased'"
                            class="block w-full rounded-xl border-border bg-white px-4 py-3 text-sm focus:border-mocha focus:ring-mocha"
                        />

                        <x-input-error
                            :messages="$errors->get('purchased_from')"
                            class="mt-2"
                        />

                    </div>

                </div>

                {{-- Purchase Information Notice --}}
                <p
                    x-show="acquisition !== 'purchased'"
                    x-cloak
                    class="rounded-xl bg-beige/40 p-4 text-xs leading-relaxed text-muted">

                    Purchase information is only applicable to purchased books.
                    Saving another acquisition type will clear existing purchase details.

                </p>

            </section>

            {{-- Personal Notes --}}
            <section class="space-y-5 rounded-card border border-border bg-white p-6 shadow-soft sm:p-8">

                <div>

                    <h2 class="font-heading text-2xl font-semibold text-espresso">
                        Personal Notes
                    </h2>

                    <p class="mt-2 text-sm text-muted">
                        Save anything special about your copy of this book.
                    </p>

                </div>

                <div>

                    <label for="personal_notes"
                        class="{{ $labelClass }}">
                        Notes
                    </label>

                    <textarea
                        id="personal_notes"
                        name="personal_notes"
                        rows="5"
                        maxlength="10000"
                        placeholder="e.g. Signed copy, birthday gift, special edition..."
                        class="{{ $inputClass }}">{{ old('personal_notes', $userBook->personal_notes) }}</textarea>

                    <x-input-error
                        :messages="$errors->get('personal_notes')"
                        class="mt-2"
                    />

                </div>

            </section>

            {{-- Privacy Notice --}}
            <div class="rounded-xl border border-border bg-beige/30 p-5">

                <p class="text-sm font-semibold text-mocha">
                    Your collection, your information.
                </p>

                <p class="mt-2 text-xs leading-relaxed text-muted">
                    Changes made here apply only to your personal library.
                    The original Open Library information and other users'
                    collections will not be affected.
                </p>

                <p class="mt-2 text-xs leading-relaxed text-muted">
                    Uploaded book covers are accessible through their image URLs.
                    Avoid uploading images containing sensitive personal information.
                </p>

            </div>

            {{-- Form Actions --}}
            <div class="flex flex-wrap justify-end gap-3 pb-6">

                <a href="{{ route('library.show', $userBook->id) }}"
                    class="rounded-xl border border-border bg-white px-6 py-3 text-sm font-semibold text-mocha hover:bg-beige">
                    Cancel
                </a>

                <button type="submit"
                    class="rounded-xl bg-mocha px-8 py-3 text-sm font-semibold text-white transition hover:bg-espresso">
                    Save Book Details
                </button>

            </div>

        </form>

    </div>

</x-app-layout>