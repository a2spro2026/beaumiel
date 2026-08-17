@extends('layouts.commercial')

@section('title', 'Mes commandes')
@section('page-title', 'Mes commandes')
@section('eyebrow', 'Ventes')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <p class="text-sm text-stone-500">Consultez et filtrez uniquement les commandes qui vous sont attribuées.</p>
        <a href="{{ route('commercial.orders.create') }}" class="inline-flex items-center justify-center rounded-xl bg-[#b97812] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#925b0c]">
            + Nouvelle commande
        </a>
    </div>

    <form method="GET" class="mb-6 rounded-2xl border border-[#e2dac8] bg-white p-4 shadow-sm">
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-5">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="N° commande, client, téléphone"
                class="rounded-xl border border-[#dcd4c2] px-4 py-2.5 text-sm outline-none focus:border-[#b97812] focus:ring-2 focus:ring-amber-100 xl:col-span-2"
            >
            <select name="status" class="rounded-xl border border-[#dcd4c2] bg-white px-4 py-2.5 text-sm">
                <option value="">Tous les statuts</option>
                @foreach ([
                    'nouvelle' => 'Nouvelle',
                    'confirmee' => 'Confirmée',
                    'en_preparation' => 'En préparation',
                    'expediee' => 'Expédiée',
                    'livree' => 'Livrée',
                    'annulee' => 'Annulée',
                ] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="client_id" class="rounded-xl border border-[#dcd4c2] bg-white px-4 py-2.5 text-sm">
                <option value="">Tous les clients</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" @selected((string) request('client_id') === (string) $client->id)>{{ $client->name }}</option>
                @endforeach
            </select>
            <select id="period" name="period" class="rounded-xl border border-[#dcd4c2] bg-white px-4 py-2.5 text-sm">
                <option value="">Toutes les dates</option>
                <option value="today" @selected(request('period') === 'today')>Aujourd’hui</option>
                <option value="week" @selected(request('period') === 'week')>Cette semaine</option>
                <option value="month" @selected(request('period') === 'month')>Ce mois</option>
                <option value="custom" @selected(request('period') === 'custom')>Période personnalisée</option>
            </select>
        </div>
        <div id="custom-dates" class="mt-3 grid gap-3 sm:grid-cols-2 lg:max-w-xl {{ request('period') === 'custom' ? '' : 'hidden' }}">
            <label class="text-xs font-semibold text-stone-500">
                Du
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="mt-1 block w-full rounded-xl border border-[#dcd4c2] px-4 py-2.5 text-sm font-normal">
            </label>
            <label class="text-xs font-semibold text-stone-500">
                Au
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="mt-1 block w-full rounded-xl border border-[#dcd4c2] px-4 py-2.5 text-sm font-normal">
            </label>
        </div>
        <div class="mt-4 flex flex-wrap gap-2">
            <button type="submit" class="rounded-xl bg-[#26372b] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#19271e]">Filtrer</button>
            <a href="{{ route('commercial.orders.index') }}" class="rounded-xl border border-[#dcd4c2] px-4 py-2.5 text-sm font-semibold text-stone-600 hover:bg-[#f7f3ea]">Réinitialiser</a>
        </div>
    </form>

    @if ($orders->isEmpty())
        <x-empty-state
            title="Aucune commande trouvée"
            message="Aucune commande ne correspond aux critères sélectionnés."
            :action="route('commercial.orders.create')"
            action-label="Créer une commande"
        />
    @else
        <section class="overflow-hidden rounded-2xl border border-[#e2dac8] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-[980px] w-full text-left text-sm">
                    <thead class="bg-[#faf7ef] text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="px-5 py-3">Numéro</th>
                            <th class="px-5 py-3">Client</th>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-5 py-3 text-right">Montant</th>
                            <th class="px-5 py-3 text-right">Payé</th>
                            <th class="px-5 py-3 text-right">Reste</th>
                            <th class="px-5 py-3">Statut</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee8da]">
                        @foreach ($orders as $order)
                            @php
                                $paid = (float) ($order->paid_total ?? 0);
                                $remaining = max(0, (float) $order->total - $paid);
                            @endphp
                            <tr class="hover:bg-[#fcfaf5]">
                                <td class="px-5 py-4 font-semibold text-[#80540e]">{{ $order->number }}</td>
                                <td class="px-5 py-4">{{ $order->client->name }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-stone-500">{{ $order->ordered_at->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right font-semibold">{{ number_format((float) $order->total, 2, ',', ' ') }} DH</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right text-emerald-700">{{ number_format($paid, 2, ',', ' ') }} DH</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">{{ number_format($remaining, 2, ',', ' ') }} DH</td>
                                <td class="px-5 py-4"><x-order-status :status="$order->status" /></td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('commercial.orders.show', $order) }}" class="font-semibold text-[#80540e] hover:underline">Voir</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <div class="mt-5">{{ $orders->links() }}</div>
    @endif
@endsection

@push('scripts')
    <script>
        document.getElementById('period')?.addEventListener('change', (event) => {
            document.getElementById('custom-dates')?.classList.toggle('hidden', event.target.value !== 'custom');
        });
    </script>
@endpush
