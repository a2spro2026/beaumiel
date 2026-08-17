@extends('layouts.admin')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord global')
@section('eyebrow', 'Pilotage BEAUMIEL')

@section('content')
    <form method="GET" class="mb-6 flex flex-wrap items-end gap-2 rounded-xl border border-[#ded8cb] bg-white p-3 shadow-sm">
        @foreach (['today' => 'Aujourd’hui', 'week' => 'Cette semaine', 'month' => 'Ce mois'] as $value => $label)
            <a href="{{ route('admin.dashboard', ['period' => $value]) }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ request('period', 'month') === $value ? 'bg-[#292a24] text-white' : 'border border-[#ded8cb]' }}">{{ $label }}</a>
        @endforeach
        <input type="hidden" name="period" value="custom">
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-lg border border-[#ded8cb] px-3 py-2 text-sm">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-lg border border-[#ded8cb] px-3 py-2 text-sm">
        <button class="rounded-lg bg-[#b37a1b] px-3 py-2 text-sm font-semibold text-white">Appliquer</button>
        <span class="ml-auto text-xs text-stone-500">{{ $periodLabel }} · {{ $from->format('d/m/Y') }}—{{ $to->format('d/m/Y') }}</span>
    </form>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <x-metric-card label="Chiffre d’affaires" :value="number_format($metrics['sales_total'], 2, ',', ' ').' DH'" tone="honey" />
        <x-metric-card label="Commandes" :value="$metrics['orders_count']" />
        <x-metric-card label="Encaissements" :value="number_format($metrics['paid_total'], 2, ',', ' ').' DH'" />
        <x-metric-card label="Reste à encaisser" :value="number_format($metrics['remaining_total'], 2, ',', ' ').' DH'" tone="dark" />
        <x-metric-card label="Clients actifs" :value="$metrics['clients_count']" />
        <x-metric-card label="Commerciaux actifs" :value="$metrics['commercials_count']" />
        <x-metric-card label="Alertes stock" :value="$metrics['low_stock_count']" hint="Stock faible ou rupture" />
        <x-metric-card label="Charges période" :value="number_format($metrics['expenses_total'], 2, ',', ' ').' DH'" />
    </section>

    <div class="mt-7 grid gap-6 xl:grid-cols-[1.5fr_1fr]">
        <section class="overflow-hidden rounded-xl border border-[#ded8cb] bg-white shadow-sm">
            <div class="flex justify-between border-b border-[#ebe6db] px-5 py-4"><div><h2 class="font-['Fraunces'] text-lg font-bold">Dernières commandes</h2><p class="text-xs text-stone-500">Toutes origines</p></div><a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-[#956315]">Tout voir</a></div>
            @if ($recentOrders->isEmpty())
                <div class="p-5"><x-empty-state title="Aucune commande" message="Les commandes apparaîtront ici." /></div>
            @else
                <div class="overflow-x-auto"><table class="min-w-[720px] w-full text-sm">
                    <thead class="bg-[#f8f5ed] text-left text-xs uppercase text-stone-500"><tr><th class="px-5 py-3">Commande</th><th class="px-5 py-3">Client</th><th class="px-5 py-3">Commercial</th><th class="px-5 py-3 text-right">Total</th><th class="px-5 py-3">Statut</th></tr></thead>
                    <tbody class="divide-y divide-[#eee8dd]">@foreach ($recentOrders as $order)<tr>
                        <td class="px-5 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-[#8a5b10]">{{ $order->number }}</a><small class="block text-stone-400">{{ $order->ordered_at->format('d/m/Y') }}</small></td>
                        <td class="px-5 py-3">{{ $order->client->name }}</td><td class="px-5 py-3">{{ $order->commercial?->name ?? 'Non attribuée' }}</td>
                        <td class="px-5 py-3 text-right font-semibold">{{ number_format((float) $order->total, 2, ',', ' ') }} DH</td><td class="px-5 py-3"><x-order-status :status="$order->status" /></td>
                    </tr>@endforeach</tbody>
                </table></div>
            @endif
        </section>
        <section class="rounded-xl border border-[#ded8cb] bg-white p-5 shadow-sm">
            <div class="mb-4"><h2 class="font-['Fraunces'] text-lg font-bold">Activité commerciale</h2><p class="text-xs text-stone-500">Classement sur la période</p></div>
            @forelse ($commercials as $commercial)
                <a href="{{ route('admin.commercials.show', $commercial) }}" class="flex items-center justify-between gap-3 border-b border-[#eee8dd] py-3 last:border-0">
                    <div class="min-w-0"><p class="truncate text-sm font-semibold">{{ $commercial->name }}</p><p class="text-xs text-stone-500">{{ $commercial->orders_count }} commandes · {{ $commercial->clients_count }} clients</p></div>
                    <strong class="whitespace-nowrap text-sm">{{ number_format((float) ($commercial->sales_total ?? 0), 2, ',', ' ') }} DH</strong>
                </a>
            @empty
                <x-empty-state title="Aucun commercial" message="Créez un compte commercial pour suivre son activité." />
            @endforelse
        </section>
    </div>
@endsection
