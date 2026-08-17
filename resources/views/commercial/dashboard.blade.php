@extends('layouts.commercial')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('eyebrow', 'Vue d’ensemble')

@section('content')
    <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div>
            <h2 class="font-['Fraunces'] text-2xl font-bold text-[#213126]">Bonjour {{ explode(' ', auth()->user()->name)[0] }},</h2>
            <p class="mt-1 text-sm text-stone-500">Voici l’état réel de votre activité commerciale.</p>
        </div>
        <a href="{{ route('commercial.orders.create') }}" class="inline-flex items-center justify-center rounded-xl bg-[#b97812] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-amber-900/10 transition hover:-translate-y-0.5 hover:bg-[#925b0c]">
            + Nouvelle commande
        </a>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <x-metric-card label="Commandes du jour" :value="$ordersToday" hint="Créées aujourd’hui" />
        <x-metric-card label="Commandes en cours" :value="$ordersInProgress" hint="Hors livrées et annulées" />
        <x-metric-card label="Total des ventes" :value="number_format($summary['sales_total'], 2, ',', ' ').' DH'" tone="honey" />
        <x-metric-card label="Total encaissé" :value="number_format($summary['paid_total'], 2, ',', ' ').' DH'" />
        <x-metric-card label="Reste à encaisser" :value="number_format($summary['remaining_total'], 2, ',', ' ').' DH'" tone="dark" />
        <x-metric-card label="Mes clients actifs" :value="$clientsCount" />
    </section>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
        <section class="overflow-hidden rounded-2xl border border-[#e2dac8] bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-[#eee8da] px-5 py-4">
                <div>
                    <h2 class="font-['Fraunces'] text-lg font-bold">Dernières commandes</h2>
                    <p class="text-xs text-stone-500">Vos six commandes les plus récentes</p>
                </div>
                <a href="{{ route('commercial.orders.index') }}" class="text-sm font-semibold text-[#a06d14] hover:underline">Tout voir</a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="p-5">
                    <x-empty-state
                        title="Aucune commande"
                        message="Votre activité apparaîtra ici après la création d’une première commande."
                        :action="route('commercial.orders.create')"
                        action-label="Créer une commande"
                    />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-[#faf7ef] text-xs uppercase tracking-wide text-stone-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Commande</th>
                                <th class="px-5 py-3 font-semibold">Client</th>
                                <th class="px-5 py-3 font-semibold">Montant</th>
                                <th class="px-5 py-3 font-semibold">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eee8da]">
                            @foreach ($recentOrders as $order)
                                <tr class="transition hover:bg-[#fcfaf5]">
                                    <td class="px-5 py-4">
                                        <a href="{{ route('commercial.orders.show', $order) }}" class="font-semibold text-[#80540e] hover:underline">{{ $order->number }}</a>
                                        <p class="mt-1 text-xs text-stone-400">{{ $order->ordered_at->format('d/m/Y H:i') }}</p>
                                    </td>
                                    <td class="px-5 py-4">{{ $order->client->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold">{{ number_format((float) $order->total, 2, ',', ' ') }} DH</td>
                                    <td class="px-5 py-4"><x-order-status :status="$order->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm">
            <div class="mb-5">
                <h2 class="font-['Fraunces'] text-lg font-bold">Derniers encaissements</h2>
                <p class="text-xs text-stone-500">Paiements valides liés à vos commandes</p>
            </div>

            @if ($recentPayments->isEmpty())
                <x-empty-state title="Aucun paiement" message="Les encaissements enregistrés apparaîtront ici." />
            @else
                <div class="space-y-4">
                    @foreach ($recentPayments as $payment)
                        <div class="flex items-start justify-between gap-4 border-b border-[#eee8da] pb-4 last:border-0 last:pb-0">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ $payment->order->client->name }}</p>
                                <a href="{{ route('commercial.orders.show', $payment->order_id) }}" class="text-xs text-[#a06d14] hover:underline">{{ $payment->order->number }}</a>
                                <p class="mt-1 text-xs text-stone-400">{{ $payment->paid_at->format('d/m/Y') }} · {{ ucfirst($payment->method) }}</p>
                            </div>
                            <p class="whitespace-nowrap font-['Fraunces'] font-bold text-emerald-700">+ {{ number_format((float) $payment->amount, 2, ',', ' ') }} DH</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
