<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'inline-flex items-center justify-center gap-2 rounded-xl border border-border bg-white px-5 py-3 text-sm font-semibold text-espresso transition hover:bg-beige focus:outline-none focus:ring-2 focus:ring-mocha focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50'
]) }}>
    {{ $slot }}
</button>