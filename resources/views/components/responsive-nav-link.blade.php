@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg bg-ifg-50 px-3 py-2 text-start text-sm font-medium text-ifg-700 transition-colors focus:outline-none'
            : 'block w-full rounded-lg px-3 py-2 text-start text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50 hover:text-ifg-700 focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
