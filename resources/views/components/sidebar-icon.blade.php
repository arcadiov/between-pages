
@props(['name'])

<svg {{ $attributes->merge(['class' => 'h-5 w-5 shrink-0']) }}
     xmlns="http://www.w3.org/2000/svg"
     viewBox="0 0 24 24"
     fill="none"
     stroke="currentColor"
     stroke-width="1.7"
     stroke-linecap="round"
     stroke-linejoin="round"
     aria-hidden="true">

    @switch($name)

        {{-- Dashboard --}}
        @case('layout-dashboard')
            <rect x="3" y="3" width="7" height="9" rx="1"/>
            <rect x="14" y="3" width="7" height="5" rx="1"/>
            <rect x="14" y="12" width="7" height="9" rx="1"/>
            <rect x="3" y="16" width="7" height="5" rx="1"/>
            @break

        {{-- Discover Books --}}
        @case('search')
            <circle cx="11" cy="11" r="7"/>
            <path d="m20 20-4-4"/>
            @break

        {{-- My Library --}}
        @case('library-big')
            <rect x="3" y="4" width="4" height="16" rx="1"/>
            <rect x="9" y="4" width="4" height="16" rx="1"/>
            <path d="m15 5 4-1 4 15-4 1z"/>
            @break

        {{-- Reading Lists --}}
        @case('list')
            <path d="M9 6h12M9 12h12M9 18h12"/>
            <circle cx="4" cy="6" r="1"/>
            <circle cx="4" cy="12" r="1"/>
            <circle cx="4" cy="18" r="1"/>
            @break

        {{-- Reading Journal --}}
        @case('notebook-pen')
            <path d="M13 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3"/>
            <path d="M2 7h4M2 12h4M2 17h4"/>
            <path d="M9 7h5M9 11h3"/>
            <path d="m18 12 3 3M12 21l4-1 6-6-3-3-6 6-1 4z"/>
            @break

        {{-- Favorites --}}
        @case('heart')
            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
            @break

        {{-- Reading Goals --}}
        @case('target')
            <circle cx="12" cy="12" r="9"/>
            <circle cx="12" cy="12" r="5"/>
            <circle cx="12" cy="12" r="1"/>
            @break

        {{-- Reading Statistics --}}
        @case('chart-no-axes-column')
            <path d="M5 20v-7M12 20V4M19 20V9"/>
            @break

        {{-- Favorite Quotes --}}
        @case('quote')
            <path d="M3 5h7v7c0 5-3 8-7 9v-3c2-1 4-3 4-6H3V5Z"/>
            <path d="M14 5h7v7c0 5-3 8-7 9v-3c2-1 4-3 4-6h-4V5Z"/>
            @break

        {{-- My Profile --}}
        @case('user-round')
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
            @break

        {{-- Logout --}}
        @case('log-out')
            <path d="M10 17l5-5-5-5M15 12H3"/>
            <path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
            @break

        {{-- Default Icon --}}
        @default
            <circle cx="12" cy="12" r="9"/>
            @break

    @endswitch

</svg>
