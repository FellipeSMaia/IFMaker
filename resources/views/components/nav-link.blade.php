@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-lg bg-ifg-50 px-3 py-1.5 text-sm font-medium leading-5 text-ifg-700 transition-colors focus:outline-none'
            : 'inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-medium leading-5 text-gray-500 transition-colors hover:bg-gray-50 hover:text-ifg-700 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
