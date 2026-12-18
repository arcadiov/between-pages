
<section>

    {{-- Section Heading --}}
    <header class="mb-6 flex items-start gap-4">

        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-mocha/10 text-mocha">

            <svg class="h-6 w-6"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7">

                <rect x="4" y="10" width="16" height="11" rx="2"/>

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M8 10V6a4 4 0 0 1 8 0v4M12 14v3"/>

            </svg>

        </div>

        <div>

            <h2 class="font-heading text-xl font-semibold text-espresso">
                Change Password
            </h2>

            <p class="mt-1 text-sm leading-relaxed text-muted">
                Keep your account safe with a strong and secure password.
            </p>

        </div>

    </header>

    {{-- Password Update Form --}}
    <form method="POST"
          action="{{ route('password.update') }}"
          x-data="{
              currentPassword: '',
              newPassword: '',
              confirmPassword: '',

              showCurrent: false,
              showNew: false,
              showConfirm: false,

              get passwordsMatch() {
                  return this.newPassword !== ''
                      && this.newPassword === this.confirmPassword;
              },

              get passwordStrength() {
                  let score = 0;

                  if (this.newPassword.length >= 8) score++;
                  if (this.newPassword.length >= 12) score++;
                  if (/[a-z]/.test(this.newPassword) && /[A-Z]/.test(this.newPassword)) score++;
                  if (/[0-9]/.test(this.newPassword)) score++;
                  if (/[^A-Za-z0-9]/.test(this.newPassword)) score++;

                  return score;
              },

              get strengthLabel() {
                  if (!this.newPassword) return 'Not entered';
                  if (this.passwordStrength <= 1) return 'Weak';
                  if (this.passwordStrength <= 3) return 'Moderate';

                  return 'Strong';
              }
          }">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 items-start gap-8 xl:grid-cols-3">

            {{-- Password Fields --}}
            <div class="space-y-6 xl:col-span-2">

                {{-- Current Password --}}
                <div>

                    <label for="update_password_current_password"
                           class="mb-2 block text-sm font-semibold text-espresso">

                        Current Password
                        <span class="text-rose">*</span>

                    </label>

                    <div class="relative">

                        <input id="update_password_current_password"
                               name="current_password"
                               x-bind:type="showCurrent ? 'text' : 'password'"
                               type="password"
                               x-model="currentPassword"
                               autocomplete="current-password"
                               required
                               placeholder="Enter your current password"
                               class="w-full rounded-xl border-border bg-cream py-3 pl-4 pr-16 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                        <button type="button"
                                x-on:click="showCurrent = !showCurrent"
                                x-bind:aria-label="showCurrent ? 'Hide current password' : 'Show current password'"
                                class="absolute inset-y-0 right-4 flex items-center text-xs font-semibold text-mocha hover:text-espresso">

                            <span x-text="showCurrent ? 'Hide' : 'Show'"></span>

                        </button>

                    </div>

                    <p class="mt-2 text-xs text-muted">
                        Enter your current password to confirm your identity.
                    </p>

                    <x-input-error
                        :messages="$errors->updatePassword->get('current_password')"
                        class="mt-2"/>

                </div>

                {{-- New Password --}}
                <div>

                    <label for="update_password_password"
                           class="mb-2 block text-sm font-semibold text-espresso">

                        New Password
                        <span class="text-rose">*</span>

                    </label>

                    <div class="relative">

                        <input id="update_password_password"
                               name="password"
                               x-bind:type="showNew ? 'text' : 'password'"
                               type="password"
                               x-model="newPassword"
                               autocomplete="new-password"
                               minlength="8"
                               required
                               placeholder="Enter your new password"
                               class="w-full rounded-xl border-border bg-cream py-3 pl-4 pr-16 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                        <button type="button"
                                x-on:click="showNew = !showNew"
                                x-bind:aria-label="showNew ? 'Hide new password' : 'Show new password'"
                                class="absolute inset-y-0 right-4 flex items-center text-xs font-semibold text-mocha hover:text-espresso">

                            <span x-text="showNew ? 'Hide' : 'Show'"></span>

                        </button>

                    </div>

                    {{-- Password Strength Indicator --}}
                    <div x-show="newPassword.length > 0"
                         x-cloak
                         class="mt-4">

                        <div class="mb-2 flex items-center justify-between">

                            <span class="text-xs font-medium text-muted">
                                Estimated password strength
                            </span>

                            <span x-text="strengthLabel"
                                  x-bind:class="{
                                      'text-rose': passwordStrength <= 1,
                                      'text-mocha': passwordStrength > 1 && passwordStrength <= 3,
                                      'text-sage': passwordStrength >= 4
                                  }"
                                  class="text-xs font-semibold">

                            </span>

                        </div>

                        <div class="flex gap-1.5">

                            <template x-for="segment in 5" x-bind:key="segment">

                                <div class="h-2 flex-1 rounded-full transition-colors duration-300"
                                     x-bind:class="segment <= passwordStrength
                                         ? (passwordStrength <= 1
                                             ? 'bg-rose'
                                             : passwordStrength <= 3
                                                 ? 'bg-mocha'
                                                 : 'bg-sage')
                                         : 'bg-beige'">

                                </div>

                            </template>

                        </div>

                    </div>

                    <p class="mt-2 text-xs text-muted">
                        Your password must contain at least 8 characters.
                    </p>

                    <x-input-error
                        :messages="$errors->updatePassword->get('password')"
                        class="mt-2"/>

                </div>

                {{-- Confirm New Password --}}
                <div>

                    <label for="update_password_password_confirmation"
                           class="mb-2 block text-sm font-semibold text-espresso">

                        Confirm New Password
                        <span class="text-rose">*</span>

                    </label>

                    <div class="relative">

                        <input id="update_password_password_confirmation"
                               name="password_confirmation"
                               x-bind:type="showConfirm ? 'text' : 'password'"
                               type="password"
                               x-model="confirmPassword"
                               autocomplete="new-password"
                               required
                               placeholder="Re-enter your new password"
                               class="w-full rounded-xl border-border bg-cream py-3 pl-4 pr-16 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                        <button type="button"
                                x-on:click="showConfirm = !showConfirm"
                                x-bind:aria-label="showConfirm ? 'Hide password confirmation' : 'Show password confirmation'"
                                class="absolute inset-y-0 right-4 flex items-center text-xs font-semibold text-mocha hover:text-espresso">

                            <span x-text="showConfirm ? 'Hide' : 'Show'"></span>

                        </button>

                    </div>

                    {{-- Password Match --}}
                    <div x-show="confirmPassword.length > 0"
                         x-cloak
                         class="mt-3">

                        <div x-show="passwordsMatch"
                             class="flex items-center gap-2 text-xs font-medium text-sage">

                            <svg class="h-4 w-4"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <circle cx="12" cy="12" r="9"/>

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="m8 12 3 3 5-6"/>

                            </svg>

                            Passwords match.

                        </div>

                        <div x-show="!passwordsMatch"
                             class="flex items-center gap-2 text-xs font-medium text-rose">

                            <svg class="h-4 w-4"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <circle cx="12" cy="12" r="9"/>

                                <path stroke-linecap="round"
                                      d="M12 8v4m0 4h.01"/>

                            </svg>

                            Passwords do not match.

                        </div>

                    </div>

                    <x-input-error
                        :messages="$errors->updatePassword->get('password_confirmation')"
                        class="mt-2"/>

                </div>

            </div>

            {{-- Password Security Tips --}}
            <div class="space-y-5">

                <div class="rounded-card border border-border bg-cream p-6">

                    <div class="mb-4 flex items-center gap-3">

                        <svg class="h-6 w-6 shrink-0 text-mocha"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 3 4 6v6c0 5 8 9 8 9s8-4 8-9V6l-8-3Z"/>

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="m9 12 2 2 4-4"/>

                        </svg>

                        <h3 class="font-heading text-lg font-semibold text-espresso">
                            Password Tips
                        </h3>

                    </div>

                    <p class="mb-5 text-xs leading-relaxed text-muted">
                        Follow these recommendations to create a stronger password.
                    </p>

                    <div class="space-y-4">

                        {{-- Minimum Length --}}
                        <div class="flex items-center gap-3">

                            <span x-bind:class="newPassword.length >= 8
                                      ? 'bg-sage text-white'
                                      : 'bg-beige text-mocha'"
                                  class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full">

                                <svg class="h-3.5 w-3.5"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2.5">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m5 12 4 4L19 6"/>

                                </svg>

                            </span>

                            <span class="text-sm text-muted">
                                At least 8 characters
                            </span>

                        </div>

                        {{-- Recommended Length --}}
                        <div class="flex items-center gap-3">

                            <span x-bind:class="newPassword.length >= 12
                                      ? 'bg-sage text-white'
                                      : 'bg-beige text-mocha'"
                                  class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full">

                                <svg class="h-3.5 w-3.5"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2.5">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m5 12 4 4L19 6"/>

                                </svg>

                            </span>

                            <span class="text-sm text-muted">
                                Preferably 12 or more characters
                            </span>

                        </div>

                        {{-- Uppercase and Lowercase --}}
                        <div class="flex items-center gap-3">

                            <span x-bind:class="/[a-z]/.test(newPassword) && /[A-Z]/.test(newPassword)
                                      ? 'bg-sage text-white'
                                      : 'bg-beige text-mocha'"
                                  class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full">

                                <svg class="h-3.5 w-3.5"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2.5">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m5 12 4 4L19 6"/>

                                </svg>

                            </span>

                            <span class="text-sm text-muted">
                                Uppercase and lowercase letters
                            </span>

                        </div>

                        {{-- Numbers --}}
                        <div class="flex items-center gap-3">

                            <span x-bind:class="/[0-9]/.test(newPassword)
                                      ? 'bg-sage text-white'
                                      : 'bg-beige text-mocha'"
                                  class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full">

                                <svg class="h-3.5 w-3.5"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2.5">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m5 12 4 4L19 6"/>

                                </svg>

                            </span>

                            <span class="text-sm text-muted">
                                Include numbers
                            </span>

                        </div>

                        {{-- Special Characters --}}
                        <div class="flex items-center gap-3">

                            <span x-bind:class="/[^A-Za-z0-9]/.test(newPassword)
                                      ? 'bg-sage text-white'
                                      : 'bg-beige text-mocha'"
                                  class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full">

                                <svg class="h-3.5 w-3.5"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2.5">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m5 12 4 4L19 6"/>

                                </svg>

                            </span>

                            <span class="text-sm text-muted">
                                Include special characters
                            </span>

                        </div>

                    </div>

                </div>

                {{-- Security Reminder --}}
                <div class="rounded-card bg-beige p-5">

                    <h3 class="mb-3 font-heading text-lg font-semibold text-espresso">
                        Protect your reading space
                    </h3>

                    <p class="text-sm leading-relaxed text-muted">
                        Avoid using personal information, common words,
                        or passwords that you already use for other accounts.
                    </p>

                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Never share your password with anyone.
                    </p>

                </div>

            </div>

        </div>

        {{-- Form Actions --}}
        <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-border pt-6">

            @if (session('status') === 'password-updated')

                <div x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 5000)"
                     x-transition
                     role="status"
                     class="mr-auto flex items-center gap-2 text-sm font-medium text-sage">

                    <svg class="h-5 w-5"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <circle cx="12" cy="12" r="9"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m8 12 3 3 5-6"/>

                    </svg>

                    Password updated successfully.

                </div>

            @endif

            {{-- Clear Password Fields --}}
            <button type="button"
                    x-on:click="
                        currentPassword = '';
                        newPassword = '';
                        confirmPassword = '';
                        showCurrent = false;
                        showNew = false;
                        showConfirm = false;
                    "
                    class="rounded-xl border border-border px-5 py-3 text-sm font-semibold text-muted transition hover:bg-cream">

                Clear Fields

            </button>

            {{-- Update Password --}}
            <button type="submit"
                    x-bind:disabled="
                        !currentPassword
                        || newPassword.length < 8
                        || !passwordsMatch
                    "
                    class="inline-flex items-center gap-2 rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50">

                <svg class="h-5 w-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8">

                    <rect x="4" y="10" width="16" height="11" rx="2"/>

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M8 10V6a4 4 0 0 1 8 0v4M12 14v3"/>

                </svg>

                Update Password

            </button>

        </div>

    </form>

</section>
