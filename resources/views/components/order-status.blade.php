@props(['status'])

@php
    $styles = [
        'nouvelle' => ['label' => 'Nouvelle', 'class' => 'bg-stone-100 text-stone-700 ring-stone-200'],
        'confirmee' => ['label' => 'Confirmée', 'class' => 'bg-amber-100 text-amber-800 ring-amber-200'],
        'en_preparation' => ['label' => 'En préparation', 'class' => 'bg-sky-100 text-sky-800 ring-sky-200'],
        'expediee' => ['label' => 'Expédiée', 'class' => 'bg-indigo-100 text-indigo-800 ring-indigo-200'],
        'livree' => ['label' => 'Livrée', 'class' => 'bg-emerald-100 text-emerald-800 ring-emerald-200'],
        'annulee' => ['label' => 'Annulée', 'class' => 'bg-red-100 text-red-800 ring-red-200'],
    ];
    $style = $styles[$status] ?? ['label' => ucfirst($status), 'class' => 'bg-stone-100 text-stone-700 ring-stone-200'];
@endphp

<span {{ $attributes->class("inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {$style['class']}") }}>
    {{ $style['label'] }}
</span>
