@php
    $user = auth()->user();
    $canSee = function (array $item) use ($user) {
        if (! empty($item['role'])) {
            $roles = (array) $item['role'];
            if (! collect($roles)->contains(fn ($role) => $user->hasRole($role))) {
                return false;
            }
        }
        if (! empty($item['permission']) && ! $user->can($item['permission'])) {
            return false;
        }
        if (! empty($item['permissions_any'])) {
            $allowed = collect($item['permissions_any'])->contains(fn ($permission) => $user->can($permission));
            if (! $allowed) {
                return false;
            }
        }
        return true;
    };

    $iconPaths = [
        'home' => 'M3 10.5 12 3l9 7.5M5 9.5V21h14V9.5',
        'users' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm13 10v-2a4 4 0 0 0-3-3.87',
        'user' => 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z',
        'calendar' => 'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z',
        'heart' => 'M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 1 0-7.8 7.8l1.1 1.1L12 21l7.7-7.5 1.1-1.1a5.5 5.5 0 0 0 0-7.8Z',
        'wallet' => 'M3 7h16a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm0 0a2 2 0 0 1 2-2h13M16 12h3',
        'book' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z',
        'chat' => 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10Z',
        'shield' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z',
        'briefcase' => 'M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Zm-8 0V5a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v2',
        'clipboard' => 'M9 4h6M9 4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2M9 4V3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1',
        'chart' => 'M3 3v18h18M7 16l4-5 4 3 5-7',
        'cog' => 'M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm8-3.5a8 8 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a8 8 0 0 0-2-1.2L15.2 3H8.8l-.3 2.1a8 8 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6a8 8 0 0 0 0 2.4l-2 1.6 2 3.4 2.4-1a8 8 0 0 0 2 1.2l.3 2.1h6.4l.3-2.1a8 8 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6c.1-.4.1-.8.1-1.2Z',
        'sitemap' => 'M12 3v6M6 21v-6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v6M6 9a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm12 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm-6 12a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z',
        'dot' => 'M12 12h.01',
    ];

    $groups = collect(config('navigation.groups', []))
        ->map(function (array $group) use ($canSee) {
            $items = collect($group['items'] ?? [])
                ->filter(fn (array $item) => $canSee($item))
                ->map(function (array $item) use ($canSee) {
                    if (! empty($item['children'])) {
                        $item['children'] = collect($item['children'])
                            ->filter(fn (array $child) => $canSee($child))
                            ->values()
                            ->all();
                    }
                    return $item;
                })
                ->filter(fn (array $item) => ! empty($item['route']) || ! empty($item['children']))
                ->values();

            return [
                'label' => $group['label'],
                'items' => $items,
            ];
        })
        ->filter(fn (array $group) => $group['items']->isNotEmpty())
        ->values();
@endphp

<div
    x-show="sidebarOpen"
    x-transition:enter="transition-opacity duration-200"
    x-transition:leave="transition-opacity duration-150"
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"
    x-cloak
></div>

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-navy-900 text-slate-100 transition-transform duration-200 lg:static lg:translate-x-0"
>
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-maroon-700 text-sm font-bold text-white">AI</span>
            <span class="text-sm font-semibold tracking-wide">HRIS</span>
        </a>
        <button @click="sidebarOpen = false" class="rounded p-1 text-slate-300 hover:bg-white/10 lg:hidden" aria-label="Tutup menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5" aria-label="Navigasi utama">
        @foreach ($groups as $group)
            <div>
                <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-widest text-slate-400">{{ $group['label'] }}</p>
                <div class="space-y-1">
                    @foreach ($group['items'] as $item)
                        @php
                            $hasChildren = ! empty($item['children']);
                            $active = ! empty($item['route']) && request()->routeIs($item['route']);
                            $childActive = $hasChildren && collect($item['children'])->contains(fn ($child) => request()->routeIs($child['route']));
                        @endphp

                        @if ($hasChildren)
                            <div x-data="{ open: {{ $childActive ? 'true' : 'false' }} }">
                                <button
                                    @click="open = ! open"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm transition {{ $childActive ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}"
                                >
                                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $iconPaths[$item['icon'] ?? 'dot'] }}" />
                                    </svg>
                                    <span class="flex-1">{{ $item['label'] }}</span>
                                    <svg :class="{ 'rotate-90': open }" class="h-3 w-3 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                                    </svg>
                                </button>
                                <div x-show="open" class="mt-1 space-y-1 border-l border-white/10 ps-3">
                                    @foreach ($item['children'] as $child)
                                        <a
                                            href="{{ route($child['route']) }}"
                                            @class([
                                                'block rounded-md px-3 py-2 text-sm transition',
                                                'bg-maroon-700 text-white' => request()->routeIs($child['route']),
                                                'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs($child['route']),
                                            ])
                                            @if (request()->routeIs($child['route'])) aria-current="page" @endif
                                        >
                                            {{ $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a
                                href="{{ route($item['route']) }}"
                                @class([
                                    'flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition',
                                    'bg-maroon-700 text-white' => $active,
                                    'text-slate-300 hover:bg-white/5 hover:text-white' => ! $active,
                                ])
                                @if ($active) aria-current="page" @endif
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $iconPaths[$item['icon'] ?? 'dot'] }}" />
                                </svg>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <div class="border-t border-white/10 p-4 text-xs text-slate-400">
        AI-Powered HRIS · v1.0
    </div>
</aside>
