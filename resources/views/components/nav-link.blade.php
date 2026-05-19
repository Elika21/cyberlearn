@props(['active'])
@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#1D4ED8] text-sm font-medium leading-5 text-[#1E293B] focus:outline-none transition'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#64748B] hover:text-[#1E293B] hover:border-[#D9E2EC] focus:outline-none transition';
@endphp
<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
