@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'w-full rounded-xl border border-gray-300 bg-white text-black placeholder-gray-500 shadow-sm focus:border-pink-500 focus:ring-pink-500',
    'style' => 'color:#000 !important;background-color:#fff !important;'
]) }}>
