@extends('layouts.public')

@section('title', $source->name.' — Origines BEAUMIEL')
@section('meta_description', Str::limit(strip_tags($source->description ?: 'Découvrez cette origine et les miels BEAUMIEL qui lui sont associés.'), 155))

@section('content')
<section class="relative min-h-[72svh] overflow-hidden bg-[#203126] text-white">
    <x-public-image :path="$source->image_path" :alt="'Origine '.$source->name" loading="eager" class="absolute inset-0" />
    <div class="absolute inset-0 bg-gradient-to-r from-[#142219]/95 via-[#142219]/65 to-[#142219]/20"></div>
    <div class="public-container relative flex min-h-[72svh] items-end py-16 sm:py-20">
        <div class="max-w-3xl">
            <a href="{{ route('public.sources.index') }}" class="mb-8 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.18em] text-[#efc66e]">← Toutes les sources</a>
            <p class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[.3em] text-[#efc66e]">
                <span class="hexagon inline-block size-3 bg-[#efc66e]"></span>{{ $source->region ?: 'Origine sélectionnée' }}
            </p>
            <h1 class="mt-4 font-display text-5xl font-semibold leading-none sm:text-8xl">{{ $source->name }}</h1>
            <div class="gold-rule mt-6 w-32"></div>
            @if ($source->plant)<p class="mt-6 text-lg text-white/80">{{ $source->plant }}</p>@endif
        </div>
    </div>
</section>

<section class="bg-[#faf7ee] py-16 sm:py-24">
    <div class="public-container grid gap-12 lg:grid-cols-[1.4fr_.6fr]">
        <div class="reveal">
            <p class="text-[10px] font-bold uppercase tracking-[.28em] text-[#a76516]">L’origine</p>
            <h2 class="mt-4 font-display text-4xl font-semibold sm:text-5xl">Une provenance à découvrir.</h2>
            <p class="mt-7 whitespace-pre-line text-base leading-8 text-[#536057]">{{ $source->description ?: 'La présentation détaillée de cette origine sera prochainement complétée.' }}</p>
            @if ($source->characteristics)
                <div class="mt-10 border-l-2 border-[#dba844] pl-6">
                    <h3 class="font-display text-2xl font-semibold">Caractéristiques</h3>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-[#667168]">{{ $source->characteristics }}</p>
                </div>
            @endif
        </div>
        <aside class="reveal relative overflow-hidden rounded-[1.75rem] border border-[#dca943]/25 bg-[#e9dfcc] p-7 sm:p-9">
            <div class="honeycomb-outline pointer-events-none absolute inset-0 opacity-60"></div>
            <p class="relative text-[10px] font-bold uppercase tracking-[.22em] text-[#946019]">Repères</p>
            <dl class="relative mt-6 divide-y divide-[#203126]/10">
                <div class="py-4"><dt class="text-xs text-[#6a756c]">Région</dt><dd class="mt-1 font-display text-xl font-semibold">{{ $source->region ?: 'Non renseignée' }}</dd></div>
                <div class="py-4"><dt class="text-xs text-[#6a756c]">Plante / fleur</dt><dd class="mt-1 font-display text-xl font-semibold">{{ $source->plant ?: 'Non renseignée' }}</dd></div>
                <div class="py-4"><dt class="text-xs text-[#6a756c]">Période de récolte</dt><dd class="mt-1 font-display text-xl font-semibold">{{ $source->harvest_period ?: 'Non renseignée' }}</dd></div>
            </dl>
        </aside>
    </div>
</section>

<section class="bg-[#eee6d6] py-16 sm:py-24">
    <div class="public-container">
        <div class="reveal flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div><p class="text-[10px] font-bold uppercase tracking-[.28em] text-[#a76516]">La sélection</p><h2 class="mt-4 font-display text-4xl font-semibold sm:text-5xl">Miels de cette source</h2></div>
            <a href="{{ route('public.products.index', ['source' => $source->id]) }}" class="text-sm font-bold text-[#8e5814]">Voir dans le catalogue →</a>
        </div>
        @if ($source->products->isEmpty())
            <div class="mt-10 rounded-[2rem] border border-[#203126]/10 bg-[#f7f3e9] px-6 py-16 text-center"><p class="font-display text-2xl">Aucun miel publié pour cette origine.</p></div>
        @else
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach ($source->products as $product)<x-public-product-card :product="$product" />@endforeach</div>
        @endif
    </div>
</section>
@endsection
