@extends('layouts.public')

@section('title', 'Nos Sources — BEAUMIEL')
@section('meta_description', 'Découvrez les régions, plantes et périodes de récolte à l’origine des miels BEAUMIEL.')

@section('content')
<section class="relative overflow-hidden bg-[#203126] py-24 text-white sm:py-36">
    <img src="{{ asset('images/beaumiel-meadow-apiary.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-gradient-to-r from-[#102219]/95 via-[#102219]/78 to-[#102219]/25"></div>
    <div class="honeycomb-dense pointer-events-none absolute inset-y-0 right-0 w-1/2 opacity-25 [mask-image:linear-gradient(to_left,black,transparent)]"></div>
    <div class="public-container relative">
        <p class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[.3em] text-[#e8bd67]">
            <span class="hexagon inline-block size-3 bg-[#e8bd67]"></span> Provenance &amp; terroir
        </p>
        <h1 class="mt-5 max-w-4xl font-display text-5xl font-semibold leading-[.92] sm:text-8xl">Chaque miel a<br><span class="text-gold italic">son terroir.</span></h1>
        <div class="gold-rule mt-8 w-36"></div>
        <p class="mt-7 max-w-2xl text-base leading-8 text-white/70">Explorez les régions, plantes et périodes de récolte renseignées dans le catalogue BEAUMIEL.</p>
    </div>
</section>

<section class="bg-[#faf7ee] py-16 sm:py-28">
    <div class="public-container">
        @if ($sources->isEmpty())
            <div class="rounded-[2rem] border border-[#203126]/10 bg-white/50 px-6 py-20 text-center">
                <p class="font-display text-3xl">Aucune source publiée.</p>
                <p class="mt-3 text-sm text-[#6a756c]">Les origines actives apparaîtront ici.</p>
                <a href="{{ route('public.home') }}" class="mt-7 inline-flex rounded-full bg-[#203126] px-6 py-3 text-sm font-bold text-white">Retour à l’accueil</a>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-12">@foreach ($sources as $source)<div class="{{ $loop->iteration % 3 === 1 ? 'md:col-span-7' : 'md:col-span-5' }}"><x-public-source-card :source="$source" /></div>@endforeach</div>
            <div class="mt-12">{{ $sources->links() }}</div>
        @endif
    </div>
</section>
@endsection
