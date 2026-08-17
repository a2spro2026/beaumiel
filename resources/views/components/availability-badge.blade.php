@props(['state'])

@php
    [$label, $classes] = match ($state) {
        'available' => ['Disponible', 'bg-[#dce8d8] text-[#285435] ring-[#285435]/15'],
        'limited' => ['Stock limité', 'bg-[#f3dfad] text-[#805714] ring-[#805714]/20'],
        default => ['Rupture', 'bg-[#ead6ce] text-[#873c2f] ring-[#873c2f]/15'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-[.08em] ring-1 backdrop-blur {$classes}"]) }}>
    {{ $label }}
</span>
