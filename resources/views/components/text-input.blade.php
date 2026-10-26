@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'form-input disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500']) }}>
