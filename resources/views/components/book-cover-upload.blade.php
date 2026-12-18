@props([
    'currentCover' => null,
    'hasUploadedCover' => false,
    'fallbackCover' => null,
])

<div
    x-data="{
        preview: @js($currentCover),
        originalCover: @js($currentCover),
        fallbackCover: @js($fallbackCover),
        objectUrl: null,
        fileName: '',
        removeCover: false,
        error: '',

        selectImage(event) {
            const file = event.target.files[0];

            this.error = '';

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                this.clearSelection();
                this.error = 'Please select a JPG, PNG, or WebP image.';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                this.clearSelection();
                this.error = 'The image must not exceed 5 MB.';
                return;
            }

            if (this.objectUrl) {
                URL.revokeObjectURL(this.objectUrl);
            }

            this.objectUrl = URL.createObjectURL(file);
            this.preview = this.objectUrl;
            this.fileName = file.name;
            this.removeCover = false;
        },

        clearSelection() {
            if (this.objectUrl) {
                URL.revokeObjectURL(this.objectUrl);
                this.objectUrl = null;
            }

            this.preview = this.removeCover
                ? this.fallbackCover
                : this.originalCover;

            this.fileName = '';
            this.error = '';

            if (this.$refs.coverInput) {
                this.$refs.coverInput.value = '';
            }
        },

        removeExistingCover() {
            this.removeCover = true;
            this.clearSelection();
        },

        restoreCover() {
            this.removeCover = false;
            this.clearSelection();
        }
    }"
    class="space-y-4"
>
    {{-- Section Heading --}}
    <div>
        <h3 class="font-heading text-lg font-semibold text-espresso">
            Book Cover
        </h3>

        <p class="mt-1 text-sm text-muted">
            Personalize your book with a cover image.
        </p>
    </div>

    <div class="flex flex-col gap-5 sm:flex-row">

        {{-- Cover Preview --}}
        <div class="shrink-0">
            <div
                class="flex h-52 w-36 items-center justify-center
                       overflow-hidden rounded-xl border border-border
                       bg-beige shadow-soft"
            >
                <template x-if="preview">
                    <img
                        x-bind:src="preview"
                        alt="Book cover preview"
                        class="h-full w-full object-cover"
                        referrerpolicy="no-referrer"
                        x-on:error="preview = null"
                    >
                </template>

                <template x-if="!preview">
                    <div class="flex flex-col items-center gap-2 p-3">
                        <x-application-logo class="h-12 w-12"/>

                        <span class="text-center text-xs text-muted">
                            No cover selected
                        </span>
                    </div>
                </template>
            </div>

            <p class="mt-2 text-center text-xs text-muted">
                Cover Preview
            </p>
        </div>

        {{-- Upload Area --}}
        <div class="flex-1 space-y-3">

            <label
                class="flex min-h-40 cursor-pointer flex-col
                       items-center justify-center gap-2 rounded-xl
                       border-2 border-dashed border-mocha/40
                       bg-cream p-5 text-center transition
                       hover:border-mocha hover:bg-beige/40"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-9 w-9 text-mocha"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M12 16V4"/>
                    <path d="m7 9 5-5 5 5"/>
                    <path d="M20 16v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3"/>
                </svg>

                <span class="font-semibold text-espresso">
                    Upload Book Cover
                </span>

                <span class="text-xs text-muted">
                    JPG, JPEG, PNG or WebP
                </span>

                <span class="text-xs text-muted">
                    Maximum file size: 5 MB
                </span>

                <span
                    class="mt-2 rounded-lg bg-mocha px-4 py-2
                           text-sm font-medium text-white"
                >
                    Choose Image
                </span>

                <input
                    type="file"
                    name="cover_image"
                    accept=".jpg,.jpeg,.png,.webp"
                    x-ref="coverInput"
                    x-on:change="selectImage($event)"
                    class="sr-only"
                >
            </label>

            {{-- Selected File Information --}}
            <div
                x-show="fileName"
                x-cloak
                class="flex items-center justify-between gap-3
                       rounded-lg border border-sage/30
                       bg-sage/10 p-3"
            >
                <div class="min-w-0">
                    <p class="text-xs font-medium text-sage">
                        Selected Image
                    </p>

                    <p
                        x-text="fileName"
                        class="truncate text-sm text-espresso"
                    ></p>
                </div>

                <button
                    type="button"
                    x-on:click="clearSelection()"
                    class="shrink-0 text-sm font-medium
                           text-rose hover:underline"
                >
                    Cancel
                </button>
            </div>

            {{-- Client-side Validation --}}
            <p
                x-show="error"
                x-text="error"
                x-cloak
                class="text-sm text-red-600"
            ></p>

            {{-- Server-side Validation --}}
            @error('cover_image')
                <p class="text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror

            {{-- Remove Existing Uploaded Cover --}}
            @if ($hasUploadedCover)
                <div class="flex flex-wrap items-center gap-3">

                    <button
                        type="button"
                        x-show="!removeCover && !fileName"
                        x-on:click="removeExistingCover()"
                        class="rounded-lg border border-rose/30
                               px-4 py-2 text-sm font-medium
                               text-rose transition hover:bg-rose/10"
                    >
                        Remove Uploaded Cover
                    </button>

                    <button
                        type="button"
                        x-show="removeCover"
                        x-cloak
                        x-on:click="restoreCover()"
                        class="rounded-lg border border-border
                               px-4 py-2 text-sm font-medium
                               text-mocha hover:bg-beige"
                    >
                        Undo Removal
                    </button>

                </div>

                <p
                    x-show="removeCover"
                    x-cloak
                    class="rounded-lg bg-rose/10 p-3 text-xs text-rose"
                >
                    The uploaded cover will be removed when you save
                    your changes. The original or custom URL cover
                    will be restored if available.
                </p>
            @endif

            <input
                type="hidden"
                name="remove_cover"
                x-bind:value="removeCover ? 1 : 0"
            >

        </div>
    </div>

    {{-- Additional Information --}}
    <div class="rounded-lg border border-border bg-cream p-3">
        <p class="text-xs leading-relaxed text-muted">
            Uploading an image is optional. Uploaded covers take
            priority over custom image URLs and original Open Library
            covers.
        </p>
    </div>
</div>