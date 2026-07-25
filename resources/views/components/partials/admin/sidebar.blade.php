@php
    $navGroups = [
        [
            'label' => null,
            'items' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'home', 'available' => true],
            ],
        ],
        [
            'label' => 'Catalog',
            'items' => [
                ['label' => 'Products', 'route' => 'admin.products.index', 'icon' => 'cube', 'available' => true],
                ['label' => 'Categories', 'route' => 'admin.categories.index', 'icon' => 'tag', 'available' => true],
                ['label' => 'Option Groups', 'route' => 'admin.option-groups.index', 'icon' => 'adjustments', 'available' => true],
            ],
        ],
        [
            'label' => 'Operations',
            'items' => [
                ['label' => 'Inventory', 'route' => null, 'icon' => 'archive', 'available' => false],
                ['label' => 'Orders', 'route' => null, 'icon' => 'shopping-bag', 'available' => false],
                ['label' => 'Customers', 'route' => null, 'icon' => 'users', 'available' => false],
            ],
        ],
        [
            'label' => 'Marketing',
            'items' => [
                ['label' => 'Coupons', 'route' => 'admin.coupons.index', 'icon' => 'ticket', 'available' => true],
                ['label' => 'Taxes', 'route' => null, 'icon' => 'receipt-percent', 'available' => false],
                ['label' => 'Shipping', 'route' => 'admin.shipping.index', 'icon' => 'truck', 'available' => true],
                ['label' => 'Weight Surcharge', 'route' => 'admin.weight-tiers.index', 'icon' => 'archive', 'available' => true],
            ],
        ],
        [
            'label' => 'Insights',
            'items' => [
                ['label' => 'Reports', 'route' => null, 'icon' => 'chart-bar', 'available' => false],
                ['label' => 'Media Library', 'route' => null, 'icon' => 'photo', 'available' => false],
            ],
        ],
        [
            'label' => 'System',
            'items' => [
                ['label' => 'Settings', 'route' => null, 'icon' => 'cog', 'available' => false],
                ['label' => 'Roles & Permissions', 'route' => null, 'icon' => 'shield-check', 'available' => false],
            ],
        ],
    ];

    $icons = [
        'home' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'cube' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'tag' => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.83.699 2.528 0l7.409-7.409a1.789 1.789 0 000-2.528l-9.581-9.581A2.25 2.25 0 009.568 3z',
        'adjustments' => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75',
        'archive' => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z',
        'shopping-bag' => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z',
        'users' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'ticket' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V6a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'receipt-percent' => 'M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
        'truck' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v11.177m0-11.177L12.62 5.09A2.062 2.062 0 0011.096 4.5H4.125C3.504 4.5 3 5.004 3 5.625v10.5c0 .621.504 1.125 1.125 1.125H4.5',
        'chart-bar' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
        'photo' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
        'cog' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z',
        'shield-check' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286z',
    ];
@endphp

{{-- Desktop sidebar --}}
<aside
    x-data="{ collapsed: false }"
    :class="collapsed ? 'w-20' : 'w-64'"
    class="hidden lg:flex flex-col shrink-0 bg-[var(--color-surface)] border-r border-[var(--color-border)] transition-all duration-200 h-screen sticky top-0"
>
    <div class="h-16 flex items-center gap-3 px-4 border-b border-[var(--color-border)]">
        <img src="{{ asset('images/logo.png') }}" alt="TCA" class="h-8 w-auto shrink-0">
        <span x-show="!collapsed" x-cloak class="font-semibold text-sm truncate">Trendy Cake Affairs</span>
    </div>

    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-6">
        @foreach($navGroups as $group)
            <div>
                @if($group['label'])
                    <p x-show="!collapsed" x-cloak class="px-3 mb-2 text-xs font-semibold uppercase tracking-wide text-[var(--color-ink-muted)]">{{ $group['label'] }}</p>
                @endif
                <div class="space-y-1">
                    @foreach($group['items'] as $item)
                        @if($item['available'] && $item['route'])
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs($item['route']) ? 'bg-[var(--color-primary)] text-white' : 'text-[var(--color-ink)] hover:bg-[var(--color-surface-alt)]' }}">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$item['icon']] }}"/></svg>
                                <span x-show="!collapsed" x-cloak class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @else
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-[var(--color-ink-muted)]/50 cursor-not-allowed" title="Coming soon">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$item['icon']] }}"/></svg>
                                <span x-show="!collapsed" x-cloak class="truncate">{{ $item['label'] }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <button @click="collapsed = !collapsed" type="button" class="h-14 flex items-center justify-center border-t border-[var(--color-border)] text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] transition">
        <svg class="w-5 h-5 transition-transform" :class="collapsed ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
    </button>
</aside>

{{-- Mobile drawer --}}
<div
    x-data="{ open: false }"
    @open-mobile-nav.window="open = true"
    x-show="open"
    x-cloak
    class="lg:hidden fixed inset-0 z-50"
>
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="absolute inset-0 bg-black/50"
    ></div>

    <aside
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="absolute left-0 top-0 h-full w-72 bg-[var(--color-surface)] flex flex-col"
    >
        <div class="h-16 flex items-center justify-between gap-3 px-4 border-b border-[var(--color-border)]">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="TCA" class="h-8 w-auto">
                <span class="font-semibold text-sm">Trendy Cake Affairs</span>
            </div>
            <button @click="open = false" type="button" class="p-1.5 rounded-lg hover:bg-[var(--color-surface-alt)] transition" aria-label="Close menu">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-6">
            @foreach($navGroups as $group)
                <div>
                    @if($group['label'])
                        <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wide text-[var(--color-ink-muted)]">{{ $group['label'] }}</p>
                    @endif
                    <div class="space-y-1">
                        @foreach($group['items'] as $item)
                            @if($item['available'] && $item['route'])
                                <a href="{{ route($item['route']) }}" @click="open = false" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs($item['route']) ? 'bg-[var(--color-primary)] text-white' : 'text-[var(--color-ink)] hover:bg-[var(--color-surface-alt)]' }}">
                                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$item['icon']] }}"/></svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            @else
                                <div class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-[var(--color-ink-muted)]/50 cursor-not-allowed" title="Coming soon">
                                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$item['icon']] }}"/></svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>
    </aside>
</div>