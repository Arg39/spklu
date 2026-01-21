<aside class="app-sidebar w-64 shrink-0 border-r border-gray-200 bg-white overflow-hidden">
    @php
        // Normalize key
        $activeNav = isset($activeNav) ? trim((string) $activeNav) : '';

        // Determine active states; also fallback to current request path
        $active_dashboard = $activeNav === 'dashboard' || request()->is('/');

        // Manajemen dropdown children
        $active_manajemen_spklu = $activeNav === 'manajemen.spklu' || request()->is('spklu*');
        $active_manajemen_users = $activeNav === 'manajemen.users' || request()->is('users*');

        // Open dropdown if any child is active or the group itself is targeted
        $menuOpenManajemen = $activeNav === 'manajemen' || $active_manajemen_spklu || $active_manajemen_users;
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

    <!-- Navigation -->
    <div class="p-0">
        <nav>
            <ul class="grid list-none gap-2 p-2">
                <!-- Category: Umum -->
                <li class="nav-group" data-category>
                    <div class="category-header px-3 py-1">
                        <x-icons name="dot" class="h-4 w-4 text-gray-400 category-dot" />
                        <span
                            class="category-label text-xs font-medium uppercase tracking-wide text-gray-400">Umum</span>
                    </div>
                    <ul class="space-y-1">
                        <!-- Dashboard -->
                        <li>
                            <a href="{{ url('/') }}"
                                class="nav-item flex items-center gap-3 rounded-md px-3 py-2 text-sm {{ $active_dashboard ? 'bg-blue-800 text-white' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                                <x-icons name="home"
                                    class="h-5 w-5 {{ $active_dashboard ? 'text-white' : 'text-gray-500' }}" />
                                <span class="sidebar-label">Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Category: Manajemen -->
                <li class="nav-group mt-3" data-category>
                    <div class="category-header px-3 py-1">
                        <x-icons name="dot" class="h-4 w-4 text-gray-400 category-dot" />
                        <span
                            class="category-label text-xs font-medium uppercase tracking-wide text-gray-400">Manajemen</span>
                    </div>
                    <ul class="space-y-1">
                        <!-- Dropdown: Manajemen -->
                        <li data-dropdown>
                            <button type="button" data-dropdown-toggle
                                aria-expanded="{{ $menuOpenManajemen ? 'true' : 'false' }}"
                                class="nav-item w-full flex items-center gap-3 rounded-md px-3 py-2 text-sm {{ $menuOpenManajemen ? 'bg-gray-50 text-gray-900' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
                                <x-icons name="layers"
                                    class="h-5 w-5 {{ $menuOpenManajemen ? 'text-gray-900' : 'text-gray-500' }}" />
                                <span class="sidebar-label flex-1 text-left">Manajemen</span>
                                <x-icons name="chevron-down"
                                    class="h-4 w-4 text-gray-500 transition-transform duration-200 dropdown-chevron {{ $menuOpenManajemen ? 'rotate-180' : '' }}" />
                            </button>

                            <!-- Submenu -->
                            <div class="submenu mt-1 space-y-1" data-dropdown-menu
                                @if (!$menuOpenManajemen) hidden @endif>
                                <a href="{{ url('/spklu') }}"
                                    class="nav-item flex items-center gap-3 rounded-md px-3 py-2 text-sm {{ $active_manajemen_spklu ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} pl-10">
                                    <x-icons name="bolt"
                                        class="h-4 w-4 {{ $active_manajemen_spklu ? 'text-gray-900' : 'text-gray-400' }}" />
                                    <span class="sidebar-label">SPKLU</span>
                                </a>
                                <a href="{{ url('/users') }}"
                                    class="nav-item flex items-center gap-3 rounded-md px-3 py-2 text-sm {{ $active_manajemen_users ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }} pl-10">
                                    <x-icons name="users"
                                        class="h-4 w-4 {{ $active_manajemen_users ? 'text-gray-900' : 'text-gray-400' }}" />
                                    <span class="sidebar-label">Users</span>
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
