@props(['active'])
@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#1D4ED8] text-start text-base font-medium text-[#1D4ED8] bg-blue-50 focus:outline-none transition'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#64748B] hover:text-[#1E293B] hover:bg-[#F4F7FA] hover:border-[#D9E2EC] focus:outline-none transition';
@endphp
<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
