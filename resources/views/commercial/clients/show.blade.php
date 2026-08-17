@extends('layouts.commercial')

@section('title', $client->name)
@section('page-title', 'Fiche client')
@section('eyebrow', 'Mes clients')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="font-['Fraunces'] text-2xl font-bold">{{ $client->name }}</h2>
            <p class="mt-1 text-sm text-stone-500">Client {{ $client->status === 'actif' ? 'actif' : 'archivé' }}</p>
        </div>
        <a href="{{ route('commercial.clients.index') }}" class="text-sm font-semibold text-[#80540e] hover:underline">← Retour aux clients</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-metric-card label="Commandes" :value="$ordersCount" />
        <x-metric-card label="Total commandé" :value="number_format($salesTotal, 2, ',', ' ').' DH'" tone="honey" />
        <x-metric-card label="Total payé" :value="number_format($paidTotal, 2, ',', ' ').' DH'" />
        <x-metric-card label="Reste à payer" :value="number_format($remaining, 2, ',', ' ').' DH'" tone="dark" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[320px_1fr]">
        <section class="h-fit rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#a06d14]">Informations</p>
            <dl class="mt-5 space-y-4 text-sm">
                <div><dt class="text-stone-500">Téléphone</dt><dd class="mt-1 font-semibold">{{ $client->phone }}</dd></div>
                <div><dt class="text-stone-500">Email</dt><dd class="mt-1 font-semibold">{{ $client->email ?: 'Non renseigné' }}</dd></div>
                <div><dt class="text-stone-500">Ville</dt><dd class="mt-1 font-semibold">{{ $client->city ?: 'Non renseignée' }}</dd></div>
                <div><dt class="text-stone-500">Adresse</dt><dd class="mt-1 font-semibold">{{ $client->address ?: 'Non renseignée' }}</dd></div>
            </dl>
            <a href="{{ route('commercial.orders.create', ['client_id' => $client->id]) }}" class="mt-6 inline-flex w-full justify-center rounded-xl bg-[#b97812] px-4 py-3 text-sm font-semibold text-white hover:bg-[#925b0c]">
                Nouvelle commande
            </a>
        </section>

        <section>
            <div class="mb-4">
                <h2 class="font-['Fraunces'] text-xl font-bold">Historique des commandes</h2>
                <p class="text-sm text-stone-500">Uniquement les commandes qui vous sont attribuées.</p>
            </div>

            @if ($orders->isEmpty())
                <x-empty-state title="Aucune commande" message="Ce client n’a pas encore de commande accessible." />
            @else
                <div class="overflow-hidden rounded-2xl border border-[#e2dac8] bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-[680px] w-full text-left text-sm">
                            <thead class="bg-[#faf7ef] text-xs uppercase tracking-wide text-stone-500">
                                <tr>
                                    <th class="px-5 py-3">Numéro</th>
                                    <th class="px-5 py-3">Date</th>
                                    <th class="px-5 py-3 text-right">Montant</th>
                                    <th class="px-5 py-3 text-right">Reste</th>
                                    <th class="px-5 py-3">Statut</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#eee8da]">
                                @foreach ($orders as $order)
                                    @php($orderPaid = (float) ($order->paid_total ?? 0))
                                    <tr>
                                        <td class="px-5 py-4"><a href="{{ route('commercial.orders.show', $order) }}" class="font-semibold text-[#80540e] hover:underline">{{ $order->number }}</a></td>
                                        <td class="px-5 py-4 text-stone-500">{{ $order->ordered_at->format('d/m/Y') }}</td>
                                        <td class="px-5 py-4 text-right font-semibold">{{ number_format((float) $order->total, 2, ',', ' ') }} DH</td>
                                        <td class="px-5 py-4 text-right">{{ number_format(max(0, (float) $order->total - $orderPaid), 2, ',', ' ') }} DH</td>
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
    </div>
@endsection
