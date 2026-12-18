<x-guest-layout>

    {{-- Heading --}}
    <div class="mb-8">
        <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-mocha">
            Your reading journey awaits
        </p>

        <h1 class="font-heading text-3xl font-semibold text-espresso">
            Welcome back
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-muted">
            Sign in to continue your reading journey.
        </p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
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
                autocomplete="current-password"
                placeholder="Enter your password"
                class="mt-2 block w-full rounded-xl border-border bg-cream px-4 py-3 text-sm text-espresso placeholder:text-muted/70 focus:border-mocha focus:ring-mocha"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Remember Me and Forgot Password --}}
        <div class="flex flex-wrap items-center justify-between gap-3">

            <label for="remember_me" class="inline-flex items-center gap-2">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-border text-mocha focus:ring-mocha"
                />

                <span class="text-sm text-muted">
                    Remember me
                </span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="text-sm font-medium text-mocha hover:underline">
                    Forgot password?
                </a>
            @endif

        </div>

        {{-- Login Button --}}
        <button
            type="submit"
            class="w-full rounded-xl bg-mocha px-4 py-3 text-sm font-semibold text-white shadow-soft transition hover:bg-espresso focus:outline-none focus:ring-2 focus:ring-mocha focus:ring-offset-2">

            Sign In

        </button>

    </form>

    {{-- Registration Link --}}
    <div class="mt-8 border-t border-border pt-6 text-center">

        <p class="text-sm text-muted">
            New to Between Pages?

            <a href="{{ route('register') }}"
                class="font-semibold text-mocha hover:underline">
                Create an account
            </a>
        </p>

    </div>

</x-guest-layout>