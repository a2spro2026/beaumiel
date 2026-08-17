@extends('layouts.commercial')

@section('title', 'Mes clients')
@section('page-title', 'Mes clients')
@section('eyebrow', 'Portefeuille client')

@section('content')
    <p class="mb-6 text-sm text-stone-500">Seuls les clients qui vous sont actuellement attribués sont affichés.</p>

    <form method="GET" class="mb-6 grid gap-3 rounded-2xl border border-[#e2dac8] bg-white p-4 shadow-sm md:grid-cols-[2fr_1fr_1fr_auto_auto]">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Nom, téléphone ou email" class="rounded-xl border border-[#dcd4c2] px-4 py-2.5 text-sm">
        <select name="city" class="rounded-xl border border-[#dcd4c2] bg-white px-4 py-2.5 text-sm">
            <option value="">Toutes les villes</option>
            @foreach ($cities as $city)
                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-xl border border-[#dcd4c2] bg-white px-4 py-2.5 text-sm">
            <option value="">Tous les statuts</option>
            <option value="actif" @selected(request('status') === 'actif')>Actif</option>
            <option value="archive" @selected(request('status') === 'archive')>Archivé</option>
        </select>
        <button type="submit" class="rounded-xl bg-[#26372b] px-4 py-2.5 text-sm font-semibold text-white">Filtrer</button>
        <a href="{{ route('commercial.clients.index') }}" class="rounded-xl border border-[#dcd4c2] px-4 py-2.5 text-center text-sm font-semibold text-stone-600">Effacer</a>
    </form>

    @if ($clients->isEmpty())
        <x-empty-state
            title="Aucun client trouvé"
            message="Votre portefeuille client est vide ou aucun client ne correspond à ces critères."
            :action="route('commercial.orders.create')"
            action-label="Créer une commande et un client"
        />
    @else
        <section class="overflow-hidden rounded-2xl border border-[#e2dac8] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-[900px] w-full text-left text-sm">
                    <thead class="bg-[#faf7ef] text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="px-5 py-3">Client</th>
                            <th class="px-5 py-3">Téléphone</th>
                            <th class="px-5 py-3">Ville</th>
                            <th class="px-5 py-3 text-right">Commandes</th>
                            <th class="px-5 py-3 text-right">Total ventes</th>
                            <th class="px-5 py-3 text-right">Reste</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee8da]">
                        @foreach ($clients as $client)
                            @php
                                $sales = (float) ($client->sales_total ?? 0);
                                $paid = (float) ($client->paid_total ?? 0);
                            @endphp
                            <tr class="hover:bg-[#fcfaf5]">
                                <td class="px-5 py-4">
                                    <p class="font-semibold">{{ $client->name }}</p>
                                    <p class="text-xs text-stone-400">{{ $client->email }}</p>
                                </td>
                                <td class="px-5 py-4">{{ $client->phone }}</td>
                                <td class="px-5 py-4">{{ $client->city ?: '—' }}</td>
                                <td class="px-5 py-4 text-right">{{ $client->orders_count }}</td>
                                <td class="px-5 py-4 text-right font-semibold">{{ number_format($sales, 2, ',', ' ') }} DH</td>
                                <td class="px-5 py-4 text-right">{{ number_format(max(0, $sales - $paid), 2, ',', ' ') }} DH</td>
                                <td class="px-5 py-4 text-right"><a href="{{ route('commercial.clients.show', $client) }}" class="font-semibold text-[#80540e] hover:underline">Voir</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <div class="mt-5">{{ $clients->links() }}</div>
    @endif
@endsection
