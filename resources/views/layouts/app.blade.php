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
        $isAuthPage = str_contains((string) $__env->yieldContent('body_class'), 'auth');
        $topbarSection = trim((string) $__env->yieldContent('topbar'));
        $sidebarSection = trim((string) $__env->yieldContent('sidebar'));
        $shouldShowTopbar = !$isAuthPage;
        $shouldShowSidebar = !$isAuthPage;
        if ($topbarSection !== '') {
            $shouldShowTopbar = true;
        }
        if ($sidebarSection !== '') {
            $shouldShowSidebar = true;
        }

        // Active navigation key from pages
        $activeNav = trim((string) $__env->yieldContent('active_nav'));

        // Load navigation structure
        $nav = include resource_path('views/layouts/navigations/nav.php');
    @endphp

    <div class="app-shell flex min-h-screen">
        {{-- Sidebar --}}
        @if ($shouldShowSidebar)
            @if ($sidebarSection !== '')
                {!! $sidebarSection !!}
            @else
                {{-- Pass the active navigation key and nav structure into sidebar --}}
                @includeIf('layouts.navigations.sidebar', ['activeNav' => $activeNav, 'nav' => $nav])
            @endif
        @endif

        <main class="app-main flex-1 flex flex-col">
            {{-- Topbar di dalam main --}}
            @if ($shouldShowTopbar)
                <header class="app-topbar-wrapper sticky top-0 z-30 bg-white border-b border-gray-200 w-full">
                    @if ($topbarSection !== '')
                        {!! $topbarSection !!}
                    @else
                        @includeIf('layouts.navigations.topbar')
                    @endif
                </header>
            @endif

            {{-- Optional: Page header/breadcrumb area --}}
            @hasSection('page_header')
                <header class="page-header border-b border-gray-200 bg-white">
                    <div class="w-full px-4 py-4">
                        @yield('page_header')
                    </div>
                </header>
            @endif

            <section class="page-content flex-1">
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
        @if ($errors->any())
            <x-toast type="danger" id="toast-validation" :message="$errors->first()" />
        @endif
        @if (session('status'))
            <x-toast type="warning" id="toast-status" :message="session('status')" />
        @endif
    </div>

    {{-- Global scripts --}}
    @stack('scripts')

    {{-- Toast behavior --}}
    <script>
        (function() {
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('[data-dismiss-target]');
                if (!btn) return;
                const selector = btn.getAttribute('data-dismiss-target');
                if (!selector) return;
                const el = document.querySelector(selector);
                if (el) el.remove();
            });
            document.querySelectorAll('#toast-root > div[data-auto-dismiss]').forEach(function(toast) {
                const ms = parseInt(toast.getAttribute('data-auto-dismiss'), 10);
                if (!isNaN(ms) && ms > 0) setTimeout(() => toast.remove(), ms);
            });
        })();
    </script>

    {{-- Sidebar toggle behavior --}}
    <script>
        (function() {
            const STORAGE_KEY = 'ui:sidebar';
            const body = document.body;

            try {
                const saved = localStorage.getItem(STORAGE_KEY);
                if (saved === 'collapsed') body.classList.add('sidebar-collapsed');
            } catch (e) {}

            function closeAllDropdowns() {
                document.querySelectorAll('.app-sidebar [data-dropdown]').forEach(group => {
                    const menu = group.querySelector('[data-dropdown-menu]');
                    const chevron = group.querySelector('.dropdown-chevron');
                    if (menu) menu.hidden = true;
                    if (chevron) chevron.classList.remove('rotate-180');
                });
            }

            document.addEventListener('click', function(e) {
                const btn = e.target.closest('[data-sidebar-toggle]');
                if (!btn) return;

                // animate current icon out
                const currentIcon = btn.querySelector('svg[data-icon]');
                if (currentIcon) {
                    currentIcon.classList.add('icon-switch-out');
                }

                // wait a bit, then toggle and animate the next visible icon in
                setTimeout(() => {
                    body.classList.toggle('sidebar-collapsed');

                    try {
                        localStorage.setItem(
                            STORAGE_KEY,
                            body.classList.contains('sidebar-collapsed') ? 'collapsed' : 'expanded'
                        );
                    } catch (e) {}

                    // close dropdowns when collapsing
                    if (body.classList.contains('sidebar-collapsed')) {
                        closeAllDropdowns();
                    }

                    // pick the now-visible toggle button
                    const otherBtn = body.classList.contains('sidebar-collapsed') ?
                        document.querySelector('.app-sidebar .collapse-only [data-sidebar-toggle]') :
                        document.querySelector('.app-sidebar .expand-only [data-sidebar-toggle]');

                    const otherIcon = otherBtn ? otherBtn.querySelector('svg[data-icon]') : null;
                    if (otherIcon) {
                        otherIcon.classList.add('icon-switch-in-pre');
                        // force reflow to ensure transition starts
                        void otherIcon.offsetWidth;
                        otherIcon.classList.add('icon-switch-in');
                        setTimeout(() => {
                            otherIcon.classList.remove('icon-switch-in-pre', 'icon-switch-in');
                        }, 220);
                    }

                    if (currentIcon) {
                        currentIcon.classList.remove('icon-switch-out');
                    }
                }, 150);
            });

            // Dropdown behavior
            document.addEventListener('click', function(e) {
                const toggle = e.target.closest('[data-dropdown-toggle]');
                if (!toggle) return;

                // Prevent interacting with dropdown when collapsed
                if (document.body.classList.contains('sidebar-collapsed')) return;

                const group = toggle.closest('[data-dropdown]');
                if (!group) return;
                const menu = group.querySelector('[data-dropdown-menu]');
                const chevron = group.querySelector('.dropdown-chevron');

                const willOpen = menu ? menu.hidden : false;

                // close other dropdowns (optional: keep multiple open by removing this loop)
                document.querySelectorAll('.app-sidebar [data-dropdown]').forEach(other => {
                    if (other !== group) {
                        const m = other.querySelector('[data-dropdown-menu]');
                        const c = other.querySelector('.dropdown-chevron');
                        if (m) m.hidden = true;
                        if (c) c.classList.remove('rotate-180');
                    }
                });

                if (menu) menu.hidden = !willOpen;
                if (chevron) chevron.classList.toggle('rotate-180', willOpen);
            });
        })();
    </script>
</body>

</html>
