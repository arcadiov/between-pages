<x-guest-layout>

    {{-- Heading --}}
    <div class="mb-8">
        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            Find your way back
        </p>

        <h1 class="font-heading text-3xl font-semibold text-espresso">
            Forgot password?
        </h1>

        <p class="mt-3 text-sm leading-relaxed text-muted">
            Enter the email address associated with your account,
            and we will send you a password reset link.
        </p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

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
                autofocus
                autocomplete="email"
                placeholder="Enter your email address"
                class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Submit Button --}}
        <button
            type="submit"
            class="w-full rounded-xl bg-mocha px-4 py-3 text-sm font-semibold text-white shadow-soft transition hover:bg-espresso focus:outline-none focus:ring-2 focus:ring-mocha focus:ring-offset-2">

            Send Password Reset Link

        </button>

    </form>

    {{-- Return to Login --}}
    <div class="mt-8 border-t border-border pt-6 text-center">

        <a href="{{ route('login') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-mocha hover:underline">

            <svg class="h-4 w-4" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M10 19l-7-7 7-7M3 12h18"/>
            </svg>

            Back to Sign In

        </a>

    </div>

</x-guest-layout>