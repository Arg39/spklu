<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Penting untuk banyak setup front-end (dan membantu debug CSRF) --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SPKLU |@yield('title', config('app.name'))</title>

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

    {{-- Global scripts --}}
    @stack('scripts')
</body>

</html>
