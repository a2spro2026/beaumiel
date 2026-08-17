@extends('layouts.commercial')

@section('title', 'Mes ventes')
@section('page-title', 'Mes ventes')
@section('eyebrow', 'Analyse commerciale')

@section('content')
    <form method="GET" class="mb-6 rounded-2xl border border-[#e2dac8] bg-white p-4 shadow-sm">
        <div class="flex flex-wrap gap-2">
            @foreach (['today' => 'Aujourd’hui', 'week' => 'Cette semaine', 'month' => 'Ce mois', 'custom' => 'Période personnalisée'] as $value => $label)
                <a href="{{ route('commercial.sales.index', ['period' => $value]) }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold {{ request('period', 'month') === $value ? 'bg-[#26372b] text-white' : 'border border-[#dcd4c2] bg-white text-stone-600' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <div class="mt-4 grid max-w-xl gap-3 sm:grid-cols-[1fr_1fr_auto]">
            <input type="hidden" name="period" value="custom">
            <input type="date" name="date_from" value="{{ request('date_from', $from->format('Y-m-d')) }}" class="rounded-xl border border-[#dcd4c2] px-4 py-2.5 text-sm">
            <input type="date" name="date_to" value="{{ request('date_to', $to->format('Y-m-d')) }}" class="rounded-xl border border-[#dcd4c2] px-4 py-2.5 text-sm">
            <button type="submit" class="rounded-xl bg-[#b97812] px-4 py-2.5 text-sm font-semibold text-white">Appliquer</button>
        </div>
    </form>

    <div class="mb-4">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a06d14]">{{ $periodLabel }}</p>
        <p class="text-sm text-stone-500">Du {{ $from->format('d/m/Y') }} au {{ $to->format('d/m/Y') }}</p>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-metric-card label="Nombre de commandes" :value="$summary['orders_count']" />
        <x-metric-card label="Total des ventes" :value="number_format($summary['sales_total'], 2, ',', ' ').' DH'" tone="honey" />
        <x-metric-card label="Total encaissé" :value="number_format($summary['paid_total'], 2, ',', ' ').' DH'" />
        <x-metric-card label="Reste à encaisser" :value="number_format($summary['remaining_total'], 2, ',', ' ').' DH'" tone="dark" />
    </section>

    <section class="mt-8">
        <div class="mb-4">
            <h2 class="font-['Fraunces'] text-xl font-bold">Commandes de la période</h2>
            <p class="text-sm text-stone-500">Les commandes annulées restent visibles mais sont exclues du chiffre d’affaires.</p>
        </div>

        @if ($orders->isEmpty())
            <x-empty-state title="Aucune vente sur cette période" message="Essayez une autre période ou créez une nouvelle commande." />
        @else
            <div class="overflow-hidden rounded-2xl border border-[#e2dac8] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-[760px] w-full text-left text-sm">
                        <thead class="bg-[#faf7ef] text-xs uppercase tracking-wide text-stone-500">
                            <tr>
                                <th class="px-5 py-3">Commande</th>
                                <th class="px-5 py-3">Client</th>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3 text-right">Vente</th>
                                <th class="px-5 py-3 text-right">Encaissé</th>
                                <th class="px-5 py-3">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eee8da]">
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="px-5 py-4"><a href="{{ route('commercial.orders.show', $order) }}" class="font-semibold text-[#80540e] hover:underline">{{ $order->number }}</a></td>
                                    <td class="px-5 py-4">{{ $order->client->name }}</td>
                                    <td class="px-5 py-4 text-stone-500">{{ $order->ordered_at->format('d/m/Y') }}</td>
                                    <td class="px-5 py-4 text-right font-semibold">{{ number_format((float) $order->total, 2, ',', ' ') }} DH</td>
                                    <td class="px-5 py-4 text-right text-emerald-700">{{ number_format((float) ($order->paid_total ?? 0), 2, ',', ' ') }} DH</td>
                                    <td class="px-5 py-4"><x-order-status :status="$order->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-5">{{ $orders->links() }}</div>
        @endif
    </section>
@endsection
