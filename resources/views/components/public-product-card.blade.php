@props(['product'])

@php
    $image = $product->images->sortByDesc('is_primary')->first()?->path;
    $firstFormat = $product->formats->first();
    $cartFormat = $product->formats->first(fn ($format) => $format->stockState() !== 'out');
    $states = $product->formats->map->stockState();
    $state = $states->contains('available') ? 'available' : ($states->contains('limited') ? 'limited' : 'out');
    $arabicLine = $product->description_ar
        ? Str::limit(trim(Str::before(strip_tags($product->description_ar), "\n")), 70)
        : null;
@endphp

<article class="group honey-card reveal flex flex-col overflow-hidden rounded-[1.75rem] border border-[#203126]/8 bg-[#fffdf8] shadow-[0_18px_40px_-32px_rgba(32,49,38,.45)]">
    <a href="{{ route('public.products.show', $product->publicSlug()) }}" class="public-focus block">
        <div class="relative aspect-[4/5] overflow-hidden bg-[#f6edd8]">
            @if ($image)
                <x-public-image :path="$image" :alt="'Pot de miel '.$product->name" fit="contain" class="editorial-image relative p-3" />
            @else
                <div class="honeycomb-dense pointer-events-none absolute inset-0 opacity-40"></div>
                <x-public-image :path="null" :alt="'Pot de miel '.$product->name" class="editorial-image relative" />
            @endif
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#1a1209]/25 to-transparent"></div>
            <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-4">
                <x-availability-badge :state="$state" />
                @if ($product->source)
                    <span class="rounded-full border border-[#efc66e]/40 bg-[#17271e]/80 px-3 py-1 text-[11px] font-semibold text-[#f6efdd] backdrop-blur">{{ $product->source->name }}</span>
                @endif
            </div>
        </div>
    </a>

    <div class="flex flex-1 flex-col px-5 pb-5 pt-5 sm:px-6">
        <a href="{{ route('public.products.show', $product->publicSlug()) }}" class="public-focus">
            <h3 class="font-display text-[1.55rem] font-semibold leading-tight transition group-hover:text-[#9a6219]">{{ $product->name }}</h3>
        </a>
        @if ($product->source)
            <p class="mt-2 flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[.14em] text-[#a76516]">
                <span class="hexagon inline-block size-2.5 bg-[#dca943]"></span>Source : {{ $product->source->name }}
            </p>
        @endif
        @if ($arabicLine)
            <p dir="rtl" lang="ar" class="mt-2 line-clamp-2 text-right text-sm leading-7 text-[#8e5814]">{{ $arabicLine }}</p>
        @endif
        @if ($product->description)
            <p class="mt-3 line-clamp-2 text-sm leading-6 text-[#667168]">{{ Str::limit(strip_tags($product->description), 90) }}</p>
        @endif

        <div class="mt-auto pt-5">
            <div class="gold-rule"></div>
            <div class="mt-4 flex items-end justify-between gap-3">
                <div>
                    <p class="text-[11px] uppercase tracking-[.12em] text-[#7d877e]">{{ $firstFormat?->label ?? 'Format à venir' }}</p>
                    @if ($firstFormat)
                        <p class="mt-1 font-display text-[1.85rem] font-semibold leading-none text-[#8e5814]">{{ number_format((float) $firstFormat->price, 2, ',', ' ') }} DH</p>
                    @endif
                </div>
                <span class="honeycomb-dense hexagon size-9 opacity-70" aria-hidden="true"></span>
            </div>
            @if ($cartFormat)
                <form method="POST" action="{{ route('public.cart.store') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="product_format_id" value="{{ $cartFormat->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button class="public-focus btn-honey flex w-full items-center justify-center gap-2 rounded-full px-5 py-3.5 text-[11px] font-bold uppercase tracking-[.12em] text-[#241a08]">Ajouter au panier</button>
                </form>
            @else
                <p class="mt-4 rounded-full bg-[#ead6ce] px-5 py-3 text-center text-[10px] font-bold uppercase tracking-[.1em] text-[#873c2f]">Actuellement indisponible</p>
            @endif
        </div>
    </div>
</article>
