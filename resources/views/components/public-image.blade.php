@props(['path' => null, 'alt' => '', 'loading' => 'lazy', 'fit' => 'cover'])

@php
    $fitClass = $fit === 'contain' ? 'object-contain' : 'object-cover';
@endphp

@if ($path)
    <img src="{{ Storage::url($path) }}" alt="{{ $alt }}" loading="{{ $loading }}" {{ $attributes->merge(['class' => "h-full w-full {$fitClass}"]) }}>
@else
    <div role="img" aria-label="{{ $alt ?: 'Image non disponible' }}" {{ $attributes->merge(['class' => 'honey-grid flex h-full w-full items-center justify-center overflow-hidden']) }}>
        <svg aria-hidden="true" class="h-1/3 w-1/3 max-w-28 text-[#fff3cf]/80" fill="none" viewBox="0 0 100 100">
            <path stroke="currentColor" stroke-width="2" d="M50 12 68 22v21L50 53 32 43V22l18-10Zm0 41 18 10v21L50 94 32 84V63l18-10ZM32 43 14 53v21l18 10m36-41 18 10v21L68 84"/>
            <path fill="currentColor" d="M51 26c8 10 11 15 11 21a12 12 0 1 1-24 0c0-6 4-12 13-21Z"/>
        </svg>
    </div>
@endif
