@props(['name', 'class' => ''])

@php
    $name = trim((string) $name);
@endphp

@switch($name)
    @case('eye')
        <svg {{ $attributes->merge(['class' => $class]) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>
    @break

    @case('eye-off')
        <svg {{ $attributes->merge(['class' => $class]) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10.733 5.076A10.744 10.744 0 0 1 12 5c6.5 0 10 7 10 7a16.6 16.6 0 0 1-1.67 2.68"></path>
            <path d="M6.61 6.61A15.3 15.3 0 0 0 2 12s3.5 7 10 7a10.8 10.8 0 0 0 5.5-1.6"></path>
            <path d="M14.12 14.12a3 3 0 0 1-4.24-4.24"></path>
            <line x1="2" y1="2" x2="22" y2="22"></line>
        </svg>
    @break

    @default
        {{-- Unknown icon name: render nothing (or you can render a placeholder) --}}
@endswitch
