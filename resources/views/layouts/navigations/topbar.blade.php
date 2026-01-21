<header class="app-topbar h-14 w-full bg-white">
    <div class="flex h-full w-full items-center justify-between px-4">
        <div class="flex items-center gap-2">
            <a href="{{ url('/') }}" class="text-gray-900 no-underline hover:text-gray-700">
                <strong class="font-semibold">{{ config('app.name') }}</strong>
            </a>
        </div>

        <div class="flex items-center gap-3">
            @auth
                <span class="text-sm text-gray-700">
                    {{ Auth::user()->name ?? '' }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="inline-flex items-center rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white hover:bg-gray-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-900 focus-visible:ring-offset-2">
                    Login
                </a>
            @endauth
        </div>
    </div>
</header>
