@props([
    'type' => 'success', // success | danger | warning | info
    'id' => 'toast-' . $type,
    'message' => '',
    'autoDismiss' => 5000, // ms
    'title' => '',
    'dismissible' => true,
    'showIcon' => true,
])

@php
    $styles = [
        'success' => [
            'container' => 'bg-green-50 border-green-200 text-green-900',
            'accent' => 'bg-green-500',
            'icon' => 'bg-green-200 text-green-700 ring-green-200',
            'label' => 'Success',
            'iconName' => 'check',
        ],
        'info' => [
            'container' => 'bg-sky-50 border-sky-200 text-sky-900',
            'accent' => 'bg-sky-500',
            'icon' => 'bg-sky-200 text-sky-700 ring-sky-200',
            'label' => 'Info',
            'iconName' => 'info',
        ],
        'warning' => [
            'container' => 'bg-amber-50 border-amber-200 text-amber-900',
            'accent' => 'bg-amber-500',
            'icon' => 'bg-amber-200 text-amber-700 ring-amber-200',
            'label' => 'Warning',
            'iconName' => 'warning',
        ],
        'danger' => [
            'container' => 'bg-red-50 border-red-200 text-red-900',
            'accent' => 'bg-red-500',
            'icon' => 'bg-red-200 text-red-700 ring-red-200',
            'label' => 'Error',
            'iconName' => 'cross',
        ],
    ];

    $current = $styles[$type] ?? $styles['success'];

    $containerClasses = $current['container'];
    $accentClasses = $current['accent'];
    $iconClasses = $current['icon'];
    $typeLabel = $current['label'];
    $iconName = $current['iconName'];

    $ariaLive = $type === 'danger' ? 'assertive' : 'polite';
@endphp

<div id="{{ $id }}" role="alert" aria-live="{{ $ariaLive }}" data-auto-dismiss="{{ (int) $autoDismiss }}"
    data-toast
    class="relative pointer-events-auto flex items-start gap-3 w-full max-w-sm p-4 pe-2 rounded-base shadow-xs border
           transition-all duration-300 ease-out hover:shadow-sm
           opacity-0 translate-y-2 scale-[0.98]
           {{ $containerClasses }}">
    {{-- Icon --}}
    @if ($showIcon)
        <div
            class="inline-flex items-center justify-center shrink-0 w-7 h-7 rounded ring-1 ring-inset {{ $iconClasses }}">
            <x-icons :name="$iconName" class="w-5 h-5" />
            <span class="sr-only">{{ $typeLabel }} icon</span>
        </div>
    @endif

    {{-- Content --}}
    <div class="flex-1 min-w-0">
        <span class="sr-only">{{ $typeLabel }} notification:</span>
        @if ($title !== '')
            <div class="text-sm font-semibold text-heading">
                {{ $title }}
            </div>
            <div class="mt-0.5 text-sm font-normal text-body/85 truncate">
                {{ $message }}
            </div>
        @else
            <div class="text-sm font-normal text-body/90">
                {{ $message }}
            </div>
        @endif
    </div>

    {{-- Close button (Tailwind animation on click) --}}
    @if ($dismissible)
        <button type="button"
            class="ms-auto flex items-center justify-center bg-transparent box-border border border-transparent font-medium leading-5 rounded text-sm h-8 w-8 focus:outline-none transition-colors text-current/80 hover:text-current hover:bg-black/5 focus:ring-4 focus:ring-black/10"
            data-dismiss-target="#{{ $id }}" aria-label="Close">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18 17.94 6M18 18 6.06 6" />
            </svg>
        </button>
    @endif
</div>

<script>
    (() => {
        const ENTER_REMOVE = ['opacity-0', 'translate-y-2', 'scale-[0.98]'];
        const ENTER_ADD = ['opacity-100', 'translate-y-0', 'scale-100'];

        const LEAVE_REMOVE = ['opacity-100', 'translate-y-0', 'scale-100'];
        const LEAVE_ADD = ['opacity-0', '-translate-y-1', 'scale-[0.98]'];

        const TRANSITION_MS = 300;
        const REMOVE_AFTER_MS = TRANSITION_MS + 60;

        const enter = (el) => {
            requestAnimationFrame(() => {
                el.classList.remove(...ENTER_REMOVE);
                el.classList.add(...ENTER_ADD);
            });
        };

        const leaveAndRemove = (el) => {
            if (!el || el.dataset.toastLeaving === '1') return;
            el.dataset.toastLeaving = '1';

            // stop auto timer if any
            if (el._toastAutoTimer) {
                clearTimeout(el._toastAutoTimer);
                el._toastAutoTimer = null;
            }

            el.classList.remove(...LEAVE_REMOVE);
            el.classList.add(...LEAVE_ADD);

            window.setTimeout(() => el.remove(), REMOVE_AFTER_MS);
        };

        const initToast = (el) => {
            if (!el || el.dataset.toastInited === '1') return;
            el.dataset.toastInited = '1';

            enter(el);

            const auto = parseInt(el.getAttribute('data-auto-dismiss') || '0', 10);
            if (Number.isFinite(auto) && auto > 0) {
                el._toastAutoTimer = window.setTimeout(() => leaveAndRemove(el), auto);
            }
        };

        document.querySelectorAll('[data-toast]').forEach(initToast);

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-dismiss-target]');
            if (!btn) return;

            const selector = btn.getAttribute('data-dismiss-target');
            if (!selector) return;

            const el = document.querySelector(selector);
            if (el) leaveAndRemove(el);
        });
    })();
</script>
