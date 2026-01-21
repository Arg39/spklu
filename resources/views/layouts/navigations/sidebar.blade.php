<aside class="app-sidebar w-64 shrink-0 border-r border-gray-200 bg-white overflow-hidden">
    @php
        // Normalize key helpers (support alias for legacy keys like "manajemen.*")
        $activeNav = isset($activeNav) ? trim((string) $activeNav) : '';

        $normalizeKey = function (?string $key): string {
            $key = trim((string) $key);
            if ($key === '') {
                return '';
            }

            $aliases = [
                'manajemen' => 'management',
                'menu' => 'menu',
                'reports' => 'reports',
                'laporan' => 'reports',
            ];

            $parts = array_map('strtolower', explode('.', $key));

            foreach ($parts as $i => $p) {
                if (isset($aliases[$p])) {
                    $parts[$i] = $aliases[$p];
                }
            }

            return implode('.', $parts);
        };

        $activeKeyNorm = $normalizeKey($activeNav);

        /** @var array $nav */
        $nav = $nav ?? (require resource_path('views/layouts/navigations/nav.php'));

    @endphp

    <!-- Header: brand + toggle -->
    <div class="border-b border-gray-200">
        <!-- Expanded header -->
        <div class="expand-only flex items-center justify-between h-14 px-3">
            <div class="flex-1 flex items-center justify-center">
                <img src="{{ asset('images/spklu-pln.png') }}" alt="SPKLU PLN" class="h-12 w-auto" />
            </div>
            <button type="button" data-sidebar-toggle
                class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-600 hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2"
                title="Tutup sidebar">
                <!-- animate-able cross -->
                <x-icons name="cross" class="h-5 w-5 icon-switch" />
            </button>
        </div>

        <!-- Collapsed header -->
        <div class="collapse-only flex items-center justify-center h-14 px-3">
            <button type="button" data-sidebar-toggle
                class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2"
                title="Buka sidebar">
                <!-- animate-able menu -->
                <x-icons name="menu" class="h-5 w-5 icon-switch" />
            </button>
        </div>
    </div>

    <div class="p-0">
        <nav>
            <ul class="grid list-none gap-2 p-2">
                @foreach ($nav as $section)
                    <li class="nav-group {{ !$loop->first ? 'mt-3' : '' }}" data-category>
                        <div class="category-header px-3 py-1">
                            <x-icons name="dot" class="h-4 w-4 text-gray-400 category-dot" />
                            <span class="category-label text-xs font-medium uppercase tracking-wide text-gray-400">
                                {{ $section['category'] ?? '' }}
                            </span>
                        </div>

                        <ul class="space-y-1">
                            @foreach ($section['items'] ?? [] as $item)
                                @php
                                    $isGroup = isset($item['groupItem']) && is_array($item['groupItem']);

                                    $iconName = trim((string) ($item['icon'] ?? 'layers'));
                                    if ($iconName === '') {
                                        $iconName = 'layers';
                                    }
                                @endphp

                                @if ($isGroup)
                                    @php
                                        $groupKey = $normalizeKey($item['activeKey'] ?? '');
                                        $menuOpen = $activeKeyNorm !== '' && $activeKeyNorm === $groupKey;
                                        $children = $item['groupItem'];

                                        // Determine open state if any child key matches
                                        foreach ($children as $child) {
                                            $childKey = $normalizeKey($child['activeKey'] ?? '');
                                            $childFullKey =
                                                $groupKey && $childKey ? $groupKey . '.' . $childKey : $childKey;

                                            if ($activeKeyNorm === $childFullKey || $activeKeyNorm === $childKey) {
                                                $menuOpen = true;
                                                break;
                                            }
                                        }
                                    @endphp

                                    <li data-dropdown>
                                        <button type="button" data-dropdown-toggle
                                            aria-expanded="{{ $menuOpen ? 'true' : 'false' }}"
                                            class="nav-item w-full flex items-center gap-3 rounded-md px-3 py-2 text-sm {{ $menuOpen ? 'bg-blue-800 text-white' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                                            <x-icons name="{{ $iconName }}"
                                                class="h-5 w-5 {{ $menuOpen ? 'text-white' : 'text-gray-500' }}" />
                                            <span class="sidebar-label flex-1 text-left">
                                                {{ $item['name'] ?? '' }}
                                            </span>
                                            <x-icons name="chevron-down"
                                                class="h-4 w-4 transition-transform duration-200 dropdown-chevron {{ $menuOpen ? 'rotate-180' : '' }} {{ $menuOpen ? 'text-white' : 'text-gray-400' }}" />
                                        </button>

                                        <div class="submenu mt-1 space-y-1" data-dropdown-menu
                                            @if (!$menuOpen) hidden @endif>
                                            @foreach ($children as $child)
                                                @php
                                                    $childKey = $normalizeKey($child['activeKey'] ?? '');
                                                    $childFullKey =
                                                        $groupKey && $childKey
                                                            ? $groupKey . '.' . $childKey
                                                            : $childKey;

                                                    $isActiveChild =
                                                        $activeKeyNorm === $childFullKey ||
                                                        $activeKeyNorm === $childKey;

                                                    $childIconName = trim((string) ($child['icon'] ?? 'dot'));
                                                    if ($childIconName === '') {
                                                        $childIconName = 'dot';
                                                    }
                                                @endphp
                                                <a href="{{ url($child['href'] ?? '#') }}"
                                                    class="nav-item flex items-center gap-3 rounded-md px-3 py-2 text-sm {{ $isActiveChild ? 'bg-blue-200 text-black' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} pl-10">
                                                    <x-icons name="{{ $childIconName }}"
                                                        class="h-4 w-4 {{ $isActiveChild ? 'text-black' : 'text-gray-400' }}" />
                                                    <span class="sidebar-label">{{ $child['name'] ?? '' }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </li>
                                @else
                                    @php
                                        $itemKey = $normalizeKey($item['activeKey'] ?? '');
                                        $isActive = $activeKeyNorm !== '' && $activeKeyNorm === $itemKey;
                                    @endphp
                                    <li>
                                        <a href="{{ url($item['href'] ?? '#') }}"
                                            class="nav-item flex items-center gap-3 rounded-md px-3 py-2 text-sm {{ $isActive ? 'bg-blue-800 text-white' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                                            <x-icons name="{{ $item['icon'] ?? 'dot' }}"
                                                class="h-5 w-5 {{ $isActive ? 'text-white' : 'text-gray-500' }}" />
                                            <span class="sidebar-label">{{ $item['name'] ?? '' }}</span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
