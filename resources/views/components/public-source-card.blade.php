@props(['source'])

<article class="group honey-card reveal relative min-h-[30rem] overflow-hidden rounded-[2rem] border border-[#dca943]/15 bg-[#203126] text-white">
    <x-public-image :path="$source->image_path" :alt="'Origine '.$source->name" class="editorial-image absolute inset-0" />
    <div class="absolute inset-0 bg-gradient-to-t from-[#102219]/95 via-[#102219]/30 to-transparent"></div>
    <div class="honeycomb-dense pointer-events-none absolute inset-x-0 top-0 h-40 opacity-25 [mask-image:linear-gradient(to_bottom,black,transparent)]"></div>
    <a href="{{ route('public.sources.show', $source->publicSlug()) }}" class="public-focus absolute inset-0 flex flex-col justify-end p-6 sm:p-9">
        <p class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[.25em] text-[#f1c66e]">
            <span class="hexagon inline-block size-2.5 bg-[#f1c66e]"></span>{{ $source->region ?: 'Terroir sélectionné' }}
        </p>
        <h3 class="mt-2 font-display text-4xl font-semibold">{{ $source->name }}</h3>
        @if ($source->plant)<p class="mt-2 text-sm text-white/75">{{ $source->plant }}</p>@endif
        @if ($source->description)<p class="mt-3 line-clamp-2 max-w-md text-sm leading-6 text-white/70">{{ Str::limit(strip_tags($source->description), 130) }}</p>@endif
        <div class="mt-6 gold-rule"></div>
        <div class="mt-4 flex items-center justify-between text-xs font-bold uppercase tracking-[.1em]">
            <span>{{ $source->public_products_count ?? $source->products->count() }} miel(s)</span>
            <span class="inline-flex items-center gap-2 text-[#f1c66e]">Découvrir <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span></span>
        </div>
    </a>
</article>
