<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- set icon tab --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Penting untuk banyak setup front-end (dan membantu debug CSRF) --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SPKLU ND | @yield('title', config('app.name'))</title>

    {{-- Place for per-page meta --}}
    @stack('meta')

    {{-- Tailwind (via Vite) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Global styles --}}
    @stack('styles')
</head>

<body class="@yield('body_class', '') min-h-screen bg-gray-50 text-gray-900">
    @php
        // If page explicitly provides section 'topbar'/'sidebar', we use it.
        // Otherwise we include defaults, except for auth pages (body_class contains 'auth').
        $isAuthPage = str_contains((string) $__env->yieldContent('body_class'), 'auth');

        $topbarSection = trim((string) $__env->yieldContent('topbar'));
        $sidebarSection = trim((string) $__env->yieldContent('sidebar'));

        $shouldShowTopbar = !$isAuthPage;
        $shouldShowSidebar = !$isAuthPage;

        // If section exists, show it even on auth page (explicit override).
        if ($topbarSection !== '') {
            $shouldShowTopbar = true;
        }
        if ($sidebarSection !== '') {
            $shouldShowSidebar = true;
        }
    @endphp

    {{-- Optional: Topbar --}}
    @if ($shouldShowTopbar)
        @if ($topbarSection !== '')
            {!! $topbarSection !!}
        @else
            @includeIf('layouts.navigations.topbar')
        @endif
    @endif

    <div class="app-shell flex min-h-screen">
        {{-- Optional: Sidebar --}}
        @if ($shouldShowSidebar)
            @if ($sidebarSection !== '')
                {!! $sidebarSection !!}
            @else
                @includeIf('layouts.navigations.sidebar')
            @endif
        @endif

        <main class="app-main flex-1">
            {{-- Optional: Page header/breadcrumb area --}}
            @hasSection('page_header')
                <header class="page-header border-b border-gray-200 bg-white">
                    <div class="mx-auto w-full max-w-6xl px-4 py-4">
                        @yield('page_header')
                    </div>
                </header>
            @endif

            <section class="page-content">
                @yield('content')
            </section>
        </main>
    </div>

    {{-- Toast container --}}
    <div id="toast-root" class="fixed top-4 right-4 z-50 space-y-2">
        @if (session('success'))
            <x-toast type="success" id="toast-success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-toast type="danger" id="toast-danger" :message="session('error')" />
        @endif

        @if (session('warning'))
            <x-toast type="warning" id="toast-warning" :message="session('warning')" />
        @endif

        {{-- Show first validation error as toast on failed login/validation --}}
        @if ($errors->any())
            <x-toast type="danger" id="toast-validation" :message="$errors->first()" />
        @endif

        {{-- Optional: show status (used by some auth flows) --}}
        @if (session('status'))
            <x-toast type="warning" id="toast-status" :message="session('status')" />
        @endif
    </div>

    {{-- Global scripts --}}
    @stack('scripts')

    {{-- Toast behavior --}}
    <script>
        (function() {
            // Close handlers
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('[data-dismiss-target]');
                if (!btn) return;
                const selector = btn.getAttribute('data-dismiss-target');
                if (!selector) return;
                const el = document.querySelector(selector);
                if (el) el.remove();
            });

            // Auto-dismiss
            document.querySelectorAll('#toast-root > div[data-auto-dismiss]').forEach(function(toast) {
                const ms = parseInt(toast.getAttribute('data-auto-dismiss'), 10);
                if (!isNaN(ms) && ms > 0) {
                    setTimeout(() => {
                        toast.remove();
                    }, ms);
                }
            });
        })();
    </script>
</body>

</html>
