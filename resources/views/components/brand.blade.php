<a href="{{ auth()->check() ? route('dashboard') : url('/') }}"
    class="inline-flex items-center gap-3">

    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-beige">
        <x-application-logo class="h-8 w-8 text-mocha" />
    </div>

    <div>
        <span class="block font-heading text-xl font-semibold text-espresso">
            Between Pages
        </span>

        <span class="block text-xs text-muted">
            Every page is a new beginning.
        </span>
    </div>

</a>