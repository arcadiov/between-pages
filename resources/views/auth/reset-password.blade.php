<x-guest-layout>

    {{-- Heading --}}
    <div class="mb-8">
        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            A fresh beginning
        </p>

        <h1 class="font-heading text-3xl font-semibold text-espresso">
            Reset your password
        </h1>

        <p class="mt-3 text-sm leading-relaxed text-muted">
            Create a new password to regain access to your reading space.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        {{-- Password Reset Token --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Email Address --}}
        <div>
            <label for="email" class="block text-sm font-medium text-espresso">
                Email address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $request->email) }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Enter your email address"
                class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- New Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-espresso">
                New password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Enter your new password"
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
                Confirm new password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Confirm your new password"
                class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Reset Password Button --}}
        <button
            type="submit"
            class="w-full rounded-xl bg-mocha px-4 py-3 text-sm font-semibold text-white shadow-soft transition hover:bg-espresso focus:outline-none focus:ring-2 focus:ring-mocha focus:ring-offset-2">

            Reset Password

        </button>

    </form>

    {{-- Return to Login --}}
    <div class="mt-8 border-t border-border pt-6 text-center">

        <a href="{{ route('login') }}"
            class="text-sm font-semibold text-mocha hover:underline">

            Back to Sign In

        </a>

    </div>

</x-guest-layout>