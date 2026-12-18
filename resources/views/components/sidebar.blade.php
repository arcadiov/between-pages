
@php
    $navigation = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'layout-dashboard',
        ],
        [
            'label' => 'Discover Books',
            'route' => 'discover.index',
            'icon' => 'search',
        ],
        [
            'label' => 'My Library',
            'route' => 'library.index',
            'icon' => 'library-big',
        ],
        [
            'label' => 'Reading Lists',
            'route' => 'reading-lists.index',
            'icon' => 'list',
        ],
        [
            'label' => 'Reading Journal',
            'route' => 'journal.index',
            'icon' => 'notebook-pen',
        ],
        [
            'label' => 'Favorites',
            'route' => 'favorites.index',
            'icon' => 'heart',
        ],
        [
            'label' => 'Reading Goals',
            'route' => 'goals.index',
            'icon' => 'target',
        ],
        [
            'label' => 'Reading Statistics',
            'route' => 'statistics.index',
            'icon' => 'chart-no-axes-column',
        ],
        [
            'label' => 'Favorite Quotes',
            'route' => 'quotes.index',
            'icon' => 'quote',
        ],
        [
            'label' => 'My Profile',
            'route' => 'profile.edit',
            'icon' => 'user-round',
        ],
    ];

    $sidebarUser = auth()->user();

    $sidebarInitials = collect(explode(' ', trim($sidebarUser->name)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');

    $allowedColors = [
        '#8B7355',
        '#829B87',
        '#B77D8B',
        '#A69BB5',
        '#D4A85F',
        '#708A9E',
        '#3E352D',
        '#B58B73',
    ];

    $sidebarAvatarColor = in_array(
        $sidebarUser->avatar_color,
        $allowedColors,
        true
    ) ? $sidebarUser->avatar_color : '#8B7355';
@endphp

<aside class="flex h-full w-64 shrink-0 flex-col border-r border-border bg-beige">

    {{-- Application Branding --}}
    <div class="border-b border-border px-5 py-7">

        <x-brand />

    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-6"
         aria-label="Main navigation">

        <p class="mb-4 px-3 text-[10px] font-semibold uppercase tracking-widest text-mocha">
            Your Reading Space
        </p>

        @foreach ($navigation as $item)

            @php
                $routePrefix = explode('.', $item['route'])[0];

                $active = request()->routeIs($item['route'])
                    || request()->routeIs($routePrefix . '.*');
            @endphp

            <a href="{{ route($item['route']) }}"
               @if ($active) aria-current="page" @endif
               class="group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition duration-200
                    {{ $active
                        ? 'bg-mocha text-white shadow-soft'
                        : 'text-muted hover:bg-white/60 hover:text-espresso' }}">

                <x-sidebar-icon :name="$item['icon']" />

                <span class="flex-1">

                    {{ $item['label'] }}

                </span>

                @if ($active)

                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>

                @endif

            </a>

        @endforeach

    </nav>

    {{-- Sidebar Footer --}}
    <div class="border-t border-border p-4">

        {{-- User Information --}}
        <a href="{{ route('profile.edit') }}"
           class="mb-3 flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/50">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-sm font-semibold text-white"
                 style="background-color: {{ $sidebarAvatarColor }}">

                {{ $sidebarInitials ?: 'R' }}

            </div>

            <div class="min-w-0 flex-1">

                <p class="truncate text-sm font-semibold text-espresso">

                    {{ $sidebarUser->name }}

                </p>

                <p class="mt-0.5 text-xs text-muted">
                    Book Lover
                </p>

            </div>

        </a>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-muted transition hover:bg-white/60 hover:text-rose">

                <x-sidebar-icon name="log-out" />

                <span>Log Out</span>

            </button>

        </form>

    </div>

</aside>
