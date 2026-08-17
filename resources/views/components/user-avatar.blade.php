@props([
    'name' => '',
    'size' => 'md',
    'tone' => 'dark',
])

@php
    $src = file_exists(public_path('images/admin-avatar.jpg'))
        ? asset('images/admin-avatar.jpg')
        : null;
    $initials = collect(explode(' ', $name))->filter()->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $sizes = [
        'sm' => 'size-9',
        'md' => 'size-10',
        'lg' => 'size-16',
        'xl' => 'size-28',
    ];
    $box = $sizes[$size] ?? $sizes['md'];
    $offset = $tone === 'light' ? 'ring-offset-[#faf8f2]' : 'ring-offset-[#24251f]';
@endphp

@if ($src)
    <img src="{{ $src }}" alt="{{ $name }}" {{ $attributes->merge(['class' => "{$box} shrink-0 rounded-full object-cover object-[50%_18%] ring-2 ring-[#d9a441] ring-offset-2 {$offset}"]) }}>
@else
    <span {{ $attributes->merge(['class' => "{$box} flex shrink-0 items-center justify-center rounded-full bg-[#d9a441] text-xs font-bold text-[#24251f]"]) }}>{{ $initials }}</span>
@endif
