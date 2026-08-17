@extends('layouts.public')

@section('title', $product->name.' — BEAUMIEL')
@section('meta_description', Str::limit(strip_tags($product->description_ar ?: $product->description ?: 'Découvrez ce miel BEAUMIEL, ses formats et sa disponibilité.'), 155))

@php
    $primaryImage = $product->images->sortByDesc('is_primary')->first();
    $defaultFormat = $product->formats->first(fn ($format) => $format->stockState() !== 'out') ?? $product->formats->first();
    $firstFormat = $product->formats->firstWhere('id', (int) old('product_format_id')) ?? $defaultFormat;
    $firstState = $firstFormat?->stockState() ?? 'out';
@endphp

@section('content')
<section class="border-b border-[#203126]/10 bg-[#f3ecdd] py-5">
    <div class="public-container flex flex-wrap items-center gap-2 text-xs text-[#6e796f]">
        <a href="{{ route('public.home') }}" class="hover:text-[#8e5814]">Accueil</a><span>/</span>
        <a href="{{ route('public.products.index') }}" class="hover:text-[#8e5814]">Nos Miels</a><span>/</span>
        <span class="text-[#203126]">{{ $product->name }}</span>
    </div>
</section>

<section class="bg-[#faf7ee] py-10 sm:py-20">
    <div class="public-container grid gap-10 lg:grid-cols-[1.05fr_.95fr] lg:gap-16">
        <div class="reveal lg:sticky lg:top-28 lg:self-start">
            <div class="group relative aspect-[4/5] overflow-hidden rounded-[2rem] bg-[#f6edd8] ring-1 ring-[#dca943]/25 sm:rounded-[2.5rem]">
                @if ($primaryImage)
                    <img id="main-product-image" src="{{ Storage::url($primaryImage->path) }}" alt="Miel {{ $product->name }}" class="editorial-image relative h-full w-full object-contain p-4">
                @else
                    <x-public-image :path="null" :alt="'Miel '.$product->name" class="relative h-full w-full" />
                @endif
                <div class="absolute left-5 top-5"><x-availability-badge :state="$firstState" id="format-state-badge" /></div>
            </div>
            @if ($product->images->count() > 1)
                <div class="mt-4 grid grid-cols-4 gap-3" aria-label="Galerie du produit">
                    @foreach ($product->images as $image)
                        <button type="button" class="product-thumbnail aspect-square overflow-hidden rounded-xl border-2 {{ $loop->first ? 'border-[#a76516]' : 'border-transparent' }}" data-src="{{ Storage::url($image->path) }}">
                            <img src="{{ Storage::url($image->path) }}" alt="Vue {{ $loop->iteration }} de {{ $product->name }}" loading="lazy" class="h-full w-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="reveal lg:pt-6">
            <a href="{{ route('public.sources.show', $product->source->publicSlug()) }}" class="inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-[.25em] text-[#a76516]">
                <span class="hexagon inline-block size-2.5 bg-[#dca943]"></span>{{ $product->source->name }}{{ $product->source->region ? ' · '.$product->source->region : '' }}
            </a>
            <h1 class="mt-4 font-display text-5xl font-semibold leading-[.92] sm:text-7xl">{{ $product->name }}</h1>
            <div class="gold-rule mt-6 w-24"></div>

            @if ($product->description_ar)
                <div class="mt-8 rounded-[1.5rem] border border-[#dca943]/25 bg-[#eee6d6] p-6 sm:p-7">
                    <p dir="rtl" lang="ar" class="text-right text-base leading-9 text-[#435047]">{{ $product->description_ar }}</p>
                </div>
            @endif
            @if ($product->description)
                <p class="mt-7 whitespace-pre-line text-sm leading-7 text-[#667168]">{{ $product->description }}</p>
            @endif

            <form method="POST" action="{{ route('public.cart.store') }}" class="mt-9">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="flex items-end justify-between">
                    <div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#667168]">Choisir un format</p><p class="mt-1 text-xs text-[#8a938c]">Prix et stock vérifiés lors de l’ajout</p></div>
                    @if ($firstFormat)<p id="selected-price" class="font-display text-3xl font-semibold text-[#8e5814]">{{ number_format((float) $firstFormat->price, 2, ',', ' ') }} DH</p>@endif
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-2" id="format-options">
                    @foreach ($product->formats as $format)
                        @php($state = $format->stockState())
                        <label class="format-option cursor-pointer rounded-2xl border p-4 text-left transition {{ $firstFormat?->id === $format->id ? 'border-[#a76516] bg-[#f3e5c8]' : 'border-[#203126]/15 hover:border-[#a76516]/60' }}"
                            data-price="{{ number_format((float) $format->price, 2, ',', ' ') }} DH"
                            data-state="{{ $state }}"
                            data-state-label="{{ $state === 'available' ? 'Disponible' : ($state === 'limited' ? 'Stock limité' : 'Rupture') }}">
                            <input type="radio" name="product_format_id" value="{{ $format->id }}" class="sr-only" @checked($firstFormat?->id === $format->id)>
                            <span class="flex items-center justify-between gap-3"><strong>{{ $format->label }}</strong><span>{{ number_format((float) $format->price, 2, ',', ' ') }} DH</span></span>
                            <span class="mt-2 block text-xs {{ $state === 'out' ? 'text-[#873c2f]' : 'text-[#677269]' }}">{{ $state === 'available' ? 'Disponible' : ($state === 'limited' ? 'Stock limité' : 'Rupture de stock') }}</span>
                        </label>
                    @endforeach
                </div>
                @error('product_format_id')<p class="mt-3 text-sm font-semibold text-[#873c2f]">{{ $message }}</p>@enderror
                @error('product_id')<p class="mt-3 text-sm font-semibold text-[#873c2f]">{{ $message }}</p>@enderror
                @error('quantity')<p class="mt-3 text-sm font-semibold text-[#873c2f]">{{ $message }}</p>@enderror

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <div class="flex h-14 items-center justify-between rounded-full border border-[#203126]/20 bg-[#fffdf7] px-2 sm:w-40">
                        <button type="button" class="quantity-decrease grid size-10 place-items-center rounded-full text-xl transition hover:bg-[#eee6d6]" aria-label="Réduire la quantité">−</button>
                        <input id="product-quantity" name="quantity" type="number" min="1" max="99" value="{{ old('quantity', 1) }}" inputmode="numeric" class="w-12 bg-transparent text-center text-sm font-bold outline-none">
                        <button type="button" class="quantity-increase grid size-10 place-items-center rounded-full text-xl transition hover:bg-[#eee6d6]" aria-label="Augmenter la quantité">+</button>
                    </div>
                    <button type="submit" class="public-focus btn-honey h-14 flex-1 rounded-full px-7 text-xs font-bold uppercase tracking-[.1em] text-[#241a08]">Ajouter au panier</button>
                </div>
            </form>

            <div class="mt-8 grid grid-cols-2 gap-3 border-t border-[#203126]/10 pt-6 text-sm">
                <div><p class="text-xs text-[#7d887f]">Origine</p><p class="mt-1 font-semibold">{{ $product->source->region ?: $product->source->name }}</p></div>
                <div><p class="text-xs text-[#7d887f]">Fleur / plante</p><p class="mt-1 font-semibold">{{ $product->source->plant ?: 'Non renseignée' }}</p></div>
            </div>
        </div>
    </div>
</section>

@if ($product->source->characteristics)
<section class="bg-[#203126] py-16 text-white sm:py-24">
    <div class="public-container reveal grid gap-8 lg:grid-cols-[.6fr_1.4fr]">
        <div><p class="text-[10px] font-bold uppercase tracking-[.25em] text-[#e6b655]">Caractéristiques de l’origine</p><h2 class="mt-4 font-display text-3xl font-semibold">{{ $product->source->name }}</h2></div>
        <p class="whitespace-pre-line text-base leading-8 text-white/70">{{ $product->source->characteristics }}</p>
    </div>
</section>
@endif

@if ($relatedProducts->isNotEmpty())
<section class="bg-[#eee6d6] py-16 sm:py-24">
    <div class="public-container">
        <div class="reveal flex items-end justify-between gap-5"><div><p class="text-[10px] font-bold uppercase tracking-[.25em] text-[#a76516]">Même origine</p><h2 class="mt-4 font-display text-4xl font-semibold">À découvrir également</h2></div><a href="{{ route('public.products.index', ['source' => $product->source_id]) }}" class="hidden text-sm font-bold text-[#8e5814] sm:block">Voir tout →</a></div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach ($relatedProducts as $related)<x-public-product-card :product="$related" />@endforeach</div>
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
(() => {
    const mainImage = document.getElementById('main-product-image');
    document.querySelectorAll('.product-thumbnail').forEach(button => button.addEventListener('click', () => {
        if (mainImage) mainImage.src = button.dataset.src;
        document.querySelectorAll('.product-thumbnail').forEach(item => item.classList.replace('border-[#a76516]', 'border-transparent'));
        button.classList.replace('border-transparent', 'border-[#a76516]');
    }));

    const price = document.getElementById('selected-price');
    const badge = document.getElementById('format-state-badge');
    document.querySelectorAll('.format-option').forEach(button => button.addEventListener('click', () => {
        document.querySelectorAll('.format-option').forEach(item => {
            item.classList.remove('border-[#a76516]', 'bg-[#f3e5c8]');
            item.classList.add('border-[#203126]/15');
        });
        button.classList.remove('border-[#203126]/15');
        button.classList.add('border-[#a76516]', 'bg-[#f3e5c8]');
        if (price) price.textContent = button.dataset.price;
        if (badge) {
            const tones = {
                available: ['bg-[#dce8d8]', 'text-[#285435]'],
                limited: ['bg-[#f3dfad]', 'text-[#805714]'],
                out: ['bg-[#ead6ce]', 'text-[#873c2f]']
            };
            badge.classList.remove('bg-[#dce8d8]', 'text-[#285435]', 'bg-[#f3dfad]', 'text-[#805714]', 'bg-[#ead6ce]', 'text-[#873c2f]');
            badge.classList.add(...tones[button.dataset.state]);
            badge.textContent = button.dataset.stateLabel;
        }
    }));

    const quantity = document.getElementById('product-quantity');
    document.querySelector('.quantity-decrease')?.addEventListener('click', () => {
        quantity.value = Math.max(1, Number(quantity.value || 1) - 1);
    });
    document.querySelector('.quantity-increase')?.addEventListener('click', () => {
        quantity.value = Math.min(99, Number(quantity.value || 1) + 1);
    });
})();
</script>
@endpush
