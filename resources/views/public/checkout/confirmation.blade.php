@extends('layouts.public')

@section('title', 'Commande confirmée — BEAUMIEL')
@section('meta_description', 'Votre commande BEAUMIEL a bien été enregistrée.')

@section('content')
<section class="relative overflow-hidden bg-[#203126] py-16 text-white sm:py-24">
    <div class="public-container relative text-center">
        <div class="mx-auto grid size-20 place-items-center rounded-full border border-[#e5b149]/40 bg-[#e5b149] text-3xl text-[#203126]">✓</div>
        <p class="mt-7 text-[10px] font-bold uppercase tracking-[.3em] text-[#e8bd67]">Commande {{ $order->number }}</p>
        <h1 class="mx-auto mt-4 max-w-4xl font-display text-5xl font-semibold leading-tight sm:text-7xl">Votre commande a bien été enregistrée.</h1>
        <p class="mt-6 text-sm text-white/65">{{ $order->ordered_at->format('d/m/Y à H:i') }}</p>
    </div>
</section>

<section class="bg-[#faf7ee] py-12 sm:py-20">
    <div class="public-container">
        <div class="mx-auto grid max-w-5xl items-start gap-8 lg:grid-cols-[1fr_20rem]">
            <div class="rounded-[2rem] border border-[#203126]/10 bg-[#fffdf7] p-6 sm:p-8">
                <div class="flex flex-col justify-between gap-3 border-b border-[#203126]/10 pb-6 sm:flex-row sm:items-end">
                    <div><p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#a76516]">Récapitulatif</p><h2 class="mt-2 font-display text-3xl font-semibold">Commande {{ $order->number }}</h2></div>
                    <p class="text-sm text-[#667168]">{{ $order->items->sum('quantity') }} article(s)</p>
                </div>
                <div class="divide-y divide-[#203126]/10">
                    @foreach ($order->items as $item)
                        <div class="grid gap-3 py-5 sm:grid-cols-[1fr_auto] sm:items-center">
                            <div><p class="font-display text-xl font-semibold">{{ $item->product_name }}</p><p class="mt-1 text-sm text-[#667168]">{{ $item->format_label }} · Quantité {{ $item->quantity }} · {{ number_format((float) $item->unit_price, 2, ',', ' ') }} DH / unité</p></div>
                            <p class="font-display text-xl font-semibold">{{ number_format((float) $item->line_total, 2, ',', ' ') }} DH</p>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-end justify-between gap-5 border-t border-[#203126]/10 pt-6"><span class="font-semibold">Total</span><strong class="font-display text-3xl text-[#8e5814]">{{ number_format((float) $order->total, 2, ',', ' ') }} DH</strong></div>
            </div>
            <aside class="rounded-[2rem] bg-[#eee6d6] p-6 sm:p-7">
                <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#a76516]">Livraison</p>
                <div class="mt-5 space-y-2 text-sm leading-6">
                    <p class="font-bold">{{ $order->delivery_name }}</p>
                    <p>{{ $order->delivery_phone }}</p>
                    <p>{{ $order->delivery_address }}</p>
                    <p>{{ $order->delivery_city }}</p>
                    @if ($order->delivery_notes)<p class="pt-2 text-[#667168]">{{ $order->delivery_notes }}</p>@endif
                </div>
                <a href="{{ route('public.products.index') }}" class="mt-7 flex items-center justify-center rounded-full bg-[#203126] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#a76516]">Retour à la boutique</a>
            </aside>
        </div>
    </div>
</section>
@endsection
