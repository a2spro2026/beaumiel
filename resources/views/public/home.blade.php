@extends('layouts.public')

@section('title', 'BEAUMIEL — Miels, origines et terroirs')
@section('meta_description', 'Découvrez l’univers BEAUMIEL, ses sources, ses miels et leurs formats disponibles.')

@section('content')
<section class="relative isolate min-h-[100svh] overflow-hidden bg-[#1c140c] text-[#fffdf4]">
    <img src="{{ asset('images/beaumiel-bee-pollen.jpg') }}" alt="Abeille butinant le cœur d’une fleur jaune en pleine lumière" width="547" height="365" loading="eager" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover object-[62%_38%] sm:object-[58%_42%]">
    <div class="absolute inset-0 bg-[#a86a1a]/30 mix-blend-multiply"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#1a1209]/94 via-[#1a1209]/58 to-transparent"></div>
    <div class="absolute inset-0 deep-vignette"></div>
    <div class="honeycomb-dense pointer-events-none absolute inset-y-0 right-0 w-1/2 opacity-30 [mask-image:linear-gradient(to_left,black,transparent)]"></div>
    <div class="gold-dust pointer-events-none absolute inset-0 opacity-30"></div>

    <div class="public-container relative z-10 flex min-h-[100svh] items-end pb-24 pt-28 sm:items-center sm:py-36">
        <div class="max-w-2xl">
            <p class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[.28em] text-[#efc66e] sm:text-xs">
                <span class="hexagon inline-block size-4 bg-[#e4ad41]"></span>
                BEAUMIEL • Miels • Origines • Terroirs
            </p>
            <h1 class="mt-6 font-display text-[clamp(3.1rem,7.4vw,7.2rem)] font-semibold leading-[.86] tracking-[-.04em]">Le goût pur<br><span class="text-gold italic">de la nature.</span></h1>
            <div class="gold-rule mt-8 w-40"></div>
            <p class="mt-7 max-w-xl text-base leading-8 text-[#f3ead8] sm:text-xl sm:leading-9">De la ruche à votre table,<br>le goût authentique de la nature.</p>
            <p dir="rtl" lang="ar" class="mt-4 max-w-xl text-right text-lg leading-9 text-[#f0d7a0] sm:text-2xl">من خلية النحل إلى مائدتكم،<br>مذاق الطبيعة الأصيل.</p>
            <p class="mt-6 max-w-xl text-sm leading-7 text-[#e8dcc6] sm:text-base sm:leading-8">Découvrez des miels sélectionnés avec soin, issus de leurs fleurs, de leurs terroirs et du savoir-faire qui leur donne leur caractère.</p>
            <p dir="rtl" lang="ar" class="mt-3 max-w-xl text-right text-sm leading-8 text-[#e4d3b4]">اكتشفوا أجود أنواع العسل المختارة بعناية، من أزهارها ومناطقها الأصلية، وبخبرة تمنح كل نوع مذاقه المميز.</p>
            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                <a href="#miels" class="public-focus btn-honey inline-flex items-center justify-center gap-2 rounded-full px-8 py-4 text-xs font-bold uppercase tracking-[.1em] text-[#241a08]">Découvrir nos miels <span aria-hidden="true">→</span></a>
                <a href="#sources" class="public-focus inline-flex items-center justify-center rounded-full border border-white/35 bg-white/5 px-8 py-4 text-xs font-bold uppercase tracking-[.1em] backdrop-blur transition hover:-translate-y-1 hover:border-[#efc66e] hover:bg-white/10 hover:text-[#efc66e]">Explorer nos sources</a>
            </div>
        </div>
    </div>

    <svg class="absolute inset-x-0 bottom-0 z-10 h-[52px] w-full text-[#faf7ee] sm:h-[86px]" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true" fill="currentColor">
        <path d="M0 66c96 14 168-6 264-6s150 20 246 20 168-22 264-22 150 18 246 18 156-18 240-24-12 38-12 38H0Z"/>
        <path d="M0 78h1440v12H0z"/>
    </svg>
</section>

<section class="relative overflow-hidden border-b border-[#203126]/10 bg-[#faf7ee]">
    <div class="honeycomb-outline pointer-events-none absolute inset-0 opacity-50"></div>
    <div class="public-container relative py-12 sm:py-16">
        <p class="text-center font-display text-2xl italic text-[#7a5418] sm:text-4xl">Chaque pot commence par une histoire.</p>
        <div class="mt-8 flex flex-wrap items-center justify-center gap-x-8 gap-y-4 sm:gap-x-14">
            @foreach (['100 % naturel', 'Origine tracée', 'Récolte artisanale', 'Sans additifs'] as $claim)
                <span class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[.22em] text-[#8e5814] sm:text-[11px]">
                    <span class="hexagon inline-block size-3 bg-[#dca943]"></span>{{ $claim }}
                </span>
            @endforeach
        </div>
    </div>
</section>

<section id="miels" class="relative overflow-hidden bg-[#f4ecdc] py-20 sm:py-32">
    <div class="honeycomb-dense pointer-events-none absolute inset-x-0 top-0 h-72 opacity-30 [mask-image:linear-gradient(to_bottom,black,transparent)]"></div>
    <div class="pointer-events-none absolute -left-24 top-1/3 size-72 rounded-full bg-[#dca943]/15 blur-3xl"></div>
    <div class="public-container relative">
        <div class="reveal mx-auto max-w-3xl text-center">
            <p class="flex items-center justify-center gap-3 text-[10px] font-bold uppercase tracking-[.28em] text-[#a76516]">
                <span class="hexagon inline-block size-3 bg-[#dca943]"></span> Notre collection · Nos Miels
            </p>
            <h2 class="mt-4 font-display text-4xl font-semibold leading-none sm:text-7xl">Nos miels<br><span class="text-gold italic">d’exception.</span></h2>
            <div class="gold-rule mx-auto mt-7 w-32"></div>
            <p class="mx-auto mt-6 max-w-2xl text-sm leading-7 text-[#5f6b62]">Découvrez une sélection de miels aux caractères uniques, façonnés par leurs fleurs et leurs terroirs.</p>
        </div>

        @if ($products->isEmpty())
            <div class="mt-12 rounded-[2rem] border border-[#203126]/10 bg-[#fffdf7] px-6 py-16 text-center">
                <p class="font-display text-2xl">La sélection arrive bientôt.</p>
                <p class="mt-2 text-sm text-[#6d786f]">Aucun miel n’est actuellement publié.</p>
            </div>
        @else
            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">@foreach ($products as $product)<x-public-product-card :product="$product" />@endforeach</div>
            <div class="mt-14 text-center">
                <a href="{{ route('public.products.index') }}" class="public-focus inline-flex items-center gap-3 rounded-full bg-[#203126] px-8 py-4 text-xs font-bold uppercase tracking-[.1em] text-[#f7f3e9] shadow-[0_20px_45px_-24px_rgba(32,49,38,.85)] transition hover:-translate-y-1 hover:bg-[#a76516]">Voir toute la collection <span aria-hidden="true">→</span></a>
            </div>
        @endif
    </div>
</section>

<section id="sources" class="relative bg-[#faf7ee] py-20 sm:py-32">
    <div class="pointer-events-none absolute -right-24 top-24 size-80 rounded-full bg-[#dca943]/12 blur-3xl"></div>
    <div class="public-container relative">
        <div class="reveal flex flex-col justify-between gap-7 md:flex-row md:items-end">
            <div>
                <p class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[.28em] text-[#a76516]">
                    <span class="hexagon inline-block size-3 bg-[#dca943]"></span> Nos Sources · Nos Terroirs
                </p>
                <h2 class="mt-4 max-w-4xl font-display text-4xl font-semibold leading-none sm:text-7xl">Chaque miel a<br><span class="text-gold italic">son terroir.</span></h2>
            </div>
            <div class="max-w-md">
                <p class="text-sm leading-7 text-[#617067]">Régions, plantes et périodes de récolte composent l’identité de chaque origine.</p>
                <a href="{{ route('public.sources.index') }}" class="public-focus group mt-5 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.12em] text-[#8e5814]">Explorer toutes les sources <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span></a>
            </div>
        </div>
        @if ($sources->isEmpty())
            <div class="mt-12 rounded-[2rem] border border-[#203126]/10 bg-[#f7f3e9] px-6 py-16 text-center"><p class="font-display text-2xl">Nos origines sont en préparation.</p><p class="mt-2 text-sm text-[#6d786f]">Les sources actives apparaîtront ici dès leur publication.</p></div>
        @else
            <div class="mt-14 grid gap-6 md:grid-cols-12">
                @foreach ($sources as $source)
                    <div class="{{ $loop->first ? 'md:col-span-7' : 'md:col-span-5' }} {{ $loop->iteration > 2 ? 'md:col-span-6' : '' }}"><x-public-source-card :source="$source" /></div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section id="bee-world" class="relative min-h-[78svh] overflow-hidden bg-[#17271e] text-white">
    <img src="{{ asset('images/beaumiel-bee-pollen.jpg') }}" alt="Abeille butinant le cœur d’une fleur jaune en pleine lumière" width="547" height="365" loading="lazy" class="absolute inset-0 h-full w-full object-cover object-[58%_42%]">
    <div class="absolute inset-0 bg-gradient-to-r from-[#102219]/95 via-[#102219]/70 to-[#102219]/10"></div>
    <div class="honeycomb-dense pointer-events-none absolute inset-y-0 left-0 w-1/3 opacity-25 [mask-image:linear-gradient(to_right,black,transparent)]"></div>
    <div class="public-container relative flex min-h-[78svh] items-center py-24 sm:py-32">
        <div class="reveal max-w-2xl">
            <p class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[.3em] text-[#efc66e]">
                <span class="hexagon inline-block size-3 bg-[#efc66e]"></span> L’univers de l’abeille
            </p>
            <h2 class="mt-5 font-display text-5xl font-semibold leading-[.92] sm:text-8xl">Tout commence<br>par une <span class="text-gold italic">fleur.</span></h2>
            <p class="mt-8 max-w-xl text-base leading-8 text-white/75 sm:text-lg">Avant d’arriver dans votre pot, le miel commence son voyage au cœur de la nature.</p>
            <a href="#journey" class="public-focus mt-8 inline-flex items-center gap-3 rounded-full border border-[#efc66e]/40 bg-[#efc66e]/5 px-7 py-3.5 text-xs font-bold uppercase tracking-[.14em] text-[#efc66e] backdrop-blur transition hover:-translate-y-1 hover:border-[#efc66e] hover:bg-[#efc66e]/15">Découvrir son voyage</a>
        </div>
    </div>
</section>

<section id="journey" class="bg-[#faf7ee] py-20 sm:py-32">
    <div class="public-container">
        <div class="reveal mx-auto max-w-4xl text-center">
            <p class="text-[10px] font-bold uppercase tracking-[.3em] text-[#a76516]">Le voyage extraordinaire de l’abeille</p>
            <h2 class="mt-5 font-display text-5xl font-semibold leading-none sm:text-8xl">De la fleur<br><span class="text-gold italic">au miel.</span></h2>
        </div>
        <div class="group reveal relative mt-12 aspect-[16/10] overflow-hidden rounded-[2rem] bg-[#17271e] ring-1 ring-[#dca943]/25 sm:aspect-[16/8] sm:rounded-[3rem]">
            <img src="{{ asset('images/beaumiel-flower-to-honey.jpg') }}" alt="Abeille, fleurs et rayon de miel illustrant le voyage du nectar" loading="lazy" class="editorial-image h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#102219]/88 via-[#102219]/18 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 flex flex-col justify-between gap-6 p-6 sm:flex-row sm:items-end sm:p-10 lg:p-14">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[.22em] text-[#efc66e]">Film de marque</p>
                    <h3 class="mt-3 max-w-2xl font-display text-3xl font-semibold text-white sm:text-5xl">Fleur → Abeille → Nectar → Ruche → Miel.</h3>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-white/65">L’emplacement est prêt à accueillir la vidéo authentique BEAUMIEL.</p>
                </div>
                <button type="button" disabled title="Vidéo BEAUMIEL à venir" class="grid size-16 shrink-0 place-items-center rounded-full border border-[#efc66e]/50 bg-white/10 text-[#efc66e] backdrop-blur sm:size-20" aria-label="Vidéo BEAUMIEL bientôt disponible"><svg aria-hidden="true" class="ml-1 size-6" viewBox="0 0 24 24" fill="currentColor"><path d="m8 5 11 7-11 7V5Z"/></svg></button>
            </div>
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-[#efe6d5] py-20 sm:py-32">
    <div class="honeycomb-outline pointer-events-none absolute inset-0 opacity-60"></div>
    <div class="public-container relative">
        <div class="reveal max-w-3xl">
            <p class="text-[10px] font-bold uppercase tracking-[.28em] text-[#a76516]">Le cycle naturel</p>
            <h2 class="mt-4 font-display text-4xl font-semibold sm:text-7xl">Six étapes.<br><span class="text-gold italic">Une seule histoire.</span></h2>
        </div>
        <div class="mt-14 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['01','La fleur','Sous la lumière, la fleur offre le nectar qui donne naissance au voyage.'],
                ['02','L’abeille','Patiente et précise, elle recueille ce que la nature a de plus subtil.'],
                ['03','La ruche','Le nectar rejoint la ruche, cœur vivant de la colonie.'],
                ['04','Le nectar','Dans les alvéoles, le nectar se transforme peu à peu.'],
                ['05','La récolte','Une récolte attentive préserve le caractère de chaque origine.'],
                ['06','Le miel','Le terroir arrive jusqu’à vous, intact dans sa singularité.'],
            ] as [$number,$title,$text])
                <article class="honey-card reveal rounded-[1.5rem] border border-[#203126]/10 bg-[#fdfaf1] p-7 shadow-[0_18px_40px_-34px_rgba(32,49,38,.5)] sm:p-9">
                    <span class="hexagon grid size-11 place-items-center bg-gradient-to-br from-[#f4cd76] to-[#b8791d] text-[11px] font-bold text-[#241a08]">{{ $number }}</span>
                    <h3 class="mt-7 font-display text-3xl font-semibold">{{ $title }}</h3>
                    <p class="mt-4 text-sm leading-7 text-[#647067]">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="about" class="bg-[#faf7ee] py-20 sm:py-32">
    <div class="public-container grid items-center gap-10 lg:grid-cols-[1.05fr_.95fr] lg:gap-20">
        <div class="group reveal relative aspect-[4/5] overflow-hidden rounded-[2rem_8rem_2rem_2rem] ring-1 ring-[#dca943]/30">
            <img src="{{ asset('images/beaumiel-meadow-apiary.jpg') }}" alt="Ruche artisanale au milieu d’une prairie fleurie" loading="lazy" class="editorial-image h-full w-full object-cover">
        </div>
        <div class="reveal">
            <p class="text-[10px] font-bold uppercase tracking-[.28em] text-[#a76516]">À propos de BEAUMIEL</p>
            <h2 class="mt-5 font-display text-5xl font-semibold leading-[.95] sm:text-7xl">Plus qu’un miel.<br><span class="text-gold italic">Une histoire.</span></h2>
            <div class="gold-rule mt-7 w-32"></div>
            <p class="mt-8 text-lg leading-9 text-[#536057]">Une histoire de nature, d’abeilles et de terroirs. BEAUMIEL place l’origine au centre pour révéler la personnalité de chaque miel avec simplicité et authenticité.</p>
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-[#17271e] py-20 text-[#f9f4e8] sm:py-28">
    <div class="honeycomb-dense pointer-events-none absolute inset-0 opacity-15"></div>
    <div class="public-container relative">
        <div class="relative reveal grid gap-12 lg:grid-cols-[.9fr_2.1fr]">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.28em] text-[#efc66e]">L’engagement BEAUMIEL</p>
                <h2 class="mt-5 font-display text-4xl font-semibold leading-tight sm:text-6xl">Pourquoi<br><span class="text-gold italic">BEAUMIEL ?</span></h2>
            </div>
            <div class="grid gap-px overflow-hidden rounded-[1.75rem] border border-[#dca943]/20 bg-white/10 sm:grid-cols-2">
                @foreach ([['Nature','Le voyage du miel commence au cœur des fleurs et des paysages.'],['Origine','Chaque produit reste relié à sa source et à son terroir.'],['Qualité','Formats, prix et disponibilité reflètent le catalogue réel.'],['Traçabilité','La relation entre le miel, la plante et la région reste lisible.']] as [$title,$text])
                    <div class="bg-[#1d3024] p-7 transition hover:bg-[#22392b] sm:p-9">
                        <span class="hexagon mb-6 inline-block size-4 bg-[#efc66e]"></span>
                        <h3 class="font-display text-2xl font-semibold">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-7 text-white/60">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="relative isolate overflow-hidden bg-[#203126] py-24 text-white sm:py-36">
    <img src="{{ asset('images/beaumiel-hero-honey-bowl.jpg') }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-[#1a1209]/82"></div>
    <div class="gold-dust pointer-events-none absolute inset-0 opacity-25"></div>
    <div class="public-container reveal relative text-center">
        <p class="text-[10px] font-bold uppercase tracking-[.3em] text-[#efc66e]">La nature vous attend</p>
        <h2 class="mx-auto mt-5 max-w-5xl font-display text-5xl font-semibold leading-[.98] sm:text-8xl">Le goût de la nature vous attend.</h2>
        <p dir="rtl" lang="ar" class="mx-auto mt-5 max-w-2xl text-xl leading-10 text-[#f0d7a0]">مذاق الطبيعة في انتظاركم.</p>
        <a href="#miels" class="public-focus btn-honey mt-10 inline-flex items-center gap-2 rounded-full px-9 py-4 text-xs font-bold uppercase tracking-[.12em] text-[#241a08]">Découvrir nos miels <span aria-hidden="true">→</span></a>
    </div>
</section>
@endsection
