
<section x-data="{
    showDeleteModal: @js($errors->userDeletion->isNotEmpty()),
    password: '',
    showPassword: false,
    confirmed: false,

    closeModal() {
        this.showDeleteModal = false;
        this.password = '';
        this.showPassword = false;
        this.confirmed = false;
    }
}">

    {{-- Section Heading --}}
    <header class="mb-6 flex items-start gap-4">

        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rose/10 text-rose">

            <svg class="h-6 w-6"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M3 6h18M8 6V4h8v2M5 6l1 15h12l1-15M10 10v7M14 10v7"/>

            </svg>

        </div>

        <div>

            <h2 class="font-heading text-xl font-semibold text-rose">
                Delete Account
            </h2>

            <p class="mt-1 text-sm leading-relaxed text-muted">
                Permanently delete your account and personal reading records.
            </p>

        </div>

    </header>

    {{-- Account Deletion Warning --}}
    <div class="rounded-card border border-rose/20 bg-rose/5 p-5 sm:p-6">

        <div class="flex items-start gap-3">

            <svg class="mt-0.5 h-6 w-6 shrink-0 text-rose"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M10.3 3.9 2.2 18a2 2 0 0 0 1.7 3h16.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>

                <path d="M12 9v4m0 4h.01"/>

            </svg>

            <div>

                <h3 class="font-semibold text-espresso">
                    This action cannot be undone.
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Once your account is deleted, your personal information
                    and reading records will be permanently removed.
                    Please make sure you no longer need your data before
                    continuing.
                </p>

            </div>

        </div>

    </div>

    {{-- Data That Will Be Deleted --}}
    <div class="mt-6">

        <h3 class="mb-4 text-sm font-semibold text-espresso">
            The following personal data will be deleted:
        </h3>

        @php
            $deletedData = [
                'Account and profile information',
                'Personal library and book details',
                'Reading progress and history',
                'Personal reading lists',
                'Book ratings and reviews',
                'Favorite books',
                'Annual reading goals',
                'Favorite quotes and notes',
                'Uploaded book cover images',
            ];
        @endphp

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

            @foreach ($deletedData as $item)

                <div class="flex items-center gap-3 rounded-xl border border-border bg-cream px-4 py-3">

                    <svg class="h-4 w-4 shrink-0 text-rose"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="12" r="9"/>

                        <path d="M9 9l6 6m0-6-6 6"/>

                    </svg>

                    <span class="text-sm text-muted">

                        {{ $item }}

                    </span>

                </div>

            @endforeach

        </div>

    </div>

    {{-- Delete Account Button --}}
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-border pt-6">

        <p class="max-w-md text-xs leading-relaxed text-muted">
            You will be asked to confirm your password before
            your account can be permanently deleted.
        </p>

        <button type="button"
                x-on:click="showDeleteModal = true"
                class="inline-flex items-center gap-2 rounded-xl bg-rose px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose/90">

            <svg class="h-5 w-5"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M3 6h18M8 6V4h8v2M5 6l1 15h12l1-15M10 10v7M14 10v7"/>

            </svg>

            Delete Account

        </button>

    </div>

    {{-- Account Deletion Confirmation Modal --}}
    <template x-teleport="body">

        <div x-show="showDeleteModal"
             x-cloak
             x-on:keydown.escape.window="closeModal()"
             x-effect="if (showDeleteModal) $nextTick(() => $refs.deletePassword.focus())"
             class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4"
             role="dialog"
             aria-modal="true"
             aria-labelledby="delete-account-title">

            {{-- Modal Overlay --}}
            <div x-show="showDeleteModal"
                 x-transition.opacity
                 x-on:click="closeModal()"
                 class="absolute inset-0 bg-espresso/60 backdrop-blur-sm">

            </div>

            {{-- Modal Content --}}
            <div x-show="showDeleteModal"
                 x-transition
                 class="relative my-auto max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-card bg-white p-6 shadow-2xl sm:p-8">

                {{-- Close Button --}}
                <button type="button"
                        x-on:click="closeModal()"
                        aria-label="Close confirmation dialog"
                        class="absolute right-4 top-4 rounded-lg p-2 text-muted transition hover:bg-cream hover:text-espresso">

                    <svg class="h-5 w-5"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round">

                        <path d="m6 6 12 12M18 6 6 18"/>

                    </svg>

                </button>

                {{-- Warning Icon --}}
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-rose/10 text-rose">

                    <svg class="h-8 w-8"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 6h18M8 6V4h8v2M5 6l1 15h12l1-15M10 10v7M14 10v7"/>

                    </svg>

                </div>

                {{-- Modal Heading --}}
                <h2 id="delete-account-title"
                    class="text-center font-heading text-2xl font-semibold text-espresso">

                    Are you sure?

                </h2>

                <p class="mt-3 text-center text-sm leading-relaxed text-muted">
                    Your reading journey with Between Pages will come
                    to an end. Your account and personal reading records
                    will be permanently deleted.
                </p>

                {{-- Confirmation Form --}}
                <form method="POST"
                      action="{{ route('profile.destroy') }}"
                      class="mt-6">

                    @csrf
                    @method('DELETE')

                    {{-- Current Password --}}
                    <div>

                        <label for="delete_account_password"
                               class="mb-2 block text-sm font-semibold text-espresso">

                            Confirm Your Password
                            <span class="text-rose">*</span>

                        </label>

                        <div class="relative">

                            <input id="delete_account_password"
                                   name="password"
                                   type="password"
                                   x-ref="deletePassword"
                                   x-model="password"
                                   x-bind:type="showPassword ? 'text' : 'password'"
                                   autocomplete="current-password"
                                   required
                                   placeholder="Enter your current password"
                                   class="w-full rounded-xl border-border bg-cream py-3 pl-4 pr-16 text-sm text-espresso focus:border-rose focus:ring-rose">

                            <button type="button"
                                    x-on:click="showPassword = !showPassword"
                                    x-bind:aria-label="showPassword ? 'Hide password' : 'Show password'"
                                    class="absolute inset-y-0 right-4 flex items-center text-xs font-semibold text-mocha hover:text-espresso">

                                <span x-text="showPassword ? 'Hide' : 'Show'"></span>

                            </button>

                        </div>

                        <x-input-error
                            :messages="$errors->userDeletion->get('password')"
                            class="mt-2"/>

                    </div>

                    {{-- Final Confirmation Checkbox --}}
                    <label class="mt-5 flex cursor-pointer items-start gap-3 rounded-xl border border-rose/20 bg-rose/5 p-4">

                        <input type="checkbox"
                               x-model="confirmed"
                               required
                               class="mt-0.5 rounded border-border text-rose focus:ring-rose">

                        <span class="text-sm leading-relaxed text-muted">
                            I understand that deleting my account is
                            permanent and that my personal reading records
                            cannot be recovered.
                        </span>

                    </label>

                    {{-- Final Reminder --}}
                    <div class="mt-5 rounded-xl bg-beige p-4 text-center">

                        <p class="font-heading text-sm italic text-espresso">
                            Every ending is the beginning of another story.
                        </p>

                    </div>

                    {{-- Modal Actions --}}
                    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                        <button type="button"
                                x-on:click="closeModal()"
                                class="rounded-xl border border-border px-5 py-3 text-sm font-semibold text-muted transition hover:bg-cream">

                            Cancel

                        </button>

                        <button type="submit"
                                x-bind:disabled="!password || !confirmed"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-rose px-5 py-3 text-sm font-semibold text-white transition hover:bg-rose/90 disabled:cursor-not-allowed disabled:opacity-50">

                            <svg class="h-4 w-4"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M3 6h18M8 6V4h8v2M5 6l1 15h12l1-15M10 10v7M14 10v7"/>

                            </svg>

                            Permanently Delete

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </template>

</section>
