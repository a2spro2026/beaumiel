@extends('layouts.public')

@section('title', 'Votre panier — BEAUMIEL')
@section('meta_description', 'Consultez les miels et formats sélectionnés dans votre panier BEAUMIEL.')

@section('content')
<section class="relative overflow-hidden bg-[#203126] py-20 text-white sm:py-28">
    <img src="{{ asset('images/beaumiel-hero-honey-bowl.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-gradient-to-r from-[#1a1209]/95 via-[#1a1209]/82 to-[#1a1209]/45"></div>
    <div class="public-container relative">
        <p class="text-[10px] font-bold uppercase tracking-[.3em] text-[#e8bd67]">Votre sélection</p>
        <div class="mt-4 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <h1 class="font-display text-5xl font-semibold sm:text-7xl">Votre panier</h1>
            <p class="text-sm text-white/65">{{ $cart['count'] }} article(s) sélectionné(s)</p>
        </div>
    </div>
</section>

<section class="bg-[#faf7ee] py-12 sm:py-20">
    <div class="public-container">
        @if (session('success'))
            <div class="mb-8 flex items-center gap-3 rounded-2xl border border-[#8aa17e]/35 bg-[#e4ecdf] px-5 py-4 text-sm font-semibold text-[#285435]" role="status">
                <span class="grid size-7 place-items-center rounded-full bg-[#285435] text-xs text-white">✓</span>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error') || $errors->any())
            <div class="mb-8 rounded-2xl border border-[#b96a58]/30 bg-[#f1dfd8] px-5 py-4 text-sm text-[#873c2f]" role="alert">
                {{ session('error') ?: $errors->first() }}
            </div>
        @endif

        @if ($cart['lines']->isEmpty())
            <div class="reveal mx-auto max-w-3xl rounded-[2.5rem] border border-[#203126]/10 bg-[#fffdf7] px-6 py-16 text-center sm:py-24">
                <h2 class="mt-2 font-display text-3xl font-semibold sm:text-4xl">Votre panier est vide</h2>
                <p class="mx-auto mt-4 max-w-md text-sm leading-7 text-[#667168]">Explorez les origines BEAUMIEL et choisissez le miel ainsi que le format qui vous conviennent.</p>
                <a href="{{ route('public.products.index') }}" class="mt-8 inline-flex rounded-full bg-[#203126] px-8 py-4 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-[#a76516]">Découvrir nos miels</a>
            </div>
        @else
            <div class="grid items-start gap-8 lg:grid-cols-[1fr_22rem] xl:gap-12">
                <div class="grid gap-5">
                    @foreach ($cart['lines'] as $line)
                        <article class="reveal overflow-hidden rounded-[2rem] border border-[#203126]/10 bg-[#fffdf7] p-4 sm:p-5">
                            <div class="grid gap-5 sm:grid-cols-[9rem_1fr]">
                                <div class="aspect-square overflow-hidden rounded-[1.4rem] bg-[#eee6d6]">
                                    <x-public-image :path="$line['image_path']" :alt="$line['product'] ? 'Miel '.$line['product']->name : 'Produit indisponible'" />
                                </div>
                                <div class="flex min-w-0 flex-col">
                                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                        <div>
                                            @if ($line['source'])
                                                <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#a76516]">Source · {{ $line['source']->name }}</p>
                                            @endif
                                            <h2 class="mt-2 font-display text-2xl font-semibold">{{ $line['product']?->name ?? 'Produit non disponible' }}</h2>
                                            <p class="mt-1 text-sm text-[#667168]">{{ $line['format']?->label ?? 'Format indisponible' }}</p>
                                        </div>
                                        @if ($line['unit_price'] !== null)
                                            <p class="whitespace-nowrap font-display text-xl font-semibold">{{ number_format($line['unit_price'], 2, ',', ' ') }} DH</p>
                                        @endif
                                    </div>
                                    @unless ($line['available'])
                                        <p class="mt-4 rounded-xl bg-[#ead6ce] px-4 py-3 text-sm font-semibold text-[#873c2f]">{{ $line['message'] }}</p>
                                    @endunless
                                    <div class="mt-5 flex flex-col justify-between gap-4 border-t border-[#203126]/10 pt-4 sm:flex-row sm:items-end">
                                        <div>
                                            <p class="mb-2 text-[10px] font-bold uppercase tracking-[.16em] text-[#7c867e]">Quantité</p>
                                            @if ($line['available'])
                                                <form method="POST" action="{{ route('public.cart.update', $line['format_id']) }}" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button name="quantity" value="{{ max(1, $line['quantity'] - 1) }}" class="grid size-11 place-items-center rounded-full border border-[#203126]/15 text-xl transition hover:bg-[#eee6d6]" aria-label="Réduire la quantité" @disabled($line['quantity'] <= 1)>−</button>
                                                    <input name="quantity" type="number" min="1" max="99" value="{{ $line['quantity'] }}" inputmode="numeric" class="h-11 w-16 rounded-full border border-[#203126]/15 bg-transparent text-center text-sm font-bold outline-none focus:border-[#a76516]" aria-label="Quantité de {{ $line['product']?->name }}">
                                                    <button name="quantity" value="{{ min(99, $line['quantity'] + 1) }}" class="grid size-11 place-items-center rounded-full border border-[#203126]/15 text-xl transition hover:bg-[#eee6d6]" aria-label="Augmenter la quantité">+</button>
                                                    <button class="ml-1 text-xs font-bold text-[#8e5814]">Mettre à jour</button>
                                                </form>
                                            @else
                                                <p class="text-sm font-semibold">{{ $line['quantity'] }}</p>
                                            @endif
                                        </div>
                                        <div class="flex items-end justify-between gap-6 sm:block sm:text-right">
                                            @if ($line['line_total'] !== null)
                                                <div><p class="text-xs text-[#7c867e]">Total ligne</p><p class="mt-1 font-display text-xl font-semibold">{{ number_format($line['line_total'], 2, ',', ' ') }} DH</p></div>
                                            @endif
                                            <form method="POST" action="{{ route('public.cart.destroy', $line['format_id']) }}" class="mt-2">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-xs font-semibold text-[#873c2f] underline decoration-transparent underline-offset-4 transition hover:decoration-current">Supprimer</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="reveal rounded-[2rem] bg-[#203126] p-6 text-[#f7f3e9] lg:sticky lg:top-28 sm:p-7">
                    <p class="text-[10px] font-bold uppercase tracking-[.22em] text-[#e5b149]">Récapitulatif</p>
                    <dl class="mt-6 space-y-4 text-sm">
                        <div class="flex justify-between gap-4 text-white/70"><dt>Sous-total</dt><dd>{{ number_format($cart['subtotal'], 2, ',', ' ') }} DH</dd></div>
                        <div class="flex justify-between gap-4 text-white/70"><dt>Livraison</dt><dd>À définir</dd></div>
                        <div class="flex items-end justify-between gap-4 border-t border-white/15 pt-5"><dt class="font-semibold">Total</dt><dd class="font-display text-3xl font-semibold text-[#efc66e]">{{ number_format($cart['total'], 2, ',', ' ') }} DH</dd></div>
                    </dl>
                    @if ($cart['lines']->every(fn ($line) => $line['available']))
                        <a href="{{ route('public.checkout.create') }}" class="mt-7 flex w-full items-center justify-center rounded-full bg-[#e5b149] px-6 py-4 text-sm font-bold text-[#203126] transition hover:-translate-y-0.5 hover:bg-[#f0c565]">Passer la commande</a>
                    @else
                        <button type="button" disabled class="mt-7 w-full rounded-full bg-[#e5b149] px-6 py-4 text-sm font-bold text-[#203126] opacity-50">Commande indisponible</button>
                    @endif
                    <a href="{{ route('public.products.index') }}" class="mt-6 flex items-center justify-center gap-2 text-sm font-bold text-white/80 transition hover:text-white">← Continuer mes achats</a>
                </aside>
            </div>
        @endif
    </div>
</section>
@endsection
