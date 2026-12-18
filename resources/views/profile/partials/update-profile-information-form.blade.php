
<section>

    @php
        $initialName = (string) old('name', $user->name);
        $initialBio = (string) old('bio', $user->bio ?? '');
        $initialGenre = (string) old('favorite_genre', $user->favorite_genre ?? '');

        $initialColor = old('avatar_color', $user->avatar_color);

        if (!array_key_exists($initialColor ?? '', $avatarColors)) {
            $initialColor = '#8B7355';
        }
    @endphp

    {{-- Section Heading --}}
    <header class="mb-6 flex items-start gap-4">

        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-mocha/10 text-mocha">

            <svg class="h-6 w-6"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7">

                <circle cx="12" cy="8" r="4"/>

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M4 21v-2a8 8 0 0 1 16 0v2"/>

            </svg>

        </div>

        <div>

            <h2 class="font-heading text-xl font-semibold text-espresso">
                Personal Information
            </h2>

            <p class="mt-1 text-sm leading-relaxed text-muted">
                Update your account information and personalize your reading space.
            </p>

        </div>

    </header>

    {{-- Email Verification Form --}}
    <form id="send-verification"
          method="POST"
          action="{{ route('verification.send') }}">

        @csrf

    </form>

    {{-- Profile Update Form --}}
    <form method="POST"
          action="{{ route('profile.update') }}"
          x-data="{
              displayName: @js($initialName),
              bio: @js($initialBio),
              favoriteGenre: @js($initialGenre),
              avatarColor: @js($initialColor),

              get initials() {
                  return this.displayName
                      .trim()
                      .split(/\s+/)
                      .filter(Boolean)
                      .slice(0, 2)
                      .map(word => Array.from(word)[0].toUpperCase())
                      .join('') || 'R';
              }
          }">

        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 items-start gap-8 xl:grid-cols-3">

            {{-- Personal Information Fields --}}
            <div class="space-y-6 xl:col-span-2">

                {{-- Display Name --}}
                <div>

                    <label for="name"
                           class="mb-2 block text-sm font-semibold text-espresso">

                        Display Name
                        <span class="text-rose">*</span>

                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           x-model="displayName"
                           value="{{ $initialName }}"
                           maxlength="255"
                           autocomplete="name"
                           required
                           placeholder="Enter your display name"
                           class="w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                    <p class="mt-2 text-xs text-muted">
                        This name will appear on your dashboard and profile.
                    </p>

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2"/>

                </div>

                {{-- Email Address --}}
                <div>

                    <label for="email"
                           class="mb-2 block text-sm font-semibold text-espresso">

                        Email Address
                        <span class="text-rose">*</span>

                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           maxlength="255"
                           autocomplete="email"
                           required
                           placeholder="Enter your email address"
                           class="w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso focus:border-mocha focus:ring-mocha">

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"/>

                    {{-- Email Verification --}}
                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())

                        <div class="mt-3 rounded-xl bg-beige p-4">

                            <p class="text-sm text-muted">

                                Your email address is unverified.

                                <button type="submit"
                                        form="send-verification"
                                        class="font-semibold text-mocha underline hover:text-espresso">

                                    Resend verification email.

                                </button>

                            </p>

                            @if (session('status') === 'verification-link-sent')

                                <p class="mt-2 text-sm font-medium text-sage">
                                    A new verification link has been sent to your email address.
                                </p>

                            @endif

                        </div>

                    @endif

                </div>

                {{-- Personal Bio --}}
                <div>

                    <div class="mb-2 flex items-center justify-between gap-3">

                        <label for="bio"
                               class="text-sm font-semibold text-espresso">

                            Personal Bio

                            <span class="font-normal text-muted">
                                (Optional)
                            </span>

                        </label>

                        <span class="text-xs text-muted">

                            <span x-text="bio.length"></span>/500

                        </span>

                    </div>

                    <textarea id="bio"
                              name="bio"
                              x-model="bio"
                              rows="5"
                              maxlength="500"
                              placeholder="Tell us a little about yourself and your love for reading..."
                              class="w-full resize-y rounded-xl border-border bg-cream px-4 py-3 text-sm leading-relaxed text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha">{{ $initialBio }}</textarea>

                    <p class="mt-2 text-xs text-muted">
                        Share a little about yourself, your reading habits,
                        or what makes books special to you.
                    </p>

                    <x-input-error
                        :messages="$errors->get('bio')"
                        class="mt-2"/>

                </div>

                {{-- Favorite Genre --}}
                <div>

                    <label for="favorite_genre"
                           class="mb-2 block text-sm font-semibold text-espresso">

                        Favorite Genre

                        <span class="font-normal text-muted">
                            (Optional)
                        </span>

                    </label>

                    <input type="text"
                           id="favorite_genre"
                           name="favorite_genre"
                           list="favorite-genres"
                           x-model="favoriteGenre"
                           value="{{ $initialGenre }}"
                           maxlength="100"
                           placeholder="Choose or enter your favorite genre"
                           class="w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha">

                    <datalist id="favorite-genres">

                        @foreach ($genres as $genre)

                            <option value="{{ $genre }}"></option>

                        @endforeach

                    </datalist>

                    <p class="mt-2 text-xs text-muted">
                        Select a suggested genre or enter your own preference.
                    </p>

                    <x-input-error
                        :messages="$errors->get('favorite_genre')"
                        class="mt-2"/>

                </div>

                {{-- Avatar Color --}}
                <fieldset>

                    <legend class="mb-2 text-sm font-semibold text-espresso">

                        Avatar Color
                        <span class="text-rose">*</span>

                    </legend>

                    <p class="mb-4 text-xs leading-relaxed text-muted">
                        Choose a color that reflects your personality.
                    </p>

                    <div class="grid grid-cols-4 gap-4 sm:grid-cols-8">

                        @foreach ($avatarColors as $color => $label)

                            <label class="flex cursor-pointer flex-col items-center gap-2">

                                <input type="radio"
                                       name="avatar_color"
                                       value="{{ $color }}"
                                       x-model="avatarColor"
                                       @checked($initialColor === $color)
                                       required
                                       class="peer sr-only">

                                <span class="flex h-11 w-11 items-center justify-center rounded-full text-white transition peer-focus-visible:ring-2 peer-focus-visible:ring-mocha peer-focus-visible:ring-offset-4"
                                      style="background-color: {{ $color }}"
                                      x-bind:class="avatarColor === @js($color)
                                          ? 'ring-2 ring-mocha ring-offset-4'
                                          : 'hover:scale-110'">

                                    <svg x-show="avatarColor === @js($color)"
                                         x-cloak
                                         class="h-5 w-5"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2.5">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="m5 12 4 4L19 6"/>

                                    </svg>

                                </span>

                                <span class="text-center text-[10px] font-medium text-muted">

                                    {{ $label }}

                                </span>

                            </label>

                        @endforeach

                    </div>

                    <x-input-error
                        :messages="$errors->get('avatar_color')"
                        class="mt-3"/>

                </fieldset>

            </div>

            {{-- Live Profile Preview --}}
            <div class="space-y-5">

                <div class="rounded-card border border-border bg-cream p-6">

                    <p class="mb-6 text-center text-xs font-semibold uppercase tracking-widest text-mocha">
                        Live Profile Preview
                    </p>

                    {{-- Avatar Preview --}}
                    <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border-4 border-white text-3xl font-bold text-white shadow-soft transition-colors duration-300"
                         x-bind:style="{ backgroundColor: avatarColor }">

                        <span x-text="initials"></span>

                    </div>

                    {{-- Display Name Preview --}}
                    <h3 x-text="displayName.trim() || 'Reader'"
                        class="mt-4 break-words text-center font-heading text-xl font-semibold text-espresso">

                    </h3>

                    <p class="mt-1 text-center text-xs text-muted">
                        Book Lover
                    </p>

                    {{-- Favorite Genre Preview --}}
                    <div x-show="favoriteGenre.trim()"
                         x-cloak
                         class="mt-4 text-center">

                        <span class="inline-flex max-w-full items-center gap-2 rounded-full bg-beige px-3 py-2 text-xs font-medium text-mocha">

                            <svg class="h-3.5 w-3.5 shrink-0"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>

                            </svg>

                            <span x-text="favoriteGenre + ' Lover'"
                                  class="break-all"></span>

                        </span>

                    </div>

                    {{-- Bio Preview --}}
                    <div class="mt-6 border-t border-border pt-5">

                        <p class="mb-2 text-center text-xs font-semibold uppercase tracking-wider text-mocha">
                            About Me
                        </p>

                        <p x-text="bio.trim() || 'Your personal bio will appear here.'"
                           class="whitespace-pre-line break-words text-center text-sm italic leading-relaxed text-muted">

                        </p>

                    </div>

                </div>

                {{-- Helpful Information --}}
                <div class="rounded-card bg-beige p-5">

                    <h3 class="mb-3 font-heading text-lg font-semibold text-espresso">
                        Make it yours
                    </h3>

                    <p class="text-sm leading-relaxed text-muted">
                        Your profile is your own little corner of Between Pages.
                        Personalize it to reflect who you are as a reader.
                    </p>

                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Your selected avatar color will appear on your profile
                        and in the application sidebar after saving.
                    </p>

                </div>

            </div>

        </div>

        {{-- Form Actions --}}
        <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-border pt-6">

            @if (session('status') === 'profile-updated')

                <p x-data="{ show: true }"
                   x-show="show"
                   x-init="setTimeout(() => show = false, 3000)"
                   x-transition
                   role="status"
                   class="mr-auto text-sm font-medium text-sage">

                    Changes saved successfully.

                </p>

            @endif

            {{-- Reset Changes --}}
            <button type="button"
                    x-on:click="
                        displayName = @js($user->name);
                        bio = @js((string) ($user->bio ?? ''));
                        favoriteGenre = @js((string) ($user->favorite_genre ?? ''));
                        avatarColor = @js(isset($avatarColors[$user->avatar_color]) ? $user->avatar_color : '#8B7355');
                        $el.form.elements.namedItem('email').value = @js($user->email);
                    "
                    class="rounded-xl border border-border px-5 py-3 text-sm font-semibold text-muted transition hover:bg-cream">

                Reset Changes

            </button>

            {{-- Save Changes --}}
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-mocha px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90">

                <svg class="h-5 w-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="m5 12 4 4L19 6"/>

                </svg>

                Save Changes

            </button>

        </div>

    </form>

</section>
