@props([
    'userBook',
    'showLabel' => false,
    'size' => 'md',
])

@php
    $isFavorite = $userBook->is_favorite;

    $buttonSizes = [
        'sm' => 'h-9 w-9',
        'md' => 'h-11 w-11',
        'lg' => 'h-12 w-12',
    ];

    $iconSizes = [
        'sm' => 'h-4 w-4',
        'md' => 'h-5 w-5',
        'lg' => 'h-6 w-6',
    ];

    $label = $isFavorite
        ? 'Remove from Favorites'
        : 'Add to Favorites';
@endphp

<form
    method="POST"
    action="{{ route('favorites.toggle', $userBook->id) }}"
    {{ $attributes->merge(['class' => 'inline-flex shrink-0']) }}>

    @csrf
    @method('PATCH')

    <button
        type="submit"
        title="{{ $label }}"
        aria-label="{{ $label }}"
        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
        class="inline-flex items-center justify-center gap-2
            rounded-xl border font-semibold transition duration-200
            focus:outline-none focus:ring-2 focus:ring-rose/40
            active:scale-95

            {{ $showLabel
                ? 'px-5 py-3 text-sm'
                : ($buttonSizes[$size] ?? $buttonSizes['md']) }}

            {{ $isFavorite
                ? 'border-rose/30 bg-rose/10 text-rose hover:bg-rose/20'
                : 'border-border bg-white text-muted hover:border-rose/30 hover:bg-rose/10 hover:text-rose' }}">

        {{-- Heart Icon --}}
        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="{{ $iconSizes[$size] ?? $iconSizes['md'] }} shrink-0"
            viewBox="0 0 24 24"
            fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
            stroke="currentColor"
            stroke-width="1.7"
            stroke-linecap="round"
            stroke-linejoin="round">

            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67
                l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78
                l1.06 1.06L12 21.23l7.78-7.78
                1.06-1.06a5.5 5.5 0 0 0 0-7.78Z"/>

        </svg>

        {{-- Optional Button Label --}}
        @if ($showLabel)

            <span>
                {{ $label }}
            </span>

        @endif

    </button>

</form>