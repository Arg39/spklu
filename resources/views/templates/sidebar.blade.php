<aside class="app-sidebar w-64 border-r border-gray-200 bg-white">
    <div class="p-4">
        <div class="mb-4">
            <strong class="text-sm font-semibold text-gray-900">{{ config('app.name') }}</strong>
        </div>

        <nav>
            <ul class="grid list-none gap-1 p-0">
                <li>
                    <a href="{{ url('/') }}"
                        class="block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ url('/spklu') }}"
                        class="block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                        SPKLU
                    </a>
                </li>
                <li>
                    <a href="{{ url('/users') }}"
                        class="block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900">
                        Users
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
