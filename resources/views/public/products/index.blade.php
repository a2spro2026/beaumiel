@extends('layouts.public')

@section('title', 'Nos Miels — Catalogue BEAUMIEL')
@section('meta_description', 'Explorez les miels BEAUMIEL, leurs origines, formats, prix et disponibilités réelles.')

@section('content')
<section class="relative isolate overflow-hidden bg-[#203126] py-24 text-white sm:py-32">
    <img src="{{ asset('images/beaumiel-hero-honey-bowl.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-gradient-to-r from-[#1a1209]/95 via-[#1a1209]/78 to-[#1a1209]/40"></div>
    <div class="honeycomb-dense pointer-events-none absolute inset-y-0 right-0 w-1/2 opacity-25 [mask-image:linear-gradient(to_left,black,transparent)]"></div>
    <div class="public-container relative">
        <p class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[.3em] text-[#e8bd67]">
            <span class="hexagon inline-block size-3 bg-[#e8bd67]"></span> Catalogue BEAUMIEL · Nos Miels
        </p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl font-semibold leading-[.92] sm:text-8xl">Des miels façonnés<br><span class="text-gold italic">par leur origine.</span></h1>
        <div class="gold-rule mt-8 w-36"></div>
        <p class="mt-7 max-w-2xl text-base leading-8 text-white/70">Les prix, formats et disponibilités affichés proviennent directement du catalogue administré.</p>
    </div>
</section>

<section class="relative bg-[#faf7ee] py-12 sm:py-24">
    <div class="honeycomb-outline pointer-events-none absolute inset-x-0 top-0 h-64 opacity-40 [mask-image:linear-gradient(to_bottom,black,transparent)]"></div>
    <div class="public-container relative">
        <form method="GET" class="reveal grid gap-3 rounded-[1.5rem] border border-[#203126]/10 bg-[#fffdf7] p-4 md:grid-cols-[1.5fr_1fr_1fr_auto] md:p-5" aria-label="Filtres du catalogue">
            <label class="sr-only" for="search">Rechercher</label>
            <input id="search" name="search" value="{{ request('search') }}" placeholder="Rechercher un miel ou une origine" class="rounded-full border border-[#203126]/15 bg-transparent px-5 py-3 text-sm outline-none transition focus:border-[#a76516]">
            <label class="sr-only" for="source">Source</label>
            <select id="source" name="source" class="rounded-full border border-[#203126]/15 bg-transparent px-5 py-3 text-sm outline-none">
                <option value="">Toutes les sources</option>
                @foreach ($sources as $source)<option value="{{ $source->id }}" @selected((string) request('source') === (string) $source->id)>{{ $source->name }}</option>@endforeach
            </select>
            <label class="sr-only" for="availability">Disponibilité</label>
            <select id="availability" name="availability" class="rounded-full border border-[#203126]/15 bg-transparent px-5 py-3 text-sm outline-none">
                <option value="">Toutes disponibilités</option>
                <option value="available" @selected(request('availability') === 'available')>Disponible</option>
                <option value="limited" @selected(request('availability') === 'limited')>Stock limité</option>
                <option value="out" @selected(request('availability') === 'out')>Rupture</option>
            </select>
            <button class="public-focus btn-honey rounded-full px-7 py-3 text-xs font-bold uppercase tracking-[.1em] text-[#241a08]">Filtrer</button>
        </form>

        <div class="mt-8 flex items-center justify-between text-sm">
            <p class="text-[#657168]">{{ $products->total() }} miel(s) publié(s)</p>
            @if (request()->hasAny(['search', 'source', 'availability']))<a href="{{ route('public.products.index') }}" class="font-bold text-[#8e5814]">Effacer les filtres</a>@endif
        </div>

        @if ($products->isEmpty())
            <div class="mt-10 rounded-[2rem] border border-[#203126]/10 bg-white/50 px-6 py-20 text-center">
                <p class="font-display text-3xl">Aucun miel trouvé.</p>
                <p class="mt-3 text-sm text-[#6a756c]">Essayez de modifier les filtres du catalogue.</p>
                <a href="{{ route('public.products.index') }}" class="mt-7 inline-flex rounded-full bg-[#203126] px-6 py-3 text-sm font-bold text-white">Voir tous les miels</a>
            </div>
        @else
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">@foreach ($products as $product)<x-public-product-card :product="$product" />@endforeach</div>
            <div class="mt-12">{{ $products->links() }}</div>
        @endif
    </div>
</section>
@endsection
