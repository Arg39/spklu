@props(['name', 'class' => ''])

@php
    $name = trim((string) $name);
@endphp

@switch($name)
    @case('eye')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>
    @break

    @case('eye-off')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M10.733 5.076A10.744 10.744 0 0 1 12 5c6.5 0 10 7 10 7a16.6 16.6 0 0 1-1.67 2.68"></path>
            <path d="M6.61 6.61A15.3 15.3 0 0 0 2 12s3.5 7 10 7a10.8 10.8 0 0 0 5.5-1.6"></path>
            <path d="M14.12 14.12a3 3 0 0 1-4.24-4.24"></path>
            <line x1="2" y1="2" x2="22" y2="22"></line>
        </svg>
    @break

    @case('check')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            width="36" height="36" viewBox="0 0 36 36">
            <path fill="currentColor" d="M13.72 27.69L3.29 17.27a1 1 0 0 1 1.41-1.41l9 9L31.29 7.29A1 1 0 0 1 32.7 8.7Z"
                class="clr-i-outline clr-i-outline-path-1" />
            <path fill="none" d="M0 0h36v36H0z" />
        </svg>
    @break

    @case('cross')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            width="15" height="15" viewBox="0 0 15 15">
            <path fill="currentColor"
                d="M12.225 2.082a.5.5 0 0 1 .693.694l-.064.078L8.207 7.5l4.647 4.647l.064.078a.5.5 0 0 1-.693.693l-.078-.064L7.5 8.207l-4.646 4.647a.5.5 0 1 1-.707-.707L6.793 7.5L2.147 2.854l-.065-.078a.5.5 0 0 1 .694-.694l.078.065L7.5 6.793l4.647-4.646z" />
        </svg>
    @break

    @case('warning')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            width="24" height="24" viewBox="0 0 24 24">
            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 6v8m.05 4v.1h-.1V18z" />
        </svg>
    @break

    @case('info')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            width="24" height="24" viewBox="0 0 24 24">
            <path fill="currentColor"
                d="M12 10a1 1 0 0 0-1 1v6a1 1 0 0 0 2 0v-6a1 1 0 0 0-1-1m0-4a1.25 1.25 0 1 0 1.25 1.25A1.25 1.25 0 0 0 12 6" />
        </svg>
    @break

    @case('menu')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
    @break

    {{-- Added icons --}}
    @case('home')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M3 11l9-8 9 8" />
            <path d="M9 22V12h6v10" />
        </svg>
    @break

    @case('layers')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round">
            <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
            <polyline points="2 17 12 22 22 17"></polyline>
            <polyline points="2 12 12 17 22 12"></polyline>
        </svg>
    @break

    @case('users')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}" xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
    @break

    @case('bolt')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M13 2L3 14h6l-2 8 10-12h-6l2-8z" />
        </svg>
    @break

    @case('chevron-down')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
    @break

    @case('dot')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor">
            <path d="M128 96a32 32 0 1 0 32 32a32 32 0 0 0-32-32m0 48a16 16 0 1 1 16-16a16 16 0 0 1-16 16" />
        </svg>
    @break

    @case('dashboard')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <path fill="currentColor"
                d="M14 9q-.425 0-.712-.288T13 8V4q0-.425.288-.712T14 3h6q.425 0 .713.288T21 4v4q0 .425-.288.713T20 9zM4 13q-.425 0-.712-.288T3 12V4q0-.425.288-.712T4 3h6q.425 0 .713.288T11 4v8q0 .425-.288.713T10 13zm10 8q-.425 0-.712-.288T13 20v-8q0-.425.288-.712T14 11h6q.425 0 .713.288T21 12v8q0 .425-.288.713T20 21zM4 21q-.425 0-.712-.288T3 20v-4q0-.425.288-.712T4 15h6q.425 0 .713.288T11 16v4q0 .425-.288.713T10 21z" />
        </svg>
    @break

    @case('analytic')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}"
            xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512">
            <path fill="currentColor"
                d="M450 128a46 46 0 0 0-44.11 59l-71.37 71.36a45.88 45.88 0 0 0-29 0l-52.91-52.91a46 46 0 1 0-89.12 0L75 293.88A46.08 46.08 0 1 0 106.11 325l87.37-87.36a45.85 45.85 0 0 0 29 0l52.92 52.92a46 46 0 1 0 89.12 0L437 218.12A46 46 0 1 0 450 128" />
        </svg>
    @break

    @case('solar:lightning-bold-duotone')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <defs>
                <path id="SVGcKETseSE" fill="currentColor"
                    d="M10.8 8h2.4c2.263 0 3.394 0 4.097.692C18 9.385 18 10.5 18 12.727v2.546c0 2.228 0 3.342-.703 4.035C16.594 20 15.463 20 13.2 20h-2.4c-2.263 0-3.394 0-4.097-.692C6 18.615 6 17.5 6 15.273v-2.546c0-2.228 0-3.342.703-4.035C7.406 8 8.537 8 10.8 8m1.8 4.45a.75.75 0 1 0-1.2-.9l-1.5 2a.75.75 0 0 0 .6 1.2H12l-.6.8a.75.75 0 1 0 1.2.9l1.5-2a.75.75 0 0 0-.6-1.2H12z" />
            </defs>
            <path fill="currentColor" fill-rule="evenodd"
                d="M12.5 19.25a.75.75 0 0 1 .75.75v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 1 .75-.75" clip-rule="evenodd"
                opacity="0.5" />
            <use href="#SVGcKETseSE" fill-rule="evenodd" clip-rule="evenodd" />
            <path fill="currentColor" d="M10.25 4.75A.75.75 0 0 1 11 4h2a.75.75 0 0 1 0 1.5h-2a.75.75 0 0 1-.75-.75" />
            <use href="#SVGcKETseSE" fill-rule="evenodd" clip-rule="evenodd" />
            <path fill="currentColor"
                d="M8.5 5.5c0-1.404 0-2.107.337-2.611a2 2 0 0 1 .552-.552C9.893 2 10.596 2 12 2s2.107 0 2.611.337a2 2 0 0 1 .552.552c.337.504.337 1.207.337 2.611v2.55C14.898 8 14.148 8 13.2 8h-2.4c-.948 0-1.697 0-2.3.05z"
                opacity="0.5" />
        </svg>
    @break

    @case('ph:stack-fill')
        <svg {{ $attributes->merge(['class' => $class]) }} data-icon="{{ $name }}"
            xmlns="http://www.w3.org/2000/svg" width="256" height="256" viewBox="0 0 256 256">
            <g fill="currentColor">
                <path d="m220 169.09l-92 53.65l-92-53.65a8 8 0 0 0-8 13.82l96 56a8 8 0 0 0 8.06 0l96-56a8 8 0 1 0-8.06-13.82" />
                <path d="m220 121.09l-92 53.65l-92-53.65a8 8 0 0 0-8 13.82l96 56a8 8 0 0 0 8.06 0l96-56a8 8 0 1 0-8.06-13.82" />
                <path
                    d="m28 86.91l96 56a8 8 0 0 0 8.06 0l96-56a8 8 0 0 0 0-13.82l-96-56a8 8 0 0 0-8.06 0l-96 56a8 8 0 0 0 0 13.82" />
            </g>
        </svg>
    @break

    @default
        {{-- Unknown icon name --}}
@endswitch
