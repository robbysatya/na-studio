@props([
    'class' => '',
])

{{-- Identity motif from the logo wave (DESIGN.md §2): heading rule, used sparingly. --}}
<svg
    {{ $attributes->merge(['class' => 'h-3 w-24 text-brand ' . $class]) }}
    viewBox="0 0 96 12"
    fill="none"
    aria-hidden="true"
    focusable="false"
>
    <path
        d="M2 9c12 0 18-6 30-6s18 6 30 6 18-6 32-6"
        stroke="currentColor"
        stroke-width="2.5"
        stroke-linecap="round"
    />
</svg>
