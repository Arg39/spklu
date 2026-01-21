<aside class="app-sidebar w-64 shrink-0 border-r border-gray-200 bg-white overflow-hidden">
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
                <x-icons name="cross" class="h-5 w-5" />
            </button>
        </div>

        <!-- Collapsed header -->
        <div class="collapse-only flex items-center justify-center h-14 px-3">
            <button type="button" data-sidebar-toggle
                class="inline-flex h-8 w-8 items-center justify-center rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2"
                title="Buka sidebar">
                <x-icons name="menu" class="h-5 w-5" />
            </button>
        </div>
    </div>

    <!-- Navigation -->
    <div class="p-4">
        <nav>
            <ul class="grid list-none gap-1 p-0">
                <li>
                    <a href="{{ url('/') }}"
                        class="nav-item flex items-center gap-2 rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                        <span class="sidebar-label">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/spklu') }}"
                        class="nav-item flex items-center gap-2 rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                        <span class="sidebar-label">SPKLU</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/users') }}"
                        class="nav-item flex items-center gap-2 rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                        <span class="sidebar-label">Users</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
