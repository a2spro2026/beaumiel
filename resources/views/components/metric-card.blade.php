@props(['label', 'value', 'hint' => null, 'tone' => 'light'])

@php
    $tones = [
        'light' => 'border-[#e3dccb] bg-white text-[#203026]',
        'honey' => 'border-[#dfb45d] bg-[#f6dfad] text-[#3f2d0a]',
        'dark' => 'border-[#24382a] bg-[#1c2d22] text-[#fff7e5]',
    ];
@endphp

<article {{ $attributes->class("rounded-2xl border p-5 shadow-sm {$tones[$tone]}") }}>
    <p class="text-xs font-semibold uppercase tracking-[0.14em] opacity-60">{{ $label }}</p>
    <p class="mt-3 font-['Fraunces'] text-3xl font-bold">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-xs opacity-60">{{ $hint }}</p>
    @endif
</article>
