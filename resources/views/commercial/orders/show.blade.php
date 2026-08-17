@extends('layouts.commercial')

@section('title', $order->number)
@section('page-title', 'Détail de la commande')
@section('eyebrow', 'Mes commandes')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="font-['Fraunces'] text-2xl font-bold">{{ $order->number }}</h2>
                <x-order-status :status="$order->status" />
            </div>
            <p class="mt-1 text-sm text-stone-500">Créée le {{ $order->ordered_at->format('d/m/Y à H:i') }}</p>
        </div>
        <a href="{{ route('commercial.orders.index') }}" class="text-sm font-semibold text-[#80540e] hover:underline">← Retour aux commandes</a>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_340px]">
        <div class="space-y-6">
            <section class="grid gap-4 sm:grid-cols-2">
                <article class="rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a06d14]">Commande</p>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-stone-500">Commercial</dt><dd class="text-right font-semibold">{{ $order->commercial->name }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-stone-500">Origine</dt><dd class="font-semibold">{{ $order->origin === 'commercial' ? 'Commerciale' : 'Vitrine' }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-stone-500">Statut</dt><dd><x-order-status :status="$order->status" /></dd></div>
                    </dl>
                </article>
                <article class="rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a06d14]">Client</p>
                    <h3 class="mt-4 font-['Fraunces'] text-lg font-bold">{{ $order->client->name }}</h3>
                    <p class="mt-2 text-sm text-stone-600">{{ $order->client->phone }}</p>
                    <p class="mt-1 text-sm text-stone-600">{{ $order->client->address ?: 'Adresse non renseignée' }}</p>
                    <p class="mt-1 text-sm text-stone-600">{{ $order->client->city }}</p>
                    <a href="{{ route('commercial.clients.show', $order->client) }}" class="mt-4 inline-block text-sm font-semibold text-[#80540e] hover:underline">Voir la fiche client</a>
                </article>
            </section>

            <section class="overflow-hidden rounded-2xl border border-[#e2dac8] bg-white shadow-sm">
                <div class="border-b border-[#eee8da] px-5 py-4">
                    <h2 class="font-['Fraunces'] text-lg font-bold">Produits</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-[680px] w-full text-left text-sm">
                        <thead class="bg-[#faf7ef] text-xs uppercase tracking-wide text-stone-500">
                            <tr>
                                <th class="px-5 py-3">Produit</th>
                                <th class="px-5 py-3">Format</th>
                                <th class="px-5 py-3 text-right">Quantité</th>
                                <th class="px-5 py-3 text-right">Prix unitaire</th>
                                <th class="px-5 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eee8da]">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-5 py-4 font-semibold">{{ $item->product_name }}</td>
                                    <td class="px-5 py-4 text-stone-600">{{ $item->format_label }}</td>
                                    <td class="px-5 py-4 text-right">{{ $item->quantity }}</td>
                                    <td class="px-5 py-4 text-right">{{ number_format((float) $item->unit_price, 2, ',', ' ') }} DH</td>
                                    <td class="px-5 py-4 text-right font-semibold">{{ number_format((float) $item->line_total, 2, ',', ' ') }} DH</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm">
                <div class="mb-4">
                    <h2 class="font-['Fraunces'] text-lg font-bold">Livraison</h2>
                    <p class="text-xs text-stone-500">Informations enregistrées avec la commande</p>
                </div>
                <div class="grid gap-4 text-sm sm:grid-cols-2">
                    <div><p class="text-stone-500">Destinataire</p><p class="mt-1 font-semibold">{{ $order->delivery_name ?: '—' }}</p></div>
                    <div><p class="text-stone-500">Téléphone</p><p class="mt-1 font-semibold">{{ $order->delivery_phone ?: '—' }}</p></div>
                    <div><p class="text-stone-500">Ville</p><p class="mt-1 font-semibold">{{ $order->delivery_city ?: '—' }}</p></div>
                    <div><p class="text-stone-500">Adresse</p><p class="mt-1 font-semibold">{{ $order->delivery_address ?: '—' }}</p></div>
                </div>
                @if ($order->delivery_notes)
                    <p class="mt-4 rounded-xl bg-[#f8f4e9] p-4 text-sm text-stone-600">{{ $order->delivery_notes }}</p>
                @endif
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-2xl border border-[#d7c8a8] bg-[#fffaf0] p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a06d14]">Résumé financier</p>
                <dl class="mt-5 space-y-4">
                    <div class="flex justify-between gap-4 text-sm"><dt class="text-stone-500">Sous-total</dt><dd class="font-semibold">{{ number_format((float) $order->subtotal, 2, ',', ' ') }} DH</dd></div>
                    <div class="flex justify-between gap-4 text-sm"><dt class="text-stone-500">Remise</dt><dd class="font-semibold">− {{ number_format((float) $order->discount_total, 2, ',', ' ') }} DH</dd></div>
                    <div class="flex justify-between gap-4 border-t border-[#e5dac1] pt-4"><dt class="font-['Fraunces'] font-bold">Total</dt><dd class="font-['Fraunces'] text-xl font-bold">{{ number_format((float) $order->total, 2, ',', ' ') }} DH</dd></div>
                    <div class="flex justify-between gap-4 text-sm"><dt class="text-emerald-700">Total payé</dt><dd class="font-semibold text-emerald-700">{{ number_format($paidTotal, 2, ',', ' ') }} DH</dd></div>
                    <div class="flex justify-between gap-4 rounded-xl bg-[#1c2d22] p-4 text-[#fff7e5]"><dt class="font-semibold">Reste à payer</dt><dd class="font-['Fraunces'] text-lg font-bold">{{ number_format($remaining, 2, ',', ' ') }} DH</dd></div>
                </dl>
            </section>

            <section class="rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm">
                <h2 class="font-['Fraunces'] text-lg font-bold">Paiements</h2>
                <p class="mb-4 text-xs text-stone-500">Consultation uniquement</p>
                @forelse ($order->payments as $payment)
                    <div class="border-b border-[#eee8da] py-3 last:border-0">
                        <div class="flex justify-between gap-3">
                            <p class="font-semibold">{{ number_format((float) $payment->amount, 2, ',', ' ') }} DH</p>
                            <span class="text-xs {{ $payment->status === 'valide' ? 'text-emerald-700' : 'text-red-700' }}">{{ ucfirst($payment->status) }}</span>
                        </div>
                        <p class="mt-1 text-xs text-stone-500">{{ $payment->paid_at->format('d/m/Y') }} · {{ ucfirst($payment->method) }}</p>
                        @if ($payment->reference)
                            <p class="mt-1 text-xs text-stone-500">Réf. {{ $payment->reference }}</p>
                        @endif
                    </div>
                @empty
                    <p class="rounded-xl bg-[#f8f4e9] p-4 text-sm text-stone-500">Aucun paiement enregistré.</p>
                @endforelse
            </section>
        </aside>
    </div>
@endsection
