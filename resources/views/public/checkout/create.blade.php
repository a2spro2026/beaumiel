@extends('layouts.public')

@section('title', 'Finaliser votre commande — BEAUMIEL')
@section('meta_description', 'Renseignez vos informations de livraison et confirmez votre commande BEAUMIEL.')

@section('content')
<section class="border-b border-[#203126]/10 bg-[#eee6d6] py-12 sm:py-16">
    <div class="public-container">
        <a href="{{ route('public.cart.index') }}" class="text-xs font-bold uppercase tracking-[.18em] text-[#8e5814]">← Retour au panier</a>
        <p class="mt-7 text-[10px] font-bold uppercase tracking-[.3em] text-[#a76516]">Livraison · Récapitulatif · Confirmation</p>
        <h1 class="mt-4 max-w-4xl font-display text-5xl font-semibold leading-none sm:text-7xl">Finaliser votre commande</h1>
        <p class="mt-5 max-w-2xl text-sm leading-7 text-[#627067]">Aucun compte n’est nécessaire. Renseignez uniquement les informations utiles à la livraison.</p>
    </div>
</section>

<section class="bg-[#faf7ee] py-12 sm:py-20">
    <div class="public-container">
        @if ($errors->has('cart'))
            <div class="mb-8 rounded-2xl border border-[#b96a58]/30 bg-[#f1dfd8] px-5 py-4 text-sm font-semibold text-[#873c2f]" role="alert">
                {{ $errors->first('cart') }}
                <a href="{{ route('public.cart.index') }}" class="ml-2 underline">Vérifier le panier</a>
            </div>
        @endif

        <div class="grid items-start gap-8 lg:grid-cols-[1fr_24rem] xl:gap-12">
            <form method="POST" action="{{ route('public.checkout.store') }}" class="rounded-[2rem] border border-[#203126]/10 bg-[#fffdf7] p-6 sm:p-8">
                @csrf
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[.22em] text-[#a76516]">Informations client</p>
                    <h2 class="mt-3 font-display text-3xl font-semibold">Où livrer votre commande ?</h2>
                </div>
                <div class="mt-8 grid gap-5 sm:grid-cols-2">
                    <label class="sm:col-span-2">
                        <span class="text-xs font-bold text-[#536057]">Nom complet *</span>
                        <input name="name" value="{{ old('name') }}" autocomplete="name" class="mt-2 h-14 w-full rounded-2xl border border-[#203126]/15 bg-transparent px-5 text-sm outline-none transition focus:border-[#a76516]" required>
                        @error('name')<span class="mt-2 block text-xs font-semibold text-[#873c2f]">{{ $message }}</span>@enderror
                    </label>
                    <label>
                        <span class="text-xs font-bold text-[#536057]">Téléphone *</span>
                        <input name="phone" value="{{ old('phone') }}" type="tel" autocomplete="tel" class="mt-2 h-14 w-full rounded-2xl border border-[#203126]/15 bg-transparent px-5 text-sm outline-none transition focus:border-[#a76516]" required>
                        @error('phone')<span class="mt-2 block text-xs font-semibold text-[#873c2f]">{{ $message }}</span>@enderror
                    </label>
                    <label>
                        <span class="text-xs font-bold text-[#536057]">Email <span class="font-normal text-[#879087]">(facultatif)</span></span>
                        <input name="email" value="{{ old('email') }}" type="email" autocomplete="email" class="mt-2 h-14 w-full rounded-2xl border border-[#203126]/15 bg-transparent px-5 text-sm outline-none transition focus:border-[#a76516]">
                        @error('email')<span class="mt-2 block text-xs font-semibold text-[#873c2f]">{{ $message }}</span>@enderror
                    </label>
                    <label>
                        <span class="text-xs font-bold text-[#536057]">Ville *</span>
                        <input name="city" value="{{ old('city') }}" autocomplete="address-level2" class="mt-2 h-14 w-full rounded-2xl border border-[#203126]/15 bg-transparent px-5 text-sm outline-none transition focus:border-[#a76516]" required>
                        @error('city')<span class="mt-2 block text-xs font-semibold text-[#873c2f]">{{ $message }}</span>@enderror
                    </label>
                    <label class="sm:col-span-2">
                        <span class="text-xs font-bold text-[#536057]">Adresse de livraison *</span>
                        <input name="address" value="{{ old('address') }}" autocomplete="street-address" class="mt-2 h-14 w-full rounded-2xl border border-[#203126]/15 bg-transparent px-5 text-sm outline-none transition focus:border-[#a76516]" required>
                        @error('address')<span class="mt-2 block text-xs font-semibold text-[#873c2f]">{{ $message }}</span>@enderror
                    </label>
                    <label class="sm:col-span-2">
                        <span class="text-xs font-bold text-[#536057]">Informations complémentaires <span class="font-normal text-[#879087]">(facultatif)</span></span>
                        <textarea name="delivery_notes" rows="4" class="mt-2 w-full rounded-2xl border border-[#203126]/15 bg-transparent px-5 py-4 text-sm outline-none transition focus:border-[#a76516]" placeholder="Étage, point de repère, créneau souhaité…">{{ old('delivery_notes') }}</textarea>
                        @error('delivery_notes')<span class="mt-2 block text-xs font-semibold text-[#873c2f]">{{ $message }}</span>@enderror
                    </label>
                </div>
                <div class="mt-8 border-t border-[#203126]/10 pt-6">
                    <button class="w-full rounded-full bg-[#203126] px-8 py-4 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-[#a76516]">Confirmer ma commande</button>
                </div>
            </form>

            <aside class="rounded-[2rem] bg-[#203126] p-6 text-[#f7f3e9] lg:sticky lg:top-28 sm:p-7">
                <p class="text-[10px] font-bold uppercase tracking-[.22em] text-[#e5b149]">Votre commande</p>
                <div class="mt-6 grid gap-5">
                    @foreach ($cart['lines'] as $line)
                        <div class="grid grid-cols-[4.5rem_1fr] gap-4 border-b border-white/10 pb-5">
                            <div class="aspect-square overflow-hidden rounded-xl bg-[#eee6d6]">
                                <x-public-image :path="$line['image_path']" :alt="'Miel '.$line['product']->name" />
                            </div>
                            <div class="min-w-0">
                                <p class="font-display text-lg font-semibold leading-tight">{{ $line['product']->name }}</p>
                                <p class="mt-1 text-xs text-white/55">{{ $line['format']->label }} · Qté {{ $line['quantity'] }}</p>
                                <div class="mt-2 flex justify-between gap-3 text-xs"><span class="text-white/55">{{ number_format($line['unit_price'], 2, ',', ' ') }} DH / unité</span><strong>{{ number_format($line['line_total'], 2, ',', ' ') }} DH</strong></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex justify-between gap-4 text-white/65"><dt>Sous-total</dt><dd>{{ number_format($cart['subtotal'], 2, ',', ' ') }} DH</dd></div>
                    <div class="flex justify-between gap-4 text-white/65"><dt>Livraison</dt><dd>À définir</dd></div>
                    <div class="flex items-end justify-between gap-4 border-t border-white/15 pt-5"><dt class="font-semibold">Total</dt><dd class="font-display text-3xl font-semibold text-[#efc66e]">{{ number_format($cart['total'], 2, ',', ' ') }} DH</dd></div>
                </dl>
                <a href="{{ route('public.cart.index') }}" class="mt-6 flex justify-center text-xs font-bold text-white/65 transition hover:text-white">Modifier mon panier</a>
            </aside>
        </div>
    </div>
</section>
@endsection
