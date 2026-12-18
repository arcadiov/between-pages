<x-guest-layout>

    {{-- Heading --}}
    <div class="mb-8">
        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            Begin your next chapter
        </p>

        <h1 class="font-heading text-3xl font-semibold text-espresso">
            Create your account
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-muted">
            Start building your personal reading space.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="block text-sm font-medium text-espresso">
                Full name
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Enter your name"
                class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha"
            />

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email Address --}}
        <div>
            <label for="email" class="block text-sm font-medium text-espresso">
                Email address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                placeholder="Enter your email address"
                class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-espresso">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Create a password"
                class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha"
            />

            <p class="mt-2 text-xs text-muted">
                Use at least 8 characters.
            </p>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-espresso">
                Confirm password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Confirm your password"
                class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Registration Button --}}
        <button
            type="submit"
            class="w-full rounded-xl bg-mocha px-4 py-3 text-sm font-semibold text-white shadow-soft transition hover:bg-espresso focus:outline-none focus:ring-2 focus:ring-mocha focus:ring-offset-2">

            Create Account

        </button>

    </form>

    {{-- Login Link --}}
    <div class="mt-8 border-t border-border pt-6 text-center">

        <p class="text-sm text-muted">
            Already have an account?

            <a href="{{ route('login') }}"
                class="font-semibold text-mocha hover:underline">
                Sign in
            </a>
        </p>

    </div>

</x-guest-layout>